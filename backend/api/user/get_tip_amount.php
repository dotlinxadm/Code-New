<?php
    include("import.php");

    $sql = "SELECT * FROM tip_amount";
    $result = $conn->query($sql);
    if($result->num_rows > 0){
        $i = 0;
        while($row = $result->fetch_assoc()){
            $tip_id = $row['tip_id'];

            $output['responseData'][$i]['tip_id'] = (int)$tip_id;
            $output['responseData'][$i]['tip_amount'] = (int)$row['tip_amount'];
            $i++;
        }
        http_response_code(200);
        $output['status'] = true;
    } else{
        http_response_code(404);
        $output['status'] = false;
    }

    if(count($output)){
        echo json_encode($output);
    }
?>