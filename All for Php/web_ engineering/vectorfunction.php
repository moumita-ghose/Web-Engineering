<?php
function check($age){
     if($age<18){
            // echo"<h2>$age[$i] : not eligible<br></h2>";
            return 1;
        }else if($age[$i]>=18 && $age[$i]<=60){
            // echo"<h2>$age[$i]/: Eligible<br><h2>";
            return 2;
        }else{
            // echo"<h2>$age[$i] : Eligible for online voting<br><h2>";
            return 3;
        }
}


   
    $age=array(12,4,18,20,33,69);
    $len=count($age);
    for($i=0;$i<$len;$i++){
        if(check($age[$i]==1)){
            echo"<h2>$age[$i] : not eligible<br></h2>";
        }else if($age[$i]==2){
            echo"<h2>$age[$i]: Eligible<br><h2>";
        }else{
            echo"<h2>$age[$i] : Eligible for online voting<br><h2>";
        }
    }
    
   
?>
