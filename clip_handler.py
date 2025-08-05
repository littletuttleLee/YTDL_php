# -*- coding: utf-8 -*-

import sys
import os
import subprocess
import json
from datetime import datetime

filename = sys.argv[1]
start_time = sys.argv[2]
end_time = sys.argv[3]

input_path = os.path.join("downloads", f"{filename}")
timestamp = datetime.now().strftime("%Y%m%d%H%M%S")
output_name = f"clip_{timestamp}.mp4"
output_path = os.path.join("downloads", output_name)
sys.stdout.reconfigure(encoding='utf-8')
# print(input_path)

try:
    cmd = [
        "ffmpeg",
        "-ss", start_time,
        "-i",f"\"{input_path}\"",
        "-to", end_time,
        "-c", "copy",
        output_path,
        "-y"
    ]
    result = subprocess.run(cmd , stdout=subprocess.DEVNULL , stderr=subprocess.DEVNULL , text=False)

    if result.returncode == 0 and os.path.exists(output_path):
        print(input_path)
        # print(json.dumps({"status": "success", "output": output_name}))
    else:
        print("ERROR")
        # print(json.dumps({"status": "fail", "message": result}))
except Exception as e:
    print("ERROR")
    # print(json.dumps({"status": "fail", "message": str(e)}))
