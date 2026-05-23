<?php 

    // echo "welcome ". htmlspecialchars( $_GET['name']);
    // echo "<br>YOUR email is : ".htmlspecialchars( $_GET['mail']);
    echo "welcome new registrant ". htmlspecialchars($_GET["fname"]). " ". $_GET["mname"]." ".$_GET["lname"] ;
    echo "<br>your age is :". $_GET["age"];

?>