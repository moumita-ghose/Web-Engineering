<?php

    $servername="localhost";
    $username="root";
    $password="";
    $dbname="dynamic_teachers_table";
    $conn=new mysqli($servername,$username,$password,$dbname);
    if($conn==true)echo"connected<br>";
    else echo"not connected<br>";

    if(isset($_POST['name']) && isset($_POST['designation_id']) && isset($_POST['salary']) && isset($_POST['role'])){
        $name=$_POST['name'];
        $designation_id=$_POST['designation_id'];
        $salary=$_POST['salary'];
        $role=$_POST['role'];
        $sql_data= "INSERT INTO  teacher(name,designation_id,salary)
                    values('$name','$designation_id','$salary') ";
        if($conn->query($sql_data)==true){
             $teacher_id=$conn->insert_id;
            foreach($role as $role_id){
                $sql_data2="INSERT into teacher_role 
                            values('$teacher_id','$role_id')";
            }
            if($conn->query($sql_data2)==true){
                echo"inserted<br>";
            }else{
                echo"not inserted<br>";
            }
        }
       
    }
?>