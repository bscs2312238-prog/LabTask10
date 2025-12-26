@echo off
echo Clearing Laravel configuration cache...
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
echo.
echo Configuration cache cleared successfully!
echo.
pause


