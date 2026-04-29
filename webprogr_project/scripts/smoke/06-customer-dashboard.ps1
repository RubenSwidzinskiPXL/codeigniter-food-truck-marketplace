param()

$viewPath = Resolve-Path (Join-Path $PSScriptRoot '..\..\codeigniter\app\Views\dashboard_user_view.php')
$assertScript = Join-Path $PSScriptRoot 'assert-contains.ps1'

if (-not (Test-Path $assertScript)) {
    throw "assert-contains.ps1 was not found in $PSScriptRoot"
}

& $assertScript -Target $viewPath -MustContain @(
    'surface-card',
    'Customer Dashboard',
    'Orders Overview'
)

Write-Host "PASS $viewPath"
