<?php 
    $servername="localhost";
    $username="root";
    $password="";
   
    include "get_the_user_data.php";
   
    //create connection
    $conn= new mysqli($servername,$username,$password);

    //check connection
    if($conn==true){
        echo"Connect successfully<br>";
    }else{
        echo "connection failed<br>";
    }
    $sql="create database if not exists php_database";
             
    if($conn->query($sql)==true){
        echo"database created successfully<br>";
    }else{
        echo"database connection is failed<br>";
    }
        //_____________________________________________________________
        /*Create table */ 
    $conn->select_db("php_database");
        $sql_table="create table if not exists person_name
            ( id int not null primary key auto_increment,
             name varchar (500) not null,
             email varchar (100) not null,
             dob date,
             reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )";  
        if($conn->query($sql_table)==true){
            echo"table created successfully<br>";
        }else{
            echo"table not created<br>";
        }
    

        // insert data from the submitted form
    if(isset($_GET['name']) && isset($_GET['mail']) && isset($_GET['dob']) )
    {
        $name=$_GET['name'];
        $mail=$_GET['mail'];
        $dob=$_GET['dob'];

        $sql_data="insert into person_name (name,email,dob)
                    values('$name','$mail','$dob') 
                   ";
         if($conn->query($sql_data)==true){
            // echo"inserted data successfully<br>";
          
            header("Location: student_data_table.php");
           
        }else{
            echo"insertion is failed<br>";
         }         
    }else{
        echo"submit your form first<br>";
    }               // $conn->close();
    

/*_________________________the second table_________________________________ */
    $sql_table2="create table if not exists course_details
                (id int primary key not null auto_increment,
                course_name varchar(100) not null,
                course_credit decimal(4,2),
                level varchar(100)
    
                )";
    
    //add columns
    $check=$conn->query("show columns from course_details Like 'course_code'")  ;
    if($check->num_rows==0){
         $sql_add_column="alter table course_details  
                                    add column course_code varchar(100)
                                ";
        if($conn->query($sql_add_column)==true){
            echo"column added successfully<br>";
        }else{
            echo"column add fail<br>";
        }
    }else{
        echo"column already exsits<br>";
    }    
               
    if($conn->query($sql_table2)==true){
        echo"second table is connecte<br>";
    }else{
        echo"Second table connection failed<br>";
    }

    
    // insert data
  
    if(isset($_GET['ctitle']) && isset($_GET['ccode']) && isset($_GET['credit']) && isset($_GET['level'] )){
        $cname=$_GET['ctitle'];
        $code=$_GET['ccode'];
        $credit=$_GET['credit'];
        $level=$_GET['level'];
        $sql_data2="insert into course_details(course_name,course_credit,level,course_code)
                    values('$cname','$credit','$level','$code')
                  ";
        if($conn->query($sql_data2)==true){
            echo"data inserted for table2 successfully<br>";
        }else{
            echo"data insertion failed<br>";
        }
    }else{
        echo"submit your form first2<br>";
    }

/**________________________________________________________________________ 
 * store multiple values like radio button (gender),fav animal(checkbox) ,country(dropdown->select one),fav subject(dropdown->select multiple)
 * */

$sql_table3="create table if not exists multiple_data_store
            (id int primary key not null auto_increment,
            gender varchar(100),
            animals text,
            country varchar(100),
            skills text )";
if($conn->query($sql_table3)==true){
    echo"table3 done<br>";
}else{
    echo"connection failed<br>";
}

if(isset($_GET['gender']) && isset($_GET['animals']) && isset($_GET['country']) && isset($_GET['skills'])){
    // echo"ok<br>";
    $gender=$_GET['gender'];
    $animals=implode(",",$_GET['animals']);
    $country=$_GET['country'];
    $skills=implode(",",$_GET['skills']);

    $sql_data3="insert into multiple_data_store(gender,animals,country,skills)
                values('$gender','$animals','$country','$skills' )
                ";
    if($conn->query($sql_data3)){
        echo"data inserted successfully<br>";
    }else{
        echo"error <br>";
    }
}else{
    echo"submit your form first<br>";
}

?>
