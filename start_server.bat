@echo off
set PATH=%PATH%;C:\php\php-8.3.27-nts
set DB_DRIVER=mysql
set DB_HOST=localhost
set DB_PORT=3306
set DB_NAME=test
set DB_USER=root
set DB_PASS=root
echo Starting PHP server with MySQL configuration...
echo Database: %DB_DRIVER%://%DB_USER%@%DB_HOST%:%DB_PORT%/%DB_NAME%
php -S 127.0.0.1:8000
pause