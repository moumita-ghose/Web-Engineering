<?php 
$servername="localhost";
$username="root";
$password="";
$dbconnect="sms";
$conn=new mysqli($servername,$username,$password,$dbconnect);
$sql="select *from result";
$result=$conn->query($sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table,th,td{
            border:1px solid black;
            border-collapse:collapse;
        }
        th{
            background-color:lightblue;
        }
    </style>
</head>
<body>
    <table>
        <tr>
            <th>serial</th>
            <th>Name</th>
            <th>Gender</th>
            <th>mark1</th>
            <th>mark2</th>
            <th>mark3</th>
        </tr>
  
    <?php
            $cnt=1;
            while($data=$result->fetch_assoc()){
                echo"<tr>";
                    echo"<td>".$cnt."</td>";
                    echo"<td>".$data['name']."</td>";
                    echo"<td>".$data['gender']."</td>";
                    echo"<td>".$data['mark1'] ."</td>";
                    echo"<td>".$data['mark2']."</td>";
                    echo"<td>".$data['mark3']."</td>";
                echo"</tr>";
                $cnt++;
            }
        ?>
    </table>
</body>
</html>