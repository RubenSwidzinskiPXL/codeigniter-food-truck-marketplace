param(
    [string]$PageUrl = 'http://localhost:8081/accessibility'
)

$assertScript = Join-Path $PSScriptRoot 'assert-contains.ps1'

if (-not (Test-Path $assertScript)) {
    throw "assert-contains.ps1 was not found in $PSScriptRoot"
}

$tempFile = Join-Path ([System.IO.Path]::GetTempPath()) ("foodtruck-accessibility-{0}.html" -f [System.Guid]::NewGuid().ToString('N'))

try {
    curl.exe -s $PageUrl -o $tempFile

    if (-not (Test-Path $tempFile)) {
        throw "Failed to fetch accessibility page from $PageUrl"
    }

    & $assertScript -Target $tempFile -MustContain @(
        'Accessibility Statement',
        'Academic demo',
        'Contact'
    )

    Write-Host "PASS $PageUrl"
}
finally {
    if (Test-Path $tempFile) {
        Remove-Item -LiteralPath $tempFile -Force
    }
}
