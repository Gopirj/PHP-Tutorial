 <?php
declare(strict__types = 1);
 echo "scalar type declaration <br>";
 function average(int $x, int $y): int{
    $value = ($x+$y)/2;
    return $value;
 }
 $avg= average( 10,20);
 //-------------(or)----------------
 //$avg= average( 10,'20'); 
 echo "Average :$avg";
 
 
 
 
 
 
 
 ?>