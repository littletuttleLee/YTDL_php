import sys
import os
import glob
from yt_dlp import YoutubeDL
from yt_dlp.utils import sanitize_filename

MAX_FILES = 50
download_dir = os.path.join(os.getcwd(), "downloads")
os.makedirs(download_dir, exist_ok=True)
sys.stdout.reconfigure(encoding='utf-8')

def cleanup_old_files():
    files = glob.glob(os.path.join(download_dir, '/*'))
    if len(files) > MAX_FILES:
        # 根據修改時間排序，刪除最舊的前 N 個
        files.sort(key=lambda x: os.path.getmtime(x))
        to_delete = len(files) - MAX_FILES
        for f in files[:to_delete]:
            try:
                os.remove(f)
            except Exception:
                pass  # 可選擇記錄錯誤

class MyLogger(object):
    def debug(self, msg):
        pass
    def warning(self, msg):
        pass
    def error(self, msg):
        pass

url = sys.argv[1]
format_type = sys.argv[2] if len(sys.argv) > 2 else "mp3"

output_path = os.path.join(os.getcwd(), "downloads")
os.makedirs(output_path, exist_ok=True)



if format_type == "mp3":
    ydl_opts = {
        'ffmpeg_location': os.path.join(os.getcwd(), 'ffmpeg.exe'),
        'format': 'bestaudio/best',
        'outtmpl': os.path.join(output_path, '%(title)s.%(ext)s'),
        'postprocessors': [{
            'key': 'FFmpegExtractAudio',
            'preferredcodec': 'mp3',
            'preferredquality': '192',
        }],
        # 'postprocessor_args': [
        #     '-filter:a', 'volume=0.3'
        # ],
        'noplaylist': True,
        'quiet': False,
        'no_warnings': True,
        'progress_hooks': [],
        'logger': MyLogger(),
    }
else:  # mp4
    ydl_opts = {
        'ffmpeg_location': os.path.join(os.getcwd(), 'ffmpeg.exe'),
        'format': 'bestvideo[ext=mp4]+bestaudio[ext=m4a]/mp4',
        # 'postprocessor_args': ['-filter:a', 'volume=0.3'],
        'outtmpl': os.path.join(output_path, '%(title)s.%(ext)s'),
        'noplaylist': True,
        'quiet': False,
        'no_warnings': True,
        'progress_hooks': [],
        'logger': MyLogger(),
    }

try:
    with YoutubeDL(ydl_opts) as ydl:
        info = ydl.extract_info(url, download=False)  # ❗ 不下載，先取資訊
        title = info['title'].replace("|","").replace("\\","")
        filename = f"{title}.{format_type}"

        # 更新 outtmpl 選項
        ydl.params['outtmpl'] = os.path.join(output_path, f"{title}.%(ext)s")

    with YoutubeDL(ydl_opts) as ydl:
        info = ydl.extract_info(url)
        # 推斷真實檔名
        if format_type == "mp3":
            filename = f"{title}.mp3"
        else:
            filename = f"{title}.mp4"


    # with YoutubeDL(ydl_opts) as ydl:
    #     ydl.download([url])
        cleanup_old_files()

        print(filename)  # ✅ 成功
except Exception as e:
    print(str(e))  # ❌ 失敗
