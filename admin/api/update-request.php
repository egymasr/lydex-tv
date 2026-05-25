<?php
// admin/api/update-request.php
// ═══════════════════════════════════════════════════════════════
// Update Request Status & Notify User
// ═══════════════════════════════════════════════════════════════

header('Content-Type: application/json');
require_once '../../config/config.php';
require_once '../../config/database.php';

session_start();

if (!isset($_SESSION['lydex_admin'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$requestId = (int)($data['id'] ?? 0);
$status = $data['status'] ?? '';
$note = $data['note'] ?? '';

if (!$requestId || !in_array($status, ['pending', 'approved', 'rejected', 'added'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid parameters']);
    exit;
}

$db = db();

// Get request details
$stmt = $db->prepare("SELECT r.*, u.xtream_username, u.email FROM content_requests r JOIN users u ON r.user_id = u.id WHERE r.id = ?");
$stmt->execute([$requestId]);
$request = $stmt->fetch();

if (!$request) {
    echo json_encode(['success' => false, 'error' => 'Request not found']);
    exit;
}

// Update status
$stmt = $db->prepare("UPDATE content_requests SET status = ?, admin_note = ?, updated_at = NOW() WHERE id = ?");
$stmt->execute([$status, $note, $requestId]);

// ─── Notify User ──────────────────────────────────────────────
$notificationSent = false;

// 1. Internal notification
$stmt = $db->prepare("
    INSERT INTO user_notifications (user_id, title, message, type, related_id, created_at) 
    VALUES (?, ?, ?, 'request_update', ?, NOW())
");

$statusArabic = translateStatus($status);
$stmt->execute([
    $request['user_id'],
    "تحديث طلبك: " . $request['title'],
    "تم تغيير حالة طلبك إلى: " . $statusArabic . ($note ? "
ملاحظة: " . $note : ""),
    $requestId
]);

// 2. Email notification
if ($request['email']) {
    $subject = "LYDEX TV - تحديث طلب المحتوى";
    $message = "
        <html dir='rtl'>
        <body style='font-family: Cairo, sans-serif; background: #1a1a2e; color: white; padding: 30px;'>
            <div style='max-width: 600px; margin: 0 auto; background: #16213e; padding: 30px; border-radius: 15px;'>
                <h1 style='color: #e94560; text-align: center;'>🎬 LYDEX TV</h1>
                <h2 style='text-align: center;'>تم تحديث طلبك!</h2>
                <div style='background: #1a1a2e; padding: 20px; border-radius: 10px; margin: 20px 0;'>
                    <p><strong>المحتوى:</strong> {$request['title']}</p>
                    <p><strong>الحالة الجديدة:</strong> {$statusArabic}</p>
                    " . ($note ? "<p><strong>ملاحظة:</strong> {$note}</p>" : "") . "
                    <p><strong>التاريخ:</strong> " . date('Y-m-d H:i') . "</p>
                </div>
                <div style='text-align: center;'>
                    <a href='" . SITE_URL . "/pages/profile.php?tab=requests' style='background: #e94560; color: white; padding: 12px 30px; text-decoration: none; border-radius: 25px; display: inline-block;'>
                        عرض طلباتي
                    </a>
                </div>
            </div>
        </body>
        </html>
    ";

    $headers = "MIME-Version: 1.0
";
    $headers .= "Content-Type: text/html; charset=UTF-8
";
    $headers .= "From: " . SITE_NAME . " <noreply@lydex.tv>
";

    @mail($request['email'], $subject, $message, $headers);
    $notificationSent = true;
}

echo json_encode([
    'success' => true,
    'message' => 'Request updated successfully',
    'status' => $status,
    'notification_sent' => $notificationSent,
    'user_notified' => $request['xtream_username']
]);

function translateStatus($status) {
    $map = [
        'pending' => '⏳ معلق',
        'approved' => '✅ تمت الموافقة',
        'rejected' => '❌ مرفوض',
        'added' => '🎉 تمت الإضافة للمكتبة'
    ];
    return $map[$status] ?? $status;
}
?>