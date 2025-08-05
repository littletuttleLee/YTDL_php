<?php
$url = $_GET['url']??"";
?>
<!DOCTYPE html>
<html lang="zh">
<head>
  <meta charset="UTF-8">
  <title>YouTube 轉換工具</title>
  <style>

    body {
      font-family: "Arial", sans-serif;
      background-color: #f9f9f9;
      text-align: center;
      margin: 0;
      padding: 20px;
    }

    .container {
      max-width: 700px;
      margin: 0 auto;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    input[type="text"] {
      width: 100%;
      padding: 10px;
      font-size: 16px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    button {
      padding: 8px 14px;
      margin-top: 8px;
      font-size: 15px;
      border: none;
      border-radius: 6px;
      background-color: #007bff;
      color: white;
      cursor: pointer;
      transition: background-color 0.2s ease;
    }

    button:hover {
      background-color: #0056b3;
    }

    #buttons {
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    #buttons > div {
      display: flex;
      gap: 10px;
    }

    #historyList {
      list-style-type: disc;
      padding-left: 20px;
      text-align: left;
      margin: 10px auto;
      max-width: 500px;
    }

    #historyTable {
      width: 100%;
      max-width: 600px;
      margin: 10px auto;
      border-collapse: collapse;
      text-align: left;
    }

    #historyTable th,
    #historyTable td {
      border: 1px solid #ccc;
      padding: 8px;
    }

    #historyTable td span {
      display: inline-block;
      max-width: 300px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      cursor: pointer;
      color: #007bff;
      text-decoration: underline;
    }

    

    #historyList td button {
      padding: 4px 8px;
      background-color: #dc3545;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }

    #historyList td button:hover {
      background-color: #c82333;
    }

    .delete-cell {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100%;
    }

    .history-section {
      margin-top: 40px;
      padding-top: 20px;
      border-top: 2px solid #ccc;
      max-width: 700px;
      margin-left: auto;
      margin-right: auto;
    }


    
    /* #preview { margin-top: 10px; }
    #buttons { margin-top: 10px; display: none; } */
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

    .input-area {
      display: flex;
      flex-direction: column;
      align-items: center;
      margin: 20px auto;
      width: 100%;
      max-width: 600px;
    }

    .input-group {
      display: flex;
      width: 100%;
      gap: 5px;
      margin-bottom: 10px;
    }

    .input-group input {
      flex: 1;
      padding: 8px;
      font-size: 16px;
    }

    .input-group button {
      padding: 8px;
      font-size: 16px;
    }

    #pasteBtn {
      width: 100%;
      padding: 10px;
      font-size: 16px;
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
      margin-bottom: 20px;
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

  </style>
</head>
<body>
<div class="container">
  <h2>YouTube 轉換工具</h2>
  <?php
    if(isset($_GET['url'])){
      preg_match('/(?:v=|\/)([0-9A-Za-z_-]{11})/', $_GET['url'], $matches);
  ?>
    <!-- <input type="text" id="urlInput" placeholder="輸入 YouTube 連結" style="width: 80%;" value=<?=$_GET['url']?>/> -->
    <div class="input-area">
      <div class="input-group">
        <input type="text" id="urlInput" placeholder="輸入 YouTube 連結" value="<?= $_GET['url'] ?? '' ?>">
        <button onclick="clearInput()">❌</button>
      </div>
      <button id="pasteBtn">貼上📋</button>
    </div>
    
    <!-- <input type="text" id="urlInput" placeholder="輸入 YouTube 連結" style="width: 80%;" value="<?= $_GET['url'] ?? '' ?>" />
    <button onclick="clearInput()">❌</button>
    <button id="pasteBtn" style="position: absolute; right: 0; top: 0; height: 100%; display: none;">貼上📋</button> -->
    <div id="preview" style="margin-top: 10px;">
      <iframe width="560" height="315" src="https://www.youtube.com/embed/<?=$matches[1]?>" frameborder="0" allowfullscreen></iframe>
    </div>
    <div id="buttons" style="margin-top: 10px; flex-direction: column; align-items: center;">
      <div style="display: flex; gap: 10px; margin-bottom: 10px;">
        <button onclick="convert('mp4')">轉換 MP4</button>
        <button onclick="convert('mp3')">轉換 MP3</button>
      </div>
      <button onclick="goToClip()">剪輯</button>
    </div>
  <?php } else { ?>
    <!-- <input type="text" id="urlInput" placeholder="輸入 YouTube 連結" style="width: 80%;"/> -->
    <div class="input-area">
      <div class="input-group">
        <input type="text" id="urlInput" placeholder="輸入 YouTube 連結" value="<?= $_GET['url'] ?? '' ?>">
        <button onclick="clearInput()">❌</button>
      </div>
      <button id="pasteBtn">貼上📋</button>
    </div>

    <div id="preview" style="margin-top: 10px;"></div>
    <div id="buttons" style="margin-top: 10px; flex-direction: column; align-items: center;">
      <div style="display: flex; gap: 10px; margin-bottom: 10px;">
        <button onclick="convert('mp4')">轉換 MP4</button>
        <button onclick="convert('mp3')">轉換 MP3</button>
      </div>
      <button onclick="goToClip()">剪輯</button>
    </div>

    <!-- <div id="buttons" style="margin-top: 10px; display: none;">
      <button onclick="convert('mp3')">轉換 MP3</button>
      <button onclick="goToClip()">剪輯</button>
      <button onclick="convert('mp4')">轉換 MP4</button>
    </div> -->
  <?php } ?>

  <div id="errorMsg" style="color: red; margin-top: 5px; font-size: 14px;"></div>


  <div class="history-section">
    <h3>歷史紀錄</h3>
    <button onclick="if(confirm('確定要刪除全部紀錄嗎?')){clearAllHistory()}">清除全部紀錄 🗑️</button>
    <table id="historyTable">
      <thead>
        <tr>
          <th>影片名稱</th>
          <th>操作</th>
        </tr>
      </thead>
      <tbody id="historyList"></tbody>
    </table>
  </div>


  <!-- <h3>歷史紀錄</h3>
  <button onclick="clearAllHistory()">清除全部紀錄 🗑️</button>
  <ul id="historyList" style="padding-left: 20px; list-style-type: disc;"></ul> -->

  <!-- 彈跳視窗 -->
  <div id="clipModal" style="display: none;">
    <div id="clipModalContent">
      <button onclick="closeModal()" class="close-button">✖</button>

      <!-- Loading 區塊 -->
      <div id="clipLoading">
        <div class="loading-text">處理中...</div>
        <!-- <div class="spinner">🔄</div> -->
        <div class="spinner"></div>
      </div>

      <!-- 剪輯完成 -->
      <div id="clipResult" style="display: none;">
        <div class="result-text">完成，點擊以下連結下載：</div>
        <a id="downloadLink" href="#" download>
          <div class="download-button">下載檔案</div>
        </a>
      </div>
    </div>
  </div>
</div> <!-- container 結束 -->

  <script>
    const input = document.getElementById("urlInput");
    let clipboardText = "";
    let lastDownloadedFile = "";

    input.addEventListener("input", () => {
      const val = input.value;
      const match = val.match(/(?:v=|\/)([0-9A-Za-z_-]{11})/);
      const preview = document.getElementById("preview");
      const buttons = document.getElementById("buttons");

      if (match) {
        // 正常嵌入影片
        preview.innerHTML = `<iframe width="560" height="315" src="https://www.youtube.com/embed/${match[1]}" frameborder="0" allowfullscreen></iframe>`;
        buttons.style.display = "flex";
        showError("");  // 清除錯誤
        saveHistory(match[1]);
        renderHistory();
      } else {
        preview.innerHTML = "";
        buttons.style.display = "none";
        if (val.length > 0) {
          showError("無效的 YouTube 連結，請確認格式是否正確。");
        } else {
          showError(""); // 輸入為空時不顯示錯誤
        }
      }
    });

    function showError(message) {
      document.getElementById("errorMsg").textContent = message;
    }

    function goToClip() {
        const url = input.value;
        if (!url) {
            alert("請輸入 YouTube 連結");
            return;
        }
        showModal();
        window.location.href = "clip.php?url=" + encodeURIComponent(url);
    }

    document.getElementById("pasteBtn").addEventListener("click", async () => {
      try {
        const text = await navigator.clipboard.readText();
        if (text) {
          const input = document.getElementById("urlInput");
          input.value = text;
          input.dispatchEvent(new Event("input")); // 觸發預覽更新
        }
      } catch (err) {
        alert("無法讀取剪貼簿內容，請手動貼上");
      }
    });


    function saveHistory(videoId) {
      let history = JSON.parse(localStorage.getItem("ytHistory") || "[]");
      if (!history.includes(videoId)) {
        history.unshift(videoId); // 放在最前
        if (history.length > 10) history = history.slice(0, 10); // 最多保留10筆
        localStorage.setItem("ytHistory", JSON.stringify(history));
      }
    }

    function renderHistory() {
      const tbody = document.getElementById("historyList");
      tbody.innerHTML = "";

      const history = JSON.parse(localStorage.getItem("ytHistory") || "[]");

      history.forEach(videoId => {
        fetch(`https://www.youtube.com/oembed?url=https://www.youtube.com/watch?v=${videoId}&format=json`)
          .then(res => res.ok ? res.json() : Promise.reject())
          .then(data => {
            const row = document.createElement("tr");

            const truncatedTitle = data.title.length > 30 ? data.title.slice(0, 30) + "..." : data.title;

            const titleCell = document.createElement("td");
            const titleSpan = document.createElement("span");
            titleSpan.textContent = truncatedTitle;
            titleSpan.title = data.title; // 顯示完整標題
            titleSpan.onclick = () => {
              window.location.href = `?url=https://www.youtube.com/watch?v=${videoId}`;
            };
            titleCell.appendChild(titleSpan);

            const actionCell = document.createElement("td");
            const delBtn = document.createElement("div");
            delBtn.className = "delete-cell";
            delBtn.innerHTML = `
              <button class="delete-button" onclick="deleteHistoryItem('${videoId}')">✖</button>
            `;
            // const delBtn = document.createElement("button");
            // delBtn.textContent = "✖";
            // delBtn.onclick = () => {
            //   deleteHistoryItem(videoId);
            // };
            actionCell.appendChild(delBtn);

            row.appendChild(titleCell);
            row.appendChild(actionCell);
            tbody.appendChild(row);
          }).catch(() => {
            const row = document.createElement("tr");
            row.innerHTML = `
              <td><span onclick="window.location.href='?url=https://www.youtube.com/watch?v=${videoId}'"
                        title="${videoId}">https://www.youtube.com/watch?v=${videoId}</span>
              </td>
              <td>
                  <div class="delete-cell">
                    <button class="delete-button" onclick="deleteHistoryItem('${videoId}')">✖</button>
                  </div>
              </td>
            `;
            tbody.appendChild(row);
          });
      });

    }

    function deleteHistoryItem(videoId) {//刪除紀錄
      let history = JSON.parse(localStorage.getItem("ytHistory") || "[]");
      history = history.filter(id => id !== videoId);
      localStorage.setItem("ytHistory", JSON.stringify(history));
      renderHistory();
    }

    function clearAllHistory() {//情除所有紀錄
      localStorage.removeItem("ytHistory");
      renderHistory();
    }



    function convert(format) {//轉換影片
      const url = input.value;
      const formData = new URLSearchParams();
      formData.append("url", url);
      formData.append("format", format);
      showModal();

      fetch("convert.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: formData.toString()
      })
    //   .then(res => console.log(res));
      .then(res => res.json())
      .then(data => {
        if (data.status === 1) {
            // console.log(data);
            showDownloadLink(data.file, data.name);
            // document.getElementById("result").innerHTML =
            // `<p>轉換成功：${data.name}</p><a href="${data.file}" download>下載 ${format.toUpperCase()}</a>`;
        } else {
          alert("轉換失敗：" + data.message);
        }
      });
    }

    function clearInput() {
      input.value = "";
      showError("");
      document.getElementById("preview").innerHTML = "";
      document.getElementById("buttons").style.display = "none";
    }

    function showModal() {
      document.getElementById("clipModal").style.display = "flex";
      document.getElementById("clipLoading").style.display = "block";
      document.getElementById("clipResult").style.display = "none";
    }

    function showDownloadLink(downloadUrl, filename) {
      document.getElementById("clipLoading").style.display = "none";
      document.getElementById("clipResult").style.display = "block";
      const link = document.getElementById("downloadLink");
      link.href = downloadUrl;
      link.download = filename;
      
      lastDownloadedFile = downloadUrl;
    }

    // function closeModal() {
    //   document.getElementById("clipModal").style.display = "none";
    // }

    function closeModal() {
      document.getElementById("clipModal").style.display = "none";
      

      if (lastDownloadedFile) {
        fetch('delete_clip.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({ path: lastDownloadedFile })
        })
        .then(res => res.json())
        .then(data => {
          console.log("伺服器刪除結果：", data.status);
        });

        lastDownloadedFile = null;
      }
    }

    window.onload = function() {
      renderHistory();
    };
  </script>
</body>
</html>
