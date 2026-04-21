<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Variable in Php</title>
</head>
<body>
    <h2>Varibale in PHP</h2>
    <?php
     $name="Gopi";
    ?>
    <h2>Welcome to <?php $name; ?>'s Blog!</h2>
    <?php
    //Destroying Variables

    //unset($name);


    //all varibale type using method - $
    $name="Gopi";
    $age=20;
    $percentage=90.5;

    //display variable type
    var_dump($name);
    var_dump($age);
    var_dump($percentage);
    ?>
</body>
</html>