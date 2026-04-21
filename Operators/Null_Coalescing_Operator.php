<?php

echo "<p>coalesc operator in php 7</p>";
$user = $_GET['user'] ?? 'not passed';
echo "user name $user<br>";
echo "<p>terniary operator result</p>";
$user = isset($_GET['submit']) ? $_GET['user']: 'not passed';
print("user name ".$user);
print("<br>");


?>
<html>
    <body>
        <form action="<?php $PHP_SELF ?>" method="GET">
            Name : <input type="text" name="user">
            <input type="submit" name="submit">
        </form>
</body>
</html>