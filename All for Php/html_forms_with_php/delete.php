<?php 
include "db_connect.php";
$id=$_GET['delid'];
$query="DELETE from users where id=$id";

if($conn->query($query)==true){
    header("Location:show_data.php");
}else{
    echo"deletion is failed<br>";
}
?>