1. Terminal 1 — Jalankan Laravel (php artisan)

cd "d:\Percobaan Code\music\music"
php artisan dev --inline

2. Terminal 2 — Aktifkan venv & Jalankan API YouTube Music

cd ytmusic-service
.\venv\Scripts\Activate.ps1
python -m uvicorn app:app --host 127.0.0.1 --port 8001

atau

.\ytmusic-service\venv\Scripts\python.exe -m uvicorn app:app --app-dir ytmusic-service --host 127.0.0.1 --port 8001
