<?php
    include('../include/connection.php');
    ini_set('display_errors','off');
    
    if(!empty($_POST['product_id'])){
        $product_id = $_POST['product_id'];
        $div_id = $_POST['div_id'];
        $output = array();

        $sql = "SELECT SUM(po_order_purchase_qty) AS available_qty FROM po_order_product WHERE po_order_product='$product_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $sql1 = "SELECT * FROM stock_product WHERE stock_product_id='$product_id'";
        $result1 = $conn->query($sql1);
        $row1 = $result1->fetch_assoc();

        $output['po_order_purchase_qty'] = $row['po_order_purchase_qty'];
        $output['product_price'] = $row1['price'];
        echo json_encode($output);
    }
?>