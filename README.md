# Service Marketplace Platform

A Laravel-based service marketplace platform similar to Hipages.com.au, allowing service providers to list their services, customers to search and contact providers, and administrators to moderate content.

## Overview

The Service Marketplace is a production-ready platform built with:
- **Backend**: Laravel 12 with clean architecture principles
- **Frontend**: Blade templates with Bootstrap 5
- **Database**: MySQL with optimized indexing
- **Testing**: PHPUnit with unit and feature tests

## Key Features

### For Customers
- Browse service listings with advanced filtering
- Search by keywords, category, location, and price range
- Send enquiries to service providers
- Contact providers without exposing email addresses
- Track enquiry status
- Sort results by relevance, newest, or price

### For Service Providers
- Create and manage service listings
- Upload multiple images per listing
- Set hourly or fixed pricing
- Receive and reply to customer enquiries
- Track listing performance
- View enquiry history

### For Administrators
- Moderate pending listings before approval
- Approve, reject, or suspend listings
- View comprehensive moderation logs
- Enforce content quality standards
- Manage spam and abusive listings

## Architecture & Design Decisions

### 1. Separation of Concerns

**Models & Repositories**
- Eloquent models define data structure and relationships
- Models are kept thin with only relationship logic and scopes
- All complex business logic is extracted to services

**Services Layer**
- `ListingService`: Handles listing creation, updates, search, and deletion
- `EnquiryService`: Manages enquiry creation and status management
- `ModerationService`: Handles admin actions and audit trails
- Services encapsulate all business rules and are easily testable

**Controllers**
- Controllers are thin and delegate to services
- Responsible for HTTP request handling and validation only
- No business logic in controllers (Laravel best practice)

**Form Requests**
- Centralized validation logic via `FormRequest` classes
- Custom error messages for better UX
- Authorization checks built into form requests

**Policies**
- `ListingPolicy`: Defines who can view, create, update, delete listings
- `EnquiryPolicy`: Manages enquiry access and permissions
- Keeps authorization rules consistent across the application

### 2. Database Design

**Tables & Relationships**
```
users (id, name, email, role, city, suburb, ...)
  ├── listings (user_id)
  │   ├── listing_images (listing_id)
  │   └── enquiries (listing_id)
  ├── enquiries (customer_id, provider_id)
  └── admin_actions_log (admin_id)
```

**Indexing Strategy**
- Single-column indexes on frequently filtered columns (status, city, suburb)
- Composite indexes for complex queries:
  - `(category_id, status, created_at)` for category/status filtering
  - `(status, city, suburb)` for location-based search
  - `(user_id, status)` for provider's listings
- Full-text indexes on `title` and `description` for keyword search
- Foreign key indexes automatically created by relationships

**Listing Statuses**
- `draft`: Created but not submitted for approval
- `pending`: Awaiting admin review
- `approved`: Public listing, searchable
- `suspended`: Removed from search due to policy violation

**Enquiry Statuses**
- `open`: New enquiry, awaiting provider response
- `replied`: Provider has responded
- `closed`: Marked as complete by either party

### 3. RESTful API Design

The platform provides RESTful APIs for future extensions (mobile apps, integrations):

**Public Endpoints** (no authentication)
- `GET /api/listings` - List all approved listings
- `GET /api/listings/{id}` - Get listing details
- `GET /api/search` - Advanced search with filters
- `GET /api/categories` - List all categories

**Protected Endpoints** (requires authentication)
- `POST /api/listings` - Create listing
- `PUT /api/listings/{id}` - Update listing
- `DELETE /api/listings/{id}` - Delete listing
- `POST /api/listings/{id}/enquire` - Send enquiry
- `GET /api/enquiries` - Get user's enquiries
- `POST /api/admin/listings/{id}/approve` - Admin approval

**Authentication**: Using Laravel Sanctum for API authentication

### 4. Search & Discovery

**Full-Text Search**
- MySQL FULLTEXT indexes on title and description
- Fallback to LIKE queries for databases without full-text support
- Boolean mode for advanced search operators

**Filtering Strategy**
- Category filtering: Uses indexed `category_id`
- Location filtering: Composite index `(city, suburb)`
- Price filtering: `BETWEEN` queries on `price` column
- Status filtering: Defaults to `approved` only for public search

**Pagination**
- 12 results per page for better UX
- Efficient offset-based pagination for initial browse
- Cursor-based pagination ready for high-volume scenarios

### 5. Security Measures

**Authentication & Authorization**
- Laravel Breeze (or Sanctum) for auth
- Role-based access control (customer, provider, admin)
- Policies enforce all authorization decisions
- Form requests validate authorization before handling requests

**Input Validation**
- All user inputs validated via Form Requests
- File uploads restricted to images (MIME type checking)
- XSS protection via Blade template escaping
- CSRF protection on all forms

**Email Exposure Prevention**
- Customers must send enquiries through the system
- Provider emails never exposed to customers
- Enquiry messages are the only contact mechanism
- Audit trail tracks all actions

**Data Protection**
- Hashed passwords using bcrypt
- Sensitive data (admin logs) only accessible to admins
- Foreign key constraints prevent data orphaning
- Created_at/updated_at timestamps for audit tracking

## Scaling Strategies

### 1. Scaling Search to Millions of Listings

**Database Optimization**
- **Composite Indexes**: Target the most common filter combinations
  - `(status, category_id, created_at)` for browsing by category
  - `(status, city, suburb, created_at)` for location-based search
- **Partitioning**: Partition listings table by `status` or `city` for hot data
- **Archiving**: Move old suspended listings to archive table

**Full-Text Search Enhancement**
- Use Elasticsearch instead of MySQL full-text for millions of listings
- Elasticsearch handles complex relevance scoring and typo tolerance
- Sync Elasticsearch with database via queued jobs

**Caching Strategy**
- Cache categories (changes rarely): `Cache::rememberForever('categories', fn() => Category::all())`
- Cache featured listings: 1-hour TTL to reduce database load
- Cache search results: 5-minute TTL for frequently used filters
- Use Redis for session/cache storage at scale

**Pagination Optimization**
- Avoid deep pagination with offset limits
- Implement cursor-based pagination for large datasets
- Use SQL `LIMIT` efficiently: `SELECT ... ORDER BY id DESC LIMIT 1000, 12`

**Read Replicas**
- Set up MySQL read replicas for search queries
- Write to primary, read from replicas
- Use Laravel's `--read` connection for SELECT queries

### 2. Preventing Spam & Abuse

**Rate Limiting**
- Limit listing creation to 10 per day per provider
- Limit enquiries to 5 per day per customer to same provider
- Laravel's `RateLimiter` middleware: `'throttle' => 'listings:10,1440'`

**Content Moderation**
- Automatic flagging of listings with:
  - Contact information in description (phone, email)
  - Excessive links or suspicious URLs
  - Keywords matching common spam patterns
- Manual admin review for flagged content
- Three-strike system: 3 suspensions = permanent ban

**User Verification**
- Email verification required before creating listings
- Phone number verification for providers (optional upgrade)
- Trust score system based on enquiry response rates

**Spam Detection**
- Monitor enquiry patterns: Same customer to multiple providers in short time
- Flag identical listings from different accounts
- Monitor image uploads for duplicates/watermarks
- Machine learning for anomaly detection at scale

**Account Management**
- Suspend accounts with multiple policy violations
- Implement cooldown periods: 7-day ban, 30-day ban, permanent
- Two-factor authentication for provider accounts
- Audit logs track all admin actions against accounts

### 3. Moderation Workflow Design

**Listing Lifecycle**
```
draft → submitted for approval → pending review
                                    ↓
                        [Admin Decision]
                           /    |    \
                      approve  reject  suspend
                        ↓        ↓       ↓
                      approved pending suspended
                        ↓
                    [searchable/visible]
```

**Moderation Queue**
- Sort pending listings by:
  - Newest first (24-hour SLA for first response)
  - Complexity score (flagged content reviewed first)
  - Provider reputation (new providers get extra scrutiny)

**Admin Dashboard**
- Real-time pending listing count
- Moderation metrics: approval rate, avg review time
- Filter/search pending listings by category, date, provider
- Bulk actions: Approve/reject multiple listings

**Appeals Process**
- Providers can appeal suspended listings
- Appeals logged with original reason + appeal message
- Different admin reviews appeal for fairness
- 48-hour response SLA on appeals

**Audit Trail**
- `AdminActionLog` table tracks every moderation action
- Stores: admin_id, action, model_type, model_id, reason, timestamp
- Immutable audit trail for compliance/disputes
- Reports: Who approved/rejected by whom, when, why

**Notifications**
- Send email when listing is approved
- Send email when listing is rejected (with reason)
- Send email when suspended (with reason + appeal link)
- Let providers know their enquiry response rate

### 4. Multi-Region Support

**Database Strategy**
- Primary database in main region
- Read replicas in secondary regions
- Cross-region replication with lag tolerance
- Failover to replica if primary fails

**Application Deployment**
- Deploy to multiple regions (AWS, DigitalOcean, etc.)
- Use geo-routing (CloudFlare, Route53) to direct users to closest region
- Centralized authentication (SSO) across regions
- Region-aware service localization

**Location-Based Features**
- Store provider location in listings
- Default search to user's region/city
- Cross-border listings appear in search with travel fee note
- Geohashing for efficient location queries

**Data Consistency**
- Eventually consistent model for user-generated content
- Strong consistency for transactions (enquiries, approvals)
- Conflict resolution: Last-write-wins or application logic
- Reconciliation jobs to fix inconsistencies

**Localization**
- Multi-currency support (USD, AUD, GBP, etc.)
- Regional pricing adjustments
- Timezone-aware scheduling
- Language translations (i18n)

**Compliance**
- GDPR: Right-to-be-forgotten, data export
- Regional data residency requirements
- Tax compliance per jurisdiction
- Age verification for certain service categories

## Setup Instructions

### Prerequisites
- PHP 8.2+
- Composer
- MySQL 5.7 or MariaDB 10.3+
- Node.js 16+ (for Vite/asset compilation)

### Installation

1. **Clone and Install Dependencies**
   ```bash
   git clone <repository-url> service-marketplace
   cd service-marketplace
   composer install
   npm install
   ```

2. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Database Configuration**
   Update `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=service_marketplace
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Run Migrations & Seeders**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

5. **Build Frontend Assets**
   ```bash
   npm run build
   # Or for development:
   npm run dev
   ```

6. **Storage Symlink** (for image uploads)
   ```bash
   php artisan storage:link
   ```

7. **Start Development Server**
   ```bash
   php artisan serve
   ```

   Visit `http://localhost:8000`

### Test Credentials

**Admin**
- Email: `admin@example.com`
- Password: `password`

**Provider**
- Email: `sarah.plumber@example.com`
- Password: `password`

**Customer**
- Email: `customer@example.com`
- Password: `password`

## Running Tests

```bash
# Run all tests
php artisan test

# Run specific test class
php artisan test tests/Unit/ListingServiceTest

# Run with coverage
php artisan test --coverage

# Run feature tests only
php artisan test tests/Feature
```

### Test Coverage
- **ListingServiceTest**: Create, update, search, delete listings
- **EnquiryServiceTest**: Create enquiries, check duplicates, mark replied
- **ListingFeatureTest**: Full HTTP flow for CRUD operations
- **EnquiryFeatureTest**: Enquiry sending and status updates

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── HomeController.php
│   │   ├── ListingController.php
│   │   ├── EnquiryController.php
│   │   ├── AdminController.php
│   │   └── Api/
│   │       ├── ListingController.php
│   │       ├── SearchController.php
│   │       ├── EnquiryController.php
│   │       └── ModerationController.php
│   ├── Requests/
│   │   ├── StoreListingRequest.php
│   │   ├── UpdateListingRequest.php
│   │   ├── StoreEnquiryRequest.php
│   │   ├── ApproveListing.php
│   │   └── SuspendListingRequest.php
│   └── Middleware/
├── Models/
│   ├── User.php
│   ├── Listing.php
│   ├── Category.php
│   ├── Enquiry.php
│   ├── ListingImage.php
│   └── AdminActionLog.php
├── Services/
│   ├── ListingService.php
│   ├── EnquiryService.php
│   └── ModerationService.php
├── Policies/
│   ├── ListingPolicy.php
│   └── EnquiryPolicy.php
└── Providers/
    ├── AppServiceProvider.php
    └── AuthServiceProvider.php

routes/
├── web.php (Blade-based routes)
└── api.php (JSON API routes)

resources/views/
├── layouts/app.blade.php
├── home.blade.php
├── listings/
│   ├── search.blade.php
│   ├── show.blade.php
│   ├── create.blade.php
│   ├── edit.blade.php
│   └── my-listings.blade.php
├── enquiries/
│   ├── provider-inbox.blade.php
│   ├── customer-sent.blade.php
│   └── show.blade.php
└── admin/
    ├── dashboard.blade.php
    ├── pending-listings.blade.php
    ├── moderate-listing.blade.php
    └── logs.blade.php

database/
├── migrations/
├── factories/
│   ├── CategoryFactory.php
│   ├── ListingFactory.php
│   └── EnquiryFactory.php
└── seeders/
    └── DatabaseSeeder.php
```

## Performance Considerations

### Database Query Optimization
- Use eager loading with `with(['provider', 'category', 'images'])` to prevent N+1 queries
- Index all frequently filtered/joined columns
- Composite indexes for multi-column WHERE clauses

### Caching
- Cache categories (rarely change)
- Cache featured listings (1 hour TTL)
- Cache search results (5 minute TTL) for repeated searches
- Use Redis for session/cache in production

### Frontend Performance
- Bootstrap 5 CDN for minimal bundle size
- Image lazy-loading via HTML5
- Pagination limits results to 12 per page
- Defer non-critical JavaScript

## Future Enhancements

### Phase 2
- [ ] Redis caching for search results and categories
- [ ] Background job queues for notification emails
- [ ] Provider review/rating system
- [ ] Messaging thread history
- [ ] Payment integration for premium listings

### Phase 3
- [ ] Mobile app (React Native/Flutter)
- [ ] Advanced analytics for providers
- [ ] Service booking calendar integration
- [ ] Map-based browsing of nearby services
- [ ] Video profiles for providers

### Phase 4
- [ ] Machine learning for spam detection
- [ ] Personalized recommendations
- [ ] Multi-language support
- [ ] Advanced moderation AI
- [ ] Blockchain verification for high-trust services

## License

This project is open source and is licensed under the MIT license.

## Support

For issues and questions, please create a GitHub issue or contact the development team.

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
