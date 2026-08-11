<?php
require 'config.php';
require 'includes/functions.php';

$no = isset($_GET['no']) ? (int)$_GET['no'] : 1;

if ($no < 1 || $no > 52) {
    $_SESSION['flash'] = "Minggu gak valid, cuma ada minggu 1-52 ya.";
    header('Location: index.php');
    exit;
}

// Kalau minggu ini masih terkunci, tendang balik ke index
if (!isWeekUnlocked($pdo, $no)) {
    $_SESSION['flash'] = "Eits, Minggu $no masih terkunci! Selesaiin dulu minggu sebelumnya sampai 100%.";
    header('Location: index.php');
    exit;
}

$week = getWeek($pdo, $no);
$tasks = getTasks($pdo, $no);
$totalTasks = count($tasks);
$checkedTasks = count(array_filter($tasks, fn($t) => $t['is_checked'] == 1));
$isComplete = $totalTasks > 0 && $checkedTasks == $totalTasks;
$percent = $totalTasks > 0 ? round(($checkedTasks / $totalTasks) * 100) : 0;

require 'includes/header.php';
?>

<a href="index.php" class="back-link">&larr; Balik ke semua minggu</a>

<div class="week-detail">
    <span class="month-tag">Bulan <?= $week['month_number'] ?></span>
    <h2>Minggu <?= $week['week_number'] ?> — <?= htmlspecialchars($week['title']) ?></h2>
    <p class="desc"><?= nl2br(htmlspecialchars($week['description'])) ?></p>

    <?php if ($isComplete): ?>
        <div class="complete-banner">
            🎉 Mantap, Minggu <?= $no ?> udah kelar 100%!
            <?php if ($no < 52): ?>
                Lanjut ke minggu berikutnya, gas!
            <?php else: ?>
                LO UDAH NYELESEIN SELURUH CHALLENGE 52! Legend banget 🔥
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="progress-bar-wrap">
        <div class="progress-bar-fill" style="width: <?= $percent ?>%;"></div>
    </div>
    <p style="font-size:0.8rem; color:var(--text-dim); margin-top:-14px; margin-bottom:20px;">
        <?= $checkedTasks ?>/<?= $totalTasks ?> checklist selesai
    </p>

    <form action="update.php" method="POST">
        <input type="hidden" name="week_number" value="<?= $no ?>">
        <div class="checklist">
            <?php foreach ($tasks as $t): ?>
                <label>
                    <input type="checkbox" name="task_<?= $t['id'] ?>" <?= $t['is_checked'] ? 'checked' : '' ?>>
                    <span><?= htmlspecialchars($t['task_text']) ?></span>
                </label>
            <?php endforeach; ?>
        </div>
        <button type="submit" class="btn">Simpan Progress</button>
    </form>

    <?php if ($isComplete && $no < 52): ?>
        <div style="margin-top:16px;">
            <a href="minggu.php?no=<?= $no + 1 ?>" class="btn btn-secondary">Lanjut ke Minggu <?= $no + 1 ?> &rarr;</a>
        </div>
    <?php endif; ?>
</div>

<?php require 'includes/footer.php'; ?>
