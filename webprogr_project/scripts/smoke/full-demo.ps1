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
