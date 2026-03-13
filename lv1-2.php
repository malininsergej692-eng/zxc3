<?php
$number = 123321; 

$a = intdiv($number, 100000);          
$b = intdiv($number % 100000, 10000);  
$c = intdiv($number % 10000, 1000);   

$d = intdiv($number % 1000, 100);       
$e = intdiv($number % 100, 10);      
$f = $number % 10;                      

$sum1 = $a + $b + $c;
$sum2 = $d + $e + $f;

echo ($sum1 === $sum2) ? "Суммы равны" : "Суммы не равны";
