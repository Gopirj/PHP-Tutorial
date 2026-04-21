<?php
class Car{
    public $color;
    public $model;
    public function __construct($color,$model){
        $this->color = $color;
        $this->model = $model;
    }    
    public function message(){
        return "My Car is a ".$this->color." ".$this->model."!";
    }
}
$mycar = new Car("black","volvo");
echo $mycar -> message();
echo "<br>";
$mycar = new Car("red","toyota");
echo $mycar -> message();
?>