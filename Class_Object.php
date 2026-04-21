<?php
class Book{
    //Member variable
    var $title;
    var $price;
    //Member Function
    function __construct($par1,$par2){
        $this->title = $par1;
        $this->price = $par2;
    }
    function setPrice($par){
        $this->price=$par;
    }
    function getPrice(){
       return $this->price;
    }
    function setTitle($par){
        $this->title=$par;
    }
    function getTitle(){
        return $this->title;
    }
    function getDetails(){
        echo "Title : $this->title, price : $this->price <br>";
    }
}
$physics = new Book("High School Physics",10);
$maths = new Book("Algebra",15);
$chemistry = new Book("Advanced Chemistry",7);
$physics->getDetails();
$maths->getDetails();
$chemistry->getDetails();
echo "Physics prices changed <br>";
$physics->setPrice(25);
$physics->getDetails();
echo "Maths Title changed <br>";
$maths->setTitle("Modern Algebra");
$maths->getDetails();
$ttl=$physics->getPrice()+ $chemistry->getPrice()+$maths->getPrice();
echo "Total Cost = $ttl";
?>