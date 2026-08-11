<?php
require 'config.php';
require 'includes/functions.php';

$weeks = getAllWeeks($pdo);

require 'includes/header.php';
?>

<p style="color:var(--text-dim); font-size:0.88rem; margin-bottom:18px;">
    Klik minggu yang udah kebuka buat mulai checklist. Minggu selanjutnya baru kebuka
    kalau minggu sekarang udah 100% keceklis semua. Gaskeun! 🚀
</p>

<div class="week-grid">
<?php foreach ($weeks as $w):
    $no = $w['week_number'];
    $done = isWeekComplete($pdo, $no);
    $unlocked = isWeekUnlocked($pdo, $no);

    $class = 'week-card';
    if ($done) $class .= ' done';
    elseif (!$unlocked) $class .= ' locked';
?>
    <a href="minggu.php?no=<?= $no ?>" class="<?= $class ?>">
        <div class="num">Minggu <?= $no ?></div>
        <span class="title"><?= htmlspecialchars($w['title']) ?></span>
    </a>
<?php endforeach; ?>
</div>

<?php require 'includes/footer.php'; ?>
