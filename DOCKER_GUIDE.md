# 🐳 DeckLab - Panduan Docker Deployment

## Prasyarat

Pastikan sudah terinstall di PC tujuan:
- [Docker Desktop](https://www.docker.com/products/docker-desktop/) (v24+)
- Git

---

## 🚀 Cara Menjalankan (Quick Start)

### Langkah 1 — Clone / Copy Project

```bash
git clone <repo-url> decklab
cd decklab
```

### Langkah 2 — Siapkan Environment

```bash
# Salin file env template
cp .env.docker.example .env.docker
```

> Edit `.env.docker` jika ingin ganti port, password database, dll.
> Nilai default sudah bisa langsung dipakai untuk testing.

### Langkah 3 — Build & Jalankan

```bash
docker compose up -d --build
```

> Proses pertama akan memakan waktu ±5-10 menit (download image + install dependencies + build Vite).

### Langkah 4 — Akses Aplikasi

| Service | URL |
|---|---|
| 🌐 **Web App** | http://localhost:8080 |
| 🔧 **Admin Panel** | http://localhost:8080/admin |
| 🗄️ **phpMyAdmin** | http://localhost:8081 *(jalankan dengan flag dev)* |

### Login Admin Default

| Field | Value |
|---|---|
| Email | `admin@decklab.com` |
| Password | `admin123` |

---

## 📋 Perintah Berguna

```bash
# Lihat status semua container
docker compose ps

# Lihat log realtime
docker compose logs -f app

# Masuk ke shell container
docker compose exec app bash

# Jalankan artisan command
docker compose exec app php artisan <command>

# Jalankan dengan phpMyAdmin
docker compose --profile dev up -d

# Stop semua container
docker compose down

# Stop dan hapus semua data (HATI-HATI!)
docker compose down -v
```

---

## 🏗️ Struktur File Docker

```
Web_decklab/
├── Dockerfile                    ← Multi-stage build (Node + Composer + PHP-FPM)
├── docker-compose.yml            ← Orkestrasi services
├── .env.docker.example           ← Template environment Docker
├── .dockerignore                 ← File yang exclude dari build context
└── docker/
    ├── entrypoint.sh             ← Script startup (migrate, seed, dll)
    ├── nginx/
    │   ├── nginx.conf            ← Nginx main config
    │   └── default.conf          ← Server block Laravel
    ├── php/
    │   ├── php.ini               ← PHP runtime config
    │   └── opcache.ini           ← OPcache production tuning
    └── supervisor/
        └── supervisord.conf      ← Process manager (nginx+fpm+queue+scheduler)
```

---

## 🔧 Troubleshooting

### Container app crash saat start

```bash
docker compose logs app
```
Biasanya karena MySQL belum siap. Entrypoint sudah ada retry logic, tapi jika masih error:
```bash
docker compose restart app
```

### Error: APP_KEY missing

```bash
docker compose exec app php artisan key:generate
docker compose restart app
```

### Migration failed

```bash
docker compose exec app php artisan migrate:fresh --seed --force
```

### Storage permission error

```bash
docker compose exec app chown -R www-data:www-data storage bootstrap/cache
docker compose exec app chmod -R 775 storage bootstrap/cache
```

---

## 🌐 Deploy ke Production (VPS/Cloud)

1. Set `APP_ENV=production` dan `APP_DEBUG=false` di `.env.docker`
2. Set `APP_URL` ke domain/IP server
3. Pastikan port 8080 terbuka di firewall
4. Untuk HTTPS, gunakan reverse proxy (Nginx/Caddy) di depan container
