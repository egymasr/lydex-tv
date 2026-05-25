<?php
// ═══════════════════════════════════════════════════════════════
// TMDB API Integration for Content Search & Requests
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

class TMDBService {
    private $apiKey;
    private $baseURL;
    private $imageURL;

    public function __construct() {
        $this->apiKey = TMDB_API_KEY;
        $this->baseURL = TMDB_BASE_URL;
        $this->imageURL = TMDB_IMAGE_URL;
    }

    public function search($query, $type = 'multi', $page = 1) {
        $url = "{$this->baseURL}/search/{$type}?api_key={$this->apiKey}&query=" . urlencode($query) . "&page={$page}&language=ar-SA&include_adult=false";

        $data = $this->fetchAPI($url);
        if (!$data) return ['success' => false, 'error' => 'Search failed'];

        $results = [];
        foreach ($data['results'] ?? [] as $item) {
            $results[] = $this->formatResult($item, $type === 'multi' ? ($item['media_type'] ?? 'movie') : $type);
        }

        return [
            'success' => true,
            'page' => $data['page'],
            'total_pages' => $data['total_pages'],
            'total_results' => $data['total_results'],
            'results' => $results
        ];
    }

    public function getMovieDetails($tmdbId) {
        $url = "{$this->baseURL}/movie/{$tmdbId}?api_key={$this->apiKey}&append_to_response=videos,credits,similar&language=ar-SA";

        $data = $this->fetchAPI($url);
        if (!$data) return ['success' => false, 'error' => 'Movie not found'];

        return [
            'success' => true,
            'movie' => [
                'id' => $data['id'],
                'title' => $data['title'],
                'original_title' => $data['original_title'],
                'overview' => $data['overview'],
                'poster' => $data['poster_path'] ? "{$this->imageURL}/w500{$data['poster_path']}" : null,
                'backdrop' => $data['backdrop_path'] ? "{$this->imageURL}/original{$data['backdrop_path']}" : null,
                'rating' => $data['vote_average'],
                'votes' => $data['vote_count'],
                'release_date' => $data['release_date'],
                'year' => substr($data['release_date'], 0, 4),
                'runtime' => $data['runtime'],
                'genres' => array_column($data['genres'] ?? [], 'name'),
                'trailer' => $this->getTrailer($data['videos']['results'] ?? []),
                'cast' => array_slice(array_map(function($c) {
                    return ['name' => $c['name'], 'character' => $c['character'], 'photo' => $c['profile_path'] ? "{$this->imageURL}/w200{$c['profile_path']}" : null];
                }, $data['credits']['cast'] ?? []), 0, 10),
                'similar' => array_slice(array_map(function($m) {
                    return $this->formatResult($m, 'movie');
                }, $data['similar']['results'] ?? []), 0, 6)
            ]
        ];
    }

    public function getSeriesDetails($tmdbId) {
        $url = "{$this->baseURL}/tv/{$tmdbId}?api_key={$this->apiKey}&append_to_response=videos,credits,similar,season&language=ar-SA";

        $data = $this->fetchAPI($url);
        if (!$data) return ['success' => false, 'error' => 'Series not found'];

        $seasons = [];
        foreach ($data['seasons'] ?? [] as $season) {
            if ($season['season_number'] === 0) continue;
            $seasons[] = [
                'number' => $season['season_number'],
                'name' => $season['name'],
                'episodes' => $season['episode_count'],
                'poster' => $season['poster_path'] ? "{$this->imageURL}/w300{$season['poster_path']}" : null,
                'air_date' => $season['air_date']
            ];
        }

        return [
            'success' => true,
            'series' => [
                'id' => $data['id'],
                'title' => $data['name'],
                'original_title' => $data['original_name'],
                'overview' => $data['overview'],
                'poster' => $data['poster_path'] ? "{$this->imageURL}/w500{$data['poster_path']}" : null,
                'backdrop' => $data['backdrop_path'] ? "{$this->imageURL}/original{$data['backdrop_path']}" : null,
                'rating' => $data['vote_average'],
                'first_air_date' => $data['first_air_date'],
                'last_air_date' => $data['last_air_date'],
                'status' => $data['status'],
                'seasons_count' => $data['number_of_seasons'],
                'episodes_count' => $data['number_of_episodes'],
                'genres' => array_column($data['genres'] ?? [], 'name'),
                'seasons' => $seasons,
                'trailer' => $this->getTrailer($data['videos']['results'] ?? []),
                'cast' => array_slice(array_map(function($c) {
                    return ['name' => $c['name'], 'character' => $c['character'], 'photo' => $c['profile_path'] ? "{$this->imageURL}/w200{$c['profile_path']}" : null];
                }, $data['credits']['cast'] ?? []), 0, 10)
            ]
        ];
    }

    public function getTrending($type = 'all', $timeWindow = 'week') {
        $url = "{$this->baseURL}/trending/{$type}/{$timeWindow}?api_key={$this->apiKey}&language=ar-SA";

        $data = $this->fetchAPI($url);
        if (!$data) return ['success' => false, 'error' => 'Failed to fetch trending'];

        $results = [];
        foreach (array_slice($data['results'] ?? [], 0, 20) as $item) {
            $results[] = $this->formatResult($item, $item['media_type'] ?? 'movie');
        }

        return ['success' => true, 'results' => $results];
    }

    public function submitRequest($tmdbId, $type) {
        $db = db();
        $userId = $_SESSION['lydex_user']['id'];

        $stmt = $db->prepare("
            SELECT COUNT(*) as count FROM content_requests 
            WHERE user_id = ? AND DATE(created_at) = CURDATE()
        ");
        $stmt->execute([$userId]);
        $todayCount = $stmt->fetch()['count'];

        if ($todayCount >= MAX_REQUESTS_PER_DAY) {
            return ['success' => false, 'error' => 'Daily request limit reached (' . MAX_REQUESTS_PER_DAY . ')'];
        }

        $stmt = $db->prepare("SELECT id, status FROM content_requests WHERE tmdb_id = ? AND user_id = ?");
        $stmt->execute([$tmdbId, $userId]);
        $existing = $stmt->fetch();

        if ($existing) {
            return ['success' => false, 'error' => 'You already requested this content (Status: ' . $existing['status'] . ')'];
        }

        $details = $type === 'movie' ? $this->getMovieDetails($tmdbId) : $this->getSeriesDetails($tmdbId);

        if (!$details['success']) {
            return ['success' => false, 'error' => 'Content not found on TMDB'];
        }

        $content = $type === 'movie' ? $details['movie'] : $details['series'];

        $stmt = $db->prepare("
            INSERT INTO content_requests 
                (user_id, tmdb_id, content_type, title, original_title, poster_url, year, overview, status) 
            VALUES 
                (:user_id, :tmdb_id, :type, :title, :original, :poster, :year, :overview, 'pending')
        ");

        $stmt->execute([
            ':user_id' => $userId,
            ':tmdb_id' => $tmdbId,
            ':type' => $type,
            ':title' => $content['title'],
            ':original' => $content['original_title'],
            ':poster' => $content['poster'],
            ':year' => $content['year'] ?? $content['first_air_date'] ?? null,
            ':overview' => $content['overview']
        ]);

        return [
            'success' => true,
            'message' => 'Request submitted successfully!',
            'request_id' => $db->lastInsertId()
        ];
    }

    public function getMyRequests() {
        $db = db();
        $userId = $_SESSION['lydex_user']['id'];

        $stmt = $db->prepare("
            SELECT * FROM content_requests 
            WHERE user_id = ? 
            ORDER BY created_at DESC
        ");
        $stmt->execute([$userId]);

        return ['success' => true, 'requests' => $stmt->fetchAll()];
    }

    private function fetchAPI($url) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200 || !$response) return null;

        return json_decode($response, true);
    }

    private function formatResult($item, $type) {
        $isMovie = $type === 'movie';

        return [
            'id' => $item['id'],
            'type' => $type,
            'title' => $isMovie ? ($item['title'] ?? '') : ($item['name'] ?? ''),
            'original_title' => $isMovie ? ($item['original_title'] ?? '') : ($item['original_name'] ?? ''),
            'overview' => $item['overview'] ?? '',
            'poster' => $item['poster_path'] ? "{$this->imageURL}/w500{$item['poster_path']}" : null,
            'backdrop' => $item['backdrop_path'] ? "{$this->imageURL}/original{$item['backdrop_path']}" : null,
            'rating' => $item['vote_average'] ?? 0,
            'year' => $isMovie ? (substr($item['release_date'] ?? '', 0, 4) ?: null) : (substr($item['first_air_date'] ?? '', 0, 4) ?: null),
            'popularity' => $item['popularity'] ?? 0
        ];
    }

    private function getTrailer($videos) {
        foreach ($videos as $video) {
            if ($video['type'] === 'Trailer' && $video['site'] === 'YouTube') {
                return "https://www.youtube.com/embed/{$video['key']}";
            }
        }
        return null;
    }
}

$tmdb = new TMDBService();
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'search':
        $query = $_GET['q'] ?? '';
        $type = $_GET['type'] ?? 'multi';
        $page = (int)($_GET['page'] ?? 1);

        if (strlen($query) < 2) {
            echo json_encode(['success' => false, 'error' => 'Query too short']);
            exit;
        }

        echo json_encode($tmdb->search($query, $type, $page));
        break;

    case 'movie_details':
        $id = (int)($_GET['id'] ?? 0);
        echo json_encode($tmdb->getMovieDetails($id));
        break;

    case 'series_details':
        $id = (int)($_GET['id'] ?? 0);
        echo json_encode($tmdb->getSeriesDetails($id));
        break;

    case 'trending':
        $type = $_GET['type'] ?? 'all';
        echo json_encode($tmdb->getTrending($type));
        break;

    case 'request':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'error' => 'POST required']);
            exit;
        }

        $tmdbId = (int)($_POST['tmdb_id'] ?? 0);
        $type = $_POST['type'] ?? 'movie';

        if (!$tmdbId || !in_array($type, ['movie', 'series'])) {
            echo json_encode(['success' => false, 'error' => 'Invalid parameters']);
            exit;
        }

        echo json_encode($tmdb->submitRequest($tmdbId, $type));
        break;

    case 'my_requests':
        echo json_encode($tmdb->getMyRequests());
        break;

    default:
        echo json_encode(['success' => false, 'error' => 'Invalid action']);
}
?>