

<?php
include "dbconnect.php";
$sql="select *from result";
$result=$conn->query($sql);
/****_________________01__________________________________ */
    // <table border=
// echo" <tr>";
//          echo"<th>name</th>";
//             echo" <th>gender</th>";
//             echo" <th>mark1</th>";
//             echo" <th>mark2</th>";
//         echo"</tr>";
//     while($data=$result->fetch_assoc())
//     {
//            echo" <tr>";
//             echo " <td>" .$data['name']."</td>";
//             echo " <td>" .$data['gender']. "</td>";
//             echo " <td>" .$data['mark1']. "</td>";
//             echo " <td>" .$data['mark2'] ."</td>";
//             echo" </tr><br>";
        
    // echo "<tr>";
    //         echo"<td> </td>";
    //     echo"</tr>"
    //     echo "name:".  $data['name']." gender: ".$data['gender']." , mark1:  ".$data['mark1'].", mark2: ".$data['mark2']."<br>";
    //  }
// echo var_dump($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        p{
            border:3px solid #D02752;
            width:20%;
            margin:20px;
            padding:20px;
            border-radius:6px;
            background-color:#F0FFDF;
        }
        </style>
</head>
<body>
    
<!-- _________________way03___________ -->
        <?php 
            $cnt=1;
            while($data=$result->fetch_assoc())
                 {
                    echo"<p>"."Person :".$cnt."<br>";
                    echo"<label>name:</label>";
                    echo " <span>" .$data['name']."</span><br>"; 
                    echo"<label>gender:</label>";

                    echo " <span>" .$data['gender']. "</span><br>";
                    echo"<label>mark1:</label>";
                    echo " <span>" .$data['mark1']. "</span><br>";
                   
                    echo"<label>mark2:</label>"; 
                    echo " <span>" .$data['mark2'] ."</span><br>";

                    echo"<label>mark3:</label>";
                    echo"<span>".$data['mark3']."</span><br>";
                    echo"</p>";
                    $cnt++;
                    } 
        ?>  

</body>
</html>