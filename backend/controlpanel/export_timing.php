<?php
    include('include/connection.php');
    
    $login_id = $_REQUEST['login_id'];

    $sql = "SELECT timing_id, timing_name, intime, outtime FROM timing";
    $result = $conn->query($sql);
    if($result->num_rows > 0){
        $columnHeader = '';
        $columnHeader = "Timing ID" . "\t" . "Timing Name" . "\t" . "In Time" . "\t" . "Out Time" . "\t";

        $setData = '';

        while($rec = $result->fetch_assoc()) {  
            $rowData = '';  
            foreach ($rec as $value) {  
                $value = '"' . $value . '"' . "\t";  
                $rowData .= $value;  
            }  
            $setData .= trim($rowData) . "\n";  
        }

        header("Content-type: application/octet-stream");  
        header("Content-Disposition: attachment; filename=timing.xls");  
        header("Pragma: no-cache");  
        header("Expires: 0");  

        echo ucwords($columnHeader) . "\n" . $setData . "\n";  
    }
?>