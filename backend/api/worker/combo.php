<?php
    function getCombo($conn,$row,$product_id = 0){
        $out = $products = array();

        $combo_id = $row['combo_id'];

        $out['combo_id'] = (int)$combo_id;
        $out['combo_name'] = $row['combo_name'];
        $out['combo_image'] = $row['combo_image'];
        $out['combo_price'] = (int)$row['combo_price'];
        $out['shop_id'] = (int)$row['login_id'];
        $out['combo_type'] = (int)$row['combo_type'];

        $sql = "SELECT * FROM combo_products WHERE combo_id='$combo_id'";
        $result = $conn->query($sql);
        $i = 0;
        $combo_type = 1;
        while($row = $result->fetch_assoc()){
            $currentProduct = $row['combo_product_id'];

            $sql2 = "SELECT * FROM product WHERE product_id=$currentProduct";
            $result2 = $conn->query($sql2);
            $row2 = $result2->fetch_assoc();

            if($product_id != $currentProduct){
                if($combo_type){
                    $sql1 = "SELECT product_type FROM product WHERE product_id='$currentProduct' AND product_type='Non Veg'";
                    $result1 = $conn->query($sql1);
                    if($result1->num_rows){
                        $combo_type = 0;
                    }
                }

                $products[$i] = getProduct($conn,$row2);

                $i++;
            }
        }

        $out['combo_products'] = $products;
        $out['combo_type'] = $combo_type;

        return $out;
    }
?>