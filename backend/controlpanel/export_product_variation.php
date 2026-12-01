<?php
    include('include/connection.php');
    
    $login_id = $_REQUEST['login_id'];

    $sql = "SELECT product_variation.product_id, product_variation.product_variation_name, product_variation.product_variation_unit_id, product.percentage, product_variation.variation_purchasing_amount, product.product_name FROM product_variation INNER JOIN product ON product_variation.product_id = product.product_id WHERE product.login_id='$login_id'";
    $result = $conn->query($sql);
    if($result->num_rows > 0){
        $columnHeader = '';
        $columnHeader = "Product ID" . "\t" . "Product Variation" . "\t" . "Unit ID" . "\t" . "percentage" . "\t" . "Purchasing Amount" . "\t" . "Product Name" . "\t";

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
        header("Content-Disposition: attachment; filename=product_variation.xls");  
        header("Pragma: no-cache");  
        header("Expires: 0");  

        echo ucwords($columnHeader) . "\n" . $setData . "\n";  
    }
?>