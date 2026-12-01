<?php
    include("importer.php");

    if(!empty($data->combo_id)){
        $combo_id = $data->combo_id;

        $sql = "SELECT * FROM combos WHERE combo_id='$combo_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $i = 0;
            while($row = $result->fetch_assoc()){
                $combo_id = $row['combo_id'];

                $sql1 = "SELECT * FROM combo_products WHERE combo_id='$combo_id'";
                $result1 =  $conn->query($sql1);
                $combo_products = array();
                $j = 0;
                while ($row1 = $result1->fetch_assoc()) {
                    $combo_product_id = $row1['combo_product_id'];
                    $variation_id = $row1['variation_id'];

                    $sql2 = "SELECT * FROM product WHERE product_id='$combo_product_id'";
                    $result2 = $conn->query($sql2);
                    $row2 = $result2->fetch_assoc();

                    $sql3 = "SELECT * FROM product_variation WHERE product_variation_id='$variation_id'";
                    $result3 = $conn->query($sql3);
                    $k = 0;
                    $variation = array();
                    while ($row3 = $result3->fetch_assoc()) {

                        $product_variation_unit_id = $row3['product_variation_unit_id'];

                        $sql4 = "SELECT * FROM unit WHERE unit_id='$product_variation_unit_id'";
                        $result4 = $conn->query($sql4);
                        $row4 = $result4->fetch_assoc();

                        $variation[$k]['variation_id'] = $row3['product_variation_id'];
                        $variation[$k]['product_variation_name'] = $row3['product_variation_name'];
                        $variation[$k]['unit_name'] = $row4['unit_name'];
                        $variation[$k]['variation_demo_amount'] = $row3['variation_demo_amount'];
                        // $variation[$k]['variation_purchasing_amount'] = $row3['variation_purchasing_amount'];
                        $variation[$k]['purchasing_amount'] = $row3['variation_purchasing_amount'];
                        $variation[$k]['variation_selling_amt'] = $row3['variation_selling_amt'];

                        $k++;
                    }

                    $combo_products[$j]['combo_product_id'] = $combo_product_id;
                    $combo_products[$j]['combo_product_name'] = $row2['product_name'];
                    $combo_products[$j]['product_variation'] = $variation;
                    $j++;
                }

                $output['responseData'][$i]['combo_id'] = (int)$row['combo_id'];
                $output['responseData'][$i]['combo_name'] = $row['combo_name'];
                $output['responseData'][$i]['combo_image'] = $row['combo_image'];
                $output['responseData'][$i]['combo_price'] = (int)$row['combo_price'];
                $output['responseData'][$i]['combo_status'] = (int)$row['combo_status'];
                $output['responseData'][$i]['combo_products'] = $combo_products;

                $i++;
            }
            http_response_code(200);
            $output['status'] = true;
            $output['message'] = 'Ok';
        } else{
            http_response_code(404);
            $output['status'] = false;
            $output['message'] = 'No combos found';
        }
    } else{
        http_response_code(400);
        $output['status'] = false;
        $output['message'] = 'Bad Request';
    }
    echo json_encode($output);
?>