# Multi-Login System (SSO) - Documentation

## Overview

This project implements a **Single Sign-On (SSO)** system that allows users to log in once and access multiple applications (Ecommerce and Foodpanda) without re-entering credentials.

## Architecture

```
┌─────────────────┐     ┌─────────────────┐     ┌─────────────────┐
│  Ecommerce App  │◄───►│   Auth Server   │◄───►│  Foodpanda App  │
│  (Port 8001)    │     │   (Port 8000)   │     │   (Port 8002)   │
└─────────────────┘     └─────────────────┘     └─────────────────┘
```

### Components

1. **Auth Server** (`auth-server/`) - Central authentication service
   - Port: 8000
   - Handles user registration and login
   - Generates JWT tokens for SSO
   - Validates tokens for client apps

2. **Ecommerce App** (`ecommerce-app/`) - Online shopping platform
   - Port: 8001
   - SSO client application
   - Product catalog and cart functionality

3. **Foodpanda App** (`foodpanda-app/`) - Food delivery platform
   - Port: 8002
   - SSO client application
   - Restaurant listings and food ordering

## How SSO Works

### Authentication Flow

```
1. User visits Ecommerce App → Not logged in
                ↓
2. Redirected to Auth Server (/sso/authorize?client_id=ecommerce)
                ↓
3. Auth Server checks session → Not authenticated
                ↓
4. Shows Login Form → User enters credentials
                ↓
5. Auth Server validates credentials → Creates session
                ↓
6. Generates JWT token (contains user data, expires in 5 min)
                ↓
7. Redirects back to Ecommerce (/sso/callback?token=xyz)
                ↓
8. Ecommerce validates token with Auth Server API
                ↓
9. Auth Server confirms token → Marks token as used (single-use)
                ↓
10. Ecommerce creates/finds local user → Logs user in
                ↓
11. User now authenticated in Ecommerce!

12. User visits Foodpanda App → Not logged in locally
                ↓
13. Redirected to Auth Server (/sso/authorize?client_id=foodpanda)
                ↓
14. Auth Server checks session → ALREADY AUTHENTICATED! (from step 5)
                ↓
15. Immediately generates new JWT token for Foodpanda
                ↓
16. Redirects back to Foodpanda (/sso/callback?token=abc)
                ↓
17. Foodpanda validates token → Logs user in
                ↓
18. User authenticated in Foodpanda WITHOUT entering password!
```

### JWT Token Structure

```json
{
  "iss": "http://localhost:8000",      // Issuer (Auth Server)
  "iat": 1740240000,                   // Issued at timestamp
  "exp": 1740240300,                   // Expires at (5 minutes)
  "sub": 1,                            // Subject (User ID)
  "user": {
    "id": 1,
    "name": "Demo User",
    "email": "demo@example.com"
  },
  "client": "ecommerce",               // Target client app
  "jti": "uuid-token-id"               // Unique token ID
}
```

## Installation & Setup

### Prerequisites

- PHP 8.2+
- Composer
- SQLite (default) or MySQL

### Step 1: Clone/Download Projects

All three projects should be in the same directory:
```
www/
├── auth-server/
├── ecommerce-app/
└── foodpanda-app/
```

### Step 2: Install Dependencies

```bash
# Auth Server
cd auth-server
composer install
php artisan key:generate
php artisan migrate --seed

# Ecommerce App
cd ../ecommerce-app
composer install
php artisan key:generate
php artisan migrate

# Foodpanda App
cd ../foodpanda-app
composer install
php artisan key:generate
php artisan migrate
```

### Step 3: Configure Environment

Ensure all three apps have matching SSO_JWT_SECRET in their `.env` files:

**auth-server/.env:**
```env
APP_URL=http://localhost:8000
SSO_JWT_SECRET=sso-super-secret-key-change-in-production-2024
```

**ecommerce-app/.env:**
```env
APP_URL=http://localhost:8001
SSO_AUTH_SERVER_URL=http://localhost:8000
SSO_JWT_SECRET=sso-super-secret-key-change-in-production-2024
```

**foodpanda-app/.env:**
```env
APP_URL=http://localhost:8002
SSO_AUTH_SERVER_URL=http://localhost:8000
SSO_JWT_SECRET=sso-super-secret-key-change-in-production-2024
```

### Step 4: Start Servers

Open 3 terminal windows and run:

```bash
# Terminal 1 - Auth Server (Port 8000)
cd auth-server
php artisan serve --port=8000

# Terminal 2 - Ecommerce App (Port 8001)
cd ecommerce-app
php artisan serve --port=8001

# Terminal 3 - Foodpanda App (Port 8002)
cd foodpanda-app
php artisan serve --port=8002
```

## Testing the SSO

### Demo Credentials
- **Email:** demo@example.com
- **Password:** password

### Test Flow

1. Open browser and go to: http://localhost:8001 (Ecommerce)
2. Click "Login with SSO"
3. You'll be redirected to Auth Server (http://localhost:8000)
4. Enter demo credentials and login
5. You'll be redirected back to Ecommerce (logged in!)
6. Now open: http://localhost:8002 (Foodpanda) in the same browser
7. Click "Login with SSO"
8. **You should be automatically logged in without entering credentials!**

## File Structure

### Auth Server
```
auth-server/
├── app/
│   ├── Http/Controllers/SsoController.php    # SSO logic
│   ├── Models/
│   │   ├── User.php
│   │   ├── SsoToken.php                      # Token model
│   │   └── SsoClient.php                     # Client app model
│   └── Services/JwtService.php               # JWT generation/validation
├── config/sso.php                            # SSO configuration
├── database/migrations/
│   ├── 2026_02_22_000001_create_sso_tokens_table.php
│   └── 2026_02_22_000002_create_sso_clients_table.php
├── routes/
│   ├── web.php                               # Web routes
│   └── api.php                               # API routes (token validation)
└── resources/views/
    ├── auth/login.blade.php
    ├── auth/register.blade.php
    ├── dashboard.blade.php
    └── home.blade.php
```

### Client Apps (Ecommerce/Foodpanda)
```
ecommerce-app/ (or foodpanda-app/)
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── SsoController.php             # SSO callback handler
│   │   │   └── EcommerceController.php       # App-specific logic
│   │   └── Middleware/SsoAuthenticate.php    # Auth middleware
│   ├── Models/User.php                       # Modified for SSO
│   └── Services/SsoService.php               # SSO client service
├── config/sso.php                            # SSO client config
└── routes/web.php                            # Routes with SSO middleware
```

## API Endpoints

### Auth Server

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/sso/authorize` | SSO entry point (client apps redirect here) |
| GET | `/login` | Login form |
| POST | `/login` | Handle login |
| GET | `/register` | Registration form |
| POST | `/register` | Handle registration |
| POST | `/api/sso/validate` | Validate SSO token (API) |
| GET/POST | `/logout` | Logout from all apps |

### Client Apps

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/login` | Redirect to Auth Server |
| GET | `/sso/callback` | Receive SSO token |
| POST | `/logout` | Logout (invalidates local session) |

## Security Features

1. **JWT Tokens**: Signed tokens prevent tampering
2. **Single-Use Tokens**: Each token can only be used once
3. **Short Expiry**: Tokens expire in 5 minutes
4. **State Parameter**: CSRF protection in OAuth flow
5. **Shared Secret**: All apps use same JWT secret for signature verification
6. **Server-Side Validation**: Tokens validated against Auth Server database

## Customization

### Adding a New Client App

1. Create new Laravel project
2. Install dependencies: `composer require firebase/php-jwt guzzlehttp/guzzle`
3. Copy `config/sso.php` from ecommerce-app
4. Copy `app/Services/SsoService.php`
5. Copy `app/Http/Middleware/SsoAuthenticate.php`
6. Copy `app/Http/Controllers/SsoController.php`
7. Add migration for `sso_user_id` column
8. Update User model with `findOrCreateFromSso` method
9. Register middleware in `bootstrap/app.php`
10. Add routes for SSO callback
11. Update Auth Server's `config/sso.php` with new client

### Production Deployment

1. **Use HTTPS** for all applications
2. **Change JWT Secret** to a strong, random string
3. **Use same domain** for all apps (e.g., auth.example.com, shop.example.com)
4. **Configure CORS** properly if apps are on different domains
5. **Use database sessions** (already configured)
6. **Set proper APP_URL** in all .env files

## Troubleshooting

### "Invalid or expired token" error
- Ensure all apps have the same `SSO_JWT_SECRET`
- Token may have already been used (single-use)
- Token may have expired (5 minute limit)

### "Invalid state parameter" error
- Session may have expired
- Try clearing browser cookies and retrying

### Login loop
- Check that Auth Server's session is working
- Verify Auth Server port (8000) is correct in client configs

### User not syncing between apps
- Each app has its own user table
- Users are created on first login via SSO
- `sso_user_id` links to Auth Server's user ID

## Technologies Used

- **Laravel 12**: PHP framework
- **SQLite**: Database (can be changed to MySQL)
- **JWT (firebase/php-jwt)**: Token generation and validation
- **Guzzle**: HTTP client for API calls
- **Tailwind CSS (CDN)**: Frontend styling
- **Blade**: Templating engine

## License

This project is for educational/demonstration purposes.

---

**Created**: February 2026
**Author**: SSO Demo Project
