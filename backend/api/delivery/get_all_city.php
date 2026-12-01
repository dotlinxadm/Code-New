<?php
    include("importer.php");

    $sql = "SELECT * FROM city ORDER BY city_name ASC";
    $result = $conn->query($sql);
    $i = 0;
    while($row = $result->fetch_assoc()){
        $output['responseData'][$i]['city_id'] = $row['city_id'];
        $output['responseData'][$i]['city_name'] = $row['city_name'];
        $i++;
    }
    $output['status'] = "success";
    $output['message'] = "City found";
    echo json_encode($output);
?>