@echo off
title E-Commerce Store Launcher
cd /d "%~dp0"

set "XAMPP_DIR="

:: Look for XAMPP in the usual places
if exist "C:\xampp\php\php.exe" set "XAMPP_DIR=C:\xampp"
if exist "D:\xampp\php\php.exe" set "XAMPP_DIR=D:\xampp"
if exist "E:\xampp\php\php.exe" set "XAMPP_DIR=E:\xampp"
if exist "C:\Program Files\xampp\php\php.exe" set "XAMPP_DIR=C:\Program Files\xampp"
if exist "C:\Program Files (x86)\xampp\php\php.exe" set "XAMPP_DIR=C:\Program Files (x86)\xampp"

if defined XAMPP_DIR goto found

:: Not found: ask the user to type the folder
echo XAMPP was not found automatically.
echo Type the full path of your xampp folder, for example C:\xampp
set /p XAMPP_DIR=Path: 

if not exist "%XAMPP_DIR%\php\php.exe" goto notfound

:found
echo Using XAMPP at: %XAMPP_DIR%
echo.

:: Start MySQL if it is not already running
tasklist /FI "IMAGENAME eq mysqld.exe" 2>NUL | find /I "mysqld.exe" >NUL
if errorlevel 1 goto startmysql
echo MySQL is already running.
goto runserver

:startmysql
echo Starting MySQL...
start "MySQL" /min "%XAMPP_DIR%\mysql\bin\mysqld.exe" --defaults-file="%XAMPP_DIR%\mysql\bin\my.ini" --standalone
timeout /t 5 >nul

:runserver
echo.
echo ==================================================
echo   Store:  http://localhost:8000/index.php
echo   Admin:  http://localhost:8000/admin.php
echo   Keep this window open while using the site.
echo ==================================================
echo.
start "" http://localhost:8000/index.php
"%XAMPP_DIR%\php\php.exe" -S localhost:8000
goto end

:notfound
echo.
echo [ERROR] php.exe was not found inside: %XAMPP_DIR%
echo Check that the path is correct and that XAMPP finished installing.

:end
echo.
pause