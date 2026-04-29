# CodeIgniter Food Truck Marketplace Design

Date: 2026-04-29
Repository: `C:\Users\Roeba\Documents\github\website`
Application: `webprogr_project/codeigniter`

## Summary

This project will be repositioned as an open-source academic demo named **CodeIgniter Food Truck Marketplace**. The full current feature set stays intact. The work focuses on presentation quality, asset reliability, layout consistency, Docker usability, and open-source packaging so the project is suitable for a portfolio and simple for others to run locally.

## Current Context

The repository contains a legacy CodeIgniter school project with:

- Customer and food truck owner authentication
- Food truck listing and profile pages
- Meal browsing and ordering
- Basket and checkout flows
- Reviews
- Chat and notifications
- User and owner dashboards
- Statistics and accessibility pages
- Seeded demo data already embedded in the current database files

The current app works locally in Docker, but it has visible polish issues:

- Broken logo path
- Inconsistent branding and hardcoded links
- Repetitive inline styles and uneven spacing
- Older academic-project presentation quality
- Missing open-source documentation and project framing

## Goals

- Preserve all current functionality and seeded content
- Rebrand the project as **CodeIgniter Food Truck Marketplace**
- Improve the UI to a clean academic demo standard
- Fix broken assets and shared layout issues
- Keep Docker startup simple and demo-ready
- Make data reset easy without requiring manual setup
- Add open-source documentation that explains purpose, setup, features, and reset behavior

## Non-Goals

- No feature removal
- No conversion into a generic template
- No deep backend rewrite unless a UI or reliability problem forces a targeted fix
- No change to the core product concept

## Product Framing

The portfolio/open-source version should present the project as:

> A full-featured CodeIgniter school project demonstrating a food truck marketplace with customer and vendor flows, messaging, orders, reviews, and statistics, packaged for easy local use with Docker.

The branding should use the literal project name:

- Project name: **CodeIgniter Food Truck Marketplace**
- Tone: open-source academic demo
- Presentation: clear, stable, readable, and credible

## UX Direction

The redesign should optimize for a **clean academic demo** rather than a flashy product marketing site.

Design principles:

- Clear structure over visual novelty
- Consistent typography and spacing
- Simple color system with restrained contrast accents
- Better hierarchy for forms, cards, tables, and dashboard sections
- Responsive layouts that still feel like one coherent product
- Fewer ad-hoc inline styles, more shared reusable styling
- Accessible navigation and clearer calls to action

## Technical Direction

Implementation should prioritize the view layer and shared layout shell first.

Expected changes:

- Fix logo and other public asset references
- Consolidate shared header/footer/layout styling
- Replace brittle hardcoded links with framework-generated links where practical
- Standardize page structure across major screens
- Improve mobile behavior for navigation, forms, lists, and dashboards
- Keep current seeded data, but isolate runtime writes so the repo stays clean
- Document how to start, stop, and wipe the local demo

## Scope By Area

### 1. Global Shell

- Header, footer, branding, navigation
- Logo path fix
- Shared style tokens and utility patterns
- Consistent page container behavior

### 2. Homepage

- Rewrite hero and overview presentation
- Show feature summary and product framing
- Improve entry points into browsing and login flows

### 3. Authentication

- Login, customer registration, food truck registration
- Consistent form spacing, labels, and messaging

### 4. Marketplace Browsing

- Food truck list
- Filter/search presentation
- Individual food truck profile layout

### 5. Ordering Flow

- Meal detail
- Cart modal
- Checkout
- Order history and order management views

### 6. Customer Account Surfaces

- User dashboard
- Profile-related views
- Customer-facing order/review surfaces

### 7. Food Truck Owner Surfaces

- Owner dashboard
- Food truck profile management
- Food item management
- Owner order handling

### 8. Communication Surfaces

- Chat overview
- Chat views
- Notifications
- Review-related screens

### 9. Secondary Informational Pages

- Statistics page
- Accessibility statement page
- Error-page presentation if touched

### 10. Open-Source Packaging

- Root README for the repository
- Project naming cleanup
- Docker usage and reset guidance
- Contributor-facing explanation of structure and features

## Agent Execution Split

The implementation phase should use 10 worker agents with disjoint primary ownership.

### Worker 1: Global Shell and Branding

Owns:

- `webprogr_project/codeigniter/app/Views/header.php`
- `webprogr_project/codeigniter/app/Views/footer.php`
- Shared public assets needed for branding fixes

Responsibilities:

- Fix logo path
- Rename visible branding
- Improve global navigation and shared shell styling

### Worker 2: Homepage

Owns:

- `webprogr_project/codeigniter/app/Views/homescreen_view.php`

Responsibilities:

- Improve home layout and academic-demo framing

### Worker 3: Authentication

Owns:

- `webprogr_project/codeigniter/app/Views/Auth/login_view.php`
- `webprogr_project/codeigniter/app/Views/Auth/register_view.php`
- `webprogr_project/codeigniter/app/Views/Auth/foodtruck_register_view.php`

Responsibilities:

- Unify form styling and improve clarity

### Worker 4: Marketplace Browse and Truck Profiles

Owns:

- `webprogr_project/codeigniter/app/Views/foodtrucklist_view.php`
- `webprogr_project/codeigniter/app/Views/filtered_view.php`
- `webprogr_project/codeigniter/app/Views/foodtruck_view.php`
- `webprogr_project/codeigniter/app/Views/profile_view.php`

Responsibilities:

- Improve list, filter, and profile experience

### Worker 5: Ordering Flow

Owns:

- `webprogr_project/codeigniter/app/Views/meal_view.php`
- `webprogr_project/codeigniter/app/Views/cart_modal_view.php`
- `webprogr_project/codeigniter/app/Views/checkout_view.php`
- `webprogr_project/codeigniter/app/Views/orders_view.php`

Responsibilities:

- Improve ordering flow readability and continuity

### Worker 6: Customer Dashboards

Owns:

- `webprogr_project/codeigniter/app/Views/dashboard_user_view.php`

Responsibilities:

- Improve customer dashboard organization

### Worker 7: Food Truck Owner Dashboards and Management

Owns:

- `webprogr_project/codeigniter/app/Views/dashboard_foodtruck_view.php`
- `webprogr_project/codeigniter/app/Views/fooditemmanagement_view.php`

Responsibilities:

- Improve owner workflow surfaces

### Worker 8: Chat, Notifications, and Reviews

Owns:

- `webprogr_project/codeigniter/app/Views/chat_view.php`
- `webprogr_project/codeigniter/app/Views/chat_overview.php`
- `webprogr_project/codeigniter/app/Views/foodtruck_chat_view.php`
- `webprogr_project/codeigniter/app/Views/notifications_modal_view.php`
- `webprogr_project/codeigniter/app/Views/review_view.php`
- `webprogr_project/codeigniter/app/Views/edit_review_view.php`

Responsibilities:

- Make communication and review surfaces clearer and more consistent

### Worker 9: Statistics and Accessibility

Owns:

- `webprogr_project/codeigniter/app/Views/statistics_view.php`
- `webprogr_project/codeigniter/app/Views/accessibillity_view.php`

Responsibilities:

- Present secondary informational screens clearly

### Worker 10: Open-Source Packaging and Runtime Docs

Owns:

- Root README to be added at repository level
- Docker and reset documentation
- Project naming references outside the main view work

Responsibilities:

- Add open-source framing and contributor-facing setup documentation

## Coordination Rules For Worker Phase

- Workers must not revert each other’s changes
- Shared style decisions should be established in the shell/layout pass first
- Controller and model changes should be minimized and only made if needed to support a visible fix
- Runtime behavior must continue to work in Docker with current seeded data
- Repo cleanliness matters: runtime-generated files should remain outside tracked content where possible

## Verification Requirements

Before the work is considered complete, verify:

- Docker stack boots locally
- Homepage loads
- Login page loads
- Food truck list loads with seeded data
- At least one ordering-related page loads
- At least one owner-facing page still renders
- Chat/review/notification surfaces still render
- README explains startup and reset clearly

## Risks

- Styling cleanup across many legacy views can introduce layout regressions
- Hardcoded paths and links may be spread across templates
- Shared shell changes can affect every route
- Existing seeded data and runtime writes can dirty the repo if not handled carefully

## Risk Mitigation

- Keep worker ownership narrow
- Review shared shell changes first
- Verify live routes after integration
- Keep Docker and runtime data handling explicit in documentation

## Success Criteria

The redesign is successful if:

- The full project still works with current seeded data
- The site reads as a coherent open-source academic demo
- The branding matches the actual functionality
- Broken assets are fixed
- The repo is understandable and runnable by someone new
- The Docker workflow remains simple and portfolio-friendly
