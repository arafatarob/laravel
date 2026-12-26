@echo off
setlocal
cd /d "%~dp0"

echo Building production assets...
call npm run build
if errorlevel 1 (
    echo Asset build failed. Check Node.js and npm.
    pause
    exit /b 1
)

echo Starting BeautyFly web server, queue worker, and scheduler...
start "BeautyFly Web" /D "%CD%" cmd /k "php artisan serve"
start "BeautyFly Queue" /D "%CD%" cmd /k "php artisan queue:work --tries=3 --timeout=120"
start "BeautyFly Scheduler" /D "%CD%" cmd /k "php artisan schedule:work"

echo BeautyFly is starting. Open http://127.0.0.1:8000
endlocal
