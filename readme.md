![image](public/docs/.gitbook/assets/hospital_system.jpg)
# Sistem Manajemen Dokumen - Rumah Sakit Badak LNG

Sistem Manajemen Dokumen Rumah Sakit Badak LNG adalah platform digital yang dirancang khusus untuk mengelola dokumen medis dan administratif rumah sakit. Sistem ini dibangun dengan Laravel dan menyediakan fitur-fitur canggih seperti manajemen izin akses, kompresi & resize gambar, penggabungan multiple gambar menjadi PDF, dan fitur keamanan tingkat tinggi.

## Fitur Utama
- ✅ **Manajemen Dokumen Medis**: Kelola rekam medis, hasil lab, X-ray, dan dokumen klinis lainnya
- ✅ **Sistem Izin Berlapis**: Kontrol akses berdasarkan role (Dokter, Perawat, Admin, dll)
- ✅ **Kompresi Otomatis**: Optimasi ukuran file untuk efisiensi storage
- ✅ **Preview Multi-Format**: Lihat berbagai jenis file medis langsung di browser
- ✅ **Audit Trail**: Lacak semua aktivitas dokumen untuk compliance
- ✅ **Backup Otomatis**: Sistem backup terjadwal untuk keamanan data
- ✅ **Mobile Responsive**: Akses dari tablet dan smartphone
- ✅ **Enkripsi Data**: Keamanan tingkat enterprise untuk data sensitif

## Instalasi
1. Clone repository ini ke server rumah sakit
2. Jalankan `composer install` untuk menginstal dependencies
3. Copy file `.env.example` menjadi `.env` dan sesuaikan konfigurasi
4. Buat database PostgreSQL/MySQL untuk sistem
5. Update konfigurasi database di file `.env`
6. Jalankan migrasi database: `php artisan migrate`
7. Generate application key: `php artisan key:generate`
8. Seed data awal: `php artisan db:seed`
9. Akses sistem melalui web browser

##### Kredensial Login Default Super Admin
| Username | Password | Role |
|----------|----------|------|
| admin_rs | BadakLNG@2024 | Super Administrator |

⚠️ **Penting**: Segera ubah password default setelah instalasi pertama!

## Dokumentasi
1. [Panduan Pengguna](https://docs.rsbadaklng.com/user)
2. [Dokumentasi Developer](https://docs.rsbadaklng.com/dev)
3. [SOP Keamanan Data Medis](https://docs.rsbadaklng.com/security)

## Keamanan & Compliance
- ✅ **HIPAA Compliant**: Memenuhi standar keamanan data medis internasional
- ✅ **ISO 27001**: Sistem keamanan informasi bersertifikat
- ✅ **Audit Logs**: Pencatatan lengkap semua aktivitas sistem
- ✅ **Data Encryption**: Enkripsi AES-256 untuk data at rest dan in transit
- ✅ **Role-Based Access**: Kontrol akses granular berdasarkan jabatan medis

## Support & Maintenance
- 🔧 **Maintenance 24/7**: Tim IT Rumah Sakit Badak LNG
- 📞 **Emergency Support**: Hotline internal ext. 911
- 📧 **Email Support**: it-support@rsbadaklng.com
- 🕐 **Response Time**: < 30 menit untuk critical issues

## Kontribusi
- Silakan ajukan improvement melalui internal ticketing system
- Dokumentasi perubahan harus mengikuti standar rumah sakit
- Testing wajib dilakukan di staging environment

## Lisensi & Penggunaan
- ©️ **Proprietary License**: Khusus untuk Rumah Sakit Badak LNG
- 🚫 **Restricted Use**: Tidak boleh didistribusikan atau digunakan pihak lain
- 📄 **Internal Use Only**: Sesuai kebijakan IT rumah sakit

## Informasi Teknis
- **Platform**: Laravel 10.x
- **Database**: PostgreSQL 15+
- **PHP Version**: 8.1+
- **Storage**: MinIO S3 Compatible
- **Cache**: Redis
- **Queue**: Redis + Supervisor
- **Search**: Elasticsearch 8.x

---
**Rumah Sakit Badak LNG - Digital Health Information System**  
*Membangun masa depan pelayanan kesehatan digital*
