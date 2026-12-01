<?php
    ini_set('display_errors','off');
    include('../include/connection.php');
    
    if(!empty($_POST['store_name'])){
        $store_name = $_POST['store_name'];
        $id = $_POST['id'];
    
        if($id == '')
        {
            $sql = "SELECT * FROM store WHERE store_name='$store_name'";
        }else{
            $sql = "SELECT * FROM store WHERE store_name='$store_name' AND store_id!='$id'";
        }
        $result = $conn->query($sql);
        if($result->num_rows > 0)
        {
            echo 'true';
        }else{
            echo 'false';
        }
    }
    if(!empty($_POST['user_name'])){
        $user_name = $_POST['user_name'];
            
        $sql = "SELECT * FROM login WHERE username='$user_name'";
        $result = $conn->query($sql);
        if($result->num_rows > 0)
        {
            echo 'true';
        }else{
            echo 'false';
        }
    }
    if(!empty($_POST['phone'])){
        $phone = $_POST['phone'];
        $id = $_POST['id'];
    
        if($id == '')
        {
            $sql = "SELECT * FROM store WHERE store_phone='$phone'";
        }else{
            $sql = "SELECT * FROM store WHERE store_phone='$phone' AND store_id!='$id'";
        }
        $result = $conn->query($sql);
        if($result->num_rows > 0)
        {
            echo 'true';
        }else{
            echo 'false';
        }
    }
    if(!empty($_POST['email'])){
        $email = $_POST['email'];
        $id = $_POST['id'];
    
        if($id == '')
        {
            $sql = "SELECT * FROM store WHERE store_email='$email'";
        }else{
            $sql = "SELECT * FROM store WHERE store_email='$email' AND store_id!='$id'";
        }
        $result = $conn->query($sql);
        if($result->num_rows > 0)
        {
            echo 'true';
        }else{
            echo 'false';
        }
    }
    if(!empty($_POST['status_store_id'])){
        $store_id = $_POST['status_store_id'];
    
        
        $sql = "SELECT * FROM store WHERE store_id='$store_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
        
        $status = $row['store_status'];

        if($status == 0){
            $status = 1;
        }else{
            $status = 0;
        }

        $sql = "UPDATE store SET store_status='$status' WHERE store_id='$store_id'";
        if($conn->query($sql)==TRUE){
            echo 'true';
        }
    }
?>