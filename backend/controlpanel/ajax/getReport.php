<?php
    include('../include/connection.php');

    if(!empty($_POST['value']))
    {
        $value = $_POST['value'];

        if($value == 1)
        {
            $week_end = date('Y-m-d');
            $week_start = date('Y-m-d', strtotime("-6 days", strtotime($week_end)));
            $title = "This Week";
        }else{
            if($value == 2){
                $week_end = date('Y-m-d');
                $week_start = date('Y-m-d', strtotime("-14 days", strtotime($week_end)));
                $week_end = date('Y-m-d', strtotime("+6 days", strtotime($week_start)));
                $title = "Last Week";
            }else{
                $week_start = date('Y-m-01');
                $week_end = date('Y-m-d');
                $title = "This Month";
            }
        }

        $sql = "SELECT SUM(total_amount) AS total_sales FROM orders WHERE order_status='5' AND order_date BETWEEN '$week_start' AND '$week_end'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        ?>
            <p class="value">₹ <?php echo number_format($row['total_sales']);?> <span><?php echo $title;?></span> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trending-up"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline><polyline points="17 6 23 6 23 12"></polyline></svg></p>
        <?php
    }

?>