<?php
    include 'dbconnect.php';
    
    $servername="localhost";
    $username="root";
    $password="";
    $dbname="sms";
      
    $conn= new mysqli($servername,$username,$password,$dbname);
    if($conn==true){
        echo"Connect successfully<br>";
    }else{
        echo "connection failed<br>";
    }
    $conn->select_db("sms");
    if(isset($_POST['name'])&& isset($_POST['gender'])&& isset($_POST['crs1']) && isset($_POST['crs2']) && isset($_POST['crs3']) ){
        $id=$_POST["id"];    
        $name=$_POST['name'];
        $gender=$_POST['gender'];
        $mrk1=$_POST['crs1'];
        $mrk2=$_POST['crs2'];
        $mrk3=$_POST['crs3'];
        $sql_data="update result set name='$name', gender='$gender',mark1='$mrk1', mark2='$mrk2', mark3='$mrk3' where id='$id'";
                if($conn->query($sql_data)==true){
                    // echo" inserted successfully<br>";
                    header("Location:studentdata_table.php");

                }else{
                    echo"not inserted<br>";
                }

    }else{
        echo "submit your form first<br>";
    }


?>