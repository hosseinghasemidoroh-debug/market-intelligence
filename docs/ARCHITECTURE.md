# Trading Market Intelligence System
# Architecture Document

## 1. System Overview

Trading Market Intelligence System is a web-based platform for managing financial markets, instruments, indicators, indicator relationships, market observations, events, news, and data sources.

The MVP focuses on building a reliable management and data foundation for future integration with AI models, n8n workflows, external data providers, and Telegram.

The MVP does not perform automated trading, predictions, or AI-based analysis.

## 2. Architecture Style

- Modular Monolith
- Domain-oriented module separation
- Centralized relational database
- REST API with versioning
- Server-rendered web interface
- Explicit service boundaries
- No microservices in the MVP

## 3. Technology Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 13 |
| Runtime | PHP 8.4 (fixed production runtime) |
| Database | MySQL |
| Frontend | Blade |
| Reactive UI | Livewire 3 |
| CSS Framework | Bootstrap 5 RTL |
| Typography | Vazirmatn |
| Asset Bundler | Vite |
| API | REST API |
| API Prefix | /api/v1/ |

## 4. Core Modules

1. Authentication and Administration
2. Dashboard
3. Markets and Submarkets
4. Instruments
5. Indicators and Indicator Categories
6. Indicator Relationships
7. Context and Relationship Rules
8. Manual Observations
9. Market Data
10. Sources
11. Events
12. News
13. Workflow Management
14. API Management
15. Import and Export
16. Audit Logging
17. Notifications
18. System Settings

## 5. Domain Architecture

### 5.1 Markets

Markets are dynamically managed by Super Admin.

Examples:
- Forex
- Gold
- Oil
- Cryptocurrencies

The architecture must support hierarchical market structures without requiring a predefined parent market.

### 5.2 Submarkets

Submarkets represent subdivisions of markets.

Examples:
- Forex: Major, Minor, Exotic
- Gold: Spot, Futures
- Oil: Brent, WTI
- Cryptocurrencies: Spot, Futures, Perpetual

### 5.3 Instruments

Instruments are managed independently and can be associated with appropriate markets and submarkets.

### 5.4 Indicators

Indicators are dynamically managed and categorized.

Indicators can have relationships with:
- Markets
- Submarkets
- Instruments

### 5.5 Indicator Relationships

Relationships must support:
- Impact coefficient between -1 and +1
- Impact direction: Direct, Inverse, Neutral
- Impact strength: Weak, Medium, Strong
- Time horizon
- Contextual conditions
- Priority
- Validity period
- Status
- Rationale
- Provenance
- Revision history

More-specific relationships must be able to override or refine broader relationships according to explicit rules.

No arbitrary averaging or implicit additive calculation is permitted.

## 6. Relationship Resolution

The system must support the following relationship modes:

- Inherit
- Override
- Independent
- Combine

Resolution must consider specificity, priority, context, validity period, and conflicts.

Unresolved conflicts must be reported rather than silently resolved.

## 7. User and Access Architecture

MVP:
- Super Admin is the only human user role.
- Public registration is disabled.
- Accounts are provisioned securely.

Future:
- Additional human roles may be introduced.
- AI integrations must use dedicated Service Accounts or API Clients.
- AI services must not impersonate human users.

Authorization must use Laravel Policies and Gates.

## 8. Data and Time Architecture

- Database timestamps use UTC.
- Database dates use Gregorian representation.
- User interface supports Jalali dates.
- Historical revisions must be preserved.
- Valid time and system time must be distinguishable.
- Observations must retain their original source and observation timestamp.
- Revised observations must not silently overwrite historical values.
- Historical analysis must prevent look-ahead bias.

## 9. Integration Architecture

Future integrations:
- AI/ML models
- n8n
- External market data providers
- News providers
- Telegram

These integrations are outside the MVP implementation scope.

The system must explicitly display integration states such as:
- Not Configured
- Not Connected
- Connected
- Disabled
- Error

No simulated integration status or fabricated data is permitted.

## 10. API Architecture

- REST API
- Versioned prefix: /api/v1/
- Dedicated API Clients
- Scoped permissions
- Rate limiting
- Revocation support
- Request logging
- Idempotency where required

## 11. Security Architecture

- Laravel authentication
- Policies and Gates
- CSRF protection
- Input validation
- XSS prevention
- SQL injection prevention
- Secure password hashing
- Session security
- Rate limiting
- Secure file uploads
- Secret management
- Immutable audit history
- No credentials in generic data fields or audit logs

## 12. Frontend Architecture

- Persian-first interface
- RTL layout
- Bootstrap 5 RTL
- Vazirmatn font
- Responsive design
- Right-side navigation
- Light and dark themes
- Meaningful empty states
- No fabricated charts or metrics

## 13. Background Processing

The MVP must avoid blocking HTTP requests with heavy processing.

Future AI analysis, data ingestion, and long-running operations must use appropriate queue workers.

## 14. Testing Strategy

Tests must cover:
- Domain logic
- Authentication and authorization
- Validation
- Relationship inheritance
- Override and combination rules
- Conflict detection
- Temporal history
- API access and scopes
- Import and export
- Security-sensitive operations

## 15. Architectural Constraints

- No microservices in the MVP.
- No premature AI integration.
- No automated trading.
- No fabricated market data.
- No unapproved AI-generated records.
- No database migrations before approval of the database design and ERD.
- No unnecessary dependencies.
- Preserve modularity without overengineering.

## 16. Future Development Principle

The MVP must provide a reliable, auditable, and extensible foundation.

Future capabilities must be added through explicit modules and interfaces without compromising the integrity of existing domain data.
