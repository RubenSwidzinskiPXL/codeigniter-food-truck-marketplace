param()

$helper = Join-Path $PSScriptRoot 'assert-contains.ps1'
$target = Resolve-Path (Join-Path $PSScriptRoot '..\..\codeigniter\app\Views\dashboard_foodtruck_view.php')

if (-not (Test-Path $helper)) {
    throw "assert-contains.ps1 was not found in $PSScriptRoot"
}

& $helper `
  -Target $target `
  -MustContain @("Owner Dashboard", "surface-card", "My Food Truck Meals")

Write-Host "PASS $target"
