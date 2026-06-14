<?php

$nilai = "72 65 73 78 75 74 90 81 87 65 55 69 72 78 79 91 100 40 67 77 86";
$nilaiArray = explode(" ", $nilai);
$total = array_sum($nilaiArray);
$rata = $total / count($nilaiArray);
print_r("Nilai Array: " . implode(", ", $nilaiArray) . "\n");
echo "<pre>";
print_r("Rata-rata Nilai: " . $rata . "\n");
echo "<pre>";
print_r("Total Nilai: " . $total . "\n");
echo "<pre>";
print_r("Nilai Tertinggi: " . $nilaiArray[count($nilaiArray) - 1] . "\n");
echo "<pre>";
print_r("Nilai Terendah: " . $nilaiArray[0] . "\n");
echo "<pre>";
