<?php
    include('../include/connection.php');
    
    if(!empty($_POST['shop_id'])){
        $shop_id = $_POST['shop_id'];

        $sql1 = "SELECT * FROM shop WHERE login_id='$shop_id'";
        $result1 = $conn->query($sql1);
        $row1 = $result1->fetch_assoc();

        if($row1['exclusive'] == "1"){
            $sql = "UPDATE shop SET exclusive='0' WHERE login_id='$shop_id'";
        }else{
            $sql = "UPDATE shop SET exclusive='1' WHERE login_id='$shop_id'";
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