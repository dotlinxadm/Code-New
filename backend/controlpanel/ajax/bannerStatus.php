<?php
    ini_set('display_errors', "off");
    include('../include/connection.php');
    
    $output = array();

    if(!empty($_POST['id'])){
        $id = $_POST['id'];
        $status = 0;

        $sql = "SELECT * FROM banner WHERE banner_id='$id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        if($row['status'] == 0){
            $status = 1;
        }

        $sql = "UPDATE banner SET status='$status' WHERE banner_id='$id'";
        if($conn->query($sql) === TRUE){
            $output['status'] = true;
            $output['message'] = "Banner status updated";
        }else{
            $output['status'] = false;
            $output['message'] = "Status updation failed";
        }
        echo json_encode($output);
    }
?>