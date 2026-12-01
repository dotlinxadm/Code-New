<?php
    include('../include/connection.php');
    $output = array();
    if(!empty($_POST['redeem_offer_id'])){
        $redeem_offer_id = $_POST['redeem_offer_id'];

        $sql = "SELECT status FROM redeem_points_offer WHERE id='$redeem_offer_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $status = 0;

        if(!$row['status']){
            $status = 1;
        }
        $sql = "UPDATE redeem_points_offer SET status='$status' WHERE id='$redeem_offer_id'";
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