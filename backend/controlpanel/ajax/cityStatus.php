<?php
    include('../include/connection.php');
    
    if(!empty($_POST['city_id'])){
        $city_id = $_POST['city_id'];

        $sql1 = "SELECT * FROM city WHERE city_id='$city_id'";
        $result1 = $conn->query($sql1);
        $row1 = $result1->fetch_assoc();

        $status = 0;
        if(!$row1['city_status']){
            $status = 1;
        }
        $sql = "UPDATE city SET city_status='$status' WHERE city_id='$city_id'";
        if($conn->query($sql) === TRUE){
            $sql2 = "UPDATE login SET login_status='$status' WHERE city_id='$city_id' AND control=1";
            $conn->query($sql2);
            $output['status'] = 'success';
            $output['message'] = 'Status updated';
        }else{
            $output['status'] = 'failed';
            $output['message'] = 'Status updation failed';
        }
    }
    echo json_encode($output);
?>