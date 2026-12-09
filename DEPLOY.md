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

## Alternatif tanpa kartu kredit: Zeabur

Render kadang meminta verifikasi kartu meski paketnya gratis. Kalau tidak mau memakai kartu,
**Zeabur** bisa memakai `Dockerfile` yang sama dan paket Free Trial-nya tidak memerlukan kartu
(dapat kredit $5/bulan).

1. Daftar di [zeabur.com](https://zeabur.com) dengan akun GitHub, buat project baru.
2. **Add Service** → **Git** → pilih repo **TitipOS** → Zeabur mendeteksi `Dockerfile` dan
   membangun image tanpa konfigurasi tambahan.
3. **Add Service** → **Database** → **PostgreSQL**.
4. Di service aplikasi, tab **Variables**, isi:

   | Variabel | Nilai |
   | --- | --- |
   | `APP_ENV` | `production` |
   | `APP_DEBUG` | `false` |
   | `APP_KEY` | `base64:...` dari `openssl rand -base64 32` |
   | `APP_URL` | domain yang diberikan Zeabur, mis. `https://titipos.zeabur.app` |
   | `LOG_CHANNEL` | `stderr` |
   | `DB_CONNECTION` | `pgsql` |
   | `DB_URL` | `${POSTGRES_CONNECTION_STRING}` |
   | `SESSION_DRIVER` | `database` |
   | `CACHE_STORE` | `database` |
   | `QUEUE_CONNECTION` | `database` |
   | `PORT` | `8080` |

5. Di tab **Networking**, pastikan service memakai port `8080` dan buat domain publik.
6. Migrasi dan seeding berjalan otomatis saat container start, sama seperti di Render.

Kredit gratis $5/bulan dihitung dari pemakaian memori (±$10/GB/bulan) dan egress; aplikasi
kecil biasanya memakai $2–3/bulan. Kalau kredit habis, service berhenti sampai bulan berikutnya.
Untuk pemakaian nyata jangka panjang, hosting berbayar murah (VPS atau cPanel) lebih hemat.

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
