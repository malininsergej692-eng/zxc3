<?php
$array = [1, 2, 3, 4, 5];
$last = $array[count($array) - 1];
for ($i = count($array) - 1; $i > 0; $i--) {
    $array[$i] = $array[$i - 1];
}
$array[0] = $last;
print_r($array);