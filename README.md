# GPA SMK Canda Bhirawa Pare

Portal digital **Generasi Pencinta Alam (GPA) SMK Canda Bhirawa Pare**.

Fitur utama:

- Portal publik GPA.
- Manajemen calon anggota.
- Tahapan Pematerian, Diklat Ruang, dan Diklat SAR.
- Form NIA langsung tanpa login.
- Seleksi dan penerbitan NIA oleh pengurus.
- Format NIA: `GPA.XXVI.073`.
- Data anggota dan KTA digital.
- Artikel, kegiatan, Twibbon, dan galeri.
- Notifikasi WhatsApp/email berdasarkan konfigurasi.
- Backup database dan storage.
- Tema light/dark responsive.

## Repository

```text
https://github.com/reyhan74/gpacb
Branch: main
Visibility: public
```

## Stack

- Laravel `13.x`.
- PHP `8.5+`.
- MySQL `8.4`.
- Docker Compose.
- Bootstrap.
- Blade.
- Laravel Queue/Cache/Session sesuai konfigurasi environment.

## Arsitektur Docker

Project memakai dua container terpisah:

| Container | Fungsi | Data |
|---|---|---|
| `gpa-app` | Laravel web application | Source aplikasi dan storage upload |
| `gpa-db` | MySQL `8.4` khusus GPA | Database `gpa_db` |

Database GPA **tidak memakai database Biling**.

```text
Browser
  ↓
 gpa-app :8085
  ↓
 gpa-db :3306 internal
  ↓
 Volume Docker: generasi-pencinta-alam_gpa_mysql_data
```

Database MySQL tidak diekspos ke internet. Container `gpa-app` mengakses database melalui hostname Docker `gpa-db`.

## Environment Production dan Development

Production dan Development dipisahkan pada container, port, database, network, dan volume. Jangan menjalankan Development menggunakan file `.env` atau volume Production.

| Environment | Compose file | App container | DB container | URL lokal | Database | Volume database |
|---|---|---|---|---|---|---|
| Production | `docker-compose.yml` | `gpa-app` | `gpa-db` | `http://localhost:8085` | `gpa_db` | `generasi-pencinta-alam_gpa_mysql_data` |
| Development | `docker-compose.yml` + `docker-compose.dev.yml` | `gpa-app-dev` | `gpa-db-dev` | `http://localhost:8086` | `gpa_db_dev` | `gpa_mysql_data_dev` |

### Menjalankan Production

```bash
cp .env.example .env
# Isi APP_KEY, GPA_DB_PASSWORD, dan GPA_DB_ROOT_PASSWORD

docker compose -p gpa-prod up -d --build
docker compose -p gpa-prod exec app php artisan migrate --force
docker compose -p gpa-prod exec app php artisan optimize
```

Status dan log:

```bash
docker compose -p gpa-prod ps
docker compose -p gpa-prod logs --tail=100 app
curl -I http://localhost:8085
```

### Menjalankan Development

Buat environment khusus Development. Jangan menyalin `.env` Production:

```bash
cp .env.dev.example .env.dev
# Ganti change-dev-password dan change-dev-root-password
```

Jalankan memakai dua compose file dan `--env-file .env.dev`. File Development melakukan override konfigurasi tanpa mengubah Production:

```bash
docker compose --env-file .env.dev -p gpa-dev -f docker-compose.yml -f docker-compose.dev.yml up -d --build
docker compose --env-file .env.dev -p gpa-dev -f docker-compose.yml -f docker-compose.dev.yml exec app php artisan key:generate
docker compose --env-file .env.dev -p gpa-dev -f docker-compose.yml -f docker-compose.dev.yml exec app php artisan migrate --force
docker compose --env-file .env.dev -p gpa-dev -f docker-compose.yml -f docker-compose.dev.yml exec app php artisan optimize:clear
```

Status dan log:

```bash
docker compose --env-file .env.dev -p gpa-dev -f docker-compose.yml -f docker-compose.dev.yml ps
docker compose --env-file .env.dev -p gpa-dev -f docker-compose.yml -f docker-compose.dev.yml logs --tail=100 app
curl -I http://localhost:8086
```

Perintah berikut **jangan digunakan pada Production**:

```bash
docker compose -p gpa-dev -f docker-compose.yml -f docker-compose.dev.yml down -v
```

Perintah tersebut hanya untuk menghapus database Development secara sengaja.

## Prasyarat

- Linux, macOS, atau Windows dengan Docker Desktop.
- Docker Engine.
- Docker Compose v2.
- Git.
- Port `8085` tersedia.

Cek instalasi:

```bash
docker --version
docker compose version
git --version
```

## Instalasi komputer baru

Clone repository satu kali:

```bash
git clone https://github.com/reyhan74/gpacb.git
cd gpacb
```

Buat file environment:

```bash
cp .env.example .env
```

Edit `.env`. Minimal konfigurasi Docker:

```env
APP_NAME="GPA SMK Canda Bhirawa Pare"
APP_ENV=local
APP_DEBUG=false
APP_URL=http://localhost:8085
APP_KEY=

DB_CONNECTION=mysql
DB_HOST=gpa-db
DB_PORT=3306
DB_DATABASE=gpa_db
DB_USERNAME=gpa_user
DB_PASSWORD=isi-password-database

GPA_DB_PASSWORD=isi-password-database
GPA_DB_ROOT_PASSWORD=isi-password-root-database
```

`DB_PASSWORD` harus sama dengan `GPA_DB_PASSWORD`.

Generate application key:

```bash
docker compose run --rm app php artisan key:generate
```

Build dan jalankan:

```bash
docker compose up -d --build
```

Jalankan migration:

```bash
docker compose exec app php artisan migrate --force
```

Buat symbolic link storage:

```bash
docker compose exec app php artisan storage:link
```

Buka:

```text
http://localhost:8085
```

Form NIA publik:

```text
http://localhost:8085/form-nia
```

## Update dari GitHub

Setelah repository pernah di-clone, update tidak perlu clone ulang:

```bash
cd gpacb
git pull origin main
docker compose up -d --build
docker compose exec app php artisan migrate --force
docker compose exec app php artisan optimize:clear
docker compose exec app php artisan optimize
```

Cek status:

```bash
docker compose ps
docker compose logs --tail=100 app
```

## Backup

Backup melalui menu Superadmin:

```text
Manajemen → Backup Data
```

Backup manual via terminal:

```bash
docker compose exec app php artisan tinker --execute='$r=new ReflectionClass(App\\Http\\Controllers\\BackupController::class); $m=$r->getMethod("createBackup"); echo $m->invoke(app(App\\Http\\Controllers\\BackupController::class)).PHP_EOL;'
```

Backup berisi:

- Export database.
- File pada `storage/app/public`.
- Metadata backup.
- README keamanan.

Backup tersimpan di:

```text
storage/app/backups
```

Backup berisi data pribadi. Jangan upload backup, `.env`, token, password, atau API key ke repository publik.

## Restore database

Restore hanya setelah membuat backup terbaru dan memverifikasi checksum. Jangan menjalankan restore ke database production tanpa pemeriksaan isi backup.

Aturan keamanan:

- Jangan gunakan `migrate:fresh`.
- Jangan gunakan `truncate`.
- Jangan menjalankan `docker compose down -v` pada server production.
- Jangan menghapus volume `generasi-pencinta-alam_gpa_mysql_data`.
- Simpan backup di lokasi terpisah.

## Perintah Docker penting

```bash
# Status container
docker compose ps

# Log aplikasi
docker compose logs -f app

# Shell aplikasi
docker compose exec app sh

# Artisan
docker compose exec app php artisan about
docker compose exec app php artisan route:list
docker compose exec app php artisan migrate:status

# Restart aplikasi
docker compose restart app

# Rebuild aplikasi setelah perubahan source
docker compose up -d --build app
```

## Konfigurasi WhatsApp

Notifikasi WhatsApp memerlukan konfigurasi pada Pengaturan Website dan provider yang aktif. Jangan menyimpan token pada source code atau README.

Test dari menu Superadmin:

```text
Manajemen → Pengaturan Website → Test WhatsApp
```

## Deployment production

Untuk deployment dengan domain:

1. Arahkan reverse proxy atau Cloudflare Tunnel ke port `8085`.
2. Pastikan `APP_URL` memakai URL HTTPS.
3. Set `APP_DEBUG=false`.
4. Simpan `.env` hanya di server.
5. Jalankan migration additive:

```bash
docker compose exec app php artisan migrate --force
docker compose exec app php artisan optimize
```

6. Verifikasi homepage, login, form NIA, database, dan backup.

## Testing

Jalankan test di container:

```bash
docker compose exec app php artisan test
```

Test harus menggunakan database testing terisolasi. Jangan arahkan konfigurasi testing ke `gpa_db` production.

## Struktur project

```text
app/                  Controller, Model, Service
config/               Konfigurasi Laravel
database/             Migration dan seeder
resources/views/      Blade view
routes/               Route web
storage/app/backups/  Backup aplikasi
public/               Asset publik
Dockerfile            Image aplikasi
docker-compose.yml    Service GPA app dan GPA database
```

## Lisensi dan keamanan

Project ini dikelola untuk kebutuhan GPA SMK Canda Bhirawa Pare. Jangan membagikan data anggota, database, file upload, kredensial, token, atau backup ke publik.
