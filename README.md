# SSO Auth Server - Multi Login System

Central authentication server for Single Sign-On (SSO) system. Login once and access multiple applications (Ecommerce & Foodpanda) without re-entering credentials.

## 🏗️ Architecture

```
┌─────────────────┐     ┌─────────────────┐     ┌─────────────────┐
│  Ecommerce App  │◄───►│   Auth Server   │◄───►│  Foodpanda App  │
│  (Port 8001)    │     │   (Port 8000)   │     │   (Port 8002)   │
└─────────────────┘     └─────────────────┘     └─────────────────┘
```

## ✨ Features

- JWT-based SSO tokens (signed, single-use, 5-min expiry)
- Central user authentication & registration
- CSRF protection with state parameter
- Server-side token validation
- Support for multiple client applications

## 📋 Requirements

- PHP 8.2+
- Composer
- MySQL or SQLite

## 🚀 Installation

### Step 1: Clone Repository
```bash
git clone <repository-url>
cd auth-server
```

### Step 2: Install Dependencies
```bash
composer install
```

### Step 3: Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### Step 4: Configure `.env`

#### For Local Development:
```env
APP_NAME="SSO Auth Server"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=auth_server
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database

# SSO Configuration
SSO_JWT_SECRET=sso-super-secret-key-change-in-production-2024
SSO_TOKEN_EXPIRY=300
ECOMMERCE_URL=http://localhost:8001
FOODPANDA_URL=http://localhost:8002
```

#### For Production:
```env
APP_NAME="SSO Auth Server"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-auth-server.com

DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true

# SSO Configuration (IMPORTANT!)
SSO_JWT_SECRET=your-strong-secret-key-here
SSO_TOKEN_EXPIRY=300
ECOMMERCE_URL=https://your-ecommerce-app.com
FOODPANDA_URL=https://your-foodpanda-app.com
```

### Step 5: Run Migrations & Seed Database
```bash
php artisan migrate --seed
```

### Step 6: Start Server
```bash
php artisan serve --port=8000
```

## 🔑 Demo Credentials

| Email | Password |
|-------|----------|
| demo@example.com | password |

## 📡 API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/sso/authorize` | SSO entry point (clients redirect here) |
| GET | `/login` | Login form |
| POST | `/login` | Handle login |
| GET | `/register` | Registration form |
| POST | `/register` | Handle registration |
| POST | `/api/sso/validate` | Validate SSO token (API) |
| GET/POST | `/logout` | Logout |

## 🔄 SSO Flow

```
1. User visits Ecommerce App → Not logged in
2. Clicks "Login with SSO" → Redirects to Auth Server
3. Auth Server shows login form → User enters credentials
4. Auth Server creates session → Generates JWT token
5. Redirects back to Ecommerce with token
6. Ecommerce validates token → Logs user in ✓

7. User visits Foodpanda App → Not logged in locally
8. Clicks "Login with SSO" → Redirects to Auth Server
9. Auth Server checks session → ALREADY LOGGED IN!
10. Immediately generates new token for Foodpanda
11. Redirects back → Auto-login without password! ✓
```

## 📁 File Structure

```
auth-server/
├── app/
│   ├── Http/Controllers/SsoController.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── SsoToken.php
│   │   └── SsoClient.php
│   └── Services/JwtService.php
├── config/sso.php
├── database/migrations/
├── routes/web.php & api.php
└── resources/views/
```

## 🔧 Troubleshooting

### Clear Cache (after .env changes)
```bash
php artisan config:clear
php artisan cache:clear
```

### Common Issues

| Issue | Solution |
|-------|----------|
| Invalid token | Ensure `SSO_JWT_SECRET` is SAME on all 3 apps |
| Token expired | Tokens expire in 5 minutes, try again |
| Token already used | Tokens are single-use, request new one |

## 📄 License

MIT License
