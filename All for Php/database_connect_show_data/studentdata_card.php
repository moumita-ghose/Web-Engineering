<?php
    $servername="localhost";
    $username="root";
    $password="";
    $dbname="sms";
    $conn=new mysqli($servername,$username,$password,$dbname);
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
        p{
        
            border:1px solid white;
            background-color:lightblue;
            width:40%;
            padding:5%;
            box-sizing:border-box;
            border-radius:10px;
            box-shadow:4px 2px 20px 1px tomato;
            margin:50px;
        }

    </style>

</head>
<body>
    
    <?php
        $cnt=1;
        while($data=$result->fetch_assoc()){
            echo"<p>";
                echo"<label>Serial : "."</label>".$cnt."<br>"; 
                // echo"<span>" .$cnt."</span><br>";
                echo"<label>"."Name : </label>";
                echo"<span>". $data['name']."</span><br>";
                echo"<label>"."Gender : </label> ";
                echo "<span>".$data['gender']."</span><br>";
                echo"<label>"."Marks1 : <label>";
                echo"<span>". $data['mark1']."</span><br>";
                echo"<label>Marks2 : </label>";
                echo"<span>". $data['mark2']."</span><br>";
                echo"<label>Marks3 : </label>";
                echo "<span>".$data['mark3']."</span><br>";
            echo"</p>";
            $cnt++;
        }
    ?>
</body>
</html>