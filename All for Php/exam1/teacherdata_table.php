<?php
include "dbconnect.php";
$sql="select *from teachers";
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
        <th>Designation</th>
        <th> salary</th>
        <th> role</th>
        <th> Edit </th>
        <th> Delete </th>
    </tr>
    <?php 
        $cnt=1;
        while($data=$result->fetch_assoc()){
            $id=$data['id'];
            $roles = explode(",", $data['role']);
            echo"<tr>";
            echo "<td>".$cnt."</td>";
            echo "<td>".$data['name']."</td>";
            echo "<td>".$data['designation']."</td>";
            echo "<td>".$data['salary']."</td>";
            echo "<td>".$data['role'];
           
            echo "</td>";
            echo "<td>"."<a href='update.php?editid=$id'>EDIT</a>" ."</td>";
            echo "<td>"."<a href='delete.php?delid=$id'>DELETE</a>" ."</td>";
            echo"</tr>";
            $cnt++;
        }
    ?>
</table>
</body>
</html>
