<?php
    
    $id=$_GET['delid'];
    include "dbconnect.php";
    $sql="select *from teachers where id=$id";
    $result= $conn->query($sql);
    $data=$result->fetch_assoc();
    // $gen=$data['gender'];
    $des=$data['designation'];
    $roles = explode(",", $data['role']);
    $sql_data="delete from teachers where id=$id";
     if($conn->query($sql_data)==true){
            
            header("Location:teacherdata_table.php");
        }else{
            echo"not deleted";
        }
       
    
?>