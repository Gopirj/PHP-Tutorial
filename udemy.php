<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <p>Client side and server side script</p>
    <script>
        document.write("Client data :"+Date()+"</br>");
    </script>
   <?php
    // date_default_timezone_set("Asia/Calcutta");
    // echo "server date is " .date("Y-M-D");
    // echo " the time is" .date("h:i:sa");


    // echo "Enter length:";
    // fscanf(STDIN,"%d",$a);
    // echo "Enter breadth: ";
    // fscanf(STDIN,"%d",$b);
    // $c=$a+$b;
    // fprintf(STDOUT,"AREA:%d",$c);


    //function Calling
    /*function swap(&$a,&$b){
        $t=$a;
        $a=$b;
        $b=$t;
    }
    $a=10;$b=20;
    echo "befor swap a=$a, b=$b";
    swap($a,$b);
    echo "After swap a=$a, b=$b";
    */



    /*function average(){
        $args=func_get_args();
        print_r($args);echo "<br>";
        $sum=0;
        $count=func_num_args();
        for($i=0;$i<func_num_args();$i++){
            $sum+$args[$i];
        }
        $avg=$sum/$count;
        echo "Average=$avg";
    }
    average(10,20,30,40,50);
    

    //---------------------------return type-----------------------------------
    function average(){
        $args=func_get_args();
        print_r($args);echo "<br>";
        $sum=0;
        $count=func_num_args();
        for($i=0;$i<func_num_args();$i++){
            $sum+$args[$i];
        }
        $avg=$sum/$count;
        return $avg;
    }
    $avg=average(10,20,30,40,50);
    echo "average=$avg";
    */
    //break statement
    // $y=0;
    // while($y<10){
    //     $y++;
    //     $x=rand(1,10);  //random number
    //     echo $x."<br>";
    //     if($x==5)
    //     break;
    // }


    $x=0;
    while($x!=5){
        $x=rand(1,10);
        echo "number:$x<br>";
    }

   ?>
</body>
</html>