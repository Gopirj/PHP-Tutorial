<?php
echo strlen("Hello world!");  //output 12
echo "<br>";
echo str_word_count("Hello World!");//output 2
echo "<br>";
echo strrev("Hello World!"); // output !ldroW olleH
echo "<br>";
echo strpos("Hello World!","World");//output 6-mean your find letter start index value print
        //   statement  ,    finding value

    echo "<br>";
echo str_replace("world","Dolly","Hello world!"); //output Hello Dolly!
              // changeing value , replace value , statement

    echo "<br>";

echo(pi()); //returns 3.1415926535898
echo "<br>";

echo(min(1,2,3,4,5));//return 1- minimum value
echo "<br>";
echo(max(1,2,3,4,5));//return 5- maximum value
echo "<br>";

echo (abs(-6.7)); //return 6.7 - negative value change in positive value
echo "<br>";

echo(round(2.60));//return 3 - round of value
echo "<br>";
echo(round(1.43));
echo "<br>";

echo(rand()); // genrated a random values
echo "<br>";
echo(rand(0,5)) // length of starting value to end value
?>