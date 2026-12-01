<?php
    include('../include/connection.php');
    
    if(!empty($_POST['id'])){
        $id = $_POST['id'];
        $control = $_POST['control'];
        $status = $_POST['status'];

        switch ($control) {
            case '1': // City
                $sql = "SELECT * FROM login WHERE control=$control";
                $controlName = 'City';
                break;
            case '5': // Area
                $sql = "SELECT * FROM login WHERE control=$control";
                $controlName = 'Area';
                break;
            case '2': // Shop
                $sql = "SELECT * FROM login WHERE control=$control";
                $controlName = 'Shop';
                break;
            case '6': // Shop Management
                $sql = "SELECT * FROM login WHERE control=$control";
                $controlName = 'Shop Management';
                break;
            case '7': // Order Management
                $sql = "SELECT * FROM login WHERE control=$control";
                $controlName = 'Order Management';
                break;
            case '8': // Delivery Management
                $sql = "SELECT * FROM login WHERE control=$control";
                $controlName = 'Delivery Management';
                break;
            case '9': // Director Panel
                $sql = "SELECT * FROM login WHERE control=$control";
                $controlName = 'Director Panel';
                break;
            case '10': // Account Management
                $sql = "SELECT * FROM login WHERE control=$control";
                $controlName = 'Account Management';
                break;
        }

        $result = $conn->query($sql);
        if($result->num_rows){
            if($status){
                while($loginTable = $result->fetch_assoc()){
                    $loginId = $loginTable['login_id'];
    
                    $sql1 = "INSERT INTO admin_access_users (admin_access_id,login_id,control,control_name) VALUES ($id, $loginId, $control, '$controlName')";
                    $conn->query($sql1);
                }
            } else{
                $sql1 = "DELETE FROM admin_access_users WHERE control=$control AND admin_access_id=$id";
                $conn->query($sql1);
            }
            $output['status'] = 'success';
            $output['message'] = 'Status updated';
        }else{
            $output['status'] = 'failed';
            $output['message'] = 'Access updation failed';
        }
    }
    echo json_encode($output);
?>