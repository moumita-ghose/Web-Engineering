<?php
    echo"Hello world!";
    echo "<p>hello</p>hi<br>";
    $num=10;
    $num1=20;
    $num2=20.78;
    $num3=$num1+$num2;
    echo"num=$num <br> num3 = $num3";
    // echo"my name".$num."weight:"$num3;
    //array
    $age=array(12,4,18,20,33,69);
    $len=count($age);
    for($i=0;$i<$len;$i++){
        if($age[$i]<18){
            echo"<h2>$age[$i] : not eligible<br></h2>";
        }else if($age[$i]>=18 && $age[$i]<=60){
            echo"<h2>$age[$i]: Eligible<br><h2>";
        }else{
            echo"<h2>$age[$i] : Eligible for online voting<br><h2>";
        }
    }
    
    $voter2=array("name"=>"c","age"=>22);
  
    foreach($voter2 as $k=>$val){
        echo"$k : $val<br>";
    }
    $voter=array(array("name"=>"ABC","age"=>37),
                array("name"=>"B","age"=>55));
    foreach($voter as $k){
        echo"$k<br>";
    }
    foreach($voter as $k => $val){
        echo "Name: " . $val["name"] . " | Age: " . $val["age"] . "<br>";
    }
    
    // $voters[
    //     ["name" =>"alice" ,"age"=>20],
    //     ["name" =>"brad" ,"age"=>26],
    //     ["name" =>"polycarp" ,"age"=>20],
    // ];
    // foreach($voters as$voter){
    //     $agee=$voter["age"];
    //     echo"$agee";
    //     // echo"$voter["age"]<br>";
    // }
?>
