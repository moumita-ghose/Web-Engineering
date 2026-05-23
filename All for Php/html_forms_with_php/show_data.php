<?php

include "db_connect.php";
$query="SELECT *from users";
$roww=$conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<style>
    th,td{
        border:1px solid black;
        padding:20px;
        text-align:center;
    }
    table,th,td{
        border-collapse:collapse;
    }
    table{
        width:100%;
    }
    th{
        background-color:lightblue;
    }    
</style>

</head>
<body>
    <table>
        <tr>
            <th>Id</th>
            <th>Username</th>
            <th>Gender</th>
            <th>Skill</th>
            <th>Color</th>
            <th>Image</th>
            <th>Action</th>
        </tr>
        <?php
        $cnt=1;
         while($result=$roww->fetch_assoc()) { 
            $id=$result['id'];    
        ?>
            
           <tr>
                <td>
                    <?php echo $cnt; ?>
                </td>
                <td>
                    <?php echo $result['username']; ?>
                </td>
                <td>
                    <?php echo $result['gender']; ?>
                </td>
                <td>
                    <?php $skills=explode(",",$result['skill']);
                        foreach($skills as $ans){
                            echo $ans." , ";
                        }
                     ?>
                </td>
                <td>
                    <?php echo $result['color'] ; ?>
                </td>
                <td>
                    <img src="upload/<?php echo $result['image']; ?>" width="500px">
                </td>
                <td>
                    <a href="edit.php?editid=<?php echo $id;?>">Edit</a> ||
                    <a href="delete.php?delid=<?php echo $id;?>">Delete</a>
                </td>
            </tr>
            <?php $cnt++; } ?>
    </table>
</body>
</html>