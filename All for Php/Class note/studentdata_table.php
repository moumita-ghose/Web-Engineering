<?php
include "dbconnect.php";
$sql="select *from result";
$result= $conn->query($sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table{
            width:90%;
            margin:20px;
        }
        table,th,td{
            border-collapse:collapse;
        }
        th{
            background-color:#FAF3E1;
        }
       th,td{
            border:1px solid blue;
            padding:10px;
            text-align:center;
        }
       
        </style>

</head>
<body>
    <table >    
    <tr>
        <th>serial</th>
        <th>Name</th>
        <th>Gender</th>
        <th> mark 1</th>
        <th> mark2 </th>
        <th> mark3 </th>
        <th> Edit </th>
        <th> Delete </th>
    </tr>
    <?php 
        $cnt=1;
        while($data=$result->fetch_assoc()){
            $id=$data['id'];
            echo"<tr>";
            echo "<td>".$cnt."</td>";
            echo "<td>".$data['name']."</td>";
            echo "<td>".$data['gender']."</td>";
            echo "<td>".$data['mark1']."</td>";
            echo "<td>".$data['mark2']."</td>";
            echo "<td>".$data['mark3']."</td>";
            echo "<td>"."<a href='update.php?editid=$id'>EDIT</a>" ."</td>";
            echo "<td>"."<a href='delete.php?delid=$id'>DELETE</a>" ."</td>";
            echo"</tr>";
            $cnt++;
        }
    ?>

</body>
</html>