# Mahasiswa App - database db_akademik yang sudah ada

Project ini memakai database MySQL `db_akademik` yang sudah ada.
Jangan import ulang SQL jika database sudah berisi data.
Jangan jalankan `php artisan migrate:fresh`, `php artisan migrate:refresh`, atau `php artisan db:seed`.

Periksa `.env`: DB_CONNECTION=mysql, DB_HOST=127.0.0.1, DB_PORT=3306,
DB_DATABASE=db_akademik, DB_USERNAME=root, DB_PASSWORD= (sesuaikan bila memakai password).

Menjalankan:
1. Aktifkan MySQL di Laragon.
2. Buka terminal pada folder project.
3. Jalankan `php artisan optimize:clear`.
4. Jalankan `php artisan serve`.
5. Buka `http://127.0.0.1:8000/mahasiswa`.

Jika php tidak dikenali di PowerShell, gunakan Git Bash/Laragon terminal.
