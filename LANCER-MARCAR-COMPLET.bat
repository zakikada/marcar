@echo off
title MarCar - Location de voitures
color 0B

echo ========================================
echo    MarCar - Demarrage complet
echo ========================================
echo.

set XAMPP_PATH=C:\xampp
set PHP_PATH=%XAMPP_PATH%\php
set PATH=%PHP_PATH%;%PATH%

echo [1/4] Demarrage de MySQL...
start "" "%XAMPP_PATH%\mysql\bin\mysqld.exe" --defaults-file="%XAMPP_PATH%\mysql\bin\my.ini" --standalone
timeout /t 3 >nul
echo      MySQL demarre

echo [2/4] Verification de PHP...
php -v >nul 2>&1
if errorlevel 1 (
    echo ERREUR : PHP introuvable. Verifie XAMPP_PATH.
    pause
    exit /b
)
echo      PHP OK

echo [3/4] Ouverture du navigateur...
start "" http://127.0.0.1:8000

echo [4/4] Demarrage du serveur MarCar...
echo.
echo   >>> http://127.0.0.1:8000
echo   >>> Ferme cette fenetre pour arreter.
echo.

php -S 127.0.0.1:8000 -t public
pause