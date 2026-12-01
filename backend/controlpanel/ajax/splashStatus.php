<?php
    ini_set('display_errors', "off");
    include('../include/connection.php');
    
    $output = array();
    if(!empty($_POST['id'])){
        $id = $_POST['id'];
        $status = 0;

        $sql = "SELECT * FROM splash_banner WHERE splash_banner_id='$id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        if($row['splash_banner_status'] == 0){
            $status = 1;
        }

        $sql = "UPDATE splash_banner SET splash_banner_status='$status' WHERE splash_banner_id='$id'";
        if($conn->query($sql) === TRUE){
            $output['status'] = "success";
            $output['message'] = "Splash Banner Update";
        }else{
            $output['status'] = false;
            $output['message'] = "Failed";
        }
        echo json_encode($output);
    }
?>