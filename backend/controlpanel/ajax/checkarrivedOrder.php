<?php
    include('../include/connection.php');

    $sql = "SELECT * FROM orders WHERE order_status='1' ORDER BY order_id DESC";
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
                    <ul class="table-controls">
                        <li>
                            <a href="accept-order.php?id=<?php echo $row['order_id'] ?>" style="color: #8dbf42 !important;">
                                <svg style="color: #8dbf42 !important;" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check-circle"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                            </a>
                        </li>
                        <li>
                            <a data-toggle="modal" data-target="#deleteAdmin<?php echo $row['order_id'] ?>">
                                <svg style="color: red !important;" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x-circle"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
                            </a>
                            <div class="modal fade" id="deleteAdmin<?php echo $row['order_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="addAdminTitle" style="display: none;" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <form method="post">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="addAdminTitle">Cancel Order</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="modal-text">Are you sure to cancel this order <?php echo $row["order_string"] ?>!</p>
                                                <input type="hidden" name="order_id" value="<?php echo $row["order_id"] ?>">
                                            </div>
                                            <div class="modal-footer">
                                                <button class="btn" data-dismiss="modal"> No</button>
                                                <button type="submit" name="delete" class="btn btn-danger">Cancel</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                </td>
                <td class="text-center"><a href="view-order.php?id=<?php echo $row['order_id'] ?>"><?php echo $row['order_string'] ?></a></td>
                <td class="text-center"><?php echo date('d-m-Y', strtotime($row['booking_date'])) ?></td>
                <td class="text-center"><?php echo date('h:i A', strtotime($row['booking_time'])) ?></td>
                <td class="text-center"><?php echo $row1['user_name'] ?></td>
                <td class="text-center"><?php echo $row['user_address'] ?></td>
                <td class="text-center">₹ <?php echo $row['total_amount'] ?></td>
            </tr>
<?php
        }
    }
?>