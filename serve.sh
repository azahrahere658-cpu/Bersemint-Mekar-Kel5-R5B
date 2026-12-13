#!/bin/zsh
# Jalankan server Bersemint dengan limit upload foto dinaikkan.
#
# Kenapa tidak `php artisan serve` biasa? Limit bawaan PHP di mesin ini hanya
# 2 MB (upload_max_filesize), sehingga foto HEIC iPhone (3–5 MB) ditolak PHP
# sebelum sampai ke Laravel. Flag `-d` di bawah menaikkannya khusus untuk
# proses ini, tanpa perlu mengubah php.ini sistem (yang butuh sudo).
#
# Catatan: server harus dijalankan dengan CWD folder public/ — persis seperti
# yang dilakukan artisan serve (router server.php memakai getcwd()).
#
# Pakai:
#   ./serve.sh          → http://localhost:8001
#   ./serve.sh 8080     → http://localhost:8080
set -e
PORT="${1:-8001}"
cd "$(dirname "$0")/public"
exec php -d upload_max_filesize=10M -d post_max_size=12M \
  -S 127.0.0.1:"$PORT" \
  ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
