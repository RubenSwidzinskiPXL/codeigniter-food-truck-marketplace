$assertScript = Join-Path $PSScriptRoot 'assert-contains.ps1'

if (-not (Test-Path $assertScript)) {
    throw "assert-contains.ps1 was not found in $PSScriptRoot"
}

& $assertScript `
  -Target 'http://localhost:8081/' `
  -MustContain @(
    'Explore the marketplace',
    'Browse Food Trucks',
    'Why this project matters'
  ) `
  -IsUrl
