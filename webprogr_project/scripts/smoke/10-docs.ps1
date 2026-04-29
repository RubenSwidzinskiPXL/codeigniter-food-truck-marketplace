param()

$ErrorActionPreference = 'Stop'

$root = Resolve-Path (Join-Path $PSScriptRoot '..\..\..')
$assertScript = Join-Path $PSScriptRoot 'assert-contains.ps1'
$readmePath = Join-Path $root 'README.md'

& $assertScript -Target $readmePath -MustContain @(
    'CodeIgniter Food Truck Marketplace',
    'docker compose up -d --build',
    'Reset demo data'
)
