<?php
    include('../include/connection.php');
    
    if(!empty($_POST['pre_order_id'])){
        $pre_order_id = $_POST['pre_order_id'];

        $sql1 = "SELECT * FROM pre_orders WHERE pre_order_id='$pre_order_id'";
        $result1 = $conn->query($sql1);
        $row1 = $result1->fetch_assoc();

        if($row1['pre_order_status'] == "1"){
            $sql = "UPDATE pre_orders SET pre_order_status='0' WHERE pre_order_id='$pre_order_id'";
        }else{
            $sql = "UPDATE pre_orders SET pre_order_status='1' WHERE pre_order_id='$pre_order_id'";
        }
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