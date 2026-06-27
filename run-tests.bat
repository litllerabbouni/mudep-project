@echo off
cd /d C:\xampp\htdocs\mudep-project
php artisan test > test-results.txt 2>&1
echo Termine. Voir test-results.txt
pause
