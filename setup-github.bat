@echo off
cd /d C:\xampp\htdocs\mudep-project
echo.
echo === MUDEP — Push vers GitHub ===
echo.

echo [1/6] Suppression des lock files residuels...
del /f .git\index.lock 2>nul
del /f .git\config.lock 2>nul
echo   OK

echo [2/6] Recreation du git config...
(
echo [core]
echo 	repositoryformatversion = 0
echo 	filemode = false
echo 	bare = false
echo 	logallrefupdates = true
echo 	symlinks = false
echo 	ignorecase = true
echo [user]
echo 	name = litllerabbouni
echo 	email = rolyxyao@gmail.com
echo [remote "origin"]
echo 	url = https://github.com/litllerabbouni/mudep-project.git
echo 	fetch = +refs/heads/*:refs/remotes/origin/*
echo [branch "main"]
echo 	remote = origin
echo 	merge = refs/heads/main
) > .git\config
echo   OK

echo [3/6] Staging de tous les fichiers...
git add -A
echo   OK — %errorlevel%

echo [4/6] Nettoyage fichiers temporaires...
git rm --cached LIRE-MOI-GITHUB.txt 2>nul
git rm --cached OUI-FERME-CURSOR-ET-DIS-MOI-CURSOR-FERME.txt 2>nul
del /f LIRE-MOI-GITHUB.txt 2>nul
del /f OUI-FERME-CURSOR-ET-DIS-MOI-CURSOR-FERME.txt 2>nul
echo   OK

echo [5/6] Commit initial...
git commit -m "Initial commit — projet MUDEP (Laravel 10, PHP 8.2)"

echo [6/6] Push vers GitHub...
echo   (Une fenetre de connexion peut apparaitre)
git push -u origin main

echo.
echo === TERMINE ! ===
echo Verifie : https://github.com/litllerabbouni/mudep-project
echo.
pause
