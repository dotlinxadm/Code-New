<?php
    include("importer.php");
    $todayDate = date('Y-m-d');    

    if(!empty($data->user_id)){
        $user_id = $data->user_id;
        $from_date = $data->from_date;
        $to_date = $data->to_date;

        $pastTiming=$presentTime='';
        $totalMinutes =$decTime3= 0;
        $time_array = array();
        $sql = "SELECT * FROM delivery_partner WHERE login_id='$user_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();
            $sql = "SELECT * FROM online_status_history WHERE date BETWEEN '$from_date' AND '$to_date' AND delivery_partner_id='$user_id' ORDER BY online_status_history_id ASC";
            $result1 = $conn->query($sql);
            if($result1->num_rows > 0){
                $i=0;
                while($row=$result1->fetch_assoc()){
                    if($row['status'] == '1'){
                        $pastTiming = $row['time'];
                    }else{
                        if($pastTiming){
                            $presentTime=$row['time'];

                            $pastTimeing= date('h:i A',strtotime($pastTiming));
                            $presentTimeing= date('h:i A',strtotime($presentTime));
                           
                            $hours = $minutes = '';
                                                       
                            $timeArr = explode(':', $pastTiming);
                            $decTime = ($timeArr[0]*60) + ($timeArr[1]) + ($timeArr[2]/60);

                            $timeArr1 = explode(':', $presentTime);
                            $decTime1 = ($timeArr1[0]*60) + ($timeArr1[1]) + ($timeArr1[2]/60);
                             
                            $decTime2 = abs($decTime-$decTime1);
                            $hours = floor($decTime2 / 60);
                            $minutes = floor($decTime2 % 60);
                           
                            $time_array1 = array();
                            $time_array1['date'] = $row['date'];
                            $time_array1['inTime']= $pastTimeing;
                            $time_array1['outTime']= $presentTimeing;
                            $time_array1['diffrenceTime']['hours']= (int)$hours;
                            $time_array1['diffrenceTime']['minutes']= (int)$minutes;

                            array_push($time_array,$time_array1);
                            $pastTiming=$presentTime='';
                        }
                    }
                    $i++;
                }
                if($time_array){
                    $output['responseData'] =$time_array;

                    http_response_code(200);
                    $output['status'] = 'success';
                    $output['message'] = 'Ok';
                } else{
                    http_response_code(404);
                    $output['status'] = 'fail';
                    $output['message'] = 'No records found';
                }
            }else{
                http_response_code(404);
                $output['status'] = 'fail';
                $output['message'] = 'No records found';
            }
        } else {
            http_response_code(403);
            $output['status'] = 'fail';
            $output['message'] = 'User not registered';
       }
    }else{
        http_response_code(400);
        $output['status'] = 'fail';
        $output['message'] = 'Bad Request';
    }

    echo json_encode($output);
?>