# Panduan Instalasi Sistem Dokumen RS Badak LNG

Sistem Manajemen Dokumen Rumah Sakit Badak LNG menyediakan instalasi yang mudah dan terstruktur.

## Steps
1. Clone repository sistem dari server internal rumah sakit atau download release terbaru.
2. Jalankan `composer install` untuk menginstal semua dependencies Laravel.
3. Copy file `.env.example` menjadi `.env` dan sesuaikan konfigurasi server rumah sakit.
4. Buat database PostgreSQL/MySQL khusus untuk sistem dokumen.
5. Update konfigurasi database di file `.env` sesuai standar IT rumah sakit.
6. Jalankan migrasi database: `php artisan migrate`.
7. Generate application key: `php artisan key:generate`.
8. Seed data awal dan role pengguna: `php artisan db:seed`.
9. Konfigurasi web server (Apache/Nginx) sesuai standar keamanan rumah sakit.
10. Setup SSL certificate untuk enkripsi HTTPS.
11. Konfigurasi firewall dan access control.
12. Testing akses melalui network internal rumah sakit.
13. Setup monitoring dan logging system.
14. Dokumentasi kredensial akses untuk tim IT.
15. Training pengguna sesuai departemen masing-masing.
16. Go-live dengan supervisi tim IT.

## Konfigurasi Keamanan Tambahan

### Database Security
- Gunakan user database terpisah dengan privilege terbatas
- Enable SSL connection untuk database
- Setup regular backup dengan enkripsi
- Monitoring query performance

### File Storage Security  
- Konfigurasi storage dengan enkripsi
- Setup access control untuk file uploads
- Virus scanning untuk semua uploaded files
- Regular cleanup temporary files

### Network Security
- Whitelist IP address internal rumah sakit
- Setup VPN access untuk remote users
- Enable rate limiting untuk API endpoints
- Setup intrusion detection system

Jika mengalami kendala instalasi, silakan hubungi tim IT internal melalui

##### Default Login Credential for super admin
| Username | Password |
|----------|----------|
| super    | 123456   |

## System Requirement
You will need to make sure your server meets the following requirements:
 - PHP >= 7.2.0
 - [Laravel 6](https://laravel.com/docs/6.x#server-requirements)

## Support
If there is any issue with the installation, please report us at 
helpdesk internal atau email: it-support@rsbadaklng.com
