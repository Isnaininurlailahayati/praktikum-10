<?php
$jam = $_POST['jam'];
$upah_normal = 2000;
$upah_lembur = 3000;

if ($jam <= 48) {
    $total = $jam * $upah_normal;
} else {
    $lembur = $jam - 48;
    $total = (48 * $upah_normal) + ($lembur * $upah_lembur);
}

echo "<p>Total jam kerja: $jam jam</p>";
echo "<p>Total upah yang diterima: Rp " . number_format($total, 0, ',', '.') . "</p>";
?>