<?php
    $ar=[
        ["name"=>"alice","id"=>"22222222222222"],
        ["name"=>"bob","id"=>"111111111111111"],
    ];

    function pp($s){
        $sz=strlen($s);  
        if($sz<=4){
            echo"invalid NID";
        }else{
            echo $s[0].$s[1];
            for($i=1;$i<=$sz-4;$i++){
                echo"*";
            }
            echo $s[$sz-2].$s[$sz-1];
        }
        

        // return $sz;      
    }
    echo pp("aabb");
?>