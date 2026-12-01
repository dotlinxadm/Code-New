<?php
    include('../include/connection.php');
    
    if(!empty($_POST['payment_mode_id'])){
        $payment_mode_id = $_POST['payment_mode_id'];
        $status = 0;

        $sql = "SELECT * FROM payment_mode WHERE payment_mode_id='$payment_mode_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        if($row['payment_mode_status'] == 0){
            $status = 1;
        }

        $sql = "UPDATE payment_mode SET payment_mode_status='$status' WHERE payment_mode_id='$payment_mode_id'";
        if($conn->query($sql) === TRUE){
            $output['status'] = $sql;
            $output['message'] = 'Status updated';
        }else{
            $output['status'] = "fail";
            $output['message'] = 'Status updated';
        }
    }
    echo json_encode($output);
?>