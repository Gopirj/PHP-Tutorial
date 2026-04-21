<?php
/* 
 Variable Scope -3types
    1. Global Scope
    2.Local Scope
    3.Static 
*/

//1.Global Scope

/*
$x=5;  //Global scope

function myTest(){
    //using x inside this function will generate an error
    echo "<p>Variable x inside function is : $x</p>";
}
myTest();

echo "<p>Variable x inside function is : $x</p>";

*/

//Local Scope

/*
function myTest(){
    $x=5; 
    //using x inside this function will generate an error
    echo "<p>Variable x inside function is : $x</p>";
}
myTest();

echo "<p>Variable x inside function is : $x</p>";

*/

//Local Scope a values is access to global declaration method

/*
$x=5;
$y=10;

function myTests(){
    global $x,$y;
    //$GLOBALS['y']=$GLOBALS['x']+$GLOBALS['y']; //anther wave declaration method
    $y=$x+$y;
}
myTests();
echo $y; //Output 15

*/
//Static Method
function myTest(){
    static $x=0; //static - this reminder values in starting and increase
    echo $x;
    $x++;
    echo $x;
}
myTest();
myTest();
myTest();


?>