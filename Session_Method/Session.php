<?php
if(isset($_POST['submit'])){
    session_start();
    $_SESSION['name']=$_POST['user'];
    echo "Session variable set <br>";
    echo "<a href='checksession.php'><b>read session variable</b></a>";
    exit();
}




?>


<html>
    <body>
        <form action="<?php $PHP_SELF ?>" method="POST">
            Name : <input type="text" name="user">
            Age : <input type="text" name="age">
            <input type="submit" name="submit">
        </form>
    </body>
</html>