@echo off
echo Starting Laravel development environment for Windows...
echo.
echo This script runs Laravel without Pail (which requires pcntl extension not available on Windows)
echo.
composer run dev:windows
pause
