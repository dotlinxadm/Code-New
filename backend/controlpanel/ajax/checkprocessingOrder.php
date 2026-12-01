<?php
    include('../include/connection.php');

    $sql = "SELECT * FROM orders WHERE order_status='2' ORDER BY order_id DESC";
    $result = $conn->query($sql);
    if($result->num_rows > 0){
        $i = 1;
        while($row = $result->fetch_assoc()){
            $user_id = $row['user_id'];

            $sql1 = "SELECT * FROM user WHERE user_id='$user_id'";
            $result1 = $conn->query($sql1);
            $row1 = $result1->fetch_assoc();
?>
            <tr>
                <td class="text-center"><?php echo $i++ ?></td>
                <td class="text-center">
                    <form method="post">
                        <input type="hidden" name="order_id" value="<?php echo $row["order_id"] ?>">
                        <button type="submit" class="btn btn-success p-2" name="ready" onclick="deliveryCheck(event,'<?php echo $row['order_id'] ?>')">
                            <span style="font-weight: 900">Ready</span>
                        </button>
                    </form>
                </td>
                <td class="text-center"><a href="view-order.php?id=<?php echo $row['order_id'] ?>"><?php echo $row['order_string'] ?></a></td>
                <td class="text-center"><?php echo date('d-m-Y', strtotime($row['booking_date'])) ?></td>
                <td class="text-center"><?php echo date('h:i A', strtotime($row['booking_time'])) ?></td>
                <td class="text-center"><?php echo $row1['user_name'] ?></td>
                <td class="text-center"><?php echo $row['user_address'] ?></td>
                <td class="text-center">
                    <select class="form-control" onchange="assignDelivery('<?php echo $row['order_id'] ?>',this.value)">
                        <option selected disabled>Select Deivery Partner</option>
                        <?php
                            $sql1 = "SELECT * FROM delivery_partner WHERE delivery_partner_online_status='1' AND delivery_partner_status='1'";
                            $result1 = $conn->query($sql1);
                            while($row1 = $result1->fetch_assoc()){
                                $s = '';
                                if($row['delivery_partner_id'] == $row1['delivery_partner_id']){
                                    $s = 'selected';
                                }
                        ?>
                                <option <?php echo $s ?> value="<?php echo $row1['delivery_partner_id'] ?>"><?php echo ucfirst($row1['delivery_partner_name']) ?></option>
                        <?php
                            }
                        ?>
                    </select>
                </td>
                <td class="text-center">₹ <?php echo $row['total_amount'] ?></td>
            </tr>
<?php
        }
    }
?>