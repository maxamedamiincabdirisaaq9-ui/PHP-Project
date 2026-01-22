<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Name: Khalid Yusuf Ahmed
        Id:C1220111
        Class:CA222
    </title>
    <style>
        /*  first row and first column get  background */
        table.color-table {
            border-collapse: collapse;
        }
        table.color-table th, table.color-table td {
            border: 1px solid #444;
            padding: 8px 12px;
        }
        /* First row (header cells) */
        table.color-table tr:first-child th,
        table.color-table tr:first-child td {
            background: #b5b3b3ff;
        }
        /* First column row headers  */
        table.color-table th:first-child,
        table.color-table td:first-child {
            background: #b5b3b3ff; 
        }
    </style>
</head>
<body>

<?php


//  Question 1 
// Convert binary to decimal, octal, hexadecimal 
echo "<h3>Question 1: Binary Conversion</h3>";

function binaryToDecimal($binary) {
    $decimal = 0;
    $length = strlen($binary);
    for ($i = 0; $i < $length; $i++) {
        $bit = $binary[$length - $i - 1];
        if ($bit == '1') {
            $decimal += pow(2, $i);
        }
    }
    return $decimal;
}

function decimalToBase($decimal, $base) {
    $digits = "0123456789ABCDEF";
    $result = "";
    while ($decimal > 0) {
        $remainder = $decimal % $base;
        $result = $digits[$remainder] . $result;
        $decimal = intdiv($decimal, $base);
    }
    return $result == "" ? "0" : $result;
}

$binary = "1101"; // Example: 13
$decimal = binaryToDecimal($binary);
echo "Binary: $binary<br>";
echo "Decimal: $decimal<br>";
echo "Octal: " . decimalToBase($decimal, 8) . "<br>";
echo "Hexadecimal: " . decimalToBase($decimal, 16) . "<br><hr>";



//  Question 2 
// Array operations (odd/even/total/min/max)
echo "<h3>Question 2: Array Operations</h3>";
// 1) Declare and initialize the array
$numbers = [5, -7, 12, 10, -7, 11, -6, 12, 1, -7, 2, 9];

// 2) Print all elements
echo "<h3>Array Elements:</h3>";
foreach ($numbers as $num) {
    echo $num . " ";
}

echo "<br><br>";

// Initialize variables for calculations
$oddTotal = 0;
$evenTotal = 0;
$totalSum = 0;

// 3), 4), 5) Calculate odd, even, and total sums
foreach ($numbers as $n) {
    $totalSum += $n;

    if ($n % 2 == 0) {
        $evenTotal += $n;
    } else {
        $oddTotal += $n;
    }
}

echo "Total of odd elements: $oddTotal<br>";
echo "Total of even elements: $evenTotal<br>";
echo "Total of all elements: $totalSum<br><br>";

// 6) Find minimum element and its positions
$min = $numbers[0];
$max = $numbers[0];

for ($i = 1; $i < count($numbers); $i++) {
    if ($numbers[$i] < $min) {
        $min = $numbers[$i];
    }
    if ($numbers[$i] > $max) {
        $max = $numbers[$i];
    }
}

$minPositions = [];
$maxPositions = [];

for ($i = 0; $i < count($numbers); $i++) {
    if ($numbers[$i] == $min) {
        $minPositions[] = $i;
    }
    if ($numbers[$i] == $max) {
        $maxPositions[] = $i;
    }
}

echo "Minimum element: $min<br>";
echo "Positions of minimum element: " . implode(", ", $minPositions) . "<br><br>";

echo "Maximum element: $max<br>";
echo "Positions of maximum element: " . implode(", ", $maxPositions) . "<br>";




//  Question 3 
// Two-dimensional associative array 
echo "<h3>Question 3: Two-Dimensional Associative Array</h3>";

$colors = [
    "Light" => ["Red" => "Light Red", "Green" => "Light Green", "Blue" => "Light Blue"],
    "Normal" => ["Red" => "Normal Red", "Green" => "Normal Green", "Blue" => "Normal Blue"],
    "Dark" => ["Red" => "Dark Red", "Green" => "Dark Green", "Blue" => "Dark Blue"]
];

echo "<table class='color-table' border='1' cellpadding='8' cellspacing='0'>";
echo "<tr><th></th><th>Red</th><th>Green</th><th>Blue</th></tr>";

foreach ($colors as $rowName => $rowValues) {
    echo "<tr><th>$rowName</th>";
    foreach ($rowValues as $colName => $value) {
        echo "<td>$value</td>";
    }
    echo "</tr>";
}
echo "</table>";


?>
    
</body>
</html>