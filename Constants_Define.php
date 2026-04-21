<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Constants</title>
</head>
<body>
    <?php
    //basic declaration method
    $program="PHP";
    echo "Welcome to ".$program;
    echo "<br>";
    
    //using define method
    define("program","PHP");
    define("Version","8.2");
    define("Names",["Gopi","hari","raj"]);

    echo "Welcome to ".program." Version (".Version.")";
    echo"<br> Names: ".Names[0];
   
    ?>
</body>
</html>