<?php
    $obj=new class(10){
        private $x;

        function __construct($x){
            $this->x=$x;
        }

        function add($y){
            return $this->x+$y;
        }

        function sub($y){
            return $this->x-$y;
        }
    };
$result = $obj->add(20);
echo "addition : $result<br>";
$result = $obj->sub(5);
echo "Subtraction : $result<br>";


?>