<?php
header("Content-Type: application/json");
// 檢查是否安裝 ffmpeg
exec('ffmpeg -version 2>&1', $ffmpeg_output, $ffmpeg_status);
if ($ffmpeg_status !== 0) {
    echo json_encode([
        'status' => 'fail',
        'message' => '伺服器未安裝 ffmpeg，請先安裝後再使用此功能。'
    ]);
    exit;
}

// $data = json_decode(file_get_contents('php://input'), true);
// 取得 POST 參數
$input = $_POST['filename'] ?? '';
$start = $_POST['start'];
$time = $_POST['time'] ?? '';
// $end = $_POST['end'] ?? '';
$format = $_POST['format'] ?? 'mp3';

// 基本驗證
if (!$input || (!$start && $start!=0) || !$time || !$format) {
    echo json_encode(['status' => 'fail', 'message' => '缺少參數']);
    exit;
}

// 轉義路徑防止空格錯誤
// $start_escaped = escapeshellarg($start);
// $end_escaped = escapeshellarg($end);

$output_ = 'clip_' . time() . "." . $format;
// $filename = escapeshellarg($data['filename']);
// $start = escapeshellarg($data['start']);
// $end = escapeshellarg($data['end']);
if($format === "mp4"){
    $cmd = "ffmpeg.exe -ss $start -i "."\""."downloads/$input"."\""." -t $time -c copy downloads/$output_ -y";// -y -hide_banner -loglevel quiet
    // $cmd = "ffmpeg -ss $start -i "."\""."downloads/$input"."\""." -to $end -c copy downloads/$output_ -y";// -y -hide_banner -loglevel quiet
}else{
    $cmd = "ffmpeg.exe -ss $start -i "."\""."downloads/$input"."\""." -t $time downloads/$output_ -y";// -y -hide_banner -loglevel quiet
}

exec($cmd, $output, $status);
// $cmd = "python clip_handler.py '$input' $start_escaped $end_escaped";
// exec($cmd, $output, $status);

// 假設 Python 輸出 JSON 結果到 stdout
// $result = json_decode(implode("\n", $output), true);

if ($status === 0) {
// if ($status === 0 && isset($result['status']) && $result['status'] === 'success') {
    echo json_encode(['status' => 'success', 'output' => $output_]);
    // echo json_encode(['status' => 'success', 'output' => $result['output']]);
} else {
    echo json_encode(['status' => 'fail', 'message' =>  $output_ ??'Unknown error']);
    // echo json_encode(['status' => 'fail', 'message' => $result['message'] ?? 'Unknown error']);
}
?>
