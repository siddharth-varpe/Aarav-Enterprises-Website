# Graph Report - Aarav-Enterprises_website  (2026-12-14)

## Corpus Check
- 163 files · ~274,109 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 34 file(s) not represented in the graph (top: (none) 18, .css 7, .woff2 5)

## Summary
- 781 nodes · 1387 edges · 95 communities (32 shown, 63 thin omitted)
- Extraction: 97% EXTRACTED · 3% INFERRED · 0% AMBIGUOUS · INFERRED: 43 edges (avg confidence: 0.95)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `fbeb5f87`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ProductCatalogueTest
- User
- Product
- composer.json
- BlogImageService
- Blog
- Illuminate\Database\Migrations\Migration
- PageSeo
- Controller
- MarkdownSanitizerService
- Illuminate\View\View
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
- BlogSlugRedirect
- PublicWebsiteTest
- TestCase
- Illuminate\Database\Eloquent\Model
- SeoTest
- GoogleMapsAndReviewsTest
- PROJECT_CONTEXT.md — Aarav Enterprises Website
- Illuminate\Database\Eloquent\Builder
- Implementation History
- ProductionHardeningTest
- Aarav Enterprises — Demo Product Assets Inventory (Nano Banana)

## God Nodes (most connected - your core abstractions)
1. `Product` - 60 edges
2. `Blog` - 56 edges
3. `PageSeo` - 41 edges
4. `SeoService` - 39 edges
5. `Controller` - 31 edges
6. `ProductCategory` - 31 edges
7. `User` - 29 edges
8. `GooglePlaceReviewsService` - 22 edges
9. `StructuredDataService` - 22 edges
10. `BlogCategory` - 20 edges

## Surprising Connections (you probably didn't know these)
- `5. HTTP Security Headers, Cookies & Environment` --references--> `SecurityHeaders`  [INFERRED]
  SECURITY_CHECKLIST.md → app/Http/Middleware/SecurityHeaders.php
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

## Communities (95 total, 63 thin omitted)

### Community 1 - "User"
Cohesion: 0.08
Nodes (18): User, BlogSeeder, DatabaseSeeder, DemoProductCatalogueSeeder, PageSeoSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Eloquent\Attributes\Fillable, Illuminate\Database\Eloquent\Attributes\Hidden (+10 more)

### Community 3 - "composer.json"
Cohesion: 0.04
Nodes (47): pestphp/pest-plugin, php-http/discovery, autoload, autoload-dev, psr-4, psr-4, config, allow-plugins (+39 more)

### Community 4 - "BlogImageService"
Cohesion: 0.05
Nodes (20): PageSeoController, StoreBlogRequest, UpdateBlogRequest, UpdatePageSeoRequest, BlogImageService, Illuminate\Foundation\Http\FormRequest, Illuminate\Support\Str, Illuminate\Validation\Rule (+12 more)

### Community 5 - "Blog"
Cohesion: 0.06
Nodes (17): AuthController, BlogCategoryController, BlogController, Blog, BlogCategory, Illuminate\Http\JsonResponse, Illuminate\Http\RedirectResponse, Illuminate\Support\Facades\Auth (+9 more)

### Community 6 - "Illuminate\Database\Migrations\Migration"
Cohesion: 0.07
Nodes (3): Illuminate\Database\Migrations\Migration, Illuminate\Database\Schema\Blueprint, Illuminate\Support\Facades\Schema

### Community 7 - "PageSeo"
Cohesion: 0.07
Nodes (20): AboutController, BlogController, HomeController, ProductController, ServiceController, CanonicalRedirectMiddleware, EnsureUserIsAdmin, SecurityHeaders (+12 more)

### Community 8 - "Controller"
Cohesion: 0.13
Nodes (8): DashboardController, Controller, GoogleReviewsController, RobotsController, SitemapController, GooglePlaceReviewsService, Illuminate\Http\Response, Illuminate\Support\Facades\Route

### Community 9 - "MarkdownSanitizerService"
Cohesion: 0.24
Nodes (5): MarkdownSanitizerService, DOMDocument, DOMElement, DOMNode, League\CommonMark\CommonMarkConverter

### Community 10 - "Illuminate\View\View"
Cohesion: 0.08
Nodes (9): ProductCategoryController, ProductController, StoreProductCategoryRequest, StoreProductRequest, UpdateProductCategoryRequest, UpdateProductRequest, ProductCategory, ProductImageService (+1 more)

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
Cohesion: 0.33
Nodes (3): AppServiceProvider, Illuminate\Support\Facades\Blade, Illuminate\Support\ServiceProvider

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
Cohesion: 0.11
Nodes (12): CreateAdminUser, PopulatePageSeoCommand, SeedBlogsCommand, SeedDemoProductsCommand, VerifyGooglePlaceId, Carbon\CarbonImmutable, Illuminate\Console\Command, Illuminate\Http\Client\ConnectionException (+4 more)

### Community 83 - "BlogSlugRedirect"
Cohesion: 0.16
Nodes (3): BlogSlugRedirect, ProductImage, Illuminate\Database\Eloquent\Relations\BelongsTo

### Community 85 - "TestCase"
Cohesion: 0.21
Nodes (6): Illuminate\Contracts\Http\Kernel, Illuminate\Foundation\Testing\RefreshDatabase, Illuminate\Foundation\Testing\TestCase, BrandAssetsTest, ExampleTest, TestCase

### Community 89 - "PROJECT_CONTEXT.md — Aarav Enterprises Website"
Cohesion: 0.25
Nodes (7): A. Project Information, Business Identity & Verification Status, C. Documentation Suite Created Across Phases 1–5, D. Automated Verification & Known Environment Limitations, E. Brand Assets, Logo Lockup & Favicon Architecture, Pending Owner Confirmations, PROJECT_CONTEXT.md — Aarav Enterprises Website

### Community 93 - "Aarav Enterprises — Demo Product Assets Inventory (Nano Banana)"
Cohesion: 0.50
Nodes (3): Aarav Enterprises — Demo Product Assets Inventory (Nano Banana), Asset Registry & Dimensions, Visual Inspection & Quality Notes

## Knowledge Gaps
- **147 isolated node(s):** `$schema`, `name`, `type`, `description`, `keywords` (+142 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 358 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **63 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `ProductCatalogueTest`, `User`, `BlogImageService`, `Blog`, `PageSeo`, `Controller`, `Illuminate\View\View`, `BlogSlugRedirect`, `Illuminate\Database\Eloquent\Model`, `Illuminate\Database\Eloquent\Builder`, `Implementation History`?**
  _High betweenness centrality (0.064) - this node is a cross-community bridge._
- **Why does `Blog` connect `Blog` to `User`, `BlogImageService`, `PageSeo`, `Controller`, `BlogSlugRedirect`, `TestCase`, `Illuminate\Database\Eloquent\Model`, `SeoTest`, `Illuminate\Database\Eloquent\Builder`, `ProductionHardeningTest`?**
  _High betweenness centrality (0.063) - this node is a cross-community bridge._
- **Why does `User` connect `User` to `ProductCatalogueTest`, `Product`, `Blog`, `Local SEO Playbook — Aarav Enterprises (Rahatani, Pune)`, `Illuminate\Console\Command`, `TestCase`, `Illuminate\Database\Eloquent\Model`, `SeoTest`, `GoogleMapsAndReviewsTest`, `ProductionHardeningTest`?**
  _High betweenness centrality (0.049) - this node is a cross-community bridge._
- **Are the 3 inferred relationships involving `Product` (e.g. with `.imageUrl()` and `.thumbUrl()`) actually correct?**
  _`Product` has 3 INFERRED edges - model-reasoned connections that need verification._
- **Are the 2 inferred relationships involving `Blog` (e.g. with `2. Optimization Decisions Implemented` and `1. Managing Page SEO (`/admin/page-seo`)`) actually correct?**
  _`Blog` has 2 INFERRED edges - model-reasoned connections that need verification._
- **Are the 2 inferred relationships involving `PageSeo` (e.g. with `2. Optimization Decisions Implemented` and `Implementation History`) actually correct?**
  _`PageSeo` has 2 INFERRED edges - model-reasoned connections that need verification._
- **What connects `$schema`, `name`, `type` to the rest of the system?**
  _147 weakly-connected nodes found - possible documentation gaps or missing edges._