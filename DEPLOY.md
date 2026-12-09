# Deploy TitipOS ke web (Render)

Pilihan paling sedikit langkah manual: **Render** dengan Docker + PostgreSQL. Render mengambil
kode langsung dari GitHub, membuat HTTPS otomatis, dan database dibuat dari satu file `render.yaml`.

## Yang sudah disiapkan di repo

| File | Fungsi |
| --- | --- |
| `Dockerfile` | Image PHP 8.3 + Apache, document root ke `public/`, ekstensi `pdo_pgsql` |
| `docker/entrypoint.sh` | Ikut `PORT` dari platform, jalankan migrasi, cache produksi |
| `render.yaml` | Blueprint: 1 web service + 1 database PostgreSQL |
| `app/Console/Commands/SeedIfEmpty.php` | Isi data awal hanya saat database masih kosong |

## Langkah deploy

1. **Push kode ke GitHub** (repo ini sudah punya `origin`):

   ```bash
   git add .
   git commit -m "Tambah konfigurasi deploy"
   git push
   ```

2. Buka [dashboard.render.com](https://dashboard.render.com) → **New +** → **Blueprint** →
   hubungkan akun GitHub → pilih repo **TitipOS** → **Apply**.

3. Render akan meminta dua nilai (kolom `sync: false` di `render.yaml`):
   - **APP_KEY** — buat di komputermu yang punya PHP 8.3:
     `php artisan key:generate --show` lalu salin hasil `base64:...`
   - **APP_URL** — isi `https://titipos.onrender.com` (kalau nama itu sudah dipakai,
     Render menambahkan akhiran; pakai URL final yang tertulis di dashboard).

4. Tunggu build selesai (±3–5 menit). Saat container pertama kali jalan, `entrypoint.sh`
   otomatis menjalankan migrasi dan seeding, jadi tidak perlu terminal.

5. Buka URL aplikasi, login dengan akun demo (`admin@example.com` / `password`).
   **Segera ganti password akun demo** lewat menu pengguna.

## Update aplikasi

`git push` ke branch `main` → Render deploy otomatis. Migrasi dijalankan ulang, seeding
dilewati karena database sudah berisi user.

## Alternatif tanpa kartu kredit: Railway

Render kadang meminta verifikasi kartu meski paketnya gratis. Kalau tidak mau memakai kartu,
**Railway** memakai `Dockerfile` yang sama dan Free plan-nya tidak memerlukan kartu
($5 pemakaian gratis per bulan, aplikasi tidur saat idle).

1. Daftar di [railway.com](https://railway.com) dengan akun GitHub → **New Project** →
   **Deploy from GitHub repo** → pilih repo **TitipOS**. Railway memakai `Dockerfile` di root.
2. Di project yang sama: **Create** → **Database** → **Add PostgreSQL**.
3. Di service aplikasi, tab **Variables**, isi:

   | Variabel | Nilai |
   | --- | --- |
   | `APP_ENV` | `production` |
   | `APP_DEBUG` | `false` |
   | `APP_KEY` | `base64:...` dari `openssl rand -base64 32` |
   | `APP_URL` | domain Railway, mis. `https://titipos-production.up.railway.app` |
   | `LOG_CHANNEL` | `stderr` |
   | `DB_CONNECTION` | `pgsql` |
   | `DB_URL` | `${{Postgres.DATABASE_URL}}` |
   | `SESSION_DRIVER` | `database` |
   | `CACHE_STORE` | `database` |
   | `QUEUE_CONNECTION` | `database` |

4. Tab **Settings** → **Networking** → **Generate Domain**, lalu samakan `APP_URL` dengan domain itu.
5. Migrasi dan seeding berjalan otomatis saat container start, sama seperti di Render.

Catatan Free plan Railway: 0,5 GB RAM, 1 vCPU, $5 pemakaian per bulan, dan service berhenti
saat idle lalu bangun lagi ketika diakses. Untuk pemakaian nyata jangka panjang, paket Hobby
($5/bulan) atau VPS/cPanel murah lebih hemat.

## Gratis permanen tanpa kartu: alwaysdata (PHP hosting)

Kalau Railway sedang kehabisan kredit dan Render meminta kartu, **alwaysdata** punya paket Free
permanen tanpa kartu: PHP 8.3–8.5, PostgreSQL, SSH, 1 GB disk, 256 MB RAM, alamat
`<akun>.alwaysdata.net`. Tidak memakai Docker; aplikasi dijalankan Apache + PHP FastCGI.

1. Daftar di [alwaysdata.com](https://www.alwaysdata.com/) → pilih **Free** (tanpa kartu).
2. **Databases** → **PostgreSQL** → tambah database. Catat host, port, user, password, dan nama database.
3. **Environment** → **PHP** → pilih **8.3**.
4. **Remote access** → **SSH/SFTP** → pastikan user SSH aktif (password atau kunci).
5. Masuk lewat SSH, lalu ambil kode dan pasang dependensi:

   ```bash
   ssh <akun>@ssh-<akun>.alwaysdata.net
   mkdir -p ~/www && cd ~/www
   git clone https://github.com/rakhasukendra/TitipOS.git titipos
   cd titipos
   composer install --no-dev --optimize-autoloader --no-interaction
   cp .env.example .env && nano .env
   ```

   Isi `.env` (ganti nilai bertanda kurung):

   ```
   APP_NAME=TitipOS
   APP_ENV=production
   APP_DEBUG=false
   APP_KEY=
   APP_URL=https://<akun>.alwaysdata.net
   APP_LOCALE=id
   LOG_CHANNEL=daily
   DB_CONNECTION=pgsql
   DB_URL=postgresql://<user>:<password>@<host>:5432/<database>
   SESSION_DRIVER=database
   CACHE_STORE=database
   QUEUE_CONNECTION=database
   ```

6. Masih di SSH, siapkan database dan cache:

   ```bash
   php artisan key:generate
   php artisan migrate --force
   php artisan app:seed-if-empty
   php artisan optimize
   ```

7. **Web** → **Sites** → **Add a site**: tipe **PHP**, versi **8.3**, root directory
   `~/www/titipos/public`, alamat `<akun>.alwaysdata.net`. Aktifkan HTTPS (Let's Encrypt).
8. Buka `https://<akun>.alwaysdata.net`, login `admin@example.com` / `password`, lalu ganti password.

Batasan paket Free: 256 MB RAM per proses, 1 GB disk (termasuk database), hanya untuk penggunaan
pribadi, alamat hanya `alwaysdata.net`, dan tidak boleh menjalankan service/daemon latar.
Untuk update: `cd ~/www/titipos && git pull && php artisan migrate --force && php artisan optimize`.

## Batasan paket gratis Render (perlu diketahui)

- Web service **tidur setelah 15 menit tanpa trafik**; permintaan berikutnya butuh ±1 menit
  untuk bangun. Cocok untuk demo, kurang nyaman untuk dipakai harian.
- **PostgreSQL gratis kedaluwarsa 30 hari** setelah dibuat, lalu ada masa tenggang 14 hari
  sebelum database dan datanya dihapus. Untuk pemakaian nyata, upgrade database (±$6/bulan)
  atau ekspor datanya lebih dulu.
- 750 jam instance per bulan per workspace.
- Paket gratis tidak punya Shell/SSH dan tidak punya persistent disk. Karena itu:
  migrasi + seeding dibuat otomatis, dan database memakai PostgreSQL (bukan SQLite)
  agar data tidak hilang saat service restart.

## Menjalankan image di tempat lain

Image Docker-nya tidak terikat ke Render, jadi bisa dipakai di Railway, Fly.io, atau VPS:

```bash
docker build -t titipos .
docker run -p 8080:8080 \
  -e APP_ENV=production -e APP_DEBUG=false \
  -e APP_KEY="base64:..." -e APP_URL="https://domainmu.com" \
  -e DB_CONNECTION=pgsql -e DB_URL="postgres://user:pass@host:5432/titipos" \
  titipos
```

Untuk VPS, taruh di belakang reverse proxy (Nginx/Caddy) yang menangani HTTPS.
