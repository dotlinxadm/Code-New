<?php
    include('../../include/connection.php');
    include('../../../api/worker/home_page_shop.php');

	$output = array();

    header("content-type: appication/json");

    if(isset($_POST['shopId'])){
		$shopId = $_POST["shopId"];

        $output['shopData'] = getShopHomePage($conn,$shopId,0,0,'controlpanel');
        $output['status'] = TRUE;
        $output['message'] = 'Success';
	} else{
        $output['status'] = FALSE;
        $output['message'] = 'ShopId not send';
    }

	echo json_encode($output);
?>