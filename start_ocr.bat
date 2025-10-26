@echo off
echo Starting OCR System with SQLite...
set DB_DRIVER=sqlite
set DB_SQLITE_PATH=D:\项目开发\ocr\db\ocr.sqlite
set PATH=%PATH%;C:\php\php-8.3.27-nts
echo Database: %DB_DRIVER%:%DB_SQLITE_PATH%
echo Starting PHP server...
C:\php\php-8.3.27-nts\php.exe -S 127.0.0.1:8000
pause