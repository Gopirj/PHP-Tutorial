<?php
$bytes=random_bytes(5); // only 5 values print
echo $bytes . "<br>";
print(bin2hex($bytes)) . "<br>";
$int = random_int(100, 999);
echo "random integer = $int";

?>