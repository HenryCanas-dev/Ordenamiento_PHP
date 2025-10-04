<?php
// =======================================
// Algoritmos de Ordenamiento en PHP - Kodigo
// =======================================

// ---------- 1. Bubble Sort (descendente) ----------
function bubbleSortDesc($array) {
    $n = count($array);
    for ($i = 0; $i < $n-1; $i++) {
        for ($j = 0; $j < $n-$i-1; $j++) {
            if ($array[$j] < $array[$j+1]) {
                $temp = $array[$j];
                $array[$j] = $array[$j+1];
                $array[$j+1] = $temp;
            }
        }
    }
    return $array;
}

// ---------- 2. Merge Sort (alfabético) ----------
function mergeSort($array) {
    if (count($array) <= 1) {
        return $array;
    }
    $middle = floor(count($array) / 2);
    $left = array_slice($array, 0, $middle);
    $right = array_slice($array, $middle);

    $left = mergeSort($left);
    $right = mergeSort($right);

    return merge($left, $right);
}

function merge($left, $right) {
    $result = [];
    $i = 0; $j = 0;

    while ($i < count($left) && $j < count($right)) {
        if (strcasecmp($left[$i], $right[$j]) <= 0) {
            $result[] = $left[$i];
            $i++;
        } else {
            $result[] = $right[$j];
            $j++;
        }
    }
    while ($i < count($left)) {
        $result[] = $left[$i];
        $i++;
    }
    while ($j < count($right)) {
        $result[] = $right[$j];
        $j++;
    }
    return $result;
}

// ---------- 3. Insertion Sort (alfabético) ----------
function insertionSort($array) {
    $n = count($array);
    for ($i = 1; $i < $n; $i++) {
        $key = $array[$i];
        $j = $i - 1;
        while ($j >= 0 && strcasecmp($array[$j], $key) > 0) {
            $array[$j + 1] = $array[$j];
            $j--;
        }
        $array[$j + 1] = $key;
    }
    return $array;
}

// =======================================
// PRUEBAS
// =======================================
$nums = [6, -2, 50, 1, 15, -10, 0];
$words = ["CSS", "HTML", "Java", "PHP", "Bootstrap", "SQL"];
$names = ["Carlos", "Aria", "Dario", "Hailey", "Mike"];
$sortedNums = bubbleSortDesc($nums);
$sortedWords = mergeSort($words);
$sortedNames = insertionSort($names);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Algoritmos de Ordenamiento en PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #3a0ca3, #7209b7, #f72585);
            color: #f1f1f1;
            text-align: center;
            margin: 0;
            padding: 20px;
        }
        h1 {
            margin-bottom: 30px;
            font-size: 2rem;
            text-shadow: 0 0 10px rgba(255,255,255,0.3);
        }
        .card {
            background: rgba(255,255,255,0.1);
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            padding: 20px;
            margin: 20px auto;
            width: 80%;
            max-width: 600px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 25px rgba(0,0,0,0.3);
        }
        h3 {
            color: #fff;
            margin-bottom: 15px;
        }
        .list {
            background: rgba(0,0,0,0.2);
            padding: 10px;
            border-radius: 10px;
            margin: 10px 0;
            font-size: 1rem;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>
    <h1>Ejercicios de Algoritmos en PHP</h1>

    <div class="card">
        <h3>Bubble Sort (descendente)</h3>
        <div class="list"><strong>Antes:</strong> <?= implode(", ", $nums) ?></div>
        <div class="list"><strong>Después:</strong> <?= implode(", ", $sortedNums) ?></div>
    </div>

    <div class="card">
        <h3>Merge Sort (palabras alfabéticas)</h3>
        <div class="list"><strong>Antes:</strong> <?= implode(", ", $words) ?></div>
        <div class="list"><strong>Después:</strong> <?= implode(", ", $sortedWords) ?></div>
    </div>

    <div class="card">
        <h3>Insertion Sort (nombres alfabéticos)</h3>
        <div class="list"><strong>Antes:</strong> <?= implode(", ", $names) ?></div>
        <div class="list"><strong>Después:</strong> <?= implode(", ", $sortedNames) ?></div>
    </div>
</body>
</html>
