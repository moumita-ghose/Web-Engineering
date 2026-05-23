<?php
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

    if(isset($_POST['name']) && isset($_POST['designation_id']) && isset($_POST['salary']) && isset($_POST['role_id'])){
        $name=$_POST['name'];
        $designation=$_POST['designation'];
        $salary=$_POST['salary'];
        $role = implode(",", $_POST['role']);
        $sql_data="insert into teachers(name,designation,role,salary)
                    values('$name','$designation','$role','$salary'); 

                ";

        if($conn->query($sql_data)==true){
            header("Location:teacherdata_table.php");
        }else{
            echo"not inserted<br>";
        }
       
    }else{
        echo"submit your form first<br>";
    }

?>
