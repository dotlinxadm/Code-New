<?php
    ini_set('display_errors','off');
    include('../include/connection.php');
    
    if(!empty($_POST['vendor_phone'])){
        $vendor_phone = $_POST['vendor_phone'];
        $id = $_POST['id'];
    
        if($id == '')
        {
            $sql = "SELECT * FROM vendor WHERE vendor_phone='$vendor_phone'";
        }else{
            $sql = "SELECT * FROM vendor WHERE vendor_phone='$vendor_phone' AND vendor_id!='$id'";
        }
        $result = $conn->query($sql);
        if($result->num_rows > 0)
        {
            echo 'true';
        }else{
            echo 'false';
        }
    }
    if(!empty($_POST['vendor_email'])){
        $vendor_email = $_POST['vendor_email'];
        $id = $_POST['id'];
    
        if($id == '')
        {
            $sql = "SELECT * FROM vendor WHERE vendor_email='$vendor_email'";
        }else{
            $sql = "SELECT * FROM vendor WHERE vendor_email='$vendor_email' AND vendor_id!='$id'";
        }
        $result = $conn->query($sql);
        if($result->num_rows > 0)
        {
            echo 'true';
        }else{
            echo 'false';
        }
    }
    if(!empty($_POST['vendor_id'])){
        $vendor_id = $_POST['vendor_id'];
        
        $sql = "SELECT * FROM vendor WHERE vendor_id='$vendor_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $status = $row['vendor_status'];

        if($status == 0){
            $status = 1;
        }else{
            $status = 0;
        }

        $sql = "UPDATE vendor SET vendor_status='$status' WHERE vendor_id='$vendor_id'";
        if($conn->query($sql)==TRUE){
            echo 'true';
        }
    }
?>