<?php
    include("importer.php");
    $todayDate = date('Y-m-d');    

    if(!empty($data->user_id)){
        $user_id = $data->user_id;

        $sql = "SELECT * FROM delivery_partner WHERE login_id='$user_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();

            $delivery_partner_latitude = $row['delivery_partner_latitude'];
            $delivery_partner_longitude = $row['delivery_partner_longitude'];
            $wallet = $row['wallet'];

            $sql = "SELECT * FROM orders WHERE delivery_partner_id='$user_id' AND order_status!='0' AND order_date='$today'";
            $result = $conn->query($sql);
            // if($result->num_rows > 0){
                $completed = $normal = $pick = $active = $dth = $pre_order = $my_salary = $my_tips = $cash_in_hand = 0;

                while($row = $result->fetch_assoc()){
                    if($row['order_type'] == 0){
                        if($row['order_status'] == 9){
                            $completed++;
                        } else{
                            $active++;
                            if($row['delivery_type'] == 0){
                                $normal++;
                            } else{
                                $pre_order++;
                            }
                        }
                    } else{
                        if($row['order_status'] == 9){
                            $completed++;
                        } else{
                            $pick++;
                        }
                    }
                    $my_salary += $row['delivery_boy_amount'];
                    $my_tips += $row['delivery_boy_tips'];
                }

               
                $totalMinutes =$decTime3= 0;
                $pastTiming = '';
            
                $sql = "SELECT * FROM online_status_history WHERE delivery_partner_id='$user_id' AND date='$todayDate'";
                $result = $conn->query($sql);
                if($result->num_rows > 0){
                    $i=0;
                    while($row=$result->fetch_assoc()){
                        if($row['status'] == '1'){
                            $pastTiming = $row['time'];
                        }else{
                            if($pastTiming){
                                $pastTiming1=$row['time'];
                                
                                $timeArr = explode(':', $pastTiming);
                                $decTime = ($timeArr[0]*60) + ($timeArr[1]) + ($timeArr[2]/60);

                                $timeArr1 = explode(':', $pastTiming1);
                                $decTime1 = ($timeArr1[0]*60) + ($timeArr1[1]) + ($timeArr1[2]/60);
                                 

                                $decTime2=abs($decTime-$decTime1);
                             
                                $decTime3+=$decTime2;

                                $hours = floor($decTime3 / 60);
                                $minutes = floor($decTime3 % 60);
                                $seconds = $decTime3 - (int)$decTime3;
                                $seconds = round($seconds * 60);

                                $totalMinutes=str_pad($hours, 2, "0", STR_PAD_LEFT) . ":" . str_pad($minutes, 2, "0", STR_PAD_LEFT) . ":" . str_pad($seconds, 2, "0", STR_PAD_LEFT);
                            }
                        }$i++;
                    } 
                }

                $sql1 = "SELECT COUNT(*) AS otherOrderCount FROM other_orders WHERE delivery_partner_id='$user_id' AND order_status!='0' AND order_status!='6' AND order_date='$todayDate'";
                $result1 = $conn->query($sql1);
                $row1 = $result1->fetch_assoc();

                http_response_code(200);
                $output['responseData']['completed_order'] = $completed;
                $output['responseData']['normal_order'] = $normal;
                $output['responseData']['pickup_order'] = $pick;
                $output['responseData']['pre_order'] = $pre_order;
                $output['responseData']['other_order'] = $row1['otherOrderCount'];
                if($totalMinutes){
                    $output['responseData']['login_hours']['hours'] = (int)date('H',strtotime($totalMinutes));
                    $output['responseData']['login_hours']['minutes'] = (int) date('i',strtotime($totalMinutes));
                } else{
                    $output['responseData']['login_hours']['hours'] = 0;
                    $output['responseData']['login_hours']['minutes'] = 0;
                }

                $output['responseData']['pre_order'] = $pre_order;
                $output['responseData']['cash_in_hand'] = $wallet;
                $output['responseData']['salary'] = $my_salary;
                $output['responseData']['my_tips'] = 0;
                // $output['responseData']['my_tips'] = $my_tips;
                $output['status'] = 'success';
                $output['message'] = 'Ok';
            // } else{
            //     http_response_code(404);
            //     $output['status'] = 'fail';
            //     $output['message'] = 'No orders found';
            //     $output['query'] = $sql;
            // }
        } else{
            http_response_code(403);
            $output['status'] = 'fail';
            $output['message'] = 'User not registered';
        }
    } else{
        http_response_code(400);
        $output['status'] = 'fail';
        $output['message'] = 'Bad Request';
    }

    echo json_encode($output);
?>