<?php
    include('include/connection.php');
    
    $login_id = $_REQUEST['login_id'];

    $sql = "SELECT category_id, category_name FROM category WHERE login_id='$login_id'";
    $result = $conn->query($sql);
    if($result->num_rows > 0){
        $columnHeader = '';
        $columnHeader = "Category ID" . "\t" . "Category Name" . "\t";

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
        header("Content-Disposition: attachment; filename=category.xls");  
        header("Pragma: no-cache");  
        header("Expires: 0");  

        echo ucwords($columnHeader) . "\n" . $setData . "\n";  
    }
?>