<?php
// =========================================
// SEED DATA - JALANIN FILE INI SEKALI AJA DI BROWSER
// (contoh: http://localhost/challenge52/seed.php)
// Isinya array 52 minggu, gampang banget diedit kalau lo mau ubah teks-nya
// =========================================
require 'config.php';

// Format tiap minggu: [nomor_minggu, bulan, judul, deskripsi, fokus_latihan]
// "fokus_latihan" dipakai buat generate 7 checklist harian otomatis
$weeks = [
    [1, 1, "Kotak & Silinder", "Minggu perdana! Fokus latihan bentuk primitif kayak kotak sama silinder dari berbagai sudut. Ini pondasi paling basic buat ngerti perspektif & depth, wajib solid dulu sebelum lanjut ke level lebih ribet.", "gambar kotak & silinder dari berbagai sudut rotasi"],
    [2, 1, "Cut & Silhouette Boxes", "Sekarang mulai belajar 'motong' bentuk primitif biar ada variasi bentuk yang lebih kompleks, plus latihan silhouette box buat ngerti rotasi objek cuma dari siluetnya doang.", "motong bentuk kotak/silinder & gambar silhouette box"],
    [3, 1, "Bentuk Primitif dalam Satu Ruang", "Latihan naro beberapa bentuk primitif dalam satu scene biar keliatan solid & nyata. Perhatiin horizon line sama center of vision biar komposisinya konsisten.", "susun beberapa bentuk primitif dalam satu scene perspektif"],
    [4, 1, "Guideline Perspektif", "Belajar bikin bentuk organik yang lebih kompleks pake guideline perspektif, mulai dari shape 2D terus di-extrude ikutin vanishing point.", "extrude bentuk 2D jadi 3D pake guideline perspektif"],
    [5, 1, "Figur Manusia & Hewan dari Primitif", "Gabungin semua skill bulan ini buat konstruksi figur manusia & hewan pake bentuk-bentuk primitif yang udah dipelajarin.", "konstruksi figur manusia/hewan pakai bentuk primitif"],
    [6, 2, "POV Drawing dari Kehidupan Nyata", "Mulai gambar langsung dari yang lo liat sehari-hari, latihan ini ngasah visual coordination biar makin akurat translate apa yang diliat ke kertas.", "gambar POV langsung dari objek nyata di sekitar"],
    [7, 2, "Siluet & Copy Gambar", "Latihan gambar siluet doang tanpa detail interior, plus nyalin gambar referensi buat nambah jam terbang observasi.", "gambar siluet objek & nyalin gambar referensi"],
    [8, 2, "Wajah & Refleksi", "Fokus ke wajah karena detail kecil di sini ngaruh banget. Plus latihan refleksi/mirror buat ngasah akurasi ukuran & proporsi.", "gambar studi wajah & latihan refleksi/mirror shape"],
    [9, 2, "Studi Karya Kim Jung Gi", "Minggu spesial buat belajar dari salah satu maestro gambar, Kim Jung Gi. Perhatiin baik-baik teknik linework-nya.", "copy & pelajari linework dari referensi karya master"],
    [10, 3, "Shape Design & Komposisi", "Mulai masuk ke desain bentuk organik yang appealing, limitasi jumlah edge biar shape-nya bold & jelas, terus gabungin 2-3 shape jadi satu komposisi yang nyatu.", "desain shape organik & gabungin jadi komposisi"],
    [11, 3, "Shape Silhouette, Form & Value", "Belajar identifikasi 3 jenis shape dari referensi: siluet, form (bentuk anatomi), sama value (bayangan), terus desain ulang biar lebih intentional.", "identifikasi & desain shape silhouette/form/value dari referensi"],
    [12, 3, "Shape-Strong Faces & Objects", "Terapin shape design yang udah dipelajarin ke wajah & objek, biar hasilnya makin bold, clear, dan enak diliat.", "gambar wajah/objek dengan shape yang kuat & jelas"],
    [13, 3, "Figur dengan Shape Organik Kuat", "Gambar figur manusia (dari referensi atau imajinasi) pake shape organik yang appealing & solid.", "gambar figur manusia pakai shape organik yang kuat"],
    [14, 4, "Form via Contour Line", "Mulai translate shape 2D jadi form 3D pake contour line, latihan biar makin jago visualisasi wireframe di kepala.", "gambar form 3D pakai contour line dari imajinasi"],
    [15, 4, "Form Overlap", "Fokus ke overlap antar form biar depth & spatial relationship-nya kerasa lebih real dan dinamis.", "gambar beberapa form organik yang saling overlap"],
    [16, 4, "Figur & Hewan Simplified Form", "Terapin form organik yang disederhanain ke figur manusia sama hewan, latihan manage overlap & volume.", "gambar figur/hewan pakai form organik simplified"],
    [17, 4, "Wajah Wireframe", "Gambar wajah pake wireframe organik & geometris (pake referensi Asaro head), fokus ke plane wajah.", "gambar wajah pakai organic/geometric wireframe"],
    [18, 4, "Wajah dengan Overlap Menonjol", "Coba gambar wajah dari imajinasi dengan overlap yang jelas biar depth-nya makin kerasa tanpa harus ngandelin referensi.", "gambar wajah dari imajinasi dengan overlap form yang jelas"],
    [19, 5, "Gesture 30 Detik & Triangle", "Masuk bulan gesture! Latihan gesture super cepat 30 detik buat nangkep energi pose, plus triangle gesture pake 5-7 segitiga.", "gesture drawing 30 detik + triangle gesture"],
    [20, 5, "Gesture 1 Menit & Triangle", "Waktu ditambah jadi 1 menit, mulai bisa lebih presisi nangkep pose sambil tetep jaga energi & flow-nya.", "gesture drawing 1 menit + triangle gesture"],
    [21, 5, "Gesture 2 Menit & Triangle", "Mulai bisa nambahin value line & block form gede tanpa ngorbanin energi gesture-nya.", "gesture drawing 2 menit + triangle gesture"],
    [22, 5, "Gesture 5 Menit", "Waktu paling panjang di bulan ini, fokus ke 3 hal: shape organik dari triangle base, block form pake value/contour line, dan integrasi detail kecil ke bentuk besar.", "gesture drawing 5 menit dengan value & contour line"],
    [23, 6, "Studi Torso", "Masuk bulan anatomi, mulai dari torso — pelajarin otot dada, perut, oblique, sampe struktur tulang rusuk & scapula.", "studi anatomi otot & tulang bagian torso"],
    [24, 6, "Studi Tangan, Lengan & Kepala", "Fokus ke shape otot tangan (area jempol & kelingking), lengan, dan struktur kepala biar makin paham gimana otot & tulang bentuk wajah.", "studi anatomi tangan, lengan, dan kepala"],
    [25, 6, "Studi Kaki, Tungkai & Pinggul", "Pelajarin bentuk telapak kaki, otot tungkai (quadriceps, hamstring, dst), sama tendon di area lutut & ankle.", "studi anatomi kaki, tungkai, dan pinggul"],
    [26, 6, "Studi Anatomi Lemak Tubuh", "Terakhir di bulan anatomi, pelajarin gimana lemak tubuh berinteraksi sama otot & tulang di berbagai tipe badan.", "studi bagaimana lemak tubuh berinteraksi dengan otot & tulang"],
    [27, 7, "Studi Konstruksi Hewan", "Masuk bulan hewan, mulai dari konstruksi pake bentuk primitif kayak yang dipelajarin di bulan 1. Pilih beberapa hewan aja biar fokus.", "konstruksi hewan pakai bentuk primitif"],
    [28, 7, "Studi Form Hewan", "Break down hewan pilihan lo jadi form organik gede biar paham volume & overlap-nya.", "studi form organik & overlap pada hewan"],
    [29, 7, "Studi Gesture Hewan", "Latihan nangkep gerakan & energi hewan, boleh pake triangle gesture juga biar lebih fluid.", "gesture drawing hewan dengan triangle gesture"],
    [30, 7, "Studi Anatomi Hewan", "Cari referensi otot, tendon, dan tulang hewan pilihan lo biar makin paham struktur di baliknya.", "studi anatomi otot & tulang hewan"],
    [31, 7, "Hewan: Gabungan Semua Konsep", "Gabungin construction, form, gesture, dan anatomy jadi satu studi hewan yang solid & believable.", "gambar hewan gabungan construction, form, gesture, anatomy"],
    [32, 8, "Studi Makanan", "Masuk bulan visual library, mulai kumpulin referensi makanan dari berbagai budaya & gambar biar makin gampang gambar dari imajinasi.", "gambar berbagai jenis makanan dari referensi"],
    [33, 8, "Studi Barang, Alat & Senjata", "Gambar barang-barang di sekitar rumah, alat/instrumen, sama senjata. Coba gambar dari kehidupan nyata biar lebih konek.", "gambar household item, tools, dan senjata dari referensi"],
    [34, 8, "Studi Pakaian & Armor", "Eksplor desain pakaian & armor dari berbagai budaya, cari visual anchor point yang khas dari tiap style.", "gambar studi pakaian dan armor dari berbagai budaya"],
    [35, 8, "Studi Kendaraan", "Gambar kendaraan kayak mobil, motor, pesawat, dll — inget lagi konsep perspektif & construction dari bulan 1.", "gambar berbagai kendaraan dengan perspektif yang benar"],
    [36, 9, "Tekstur Bulu & Rambut", "Masuk bulan tekstur, mulai dari bulu hewan & rambut manusia — coba eksplor tipe curly, straight, sampe braided.", "gambar tekstur bulu hewan & rambut manusia"],
    [37, 9, "Tekstur Kayu & Batu", "Latihan gambar tekstur organik kayak kayu (perhatiin serat & lingkaran tahun) sama batu (perhatiin bentuk tajam/bulat).", "gambar tekstur kayu dan batu dari referensi"],
    [38, 9, "Tekstur Tanah & Tembok", "Cari permukaan tanah & tembok yang menarik (cat ngelupas, wallpaper, bata) buat dijadiin referensi tekstur.", "gambar tekstur permukaan tanah dan tembok"],
    [39, 9, "Tekstur Dedaunan", "Gambar pola berulang kayak daun, rumput, sama tanaman rambat — latihan compress visual info biar gak over-detail.", "gambar tekstur dedaunan, rumput, dan tanaman rambat"],
    [40, 10, "Studi Lingkungan Alam", "Masuk bulan environment, cari scene alam yang menarik (pohon, gunung, batu) dan latihan simplify noise visual pake garis.", "gambar studi lingkungan alam dari referensi"],
    [41, 10, "Studi Arsitektur", "Eksplor gaya arsitektur Eropa, Asia Timur, dan Wild West — fokus ke visual anchor point kayak atap atau pintu yang khas.", "gambar studi arsitektur dari berbagai gaya/budaya"],
    [42, 10, "Studi Pohon & Tumbuhan", "Fokus gambar pepohonan & tanaman, cari gestural line yang bisa nyederhanain batang & foliage.", "gambar studi pohon dan tumbuhan dari referensi"],
    [43, 10, "Lingkungan dengan Banyak Karakter", "Latihan naro karakter di dalam environment dari imajinasi, perhatiin scaling & perspektif biar depth-nya kerasa natural.", "gambar scene environment dengan beberapa karakter di dalamnya"],
    [44, 10, "Studi Komposisi", "Cari referensi dari scene film, pelajarin gimana rasio komposisi dipake buat convey gerakan, gesture, dan lighting.", "studi komposisi dari referensi scene film"],
    [45, 11, "Lukisan 2 Value", "Masuk bulan value, mulai dari painting cuma pake 2 value (hitam & putih) buat latihan distilasi value yang akurat.", "painting referensi menggunakan 2 value saja"],
    [46, 11, "Lukisan 3 Value", "Tambahin 1 value lagi jadi midtone, latihan bikin painting yang lebih kaya tanpa kehilangan clarity.", "painting referensi menggunakan 3 value"],
    [47, 11, "Brushstroke Terbatas Grayscale", "Latihan painting grayscale tapi jumlah sapuan kuasnya dibatesin (sekitar 15-30 stroke), biar mikir dulu sebelum nyapu.", "painting grayscale dengan brushstroke terbatas 15-30 sapuan"],
    [48, 11, "Painting Grayscale Penuh", "Sekarang bebas pake berapa aja brushstroke, tapi tetep jaga value structure biar gak keliatan berantakan.", "painting grayscale full-value tanpa batasan brushstroke"],
    [49, 12, "Lukisan 3 & 5 Warna", "Masuk bulan warna! Mulai dari palette 3 warna, terus lanjut ke 5 warna, latihan milih warna berdasarkan hue, saturation & value.", "painting referensi menggunakan palette 3 warna dan 5 warna"],
    [50, 12, "Brushstroke Terbatas Berwarna", "Painting pake warna tapi sapuan kuas dibatesin, tiap stroke jadi berharga banget jadi harus mikirin size, opacity, & urutan layer.", "painting berwarna dengan brushstroke terbatas"],
    [51, 12, "Painting Warna Penuh", "Gabungin semua konsep painting: value, brushstroke, warna, dan shape jadi satu painting berwarna yang solid.", "painting referensi full color menggabungkan semua konsep"],
    [52, 12, "Ilustrasi Final Berwarna", "MINGGU TERAKHIR! Bikin satu ilustrasi final berwarna pake ide sendiri, gabungin semua skill dari Challenge 52. Gas selesaiin dengan gaya lo sendiri!", "kerjain ilustrasi final berwarna hasil ide sendiri"],
];

$insertWeek = $pdo->prepare("INSERT INTO weeks (week_number, month_number, title, description) VALUES (?, ?, ?, ?)");
$insertTask = $pdo->prepare("INSERT INTO tasks (week_number, task_text) VALUES (?, ?)");

$checkExisting = $pdo->query("SELECT COUNT(*) FROM weeks")->fetchColumn();
if ($checkExisting > 0) {
    die("Database udah keisi data sebelumnya. Kalau mau seed ulang, kosongin dulu tabel 'weeks' & 'tasks' di phpMyAdmin ya.");
}

foreach ($weeks as $w) {
    [$weekNumber, $month, $title, $desc, $focus] = $w;
    $insertWeek->execute([$weekNumber, $month, $title, $desc]);

    // Auto-generate 7 checklist harian dari "fokus latihan"
    for ($day = 1; $day <= 6; $day++) {
        $insertTask->execute([$weekNumber, "Hari $day - Latihan: " . ucfirst($focus)]);
    }
    $insertTask->execute([$weekNumber, "Hari 7 - Review & bandingin hasil sama hari pertama minggu ini"]);
}

echo "Sukses! 52 minggu + " . (52 * 7) . " checklist berhasil dimasukin ke database. Gas buka index.php sekarang!";
