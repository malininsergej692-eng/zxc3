<?php
$matrix = [
    [3, 7, 2],
    [10, 5, 8],
    [6, 1, 9]
];
$max = $matrix[0][0];
foreach ($matrix as $row) {  
    foreach ($row as $value) {

        
        if ($value > $max) {
            $max = $value; 
        }
    }
}

echo "Максимальный элемент матрицы: " . $max;