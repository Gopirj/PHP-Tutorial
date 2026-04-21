<?php
if(!file_exists("test.txt")){
    die("File not found");
}
else{
    $file=fopen("test.txt","r"); // file open and after "r"-mean reading a file
    print "Opened file successfully";
}
fclose($file);



?>