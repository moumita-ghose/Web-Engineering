<?php

    include "db_connect.php";
    $sql="select *from person_name";
    $person=$conn->query($sql);
    $cnt=1;
    while($data=$person->fetch_assoc())
        {
            echo $cnt." -> " .$data['name']." -> ". $data['email']."<br>";
        }
?>