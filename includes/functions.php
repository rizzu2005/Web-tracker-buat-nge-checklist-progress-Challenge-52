<?php
// =========================================
// KUMPULAN FUNGSI HELPER - gampang diedit kalau mau nambah logic baru
// =========================================

// Ambil semua data minggu, urut dari 1-52
function getAllWeeks($pdo) {
    return $pdo->query("SELECT * FROM weeks ORDER BY week_number ASC")->fetchAll(PDO::FETCH_ASSOC);
}

// Ambil data 1 minggu spesifik
function getWeek($pdo, $weekNumber) {
    $stmt = $pdo->prepare("SELECT * FROM weeks WHERE week_number = ?");
    $stmt->execute([$weekNumber]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Ambil semua checklist task punya 1 minggu
function getTasks($pdo, $weekNumber) {
    $stmt = $pdo->prepare("SELECT * FROM tasks WHERE week_number = ? ORDER BY id ASC");
    $stmt->execute([$weekNumber]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Cek apakah minggu ini udah semua checklist-nya keceklis
function isWeekComplete($pdo, $weekNumber) {
    $stmt = $pdo->prepare("SELECT COUNT(*) as total, SUM(is_checked) as checked FROM tasks WHERE week_number = ?");
    $stmt->execute([$weekNumber]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row['total'] == 0) return false;
    return $row['checked'] == $row['total'];
}

// Cek apakah minggu ini boleh dibuka (minggu 1 selalu boleh,
// minggu selanjutnya cuma boleh kalau minggu sebelumnya udah komplit)
function isWeekUnlocked($pdo, $weekNumber) {
    if ($weekNumber == 1) return true;
    if ($weekNumber < 1 || $weekNumber > 52) return false;
    return isWeekComplete($pdo, $weekNumber - 1);
}

// Hitung berapa banyak minggu yang udah beres, buat progress bar total
function getTotalProgress($pdo) {
    $completed = 0;
    for ($i = 1; $i <= 52; $i++) {
        if (isWeekComplete($pdo, $i)) $completed++;
    }
    return $completed;
}
