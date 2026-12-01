<?php
    include('../include/connection.php');
    
    if(!empty($_POST['id'])){
        $id = $_POST['id'];
        $loginId = $_POST['loginId'];
        $control = $_POST['control'];
        $status = $_POST['status'];

        $output['loginId'] = $loginId;
        switch ($control) {
            case '1': // City
                $controlName = 'City';
                break;
            case '5': // Area
                $controlName = 'Area';
                break;
            case '2': // Shop
                $controlName = 'Shop';
                break;
            case '6': // Shop Management
                $controlName = 'Shop Management';
                break;
            case '7': // Order Management
                $controlName = 'Order Management';
                break;
            case '8': // Delivery Management
                $controlName = 'Delivery Management';
                break;
            case '9': // Director Panel
                $controlName = 'Director Panel';
                break;
            case '10': // Account Management
                $controlName = 'Account Management';
                break;
        }

        $sql = "SELECT * FROM admin_access_users WHERE admin_access_id='$id' AND login_id='$loginId'";
        $result = $conn->query($sql);
        if($result->num_rows){
            $sql1 = "DELETE FROM admin_access_users WHERE admin_access_id='$id' AND login_id='$loginId'";
            if($conn->query($sql1) === TRUE){
                $output['status'] = 'success';
                $output['message'] = 'Status updated';
            } else{
                $output['status'] = 'failed';
                $output['message'] = 'Access updation failed';
            }
        }else{
            $sql1 = "INSERT INTO admin_access_users (admin_access_id,login_id,control,control_name) VALUES ($id, $loginId, $control, '$controlName')";
            if($conn->query($sql1) === TRUE){
                $output['status'] = 'success';
                $output['message'] = 'Status updated';
            } else{
                $output['status'] = 'failed';
                $output['message'] = 'Access updation failed';
            }
        }
    }
    echo json_encode($output);
?>