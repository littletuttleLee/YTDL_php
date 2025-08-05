<?php
if (!isset($_GET['url'])) {
    die("Missing YouTube URL");
}

$yt_url = $_GET['url'];
// $command = escapeshellcmd("python convert_clip.py " . escapeshellarg($yt_url));
$output = exec("python convert_clip.py " . escapeshellarg($yt_url),$output,$status);
// $output = shell_exec($command);
// print_r($output);

$result = json_decode($output, true);

if (!isset($result['status']) || $result['status'] != 1 || !isset($result['filename'])) {
    die("<h2>轉換失敗，請返回重新嘗試。</h2>");
}

$filename = htmlspecialchars($result['filename']);
?>

<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="UTF-8">
  <title>剪輯影片</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f9f9f9;
      margin: 20px;
      color: #333;
    }

    #videoContainer {
      max-width: 800px;
      margin: auto;
    }

    video {
      width: 100%;
      background: black;
    }

    #currentTimeDisplay {
      text-align: center;
      font-size: 16px;
      margin-top: 8px;
      font-weight: bold;
    }

    #controls {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 10px;
    }

    #controls button {
      background: none;
      border: none;
      font-size: 16px;
      padding: 6px 10px;
      cursor: pointer;
      color: #007BFF;
      transition: color 0.2s ease;
    }

    #controls button:hover {
      color: #0056b3;
    }

    #volumeContainer {
      display: flex;
      align-items: center;
    }

    #volumeContainer input {
      margin-left: 8px;
    }

    #timelineContainer {
      position: relative;
      height: 30px;
      margin-top: 15px;
      user-select: none;
      -webkit-user-select: none;
      -ms-user-select: none;
    }

    #timeline {
      width: 100%;
      height: 8px;
      background: #ddd;
      border-radius: 4px;
      position: relative;
    }

    #rangeHighlight {
      position: absolute;
      height: 8px;
      background: #7cc6fe;
      border-radius: 4px;
      z-index: 1;
    }

    .thumb {
      width: 12px;
      height: 20px;
      background: #007bff;
      position: absolute;
      top: -6px;
      cursor: pointer;
      border-radius: 2px;
      z-index: 2;
    }

    .time-input-wrapper {
      display: flex;
      justify-content: space-between;
      margin-top: 20px;
      gap: 20px;
    }

    .time-group {
      display: flex;
      flex-direction: column;
      flex: 1;
      align-items: center;
    }

    .time-group label {
      font-weight: bold;
      margin-bottom: 5px;
    }

    .time-fields {
      display: flex;
      align-items: center;
      gap: 4px;
    }

    .time-fields input {
      width: 45px;
      text-align: center;
      padding: 4px;
      border: none;
      border-bottom: 2px solid #ccc;
      background: transparent;
      font-size: 14px;
    }

    .time-fields input:focus {
      outline: none;
      border-bottom-color: #007BFF;
    }

    .time-separator {
      font-weight: bold;
      margin: 0 2px;
    }

    .time-reset-btn {
      margin-top: 6px;
      background: none;
      border: none;
      color: #007BFF;
      cursor: pointer;
      font-size: 14px;
      transition: color 0.2s ease;
    }

    .time-reset-btn:hover {
      color: #0056b3;
    }

    #durationDisplay {
      margin-top: 15px;
      text-align: center;
      font-weight: bold;
    }

    button {
      border: none;
      background-color: #007BFF;
      color: white;
      padding: 6px 12px;
      border-radius: 4px;
      cursor: pointer;
      transition: background-color 0.2s ease;
    }

    button:hover {
      background-color: #0056b3;
    }

    /* 彈跳視窗背景遮罩（預設不顯示） */
    #clipModal {
      display: none; /* 預設關閉 */
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.6);
      z-index: 1000;
      align-items: center;
      justify-content: center;
      color: white;
    }

    /* 彈窗內容（也預設不顯示） */
    #clipModalContent {
      display: none; /* 預設關閉 */
      position: relative;
      background: black;
      padding: 20px;
      border-radius: 10px;
      text-align: center;
      width: 90%;
      max-width: 400px;
      height: 300px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }

    /* 關閉按鈕 */
    .close-button {
      position: absolute;
      top: 5px;
      right: 10px;
      background: transparent;
      color: white;
      border: none;
      font-size: 18px;
      cursor: pointer;
    }

    /* Loading 區塊 */
    #clipLoading {
      text-align: center;
    }

    .loading-text {
      font-size: 20px;
    }

    .spinner {
      margin-top: 10px;
    }

    /* 結果區塊置中 */
    #clipResult div , #clipResult a {
      display: none;
      width: 100%;
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }

    .result-text {
      margin-bottom: 10px;
      text-align: center;
    }

    #clipResult a {
      color: #00f;
    }
    .download-button {
      background-color: #00aaff;
      color: white;
      padding: 10px 20px;
      font-size: 16px;
      border-radius: 6px;
      box-shadow: 0 2px 8px rgba(0, 170, 255, 0.4);
      text-align: center;
      cursor: pointer;
      transition: background-color 0.2s ease;
    }

    .download-button:hover {
      background-color: #008ecc;
    }

    .spinner {
      width: 40px;
      height: 40px;
      border: 4px solid #ccc;
      border-top: 4px solid #3498db; /* 藍色部分 */
      border-radius: 50%;
      animation: spin 1s linear infinite;
      margin: auto; /* 置中 */
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    /* body { font-family: Arial, sans-serif; margin: 20px; background: #f9f9f9; }
    #videoContainer { position: relative; max-width: 800px; margin: auto; }
    video { width: 100%; display: block; background: black; }
    #controls { display: flex; align-items: center; justify-content: space-between; margin-top: 10px; }
    #controls button { padding: 6px 12px; margin-right: 5px; }
    #timeInputs, #timelineContainer, #durationDisplay { margin-top: 10px; display: flex; justify-content: space-between; align-items: center; }
    #timelineContainer { position: relative; height: 30px; }
    #timeline { width: 100%; height: 8px; background: #ddd; border-radius: 4px; position: relative; }
    #rangeHighlight { position: absolute; height: 8px; background: #7cc6fe; border-radius: 4px; z-index: 1; }
    .thumb { width: 12px; height: 20px; background: #007bff; position: absolute; top: -6px; cursor: pointer; border-radius: 2px; z-index: 2; }
    input[type="text"] { width: 120px; padding: 4px; text-align: center; }
    #volumeContainer { display: flex; align-items: center; }
    #volumeContainer input { margin-left: 8px; } */
  </style>
</head>
<body>

<a href="index.php?url=<?=$yt_url?>">
  <button style="padding: 6px 12px; border: none; background-color: #007BFF; color: white; border-radius: 4px; cursor: pointer;"  title="返回主頁" onclick="un_flie('<?=$filename?>')">
    返回首頁
  </button>
</a>
<div id="videoContainer">
<h2 style="text-align: center; margin-bottom: 15px;"><?=$filename?></h2>
  <video id="video" playsinline></video>
  <div id="currentTimeDisplay" title="目前影片播放時間">00:00:00.00</div>
  <div style="margin-top:10px;">
    <input type="range" id="progressBar" min="0" step="0.01" value="0" style="width:100%;" title="影片播放進度，可拖曳移動">
  </div>
  <div id="controls">
    <div>
      <button id="rewind" title="倒退 5 秒">⏪ 5秒</button>
      <button id="playPause" title="播放 / 暫停影片">▶</button>
      <button id="restart" title="從頭播放影片">🟦</button>
      <button id="forward" title="快轉 5 秒">⏩ 5秒</button>
    </div>
    <div id="volumeContainer">
      <button id="muteBtn" title="靜音 / 取消靜音">🔊</button>
      <input type="range" id="volume" min="0" max="1" step="0.01" value="1" title="調整音量大小">
    </div>
  </div>

  <div id="timelineContainer">
    <div id="timeline">
      <div id="rangeHighlight"></div>
      <div id="startThumb" class="thumb" title="拖曳設定剪輯開始位置"></div>
      <div id="endThumb" class="thumb" title="拖曳設定剪輯結束位置"></div>
    </div>
  </div>

  <div class="time-input-wrapper">
  <div class="time-group">
    <label for="startHour">開始時間</label>
    <div class="time-fields">
      <input id="startHour" type="number" min="0" placeholder="時" onchange="syncFromInput()" title="設定剪輯開始『時』">
      <span class="time-separator">:</span>
      <input id="startMin" type="number" min="0" max="59" placeholder="分" onchange="syncFromInput()" title="設定剪輯開始『分』">
      <span class="time-separator">:</span>
      <input id="startSec" type="number" min="0" max="59" placeholder="秒" onchange="syncFromInput()" title="設定剪輯開始『秒』">
      <span class="time-separator">.</span>
      <input id="startMs" type="number" min="0" max="9" placeholder="毫秒" onchange="syncFromInput()" title="設定剪輯開始『毫秒』">
    </div>
    <span>
      <button onclick="setStartFromCurrent()" title="將當前播放時間設為開始點">定位開始</button>
      <button class="time-reset-btn" onclick="resetStartTime()" title="重設剪輯開始時間">🔄️</button>
    </span>
    
  </div>

  <div class="time-group">
    <label for="endHour">結束時間</label>
    <div class="time-fields">
      <input id="endHour" type="number" min="0" placeholder="時" onchange="syncFromInput()" title="設定剪輯結束『時』">
      <span class="time-separator">:</span>
      <input id="endMin" type="number" min="0" max="59" placeholder="分" onchange="syncFromInput()" title="設定剪輯結束『分』">
      <span class="time-separator">:</span>
      <input id="endSec" type="number" min="0" max="59" placeholder="秒" onchange="syncFromInput()" title="設定剪輯結束『秒』">
      <span class="time-separator">.</span>
      <input id="endMs" type="number" min="0" max="99" placeholder="毫秒" onchange="syncFromInput()" title="設定剪輯結束『毫秒』">
    </div>
    <span>
      <button onclick="setEndFromCurrent()" title="將當前播放時間設為結束點">定位結束</button>
      <button class="time-reset-btn" onclick="resetEndTime()" title="重設剪輯結束時間">🔄️</button>
    </span>
    
  </div>
</div>


    <!-- <label>開始時間：<input type="text" id="startTime" value="00:00:00.00"></label>
    <label>結束時間：<input type="text" id="endTime" value="00:00:00.00"></label> -->

    <div id="durationDisplay">剪輯長度：<span id="clipDuration">0 秒</span></div>
  </div>

  <div style="margin-top: 20px; text-align: center;">
    <button onclick="submitClip('<?=$filename?>','mp4')" id="clipMp4Btn" title="下載剪輯片段為 MP4 格式">下載 MP4</button>
    <button onclick="submitClip('<?=$filename?>','mp3')" id="clipMp3Btn" title="下載剪輯片段為 MP3 格式">下載 MP3</button>
  </div>

</div>

<!-- Modal -->
<div id="clipModal">
  <div id="clipModalContent">
    <button onclick="closeModal()" class="close-button">✖</button>

    <!-- Loading 區塊 -->
    <div id="clipLoading">
      <div class="loading-text">剪輯中...</div>
      <div class="spinner"></div>
    </div>

    <!-- 剪輯完成 -->
    <div id="clipResult">
      <div class="result-text">剪輯完成，點擊以下連結下載：</div>
      <a id="downloadLink" href="#" download>
        <div class="download-button">下載檔案</div>
      </a>
    </div>
  </div>
</div>
<!-- <div id="clipModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
     background:rgba(0,0,0,0.6); z-index:1000; align-items:center; justify-content:center; color:white;">
  <div id="clipModalContent" style="position: relative; background:black; padding:20px; border-radius:10px; text-align:center;">
    <button onclick="closeModal()" style="position: absolute; top: 5px; right: 10px; background: transparent; color: white; border: none; font-size: 18px; cursor: pointer;">✖</button>
    <div id="clipLoading">
      <div style="font-size:20px;">剪輯中...</div>
      <div class="spinner" style="margin-top:10px;">🔄</div>
    </div>
    <div id="clipResult" style="display:none;">
      <div>剪輯完成，點擊以下連結下載：</div>
      <a id="downloadLink" href="#" download style="color: #00f;">下載檔案</a>
    </div>
  </div>
</div> -->
<!-- <div id="clipModalContent" style="position: relative; background:black; padding:20px; border-radius:10px; text-align:center;">
  <button onclick="closeModal()" style="position: absolute; top: 5px; right: 10px; background: transparent; color: white; border: none; font-size: 18px; cursor: pointer;">✖</button>
  <div id="clipLoading">
    <div style="font-size:20px;">剪輯中...</div>
    <div class="spinner" style="margin-top:10px;">🔄</div>
  </div>
  <div id="clipResult" style="display:none;">
    <div>剪輯完成，點擊以下連結下載：</div>
    <a id="downloadLink" href="#" download style="color: #00f;">下載檔案</a>
  </div>
</div> -->


<script>
const video = document.getElementById('video');
const playPauseBtn = document.getElementById('playPause');
const restartBtn = document.getElementById('restart');
const rewindBtn = document.getElementById('rewind');
const forwardBtn = document.getElementById('forward');
// const startTimeInput = document.getElementById('startTime');
// const endTimeInput = document.getElementById('endTime');
const startThumb = document.getElementById('startThumb');
const endThumb = document.getElementById('endThumb');
const rangeHighlight = document.getElementById('rangeHighlight');
const timeline = document.getElementById('timeline');
const clipDurationDisplay = document.getElementById('clipDuration');
const volumeSlider = document.getElementById('volume');
const muteBtn = document.getElementById('muteBtn');

let draggingThumb = null;
let videoDuration = 0;
let startPercent = 0;
let endPercent = 1;
let startSec = 0;
let endSec = 0;
let isPlaying = false;
let lastVolume = 1;

// function parseTime(str) {
//   const match = str.match(/(\d+):(\d+):(\d+\.?\d*)/);
//   if (!match) return 0;
//   return parseInt(match[1]) * 3600 + parseInt(match[2]) * 60 + parseFloat(match[3]);
// }

function getTimeFromInputs(prefix) {
  const h = parseInt(document.getElementById(`${prefix}Hour`).value) || 0;
  const m = parseInt(document.getElementById(`${prefix}Min`).value) || 0;
  const s = parseInt(document.getElementById(`${prefix}Sec`).value) || 0;
  const ms = parseInt(document.getElementById(`${prefix}Ms`).value) || 0;
  return h * 3600 + m * 60 + s + ms / 10;
}

function setInputsFromTime(prefix, time) {
  const h = Math.floor(time / 3600);
  const m = Math.floor((time % 3600) / 60);
  const s = Math.floor(time % 60);
  const ms = Math.round((time - Math.floor(time)) * 10);
  document.getElementById(`${prefix}Hour`).value = h;
  document.getElementById(`${prefix}Min`).value = m;
  document.getElementById(`${prefix}Sec`).value = s;
  document.getElementById(`${prefix}Ms`).value = ms;
}

// startTimeInput.addEventListener('change', syncFromInput);
// endTimeInput.addEventListener('change', syncFromInput);

function syncFromInput() {
  startSec = getTimeFromInputs("start");
  endSec = getTimeFromInputs("end");
  // startSec = parseTime(startTimeInput.value);
  // endSec = parseTime(endTimeInput.value);
  applyTimeConstraints();
}

function formatTime(seconds) {
  const h = Math.floor(seconds / 3600).toString().padStart(2, '0');
  const m = Math.floor((seconds % 3600) / 60).toString().padStart(2, '0');
  const s = (seconds % 60).toFixed(1).padStart(4, '0');
  return `${h}:${m}:${s}`;
}

function updateClipDuration() {//影片總時間
  const duration = Math.max(endSec - startSec, 0);
  clipDurationDisplay.textContent = formatTime(duration.toFixed(2));
}

function applyTimeConstraints() {//同步
  if (startSec >= endSec) {
    if (startSec + 1 <= videoDuration) endSec = startSec + 1;
    else startSec = Math.max(endSec - 10, 0);
  }
  if (startSec < 0) startSec = 0;
  if (endSec > videoDuration) endSec = videoDuration;

  setInputsFromTime("start",startSec);//輸入框
  setInputsFromTime("end",endSec);
  updateThumbs();//時間軸
  updateClipDuration();//總時間
}

function updateThumbs() {
  startPercent = startSec / videoDuration;
  endPercent = endSec / videoDuration;
  const width = timeline.offsetWidth;
  startThumb.style.left = `${startPercent * width}px`;
  endThumb.style.left = `${endPercent * width}px`;
  rangeHighlight.style.left = `${startPercent * width}px`;
  rangeHighlight.style.width = `${(endPercent - startPercent) * width}px`;
}

function resetStartTime() {
  startSec=0;
  video.currentTime = 0;
  applyTimeConstraints();
}

function resetEndTime() {
  endSec=video.duration;
  video.currentTime = startSec;
  applyTimeConstraints();
}

function setStartFromCurrent() {
  startSec = video.currentTime;
  applyTimeConstraints();
  document.getElementById('progressBar').max = endSec - startSec;
  document.getElementById('progressBar').value = video.currentTime - startSec;
}

function setEndFromCurrent() {
  endSec = video.currentTime;
  applyTimeConstraints();
  document.getElementById('progressBar').max = endSec - startSec;
  document.getElementById('progressBar').value = video.currentTime - startSec;
}

function closeModal() {//關閉彈跳視窗
  document.getElementById('clipModal').style.display = 'none';
  
  // 發送請求通知後端刪除檔案
  const downloadHref = document.getElementById('downloadLink').getAttribute('href');
  un_flie(downloadHref);
}

function un_flie(name){
  if (name) {
    fetch('delete_clip.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ path: name })
    });
  }
}

function submitClip(name,format) {//剪輯影片丟給後端處理
  const formData = new URLSearchParams();
  const duration = Math.max(endSec - startSec, 0);
  formData.append("filename",name);
  formData.append("start",getTimeFromInputs('start'));
  formData.append("time",formatTime(duration.toFixed(2)));
  // formData.append("end",getTimeFromInputs('end'));
  formData.append("format",format);
  
  // const start = getTimeFromInputs('start');
  // const end = getTimeFromInputs('end');
  document.getElementById('clipModal').style.display = 'flex';
  document.getElementById('clipLoading').style.display = 'block';
  document.getElementById('clipResult').style.display = 'none';
  currentFileName = name;
  fetch('clip_handler.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    // headers: { 'Content-Type': 'application/json' },
    body: formData.toString()
    // body: JSON.stringify({ filename: currentFileName, start, end })
  })
  .then(res => res.json())
  .then(data => {
    if (data.status === 'success') {
      // alert('剪輯完成！');
      
      document.getElementById('clipLoading').style.display = 'none';
      document.getElementById('clipResult').style.display = 'block';
      document.getElementById('downloadLink').href = `downloads/${data.output}`;
      
      document.getElementById('downloadLink').download = format=="mp4"?"clip_<?=$filename?>":"clip_<?=$filename?>".replace("mp4","mp3");
      // window.open(`downloads/${data.output}`, '_blank');
    } else {
      alert('剪輯失敗！\n',data.message);
      document.getElementById('clipModal').style.display = 'none';
    }
  });
}




volumeSlider.addEventListener('input', () => {//音量
  // console.log(volumeSlider.value);
  video.volume = volumeSlider.value;
  // video.volume = 0.1;
});

playPauseBtn.addEventListener('click', () => {//暫停播放
  play_pause();
});

function play_pause(){
  if (isPlaying) {
    video.pause();
    isPlaying = false;
    playPauseBtn.textContent = '▶';
  } else {
    // video.currentTime = startSec;
    video.play();
    isPlaying = true;
    playPauseBtn.textContent = '⏸';
  }
}

restartBtn.addEventListener('click', () => {//中止
  video.pause();
  video.currentTime = startSec;
  isPlaying = false;
  playPauseBtn.textContent = '▶';
});


volumeSlider.value = lastVolume;
video.volume = lastVolume;

muteBtn.addEventListener('click', () => {
    if (video.muted || video.volume === 0) {
        video.muted = false;
        video.volume = lastVolume;
        volumeSlider.value = lastVolume;
        muteBtn.textContent = "🔊";
    } else {
        video.muted = true;
        lastVolume = video.volume;
        video.volume = 0;
        volumeSlider.value = 0;
        muteBtn.textContent = "🔇";
    }
});

volumeSlider.addEventListener('input', () => {
    const val = parseFloat(volumeSlider.value);
    video.volume = val;
    video.muted = val === 0;
    muteBtn.textContent = (val === 0) ? "🔇" : "🔊";
});

video.addEventListener('ended', () => {//影片結束從開始點重新開始
  console.log("影片結束");
  video.pause(); // 避免自動播放，依需求可呼叫 video.play()
  video.currentTime = startSec;
  addEventListener(); // 更新播放按鈕樣式
});

rewindBtn.addEventListener('click', () => {//退回5秒
  if(video.currentTime - 5 < startSec){
    video.currentTime = startSec;
  }else{
    video.currentTime = Math.max(video.currentTime - 5, 0);
  }
});

forwardBtn.addEventListener('click', () => {//前進5秒
  if(video.currentTime + 5 > endSec){
    video.currentTime = endSec;
  }else{
    video.currentTime = Math.min(video.currentTime + 5, videoDuration);
  }
});

// 鍵盤快捷鍵 i/o 控制
document.addEventListener('keydown', function (e) {
  if (e.target.tagName === 'INPUT') return; // 避免輸入框影響

  if (e.key === 'i' || e.key === 'I') {
    setStartFromCurrent();
  } else if (e.key === 'o' || e.key === 'O') {
    setEndFromCurrent();
  }
});

document.addEventListener('keydown', (e) => {//空白鍵暫停播放
  if (e.code === 'Space' && document.activeElement.tagName !== 'INPUT') {
    play_pause();
    // e.preventDefault();
    // if (video.paused) {
    //   video.play();
    // } else {
    //   video.pause();
    // }
    // updatePlayButtonLabel();
  }
});

video.addEventListener('timeupdate', () => {
  document.getElementById('progressBar').max = endSec - startSec;
  document.getElementById('progressBar').value = video.currentTime - startSec;
});

document.getElementById('progressBar').addEventListener('input', (e) => {
  video.currentTime = startSec + parseFloat(e.target.value);
});


function onThumbMove(e) {
  const rect = timeline.getBoundingClientRect();
  const pos = (e.clientX - rect.left) / rect.width;
  if (draggingThumb === startThumb) {
    startSec = Math.min(Math.max(pos * videoDuration, 0), endSec);
  } else {
    endSec = Math.max(Math.min(pos * videoDuration, videoDuration), startSec);
  }
  applyTimeConstraints();
  video.currentTime = draggingThumb === startThumb ? startSec : endSec;
}

[startThumb, endThumb].forEach(thumb => {
  thumb.addEventListener('mousedown', e => {
    draggingThumb = e.target;
    document.addEventListener('mousemove', onThumbMove);
    document.addEventListener('mouseup', () => {
      draggingThumb = null;
      document.removeEventListener('mousemove', onThumbMove);

      // ✅ 如果是拖動 endThumb，放開時回到 startSec
      if (e.target === endThumb) {
        video.currentTime = startSec;
      }
    }, { once: true });
  });
});

video.addEventListener('timeupdate', () => {
    const t = video.currentTime;
    document.getElementById('currentTimeDisplay').textContent = formatTime(t);
  if (video.currentTime >= endSec) {
    video.currentTime = startSec;
    video.pause();
    isPlaying = false;
    playPauseBtn.textContent = '▶';
  }
});


// 初始化影片載入與時間設定
video.src = "downloads/<?= $filename ?>";
video.addEventListener('loadedmetadata', () => {
  videoDuration = video.duration;
  endSec = videoDuration;
  setInputsFromTime("end",endSec);
  applyTimeConstraints();
});
</script>

</body>
</html>

