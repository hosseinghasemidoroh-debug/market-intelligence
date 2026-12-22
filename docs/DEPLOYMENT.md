# Deployment Specification

## 1. Environment

Environments:
- Local Development
- Testing
- Production

## 2. Requirements

- PHP 8.4 (fixed production runtime; must not be upgraded or assumed to be 8.5+).
- Laravel 13
- MySQL
- Composer
- Node.js
- NPM
- Web Server
- HTTPS in production

## 3. Deployment Principles

- Environment-specific configuration.
- No secrets in Git.
- Production dependencies installed with Composer.
- Frontend assets built before deployment.
- Database migrations only after schema approval.
- Application key securely managed.
- Storage and cache permissions verified.

## 4. Production Configuration

- APP_ENV=production
- APP_DEBUG=false
- HTTPS enabled
- Secure session configuration
- Restricted database access
- Appropriate queue worker configuration

## 5. Deployment Verification

- Application health check
- Database connectivity
- Authentication functionality
- Asset loading
- Storage permissions
- Error log inspection
- API availability

## 6. Rollback

Every deployment must have a documented rollback procedure covering:
- Application release
- Database compatibility
- Configuration
- Uploaded files

Database rollback must not destroy valid production data.
