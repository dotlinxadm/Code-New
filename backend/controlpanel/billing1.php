<?php
    ini_set('display_errors','off');
    include("session.php");
    include('include/connection.php');

    $order_string = $_REQUEST['id'];

    $sql = "SELECT * FROM orders WHERE order_string='$order_string'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    if($result->num_rows == 0){
        header("Location: all-orders.php");
    }

    $shop_id = $row['shop_id'];
    $user_id = $row['user_id'];
    $order_id = $row['order_id'];
    $order_date = date('d-m-Y', strtotime($row['order_date']));
    $order_time = date('h:i A', strtotime($row['order_time']));
    $sub_total = $row['product_total'];
    $payment_method = $row['payment_method'];
    $delivery_charge = $row['delivery_charge'];
    $packing_charge = $row['packing_charge'];
    $tax_amount = $row['tax_amount'];
    $offer_amount = $row['offer_amount'];
    $total_amount = $row['total_amount'];
    $user_address_details = $row['user_address_details'];

    $sql1 = "SELECT * FROM login WHERE login_id='$shop_id'";
    $result1 = $conn->query($sql1);
    $row1 = $result1->fetch_assoc();

    $sql2 = "SELECT * FROM user WHERE user_id='$user_id'";
    $result2 = $conn->query($sql2);
    $row2 = $result2->fetch_assoc();

    $mobile_number = $row2['user_phone_number'];
    $email = $row2['user_email'];

    $sql3 = "SELECT * FROM payment_mode WHERE payment_mode_id='$payment_method'";
    $result3 = $conn->query($sql3);
    $row3 = $result3->fetch_assoc();

    $payment_method = $row3['payment_mode_name'];

?>
<html>
<head>
<style type="text/css">
@media print{
    input.print1 {display:none !important;}
}
.print1 {color: #fff;
    padding: 10px 20px;
    display: inline-block;
    font-size: 14px;
    outline: none;
    cursor: pointer;
    outline: none;
    border-width: 0;
    border-style: solid;
    border-color: transparent;
    line-height: 1.42857;
    border-radius: 3px;
    font-weight: 400;
    text-align: center;
	background-color: #BF2600;
    float: right;
	}
</style>
</head>
<body onload="window.print()">
<input class="print1" type="button" value="Print">
<?php
$sql1 = "SELECT * FROM order_detail WHERE order_id = '$order_id'";
$retval1 = mysqli_query($conn,$sql1);

echo "
<table border='0' cellpadding='0' cellspacing='0' width='100%' style='background-color:#BF2600;border:1px solid #dedede;border-radius:3px!important;margin: 5px auto;'>
<tbody>
<center><img src='https://shepto.techboys.tech/controlpanel/assets/img/mainlogo.png' style='margin-top: 0px;height: 130px;'></center>
<tr>
<td align='center' valign='top'>
<table border='0' cellpadding='0' cellspacing='0' width='100%' style='background-color:##BF2600;border-radius:3px 3px 0 0!important;color:#ffffff;border-bottom:0;font-weight:bold;line-height:100%;vertical-align:middle;font-family:&quot;Helvetica Neue&quot;,Helvetica,Roboto,Arial,sans-serif'>
<tbody>
<tr>
<td style='padding:0px 48px;display:block'>
<h1 style='color:#ffffff;font-family:&quot;Helvetica Neue&quot;,Helvetica,Roboto,Arial,sans-serif;font-size:30px;font-weight:300;line-height:150%;margin:0;text-align:center;background: #BF2600;'>Order Invoice</h1>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<tr>
<td align='center' valign='top'>
<table border='0' cellpadding='0' cellspacing='0' width='100%'>
<tbody>
<tr>
<td valign='top' style='background-color:#ffffff'>												
<table border='0' cellpadding='20' cellspacing='0' width='100%'>
<tbody>
<tr>
<td valign='top' style='padding:10px'>
<div style='color:#636363;font-family:&quot;Helvetica Neue&quot;,Helvetica,Roboto,Arial,sans-serif;font-size:14px;line-height:150%;text-align:left'>
<p style='margin:0 0 5px; text-align: center;'>Your order details are shown below for your reference:</p>
<h2 style='color:#43188E;display:block;font-family:&quot;Helvetica Neue&quot;,Helvetica,Roboto,Arial,sans-serif;font-size:18px;font-weight:bold;line-height:130%;margin:0 0 10px;text-align:center'>
Order ID: $order_string ($order_date, $order_time)</h2>
<div style='margin-bottom:5px'>
<table cellspacing='0' cellpadding='6' style='width:100%;font-family:Helvetica Neue,Helvetica,Roboto,Arial,sans-serif;color:#636363;border:1px solid #e5e5e5;vertical-align:middle' border='1'>
<thead>
<tr>
<th scope='col' style='text-align:left;color:#43188E;border:1px solid #e5e5e5;vertical-align:middle;padding:12px'>Product</th>
<th scope='col' style='text-align:left;color:#43188E;border:1px solid #e5e5e5;vertical-align:middle;padding:12px'>Quantity</th>
<th scope='col' style='text-align:left;color:#43188E;border:1px solid #e5e5e5;vertical-align:middle;padding:12px'>Price</th>
<th scope='col' style='text-align:left;color:#43188E;border:1px solid #e5e5e5;vertical-align:middle;padding:12px'>Total</th>
</tr>
</thead>
<tbody>";
while($row1 = mysqli_fetch_array($retval1))
{
	$orderid = $row1['orderid'];
	$recipe_image = $row1['recipe_image'];
	$recipe_name = $row1['name'];
	$recipe_price = number_format($row1['product_price'],2);
	$no_quantity = $row1['quantity'];
	$total = $no_quantity * $recipe_price;
	$total1 = number_format($total,2);
echo "
<tr>
<td style='text-align:left;vertical-align:middle;font-family:Helvetica Neue,Helvetica,Roboto,Arial,sans-serif;word-wrap:break-word;color:#636363;border:1px solid #e5e5e5;padding:12px'>$recipe_name</td>
<td style='text-align:left;vertical-align:middle;font-family:Helvetica Neue,Helvetica,Roboto,Arial,sans-serif;color:#636363;border:1px solid #e5e5e5;padding:12px'> $no_quantity</td>
<td style='text-align:left;vertical-align:middle;font-family:Helvetica Neue,Helvetica,Roboto,Arial,sans-serif;color:#636363;border:1px solid #e5e5e5;padding:12px'><span>₹ $recipe_price</span></td>
<td style='text-align:left;vertical-align:middle;font-family:Helvetica Neue,Helvetica,Roboto,Arial,sans-serif;color:#636363;border:1px solid #e5e5e5;padding:12px'><span>₹ $total1</span></td>
</tr>";
}

echo "</tbody>
<tfoot>
<tr>
<th scope='row' colspan='3' style='text-align:right;border-top-width:4px;color:#636363;border:1px solid #e5e5e5;vertical-align:middle;padding:12px'>Sub Total:</th>
<td style='text-align:left;border-top-width:4px;color:#636363;border:1px solid #e5e5e5;vertical-align:middle;padding:12px'>
<span>₹ $sub_total</span>
</td>
</tr>
<tr>
<th scope='row' colspan='3' style='text-align:right;color:#636363;border:1px solid #e5e5e5;vertical-align:middle;padding:12px'>Payment Method:</th>
<td style='text-align:left;color:#636363;border:1px solid #e5e5e5;vertical-align:middle;padding:12px'>$payment_method</td>
</tr>
<tr>
<th scope='row' colspan='3' style='text-align:right;color:#636363;border:1px solid #e5e5e5;vertical-align:middle;padding:12px'>Delivery Charge:</th>
<td style='text-align:left;color:#636363;border:1px solid #e5e5e5;vertical-align:middle;padding:12px'>₹ $delivery_charge</td>
</tr>
<tr>
<th scope='row' colspan='3' style='text-align:right;color:#636363;border:1px solid #e5e5e5;vertical-align:middle;padding:12px'>Packing Charge:</th>
<td style='text-align:left;color:#636363;border:1px solid #e5e5e5;vertical-align:middle;padding:12px'>₹ $packing_charge</td>
</tr>
<tr>
<th scope='row' colspan='3' style='text-align:right;color:#636363;border:1px solid #e5e5e5;vertical-align:middle;padding:12px'>Tax:</th>
<td style='text-align:left;color:#636363;border:1px solid #e5e5e5;vertical-align:middle;padding:12px'>Rs $tax_amount</td>
</tr>
<tr>
<th scope='row' colspan='3' style='text-align:right;color:#636363;border:1px solid #e5e5e5;vertical-align:middle;padding:12px'>Discount:</th>
<td style='text-align:left;color:#636363;border:1px solid #e5e5e5;vertical-align:middle;padding:12px'>Rs $offer_amount</td>
</tr>
<tr>
<th scope='row' colspan='3' style='text-align:right;color:#636363;border:1px solid #e5e5e5;vertical-align:middle;padding:12px'>Grand Total:</th>
<td style='text-align:left;color:#636363;border:1px solid #e5e5e5;vertical-align:middle;padding:12px'>
<span>₹ $total_amount</span>
</td>
</tr>
</tfoot>
</table>
</div>
<table cellspacing='0' cellpadding='0' style='width:100%;vertical-align:top;margin-bottom:5px;padding:0' border='0'>
<tbody>
<tr>
<td style='text-align:left;border:0;padding:0' valign='top' width='50%'>
<address style='padding:12px 12px 0;color:#636363;border:1px solid #e5e5e5'>
$username<br>$user_address_details<br><a href='tel:$mobile_number' target='_blank'>$mobile_number</a>												
<p style='margin:0 0 16px'><a href='mailto:$email' target='_blank'>$email</a></p>
</address>
</td>
</tr>
</tbody>
</table>
</div>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<tr>
<td align='center' valign='top'>
<table border='0' cellpadding='10' cellspacing='0' width='100%' id='m_8444486789857113272template_footer'>
<tbody>
<tr>
<td valign='top' style='padding:0'>
<table border='0' cellpadding='10' cellspacing='0' width='100%'>
<tbody>
<tr>
<td colspan='2' valign='middle' style='padding:0 48px 10px 48px;border:0;color:#c09bb9;font-family:Arial;font-size:12px;line-height:125%;text-align:center'>
<p style='margin-bottom: 0;'>Thank you for shopping with us!</p>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>"; 

?>

</body>
</html>