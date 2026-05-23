<?php
    $voter=[
        ["name"=>"alice","age"=>20,"nid"=>"23450987829","city"=>"khulna"],
        ["name"=>"Neon","age"=>10,"nid"=>"23111111529","city"=>"Rajshahi"],
        ["name"=>"Nancy","age"=>78,"nid"=>"23542322229","city"=>"Chattogram"],
        ["name"=>"Monocarp","age"=>38,"nid"=>"23459999929","city"=>"Jessore"],
        ["name"=>"Polycarp","age"=>59,"nid"=>"23777321829","city"=>"Dhaka"],
        ["name"=>"bob","age"=>68,"nid"=>"23001234029","city"=>"khulna"],
        ["name"=>"Fedrick","age"=>72,"nid"=>"23230900129","city"=>"Pabna"],
        ["name"=>"Srija","age"=>35,"nid"=>"23998788129","city"=>"Cumilla"],
        ["name"=>"Kerl","age"=>12,"nid"=>"23288888829","city"=>"Pabna"],
        ["name"=>"Dyima","age"=>17,"nid"=>"23333333429","city"=>"Dhaka"],
    ];

    function is_eligible($age){
        if($age<18){
            return "Not Eligible";
        }else if($age>=18 && $age<=60){
            return "Eligible";
        }else{
            return"Eligible for Online Vote";
        }
    }

    function show_nid($st){
        $sz=strlen($st);
        if($sz<11){
            return "Invalid NID";
        }else{
            $ans=$st[0].$st[1];
            for($i=1;$i<=($sz-4);$i++){
                $ans=$ans."*";
            }
            $ans=$ans.$st[$sz-2].$st[$sz-1];
            return $ans;
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eligibility of Voters</title>
    <style>
        .a{
            border:2px solid black;
            display:grid;
            grid-template-columns:1fr 1fr 1fr;
            /* grid-template-rows:1fr 1fr 1fr; */
        }
        .b{
            padding-left:30px;
            border:4px solid #caf0f8;
            box-shadow:2px 2px 11px 5px #caf0f8;
            margin:20px;
            background-color:#fefae0;
            border-radius:10px;
            
        }
        div{
            margin:10px;
            border-radius:10px;
        }
        .imgg{
            height:100px;
            width:100px;
            border-radius:50%;
            background-image:url("girl.jpg");
            background-size:contain;
            background-position:center;
        }
    </style>
</head>
<body>
   <div class="a">
        <?php 
            $serial_no=1;
            foreach($voter as $person){ ?>
                <div class="b">
                   
                        <?php echo"<b>Photo:</b>";?>
                        <div class="imgg"></div>
                         <?php      
                        echo "<b><p>Serial:</b>$serial_no </p>";
                        echo "<b><p>"."Name:</b> ".$person["name"]."</p>";
                        echo "<b><p>"."Age:</b>".$person["age"]."</p>";
                        echo "<b><p>"."City:</b>". $person["city"]."</p>";
                        echo "<b><p>"."NID:</b>".htmlspecialchars( show_nid($person["nid"]))."</p>";
                        echo "<b><p>Eligibility:</b>".htmlspecialchars( is_eligible($person["age"]))."</p>";
                        $serial_no++;?>
                </div>
            <?php } ?>
    </div>

</body>
</html>