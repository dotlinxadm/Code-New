<?php
    include('../include/connection.php');
    
    $output = array();

    if(!empty($_POST['combo_id'])){
        $combo_id = $_POST['combo_id'];
        $status = 0;

        $sql = "SELECT * FROM combos WHERE combo_id='$combo_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        if($row['combo_status'] == 0){
            $status = 1;
        }

        $sql = "UPDATE combos SET combo_status='$status' WHERE combo_id='$combo_id'";
        if($conn->query($sql) === TRUE){
            $output['status'] = 'success';
            $output['message'] = 'Status updated';
        }else{
            $output['status'] = 'fail';
            $output['message'] = 'Status failed';
        }
    }
    echo json_encode($output);
?>