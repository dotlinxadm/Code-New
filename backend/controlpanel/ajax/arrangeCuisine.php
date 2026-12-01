<?php
    include('../include/connection.php');
    
    if(!empty($_POST['cuisine_id'])){
        $cuisine_id = $_POST['cuisine_id'];
        $value = $_POST['value'] + 1;

        $sql = "UPDATE cuisine SET arrange='$value' WHERE cuisine_id='$cuisine_id'";
        if($conn->query($sql) === TRUE){
            echo 'true';
        }
    }
?>