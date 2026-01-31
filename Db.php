<?php
    $db_server = "localhost";
    $db_user = "root";
    $db_pass = "";
    $db_name = "businessdb";
    $conn = "";




    try {
        $conn = mysqli_connect($db_server, 
                               $db_user, 
                               $db_pass, 
                               $db_name);
    } catch (mysqli_sql_exception) {
        echo "Vous ne pouvez pas vous connecter <br>";
    }
    

    if($conn){
        echo "Vous êtes connecté! <br>";
    }
?>