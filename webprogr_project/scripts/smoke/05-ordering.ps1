param()

$root = Resolve-Path (Join-Path $PSScriptRoot '..\..')
$target = Join-Path $root 'codeigniter/app/Views/meal_view.php'
$assertScript = Join-Path $PSScriptRoot 'assert-contains.ps1'

if (-not (Test-Path $assertScript)) {
    throw "assert-contains.ps1 was not found in $PSScriptRoot"
}

& $assertScript -Target $target -MustContain @(
    'surface-card',
    'Add to basket',
    'carousel'
)

Write-Host "PASS $target"
