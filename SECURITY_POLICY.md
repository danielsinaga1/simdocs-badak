# 🔒 Panduan Keamanan Sistem Dokumen RS Badak LNG

## Kebijakan Keamanan Data Medis

### 1. Klasifikasi Data
| Level | Jenis Data | Akses | Retention |
|-------|------------|-------|-----------|
| **SANGAT RAHASIA** | Data Pasien Identifiable | Dokter + Perawat Terkait | 25 tahun |
| **RAHASIA** | Hasil Lab/Radiologi | Tim Medis Terkait | 20 tahun |
| **TERBATAS** | Data Administratif | Staff Administrasi | 10 tahun |
| **INTERNAL** | Laporan Statistik | Management | 5 tahun |

### 2. Kontrol Akses (RBAC)

#### Role Hierarchy
```
Super Admin
├── IT Administrator
├── Medical Director
│   ├── Department Head
│   │   ├── Senior Doctor
│   │   │   ├── Doctor
│   │   │   └── Resident
│   │   ├── Head Nurse
│   │   │   ├── Senior Nurse
│   │   │   └── Staff Nurse
│   │   └── Medical Records Officer
│   └── Laboratory Manager
│       ├── Lab Supervisor
│       └── Lab Technician
└── Radiology Manager
    ├── Radiologist
    └── Radiology Technician
```

#### Permission Matrix
| Action | Doctor | Nurse | Lab | Radiology | Medical Records | Admin |
|--------|--------|--------|-----|-----------|-----------------|-------|
| View Patient Data | ✅ | ✅ | 📋 | 📋 | ✅ | ❌ |
| Edit Patient Data | ✅ | 🔒 | ❌ | ❌ | 🔒 | ❌ |
| Upload Documents | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Delete Documents | 🔒 | ❌ | ❌ | ❌ | 🔒 | ❌ |
| Export Data | 🔒 | ❌ | 🔒 | 🔒 | ✅ | ❌ |
| System Config | ❌ | ❌ | ❌ | ❌ | ❌ | ✅ |

**Legend**: ✅ = Allowed, ❌ = Denied, 🔒 = Approval Required, 📋 = Read-only

### 3. Autentikasi & Otorisasi

#### Multi-Factor Authentication (MFA)
- **Level 1**: Username + Password + CAPTCHA
- **Level 2**: SMS OTP atau Email Token
- **Level 3**: Hardware Token/Biometric (untuk Super Admin)

#### Password Policy
```bash
# Minimum Requirements
- Length: 12 characters minimum
- Complexity: Upper + Lower + Number + Special
- History: Cannot reuse last 12 passwords
- Expiry: 90 days for privileged accounts
- Lockout: 5 failed attempts = 30 minutes lockout

# Examples of STRONG passwords:
✅ MedicalSt@ff2024!
✅ Rs$BadakLNG#Secure99
✅ Dr.Johnson@2024*Safe

# Examples of WEAK passwords:
❌ password123
❌ doctor2024
❌ rsbadaklng
```

#### Session Management
- **Session Timeout**: 30 minutes inactivity
- **Concurrent Sessions**: Maximum 2 per user
- **Force Logout**: Daily at 2:00 AM (maintenance window)
- **Device Binding**: Limit to registered devices

### 4. Enkripsi Data

#### Data at Rest
```bash
# Database Encryption
- Algorithm: AES-256-GCM
- Key Management: HashiCorp Vault
- Rotation: Every 90 days
- Backup Encryption: Separate key hierarchy

# File Storage Encryption
- Algorithm: AES-256-CBC
- Key Per File: Unique encryption key
- Metadata Encryption: Including filenames
```

#### Data in Transit
```bash
# Network Security
- Protocol: TLS 1.3 minimum
- Certificate: SHA-256 RSA 4096-bit
- Perfect Forward Secrecy: Enabled
- HSTS: max-age=31536000; includeSubDomains

# API Security
- OAuth 2.0 + JWT tokens
- Rate Limiting: 1000 req/hour per user
- Request Signing: HMAC-SHA256
```

### 5. Audit & Compliance

#### Audit Logging
```sql
-- Audit Table Structure
CREATE TABLE audit_logs (
    id BIGSERIAL PRIMARY KEY,
    user_id INTEGER NOT NULL,
    action VARCHAR(100) NOT NULL,
    resource_type VARCHAR(50) NOT NULL,
    resource_id INTEGER,
    old_values JSONB,
    new_values JSONB,
    ip_address INET NOT NULL,
    user_agent TEXT,
    timestamp TIMESTAMP NOT NULL DEFAULT NOW(),
    compliance_level VARCHAR(20) NOT NULL
);

-- Example Audit Events
- LOGIN_SUCCESS / LOGIN_FAILED
- DOCUMENT_VIEW / DOCUMENT_DOWNLOAD
- PATIENT_DATA_ACCESS / PATIENT_DATA_MODIFY
- EXPORT_INITIATED / EXPORT_COMPLETED
- PERMISSION_GRANTED / PERMISSION_REVOKED
- SYSTEM_CONFIG_CHANGE
- BACKUP_INITIATED / BACKUP_COMPLETED
```

#### Compliance Monitoring
- **HIPAA Compliance**: Monthly automated checks
- **Data Retention**: Automated purging per policy
- **Access Reviews**: Quarterly user access review
- **Vulnerability Scans**: Weekly automated scans
- **Penetration Testing**: Annual third-party testing

### 6. Incident Response

#### Security Incident Classification
| Level | Description | Response Time | Escalation |
|-------|-------------|---------------|------------|
| **CRITICAL** | Data breach, system compromise | 15 minutes | CISO + Hospital Director |
| **HIGH** | Unauthorized access, malware | 1 hour | IT Manager + Security Team |
| **MEDIUM** | Failed login attempts, minor breach | 4 hours | IT Support + Department Head |
| **LOW** | Policy violations, suspicious activity | 24 hours | IT Support |

#### Incident Response Team
- **Incident Commander**: CISO
- **Technical Lead**: IT Manager
- **Medical Lead**: Medical Director
- **Legal Counsel**: Hospital Legal Team
- **Communications**: PR Manager
- **External**: Forensics firm (on-call)

#### Response Procedures
1. **Detection & Analysis** (0-30 minutes)
   - Automated alerts via SIEM
   - Manual verification
   - Impact assessment

2. **Containment** (30-60 minutes)
   - Isolate affected systems
   - Preserve evidence
   - Document actions

3. **Investigation** (1-24 hours)
   - Root cause analysis
   - Scope determination
   - Evidence collection

4. **Recovery** (24-72 hours)
   - System restoration
   - Data validation
   - Service resumption

5. **Post-Incident** (3-7 days)
   - Lessons learned
   - Process improvement
   - Documentation update

### 7. Data Backup & Recovery

#### Backup Strategy
```bash
# Backup Schedule
DAILY_INCREMENTAL_BACKUP:
  - Time: 2:00 AM - 4:00 AM
  - Retention: 30 days
  - Encryption: AES-256
  - Verification: Automated

WEEKLY_FULL_BACKUP:
  - Time: Sunday 12:00 AM
  - Retention: 12 weeks
  - Location: Off-site storage
  - Testing: Monthly restore test

MONTHLY_ARCHIVE:
  - Time: 1st day of month
  - Retention: 7 years
  - Storage: Cold storage
  - Compliance: Medical records law
```

#### Disaster Recovery
- **RTO (Recovery Time Objective)**: 4 hours
- **RPO (Recovery Point Objective)**: 1 hour
- **Hot Site**: Secondary data center ready
- **Cold Site**: Backup facility available
- **Testing**: Quarterly DR drills

### 8. Network Security

#### Network Segmentation
```
Internet
    ↓
Firewall (DMZ)
    ↓
Web Application Firewall
    ↓
Load Balancer
    ↓
Application Servers (VLAN 100)
    ↓
Database Servers (VLAN 200)
    ↓
Storage Network (VLAN 300)
```

#### Security Controls
- **Firewall Rules**: Deny all, allow specific
- **IDS/IPS**: Real-time threat detection
- **VPN**: Secure remote access
- **WiFi Security**: WPA3-Enterprise
- **Network Monitoring**: 24/7 SOC

### 9. Vendor & Third-Party Security

#### Vendor Assessment
- Security questionnaire mandatory
- Penetration test reports required
- Compliance certifications verified
- Data processing agreements signed
- Regular security reviews conducted

#### Approved Vendors
| Vendor | Service | Security Rating | Review Date |
|--------|---------|----------------|-------------|
| AWS | Cloud Infrastructure | A+ | 2024-06-01 |
| Microsoft | Office 365 | A | 2024-05-15 |
| Symantec | Endpoint Protection | A- | 2024-04-20 |

### 10. Security Training & Awareness

#### Mandatory Training Programs
- **New Employee**: Security orientation (Day 1)
- **Annual Refresher**: All staff (Required)
- **Phishing Simulation**: Monthly testing
- **Incident Response**: Key personnel only
- **Privacy Training**: HIPAA compliance

#### Training Metrics
- Completion Rate: >95% required
- Phishing Click Rate: <5% target
- Incident Response Time: <15 minutes target
- Security Awareness Score: >85% target

### 11. Compliance Frameworks

#### HIPAA Compliance Checklist
- ✅ Administrative Safeguards implemented
- ✅ Physical Safeguards in place
- ✅ Technical Safeguards configured
- ✅ Business Associate Agreements signed
- ✅ Breach notification procedures defined
- ✅ Risk assessments conducted annually

#### ISO 27001 Controls
- ✅ Information Security Policy
- ✅ Risk Management Process
- ✅ Asset Management
- ✅ Access Control
- ✅ Cryptography
- ✅ Operations Security
- ✅ Communications Security
- ✅ System Acquisition & Development
- ✅ Supplier Relationships
- ✅ Incident Management
- ✅ Business Continuity
- ✅ Compliance

---

## 📞 Emergency Contacts

### Security Incidents
- **24/7 Hotline**: Ext. 911
- **CISO**: ciso@rsbadaklng.com
- **IT Security**: security@rsbadaklng.com

### External Resources
- **Cyber Insurance**: +62-21-XXXXXXX
- **Legal Counsel**: legal@rsbadaklng.com
- **Forensics Partner**: forensics@partner.com

---
**Document Control**  
- Version: 2024.08.20
- Owner: CISO RS Badak LNG
- Review Cycle: Quarterly
- Next Review: 2024-11-20
- Classification: CONFIDENTIAL
