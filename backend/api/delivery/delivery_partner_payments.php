<?php
    include("importer.php");

    if(!empty($data->user_id)){
        $user_id = $data->user_id;
        
        $i = $total_amt = 0;

        // $sql = "SELECT * FROM delivery_partner_payment";
        // $result = $conn->query($sql);
        // while($row = $result->fetch_assoc()){
        //     $output['responseData'][$i]['payment_id'] = $row['payment_id'];
        //     $output['responseData'][$i]['date'] = $row['date'];
        //     $output['responseData'][$i]['amount'] = $row['amount'];
        //     $total_amt += $row['amount'];

        //     $i++;
        // }

        $output['responseData'] = [];
        $output['status'] = "success";
        $output['message'] = "Payment found";
        $output['total_amt'] = 0;

        echo json_encode($output);
    }
?>