@echo off
cd /d %~dp0
php -S localhost:8000 -t php-backend
