<?php
    include("import.php");

    $sql = "SELECT * FROM service ORDER BY service_id ASC";
    $result = $conn->query($sql);
    if($result->num_rows > 0){
        $i = 0;
        while($row = $result->fetch_assoc()){
            $output['responseData'][$i]['service_id'] = (int)$row['service_id'];
            $output['responseData'][$i]['service_name'] = $row['service_name'];
            $output['responseData'][$i]['service_image'] = $row['service_image'];

            $i++;
        }

        http_response_code(200);
        $output['status'] = true;
    } else{
        http_response_code(404);
        $output['status'] = false;
    }

    echo json_encode($output);
?>