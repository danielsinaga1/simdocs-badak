# 🏥 Sistem Manajemen Dokumen Rumah Sakit Badak LNG

<div align="center">

![RS Badak LNG Logo](public/images/logo.png)

**Sistem Digital Terpadu untuk Manajemen Dokumen Medis**

[![Laravel](https://img.shields.io/badge/Laravel-10.x-red.svg)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.1+-blue.svg)](https://php.net)
[![License](https://img.shields.io/badge/License-Proprietary-green.svg)](LICENSE)
[![Security](https://img.shields.io/badge/Security-HIPAA%20Compliant-brightgreen.svg)](#security)

</div>

## 📋 Deskripsi Sistem

Sistem Manajemen Dokumen Rumah Sakit Badak LNG adalah platform digital yang dirancang khusus untuk mengelola seluruh aspek dokumentasi medis dan administratif rumah sakit. Sistem ini menggabungkan teknologi modern dengan standar keamanan medis internasional untuk memberikan solusi terpadu yang aman, efisien, dan compliance.

## ✨ Fitur Utama

### 🔐 Keamanan & Compliance
- **HIPAA Compliant**: Memenuhi standar keamanan data medis
- **Enkripsi AES-256**: Data terenkripsi penuh
- **Audit Trail**: Pencatatan lengkap semua aktivitas
- **Role-Based Access**: Kontrol akses granular
- **Two-Factor Authentication**: Keamanan berlapis

### 📁 Manajemen Dokumen
- **Multi-Format Support**: PDF, DICOM, JPG, PNG, DOC, XLS
- **Auto Compression**: Optimasi storage otomatis
- **Version Control**: Tracking perubahan dokumen
- **Batch Operations**: Upload dan proses massal
- **Smart Search**: Pencarian cerdas dengan AI

### 👥 Manajemen Pengguna
- **Role Management**: Dokter, Perawat, Radiologi, Lab, Admin
- **Department Isolation**: Isolasi data per departemen
- **Permission Matrix**: Kontrol akses detail
- **User Activity Logs**: Monitoring aktivitas pengguna

### 📊 Dashboard & Laporan
- **Real-time Analytics**: Statistik penggunaan real-time
- **Custom Reports**: Laporan sesuai kebutuhan
- **Export Capabilities**: Export ke berbagai format
- **Scheduled Reports**: Laporan otomatis terjadwal

### 📱 Mobile & Integration
- **Responsive Design**: Optimal di semua device
- **API Integration**: Integrasi dengan HIS/EMR
- **Mobile App**: Aplikasi mobile iOS/Android
- **Offline Mode**: Akses terbatas saat offline

## 🚀 Teknologi Stack

| Component | Technology | Version |
|-----------|------------|---------|
| **Backend** | Laravel | 10.x |
| **Frontend** | Bootstrap | 5.3 |
| **Database** | PostgreSQL | 15+ |
| **Cache** | Redis | 7.x |
| **Search** | Elasticsearch | 8.x |
| **Storage** | MinIO S3 | Latest |
| **Queue** | Laravel Queue + Redis | - |
| **Monitoring** | Laravel Telescope | Latest |

## 📦 Instalasi

### Persyaratan Sistem
- PHP 8.1 atau lebih tinggi
- PostgreSQL 15+ atau MySQL 8.0+
- Redis 7.x
- Elasticsearch 8.x (opsional)
- MinIO atau AWS S3
- Supervisor (untuk queue workers)

### Langkah Instalasi

```bash
# 1. Clone repository
git clone https://gitlab.rsbadaklng.internal/it/document-management.git
cd document-management

# 2. Install dependencies
composer install
npm install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Konfigurasi database
php artisan migrate
php artisan db:seed

# 5. Setup storage
php artisan storage:link

# 6. Compile assets
npm run production

# 7. Setup queue workers
php artisan queue:work --daemon
```

### Konfigurasi Production

```bash
# Setup SSL certificate
sudo certbot --nginx -d docs.rsbadaklng.com

# Konfigurasi firewall
sudo ufw allow 80
sudo ufw allow 443
sudo ufw enable

# Setup monitoring
php artisan telescope:install
php artisan telescope:publish

# Setup scheduled tasks
* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
```

## 🔧 Konfigurasi

### Environment Variables (.env)
```bash
# Database Configuration
DB_CONNECTION=pgsql
DB_HOST=localhost
DB_PORT=5432
DB_DATABASE=rsbadaklng_docs
DB_USERNAME=rsbadaklng_user
DB_PASSWORD=secure_password

# Redis Configuration
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=mail.rsbadaklng.com
MAIL_PORT=587
MAIL_USERNAME=noreply@rsbadaklng.com
MAIL_PASSWORD=mail_password

# File Storage
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=minio_access_key
AWS_SECRET_ACCESS_KEY=minio_secret_key
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=rsbadaklng-documents
AWS_URL=https://storage.rsbadaklng.internal
```

## 👨‍⚕️ Role & Permissions

### Hierarki Pengguna
1. **Super Administrator**
   - Akses penuh sistem
   - Manajemen pengguna global
   - Konfigurasi sistem

2. **IT Administrator**
   - Manajemen teknis
   - Backup & restore
   - Monitoring sistem

3. **Medical Director**
   - Oversight medis
   - Akses lintas departemen
   - Laporan eksekutif

4. **Department Head**
   - Manajemen departemen
   - Approval workflow
   - Laporan departemen

5. **Doctor/Specialist**
   - Akses dokumen pasien
   - Upload hasil pemeriksaan
   - Konsultasi antar dokter

6. **Nurse**
   - Dokumentasi keperawatan
   - Monitoring pasien
   - Handover reports

7. **Laboratory**
   - Upload hasil lab
   - Quality control
   - Reference values

8. **Radiology**
   - Upload imaging results
   - DICOM management
   - Reporting

9. **Medical Records**
   - Arsip dokumen
   - Retrieval service
   - Compliance monitoring

## 🔒 Keamanan

### Standar Keamanan
- **ISO 27001 Certified**
- **HIPAA Compliant**
- **GDPR Ready**
- **SOC 2 Type II**

### Fitur Keamanan
- End-to-end encryption
- Regular security audits
- Penetration testing
- Vulnerability scanning
- Data loss prevention
- Backup encryption
- Access logging
- Session management
- IP whitelisting
- Brute force protection

## 📈 Monitoring & Maintenance

### Performance Monitoring
- Server resource usage
- Database performance
- Queue processing
- Storage usage
- User activity
- Error tracking
- Uptime monitoring

### Backup Strategy
- **Daily**: Incremental database backup
- **Weekly**: Full system backup
- **Monthly**: Archived long-term storage
- **Real-time**: File replication to DR site

### Maintenance Schedule
- **Daily**: Log rotation, cache cleanup
- **Weekly**: Database optimization, security updates
- **Monthly**: Full system health check
- **Quarterly**: Security audit, performance tuning

## 📞 Support & Contact

### Tim IT Rumah Sakit Badak LNG
- **Emergency Hotline**: Ext. 911 (24/7)
- **Email Support**: it-support@rsbadaklng.com
- **Service Desk**: https://helpdesk.rsbadaklng.internal
- **Documentation**: https://docs.rsbadaklng.internal

### SLA (Service Level Agreement)
| Priority | Response Time | Resolution Time |
|----------|---------------|-----------------|
| Critical | 15 minutes | 4 hours |
| High | 2 hours | 1 business day |
| Medium | 8 hours | 3 business days |
| Low | 1 business day | 1 week |

## 📝 Change Log

### Version 2024.08 (Current)
- ✅ Bootstrap 5 upgrade
- ✅ Mobile responsive redesign
- ✅ Enhanced security features
- ✅ Performance optimization
- ✅ API v2 implementation

### Version 2024.06
- ✅ DICOM viewer integration
- ✅ Advanced search capabilities
- ✅ Workflow automation
- ✅ Mobile application beta

### Version 2024.03
- ✅ Multi-department support
- ✅ Enhanced audit logging
- ✅ Backup encryption
- ✅ Load balancing setup

## 📄 License & Compliance

**Proprietary License** - © 2024 Rumah Sakit Badak LNG

- Sistem ini adalah properti eksklusif Rumah Sakit Badak LNG
- Tidak diperbolehkan distribusi atau penggunaan oleh pihak lain
- Semua data dan konfigurasi bersifat confidential
- Penggunaan tunduk pada kebijakan IT rumah sakit

---

<div align="center">

**Rumah Sakit Badak LNG**  
*Excellence in Healthcare through Digital Innovation*

🌐 [Website](https://rsbadaklng.com) | 📧 [Contact](mailto:info@rsbadaklng.com) | 📱 [Mobile App](https://app.rsbadaklng.com)

</div>
