<?php
/*
1. Arithmetic Operators
2. Comparison Operators
3. Logical Operators
4. Error Control Operators
5. Execution Operators
6. Incrementing/Decrementing Operators
7. String Operators
8. Array Operators
9. Bitwise Operators
10. Assignment Operators
    1.Arithmetic Assignment Operators
    2.Bitwise Assignment Operators
    3.Other Assignment Operators
11. Type Operators
*/

//1. Arithmetic Operators
echo "<h2>Arithmetic Operators</h2>";
//Identity
$a = "10";
echo "<br>" . gettype($a);
// + operator convert string to integer
$a += "10";
echo "<br>" . gettype($a);

//Nagation
$a = 40;
echo "<br> A value : " . $a;
echo "<br> A value : " . -$a;

//Addition,Subtraction, Multiplication, Division, Madulo
$a = 10;
$b = 20;
echo "<br> Total : " . $a + $b;
echo "<br> Total : " . $a - $b;
echo "<br> Total : " . $a * $b;
echo "<br> Total : " . $a / $b;
echo "<br> Total : " . $a % $b;

//Exponentiation
$base = 2;
$power = 3;
echo "<br> Exponentiation : " . $base ** $power;  //2*2*2=8

echo "<br>";
 
//---------------------------------------------------------------------------------------

//2. Comparison Operators
echo "<br> <h2>Comparison Operators</h2>";

//Equal
$a = 45;
$b = "45";
var_dump($a == $b); //check only value equal or not
echo "<br>";

//Identical(means check a data type same)
$a = 45;
$b = "45";
var_dump($a === $b); // check to values and data type equal or not
echo "<br>";


//Not equal
$a = 45;
$b = 45;
var_dump($a != $b); // check values  only
//var_dump($a<>$b);
echo "<br>";

//Not identical 
$a = 45;
$b = "45";
var_dump($a !== $b); // check data type and values
echo "<br>";

//less than , greater than 
echo "<u>less than</u>";
echo "<br>";
$a = 45;
$b = 45;
var_dump($a < $b);
echo "<br>";
var_dump($a <= $b);
echo "<br>";
var_dump($a <= $b);

echo "<br> <u>Greater than</u>";
echo "<br>";
$age = 15;
var_dump($age > 18);
echo "<br>";
var_dump($age >= 18);
echo "<br>";
echo "<br>";

//-----------------------------------------------------------------------------------------------

//Spaceship Operator(<=> -1 0 1)

//this check a and b a>b , a<b , a=b in process 

$a = 5; 
$b = 25;
var_dump($a <=> $b); //a > b =-1, a < b = 1, a = b = 0

//-----------------------------------------------------------------------------------------------

//3. Logical Operators
echo "<br> <h2>Logical Operators</h2>";

$eng = 25;
$mat = 32;
$sci = 35;
// and or 
var_dump($eng >= 35 and $mat >= 35 and $sci >= 35);
echo "<br>";
var_dump($eng >= 35 or $mat >= 35 or $sci >= 35);
echo "<br>";
//&& ||
var_dump($eng >= 35 && $mat >= 35 && $sci >= 35);
echo "<br>";
var_dump($eng >= 35 || $mat >= 35 || $sci >= 35);
echo "<br>";

//xor
echo "<u>Xor</u>";
echo "<br>";
$a = true;
$b = false;
var_dump($a xor $b); //value is same-false, not same - true

//----------------------------------------------------------------------------------
//4. Error Control Operators

echo "<br> <h2>Error Control Operators</h2>";
//$a=10;
$b = 20;
$c = $a + $b;
echo "Total : $c"; // this not spport new version

//------------------------------------------------------------------------------------

//5. Execution Operators

echo "<br> <h2>Execution Operators</h2>";
echo "<pre>";
echo `dir *.php`; // show particular folder all files 
echo "<br>";

//----------------------------------------------------------------------------------------

//6. Incrementing/Decrementing Operators
/*
$a++   Post increment
$a--   post decrement

++$a   Pre increment
--$a   Pre decrement
*/
echo "<br> <h2>Incrementing/Decrementing Operators</h2> ";
$a=10;
$a++;
echo $a. "<br>";
$a--;
echo $a. "<br>";
echo "<hr>";

$char = "a"; //  a=67, take a aceii value and increate value after print next values 
echo $char . "<br>";
echo ++$char. "<br>"; // a=68
echo "<hr>";

$roll ="A0";
echo ++$roll. "<br>";
echo ++$roll. "<br>";//not using decrement only increment

//---------------------------------------------------------------------------------------

//7. String Operators
echo "<br> <h2>String Operators</h2> ";
/*
    concatenation operator('.')
    concatenating assignment operator('.=')
*/
$a="Hello";
$b=$a."world";
echo "<br>";
echo $b. "<br>";
$a.="World";//$a=$a."World"
echo $a;

//------------------------------------------------------------------------------------------

//8. Assignment Operators
echo "<h2>Assignment Operators</h2> ";

$a=10;
echo $a;
echo "<br>";
$a+=1;
echo $a;
echo "<br>";
$b=4;
echo $b;
echo "<br>";
$b+=$a;
echo $b;
echo "<br>";

//-----------------------------------------------------------------------------------------

//9.  Conditional Assignment Operators
echo "<h2>Conditional Assignment Operators</h2> ";
//if empty($user)=true, not store a value    
echo $status = (empty($user))?"anonymous":"Logged in";
echo "<br>";

$user = "gopi";
echo $status = (empty($user))?"anonymous":"Logged in";
echo "<br><br>";

//--------------------------------------------------------------------------------------------

//Null colasion operator  

//this operator to assign a variable and value is not there output is anonymous
echo $user=$color ??"anonymous";
echo "<br>";

//same consapte in declare a variable in color is print a value
$color = "blue";
echo $user=$color ??"anonymous";
echo "<br>";

//---------------------------------------------------------------------------------------------

//{} curly bracats
echo "<h2>Curly bracats</h2> ";
$word ="Gopi";
echo "<p>Welcome to </p>";
echo "<p>Welcome to ".$word."</p>";
//another wave
echo "<p>Welocme to {$word}</p>"; 

//-----------------------------------------------------------------------------------------

//Outputs: Joes once said : "I'll be back";

//single notatio n method
echo '<p>Joes once said: "I\'ll be back"</p>';
//double notation method
echo "<p>Gopi once said: \"I'll be back\"</p>";

//-----------------------------------------------------------------------------------------

//Output: Variables $a=25 $b=35

// already stored value join together printed so,not using "double notation"
echo "<p>Variables $a=25 $b=35</p>"; 

//this type of method in using single notation
echo '<p>Variables $a=25 $b=35</p>'; 

$a=50;

echo "<p>Value in $a </p>"; 

//------------------------------------------------------------------------------------------

//Output: value is 5s
//echo "<p>Value in $as</p>"; //this not working
echo "<p>Value in {$a}s</p>"; //identify the variable are string
echo"<br>";
//--------------------------------------------------------------------------------------------

//Array Operators
echo "<h2>Array Operators</h2> ";
echo"<br>";
$x=array("a"=>"red","b"=>"green");
$y=array("c"=>"blue","d"=>"yellow");
print_r($x+$y);
echo"<br>";
var_dump($x===$y);
echo"<br>";
var_dump($x!=$y);
echo "<br>";
//using array insert for {}
$person =["name"=>"alice"];
echo "<p>{$person['name']}</p>"; //join to print name value printed