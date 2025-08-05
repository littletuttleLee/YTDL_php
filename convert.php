<?php
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['url']) && isset($_POST['format'])) {
    $url = escapeshellarg($_POST['url']);
    $format = escapeshellarg($_POST['format']);
    $cmd = "python converter.py $url $format";
    exec($cmd, $output, $statusCode);

    if (!$url) {
        echo json_encode(["status" => 0, "message" => "缺少 URL"]);
        exit;
    }
    
    $lastLine = end($output);
    
    if ($lastLine !== "ERROR") {

        $filepath = "downloads/" . $lastLine;
        echo json_encode([
            "status" => 1,
            "file" => $filepath,
            "name" => $lastLine
        ]);
        exit;
        if (file_exists($filepath)) {
            echo json_encode([
                "status" => 1,
                "file" => $filepath,
                "name" => $lastLine
            ]);
            exit;
        }

        // $ext = $format === "'mp3'" ? "mp3" : "mp4";
        // $files = glob("downloads/*.$ext");
        // if (empty($files)) {
        //     echo json_encode(["status" => 0, "message" => "找不到轉換後的檔案"]);
        //     exit;
        // }

        // usort($files, fn($a, $b) => filemtime($b) - filemtime($a));
        // $latestFile = $files[0];
        // $filename = basename($latestFile);

        // echo json_encode([
        //     "status" => 1,
        //     "file" => "downloads/" . $filename,
        //     "name" => $filename
        // ]);
    } else {
        echo json_encode(["status" => 0, "message" => "Python 轉換失敗"]);
    }
    exit;
}


// header('Content-Type: application/json');

// if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['url'])) {
//     $url = escapeshellarg($_POST['url']);
//     $cmd = "python converter.py $url";
//     exec($cmd, $output, $status);

//     $lastLine = trim(basename("downloads/"));//end($output)

//     // echo json_encode({[
//     //     "status" => $status,
//     //     "file" => "downloads/" . $lastLine
//     // ]})

//     if ($status === 0) {// && preg_match('/\.mp3$/', $lastLine)
//         echo json_encode([
//             "status" => "success",
//             "file" => "downloads/" . $lastLine
//         ]);
//     } else {
//         echo json_encode([
//             "status" => "error",
//             "message" => implode("\n", $output)
//         ]);
//     }
//     exit;
// }
