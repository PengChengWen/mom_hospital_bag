<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require __DIR__ . '/db.php';

$itemKey = $_POST['item_key'] ?? '';
$checked = $_POST['checked'] ?? '';

if ($itemKey === '' || ($checked !== '0' && $checked !== '1')) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => '参数错误'], JSON_UNESCAPED_UNICODE);
    exit;
}

$db = get_db();
$stmt = $db->prepare('UPDATE checklist SET checked = ? WHERE item_key = ?');
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => '数据库错�?'], JSON_UNESCAPED_UNICODE);
    exit;
}

$checkedInt = (int)$checked;
$stmt->bind_param('is', $checkedInt, $itemKey);
$stmt->execute();
$stmt->close();

echo json_encode(['ok' => true], JSON_UNESCAPED_UNICODE);

