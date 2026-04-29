param()

$ErrorActionPreference = 'Stop'

$projectRoot = Resolve-Path (Join-Path $PSScriptRoot '..')
$dockerDataPath = Join-Path $projectRoot '.docker-data'

Push-Location $projectRoot
try {
    docker compose down

    if (Test-Path $dockerDataPath) {
        Remove-Item -LiteralPath $dockerDataPath -Recurse -Force
    }

    docker compose up -d --build
} finally {
    Pop-Location
}
