# SSO BPS Setup Guide

This document explains how to configure and use SSO (Single Sign-On) authentication with BPS SSO for the Kalender BPS DKI Jakarta application.

## Overview

The application now supports two login methods:
1. **Local Login** - Using email and password (existing method)
2. **SSO Login** - Using BPS SSO authentication (new method)

## Prerequisites

The following has already been installed:
- `irsadarief/jkd-sso` package (BPS SSO library)
- Database migration has been run to add SSO fields

## Configuration

### 1. Update .env File

Add the following SSO configuration to your `.env` file:

```env
#--------------------------------------------------------------------
# SSO Configuration
#--------------------------------------------------------------------

SSO_AUTH_SERVER_URL=https://sso.bps.go.id
SSO_REALM=bps
SSO_CLIENT_ID=your-client-id
SSO_CLIENT_SECRET=your-client-secret
SSO_REDIRECT_URI=http://localhost/kalender/auth/sso/callback
SSO_SCOPE=openid profile-pegawai
```

### 2. Required SSO Credentials

You need to obtain the following from BPS IT/SPO:

- **SSO_REALM** - The Keycloak realm name (e.g., "bps")
- **SSO_CLIENT_ID** - Your application's client ID from SSO
- **SSO_CLIENT_SECRET** - Your application's client secret from SSO

### 3. Redirect URI

Make sure the redirect URI matches exactly what's registered in the BPS SSO:
- Development: `http://localhost/kalender/auth/sso/callback`
- Production: `https://your-domain.com/auth/sso/callback`

## Database Schema

The `users` table now includes the following SSO-related fields:

- `sso_id` - Unique SSO user ID
- `nip` - Old NIP
- `nip_baru` - New NIP
- `kode_organisasi` - Organization code
- `kode_provinsi` - Province code
- `kode_kabupaten` - District code
- `alamat_kantor` - Office address
- `provinsi` - Province name
- `kabupaten` - District name
- `golongan` - Grade level
- `jabatan` - Position title
- `eselon` - Echelon level
- `avatar` - Profile photo URL

## How It Works

### SSO Login Flow

1. User clicks "Masuk dengan SSO BPS" button
2. Application redirects to BPS SSO login page
3. User authenticates with BPS credentials
4. SSO redirects back with authorization code
5. Application exchanges code for access token
6. Application retrieves user details from SSO
7. Organization code is validated (only allows `000000031000`)
8. User is created or updated in local database
9. User is logged in and redirected to dashboard

### User Creation/Update Logic

- **First-time login**: Creates new user in database with SSO data
- **Returning login**: Updates existing user with latest SSO data
- **Role assignment**: New SSO users get default role 'user'

### Organization Filtering

Only users with `kode_organisasi = '000000031000'` are allowed. This can be modified in `app/Controllers/SSOController.php`:

```php
$allowedOrganizations = ['000000031000']; // Add more if needed
```

## Routes

The following routes have been added:

```php
// SSO Routes
$routes->get('/auth/sso',            'SSOController::redirectToSSO');
$routes->get('/auth/sso/callback',   'SSOController::redirectToSSO');
$routes->get('/auth/sso/logout',     'SSOController::logout');
```

## Files Created/Modified

### New Files
- `app/Controllers/SSOController.php` - SSO authentication logic
- `app/Database/Migrations/2026-03-05-203001_AddSSOFieldsToUsersTable.php` - Database migration

### Modified Files
- `composer.json` - Added irsadarief/jkd-sso dependency
- `app/Models/UserModel.php` - Added SSO fields to $allowedFields
- `app/Views/auth/login.php` - Added SSO login button
- `app/Config/Routes.php` - Added SSO routes
- `.env` - Added SSO configuration

## Testing

### 1. Without SSO Credentials
Before configuring SSO credentials, the login page will still work with local authentication.

### 2. After SSO Configuration
1. Configure `.env` with proper SSO credentials
2. Visit `/login`
3. Click "Masuk dengan SSO BPS" button
4. Login with your BPS SSO account
5. Verify you're redirected to dashboard after successful login

### 3. Testing Organization Filter
Try logging in with an account from a different organization. You should see an error message:
```
Maaf, Anda tidak memiliki akses ke aplikasi ini. Hanya pengguna dari organisasi tertentu yang diizinkan.
```

## Troubleshooting

### Error: "Library JKD-SSO belum terinstall"
```bash
composer require irsadarief/jkd-sso
```

### Error: "Konfigurasi SSO belum lengkap"
Make sure all required SSO environment variables are set in `.env`:
- SSO_REALM
- SSO_CLIENT_ID
- SSO_CLIENT_SECRET

### Error: "Invalid state - kemungkinan serangan CSRF terdeteksi"
This is a security protection. Try logging in again. If it persists, clear your browser cookies and cache.

### Error: "Gagal autentikasi SSO"
Check:
1. SSO credentials are correct
2. Redirect URI matches what's registered in SSO
3. SSO server is accessible
4. Firewall/network allows connections to SSO

### Users can't login despite having correct credentials
1. Verify their `kode_organisasi` matches the allowed organizations list
2. Check the `aktif` flag is set to 1 in the database
3. Review error messages in the browser console or logs

## Security Considerations

1. **State Parameter**: CSRF protection using OAuth2 state parameter
2. **Organization Filter**: Only allows authorized organizations
3. **HTTPS**: Use HTTPS in production for all SSO communications
4. **Secret Management**: Never commit SSO_CLIENT_SECRET to version control
5. **Session Management**: Session is regenerated after login

## Logout

Users logged in via SSO will be logged out from both the application and the SSO server when they click logout.

## Support

For SSO-related issues:
1. Check SSO server status
2. Verify configuration with BPS IT/SPO
3. Review application logs in `writable/logs/`

For application issues:
- Check database connectivity
- Verify migrations have been run
- Review PHP error logs