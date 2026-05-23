<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        function myMessage(){
            echo"This is a function call<br>";
        }

        $name="Moumita Ghose";
        $age=22;
        $weight=56.74;
        $color="red";
        echo"my Name : ".$name."<br> My age : ".$age."<br>My weight: ". $weight . 
        "<br>My Favourite color: ". $color. "<br>";
        // $x=5;
        // var_dump($x);
       $st = $name." ". $color;
       echo"$st"."<br>";
       echo strtoupper($st)."<br>";
       echo strlen($st);
       echo str_replace("Ghose" , "MOMO" , $st);
       echo"<br> this<br> is";

       //type casting 
       $a=20.45;
       $a=(int)$a;
       echo"<br>". $a."<br>";
       
       //conditional statement
       if($a>13){
         echo"it is cold !<br>";
       }else if($a<20 && $a>18){
        echo"It is normal<br>";
       }else{
        echo"Too hot";
       }

       /*while loops ___________ */
       $i=0;
       while($i <= 6){
            echo$i." ";
            $i++;
       }
       echo"<br>do  While : ";
       $i=0;
       do{
            echo$i." ";
            $i++;
       }while($i<=6);

       echo"<br> for loop : ";
       for($i=0;$i<=6;$i++){
        echo $i. " ";
       }
       echo"<br>";

       $colors=array("red","green","blue","yellow");
       echo"for each: ";
       foreach($colors as $x){
        echo$x ." , ";
       }

       $ar1 = array(1,2,3,4,5,6);
       foreach($ar1 as $x){
        echo$x ." ";
       }
       echo"<br>";


    //    key value;
       $members= array("a"=>"1" ,"b"=>"2","c"=>"3","d"=>"4","e"=>"5");
       foreach($members as $x=>$y){
            echo $x . " => ".$y."<br>";
       }
        myMessage();
        
        //return typr function

        function modulus($a,$b){
            return $a%$b;
        }

        $ar3=array("a"=>"10","b"=>"35","c"=> "40","d"=> "68","e"=> "100","f"=>"110");
        foreach($ar3 as $x=>$y){
            echo modulus(500,$y)." ";
        }

        //associative array
        $arr4 = array(1=>"aa", 2=>"b",3=>"c");
        foreach($arr4 as $x=>$y){
            echo$x." => ".$y." <br>";
        }

        $arr5=array("brand"=>"tesla", "model"=>"t23","year"=>2023);
        foreach($arr5 as $x=>$y){
            echo $x." => ".$y."<br>";
        }
        echo $arr5["year"]."<br>";
    
        //multidimensional array
        $mlar= array(
                array("BMW",22,18),
                array("volvo",15,13),
                array("saab",5,2),
                array("land rover",17,15)
        );
         $rn= count($mlar);
         $cn= count($mlar[0]);
        for($r=0;$r<$rn;$r++){
            for($c=0;$c<$cn;$c++){
                echo $mlar[$r][$c]."-> ";
            }
            echo"<br>";
        }

        function check_eligibility($age){
            if($age<18){
                return 1;
            }else if($age>=18 && $age<=60){
                return 1;
            }else{
                return 2;
            }
        }


       ?>
       <table>
            <tr>
                <th>Name</th>
                <th>Age</th>
                <th>Eligibility</th>
            </tr>
            <tr>
                <td>A</td>
                <td>28</td>
                <td>
                    if(check_eligibility(28)==1){
                        
                    }
                </td>
            </tr>
       </table>
</body>
</html>

