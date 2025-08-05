import sys
import json
import yt_dlp
import os
import uuid

url = sys.argv[1]
uid = str(uuid.uuid4())
output_dir = os.path.join(os.getcwd(), "downloads")
os.makedirs(output_dir, exist_ok=True)
output_template = os.path.join(output_dir, '%(title)s.%(ext)s')#f"{uid}.%(ext)s"
sys.stdout.reconfigure(encoding='utf-8')

class MyLogger(object):
    def debug(self, msg):
        pass
    def warning(self, msg):
        pass
    def error(self, msg):
        pass

ydl_opts = {
    'format': 'bestvideo[ext=mp4]+bestaudio[ext=m4a]/mp4',
    'outtmpl': output_template,
    'noplaylist': True,
    'quiet': False,
    'no_warnings': True,
    'progress_hooks': [],
    'logger': MyLogger(),
}

try:
    with yt_dlp.YoutubeDL(ydl_opts) as ydl:
        info = ydl.extract_info(url, download=True)
        # filename = ydl.prepare_filename(info).replace(".webm", ".mp4").replace(".mkv", ".mp4")
        # if os.path.exists(filename):
        #     print(json.dumps({"status": 1, "filename": os.path.basename(filename)}))
        # else:
        #     raise Exception("File not created")
        print(json.dumps({"status": 1, "filename": f"{info['title']}.mp4"}, ensure_ascii=False))
except Exception as e:
    print(json.dumps({"status": 0, "error": str(e)}))
