<?php
    include('../include/connection.php');
    
    if(!empty($_POST['area_id'])){
        $area_id = $_POST['area_id'];

        $sql1 = "SELECT * FROM area WHERE area_id='$area_id'";
        $result1 = $conn->query($sql1);
        $row1 = $result1->fetch_assoc();

        if($row1['area_status'] == "1"){
            $sql = "UPDATE area SET area_status='0' WHERE area_id='$area_id'";
        }else{
            $sql = "UPDATE area SET area_status='1' WHERE area_id='$area_id'";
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