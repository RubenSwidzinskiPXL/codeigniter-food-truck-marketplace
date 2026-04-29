param(
    [string]$BaseUrl = 'http://localhost:8081'
)

$scriptDir = Split-Path -Parent $MyInvocation.MyCommand.Path
$assertScript = Join-Path $scriptDir 'assert-contains.ps1'

if (-not (Test-Path $assertScript)) {
    throw "assert-contains.ps1 was not found in $scriptDir"
}

$loginUrl = "$BaseUrl/login"
$tempFile = Join-Path ([System.IO.Path]::GetTempPath()) "codeigniter-auth-smoke-$PID.html"

try {
    curl.exe -L -s $loginUrl -o $tempFile

    if (-not (Test-Path $tempFile)) {
        throw "Failed to fetch $loginUrl"
    }

    & $assertScript -Target $tempFile -MustContain @(
        'CodeIgniter Food Truck Marketplace',
        'Sign in to the demo',
        'Create customer account'
    )

    Write-Host "PASS $loginUrl"
}
finally {
    if (Test-Path $tempFile) {
        Remove-Item $tempFile -Force
    }
}
