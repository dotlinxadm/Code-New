<?php
    include('../include/connection.php');

    $output = array();
    
    if(!empty($_POST['date'])){
        $date = $_POST['date'];

        $sql = "SELECT * FROM cancel_time_slot WHERE date='$date'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $output['status'] = FALSE;
            $output['message'] = 'Date Exist!';
        } else{
            $output['status'] = TRUE;
            $output['message'] = 'Available';
        }
    } else{
        $output['status'] = FALSE;
        $output['message'] = 'Bad Request';
    }

    echo json_encode($output);
?>