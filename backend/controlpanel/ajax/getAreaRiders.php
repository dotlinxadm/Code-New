<?php
    include('../include/connection.php');

    if(isset($_POST['area'])){
		$area = $_POST["area"];

        $inner = $outer = '';

        for($j = 0;$j<count($area);$j++){
            $area_id = $area[$j];

            $sql = "SELECT 
                        login.*,
                        area.area_name
                    FROM 
                        login 
                    JOIN 
                        delivery_partner 
                    ON 
                        login.login_id = delivery_partner.login_id 
                    JOIN
                        area
                    ON
                        area.login_id = delivery_partner.area_id 
                    WHERE 
                        login.area_id = $area_id
                        AND
                        login.control = 3";
            $result = $conn->query($sql);
            if($result->num_rows){
                $i = 0;
                while($row = $result->fetch_assoc()){
                    $inner .= '<option value="'.$row['login_id'].'">'.$row['login_name'].'</option>';
                    $outer .= '<a tabindex="0" class="dropdown-item" data-original-index="'.$i.'"><span class="dropdown-item-inner " data-tokens="null" role="option" tabindex="0" aria-disabled="false" aria-selected="false"><span class="text">'.$row['login_name'].'</span><span class="  check-mark"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg></span></span></a>';
                    $i++;
                }
            }
        }

        $out['inner'] = $inner;
        $out['outer'] = $outer;

        echo json_encode($out);
	} else{
        $inner = $outer = '';

        $out['inner'] = $inner;
        $out['outer'] = $outer;

        echo json_encode($out);
    }
?>