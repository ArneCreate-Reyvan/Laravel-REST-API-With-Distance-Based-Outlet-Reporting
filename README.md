<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## BACKEND ECOMMERCE CRUD API – TECHNICAL USAGE

1. Project Requirements
Before running the project, ensure the following are installed:
•	PHP (compatible with Laravel)
•	Composer
•	MySQL
•	Web server (Laravel built-in server or Apache/Nginx)
•	Git (optional, for cloning)

2. Project Setup

2.1 Clone Repository
git clone <repository-url>
cd eCommerceApi

2.2 Install Dependencies
composer install

2.3 Environment Configuration
Copy the environment file:

cp .env.example .env
Update the following in .env:
•	Database name
•	Database username
•	Database password
Example:
Code snippet
DB_DATABASE=ecommerce_api
DB_USERNAME=root
DB_PASSWORD=

3. Application Key
Generate Laravel application key:

php artisan key:generate

4. Database Setup
4.1 Run Migrations
   
php artisan migrate

4.2 Seed Initial Data
This project already has seeders at database/seeders. Seed the initial data by running:

php artisan db:seed
This will populate:
•	Brands
•	Outlets
•	Products
•	Places (e.g., Monas)

4.3 SQL File
Meanwhile, the SQL file for the query and the complete database are stored at database/sql.

5. Running the Application
Start the development server:

php artisan serve
Default base URL: http://127.0.0.1:8000

6. Viewing All Registered API Routes
To see all available routes:

php artisan route:list
This command allows interviewers to:
•	Verify endpoint structure
•	See HTTP methods
•	Confirm controller usage
•	Inspect middleware

7. API Documentation (Swagger / OpenAPI)
7.1 Generate Swagger Documentation

php artisan l5-swagger:generate

7.2 Open Swagger UI
Open the following URL in a browser: http://127.0.0.1:8000/api/documentation
From Swagger UI, interviewers can:
•	Browse all endpoints
•	Read endpoint descriptions
•	View parameters and response schemas
•	Execute API requests directly

8. Core API Endpoints Overview
8.1 CRUD Endpoints
Available for: Brands, Outlets, Products, and Places. Each supports:
•	Create
•	Read
•	Update
•	Delete

9. Distance Report Endpoints
9.1 Distance Report for All Brands
•	Endpoint: GET /api/brands/report/distance/{place}
•	Optional Query Parameters: ?sort=asc | desc
•	Example: http://127.0.0.1:8000/api/brands/report/distance/Monas?sort=desc

9.2 Distance Report for a Specific Brand
•	Endpoint: GET /api/brands/{brandId}/report/distance/{place}
•	Example: http://127.0.0.1:8000/api/brands/1/report/distance/Monas

10. Distance Calculation Explanation
•	Distance is calculated using the Haversine Formula.
•	Calculation is executed directly in SQL.
•	Results are returned in kilometers (distance_km).

This approach:
•	Improves performance
•	Allows direct sorting by distance
•	Avoids unnecessary PHP-side computation

11. Sorting Behavior
Sorting is applied at the database level. Supported values:
•	asc → nearest outlets first
•	desc → farthest outlets first
•	Invalid values automatically default to asc.

12. Caching Behavior
Distance reports are cached to improve performance.

12.1 What Is Cached
•	Distance report results
•	Based on place, brand, and sort order

12.2 Cache Duration
•	60 seconds

12.3 Cache Benefits
•	Reduced database load
•	Faster repeated API responses
•	Optimized reporting queries

13. Error Handling
Common responses:
•	404 Not Found → Place or Brand not found
•	Validation errors → Missing or invalid parameters
•	Laravel’s firstOrFail() ensures data consistency.

14. Recommended Testing Flow
•   Run php artisan route:list
•   Open Swagger UI
•   Test CRUD endpoints
•   Test distance report endpoints
•   Change sort order
•   Repeat request to observe caching behavior
•   Inspect SQL based distance results

15. Code Structure Overview
Plaintext
app/
 ├── Http/
 │    └── Controllers/
 ├── Services/
 ├── Models/
 ├── Database/
 └── Routes/

Key logic resides in:
•	Controllers → Request handling
•	Services → Business logic and Distance computation
•	Models → SQL and Data Fetching



## BACKEND ECOMMERCE CRUD API – Documentation
## 1. Project Overview

This project is a backend REST API built to fulfill a Backend Developer Intern technical test.
    It demonstrates the ability to design, implement, and document a real-world backend system using Laravel, MySQL, and clean architecture principles.

Core Business Problem

Given:
 
- Brands

- Each brand has multiple outlets

- Each brand has multiple products

The system must:

- Provide CRUD APIs

- Generate a distance-based outlet report

- Calculate distance from a specific place (e.g. Monas Jakarta)

- Support sorting and caching

## 2. Tech Stack

- Framework: Laravel

- Language: PHP

- Database: MySQL

- ORM: Eloquent

- Documentation: Swagger (OpenAPI)

- Caching: Laravel Cache (File driver)

- Architecture Pattern: Controller → Service → Database

## 3. Database Design
- Tables

- brands

- outlets

- products

- places

Relationships

- One Brand → Many Outlets

- One Brand → Many Products

- One Place → Used as a reference for distance calculation

Design Decisions

- Primary keys (brandId, outletId, productId)

- Foreign key constraints for data integrity

- Latitude & longitude stored as decimal for accuracy

This allows:

    Clear ownership between entities

    Easy aggregation (COUNT, GROUP BY)

    Efficient distance calculations

## 4. API Architecture

Layered Structure

        Controller
            ↓
    Service (Business Logic)
            ↓
    Models (Query/SQL)
            ↓
        Database

Why this matters?

- Controllers stay thin and readable
- Business logic is reusable and testable
- SQL logic is centralized and controlled
- Easier to extend and maintain

## 5. CRUD Endpoints

Each entity (Brand, Outlet, Product, Place) supports standard CRUD operations using RESTful principles.

Interviewers can test:

- Input validation
- HTTP status codes
- Resource consistency
- Naming conventions
- Route structure

## 6. Distance Report Feature (Core Feature)

Endpoint – All Brands
    GET /api/brands/report/distance/{place}?sort=asc|desc

Endpoint – Single Brand
    GET /api/brands/{brandId}/report/distance/{place}?sort=asc|desc

Returned Data

- Brand name
- Outlet name
- Address
- Latitude & longitude
- Total products per brand
- Place name
- Distance from place (in KM)

Distance Formula

    Uses the Haversine Formula implemented directly in SQL to calculate geographic distance efficiently at the database level.

## 7. Why Distance Calculation Is Done in SQL

Reasoning

- Database engines are optimized for aggregation and math

- Avoids pulling large datasets into PHP memory

- Enables sorting by distance directly

- Reduces application-level computation

This approach demonstrates:

- SQL proficiency

- Performance awareness

- Professional backend optimization skills

## 8. Sorting Logic

Supported sorting:

- asc → closest outlets first

- desc → farthest outlets first

Sorting is:

- Validated in controller

- Applied at SQL level

- Reflected in cache keys

## 9. Caching

What's Cached?
Distance report results based on:

- Place
- Brand (or all brands)
- Sort order

Cache Key Pattern

    brand_distance_report_{place}_{brandId}_{sort}

Cache Duration

    60 seconds (configurable)

Why Caching Is Important Here

    Distance calculations are CPU expensive

    JOINs across multiple tables are costly

    Repeated API calls should not hit DB unnecessarily

## 10. Swagger / OpenAPI Documentation

All major endpoints are documented using Swagger annotations.

Interviewers can:

- Open [Swagger](http://localhost:8000/api/documentation)

- Explore endpoints interactively

- See parameters, responses, and structure

- Validate API design clarity

## 11. Testing Scenarios for Interviewers

Interviewers can test:

Functional
- CRUD operations
- Distance accuracy
- Sorting behavior
- Brand filtering
- Invalid inputs

Architectural
- Controller thinness
- Service responsibility
- Query placement
- Separation of concerns

Performance
- Repeated requests hitting cache
- Reduced DB load

## 12. Error Handling

- 404 for missing resources
- Validation errors for invalid inputs
- firstOrFail() for guaranteed data integrity

This ensures:
- Predictable API behavior
- Safe failure handling

## 13. Design Decisions Explained

Why use path parameter for place?
- Place is required context
- Improves readability
- Prevents ambiguity

Why not overuse Eloquent?
- Raw SQL gives full control
- Better performance for reporting queries
- Clearer aggregation logic

Why service layer?
- Keeps controllers simple
- Encourages reuse
- Scales better for larger systems

## 14. Possible Improvements (Future Work)

If extended further:
- Redis cache driver
- Cache invalidation on data update
- Pagination for large datasets
- Authentication & authorization
- Feature tests & CI pipeline

## 15. What This Project Demonstrates

This project shows:
- Backend fundamentals
- SQL proficiency
- REST API design
- Performance awareness
- Clean code principles
- Professional problem solving

## 16. Final Note to Interviewers

This project was built not only to fulfill the task requirements, but also to demonstrate how design decisions are made, why certain approaches are chosen, and how the system can scale and be maintained.
