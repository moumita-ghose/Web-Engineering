<?php
    include "db_connect.php";
    if(isset($_POST['submit'])){
        $username=$_POST['username'];
        $gender=$_POST['gender'];
        $skill=implode(",", $_POST['skill']);
        $color=$_POST['color'];
        $image=$_POST['image'];
        $query="INSERT into users(username,gender,skill,color,image) 
               values ('$username','$gender','$skill','$color',' $image')";
               if($conn->query($query)){
                 header("Location:show_data.php");
               }else{
                echo"data not inserted !";
               }

    }
?>