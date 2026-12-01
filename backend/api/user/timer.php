<?php
    include("import.php");

    $nowTime = strtotime(date('Y-m-d H:i:s'));

    $sql = "SELECT * FROM timer_control WHERE status=1";
    $result = $conn->query($sql);
    if($result->num_rows){
        $row = $result->fetch_assoc();
    
        $endTime = strtotime($row['end_date'] . ' ' . $row['end_time']);
        if($nowTime < $endTime){
            $output['timer_details']['timer_control_id'] = $row['timer_control_id'];
            $output['timer_details']['image'] = $row['image'];
            $output['timer_details']['end_date'] = $row['end_date'];
            $output['timer_details']['end_time'] = strtotime($row['end_date'] . ' ' . $row['end_time']);
            $output['timer_details']['description'] = $row['description'];
            $output['timer_details']['status'] = $row['status'];
        } else{
            http_response_code(400);
            $output['status'] = false;
        }
    } else{
        http_response_code(400);
        $output['status'] = false;
    }
 
    echo json_encode($output);
?>