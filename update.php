<?php
require 'config.php';
require 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$weekNumber = (int)($_POST['week_number'] ?? 0);
$tasks = getTasks($pdo, $weekNumber);

$stmtUpdate = $pdo->prepare("UPDATE tasks SET is_checked = ? WHERE id = ?");

foreach ($tasks as $t) {
    $isChecked = isset($_POST['task_' . $t['id']]) ? 1 : 0;
    $stmtUpdate->execute([$isChecked, $t['id']]);
}

$_SESSION['flash'] = "Progress Minggu $weekNumber udah disimpen!";
header('Location: minggu.php?no=' . $weekNumber);
exit;
