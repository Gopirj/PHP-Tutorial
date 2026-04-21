<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Type Method</title>
</head>
<body>
    <?php
    //Boolean
    $is_married =true;
    var_dump($is_married);
    echo"<br>";
    //Integer
    $age = 20;
    var_dump($age);
    echo"<br>";
    //Floating point
    $temp=98.54;
    var_dump($temp);
    echo"<br>";
    //string
    $name = "gopi";
    var_dump($name);
    echo"<br>";
    //null
    $data = null;
    var_dump($data);
    echo"<br>";

    //8,specified as octal value
    $a=010;
    var_dump($a);
    echo"<br>";

    //1500, specified as hexadecimal value
    $b = 0x5dc;
    var_dump($b);
    echo"<br>";

    //690, in scientific notation
    $c = 6.9E+2;
    var_dump($c);
    echo"<br>";

    //integer max range
    echo"<br>";
    echo"Integer Max value :".PHP_INT_MAX;
    echo"<br>";

    //floating-point convert integer
    echo $speed = 509.190;
    echo"<br>";
    echo $newSpeed = (Integer) $speed;
    echo"<br>";

    //find the string are not
    $data="hello";
    echo "is String :".is_string($data);
/*

this all methods in what type values find him
    is.bool()
    is_numeric()
    is_int()
    is_float()
    is_string()
    is_null()
    is_array()
    is_object()
*/

//this what type variable
$data = false;
echo"<br>";
echo gettype($data);
echo"<br>";

//array method
$cars =array("volvo","bmw","toyota");
var_dump($cars);


    ?>
</body>
</html>