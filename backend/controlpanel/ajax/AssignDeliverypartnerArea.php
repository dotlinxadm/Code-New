<?php
    include('../include/connection.php');
    
    $output = array();
    if(!empty($_POST['delivery_partner_id'])){
        $delivery_partner_id = $_POST['delivery_partner_id'];
        $area_id = $_POST['area_id'];

        $sql = "UPDATE delivery_partner SET area_id='$area_id' WHERE login_id='$delivery_partner_id'";
        if($conn->query($sql) === TRUE){
            $sql = "UPDATE login SET area_id='$area_id' WHERE login_id='$delivery_partner_id'";
            $conn->query($sql);
            $output['status'] = 'success';
            $output['message'] = 'Area Assigned';
        } else{
            $output['status'] = 'fail';
            $output['message'] = 'Failed';
        }
    }

    echo json_encode($output);
?>