# Development Guide

## Project Overview

The Service Marketplace is structured following clean architecture principles with clear separation of concerns:

- **Models**: Define data structures and relationships
- **Services**: Contain business logic (ListingService, EnquiryService, ModerationService)
- **Controllers**: Handle HTTP requests/responses, delegate to services
- **Policies**: Define authorization rules
- **Form Requests**: Handle validation and authorization for forms/APIs
- **Views**: Blade templates for rendering HTML

## Key Principles

### 1. Controllers are Thin
Controllers should only:
- Handle HTTP requests/responses
- Delegate business logic to services
- Handle exceptions and redirect/return responses

**Bad:**
```php
public function store(Request $request) {
    $request->validate([...]);
    $listing = Listing::create($request->all());
    return view('listings.show', ['listing' => $listing]);
}
```

**Good:**
```php
public function store(StoreListingRequest $request) {
    $listing = $this->listingService->createListing(
        array_merge($request->validated(), ['user_id' => auth()->id()])
    );
    return redirect()->route('listings.show', $listing);
}
```

### 2. Services Encapsulate Business Logic
Services should contain:
- Core business rules
- Complex operations (searches, filtering)
- Cross-model concerns
- Data manipulation before persistence

**Example:**
```php
class ListingService {
    public function createListing(array $data): Listing {
        $data['status'] = 'pending'; // Auto-set status
        $listing = Listing::create($data);
        
        if (isset($data['images'])) {
            $this->attachImages($listing, $data['images']);
        }
        
        return $listing;
    }
}
```

### 3. Use Form Requests for Validation
- Centralize validation logic
- Add authorization checks
- Custom error messages

```php
class StoreListingRequest extends FormRequest {
    public function authorize() {
        return auth()->check() && auth()->user()->isProvider();
    }
    
    public function rules() {
        return [
            'title' => 'required|string|max:255',
            // ...
        ];
    }
}
```

### 4. Policies Control Authorization
- Never mix authorization with business logic
- Use policies for all authorization decisions
- Reference in controllers via `$this->authorize()`

```php
Route::put('/listings/{listing}', [ListingController::class, 'update'])
    ->middleware('can:update,listing');  // Uses UpdateListingPolicy
```

## Common Tasks

### Adding a New Feature

1. **Update Database Schema**
   ```bash
   php artisan make:migration add_feature_to_listings
   ```

2. **Create/Update Model**
   ```php
   // Add relationship or scope
   public function scopeFeature($query) {
       return $query->where('feature', true);
   }
   ```

3. **Create Service Method**
   ```php
   public function getFeatureListings() {
       return Listing::approved()->feature()->get();
   }
   ```

4. **Create Controller Method**
   ```php
   public function feature() {
       $listings = $this->service->getFeatureListings();
       return view('listings.feature', compact('listings'));
   }
   ```

5. **Create Blade View**
   ```blade
   @foreach($listings as $listing)
       <!-- render listing -->
   @endforeach
   ```

6. **Add Route**
   ```php
   Route::get('/featured', [ListingController::class, 'feature'])->name('listings.featured');
   ```

7. **Add Tests**
   ```php
   public function test_can_get_featured_listings() {
       $listing = Listing::factory()->create(['featured' => true]);
       $response = $this->get(route('listings.featured'));
       $response->assertSee($listing->title);
   }
   ```

### Querying with Scopes

The models have useful scopes to make queries clean:

```php
// Listings
Listing::approved() // Only approved
Listing::search('keyword') // Full-text search
Listing::inCategory($id) // Filter by category
Listing::inLocation('Sydney', 'Parramatta') // Filter by location
Listing::withinPriceRange(50, 200) // Filter by price
Listing::byProvider($id) // Filter by provider

// Enquiries
Enquiry::forProvider($id) // Get provider's enquiries
Enquiry::fromCustomer($id) // Get customer's enquiries
Enquiry::open() // Only open enquiries
```

Example:
```php
$listings = Listing::approved()
    ->inCategory(1)
    ->inLocation('Sydney')
    ->search('plumbing')
    ->withinPriceRange(50, 200)
    ->latest()
    ->paginate(12);
```

### Testing

Run tests with:
```bash
php artisan test
php artisan test tests/Unit/ListingServiceTest
php artisan test --coverage
```

Write tests for:
- Service methods (unit tests)
- HTTP endpoints (feature tests)
- Authorization (policy tests)
- Validation (form request tests)

**Example Unit Test:**
```php
public function test_can_search_by_price() {
    Listing::factory()->create(['status' => 'approved', 'price' => 100]);
    
    $results = $this->service->searchListings([
        'min_price' => 50,
        'max_price' => 150
    ]);
    
    $this->assertTrue($results->total() > 0);
}
```

## Performance Tips

### Database
- Use eager loading: `.with(['provider', 'category'])`
- Use indexes for filtered columns
- Avoid N+1 queries (verified via tests)
- Use pagination for large result sets

### Caching
```php
// Cache categories (rarely change)
$categories = Cache::rememberForever('categories', fn() => Category::all());

// Cache search results
$results = Cache::remember('search:' . md5(json_encode($filters)), 300, fn() =>
    $this->listingService->searchListings($filters)
);
```

### Views
- Use Blade template caching in production
- Lazy-load images: `class="lazy"`
- Minimize HTTP requests
- Compress assets via Laravel mix

## Code Style

Follow PSR-12 PHP coding standards:

```php
// Always type hint
public function createListing(array $data): Listing { }

// Use meaningful variable names
$approvedListings = Listing::approved()->get();

// Comments explain WHY, not WHAT
// Status must be pending to ensure moderation
$listing->status = 'pending';

// Group related logic
$listing = $this->create($data);
if ($images) {
    $this->attachImages($listing, $images);
}

// Early returns
if (!$user->isProvider()) {
    throw new \Exception('Only providers...');
}
```

## Debugging

### Enable Debug Mode
```env
APP_DEBUG=true
```

### Use dd() and dump()
```php
dd($listing); // die and dump
dump($listing); // dump without die
```

### Check Logs
```bash
tail -f storage/logs/laravel.log
```

### Database Queries
```php
// Enable query logging
DB::enableQueryLog();
$listings = Listing::all();
dd(DB::getQueryLog());
```

### Test Database Queries
```bash
php artisan test --debug
```

## Git Workflow

1. Create feature branch:
   ```bash
   git checkout -b feature/add-ratings
   ```

2. Make commits:
   ```bash
   git commit -m "Add listing rating system"
   ```

3. Push and create PR:
   ```bash
   git push origin feature/add-ratings
   ```

4. After merging:
   ```bash
   git checkout main
   git pull origin main
   ```

## Deployment

### Production Checklist
- [ ] `APP_DEBUG=false`
- [ ] `APP_ENV=production`
- [ ] Update APP_KEY if migrating
- [ ] Run migrations: `php artisan migrate --force`
- [ ] Clear cache: `php artisan config:cache`
- [ ] Cache routes: `php artisan route:cache`
- [ ] Build assets: `npm run build`
- [ ] Set up storage symlink: `php artisan storage:link`
- [ ] Configure proper logging
- [ ] Set up Redis for caching/sessions
- [ ] Enable HTTPS
- [ ] Set up monitoring/alerting

## Troubleshooting

### 500 Error
1. Check `storage/logs/laravel.log`
2. Ensure database is running
3. Run migrations: `php artisan migrate`
4. Clear cache: `php artisan cache:clear`

### Database Issues
```bash
# Reset database
php artisan migrate:fresh --seed

# Check migrations
php artisan migrate:status
```

### Auth Issues
- Check user role: `dd(auth()->user()->role)`
- Verify policies: Check `app/Policies`
- Test authorization: `dd(auth()->user()->can('view', $listing))`

## Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Blade Templates](https://laravel.com/docs/blade)
- [Eloquent ORM](https://laravel.com/docs/eloquent)
- [Form Requests](https://laravel.com/docs/validation#form-request-validation)
- [Authorization](https://laravel.com/docs/authorization)
