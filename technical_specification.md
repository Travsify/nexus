# NEXUS

## Technical Specification Document

### Complete Build Guide for the African Remittance Unicorn

**Version 1.1** | **February 2025**

---

# Technical Architecture

## System Overview

NEXUS follows a monolithic architecture with Laravel backend services deployed on Render, optimized for rapid development and cost-efficient scaling. The system is designed to handle 1,000+ transactions per second at peak load with horizontal scaling capabilities.

### Architecture Layers

| **Layer**    | **Technology**          | **Purpose**                             |
| ------------ | ----------------------- | --------------------------------------- |
| Client       | Flutter (Dart)          | Cross-platform iOS/Android mobile app   |
| API Layer    | Laravel 10.x + PHP 8.2  | REST API, business logic, queue workers |
| Queue        | Redis + Laravel Horizon | Background jobs, notifications          |
| Database     | PostgreSQL 15           | Primary transactional DB                |
| Cache        | Redis                   | Session, rate limits, hot data          |
| File Storage | AWS S3 / Cloudflare R2  | Document uploads, KYC images            |
| External KYB | IdentityPass            | Business verification, compliance       |
| Hosting      | Render                  | Managed PHP hosting, auto-deploy        |

## Technology Stack

| **Category**     | **Technology**              | **Notes**                     |
| ---------------- | --------------------------- | ----------------------------- |
| Backend          | Laravel 10.x + PHP 8.2      | RESTful API, Sanctum auth     |
| Mobile           | Flutter 3.x                 | Single codebase iOS/Android   |
| State Management | Riverpod / Bloc             | Flutter app architecture      |
| Database         | PostgreSQL 15               | Managed via Render            |
| Cache & Queue    | Redis                       | Render managed Redis          |
| Search           | Laravel Scout + Meilisearch | User search, transaction logs |
| Notifications    | Firebase Cloud Messaging    | Push notifications            |
| SMS              | Termii / Africa's Talking   | OTP, transaction alerts       |
| Email            | Laravel Mail + Mailgun      | Transactional emails          |
| File Storage     | AWS S3 / R2                 | KYC documents, receipts       |
| Monitoring       | Laravel Telescope + Sentry  | Debug, error tracking         |
| CI/CD            | GitHub Actions → Render     | Auto-deploy on push           |

---

# API Requirements

## Core API Endpoints

### Authentication

```
POST   /api/v1/auth/register
POST   /api/v1/auth/login
POST   /api/v1/auth/refresh
POST   /api/v1/auth/logout
POST   /api/v1/auth/2fa/enable
POST   /api/v1/auth/2fa/verify
POST   /api/v1/auth/forgot-password
POST   /api/v1/auth/reset-password
```

### KYC & IdentityPass Integration

```
POST   /api/v1/kyc/submit
GET    /api/v1/kyc/status
POST   /api/v1/kyc/document/upload
POST   /api/v1/kyc/identitypass/verify    # IdentityPass integration
GET    /api/v1/kyc/identitypass/callback  # Webhook handler
GET    /api/v1/kyc/limits
```

### KYB (Business Verification via IdentityPass)

```
POST   /api/v1/kyb/business/verify        # Submit business details
GET    /api/v1/kyb/business/status        # Check verification status
POST   /api/v1/kyb/identitypass/cac       # CAC lookup (Nigeria)
POST   /api/v1/kyb/identitypass/tin       # TIN verification
POST   /api/v1/kyb/identitypass/directors # Directors verification
GET    /api/v1/kyb/identitypass/webhook   # IdentityPass callbacks
```

### Transactions

```
POST   /api/v1/transfers/create
GET    /api/v1/transfers/{id}
GET    /api/v1/transfers/history
POST   /api/v1/transfers/{id}/cancel
GET    /api/v1/transfers/quote
POST   /api/v1/transfers/confirm
GET    /api/v1/transfers/{id}/receipt
```

### Exchange Rates

```
GET    /api/v1/rates/current
GET    /api/v1/rates/history
POST   /api/v1/rates/alert
GET    /api/v1/rates/pairs
```

### Wallet & Balance

```
GET    /api/v1/wallet/balance
GET    /api/v1/wallet/transactions
POST   /api/v1/wallet/deposit
POST   /api/v1/wallet/withdraw
GET    /api/v1/wallet/currencies
```

### Recipients

```
GET    /api/v1/recipients
POST   /api/v1/recipients
PUT    /api/v1/recipients/{id}
DELETE /api/v1/recipients/{id}
GET    /api/v1/recipients/{id}/history
```

## Third-Party Integrations

| **Service**          | **Provider**                 | **Integration Type**                                               |
| -------------------- | ---------------------------- | ------------------------------------------------------------------ |
| **KYB Verification** | **IdentityPass**             | Business verification, CAC lookup, TIN validation, directors check |
| KYC Verification     | IdentityPass + Smile ID      | ID verification, liveness check, BVN/NIN validation                |
| Sanctions Screening  | IdentityPass AML             | Real-time AML screening                                            |
| Mobile Money         | Flutterwave, Paystack        | Direct API integration (OPay, Paga, M-Pesa)                        |
| Banking              | Mono, Okra                   | Bank account verification (Nigeria)                                |
| Payments             | Flutterwave, Paystack        | Card payments, bank transfers                                      |
| Push Notifications   | Firebase Cloud Messaging     | Cross-platform push                                                |
| SMS                  | Termii, Africa's Talking     | OTP, transaction alerts                                            |
| Email                | Mailgun, Postmark            | Transactional emails                                               |
| Analytics            | Mixpanel, Firebase Analytics | Product analytics                                                  |

---

# Database Schema

## Core Tables

### Users Table

```sql
CREATE TABLE users (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    kyc_level INTEGER DEFAULT 0,
    kyc_status VARCHAR(20) DEFAULT 'pending',
    country_code CHAR(2) NOT NULL,
    created_at TIMESTAMP DEFAULT NOW(),
    updated_at TIMESTAMP DEFAULT NOW(),
    last_login TIMESTAMP,
    is_active BOOLEAN DEFAULT true,
    two_factor_enabled BOOLEAN DEFAULT false,
    two_factor_secret VARCHAR(32),
    email_verified_at TIMESTAMP,
    phone_verified_at TIMESTAMP
);
```

### Businesses Table (KYB)

```sql
CREATE TABLE businesses (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    user_id UUID REFERENCES users(id),
    business_name VARCHAR(255) NOT NULL,
    registration_number VARCHAR(100), -- CAC/RC number
    tin VARCHAR(50), -- Tax ID
    business_type VARCHAR(50), -- LLC, Enterprise, etc.
    incorporation_date DATE,
    country_code CHAR(2) NOT NULL,
    address TEXT,
    kyb_status VARCHAR(20) DEFAULT 'pending',
    identitypass_reference VARCHAR(100),
    identitypass_response JSONB,
    verified_at TIMESTAMP,
    created_at TIMESTAMP DEFAULT NOW(),
    updated_at TIMESTAMP DEFAULT NOW()
);
```

### Business Directors Table

```sql
CREATE TABLE business_directors (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    business_id UUID REFERENCES businesses(id),
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    phone VARCHAR(50),
    bvn VARCHAR(20),
    identitypass_verified BOOLEAN DEFAULT false,
    verification_data JSONB,
    created_at TIMESTAMP DEFAULT NOW()
);
```

### Transactions Table

```sql
CREATE TABLE transactions (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    user_id UUID REFERENCES users(id),
    recipient_id UUID REFERENCES recipients(id),
    business_id UUID REFERENCES businesses(id), -- For B2B transactions
    amount DECIMAL(18,8) NOT NULL,
    source_currency CHAR(3) NOT NULL,
    target_currency CHAR(3) NOT NULL,
    exchange_rate DECIMAL(18,8) NOT NULL,
    fee DECIMAL(18,8) NOT NULL,
    total_amount DECIMAL(18,8) NOT NULL,
    status VARCHAR(20) NOT NULL, -- pending, processing, completed, failed, cancelled
    delivery_method VARCHAR(30) NOT NULL, -- bank_transfer, mobile_money, cash_pickup
    provider_reference VARCHAR(100), -- Flutterwave/Paystack reference
    metadata JSONB,
    created_at TIMESTAMP DEFAULT NOW(),
    completed_at TIMESTAMP,
    updated_at TIMESTAMP DEFAULT NOW()
);
```

### Recipients Table

```sql
CREATE TABLE recipients (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    user_id UUID REFERENCES users(id),
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(50),
    email VARCHAR(255),
    country_code CHAR(2) NOT NULL,
    bank_account JSONB,
    mobile_money_wallet JSONB,
    relationship VARCHAR(50),
    is_verified BOOLEAN DEFAULT false,
    is_favorite BOOLEAN DEFAULT false,
    created_at TIMESTAMP DEFAULT NOW(),
    updated_at TIMESTAMP DEFAULT NOW()
);
```

### KYC Documents Table

```sql
CREATE TABLE kyc_documents (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    user_id UUID REFERENCES users(id),
    document_type VARCHAR(50) NOT NULL, -- passport, drivers_license, national_id
    document_number VARCHAR(100),
    front_image_url TEXT,
    back_image_url TEXT,
    selfie_url TEXT,
    identitypass_verification_id VARCHAR(100),
    verification_status VARCHAR(20) DEFAULT 'pending',
    verification_response JSONB,
    verified_at TIMESTAMP,
    rejection_reason TEXT,
    created_at TIMESTAMP DEFAULT NOW()
);
```

### Exchange Rates Table

```sql
CREATE TABLE exchange_rates (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    source_currency CHAR(3) NOT NULL,
    target_currency CHAR(3) NOT NULL,
    rate DECIMAL(18,8) NOT NULL,
    spread DECIMAL(8,4) NOT NULL DEFAULT 0.0250,
    provider VARCHAR(50) NOT NULL,
    valid_until TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT NOW()
);
```

### IdentityPass Logs Table

```sql
CREATE TABLE identitypass_logs (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    user_id UUID REFERENCES users(id),
    business_id UUID REFERENCES businesses(id),
    request_type VARCHAR(50) NOT NULL, -- kyc, kyb, aml, cac, tin
    payload JSONB,
    response JSONB,
    status VARCHAR(20),
    reference VARCHAR(100),
    created_at TIMESTAMP DEFAULT NOW()
);
```

---

# Security Requirements

## Authentication & Authorization

- **Laravel Sanctum** for API token authentication
- Access tokens with 15-minute expiration
- Refresh tokens with 7-day expiration (stored in httpOnly cookies)
- Optional TOTP-based 2FA using `pragmarx/google2fa-laravel`
- Biometric authentication via Flutter `local_auth` plugin
- Device binding - tokens scoped to device fingerprint

## Data Protection

- **Laravel Encryption** (AES-256) for sensitive data at rest
- TLS 1.3 for all API communications (enforced by Render)
- PII tokenization using `hashids` or custom tokenization
- Database column-level encryption for BVN, account numbers using Laravel's encrypted casts
- Automatic key rotation via Laravel's `env:encrypt` commands

## Fraud Prevention

- Real-time transaction monitoring with Laravel rules engine
- Velocity checks via Redis rate limiting (Laravel Throttle)
- Geolocation verification using `torann/geoip`
- Device fingerprinting via Flutter `device_info_plus`
- IdentityPass AML screening for all transactions

## Render Security Configuration

```yaml
# render.yaml
services:
  - type: web
    name: nexus-api
    runtime: php
    buildCommand: "./render-build.sh"
    startCommand: "heroku-php-apache2 public/"
    envVars:
      - key: APP_ENV
        value: production
      - key: APP_DEBUG
        value: false
      - key: APP_KEY
        generateValue: true
      - key: DB_CONNECTION
        value: pgsql
      - key: REDIS_URL
        fromService:
          type: redis
          name: nexus-redis
          property: connectionString
```

---

# Compliance Framework

## Regulatory Licenses Required

| **Jurisdiction** | **License Type**      | **Requirements**                    |
| ---------------- | --------------------- | ----------------------------------- |
| Nigeria          | Mobile Money Operator | CBN approval, capital requirements  |
| Nigeria          | KYB via IdentityPass  | Automated CAC, TIN, AML checks      |
| Kenya            | M-Pesa Partner        | CBK approval, Safaricom partnership |
| Ghana            | EMI                   | Bank of Ghana license               |
| United Kingdom   | EMI (e-money)         | FCA authorization (Phase 3)         |
| European Union   | EMI (e-money)         | PSD2 passporting (Phase 3)          |

## AML/KYC Framework

- **Tiered KYC** integrated with IdentityPass:
  - Level 1: Phone verification only (₦50,000/month limit)
  - Level 2: BVN/NIN verification via IdentityPass (₦500,000/month limit)
  - Level 3: Full ID verification + liveness check (unlimited)
- **KYB for Business Users**:
  - CAC registration number validation
  - TIN verification
  - Directors identity verification
  - Beneficial ownership declaration
- Ongoing transaction monitoring with IdentityPass AML
- Automated SAR filing for suspicious transactions
- Record retention: 7 years minimum

## IdentityPass Integration Details

### KYC Endpoints

```php
// IdentityPass Service
class IdentityPassService {
    // Verify BVN
    public function verifyBVN(string $bvn, string $firstname, string $lastname);

    // Verify NIN
    public function verifyNIN(string $nin);

    // ID Verification with Selfie
    public function verifyID(string $imageUrl, string $idType);

    // Liveness Check
    public function livenessCheck(string $imageUrl);

    // AML Screening
    public function screenAML(string $name, ?string $dob, ?string $country);
}
```

### KYB Endpoints

```php
// KYB Service
class KYBService {
    // CAC Lookup
    public function verifyCAC(string $registrationNumber);

    // TIN Verification
    public function verifyTIN(string $tin, string $companyName);

    // Business Address Verification
    public function verifyAddress(string $address, string $city);

    // Directors Verification
    public function verifyDirectors(array $directors);
}
```

---

# Development Phases

| **Phase** | **Timeline** | **Deliverables**     | **Target**         |
| --------- | ------------ | -------------------- | ------------------ |
| Phase 1   | Weeks 1-4    | MVP - UK to Nigeria  | ₦1B/month volume   |
| Phase 2   | Weeks 5-8    | Scale - 3 corridors  | ₦10B/month volume  |
| Phase 3   | Weeks 9-12   | Expand - EU + B2B    | ₦50B/month volume  |
| Phase 4   | Months 4-6   | Africa-wide + Wallet | ₦100B/month volume |
| Phase 5   | Months 7-12  | Global corridors     | ₦500B/month volume |

## Phase 1: MVP (Weeks 1-4)

- Flutter app with core send/receive flow
- Laravel API with Sanctum auth
- UK to Nigeria corridor
- IdentityPass KYC (BVN/NIN verification)
- Mobile money integration (OPay, Paga via Flutterwave)
- Render hosting setup with auto-deploy
- Target: ₦1B monthly volume

## Phase 2: Scale (Weeks 5-8)

- Add Ghana, Kenya corridors
- IdentityPass KYB for business users
- Advanced KYC with liveness detection
- Laravel Horizon for queue processing
- Referral system launch
- Target: ₦10B monthly volume

## Phase 3: Expansion (Weeks 9-12)

- EU corridors (UK, Germany, Netherlands)
- B2B API for businesses (Laravel API Resources)
- Wallet and savings features
- Bill pay integration
- Target: ₦50B monthly volume

---

# Infrastructure & DevOps

## Render Configuration

### Web Service (Laravel API)

```yaml
# render.yaml
services:
  - type: web
    name: nexus-api
    runtime: php
    plan: standard
    buildCommand: |
      composer install --no-dev --optimize-autoloader
      php artisan config:cache
      php artisan route:cache
      php artisan view:cache
      php artisan migrate --force
    startCommand: "heroku-php-apache2 public/"
    healthCheckPath: /api/health
    envVars:
      - key: APP_ENV
        value: production
      - key: APP_DEBUG
        value: false
      - key: DB_CONNECTION
        value: pgsql
      - key: QUEUE_CONNECTION
        value: redis
      - key: CACHE_DRIVER
        value: redis
```

### Worker Service (Laravel Horizon)

```yaml
- type: worker
  name: nexus-worker
  runtime: php
  plan: standard
  buildCommand: "composer install --no-dev --optimize-autoloader"
  startCommand: "php artisan horizon"
  envVars:
    - key: APP_ENV
      value: production
```

### Redis (Managed)

```yaml
- type: redis
  name: nexus-redis
  plan: standard
  ipAllowList: [] # Only internal services
```

### PostgreSQL (Managed)

```yaml
- type: pserv
  name: nexus-db
  runtime: docker
  dockerfilePath: ./docker/postgres.Dockerfile
  plan: standard
```

## CI/CD Pipeline

- **GitHub Actions** for Flutter CI (tests, builds)
- **Render Git Integration** for Laravel auto-deploy
- **Laravel Envoy** for deployment tasks
- **Automated testing** with PHPUnit (backend) + Flutter integration tests

## Monitoring & Observability

- **Laravel Telescope** for local/debug monitoring
- **Sentry** for error tracking (Flutter + Laravel)
- **Laravel Horizon Dashboard** for queue monitoring
- **Render Metrics** for infrastructure monitoring
- **UptimeRobot** for external uptime monitoring
- 99.9% uptime SLA target

## Disaster Recovery

- Render automated daily backups (PostgreSQL)
- Point-in-time recovery (7 days)
- Multi-region consideration for Phase 3+
- Automated database backups to S3
- Laravel backup package for application files

---

# Flutter App Architecture

## Project Structure

```
lib/
├── main.dart
├── src/
│   ├── core/
│   │   ├── constants/
│   │   ├── theme/
│   │   ├── utils/
│   │   └── extensions/
│   ├── data/
│   │   ├── models/
│   │   ├── repositories/
│   │   └── datasources/
│   ├── domain/
│   │   ├── entities/
│   │   ├── usecases/
│   │   └── repositories/
│   ├── presentation/
│   │   ├── blocs/          # Riverpod/Bloc state management
│   │   ├── pages/
│   │   └── widgets/
│   └── services/
│       ├── api_service.dart
│       ├── auth_service.dart
│       └── identitypass_service.dart
```

## Key Dependencies

```yaml
dependencies:
  flutter:
    sdk: flutter
  # State Management
  flutter_riverpod: ^2.4.0
  # Networking
  dio: ^5.3.0
  retrofit: ^4.0.0
  # Storage
  flutter_secure_storage: ^9.0.0
  hive: ^2.2.3
  # Auth
  local_auth: ^2.1.8
  # UI
  flutter_screenutil: ^5.9.0
  intl: ^0.18.1
  # Utils
  device_info_plus: ^9.0.0
  package_info_plus: ^4.0.0
  firebase_messaging: ^14.7.0
```

---

**NEXUS**

The Future of African Remittances

For technical inquiries:  
tech@nexusremit.com

© 2025 NEXUS Financial Technologies. All rights reserved.

---
