# Challenge 52 Tracker 🌌💗

Web tracker buat nge-checklist progress Challenge 52

## Cara Install (5 menit doang, santai)

1. **Nyalain XAMPP** — buka Control Panel, klik Start di `Apache` sama `MySQL`.
2. **Pindahin folder ini** ke `C:\xampp\htdocs\challenge52` (atau `/Applications/XAMPP/htdocs/challenge52` kalau Mac).
3. **Bikin database**:
   - Buka `http://localhost/phpmyadmin`
   - Klik tab **SQL**, copy-paste isi file `database.sql`, terus klik **Go**.
   - (Ini bakal otomatis bikin database `challenge52_db` + tabel `weeks` & `tasks`.)
4. **Isi data 52 minggu** — buka browser ke `http://localhost/challenge52/seed.php`.
   Jalanin **sekali doang**! Kalau muncul tulisan "Sukses!", berarti udah kelar.
5. **Gas buka trackernya** — `http://localhost/challenge52/index.php`

## Struktur File (biar gampang lo edit)

```
challenge52/
├── config.php          -> setting koneksi database (host, user, password)
├── database.sql         -> struktur tabel (jalanin sekali di phpMyAdmin)
├── seed.php              -> data 52 minggu + auto-generate checklist (jalanin sekali)
├── index.php             -> halaman utama, grid semua minggu
├── minggu.php             -> halaman detail 1 minggu + checklist
├── update.php              -> proses simpen checklist
├── includes/
│   ├── functions.php        -> semua fungsi logic (cek locked/unlocked/complete)
│   ├── header.php             -> bagian atas tiap halaman
│   └── footer.php               -> bagian bawah tiap halaman
└── assets/
    └── style.css                -> tema galaxy + pink, edit warna di bagian :root
```

## Mau Edit Teks Deskripsi / Checklist?

Buka `seed.php`, edit langsung di array `$weeks`. Format tiap baris:

```php
[nomor_minggu, bulan, "judul", "deskripsi", "fokus buat checklist harian"]
```

Kalau udah pernah di-seed dan mau ubah data, tinggal kosongin tabel `weeks` sama `tasks`
di phpMyAdmin (klik Empty), terus buka lagi `seed.php`.

## Logic "Kekunci"-nya Gimana?

Simpel: minggu ke-N cuma kebuka kalau **semua 7 checklist minggu ke-(N-1)** udah dicentang.
Logic-nya ada di `includes/functions.php`, fungsi `isWeekUnlocked()`. Kalau mau ganti jadi
misalnya "minimal 5 dari 7" tinggal ubah logic di fungsi `isWeekComplete()`.

Selamat ngerjain Challenge 52-nya, semangat terus! 🎨🚀
