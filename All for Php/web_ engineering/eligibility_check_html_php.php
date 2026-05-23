<?php
// Eligibility check function
function checkEligibility($age){
    if($age < 18){
        return "Not eligible";
    } elseif($age <= 60){
        return "Eligible";
    } else {
        return "Eligible for online voting";
    }
}

// Static data array
$people = [
    ["name" => "Rahim", "age" => 16 ,"nid"=>"234908" ,"city"=>"dhaka" ],
    ["name" => "Karim", "age" => 25 ,"nid"=>"234908" ,"city"=>"dhaka" ],
    ["name" => "Ayesha", "age" => 65,"nid"=>"234908" ,"city"=>"dhaka" ],
];


?>
<!DOCTYPE html>
<html>
<head>
    <title>Eligibility Table</title>
</head>
<body>

<table border="1" cellpadding="8">
    <tr>
        <th>Name</th>
        <th>Age</th>
        <th>Nid</th>
        <th>Eligibility</th>
    </tr>

    <?php foreach($people as $person){ ?>
        <tr>
            <td><?php echo $person["name"]; ?></td>
            <td><?php echo $person["age"]; ?></td>
            <td><?php echo $person["nid"]; ?></td>
            <td><?php echo checkEligibility($person["age"]); ?></td>
        </tr>
    <?php } ?>

</table>

</body>
</html>
