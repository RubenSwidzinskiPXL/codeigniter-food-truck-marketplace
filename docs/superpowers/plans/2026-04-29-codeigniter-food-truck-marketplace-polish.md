# CodeIgniter Food Truck Marketplace Polish Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Rebrand and polish the full existing CodeIgniter school project into an open-source academic demo named CodeIgniter Food Truck Marketplace without removing any features or seeded content.

**Architecture:** Keep the current controllers, routes, and data model intact. Concentrate changes in the shared shell, view templates, public assets, and Docker-facing documentation. Establish a shared visual system first, then update feature-specific views to consume it with minimal backend churn.

**Tech Stack:** CodeIgniter 4, PHP 8.0, Apache, MySQL 8.0.26, Bootstrap 5, PowerShell smoke scripts, Docker Compose

---

## Execution Notes

- Task 2 must land before Tasks 3 through 10 start, because it defines the shared visual system and fixes the broken logo path.
- Tasks 3 through 10 can then be executed with fresh workers using disjoint primary ownership.
- Task 11 is documentation/reset packaging.
- Task 12 is integration and verification.

### Task 1: Workspace Setup And Smoke Harness

**Files:**
- Create: `webprogr_project/scripts/smoke/assert-contains.ps1`
- Modify: none
- Test: `webprogr_project/scripts/smoke/assert-contains.ps1`

- [ ] **Step 1: Create a dedicated feature branch before implementation**

Run:

```powershell
git switch -c codex/codeigniter-food-truck-marketplace-polish
```

Expected: branch switches from `main` to `codex/codeigniter-food-truck-marketplace-polish`

- [ ] **Step 2: Write the reusable smoke assertion helper**

Create `webprogr_project/scripts/smoke/assert-contains.ps1`:

```powershell
param(
    [Parameter(Mandatory = $true)]
    [string]$Target,

    [Parameter(Mandatory = $true)]
    [string[]]$MustContain,

    [switch]$IsUrl
)

if ($IsUrl) {
    $content = curl.exe -s $Target
} else {
    $content = Get-Content -Raw $Target
}

foreach ($needle in $MustContain) {
    if ($content -notmatch [regex]::Escape($needle)) {
        throw "Missing expected text '$needle' in $Target"
    }
}

Write-Host "PASS $Target"
```

- [ ] **Step 3: Run the helper once against the current homepage to verify the harness works**

Run:

```powershell
docker compose up -d
powershell -ExecutionPolicy Bypass -File .\webprogr_project\scripts\smoke\assert-contains.ps1 `
  -Target "http://localhost:8081/" `
  -MustContain @("FoodTruckWorld") `
  -IsUrl
```

Expected: `PASS http://localhost:8081/`

- [ ] **Step 4: Commit the smoke harness**

```powershell
git add webprogr_project/scripts/smoke/assert-contains.ps1
git commit -m "chore: add smoke assertion helper"
```

- [ ] **Step 5: Confirm the workspace is ready for the shell pass**

Run:

```powershell
git status --short
```

Expected: no unstaged setup files left from Task 1

### Task 2: Global Shell, Branding, And Shared Visual System

**Files:**
- Create: `webprogr_project/codeigniter/public/css/site.css`
- Create: `webprogr_project/scripts/smoke/01-shell.ps1`
- Modify: `webprogr_project/codeigniter/app/Views/header.php`
- Modify: `webprogr_project/codeigniter/app/Views/footer.php`
- Modify: `webprogr_project/codeigniter/public/logo.png.png` (rename to `logo.png`)
- Test: `webprogr_project/scripts/smoke/01-shell.ps1`

- [ ] **Step 1: Write the failing shell smoke test**

Create `webprogr_project/scripts/smoke/01-shell.ps1`:

```powershell
& "$PSScriptRoot/assert-contains.ps1" `
  -Target "http://localhost:8081/" `
  -MustContain @("CodeIgniter Food Truck Marketplace", "Accessibility Statement") `
  -IsUrl

& "$PSScriptRoot/assert-contains.ps1" `
  -Target "C:\Users\Roeba\Documents\github\website\webprogr_project\codeigniter\app\Views\header.php" `
  -MustContain @("base_url('logo.png')", "site.css")
```

- [ ] **Step 2: Run the shell smoke test to verify it fails**

Run:

```powershell
powershell -ExecutionPolicy Bypass -File .\webprogr_project\scripts\smoke\01-shell.ps1
```

Expected: FAIL because the current app still says `FoodTruckWorld` and `header.php` does not load `site.css`

- [ ] **Step 3: Implement the shared shell and branding changes**

Rename the public asset:

```powershell
Move-Item `
  -LiteralPath "C:\Users\Roeba\Documents\github\website\webprogr_project\codeigniter\public\logo.png.png" `
  -Destination "C:\Users\Roeba\Documents\github\website\webprogr_project\codeigniter\public\logo.png"
```

Create `webprogr_project/codeigniter/public/css/site.css`:

```css
:root {
  --brand: #8e2536;
  --brand-dark: #6f1d2b;
  --surface: #ffffff;
  --surface-soft: #f6f1ee;
  --line: #ddd4cf;
  --text: #1f1f1f;
  --muted: #5f5f5f;
  --radius: 18px;
  --shadow: 0 18px 45px rgba(32, 19, 14, 0.08);
}

body {
  background: linear-gradient(180deg, #faf7f4 0%, #f2ece7 100%);
  color: var(--text);
}

.site-shell {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.site-nav {
  background: rgba(142, 37, 54, 0.96);
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
}

.site-brand {
  display: flex;
  align-items: center;
  gap: 0.9rem;
}

.site-brand img {
  height: 60px;
  width: auto;
}

.site-brand-copy {
  color: #fff;
  line-height: 1.1;
}

.site-brand-copy strong {
  display: block;
  font-size: 1.05rem;
}

.site-brand-copy span {
  display: block;
  font-size: 0.8rem;
  opacity: 0.85;
}

.page-wrap {
  flex: 1;
  padding: 2rem 0 3rem;
}

.surface-card {
  background: var(--surface);
  border: 1px solid var(--line);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
}

.section-title {
  font-size: clamp(1.8rem, 2vw, 2.4rem);
  margin-bottom: 0.75rem;
}

.section-lead {
  color: var(--muted);
  max-width: 65ch;
}

.site-footer {
  border-top: 1px solid var(--line);
  background: rgba(255, 255, 255, 0.9);
}
```

Update the top of `webprogr_project/codeigniter/app/Views/header.php` so it contains:

```php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CodeIgniter Food Truck Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/site.css'); ?>">
</head>
<body>
<div class="site-shell">
    <nav class="navbar navbar-expand-lg navbar-dark site-nav">
        <div class="container">
            <a class="navbar-brand site-brand" href="<?= site_url('/'); ?>">
                <img src="<?= base_url('logo.png'); ?>" alt="CodeIgniter Food Truck Marketplace logo">
                <span class="site-brand-copy">
                    <strong>CodeIgniter Food Truck Marketplace</strong>
                    <span>Open-source academic demo</span>
                </span>
            </a>
```

Update the opening content wrapper near the bottom of `header.php`:

```php
    <main class="page-wrap">
        <div class="container">
```

Replace `webprogr_project/codeigniter/app/Views/footer.php` with:

```php
        </div>
    </main>
    <footer class="site-footer py-4">
        <div class="container d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <h2 class="h5 mb-1">CodeIgniter Food Truck Marketplace</h2>
                <p class="mb-0 text-muted">Open-source Web Programming school project packaged for Docker-based local demos.</p>
            </div>
            <div class="text-lg-end">
                <p class="mb-1 text-muted">Original course project by Ruben Swidzinski</p>
                <a href="<?= site_url('accessibility') ?>" class="link-dark">Accessibility Statement</a>
            </div>
        </div>
    </footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
```

- [ ] **Step 4: Run the shell smoke test to verify it passes**

Run:

```powershell
docker compose up -d --build
powershell -ExecutionPolicy Bypass -File .\webprogr_project\scripts\smoke\01-shell.ps1
```

Expected: both assertions print `PASS`

- [ ] **Step 5: Commit the shared shell pass**

```powershell
git add webprogr_project/codeigniter/app/Views/header.php `
        webprogr_project/codeigniter/app/Views/footer.php `
        webprogr_project/codeigniter/public/css/site.css `
        webprogr_project/codeigniter/public/logo.png `
        webprogr_project/scripts/smoke/01-shell.ps1
git commit -m "feat: add shared marketplace shell and branding"
```

### Task 3: Homepage Polish

**Files:**
- Create: `webprogr_project/scripts/smoke/02-home.ps1`
- Modify: `webprogr_project/codeigniter/app/Views/homescreen_view.php`
- Test: `webprogr_project/scripts/smoke/02-home.ps1`

- [ ] **Step 1: Write the failing homepage smoke test**

Create `webprogr_project/scripts/smoke/02-home.ps1`:

```powershell
& "$PSScriptRoot/assert-contains.ps1" `
  -Target "http://localhost:8081/" `
  -MustContain @("Explore the marketplace", "Browse Food Trucks", "Why this project matters") `
  -IsUrl
```

- [ ] **Step 2: Run the homepage smoke test to verify it fails**

Run:

```powershell
powershell -ExecutionPolicy Bypass -File .\webprogr_project\scripts\smoke\02-home.ps1
```

Expected: FAIL because the current homepage still uses the older FoodTruckWorld hero copy

- [ ] **Step 3: Rewrite the homepage hero and overview**

Update `webprogr_project/codeigniter/app/Views/homescreen_view.php` to use:

```php
<section class="surface-card p-4 p-lg-5 mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <p class="text-uppercase text-muted mb-2">CodeIgniter school project</p>
            <h1 class="section-title">Explore the marketplace for local food trucks, menus, and orders.</h1>
            <p class="section-lead mb-4">
                This demo showcases a complete CodeIgniter marketplace flow with customer accounts, food truck owners,
                meal browsing, ordering, reviews, chat, notifications, and statistics.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-danger btn-lg" href="<?= site_url('foodtrucks'); ?>">Browse Food Trucks</a>
                <a class="btn btn-outline-dark btn-lg" href="<?= site_url('login'); ?>">Open Demo Login</a>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="surface-card p-4 bg-light h-100">
                <h2 class="h4">Why this project matters</h2>
                <p class="mb-0 text-muted">
                    The goal of this open-source version is to preserve the full school-project scope while presenting
                    it as a clean academic demo that is easy to run locally in Docker.
                </p>
            </div>
        </div>
    </div>
</section>
```

- [ ] **Step 4: Run the homepage smoke test to verify it passes**

Run:

```powershell
powershell -ExecutionPolicy Bypass -File .\webprogr_project\scripts\smoke\02-home.ps1
```

Expected: `PASS http://localhost:8081/`

- [ ] **Step 5: Commit the homepage changes**

```powershell
git add webprogr_project/codeigniter/app/Views/homescreen_view.php `
        webprogr_project/scripts/smoke/02-home.ps1
git commit -m "feat: refresh homepage for academic demo"
```

### Task 4: Authentication Page Polish

**Files:**
- Create: `webprogr_project/scripts/smoke/03-auth.ps1`
- Modify: `webprogr_project/codeigniter/app/Views/Auth/login_view.php`
- Modify: `webprogr_project/codeigniter/app/Views/Auth/register_view.php`
- Modify: `webprogr_project/codeigniter/app/Views/Auth/foodtruck_register_view.php`
- Test: `webprogr_project/scripts/smoke/03-auth.ps1`

- [ ] **Step 1: Write the failing authentication smoke test**

Create `webprogr_project/scripts/smoke/03-auth.ps1`:

```powershell
& "$PSScriptRoot/assert-contains.ps1" `
  -Target "http://localhost:8081/login" `
  -MustContain @("CodeIgniter Food Truck Marketplace", "Sign in to the demo", "Create customer account") `
  -IsUrl
```

- [ ] **Step 2: Run the authentication smoke test to verify it fails**

Run:

```powershell
powershell -ExecutionPolicy Bypass -File .\webprogr_project\scripts\smoke\03-auth.ps1
```

Expected: FAIL because the current login page still uses `FoodTruckWorld`

- [ ] **Step 3: Align the authentication pages with the new brand and shell**

Update the login brand block in `webprogr_project/codeigniter/app/Views/Auth/login_view.php` to:

```php
<div class="d-flex align-items-center mb-4">
    <img src="<?= base_url('logo.png'); ?>" alt="CodeIgniter Food Truck Marketplace logo" class="img-fluid me-3" style="height: 96px;">
    <div>
        <h1 class="h3 fw-bold mb-1">CodeIgniter Food Truck Marketplace</h1>
        <p class="mb-0 text-muted">Sign in to the demo</p>
    </div>
</div>
```

Update the login links to:

```php
<div class="container px-0">
    <p class="mb-2 text-muted">Need access? <a href="<?= base_url('register'); ?>">Create customer account</a></p>
    <p class="mb-0 text-muted">Running a truck? <a href="<?= base_url('foodtruckregister'); ?>">Create food truck owner account</a></p>
</div>
```

Apply the same title/copy treatment to:

```php
webprogr_project/codeigniter/app/Views/Auth/register_view.php
webprogr_project/codeigniter/app/Views/Auth/foodtruck_register_view.php
```

using the strings:

```php
CodeIgniter Food Truck Marketplace
Create customer account
Create food truck owner account
```

- [ ] **Step 4: Run the authentication smoke test to verify it passes**

Run:

```powershell
powershell -ExecutionPolicy Bypass -File .\webprogr_project\scripts\smoke\03-auth.ps1
```

Expected: `PASS http://localhost:8081/login`

- [ ] **Step 5: Commit the authentication polish**

```powershell
git add webprogr_project/codeigniter/app/Views/Auth/login_view.php `
        webprogr_project/codeigniter/app/Views/Auth/register_view.php `
        webprogr_project/codeigniter/app/Views/Auth/foodtruck_register_view.php `
        webprogr_project/scripts/smoke/03-auth.ps1
git commit -m "feat: polish authentication screens"
```

### Task 5: Marketplace List And Food Truck Profiles

**Files:**
- Create: `webprogr_project/scripts/smoke/04-marketplace.ps1`
- Modify: `webprogr_project/codeigniter/app/Views/foodtrucklist_view.php`
- Modify: `webprogr_project/codeigniter/app/Views/filtered_view.php`
- Modify: `webprogr_project/codeigniter/app/Views/foodtruck_view.php`
- Modify: `webprogr_project/codeigniter/app/Views/profile_view.php`
- Test: `webprogr_project/scripts/smoke/04-marketplace.ps1`

- [ ] **Step 1: Write the failing marketplace smoke test**

Create `webprogr_project/scripts/smoke/04-marketplace.ps1`:

```powershell
& "$PSScriptRoot/assert-contains.ps1" `
  -Target "http://localhost:8081/foodtrucks" `
  -MustContain @("Browse Food Trucks", "Search by name, location, or meal", "KFC Foodtruck") `
  -IsUrl
```

- [ ] **Step 2: Run the marketplace smoke test to verify it fails**

Run:

```powershell
powershell -ExecutionPolicy Bypass -File .\webprogr_project\scripts\smoke\04-marketplace.ps1
```

Expected: FAIL because the current heading still says `Available Food Trucks` and the search copy differs

- [ ] **Step 3: Rework the marketplace list and normalize route generation**

Replace the top block of `webprogr_project/codeigniter/app/Views/foodtrucklist_view.php` with:

```php
<section class="surface-card p-4 p-lg-5 mb-4">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
        <div>
            <p class="text-uppercase text-muted mb-2">Marketplace</p>
            <h1 class="section-title mb-2">Browse Food Trucks</h1>
            <p class="section-lead mb-0">Search by truck name, location, or meals to explore the seeded demo marketplace.</p>
        </div>
    </div>

    <form id="filterForm" class="row g-2 mb-4">
        <div class="col-lg-9">
            <input type="text" class="form-control form-control-lg" name="search" placeholder="Search by name, location, or meal" aria-label="Search by name, location, or meal">
        </div>
        <div class="col-lg-3 d-grid">
            <button type="button" id="filterButton" class="btn btn-dark btn-lg">Apply Filter</button>
        </div>
    </form>
</section>
```

Update the Ajax request target in both XHR calls to:

```javascript
xhr.open('GET', '<?= site_url('foodtrucks/filter'); ?>?' + new URLSearchParams(formData).toString(), true);
```

For each truck card, use:

```php
<a href="<?= base_url("foodtrucks/profile/{$foodTruck['id']}"); ?>" class="list-group-item list-group-item-action surface-card mb-3 border-0">
```

Apply the same card styling language to `filtered_view.php`, `foodtruck_view.php`, and `profile_view.php`.

- [ ] **Step 4: Run the marketplace smoke test to verify it passes**

Run:

```powershell
powershell -ExecutionPolicy Bypass -File .\webprogr_project\scripts\smoke\04-marketplace.ps1
```

Expected: `PASS http://localhost:8081/foodtrucks`

- [ ] **Step 5: Commit the marketplace polish**

```powershell
git add webprogr_project/codeigniter/app/Views/foodtrucklist_view.php `
        webprogr_project/codeigniter/app/Views/filtered_view.php `
        webprogr_project/codeigniter/app/Views/foodtruck_view.php `
        webprogr_project/codeigniter/app/Views/profile_view.php `
        webprogr_project/scripts/smoke/04-marketplace.ps1
git commit -m "feat: polish marketplace browsing and profiles"
```

### Task 6: Ordering Flow Polish

**Files:**
- Create: `webprogr_project/scripts/smoke/05-ordering.ps1`
- Modify: `webprogr_project/codeigniter/app/Views/meal_view.php`
- Modify: `webprogr_project/codeigniter/app/Views/cart_modal_view.php`
- Modify: `webprogr_project/codeigniter/app/Views/checkout_view.php`
- Modify: `webprogr_project/codeigniter/app/Views/orders_view.php`
- Test: `webprogr_project/scripts/smoke/05-ordering.ps1`

- [ ] **Step 1: Write the failing ordering smoke test**

Create `webprogr_project/scripts/smoke/05-ordering.ps1`:

```powershell
& "$PSScriptRoot/assert-contains.ps1" `
  -Target "C:\Users\Roeba\Documents\github\website\webprogr_project\codeigniter\app\Views\meal_view.php" `
  -MustContain @("surface-card", "Add to basket", "carousel")
```

- [ ] **Step 2: Run the ordering smoke test to verify it fails**

Run:

```powershell
powershell -ExecutionPolicy Bypass -File .\webprogr_project\scripts\smoke\05-ordering.ps1
```

Expected: FAIL because `meal_view.php` does not yet use the shared `surface-card` language

- [ ] **Step 3: Convert ordering views to the shared card layout**

Replace the top wrapper of `webprogr_project/codeigniter/app/Views/meal_view.php` with:

```php
<section class="surface-card p-4 p-lg-5">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
        <div>
            <p class="text-uppercase text-muted mb-2">Ordering flow</p>
            <h1 class="section-title mb-2">Explore Meals</h1>
            <p class="section-lead mb-0">Browse seeded meals, preview media, and continue into basket and checkout flows.</p>
        </div>
        <?php if (canCreateMeals()) : ?>
            <a href="<?= base_url('meals/create'); ?>" class="btn btn-dark">Create A Meal</a>
        <?php endif; ?>
    </div>
```

Update the per-meal container class:

```php
<div class="surface-card p-3 p-lg-4 mb-4">
```

Apply the same shared section structure to:

```php
webprogr_project/codeigniter/app/Views/cart_modal_view.php
webprogr_project/codeigniter/app/Views/checkout_view.php
webprogr_project/codeigniter/app/Views/orders_view.php
```

using headings:

```php
Shopping Basket
Checkout
Orders Overview
```

- [ ] **Step 4: Run the ordering smoke test to verify it passes**

Run:

```powershell
powershell -ExecutionPolicy Bypass -File .\webprogr_project\scripts\smoke\05-ordering.ps1
```

Expected: `PASS` for `meal_view.php`

- [ ] **Step 5: Commit the ordering flow polish**

```powershell
git add webprogr_project/codeigniter/app/Views/meal_view.php `
        webprogr_project/codeigniter/app/Views/cart_modal_view.php `
        webprogr_project/codeigniter/app/Views/checkout_view.php `
        webprogr_project/codeigniter/app/Views/orders_view.php `
        webprogr_project/scripts/smoke/05-ordering.ps1
git commit -m "feat: polish ordering flow views"
```

### Task 7: Customer Dashboard Polish

**Files:**
- Create: `webprogr_project/scripts/smoke/06-customer-dashboard.ps1`
- Modify: `webprogr_project/codeigniter/app/Views/dashboard_user_view.php`
- Test: `webprogr_project/scripts/smoke/06-customer-dashboard.ps1`

- [ ] **Step 1: Write the failing customer dashboard smoke test**

Create `webprogr_project/scripts/smoke/06-customer-dashboard.ps1`:

```powershell
& "$PSScriptRoot/assert-contains.ps1" `
  -Target "C:\Users\Roeba\Documents\github\website\webprogr_project\codeigniter\app\Views\dashboard_user_view.php" `
  -MustContain @("surface-card", "Customer Dashboard", "Orders Overview")
```

- [ ] **Step 2: Run the customer dashboard smoke test to verify it fails**

Run:

```powershell
powershell -ExecutionPolicy Bypass -File .\webprogr_project\scripts\smoke\06-customer-dashboard.ps1
```

Expected: FAIL because the file still says `User Dashboard`

- [ ] **Step 3: Rewrite the customer dashboard structure**

Replace `webprogr_project/codeigniter/app/Views/dashboard_user_view.php` with:

```php
<section class="surface-card p-4 p-lg-5">
    <?php if (isset($success)) : ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <p class="text-uppercase text-muted mb-2">Account</p>
    <h1 class="section-title mb-2">Customer Dashboard</h1>
    <p class="section-lead mb-4">Use this page to move quickly between the customer-facing order and marketplace flows.</p>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="surface-card p-4 h-100">
                <h2 class="h4">Orders Overview</h2>
                <p class="text-muted">View and manage your order history.</p>
                <a href="<?= base_url('order/overview'); ?>" class="btn btn-dark">Go to Orders Overview</a>
            </div>
        </div>
    </div>
</section>
```

- [ ] **Step 4: Run the customer dashboard smoke test to verify it passes**

Run:

```powershell
powershell -ExecutionPolicy Bypass -File .\webprogr_project\scripts\smoke\06-customer-dashboard.ps1
```

Expected: `PASS` for `dashboard_user_view.php`

- [ ] **Step 5: Commit the customer dashboard polish**

```powershell
git add webprogr_project/codeigniter/app/Views/dashboard_user_view.php `
        webprogr_project/scripts/smoke/06-customer-dashboard.ps1
git commit -m "feat: polish customer dashboard"
```

### Task 8: Food Truck Owner Dashboard And Management Polish

**Files:**
- Create: `webprogr_project/scripts/smoke/07-owner-dashboard.ps1`
- Modify: `webprogr_project/codeigniter/app/Views/dashboard_foodtruck_view.php`
- Modify: `webprogr_project/codeigniter/app/Views/fooditemmanagement_view.php`
- Test: `webprogr_project/scripts/smoke/07-owner-dashboard.ps1`

- [ ] **Step 1: Write the failing owner dashboard smoke test**

Create `webprogr_project/scripts/smoke/07-owner-dashboard.ps1`:

```powershell
& "$PSScriptRoot/assert-contains.ps1" `
  -Target "C:\Users\Roeba\Documents\github\website\webprogr_project\codeigniter\app\Views\dashboard_foodtruck_view.php" `
  -MustContain @("Owner Dashboard", "surface-card", "My Food Truck Meals")
```

- [ ] **Step 2: Run the owner dashboard smoke test to verify it fails**

Run:

```powershell
powershell -ExecutionPolicy Bypass -File .\webprogr_project\scripts\smoke\07-owner-dashboard.ps1
```

Expected: FAIL because the file still uses the older welcome copy

- [ ] **Step 3: Rewrite the owner dashboard and meal management framing**

Replace the opening block in `webprogr_project/codeigniter/app/Views/dashboard_foodtruck_view.php` with:

```php
<section class="surface-card p-4 p-lg-5">
    <?php if (isset($success)) : ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <p class="text-uppercase text-muted mb-2">Owner tools</p>
    <h1 class="section-title mb-2">Owner Dashboard</h1>
    <p class="section-lead mb-4">Manage truck details, meals, orders, conversations, and statistics from one academic-demo dashboard.</p>
```

Update the heading area of `webprogr_project/codeigniter/app/Views/fooditemmanagement_view.php` to:

```php
<section class="surface-card p-4 p-lg-5">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
        <div>
            <p class="text-uppercase text-muted mb-2">Owner tools</p>
            <h1 class="section-title mb-2">My Food Truck Meals</h1>
            <p class="section-lead mb-0">Review existing meals, edit seeded content, and manage menu media.</p>
        </div>
    </div>
```

- [ ] **Step 4: Run the owner dashboard smoke test to verify it passes**

Run:

```powershell
powershell -ExecutionPolicy Bypass -File .\webprogr_project\scripts\smoke\07-owner-dashboard.ps1
```

Expected: `PASS` for `dashboard_foodtruck_view.php`

- [ ] **Step 5: Commit the owner-facing polish**

```powershell
git add webprogr_project/codeigniter/app/Views/dashboard_foodtruck_view.php `
        webprogr_project/codeigniter/app/Views/fooditemmanagement_view.php `
        webprogr_project/scripts/smoke/07-owner-dashboard.ps1
git commit -m "feat: polish owner dashboard and meal management"
```

### Task 9: Chat, Notifications, And Reviews Polish

**Files:**
- Create: `webprogr_project/scripts/smoke/08-communication.ps1`
- Modify: `webprogr_project/codeigniter/app/Views/chat_view.php`
- Modify: `webprogr_project/codeigniter/app/Views/chat_overview.php`
- Modify: `webprogr_project/codeigniter/app/Views/foodtruck_chat_view.php`
- Modify: `webprogr_project/codeigniter/app/Views/notifications_modal_view.php`
- Modify: `webprogr_project/codeigniter/app/Views/review_view.php`
- Modify: `webprogr_project/codeigniter/app/Views/edit_review_view.php`
- Test: `webprogr_project/scripts/smoke/08-communication.ps1`

- [ ] **Step 1: Write the failing communication smoke test**

Create `webprogr_project/scripts/smoke/08-communication.ps1`:

```powershell
& "$PSScriptRoot/assert-contains.ps1" `
  -Target "C:\Users\Roeba\Documents\github\website\webprogr_project\codeigniter\app\Views\chat_view.php" `
  -MustContain @("surface-card", "Conversation", "Send a message")
```

- [ ] **Step 2: Run the communication smoke test to verify it fails**

Run:

```powershell
powershell -ExecutionPolicy Bypass -File .\webprogr_project\scripts\smoke\08-communication.ps1
```

Expected: FAIL because `chat_view.php` does not yet use the shared surface layout

- [ ] **Step 3: Normalize the communication views**

Replace the top of `webprogr_project/codeigniter/app/Views/chat_view.php` with:

```php
<section class="surface-card p-4 p-lg-5">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
        <div>
            <p class="text-uppercase text-muted mb-2">Communication</p>
            <h1 class="section-title mb-2">Conversation</h1>
            <p class="section-lead mb-0">Review messages between marketplace participants in the seeded demo environment.</p>
        </div>
    </div>
```

Apply the same section framing to:

```php
webprogr_project/codeigniter/app/Views/chat_overview.php
webprogr_project/codeigniter/app/Views/foodtruck_chat_view.php
webprogr_project/codeigniter/app/Views/notifications_modal_view.php
webprogr_project/codeigniter/app/Views/review_view.php
webprogr_project/codeigniter/app/Views/edit_review_view.php
```

using headings:

```php
Chat Overview
Food Truck Conversation
Notifications
Leave Review
Edit Review
```

- [ ] **Step 4: Run the communication smoke test to verify it passes**

Run:

```powershell
powershell -ExecutionPolicy Bypass -File .\webprogr_project\scripts\smoke\08-communication.ps1
```

Expected: `PASS` for `chat_view.php`

- [ ] **Step 5: Commit the communication polish**

```powershell
git add webprogr_project/codeigniter/app/Views/chat_view.php `
        webprogr_project/codeigniter/app/Views/chat_overview.php `
        webprogr_project/codeigniter/app/Views/foodtruck_chat_view.php `
        webprogr_project/codeigniter/app/Views/notifications_modal_view.php `
        webprogr_project/codeigniter/app/Views/review_view.php `
        webprogr_project/codeigniter/app/Views/edit_review_view.php `
        webprogr_project/scripts/smoke/08-communication.ps1
git commit -m "feat: polish communication and review views"
```

### Task 10: Statistics And Accessibility Page Polish

**Files:**
- Create: `webprogr_project/scripts/smoke/09-info-pages.ps1`
- Modify: `webprogr_project/codeigniter/app/Views/statistics_view.php`
- Modify: `webprogr_project/codeigniter/app/Views/accessibillity_view.php`
- Test: `webprogr_project/scripts/smoke/09-info-pages.ps1`

- [ ] **Step 1: Write the failing info-page smoke test**

Create `webprogr_project/scripts/smoke/09-info-pages.ps1`:

```powershell
& "$PSScriptRoot/assert-contains.ps1" `
  -Target "http://localhost:8081/accessibility" `
  -MustContain @("Accessibility Statement", "Academic demo", "Contact") `
  -IsUrl
```

- [ ] **Step 2: Run the info-page smoke test to verify it fails**

Run:

```powershell
powershell -ExecutionPolicy Bypass -File .\webprogr_project\scripts\smoke\09-info-pages.ps1
```

Expected: FAIL because the current accessibility page does not use the new phrasing

- [ ] **Step 3: Rewrite the statistics and accessibility pages**

Replace `webprogr_project/codeigniter/app/Views/accessibillity_view.php` with:

```php
<section class="surface-card p-4 p-lg-5">
    <p class="text-uppercase text-muted mb-2">Project information</p>
    <h1 class="section-title mb-3">Accessibility Statement</h1>
    <p class="section-lead">Academic demo accessibility goals for the CodeIgniter Food Truck Marketplace open-source release.</p>

    <div class="mt-4">
        <h2 class="h4">Contact</h2>
        <p class="mb-0">If you find accessibility issues in this academic demo, contact <a href="mailto:accessibility@foodtruckordering.com">accessibility@foodtruckordering.com</a>.</p>
    </div>
</section>
```

Wrap the main body of `webprogr_project/codeigniter/app/Views/statistics_view.php` in:

```php
<section class="surface-card p-4 p-lg-5">
```

and add this heading block:

```php
<p class="text-uppercase text-muted mb-2">Owner analytics</p>
<h1 class="section-title mb-2">Food Truck Statistics</h1>
<p class="section-lead mb-4">Review order totals, revenue, and meal performance for the selected food truck.</p>
```

- [ ] **Step 4: Run the info-page smoke test to verify it passes**

Run:

```powershell
powershell -ExecutionPolicy Bypass -File .\webprogr_project\scripts\smoke\09-info-pages.ps1
```

Expected: `PASS http://localhost:8081/accessibility`

- [ ] **Step 5: Commit the informational page polish**

```powershell
git add webprogr_project/codeigniter/app/Views/statistics_view.php `
        webprogr_project/codeigniter/app/Views/accessibillity_view.php `
        webprogr_project/scripts/smoke/09-info-pages.ps1
git commit -m "feat: polish statistics and accessibility pages"
```

### Task 11: Open-Source README And Reset Tooling

**Files:**
- Create: `README.md`
- Create: `webprogr_project/scripts/reset-demo.ps1`
- Create: `webprogr_project/scripts/reset-demo.sh`
- Create: `webprogr_project/scripts/smoke/10-docs.ps1`
- Modify: `webprogr_project/.gitignore`
- Test: `webprogr_project/scripts/smoke/10-docs.ps1`

- [ ] **Step 1: Write the failing documentation smoke test**

Create `webprogr_project/scripts/smoke/10-docs.ps1`:

```powershell
& "$PSScriptRoot/assert-contains.ps1" `
  -Target "C:\Users\Roeba\Documents\github\website\README.md" `
  -MustContain @("CodeIgniter Food Truck Marketplace", "docker compose up -d --build", "Reset demo data")
```

- [ ] **Step 2: Run the documentation smoke test to verify it fails**

Run:

```powershell
powershell -ExecutionPolicy Bypass -File .\webprogr_project\scripts\smoke\10-docs.ps1
```

Expected: FAIL because the repo root does not yet have a README

- [ ] **Step 3: Add the README and reset scripts**

Create `README.md`:

````markdown
# CodeIgniter Food Truck Marketplace

Open-source academic demo built from a CodeIgniter school project. The application includes customer and food truck owner flows, food truck browsing, meal management, cart and checkout flows, messaging, reviews, notifications, and statistics.

## Run locally

```bash
cd webprogr_project
docker compose up -d --build
```

Open [http://localhost:8081](http://localhost:8081).

## Reset demo data

PowerShell:

```powershell
.\scripts\reset-demo.ps1
```

POSIX shell:

```bash
./scripts/reset-demo.sh
```
````

Create `webprogr_project/scripts/reset-demo.ps1`:

```powershell
docker compose down
if (Test-Path .docker-data) {
    Remove-Item -LiteralPath .docker-data -Recurse -Force
}
docker compose up -d --build
```

Create `webprogr_project/scripts/reset-demo.sh`:

```bash
#!/usr/bin/env bash
set -euo pipefail
docker compose down
rm -rf .docker-data
docker compose up -d --build
```

Ensure `webprogr_project/.gitignore` contains:

```gitignore
.docker-data/
```

- [ ] **Step 4: Run the documentation smoke test to verify it passes**

Run:

```powershell
powershell -ExecutionPolicy Bypass -File .\webprogr_project\scripts\smoke\10-docs.ps1
```

Expected: `PASS` for `README.md`

- [ ] **Step 5: Commit the open-source packaging**

```powershell
git add README.md `
        webprogr_project/.gitignore `
        webprogr_project/scripts/reset-demo.ps1 `
        webprogr_project/scripts/reset-demo.sh `
        webprogr_project/scripts/smoke/10-docs.ps1
git commit -m "docs: add open source readme and reset tooling"
```

### Task 12: Integration, Browser Verification, And Final Cleanup

**Files:**
- Create: `webprogr_project/scripts/smoke/full-demo.ps1`
- Modify: no planned file edits; if a regression is found, patch the exact task-owned file that failed the smoke suite
- Test: `webprogr_project/scripts/smoke/full-demo.ps1`

- [ ] **Step 1: Write the final integration smoke script**

Create `webprogr_project/scripts/smoke/full-demo.ps1`:

```powershell
$scripts = @(
    ".\webprogr_project\scripts\smoke\01-shell.ps1",
    ".\webprogr_project\scripts\smoke\02-home.ps1",
    ".\webprogr_project\scripts\smoke\03-auth.ps1",
    ".\webprogr_project\scripts\smoke\04-marketplace.ps1",
    ".\webprogr_project\scripts\smoke\05-ordering.ps1",
    ".\webprogr_project\scripts\smoke\06-customer-dashboard.ps1",
    ".\webprogr_project\scripts\smoke\07-owner-dashboard.ps1",
    ".\webprogr_project\scripts\smoke\08-communication.ps1",
    ".\webprogr_project\scripts\smoke\09-info-pages.ps1",
    ".\webprogr_project\scripts\smoke\10-docs.ps1"
)

foreach ($script in $scripts) {
    powershell -ExecutionPolicy Bypass -File $script
}
```

- [ ] **Step 2: Run the full integration suite**

Run:

```powershell
docker compose up -d --build
powershell -ExecutionPolicy Bypass -File .\webprogr_project\scripts\smoke\full-demo.ps1
docker compose ps
```

Expected: all smoke scripts print `PASS`; `docker compose ps` shows `db` healthy and `web` up on port `8081`

- [ ] **Step 3: Verify the browser surfaces manually**

Open and check:

```text
http://localhost:8081/
http://localhost:8081/login
http://localhost:8081/foodtrucks
http://localhost:8081/accessibility
```

Expected:

```text
- brand name is CodeIgniter Food Truck Marketplace
- logo renders correctly
- homepage, login, and marketplace look visually consistent
- accessibility page matches the academic-demo framing
```

- [ ] **Step 4: Fix only integration regressions discovered in Step 2 or Step 3**

If a shell/layout regression appears, patch the smallest possible surface. Typical examples:

```php
<?= site_url('/') ?>
<?= base_url('logo.png') ?>
<section class="surface-card p-4 p-lg-5">
```

Re-run:

```powershell
powershell -ExecutionPolicy Bypass -File .\webprogr_project\scripts\smoke\full-demo.ps1
```

Expected: PASS after any minimal integration fixes

- [ ] **Step 5: Commit the final integrated result**

```powershell
git add .
git commit -m "feat: polish codeigniter marketplace for open source demo"
```
