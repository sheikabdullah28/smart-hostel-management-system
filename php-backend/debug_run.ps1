Set-Location -Path $PSScriptRoot
$php = Get-Command php -ErrorAction SilentlyContinue
if (-not $php) {
    Write-Host 'PHP is not found on PATH.' -ForegroundColor Yellow
    exit 1
}
Write-Host "Found PHP at: $($php.Path)"
php -v
if ($LASTEXITCODE -ne 0) {
    Write-Host 'Failed to run php -v' -ForegroundColor Red
    exit $LASTEXITCODE
}
Write-Host 'Starting built-in server...'
php -S localhost:8000 -t .
