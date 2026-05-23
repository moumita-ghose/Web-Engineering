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
    if(isset($_GET['name'])&& isset($_GET['gender'])&& isset($_GET['crs1']) && isset($_GET['crs2']) && isset($_GET['crs3']) ){
        $name=$_GET['name'];
        $gender=$_GET['gender'];
        $mrk1=$_GET['crs1'];
        $mrk2=$_GET['crs2'];
        $mrk3=$_GET['crs3'];
        $sql_data="insert into result(name,gender,mark1,mark2,mark3)
                    values('$name','$gender','$mrk1','$mrk2','$mrk3');  
                ";
                if($conn->query($sql_data)==true){
                    // echo" inserted successfully<br>";
                    header("Location:studentdata_table.php");
                }else{
                    echo"not inserted<br>";
                }

    }else{
        echo "submit your form first<br>";
    }

    // select *from students;
    // $student_name=$_GET["name"]; 
    // echo $student_name."<br>";
    // $marks1=$_GET["crs1"];
    // $marks2=$_GET["crs2"];
    // $gender=$_GET["gender"];
    
    // $sql= "insert into result(  name,gender,mark1,mark2)
    // values('$student_name' ,'$gender','$mark1','$mark2')";
    // $res=$conn->query($sql);
    // if($res==true){
    //     echo"connect successfully<br>";
    // }else{
    //     echo"insertion is failed<br>";
    // }

    // function calculate_gpa($marks )
    // {
       
    //     if($marks>=80){
    //         return 4.00;
    //     }else if($marks>=75 && $marks<80){
    //         return 3.75;
    //     }else if($marks>70 && $marks<75){
    //         return 3.50;
    //     }else if($marks>=70 && $marks<=65){
    //         return 3.00;
    //     }else{
        
    //         return 0;
    //     }
    // }

    // $total_gpa=-1;
    // $gpa_for_crs1 = calculate_gpa($marks1);
    // if($gpa_for_crs1==0){
    //     $total_gpa=0;
    // }
    // $gpa_for_crs2=calculate_gpa($marks2);
    // if($gpa_for_crs2==0){
    //     $total_gpa=0;
    // }
    // if($total_gpa==0){
    //     echo "You are failed!.<br>";
    // }else{
    //     $total_gpa=($gpa_for_crs1+$gpa_for_crs2)/2;
    //     echo "Your gpa is ".$total_gpa."<br>";
    // }
?>