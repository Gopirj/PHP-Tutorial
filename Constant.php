<?php
/*
 this varible method but one time store a value is not changed
 
 using keyword - define (variable name -(call to this name)  , statement)
*/

//  define("GREETING","Welcome to php program");
//  echo GREETING;
// echo "<br>";
//<------------------another method---------------------->
define("GREETING","Welcome to php program");
function myTest(){
    echo GREETING;
}
myTest();
echo "<br>";


//Array Constant
define("cars",["alfa romeo","bmw","toyota"]);
echo cars[0];

?>