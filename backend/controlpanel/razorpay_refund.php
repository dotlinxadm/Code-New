<?php
    include('include/connection.php');
    ini_set("display_errors","off");
    include('../api/onesignalUser.php');
    date_default_timezone_set("Asia/Dubai");

    require('razorpay/razorpay-php/Razorpay.php');

    use Razorpay\Api\Api;

    $date = date('Y-m-d');
    $time = date("H:i:s");

    if(isset($_POST['cancel'])){
        $order_id = $_POST['order_id'];
        $page = $_POST['page'];
        $cancel_reason = $_POST['cancel_reason'];

        $sql = "SELECT * FROM orders WHERE order_id='$order_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $order_string = $row['order_string'];
        $user_id = $row['user_id'];
        $order_wallet = $row['wallet_amount'];
        $payment_method = $row['payment_method'];
        $total_amount = $row['total_amount'];

        $sql5 = "SELECT * FROM user WHERE user_id='$user_id'";
        $result5 = $conn->query($sql5);
        $row5 = $result5->fetch_assoc();

        $user_name = $row5['user_name'];
        $fcm_key = $row5['user_fcm_token'];
        $user_wallet = $row5['wallet'];

        $title = 'Hi '.$user_name;
        // $res = sendnotificationToUser($user_id, $title, "Your order has been cancelled", '', $order_id, '0', '', 1);

        if($order_wallet){
            $sql = "SELECT wallet FROM user WHERE user_id='$user_id'";
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();

            $user_wallet1 = $row['wallet'];
            $new_wallet = $order_wallet + $user_wallet1;
            $sql = "INSERT INTO wallet_history (user_id,amount,date,time,order_id,commend) VALUES ('$user_id','$order_wallet','$date','$time','$order_id','Wallet amount refund')";
            if($conn->query($sql) === TRUE){
                $sql = "UPDATE user SET wallet='$new_wallet' WHERE user_id='$user_id'";
                if($conn->query($sql) === TRUE){
                    header("Location: $page.php?msg=Order Cancelled");
                }
            }
        }
        switch($control_id){
            case 0:
                $sql = "UPDATE orders SET order_status='0',cancel_reason='$cancel_reason',cancelled_by='Cancelled By Super Admin' WHERE order_id='$order_id'";
                break;
            case 1:
                $sql = "UPDATE orders SET order_status='0',cancel_reason='$cancel_reason',cancelled_by='Cancelled By City' WHERE order_id='$order_id'";
                break;
            case 2:
                $sql = "UPDATE orders SET order_status='0',cancel_reason='$cancel_reason',cancelled_by='Cancelled By Merchant' WHERE order_id='$order_id'";
                break;
            case 5:
                $sql = "UPDATE orders SET order_status='0',cancel_reason='$cancel_reason',cancelled_by='Cancelled By Area' WHERE order_id='$order_id'";
                break;
            case 7:
                $sql = "UPDATE orders SET order_status='0',cancel_reason='$cancel_reason',cancelled_by='Cancelled By Order Management' WHERE order_id='$order_id'";
                break;
            case 8:
                $sql = "UPDATE orders SET order_status='0',cancel_reason='$cancel_reason',cancelled_by='Cancelled By Delivery Management' WHERE order_id='$order_id'";
                break;
            case 10:
                $sql = "UPDATE orders SET order_status='0',cancel_reason='$cancel_reason',cancelled_by='Cancelled By Account Management' WHERE order_id='$order_id'";
                break;
            default:
                $sql = "UPDATE orders SET order_status='0',cancel_reason='$cancel_reason',cancelled_by='Cancelled By Others' WHERE order_id='$order_id'";
                break;
        }
        if($conn->query($sql)===TRUE){
            header("Location: $page.php?msg=Order Cancelled");
        }
    }

    if(isset($_POST['razorpay_refund'])){
        $order_id = $_POST['order_id'];
        $page = $_POST['page'];
        $cancel_reason = $_POST['cancel_reason'];

        $sql = "SELECT * FROM orders WHERE order_id='$order_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $order_string = $row['order_string'];
        $user_id = $row['user_id'];
        $total_amount = $row['total_amount'];
        $razorpay_payment_id = $row['razorpay_id'];
        $order_wallet = $row['wallet_amount'];

        $sql4 = "SELECT razorpay_merchant_id,razorpay_merchant_key FROM app_control WHERE app_control_id='1'";
        $result4 = $conn->query($sql4);
        $row4 = $result4->fetch_assoc();

        $razorpay_key = $row4['razorpay_merchant_id'];
        $razorpay_id = $row4['razorpay_merchant_key'];

        $api = new Api($razorpay_id,$razorpay_key);
        $payment = $api->payment->fetch($razorpay_payment_id);
        $refund_amount = $payment->refund(array("amount"=> $total_amount * 100));

        $sql5 = "SELECT * FROM user WHERE user_id='$user_id'";
        $result5 = $conn->query($sql5);
        $row5 = $result5->fetch_assoc();

        $user_name = $row5['user_name'];
        $fcm_key = $row5['user_fcm_token'];
        $user_wallet = $row5['wallet'];

        if($order_wallet){
            $new_wallet = $order_wallet + $user_wallet;
            $sql = "INSERT INTO wallet_history (user_id,amount,date,time,order_id,commend) VALUES ('$user_id','$order_wallet','$date','$time','$order_id','Wallet amount refund for $order_string')";
            if($conn->query($sql) === TRUE){
                $sql = "UPDATE user SET wallet='$new_wallet' WHERE user_id='$user_id'";
                if($conn->query($sql) === TRUE){
                    header("Location: $page.php?msg=Order cancelled!");
                }
            }
        }

        $title = 'Hi '.$user_name;
        $res = sendnotificationToUser($user_id, $title, "Your order has been cancelled", '', $order_id, '0', '', 1);

        switch($control_id){
            case 0:
                $sql = "UPDATE orders SET order_status='0',cancel_reason='$cancel_reason',cancelled_by='Cancelled By Super Admin' WHERE order_id='$order_id'";
                break;
            case 1:
                $sql = "UPDATE orders SET order_status='0',cancel_reason='$cancel_reason',cancelled_by='Cancelled By City' WHERE order_id='$order_id'";
                break;
            case 2:
                $sql = "UPDATE orders SET order_status='0',cancel_reason='$cancel_reason',cancelled_by='Cancelled By Merchant' WHERE order_id='$order_id'";
                break;
            case 5:
                $sql = "UPDATE orders SET order_status='0',cancel_reason='$cancel_reason',cancelled_by='Cancelled By Area' WHERE order_id='$order_id'";
                break;
            case 7:
                $sql = "UPDATE orders SET order_status='0',cancel_reason='$cancel_reason',cancelled_by='Cancelled By Order Management' WHERE order_id='$order_id'";
                break;
            case 8:
                $sql = "UPDATE orders SET order_status='0',cancel_reason='$cancel_reason',cancelled_by='Cancelled By Delivery Management' WHERE order_id='$order_id'";
                break;
            case 10:
                $sql = "UPDATE orders SET order_status='0',cancel_reason='$cancel_reason',cancelled_by='Cancelled By Account Management' WHERE order_id='$order_id'";
                break;
            default:
                $sql = "UPDATE orders SET order_status='0',cancel_reason='$cancel_reason',cancelled_by='Cancelled By Others' WHERE order_id='$order_id'";
                break;
        }
        if($conn->query($sql)===TRUE){
            header("Location: $page.php?msg=Order Cancelled");
        }
    }

    if(isset($_POST['wallet_refund'])){
        $order_id = $_POST['order_id'];
        $page = $_POST['page'];
        $cancel_reason = $_POST['cancel_reason'];

        $sql = "SELECT * FROM orders WHERE order_id='$order_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();

            $order_string = $row['order_string'];
            $user_id = $row['user_id'];
            $order_wallet = $row['wallet_amount'];
            $payment_method = $row['payment_method'];
            $total_amount = $row['total_amount'];

            $sql5 = "SELECT * FROM user WHERE user_id='$user_id'";
            $result5 = $conn->query($sql5);
            $row5 = $result5->fetch_assoc();

            $user_name = $row5['user_name'];
            $fcm_key = $row5['user_fcm_token'];
            $user_wallet = $row5['wallet'];

            $title = 'Hi '.$user_name;
            $res = sendnotificationToUser($user_id, $title, "Your order has been cancelled", '', $order_id, '0', '', 1);

            if($payment_method == 2 || $payment_method == 5 || $payment_method == 6){
                $razorpay_refund = $total_amount + $user_wallet;
                $sql = "INSERT INTO wallet_history (user_id,amount,date,time,order_id,commend) VALUES ('$user_id','$total_amount','$date','$time','$order_id','Refund for $order_string')";
                if($conn->query($sql) === TRUE){
                    $sql = "UPDATE user SET wallet='$razorpay_refund' WHERE user_id='$user_id'";
                    if($conn->query($sql) === TRUE){
                        header("Location: $page.php?msg=Order Cancelled");
                    }
                }
            }

            if($order_wallet){
                $sql = "SELECT wallet FROM user WHERE user_id='$user_id'";
                $result = $conn->query($sql);
                $row = $result->fetch_assoc();

                $user_wallet1 = $row['wallet'];
                $new_wallet = $order_wallet + $user_wallet1;
                $sql = "INSERT INTO wallet_history (user_id,amount,date,time,order_id,commend) VALUES ('$user_id','$order_wallet','$date','$time','$order_id','Wallet amount refund for $order_string')";
                if($conn->query($sql) === TRUE){
                    $sql = "UPDATE user SET wallet='$new_wallet' WHERE user_id='$user_id'";
                    if($conn->query($sql) === TRUE){
                        header("Location: $page.php?msg=Order Cancelled");
                    }
                }
            }

            switch($control_id){
                case 0:
                    $sql = "UPDATE orders SET order_status='0',cancel_reason='$cancel_reason',cancelled_by='Cancelled By Super Admin' WHERE order_id='$order_id'";
                    break;
                case 1:
                    $sql = "UPDATE orders SET order_status='0',cancel_reason='$cancel_reason',cancelled_by='Cancelled By City' WHERE order_id='$order_id'";
                    break;
                case 2:
                    $sql = "UPDATE orders SET order_status='0',cancel_reason='$cancel_reason',cancelled_by='Cancelled By Merchant' WHERE order_id='$order_id'";
                    break;
                case 5:
                    $sql = "UPDATE orders SET order_status='0',cancel_reason='$cancel_reason',cancelled_by='Cancelled By Area' WHERE order_id='$order_id'";
                    break;
                case 7:
                    $sql = "UPDATE orders SET order_status='0',cancel_reason='$cancel_reason',cancelled_by='Cancelled By Order Management' WHERE order_id='$order_id'";
                    break;
                case 8:
                    $sql = "UPDATE orders SET order_status='0',cancel_reason='$cancel_reason',cancelled_by='Cancelled By Delivery Management' WHERE order_id='$order_id'";
                    break;
                case 10:
                    $sql = "UPDATE orders SET order_status='0',cancel_reason='$cancel_reason',cancelled_by='Cancelled By Account Management' WHERE order_id='$order_id'";
                    break;
                default:
                    $sql = "UPDATE orders SET order_status='0',cancel_reason='$cancel_reason',cancelled_by='Cancelled By Others' WHERE order_id='$order_id'";
                    break;
            }
            if($conn->query($sql)===TRUE){
                header("Location: $page.php?msg=Order Cancelled");
            }
        }
    }
?>