param(
    [string]$BaseUrl = 'http://localhost:8081/'
)

$assertScript = Join-Path $PSScriptRoot 'assert-contains.ps1'

if (-not (Test-Path $assertScript)) {
    throw "assert-contains.ps1 was not found in $PSScriptRoot"
}

$marketplaceSnapshot = Join-Path ([System.IO.Path]::GetTempPath()) 'codeigniter-marketplace.html'
$marketplaceUrl = ($BaseUrl.TrimEnd('/') + '/foodtrucks')

try {
    curl.exe -s $marketplaceUrl | Set-Content -Path $marketplaceSnapshot

    & $assertScript -Target $marketplaceSnapshot -MustContain @(
        'Browse Food Trucks',
        'Search by name, location, or meal',
        'KFC Foodtruck'
    )

    Write-Host "PASS $marketplaceSnapshot"
}
finally {
    if (Test-Path $marketplaceSnapshot) {
        Remove-Item $marketplaceSnapshot
    }
}
