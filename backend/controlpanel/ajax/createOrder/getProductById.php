<?php
    include('../../include/connection.php');
    include("../../../api/worker/area.php");
	include("../../../api/worker/category.php");
	include("../../../api/worker/city.php");
	include("../../../api/worker/combo.php");
	include("../../../api/worker/coupon.php");
	include("../../../api/worker/product.php");
	include("../../../api/worker/service.php");

	$output = array();

    header("content-type: appication/json");

    if(isset($_POST['productId'])){
		$productId = $_POST["productId"];

        $sql = "SELECT * FROM product WHERE product_status='1' AND product_id='$productId' AND tomorrow_delivery_status=0 ORDER BY product_name ASC";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();
            $output['prodData'] = getProduct($conn,$row);

            $output['status'] = true;
            $output['message'] = 'Success';
        } else{
            $output['status'] = false;
            $output['message'] = 'Product not found';
        }

	} else{
        $output['status'] = false;
        $output['message'] = 'ShopId not send';
    }

	echo json_encode($output);
?>