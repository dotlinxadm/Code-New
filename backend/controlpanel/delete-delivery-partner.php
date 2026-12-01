<?php
    include('include/connection.php');
    include('../api/password.php');

    $login_id = $_REQUEST['id'];

    $sql = "DELETE FROM login WHERE login_id='$login_id'";
    if($conn->query($sql) === TRUE){
        $sql = "DELETE FROM delivery_partner WHERE login_id='$login_id'";
        if($conn->query($sql) === TRUE){
            header("Location: delivery-partner.php?msg=Delivery partner deleted!");
        }
    }
?>