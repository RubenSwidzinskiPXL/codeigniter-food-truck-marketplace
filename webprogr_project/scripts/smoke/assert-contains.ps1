param(
    [Parameter(Mandatory = $true)]
    [string]$Target,

    [Parameter(Mandatory = $true)]
    [string[]]$MustContain,

    [switch]$IsUrl
)

if ($IsUrl) {
    $content = curl.exe -s $Target
} else {
    $content = Get-Content -Raw $Target
}

foreach ($needle in $MustContain) {
    if ($content -notmatch [regex]::Escape($needle)) {
        throw "Missing expected text '$needle' in $Target"
    }
}

Write-Host "PASS $Target"
