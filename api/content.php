<?php
// ═══════════════════════════════════════════════════════════════
// Content Fetching from Xtream Codes
// ═══════════════════════════════════════════════════════════════

header('Content-Type: application/json');
require_once '../config/config.php';
require_once '../config/database.php';

session_start();

if (!isset($_SESSION['lydex_user'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$user = $_SESSION['lydex_user'];

class XtreamContent {
    private $baseURL;
    private $username;
    private $password;

    public function __construct($user) {
        $this->baseURL = XTREAM_URL . (XTREAM_PORT ? ':' . XTREAM_PORT : '');
        $this->username = $user['username'];
        $this->password = $user['password'];
    }

    public function getMovies($categoryId = null, $limit = 50) {
        $url = "{$this->baseURL}/player_api.php?username={$this->username}&password={$this->password}&action=get_vod_streams";
        if ($categoryId) {
            $url .= "&category_id={$categoryId}";
        }

        $data = $this->fetchAPI($url);
        if (!$data) return ['success' => false, 'error' => 'Failed to fetch movies'];

        $movies = [];
        foreach (array_slice($data, 0, $limit) as $item) {
            $movies[] = [
                'id' => $item['stream_id'],
                'title' => $item['name'],
                'poster' => $item['stream_icon'] ?: $this->getFallbackPoster($item['name']),
                'rating' => $item['rating'] ?? 'N/A',
                'year' => $this->extractYear($item['name']),
                'quality' => $this->detectQuality($item['name']),
                'category' => $item['category_name'] ?? 'Unknown',
                'added' => $item['added'] ?? time(),
                'stream_url' => "{$this->baseURL}/movie/{$this->username}/{$this->password}/{$item['stream_id']}.{$item['container_extension']}"
            ];
        }

        usort($movies, function($a, $b) {
            return $b['added'] - $a['added'];
        });

        return ['success' => true, 'count' => count($movies), 'movies' => $movies];
    }

    public function getSeries($categoryId = null, $limit = 50) {
        $url = "{$this->baseURL}/player_api.php?username={$this->username}&password={$this->password}&action=get_series";
        if ($categoryId) {
            $url .= "&category_id={$categoryId}";
        }

        $data = $this->fetchAPI($url);
        if (!$data) return ['success' => false, 'error' => 'Failed to fetch series'];

        $series = [];
        foreach (array_slice($data, 0, $limit) as $item) {
            $series[] = [
                'id' => $item['series_id'],
                'title' => $item['name'],
                'poster' => $item['cover'] ?: $item['stream_icon'] ?: $this->getFallbackPoster($item['name']),
                'rating' => $item['rating'] ?? 'N/A',
                'year' => $item['year'] ?? $this->extractYear($item['name']),
                'genre' => $item['genre'] ?? 'Unknown',
                'plot' => $item['plot'] ?? '',
                'cast' => $item['cast'] ?? '',
                'category' => $item['category_name'] ?? 'Unknown',
                'last_modified' => $item['last_modified'] ?? time(),
                'episode_count' => $item['num'] ?? 0
            ];
        }

        usort($series, function($a, $b) {
            return $b['last_modified'] - $a['last_modified'];
        });

        return ['success' => true, 'count' => count($series), 'series' => $series];
    }

    public function getSeriesDetails($seriesId) {
        $url = "{$this->baseURL}/player_api.php?username={$this->username}&password={$this->password}&action=get_series_info&series_id={$seriesId}";

        $data = $this->fetchAPI($url);
        if (!$data) return ['success' => false, 'error' => 'Failed to fetch series details'];

        $episodes = [];
        foreach ($data['episodes'] ?? [] as $seasonNum => $seasonEpisodes) {
            foreach ($seasonEpisodes as $ep) {
                $episodes[] = [
                    'season' => $seasonNum,
                    'episode' => $ep['num'] ?? 0,
                    'title' => $ep['title'] ?? "S{$seasonNum}:E" . ($ep['num'] ?? 0),
                    'plot' => $ep['plot'] ?? '',
                    'duration' => $ep['duration'] ?? '0:00',
                    'image' => $ep['movie_image'] ?? '',
                    'stream_url' => $ep['video_url'] ?? $ep['stream_id'] ?? '',
                    'container_extension' => $ep['container_extension'] ?? 'mp4'
                ];
            }
        }

        return [
            'success' => true,
            'info' => [
                'name' => $data['info']['name'] ?? '',
                'cover' => $data['info']['cover'] ?? '',
                'plot' => $data['info']['plot'] ?? '',
                'cast' => $data['info']['cast'] ?? '',
                'rating' => $data['info']['rating'] ?? 'N/A',
                'genre' => $data['info']['genre'] ?? ''
            ],
            'seasons' => array_keys($data['episodes'] ?? []),
            'episodes' => $episodes
        ];
    }

    public function getLiveChannels($categoryId = null) {
        $url = "{$this->baseURL}/player_api.php?username={$this->username}&password={$this->password}&action=get_live_streams";
        if ($categoryId) {
            $url .= "&category_id={$categoryId}";
        }

        $data = $this->fetchAPI($url);
        if (!$data) return ['success' => false, 'error' => 'Failed to fetch channels'];

        $channels = [];
        foreach ($data as $item) {
            $channels[] = [
                'id' => $item['stream_id'],
                'name' => $item['name'],
                'logo' => $item['stream_icon'] ?: '/assets/images/tv-default.png',
                'category' => $item['category_name'] ?? 'General',
                'stream_url' => "{$this->baseURL}/live/{$this->username}/{$this->password}/{$item['stream_id']}.m3u8",
                'epg' => $item['epg_channel_id'] ?? null
            ];
        }

        return ['success' => true, 'count' => count($channels), 'channels' => $channels];
    }

    public function getCategories($type = 'vod') {
        $action = $type === 'live' ? 'get_live_categories' : ($type === 'series' ? 'get_series_categories' : 'get_vod_categories');
        $url = "{$this->baseURL}/player_api.php?username={$this->username}&password={$this->password}&action={$action}";

        $data = $this->fetchAPI($url);
        if (!$data) return ['success' => false, 'error' => 'Failed to fetch categories'];

        return ['success' => true, 'categories' => $data];
    }

    private function fetchAPI($url) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);
        curl_close($ch);

        if (!$response) return null;

        $data = json_decode($response, true);
        return is_array($data) ? $data : null;
    }

    private function detectQuality($name) {
        $name = strtoupper($name);
        if (strpos($name, '4K') !== false || strpos($name, '2160P') !== false) return '4K';
        if (strpos($name, '1080P') !== false || strpos($name, 'FHD') !== false) return 'FHD';
        if (strpos($name, '720P') !== false || strpos($name, 'HD') !== false) return 'HD';
        return 'SD';
    }

    private function extractYear($name) {
        if (preg_match('/\b(19|20)\d{2}\b/', $name, $matches)) {
            return (int)$matches[0];
        }
        return null;
    }

    private function getFallbackPoster($title) {
        return '/assets/images/no-poster.png';
    }
}

$content = new XtreamContent($user);
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'movies':
        $category = $_GET['category'] ?? null;
        $limit = (int)($_GET['limit'] ?? 50);
        echo json_encode($content->getMovies($category, $limit));
        break;

    case 'series':
        $category = $_GET['category'] ?? null;
        $limit = (int)($_GET['limit'] ?? 50);
        echo json_encode($content->getSeries($category, $limit));
        break;

    case 'series_details':
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) {
            echo json_encode(['success' => false, 'error' => 'Series ID required']);
            exit;
        }
        echo json_encode($content->getSeriesDetails($id));
        break;

    case 'live':
        $category = $_GET['category'] ?? null;
        echo json_encode($content->getLiveChannels($category));
        break;

    case 'categories':
        $type = $_GET['type'] ?? 'vod';
        echo json_encode($content->getCategories($type));
        break;

    default:
        echo json_encode(['success' => false, 'error' => 'Invalid action']);
}
?>