# Graph Report - Aarav-Enterprises_website  (2026-12-14)

## Corpus Check
- 164 files · ~284,541 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 30 file(s) not represented in the graph (top: (none) 18, .css 7, .ico 2)

## Summary
- 792 nodes · 1411 edges · 102 communities (35 shown, 67 thin omitted)
- Extraction: 97% EXTRACTED · 3% INFERRED · 0% AMBIGUOUS · INFERRED: 43 edges (avg confidence: 0.95)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `05c9a72f`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ProductCategory
- User
- Product
- composer.json
- Illuminate\Support\Str
- Blog
- Illuminate\Database\Migrations\Migration
- SeoService
- GooglePlaceReviewsService
- PageSeo
- ProductController
- Aarav Enterprises — Keyword Research, Page SEO Architecture & Content Strategy
- Local SEO Playbook — Aarav Enterprises (Rahatani, Pune)
- package.json
- Aarav Enterprises — Administrator Guide
- Backup and Recovery Guide — Aarav Enterprises
- Aarav Enterprises — Google Maps & Live Customer Reviews Integration
- README.md
- AppServiceProvider
- Production Deployment Guide — Aarav Enterprises
- Aarav Enterprises — Product Catalogue Management Guide
- Google Search Console & External Validation Setup — Aarav Enterprises
- SEO Keyword Map — Aarav Enterprises
- logging.php
- Aarav Enterprises — Image Assets Inventory
- Production Launch Checklist — Aarav Enterprises
- Laravel Application
- Laravel Application
- ExampleTest
- artisan
- env
- 404.blade.php
- 500.blade.php
- Illuminate\Console\Command
- Illuminate\Database\Eloquent\Model
- PublicWebsiteTest
- TestCase
- SecurityHeaders
- MarkdownSanitizerService
- GoogleMapsAndReviewsTest
- StoreProductCategoryRequest
- AdminCmsTest.php
- DemoProductCatalogueTest
- ProductionHardeningTest
- Aarav Enterprises — Demo Product Assets Inventory (Nano Banana)
- StoreProductRequest
- Illuminate\Database\Seeder
- ProductImage
- StoreBlogRequest
- UpdatePageSeoRequest
- Security Audit & Checklist — Aarav Enterprises
- UpdateBlogRequest

## God Nodes (most connected - your core abstractions)
1. `Product` - 60 edges
2. `Blog` - 57 edges
3. `PageSeo` - 41 edges
4. `SeoService` - 39 edges
5. `Controller` - 31 edges
6. `ProductCategory` - 31 edges
7. `User` - 29 edges
8. `GooglePlaceReviewsService` - 22 edges
9. `StructuredDataService` - 22 edges
10. `BlogCategory` - 20 edges

## Surprising Connections (you probably didn't know these)
- `4. File Upload Security` --references--> `BlogImageService`  [INFERRED]
  SECURITY_CHECKLIST.md → app/Services/BlogImageService.php
- `Implementation History` --references--> `CanonicalRedirectMiddleware`  [INFERRED]
  PROJECT_CONTEXT.md → app/Http/Middleware/CanonicalRedirectMiddleware.php
- `2. Authorization & Private Content Protection` --references--> `EnsureUserIsAdmin`  [INFERRED]
  SECURITY_CHECKLIST.md → app/Http/Middleware/EnsureUserIsAdmin.php
- `2. Optimization Decisions Implemented` --references--> `SecurityHeaders`  [INFERRED]
  PERFORMANCE_REPORT.md → app/Http/Middleware/SecurityHeaders.php
- `Implementation History` --references--> `SecurityHeaders`  [INFERRED]
  PROJECT_CONTEXT.md → app/Http/Middleware/SecurityHeaders.php

## Import Cycles
- None detected.

## Communities (102 total, 67 thin omitted)

### Community 0 - "ProductCategory"
Cohesion: 0.15
Nodes (4): ProductCategory, DemoProductCatalogueSeeder, Implementation History, ProductCatalogueTest

### Community 1 - "User"
Cohesion: 0.27
Nodes (6): User, Illuminate\Database\Eloquent\Attributes\Fillable, Illuminate\Database\Eloquent\Attributes\Hidden, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Foundation\Auth\User, Illuminate\Notifications\Notifiable

### Community 3 - "composer.json"
Cohesion: 0.04
Nodes (47): pestphp/pest-plugin, php-http/discovery, autoload, autoload-dev, psr-4, psr-4, config, allow-plugins (+39 more)

### Community 4 - "Illuminate\Support\Str"
Cohesion: 0.24
Nodes (4): Illuminate\Foundation\Http\FormRequest, Illuminate\Support\Str, Illuminate\Validation\Rule, Pdo\Mysql

### Community 5 - "Blog"
Cohesion: 0.08
Nodes (8): Blog, 1. Managing Page SEO (`/admin/page-seo`), 2. Writing Useful Blog Content & Image Alt Text, 3. How Slug Redirects Work, 4. Monitoring Indexing & Performance (Realistic Expectations), 5. Monthly SEO & Local Accuracy Checklist, SEO Maintenance Guide — Aarav Enterprises, AdminCmsTest

### Community 6 - "Illuminate\Database\Migrations\Migration"
Cohesion: 0.07
Nodes (3): Illuminate\Database\Migrations\Migration, Illuminate\Database\Schema\Blueprint, Illuminate\Support\Facades\Schema

### Community 7 - "SeoService"
Cohesion: 0.06
Nodes (28): AuthController, BlogCategoryController, BlogController, DashboardController, ProductCategoryController, Controller, AboutController, BlogController (+20 more)

### Community 9 - "PageSeo"
Cohesion: 0.06
Nodes (15): PageSeoController, PageSeo, BlogImageService, 1. Compiled Asset Sizes (Vite `6.4.6` Production Build), 2. Optimization Decisions Implemented, 3. Pending Field & Lab Measurements (Post-Deployment), Performance Engineering Report — Aarav Enterprises, A. Project Information (+7 more)

### Community 11 - "Aarav Enterprises — Keyword Research, Page SEO Architecture & Content Strategy"
Cohesion: 0.22
Nodes (8): 1. Root Cause Audit of Prior Empty Admin SEO Fields, 2. Qualitative SERP Research & Scope Guardrails (Rahatani & Pune), 3. Page-by-Page Keyword Mapping & Search Intent Separation, 4. Audit of Existing Blog Article, 5. Recommended Future Editorial Blog Topics (Next 5 Guides), 6. Post-Launch Verification Checklist (When Production Domain & Search Console Are Live), Aarav Enterprises — Keyword Research, Page SEO Architecture & Content Strategy, Keyword Cannibalization Check

### Community 12 - "Local SEO Playbook — Aarav Enterprises (Rahatani, Pune)"
Cohesion: 0.16
Nodes (10): UserFactory, Illuminate\Database\Eloquent\Factories\Factory, Illuminate\Support\Facades\Hash, 1. Approved NAP (Name, Address, Phone) Standard, 2. Critical Owner Verifications Required Before Production Schema Updates, 3. Google Business Profile (GBP) Readiness Checklist, 4. Ethical Customer Review Policy, 5. Local Prominence & Citation Checklist (+2 more)

### Community 13 - "package.json"
Cohesion: 0.17
Nodes (11): devDependencies, laravel-vite-plugin, vite, private, $schema, scripts, build, dev (+3 more)

### Community 14 - "Aarav Enterprises — Administrator Guide"
Cohesion: 0.17
Nodes (11): 10. Safely Changing an Article URL Slug, 1. Creating the First Administrator Account, 2. Signing In to the Admin Panel, 3. Creating a Blog Article, 4. Uploading a Featured Image, 5. Saving a Draft, 6. Previewing a Draft Before Publishing, 7. Publishing an Article (+3 more)

### Community 15 - "Backup and Recovery Guide — Aarav Enterprises"
Cohesion: 0.22
Nodes (8): 1. What Must Be Backed Up, 2. Backup Storage, Frequency & Retention Policy, 3. MySQL Backup Procedure, 4. Uploaded Assets Backup Procedure, 5. Database & Media Restoration Procedure, Backup and Recovery Guide — Aarav Enterprises, Production Recovery Steps, Test Restoration on an Isolated Database First

### Community 16 - "Aarav Enterprises — Google Maps & Live Customer Reviews Integration"
Cohesion: 0.22
Nodes (8): 1. Confirmed Google Maps Business Listing, 2. Place ID Verification Status, 3. Environment Variables & Google Cloud Setup, 4. Technical Architecture & Policy Compliance, 5. Fallback Behavior Summary, 6. Verification Scope, Aarav Enterprises — Google Maps & Live Customer Reviews Integration, Required Google Cloud APIs & Key Separation

### Community 17 - "README.md"
Cohesion: 0.25
Nodes (7): About Laravel, Agentic Development, Code of Conduct, Contributing, Learning Laravel, License, Security Vulnerabilities

### Community 18 - "AppServiceProvider"
Cohesion: 0.29
Nodes (4): AppServiceProvider, Illuminate\Support\Facades\Blade, Illuminate\Support\Facades\URL, Illuminate\Support\ServiceProvider

### Community 19 - "Production Deployment Guide — Aarav Enterprises"
Cohesion: 0.29
Nodes (6): 1. Hosting & Runtime Requirements, 2. Production Environment Configuration (`.env`), 3. Initial Production Release Steps, 4. Subsequent Zero-Downtime / Standard Updates, 5. Rollback Considerations, Production Deployment Guide — Aarav Enterprises

### Community 20 - "Aarav Enterprises — Product Catalogue Management Guide"
Cohesion: 0.25
Nodes (7): 1. Logging Into the Admin Panel, 2. Managing Product Categories, 3. Adding a New RO Product, 4. Editing, Replacing Photos, Unpublishing & Deleting, 5. Sample / Demo Catalogue Mode & Converting to Real Products, 6. How Customer WhatsApp Enquiries Work, Aarav Enterprises — Product Catalogue Management Guide

### Community 21 - "Google Search Console & External Validation Setup — Aarav Enterprises"
Cohesion: 0.29
Nodes (6): 1. Pre-Submission Production Environment Checklist, 2. Adding & Verifying the Property in Google Search Console, 3. Submitting the XML Sitemap, 4. URL Inspection & Ongoing Search Console Monitoring, 5. External Structured Data & HTML Validation Steps, Google Search Console & External Validation Setup — Aarav Enterprises

### Community 22 - "SEO Keyword Map — Aarav Enterprises"
Cohesion: 0.29
Nodes (6): 1. Page-Level Search Intent & Keyword Assignment, 2. Commercial vs. Informational Segmentation, 3. Overlap & Cannibalization Safeguards, 4. Internal Linking Architecture, 5. Pending Owner Inputs for Future Keyword Refinement, SEO Keyword Map — Aarav Enterprises

### Community 23 - "logging.php"
Cohesion: 0.40
Nodes (4): Monolog\Handler\NullHandler, Monolog\Handler\StreamHandler, Monolog\Handler\SyslogUdpHandler, Monolog\Processor\PsrLogMessageProcessor

### Community 24 - "Aarav Enterprises — Image Assets Inventory"
Cohesion: 0.40
Nodes (4): Aarav Enterprises — Image Assets Inventory, Active Commercial Asset Registry, Outstanding Real Business Photography Pending Owner Supply, Replaced / Removed Low-Quality Assets (2026-12-12 Audit)

### Community 25 - "Production Launch Checklist — Aarav Enterprises"
Cohesion: 0.40
Nodes (4): Part A: Owner Confirmations & Content Inputs (Pending), Part B: Server & Production Deployment, Part C: Post-Deploy Verification & Search Console Launch, Production Launch Checklist — Aarav Enterprises

### Community 26 - "Laravel Application"
Cohesion: 0.50
Nodes (3): Agent Setup, Laravel Application, Prerequisites

### Community 27 - "Laravel Application"
Cohesion: 0.50
Nodes (3): Agent Setup, Laravel Application, Prerequisites

### Community 30 - "env"
Cohesion: 0.09
Nodes (21): runtime, buildCommand, env, APP_CONFIG_CACHE, APP_DEBUG, APP_ENV, APP_EVENTS_CACHE, APP_PACKAGES_CACHE (+13 more)

### Community 82 - "Illuminate\Console\Command"
Cohesion: 0.08
Nodes (16): CreateAdminUser, PopulatePageSeoCommand, SeedBlogsCommand, SeedDemoProductsCommand, VerifyGooglePlaceId, Carbon\CarbonImmutable, Illuminate\Console\Command, Illuminate\Database\QueryException (+8 more)

### Community 83 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.12
Nodes (5): BlogSlugRedirect, ProductSpecification, Illuminate\Database\Eloquent\Model, Illuminate\Database\Eloquent\Relations\BelongsTo, Illuminate\Database\Eloquent\Relations\HasMany

### Community 85 - "TestCase"
Cohesion: 0.19
Nodes (7): Illuminate\Contracts\Http\Kernel, Illuminate\Foundation\Testing\RefreshDatabase, Illuminate\Foundation\Testing\TestCase, E. Brand Assets, Logo Lockup & Favicon Architecture, BrandAssetsTest, ExampleTest, TestCase

### Community 86 - "SecurityHeaders"
Cohesion: 0.17
Nodes (10): CanonicalRedirectMiddleware, EnsureUserIsAdmin, SecurityHeaders, Closure, Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware, B. Architecture, CMS, SEO & Security Summary (+2 more)

### Community 87 - "MarkdownSanitizerService"
Cohesion: 0.19
Nodes (6): MarkdownSanitizerService, BlogSeeder, DOMDocument, DOMElement, DOMNode, League\CommonMark\CommonMarkConverter

### Community 90 - "AdminCmsTest.php"
Cohesion: 0.24
Nodes (6): Illuminate\Foundation\Inspiring, Illuminate\Http\UploadedFile, Illuminate\Support\Facades\Artisan, Illuminate\Support\Facades\DB, Illuminate\Support\Facades\Storage, InvalidArgumentException

### Community 93 - "Aarav Enterprises — Demo Product Assets Inventory (Nano Banana)"
Cohesion: 0.50
Nodes (3): Aarav Enterprises — Demo Product Assets Inventory (Nano Banana), Asset Registry & Dimensions, Visual Inspection & Quality Notes

### Community 96 - "Illuminate\Database\Seeder"
Cohesion: 0.36
Nodes (4): DatabaseSeeder, PageSeoSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Seeder

### Community 100 - "Security Audit & Checklist — Aarav Enterprises"
Cohesion: 0.33
Nodes (5): 1. Authentication & Provisioning, 3. Input Validation, XSS & SQL Injection, 4. File Upload Security, 6. Dependency Audit Results (Observed 2026-12-11), Security Audit & Checklist — Aarav Enterprises

## Knowledge Gaps
- **147 isolated node(s):** `$schema`, `name`, `type`, `description`, `keywords` (+142 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 365 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **67 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Blog` connect `Blog` to `Product`, `SeoService`, `PageSeo`, `Illuminate\Console\Command`, `Illuminate\Database\Eloquent\Model`, `TestCase`, `MarkdownSanitizerService`, `AdminCmsTest.php`, `ProductionHardeningTest`?**
  _High betweenness centrality (0.064) - this node is a cross-community bridge._
- **Why does `Product` connect `Product` to `ProductCategory`, `ProductImage`, `Illuminate\Support\Str`, `SeoService`, `ProductController`, `Illuminate\Database\Eloquent\Model`, `AdminCmsTest.php`, `DemoProductCatalogueTest`, `StoreProductRequest`?**
  _High betweenness centrality (0.063) - this node is a cross-community bridge._
- **Why does `User` connect `User` to `Illuminate\Database\Seeder`, `ProductCategory`, `Blog`, `PageSeo`, `Local SEO Playbook — Aarav Enterprises (Rahatani, Pune)`, `Illuminate\Console\Command`, `Illuminate\Database\Eloquent\Model`, `TestCase`, `MarkdownSanitizerService`, `GoogleMapsAndReviewsTest`, `AdminCmsTest.php`, `DemoProductCatalogueTest`, `ProductionHardeningTest`?**
  _High betweenness centrality (0.049) - this node is a cross-community bridge._
- **Are the 3 inferred relationships involving `Product` (e.g. with `.imageUrl()` and `.thumbUrl()`) actually correct?**
  _`Product` has 3 INFERRED edges - model-reasoned connections that need verification._
- **Are the 2 inferred relationships involving `Blog` (e.g. with `2. Optimization Decisions Implemented` and `1. Managing Page SEO (`/admin/page-seo`)`) actually correct?**
  _`Blog` has 2 INFERRED edges - model-reasoned connections that need verification._
- **Are the 2 inferred relationships involving `PageSeo` (e.g. with `2. Optimization Decisions Implemented` and `Implementation History`) actually correct?**
  _`PageSeo` has 2 INFERRED edges - model-reasoned connections that need verification._
- **What connects `$schema`, `name`, `type` to the rest of the system?**
  _147 weakly-connected nodes found - possible documentation gaps or missing edges._