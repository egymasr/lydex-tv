<?php
// ═══════════════════════════════════════════════════════════════
// Xtream Codes Authentication API - FIXED VERSION
// ═══════════════════════════════════════════════════════════════

header('Content-Type: application/json');
require_once '../config/config.php';
require_once '../config/database.php';

session_start();

class XtreamAuth {
    private $baseURL;
    private $apiPath;

    public function __construct() {
        $this->baseURL = rtrim(XTREAM_URL, '/');
        if (XTREAM_PORT && XTREAM_PORT != '80' && XTREAM_PORT != '443') {
            $this->baseURL .= ':' . XTREAM_PORT;
        }
        $this->apiPath = XTREAM_API_PATH;
    }

    public function login($username, $password) {
        $authURL = $this->baseURL . $this->apiPath . '?username=' . urlencode($username) . '&password=' . urlencode($password);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $authURL);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            return ['success' => false, 'error' => 'Connection error: ' . $curlError];
        }

        if ($httpCode !== 200 || !$response) {
            return ['success' => false, 'error' => 'Server returned HTTP ' . $httpCode];
        }

        $data = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return ['success' => false, 'error' => 'Invalid server response'];
        }

        if (!isset($data['user_info']) || !isset($data['user_info']['auth']) || $data['user_info']['auth'] != 1) {
            return ['success' => false, 'error' => 'Invalid username or password'];
        }

        $userInfo = $data['user_info'];

        if ($userInfo['status'] === 'Expired' || $userInfo['status'] === 'Banned') {
            return ['success' => false, 'error' => 'Subscription ' . $userInfo['status']];
        }

        try {
            $db = db();

            // FIXED SQL - use VALUES() for ON DUPLICATE KEY UPDATE
            $stmt = $db->prepare("
                INSERT INTO users 
                    (xtream_username, xtream_password, xtream_url, display_name, 
                     subscription_status, exp_date, max_connections, last_login) 
                VALUES 
                    (:user, :pass, :url, :name, :status, FROM_UNIXTIME(:exp), :max_conn, NOW())
                ON DUPLICATE KEY UPDATE
                    xtream_password = VALUES(xtream_password),
                    subscription_status = VALUES(subscription_status),
                    exp_date = VALUES(exp_date),
                    max_connections = VALUES(max_connections),
                    last_login = NOW()
            ");

            $expDate = is_numeric($userInfo['exp_date']) ? $userInfo['exp_date'] : null;

            $stmt->execute([
                ':user' => $username,
                ':pass' => $password,
                ':url' => $this->baseURL,
                ':name' => $userInfo['username'] ?? $username,
                ':status' => strtolower($userInfo['status']),
                ':exp' => $expDate,
                ':max_conn' => $userInfo['max_connections'] ?? 1
            ]);

            $stmt = $db->prepare("SELECT id FROM users WHERE xtream_username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            $_SESSION['lydex_user'] = [
                'id' => $user['id'],
                'username' => $username,
                'password' => $password,
                'exp_date' => $expDate,
                'max_connections' => $userInfo['max_connections'] ?? 1,
                'login_time' => time()
            ];

            $token = bin2hex(random_bytes(32));
            $_SESSION['lydex_token'] = $token;

            return [
                'success' => true,
                'token' => $token,
                'user' => [
                    'id' => $user['id'],
                    'username' => $username,
                    'status' => $userInfo['status'],
                    'exp_date' => $expDate ? date('Y-m-d', $expDate) : 'Unlimited',
                    'max_connections' => $userInfo['max_connections'] ?? 1
                ]
            ];
        } catch (Exception $e) {
            return ['success' => false, 'error' => 'Database error: ' . $e->getMessage()];
        }
    }

    public function logout() {
        session_destroy();
        return ['success' => true, 'message' => 'Logged out successfully'];
    }

    public function checkSession() {
        if (!isset($_SESSION['lydex_user'])) {
            return ['success' => false, 'error' => 'Session expired'];
        }

        if (time() - $_SESSION['lydex_user']['login_time'] > SESSION_LIFETIME) {
            session_destroy();
            return ['success' => false, 'error' => 'Session expired'];
        }

        return ['success' => true, 'user' => $_SESSION['lydex_user']];
    }
}

$auth = new XtreamAuth();
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'login':
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            echo json_encode(['success' => false, 'error' => 'Username and password required']);
            exit;
        }

        echo json_encode($auth->login($username, $password));
        break;

    case 'logout':
        echo json_encode($auth->logout());
        break;

    case 'check':
        echo json_encode($auth->checkSession());
        break;

    default:
        echo json_encode(['success' => false, 'error' => 'Invalid action']);
}
?>