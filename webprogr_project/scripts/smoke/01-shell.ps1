param(
    [string]$BaseUrl = 'http://localhost:8081/'
)

$root = Resolve-Path (Join-Path $PSScriptRoot '..\..')
$assertScript = Join-Path $PSScriptRoot 'assert-contains.ps1'
$headerPath = Join-Path $root 'codeigniter/app/Views/header.php'
$footerPath = Join-Path $root 'codeigniter/app/Views/footer.php'
$homepageSnapshot = Join-Path ([System.IO.Path]::GetTempPath()) 'codeigniter-shell-homepage.html'

try {
    curl.exe -s $BaseUrl | Set-Content -Path $homepageSnapshot

    & $assertScript -Target $homepageSnapshot -MustContain @(
        'CodeIgniter Food Truck Marketplace',
        'Accessibility Statement'
    )

    & $assertScript -Target $headerPath -MustContain @(
        "base_url('logo.png')",
        'site.css'
    )

    & $assertScript -Target $footerPath -MustContain @(
        'Accessibility Statement'
    )
} finally {
    if (Test-Path $homepageSnapshot) {
        Remove-Item $homepageSnapshot
    }
}
