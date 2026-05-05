@echo off
cd /d C:\xampp\htdocs\doctor
echo Installing npm packages...
call npm install
echo.
echo Checking installed packages...
dir /b node_modules | findstr /i "bootstrap fontawesome toastr sweetalert animate aos"
pause
