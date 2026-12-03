# Pemilihan berbasis Content

Fitur ini memakai satu Content Section untuk setiap periode pemilihan dan Post di dalamnya sebagai kandidat. Satu record perusahaan pada tabel `members` memiliki satu suara per Section, meskipun akun penanggung jawab perusahaan diganti.

## Aktivasi

1. Pasang dependensi dari `composer.lock` dengan PHP 8.5 dan Composer terbaru.
2. Jalankan `php artisan config:clear` jika membawa cache dari lingkungan lain, lalu `php artisan migrate` pada lingkungan tujuan setelah meninjau migration yang masih pending. Migration fitur ini berada di `database/migrations/2026_12_03_000001_add_elections_to_content.php` relatif terhadap MainCms.
3. Di **Content → Section**, buat Section, aktifkan **Jadikan section ini sebagai pemilihan**, lalu isi jadwal. Zona waktu yang ditampilkan mengikuti `config('app.timezone')`; atur `APP_TIMEZONE` sesuai zona waktu penyelenggara sebelum membuat jadwal.
4. Tambahkan kandidat melalui Post: title = nama, cover = foto, intro = ringkasan, content = profil/visi misi. Publikasikan dan setujui kandidat yang boleh tampil. Jadwal publikasi kandidat juga diperiksa saat voting.
5. Publikasikan Section, aktifkan halaman detailnya, dan setujui Section. Status **Draft** menyembunyikan kandidat. Status **Dibuka** mengikuti waktu mulai dan selesai. **Ditutup** menghentikan voting lebih awal.
6. Bagikan URL Section melalui menu CMS yang sudah ada, atau `/elections/{section_id}`. Link Section otomatis menampilkan halaman pemilihan.
7. Buka **Features → Elections** (`/admin/feature/elections`) untuk daftar Section pemilihan beserta status dan jadwal. **View candidates & vote** membuka halaman kandidat untuk Section yang dipublikasikan, disetujui, dan diaktifkan halaman detailnya. **Election results** membuka rekap jumlah suara dan persentase setelah voting ditutup. **Manage candidates** dan **Election settings** tersedia sesuai permission `content_post` dan `content_section_update`; akses daftar mengikuti permission `feature`, `content`, dan `content_section` yang sudah ada.

## Voting melalui CMS member

Setelah login, member membuka **Main Menu → Elections** (`/account/elections`). Daftar menampilkan pemilihan yang dipublikasikan, disetujui, memiliki halaman detail aktif, dan bukan **Draft**. Akses ini tidak memerlukan permission Content; kelayakan perusahaan tetap diperiksa oleh service voting yang sama dengan halaman publik.

Template `app/MainCms/resources/views/apps/contents/election/member-index.blade.php` menampilkan setiap pemilihan sebagai baris artikel responsif dengan status, ringkasan, jadwal, dan tombol tindakan. Susunan ini mempertahankan fungsi pemilihan serta penanda **Vote recorded**.

Pilih **Choose candidate & vote** untuk membuka `/account/elections/{section}`. Halaman ini memakai kembali ballot kandidat di dalam layout CMS: pilih kandidat, centang konfirmasi, lalu klik **Submit company vote**. Setelah suara tersimpan, daftar menampilkan **Vote recorded**. Akun yang belum terhubung ke perusahaan yang disetujui dapat melihat kandidat tetapi tidak dapat memberikan suara. Hasil hanya tersedia setelah voting ditutup melalui **View results**.

## Template frontend

Halaman kandidat tersedia di `/elections/{section_id}`, misalnya `/elections/4`. Template berada di `app/MainCms/resources/views/web/contents/election/`: `show.blade.php` mengatur halaman dan alur konfirmasi, `list.blade.php` merender kartu kandidat, dan `styles.blade.php` mengatur tampilan responsif. Halaman publik mempertahankan aksen ungu website; halaman member memakai aksen biru yang mengikuti panel CMS. Header ringkas mengelompokkan **Voting starts**, **Voting ends**, dan **Time zone**.

Kartu kandidat memakai cover Post dengan rasio 4:3, title sebagai nama (fallback ke slug), intro sebagai ringkasan, serta content sebagai profil yang dapat dibuka. Cover kosong menampilkan **Photo unavailable**. Kandidat terpilih ditandai dengan border beraksen dan kontrol pilihan berwarna agar pilihan terlihat jelas. Profil mengikuti akses publik/login kandidat; pilihan kandidat hanya tampil bagi perusahaan yang berhak memilih saat pemilihan dibuka dan belum memberikan suara.

## Aturan

- Pemilih harus login dengan akun aktif yang merupakan penanggung jawab (`members.user_id`) perusahaan yang sudah disetujui (`approval = 1`). Akun tanpa perusahaan, perusahaan pending/ditolak, dan perusahaan yang dihapus tidak berhak memilih.
- Akun Webdev dapat mengelola pemilihan dan membuka halaman hasil sesuai permission, tetapi tetap memerlukan perusahaan yang disetujui dan terhubung ke akunnya untuk memberikan suara. Tidak ada pengecualian eligibility; hasil tetap tersedia hanya setelah voting ditutup.
- Identitas perusahaan selalu dicari dari akun login. Field `member_id` atau `user_id` dari browser tidak dipakai.
- Setiap pasangan `section_id` dan `member_id` unik di database. Pemeriksaan transaksi dan batas unik melindungi dari kiriman berulang. Pembatasan ini berlaku per record perusahaan; admin perlu memastikan perusahaan yang sama tidak didaftarkan sebagai beberapa record berbeda.
- Pilihan wajib dikonfirmasi dan tidak dapat diubah. Tidak tersedia endpoint untuk mengedit atau menghapus suara.
- Mode dan jadwal terkunci setelah suara pertama. Sesudah itu status hanya boleh dipertahankan atau diubah menjadi **Ditutup**. Periode baru harus memakai Section baru.
- Kandidat tidak dapat dipindahkan atau dihapus setelah pemilih pertama berpartisipasi. Kandidat yang kemudian tidak dipublikasikan tetap masuk rekap apabila telah menerima suara.
- Hasil tersembunyi untuk pengunjung dan admin sampai waktu selesai atau status **Ditutup**. Rekap tidak mengungkapkan daftar pemilih.
- Penyimpanan menghubungkan perusahaan, akun, dan kandidat untuk integritas pencatatan. Ini bukan surat suara anonim terhadap pengelola database.
- Hapus permanen perusahaan yang memiliki suara dibatasi foreign key agar histori pemilihan tetap utuh. Soft delete tetap mempertahankan suara.

## Pengujian

Jalankan `php vendor/bin/phpunit tests/Feature/ContentElectionTest.php` dengan ekstensi SQLite aktif. Suite membuat database SQLite di memori sebelum aplikasi boot dan tidak menjalankan migration pada database aplikasi. Schema voting berasal dari migration produksi; tabel CMS pendukung memakai fixture minimal. Pengujian tampilan menggunakan layout fixture agar tidak bergantung pada menu, widget, atau konfigurasi website dari database.

CMS base dan `app/MainCms` berada dalam satu repositori. Clone dan deployment dari repositori ini sudah menyertakan kedua bagian fitur.
