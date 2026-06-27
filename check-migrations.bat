@echo off
cd /d C:\xampp\htdocs\mudep-project
echo === PHP Version === > check-migrations-output.txt 2>&1
C:\xampp\php\php.exe -v >> check-migrations-output.txt 2>&1
echo. >> check-migrations-output.txt
echo === Migrate Status === >> check-migrations-output.txt
C:\xampp\php\php.exe artisan migrate:status >> check-migrations-output.txt 2>&1
echo. >> check-migrations-output.txt
echo === Done === >> check-migrations-output.txt
