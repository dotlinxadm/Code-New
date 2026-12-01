<?php
    include('../include/connection.php');
    
    $output = array();
    if(!empty($_POST['login_id'])){
        $login_id = $_POST['login_id'];

        $sql1 = "SELECT * FROM delivery_partner WHERE login_id='$login_id'";
        $result1 = $conn->query($sql1);
        $row1 = $result1->fetch_assoc();

        if($row1['delivery_partner_status'] == "1"){
            $sql = "UPDATE delivery_partner SET delivery_partner_status='0',delivery_partner_online_status='0' WHERE login_id='$login_id'";
            $sql1 = "UPDATE login SET login_status='0' WHERE login_id='$login_id'";
        }else{
            $sql = "UPDATE delivery_partner SET delivery_partner_status='1',delivery_partner_online_status='1' WHERE login_id='$login_id'";
            $sql1 = "UPDATE login SET login_status='1' WHERE login_id='$login_id'";
        }
        if($conn->query($sql) === TRUE){
            $conn->query($sql1);
            $output['status'] = 'success';
            $output['message'] = 'Status updated';
        }else{
            $output['status'] = 'failed';
            $output['message'] = 'Status updation failed';
        }
    }
    echo json_encode($output);
?>