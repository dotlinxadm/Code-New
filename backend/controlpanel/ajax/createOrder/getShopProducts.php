<?php
    include('../../include/connection.php');

	$output = array();

    header("content-type: appication/json");

    if(isset($_POST['shopId'])){
		$shopId = $_POST["shopId"];

        $sql = "SELECT product_id,product_name FROM product WHERE product_status='1' AND login_id='$shopId' AND product_status='1' AND tomorrow_delivery_status=0 ORDER BY product_name ASC";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $i = 0;
            while($row = $result->fetch_assoc()){
                $output['productsData'][$i]['product_id'] = $row['product_id'];
                $output['productsData'][$i]['product_name'] = $row['product_name'];

                $i++;
            }

            if($i > 0){
                $output['status'] = true;
                $output['message'] = 'Success';
            } else{
                $output['status'] = false;
                $output['message'] = 'No product found';
            }
        } else{
            $output['status'] = false;
            $output['message'] = 'No product found';
        }

	} else{
        $output['status'] = false;
        $output['message'] = 'ShopId not send';
    }

	echo json_encode($output);
?>