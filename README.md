# Repository project SIAKAD untuk kelompok 4:
1. Alfi
2. Fahri
3. Mario
4. Mughni


## Menjalankan SIAKAD dengan Yii 2 Basic

Persyaratan: PHP 8.2 atau lebih baru dan Composer.

```bash
composer install
php -S localhost:8080 -t web
```

Buka http://localhost:8080. Atur koneksi MySQL di `config/db.php` sesuai lingkungan lokal. Untuk deployment, set environment variable `YII_COOKIE_VALIDATION_KEY` dengan nilai acak yang rahasia.
