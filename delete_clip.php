<?php
$data = json_decode(file_get_contents('php://input'), true);
$path = $data['path'] ?? '';

if ($path) {
    // 限制只能刪除 downloads 目錄下的檔案
    $baseDir = realpath(__DIR__ . '/downloads');
    $fullPath = realpath($path);

    // 確認檔案存在且路徑在指定資料夾內
    if ($fullPath && strpos($fullPath, $baseDir) === 0 && file_exists($fullPath)) {
        unlink($fullPath);
        echo json_encode(['status' => 'deleted']);
    } else {
        echo json_encode(['status' => 'not_found_or_forbidden']);
    }
} else {
    echo json_encode(['status' => 'invalid_path']);
}

// if ($path && file_exists($path)) {
//     unlink($path);
//     echo json_encode(['status' => 'deleted']);
// } else {
//     echo json_encode(['status' => 'not_found']);
// }
?>
