# CMS BASE
_Base framework laravel untuk kebutuhan pengelolaan konten website_

## Repository

Repositori ini menyatukan CMS base, `app/MainCms`, dan aset `public/website` dalam satu checkout. MainCms bukan lagi repositori atau submodule terpisah. `composer.json` dan `composer.lock` dilacak untuk instalasi dependensi yang konsisten; `.env`, kredensial, upload, cache, dan dependensi hasil instalasi tidak dikirim.

Untuk instalasi baru, jalankan `composer install`, salin `.env.example` menjadi `.env`, isi konfigurasi database dan layanan, lalu jalankan `php artisan key:generate`, `php artisan migrate`, dan `php artisan storage:link`. Data perusahaan, akun, kandidat contoh, dan suara dari komputer pengembangan tidak disertakan dalam Git.

## Mapbox

Atur `MAPBOX_PUBLIC_TOKEN` di `.env` untuk menampilkan peta. Gunakan public token berawalan `pk.` sesuai [panduan Mapbox](https://docs.mapbox.com/help/dive-deeper/access-tokens/); secret token tidak diteruskan ke browser. Token tidak ditulis di template atau bundle JavaScript. Jika konfigurasi belum diisi, area peta menampilkan petunjuk untuk memakai alamat yang tercantum.

## Two-factor authentication

2FA wajib untuk semua akun admin dan member pada login browser. Jalankan migration `2026_12_03_000002_add_two_factor_authentication_to_users_table.php`, lalu bersihkan cache konfigurasi dan route setelah deployment. Buka **Security** pada menu akun untuk setup. Sesi lama diarahkan ke setup setelah konfirmasi password; login baru memerlukan password lalu enrollment/verifikasi autentikator sebelum akses aplikasi dibuka.

Scan QR code memakai aplikasi TOTP seperti Google Authenticator atau Microsoft Authenticator, konfirmasi kode, lalu simpan delapan recovery codes yang hanya ditampilkan sekali. Kode OTP yang sudah dipakai ditolak, recovery code bekerja sekali, dan challenge password/setup berlaku lima menit. “Remember me” tidak melewati 2FA. Tidak tersedia tombol untuk menonaktifkan 2FA. Jika autentikator dan seluruh recovery codes hilang, pemulihan harus dilakukan oleh pengelola setelah memverifikasi identitas pemilik akun; tidak ada bypass publik.

Halaman **Profile** menampilkan status **Enabled** atau **Setup required**, tanggal aktivasi bila tersedia, serta tautan **Manage security** atau **Set up authenticator** menuju **Security**. Tampilan profil utama dan MainCms memakai partial bersama `resources/views/apps/users/includes/two-factor-status.blade.php`.

Secret disimpan terenkripsi menggunakan `APP_KEY`; backup key harus dijaga bersama backup database. Recovery codes disimpan sebagai hash di dalam data terenkripsi. QR dihasilkan lokal tanpa mengirim secret ke layanan QR eksternal. Tidak ada secret atau recovery code untuk akun nyata yang dibuat otomatis oleh pemasangan fitur ini. Token API Sanctum yang sudah diterbitkan tetap mengikuti kebijakan API yang ada; fitur ini melindungi alur login dan sesi browser.

## Runtime

- PHP **8.5** (`^8.5`), Laravel **13** (`^13.0`), dan PHPUnit **12**.
- Gunakan Composer terbaru yang mendukung PHP 8.5. Manifest aktif `composer.json`, lockfile `composer.lock`, dan template `composer.json.default` dilacak repositori. Sesuaikan manifest dan template saat mengubah dependensi, lalu perbarui lockfile melalui Composer.
- Instal dependensi memakai `composer install`, lalu jalankan `php artisan config:clear` dan `php artisan package:discover` setelah mengganti versi framework. Hindari membawa cache `bootstrap/cache` dari mesin atau versi sebelumnya.
- Jalankan `php vendor/bin/phpunit --fail-on-deprecation --fail-on-phpunit-deprecation` untuk memeriksa aplikasi. Tes memakai SQLite di memori sebelum provider aplikasi dimuat.

Upgrade ini mempertahankan struktur Kernel dan Service Provider aplikasi. Sanctum memakai versi 4, Laravel Excel versi 4 / PhpSpreadsheet versi 5, dan reCAPTCHA memakai `jonnott/laravel-recaptcha` dengan namespace serta konfigurasi Biscolab yang sama. Livewire tetap pada versi 3 yang mendukung Laravel 13.

Middleware web memakai `PreventRequestForgery`. Serialisasi sesi tetap `php` untuk mempertahankan sesi lama, dan pagination admin tetap Bootstrap 4. Perubahan ini tidak menjalankan migration pada database aplikasi.

File manager tetap memakai Intervention Image. Provider gambar native Laravel 13 dikecualikan di `config/app.php` karena menggunakan binding `image` yang sama dengan API berbeda; ini menjaga preview dan thumbnail file manager tetap berfungsi.

---

### Modules

##### User Management
Pengelolaan data user & autentikasi

- **Authentication** : Login, Forgot Password, Register & Activate Account
- **User Management** : Standar CRUD untuk data user, profile & verifikasi email
- **Role** : Standar CRUD untuk data role (Role & Permission di satukan)
- **Log** : Rekam aktivitas user

##### Features
Kebutuhan default CMS

- **Notifikasi** : Notifikasi aplikasi
- **Konfigurasi Website** : Pengaturan website seperti nama, SEO dan kebutuhan frontend lainnya
- **Multiple Language** : Default 2 Bahasa (Indonesia & Inggris), bisa juga ditambah sesuai kebutuhan
- **Filemanager** : Pengelolaan file / media untuk kebutuhan konten
- **Visitor** : Data viewer page (dari google analytics)

##### Master Data
Mastering data untuk konten & kebutuhan lainnya
- **API Management** : Pengelolaan autentikasi API untuk konten
- **URL** : Pengelolaan dan pengaturan untuk indexing url
- **Template** : Pengelolaan templating untuk konten
- **Tags** : Pengelolaan tags untuk kebutuhan konten

---

##### Module
Mastering data untuk konten & kebutuhan lainnya
* **Page**
  * **Media**
* **Content**
  * **Section**
  * **Category**
  * **Post**
  * **Post Media**
* **Banner**
  * **File**
* **Gallery**
  * **Category**
  * **Album**
  * **File**
* **Inquiry**
  * **Field**
  * **Form**
* **Menu**
* **Widget**

---

## Plugins

CMS ini menggunakan beberapa plugin seperti :

| Plugin | Documentation |
| ------ | ------ |
| spatie/laravel-permission | https://spatie.be/index.php/docs/laravel-permission/v6/introduction |
| jonnott/laravel-recaptcha | https://github.com/jonnott/laravel-recaptcha |
| alexusmai/laravel-file-manager | https://github.com/alexusmai/laravel-file-manager |
| spatie/laravel-analytics | https://github.com/spatie/laravel-analytics |
| laravel/telescope | https://laravel.com/php/docs/13.x/telescope |
| livewire/livewire | https://livewire.laravel.com/docs/3.x/quickstart |
| maatwebsite/excel | https://docs.laravel-excel.com/4.x/getting-started/ |
| spatie/laravel-cookie-consent | https://github.com/spatie/laravel-cookie-consent |

---

## License

MIT
