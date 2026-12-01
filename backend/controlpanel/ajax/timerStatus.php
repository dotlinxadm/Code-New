<?php
    include('../include/connection.php');
    $output = array();
    if(!empty($_POST['timer_id'])){
        $timer_id = $_POST['timer_id'];

        $sql = "SELECT * FROM timer_control";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $status = 0;

        if(!$row['status']){
            $status = 1;
        }
        $sql = "UPDATE timer_control SET status='$status'";
        if($conn->query($sql) === TRUE){
            $output['status'] = 'success';
            $output['message'] = 'Status updated';
        }else{
            $output['status'] = 'failed';
            $output['message'] = 'Status updation failed';
        }
    }
    if(!empty($_POST['scratch_id'])){
        $scratch_id = $_POST['scratch_id'];

        $sql = "SELECT * FROM scratch_cards WHERE scratch_cards_id='$scratch_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $status = 0;

        if(!$row['status']){
            $status = 1;
        }
        $sql = "UPDATE scratch_cards SET status='$status' WHERE scratch_cards_id='$scratch_id'";
        if($conn->query($sql) === TRUE){
            $output['status'] = 'success';
            $output['message'] = 'Status updated';
        }else{
            $output['status'] = 'failed';
            $output['message'] = 'Status updation failed';
        }
    }
    echo json_encode($output);
?>