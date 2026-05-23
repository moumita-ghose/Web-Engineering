<?php
    function check_eligible_or_not($age)
    {
        if($age<18){
            echo"Not Eligible";
        }else if($age>=18 && $age<=60){
            echo"Eligble";
        }else{
            echo"Eligible for Online voting";
        }
    }

    function show_nid($s){
        $sz=strlen($s);
        if($sz!=14){
            echo"Invalid NID NUmber";
        }else{
            echo $s[0].$s[1];
            for($i=1;$i<=($sz-4);$i++){
                echo"*";
            }
            echo $s[$sz-2].$s[$sz-1];
        }
        
    }

    $voters=[
        ["name"=>"alice" , "age"=>"98" , "address"=>"Dhaka", "nationality"=>"Bangladeshi","NID"=>"23982098370410"],
        ["name"=>"Bob" , "age"=>"54" , "address"=>"Barishal", "nationality"=>"Bangladeshi","NID"=>"21290398370410"],
        ["name"=>"Polycarp" , "age"=>"2" , "address"=>"Rangpur", "nationality"=>"Bangladeshi","NID"=>"23982055430410"],
        ["name"=>"Monocarp" , "age"=>"37" , "address"=>"Pabna", "nationality"=>"Bangladeshi","NID"=>"23982012309410"],
        ["name"=>"Json" , "age"=>"12" , "address"=>"Chattogram", "nationality"=>"Bangladeshi","NID"=>"23923987345410"],
        ["name"=>"Fedrick" , "age"=>"25" , "address"=>"Rajshahi", "nationality"=>"Bangladeshi","NID"=>"23982044433410"],
        ["name"=>"Moris" , "age"=>"78" , "address"=>"Cumilla", "nationality"=>"Bangladeshi","NID"=>"23983111444410"],
    ];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voting system</title>

    <style>
        table,td,th{
            border:2px solid pink;
        }
        table{
            border-collapse:collapse;
        }
        td,th{
            padding:10px;
            text-align:center;
        }
        </style>
</head>
<body>
    <table>
        <tr>
            <th>Serial</th>
            <th>Name</th>
            <th>Age</th>
            <th>Address</th>
            <th>Nationality</th>
            <th>NID</th>
            <th>Eligibility</th>
        </tr>
       
        <?php
            $serial_no=1;
            foreach($voters as $person){ ?>
                <tr>
                    <td><?php echo $serial_no;?></td>
                    <td><?php echo$person["name"]; ?> </td>
                    <td><?php echo $person["age"];?> </td>
                    <td><?php echo$person["address"];?> </td>
                    <td><?php echo $person["nationality"]?></td>
                    <td><?php echo show_nid( $person["NID"]);?> </td>
                    <td><?php echo check_eligible_or_not($person["age"]);?></td>
                </tr>

               <?php $serial_no++;
             }
             ?>
    
    </table>
</body>
</html>