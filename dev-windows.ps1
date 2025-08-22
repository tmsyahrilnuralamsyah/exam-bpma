Write-Host "Starting Laravel development environment for Windows..." -ForegroundColor Green
Write-Host ""
Write-Host "This script runs Laravel without Pail (which requires pcntl extension not available on Windows)" -ForegroundColor Yellow
Write-Host ""

try {
    composer run dev:windows
} catch {
    Write-Host "Error running development environment: $_" -ForegroundColor Red
}

Write-Host "Press any key to continue..."
$null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")
