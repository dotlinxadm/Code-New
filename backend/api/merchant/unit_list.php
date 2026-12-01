<?php
    include("importer.php");

    $sql = "SELECT * FROM unit";
    $result = $conn->query($sql);
    if($result->num_rows > 0){
        $i = 0;
        while($row = $result->fetch_assoc())
        {
            $output['responseData'][$i]['unit_id'] = $row['unit_id'];
            $output['responseData'][$i]['unit_name'] = $row['unit_name'];
            $output['responseData'][$i]['unit_status'] = $row['unit_status'];

            $i++;
        }
        http_response_code(200);
        $output['status'] = true;
        $output['message'] = 'Ok';
    } else{
        http_response_code(404);
        $output['status'] = false;
        $output['message'] = 'No unit found';
    }
    
    echo json_encode($output);
?>