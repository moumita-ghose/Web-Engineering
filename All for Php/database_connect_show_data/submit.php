<?php
    $servername="localhost";
    $username="root";
    $password="";
    $dbname="sms";
    $conn=new mysqli($servername,$username,$password,$dbname);
    if($conn->connect_error){
        echo"failed<br>";
    }else{
        echo"succesfull<br>";
    }
    if(isset($_GET['name']) && isset( $_GET['gender']) && isset($_GET['crs1']) && isset($_GET['crs2']) && isset($_GET['crs3']) ){
        // echo"get it<br> ";
        $name=$_GET['name'];
        $gender=$_GET['gender'];
        $mark1=$_GET['crs1'];
        $mark2=$_GET['crs2'];
        $mark3=$_GET['crs3'];
        $sql_data="insert into result(name,gender,mark1,mark2,mark3)
                    values('$name','$gender', '$mark1','$mark2','$mark3')
        ";
        if($conn->query($sql_data)==true){
            //echo" inserted<br>";
            header("Location:studentdata_card.php");
        }else{
            echo"failed<br>";
        }
    }else{
        echo"submit form first<br>";
    }
?>