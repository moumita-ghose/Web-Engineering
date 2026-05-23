<?php 
 include "dbconnect.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
        <label>New Designation : </label>
        <input type="text" name="designation">
        <input type="submit" name="save" value="save">
    </form>
    
</body>
</html>

<?php 
    if(isset($_POST['designation'])){
        $new_designation=$_POST['designation'];
        $sql_data="INSERT into add_designation(designation_name)
                  values('$new_designation')";
        if($conn->query($sql_data)==true){
            echo"new designation is added successfully<br>";
        }else{
            echo"new designation  insertion is failed<br>";
        }
    }else{
        echo"Insert a valid designation<br>";
    }
?>