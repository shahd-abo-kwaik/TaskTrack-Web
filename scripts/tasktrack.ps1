
param(
    [Parameter(Mandatory = $true)]
    [ValidateSet("build", "run", "stop", "status", "logs")]
    [string]$Action
)

$ErrorActionPreference = "Stop"

Push-Location (Split-Path -Parent $PSScriptRoot)

try {
    switch ($Action) {
        "build"  { docker compose build }
        "run"    { docker compose up -d --build }
        "stop"   { docker compose stop }
        "status" { docker compose ps }
        "logs"   { docker compose logs -f web }
    }
}
finally {
    Pop-Location
}
