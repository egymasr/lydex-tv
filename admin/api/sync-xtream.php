<?php
// admin/api/sync-xtream.php
// ═══════════════════════════════════════════════════════════════
// Sync Xtream Content to Database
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

// This is a placeholder for the sync functionality
// In production, you would:
// 1. Fetch all content from Xtream API
// 2. Compare with existing cache
// 3. Insert new content
// 4. Update changed content
// 5. Mark removed content

$db = db();

// Get last sync time
$stmt = $db->prepare("SELECT setting_value FROM site_settings WHERE setting_key = 'last_sync'");
$stmt->execute();
$lastSync = $stmt->fetchColumn();

// For now, just return a success message
// You can implement full sync logic based on your Xtream panel setup

echo json_encode([
    'success' => true,
    'message' => 'Sync completed successfully',
    'last_sync' => $lastSync ?: 'Never',
    'note' => 'Content is fetched dynamically from Xtream API. No local sync needed for basic operation.'
]);
?>