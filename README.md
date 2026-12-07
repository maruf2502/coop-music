## Cara Menjalankan Aplikasi Music

Aplikasi Music membutuhkan dua service yang harus dijalankan secara bersamaan, yaitu Laravel sebagai backend utama dan YouTube Music API sebagai layanan untuk mengambil data musik.

### 1. Menjalankan Laravel

Buka terminal pertama (Terminal 1), kemudian jalankan perintah berikut:

```powershell
cd "d:\Percobaan Code\music\music"
php artisan dev --inline
```

Laravel akan berjalan dan siap digunakan.

### 2. Menjalankan YouTube Music API

Buka terminal kedua (Terminal 2), kemudian masuk ke direktori `ytmusic-service` dan aktifkan virtual environment:

```powershell
cd "d:\Percobaan Code\music\music\ytmusic-service"
.\venv\Scripts\Activate.ps1
```

Setelah virtual environment aktif, jalankan API menggunakan Uvicorn:

```powershell
python -m uvicorn app:app --host 127.0.0.1 --port 8001
```

**Alternatif menjalankan API tanpa mengaktifkan virtual environment secara manual:**

Jalankan perintah berikut dari direktori utama project:

```powershell
.\ytmusic-service\venv\Scripts\python.exe -m uvicorn app:app --app-dir ytmusic-service --host 127.0.0.1 --port 8001
```

### 3. Mengakses Aplikasi

Pastikan kedua terminal tetap berjalan selama aplikasi digunakan.

- **Terminal 1:** Laravel Development Server.
- **Terminal 2:** YouTube Music API (Uvicorn).

Jika kedua service berhasil dijalankan, aplikasi Music siap digunakan.
