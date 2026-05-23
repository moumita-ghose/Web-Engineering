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
    if(isset($_POST['name'])&& isset($_POST['designation'])&& isset($_POST['salary']) && isset($_POST['role']) ){
        $name=$_POST['name'];
        $designation=$_POST['designation'];
        $salary=$_POST['salary'];
        $role = implode(",", $_POST['role']);
        $sql_data="update result set name='$name', designation='$designation',salary='$salary',role='$role' where id='$id'";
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