<?php 
    include('include/connection.php');
    date_default_timezone_set("Asia/Dubai");
    $today = date("Y-m-d");

    $fdate = $tdate = date('Y-m-d');
 
    // Filter the excel data 
    function filterData(&$str){ 
        $str = preg_replace("/\t/", "\\t", $str); 
        $str = preg_replace("/\r?\n/", "\\n", $str); 
        if(strstr($str, '"')) $str = '"' . str_replace('"', '""', $str) . '"'; 
    } 
    
    if(isset($_POST['export_daily_report'])){
        if(!empty($_POST["fdate"])){
            $fdate = $_POST["fdate"];
        }
        if(!empty($_POST["tdate"])){
            $tdate = $_POST["tdate"];
        }
 
        $fileName = "daily_report.xls"; 

        $fields = array('Order ID', 'Merchant', 'City', 'User Name', 'Mobile Number', 'Address', 'Total Amount', 'Delivery Mode', 'Order Date', 'Registered Date'); 
        
        // Display column names as first row 
        $excelData = implode("\t", array_values($fields)) . "\n"; 

        if($control_id == 0){
            $sql = "SELECT 
                        orders.order_string,
                        orders.shop_id,
                        city.city_name,
                        user.user_name,
                        user.user_phone_number,
                        orders.user_address_details,
                        orders.total_amount,
                        payment_mode.payment_mode_name,
                        orders.order_date,
                        user.user_registration_date
                    FROM 
                        orders 
                    JOIN
                        user
                    ON
                        user.user_id = orders.user_id
                    JOIN
                        city
                    ON
                        city.city_id = orders.city_id
                    JOIN
                        payment_mode
                    ON
                        payment_mode.payment_mode_id = orders.payment_method
                    WHERE 
                        orders.order_date BETWEEN '$fdate' AND '$tdate'
                    AND 
                        order_status='9'";
        }else{
            if($control_id == 1){
                $sql = "SELECT 
                        orders.order_string,
                        orders.shop_id,
                        city.city_name,
                        user.user_name,
                        user.user_phone_number,
                        orders.user_address_details,
                        orders.total_amount,
                        payment_mode.payment_mode_name,
                        orders.order_date,
                        user.user_registration_date
                    FROM 
                        orders 
                    JOIN
                        user
                    ON
                        user.user_id = orders.user_id
                    JOIN
                        city
                    ON
                        city.city_id = orders.city_id
                    JOIN
                        payment_mode
                    ON
                        payment_mode.payment_mode_id = orders.payment_method
                    WHERE 
                        orders.order_date BETWEEN '$fdate' AND '$tdate'
                    AND
                        orders.city_id='$login_city_id'
                    AND 
                        order_status='9'";
            }else{
                $sql = "SELECT 
                        orders.order_string,
                        orders.shop_id,
                        city.city_name,
                        user.user_name,
                        user.user_phone_number,
                        orders.user_address_details,
                        orders.total_amount,
                        payment_mode.payment_mode_name,
                        orders.order_date,
                        user.user_registration_date
                    FROM 
                        orders 
                    JOIN
                        user
                    ON
                        user.user_id = orders.user_id
                    JOIN
                        city
                    ON
                        city.city_id = orders.city_id
                    JOIN
                        payment_mode
                    ON
                        payment_mode.payment_mode_id = orders.payment_method
                    WHERE 
                        orders.order_date BETWEEN '$fdate' AND '$tdate'
                    AND
                        orders.area_id='$login_id'
                    AND 
                        order_status='9'";
            }
        }
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                $shop_id = $row['shop_id'];
                $order_date = date('d-m-Y', strtotime($row['order_date']));
                $user_registration_date = date('d-m-Y', strtotime($row['user_registration_date']));

                $sql1 = "SELECT login_name FROM login WHERE login_id='$shop_id'";
                $result1 = $conn->query($sql1);
                $row1 = $result1->fetch_assoc();

                $lineData = array($row['order_string'], $row1['login_name'], $row['city_name'], $row['user_name'], $row['user_phone_number'], $row['user_address_details'], $row['total_amount'], $row['payment_mode_name'], $order_date, $user_registration_date); 
                array_walk($lineData, 'filterData'); 
                $excelData .= implode("\t", array_values($lineData)) . "\n"; 
            } 
        }else{ 
            // $excelData .= 'No records found...'. "\n"; 
            header("Location: daily-report.php?msg=No records for the selected date");
        } 
        
        // Headers for download 
        header("Content-Type: application/vnd.ms-excel"); 
        header("Content-Disposition: attachment; filename=\"$fileName\""); 
        
        // Render excel data 
        echo $excelData; 
        
        exit;
    }
?>