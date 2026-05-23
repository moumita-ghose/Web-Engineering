<?php
include "dbconnect.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>add new role</title>
</head>
<body>
    <form action="" method="post">
        <label>New role:</label>
        <input type="text" name="role">
        <input type="submit" name="save" value="save" >
    </form>
</body>
</html>

<?php
    if(isset($_POST['save'])){
        $new_role=$_POST['role'];
        $sql_data="INSERT INTO  roles(role_name)
                    values('$new_role')
                    ";
        if($conn->query($sql_data)==true){
            echo"inserted new role successfully<br>";
        }else{
            echo"new role insertion failed<br>";
        }
    
    }else{
        echo"Insert a new role first<br>";
    }

?>