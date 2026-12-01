<?php
	include('include/connection.php');

	$pageName = 'Shop Status Report';
	$shopReportActivation = 'active';
	$shopReportToggle = 'true';	
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width,  initial-scale=1,  maximum-scale=1,  shrink-to-fit=no">
	<title>Shop Status Report | Moving Bazaar</title>
	<link rel="icon" type="image/x-icon" href="assets/img/favicon.png" />

	<link href="https://fonts.googleapis.com/css?family=Nunito:400, 600,700" rel="stylesheet">
	<link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
	<link href="assets/css/plugins.css" rel="stylesheet" type="text/css" />
	<link href="assets/css/manual.css" rel="stylesheet" type="text/css" />
	<link href="assets/css/elements/avatar.css" rel="stylesheet" type="text/css" />
	<link href="plugins/notification/snackbar/snackbar.min.css" rel="stylesheet" type="text/css" />

	<link rel="stylesheet" type="text/css" href="assets/css/tables/table-basic.css" />

	<link rel="stylesheet" type="text/css" href="plugins/table/datatable/datatables.css">
	<link rel="stylesheet" type="text/css" href="assets/css/forms/theme-checkbox-radio.css">
	<link rel="stylesheet" type="text/css" href="plugins/table/datatable/dt-global_style.css">

	<link href="assets/css/components/custom-modal.css" rel="stylesheet" type="text/css" />
	<link rel="stylesheet" href="plugins/font-icons/fontawesome/css/regular.css">
	<link rel="stylesheet" href="plugins/font-icons/fontawesome/css/fontawesome.css">
	<link href="assets/css/elements/breadcrumb.css" rel="stylesheet" type="text/css" />
	<link rel="stylesheet" type="text/css" href="assets/css/forms/switches.css">
</head>

<body class="sidebar-noneoverflow">
	<?php include('include/navbar.php') ?>
	<div class="main-container" id="container">
		<div class="overlay"></div>
		<div class="cs-overlay"></div>
		<div class="search-overlay"></div>

		<?php include('include/sidebar.php') ?>

		<div id="content" class="main-content">
			<div class="layout-px-spacing">
				<?php include('include/notification.php') ?>
				<div class="row">
					<div class="col-sm-12">
						<nav class="breadcrumb-two mt-4 mb-4" aria-label="breadcrumb">
							<ol class="breadcrumb">
								<?php
								if ($c_id != '') {
								?>
									<li class="breadcrumb-item"><a href="city.php">City</a></li>
									<?php
									if ($area_id != '') {
									?>
										<li class="breadcrumb-item"><a href="view-city.php?city_id=<?php echo $city['city_id'] ?>"><?php echo $city['city_name'] ?></a></li>
										<li class="breadcrumb-item active" aria-current="page"><a href="javascript:void(0);"><?php echo $area['area_name'] ?></a></li>
									<?php
									} else {
									?>
										<li class="breadcrumb-item"><a href="city-service.php?city_id=<?php echo $city['city_id'] ?>"><?php echo $city['city_name'] ?></a></li>
										<li class="breadcrumb-item active" aria-current="page"><a href="javascript:void(0);"><?php echo $service['service_name'] ?></a></li>
									<?php
									}
									?>
									<li class="breadcrumb-item" aria-current="page"><a href="javascript:void(0);">Shop Details</a></li>
									<?php
								} else {
									if ($ser_id != '') {
									?>
										<li class="breadcrumb-item"><a href="service.php">Service</a></li>
										<li class="breadcrumb-item active" aria-current="page"><a href="javascript:void(0);"><?php echo $service['service_name'] ?></a></li>
										<li class="breadcrumb-item" aria-current="page"><a href="javascript:void(0);">Shop Details</a></li>
								<?php
									}
								}
								?>
							</ol>
						</nav>
					</div>
				</div>
				<div class="row">
					<div class="col-sm-12">
						<div class="statbox widget box box-shadow">
							<div class="widget-header">
								<div class="row">
									<div class="col-xl-10 col-md-10 col-sm-10 col-10">
										<h4>All Shops</h4>
									</div>
								</div>
							</div>
							<div class="widget-content widget-content-area">
								<table id="zero-config" class="table dt-table-hover" style="width:100%">
									<thead>
										<tr>
											<th>Shop Name</th>
                                            <th>City</th>
                                            <th>Service</th>
											<th>Status</th>
										</tr>
									</thead>
									<tbody>
										<?php
                                        $sql = "SELECT * FROM shop";
										$resuult = $conn->query($sql);
										$count = 1;
										while ($row = $resuult->fetch_assoc()) {
											$status = $login_status = $shop_status = $exclusive = $top_brand = "";
											$login_id = $row['login_id'];
											$service_id = $row['service_id'];
											$owner_id = $row['owner_id'];

											$sql1 = "SELECT * FROM login WHERE login_id='$login_id'";
											$result1 = $conn->query($sql1);
											$row1 = $result1->fetch_assoc();

											$city_id = $row1['city_id'];

											$sql2 = "SELECT * FROM city WHERE city_id='$city_id'";
											$result2 = $conn->query($sql2);
											$row2 = $result2->fetch_assoc();

											$sql3 = "SELECT * FROM service WHERE service_id='$service_id'";
											$result3 = $conn->query($sql3);
											$row3 = $result3->fetch_assoc();

                                            if($row['shop_status'] == 1){
                                                $shop_status = "Active";
												$class = "btn btn-success";
                                            }else{
                                                $shop_status = "Deactive";
												$class = "btn btn-danger";
                                            }

										?>
											<tr>
												<td><a href="view-shop.php?login_id=<?php echo $row1['login_id']; ?>"><?php echo $row1['login_name']; ?></a></td>
                                                <td><?php echo $row2['city_name']; ?></td>
                                                <td><?php echo $row3['service_name']; ?></td>
                                                <td><button class="<?php echo $class;?>"><?php echo $shop_status;?></button></td>
                                            </tr>
                                            <?php
                                        }
										?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
			<?php include('include/footer.php') ?>
		</div>
	</div>

	<script src="assets/js/libs/jquery-3.1.1.min.js"></script>
	<script src="bootstrap/js/popper.min.js"></script>
	<script src="bootstrap/js/bootstrap.min.js"></script>
	<script src="plugins/perfect-scrollbar/perfect-scrollbar.min.js"></script>
	<script src="assets/js/app.js"></script>
	<script src="assets/js/manual.js"></script>
	<script>
		$(document).ready(function() {
			App.init();
		});
	</script>
	<script src="assets/js/custom.js"></script>
	<script src="assets/js/elements/custom-search.js"></script>
	<script src="plugins/notification/snackbar/snackbar.min.js"></script>
	<script src="assets/js/components/notification/custom-snackbar.js"></script>
	<script src="plugins/table/datatable/datatables.js"></script>
	<script>
		$('#zero-config').DataTable({
			"dom": "<'dt--top-section'<'row'<'col-12 col-sm-6 d-flex justify-content-sm-start justify-content-center'l><'col-12 col-sm-6 d-flex justify-content-sm-end justify-content-center mt-sm-0 mt-3'f>>>" +
				"<'table-responsive'tr>" +
				"<'dt--bottom-section d-sm-flex justify-content-sm-between text-center'<'dt--pages-count  mb-sm-0 mb-3'i><'dt--pagination'p>>",
			"oLanguage": {
				"oPaginate": {
					"sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>',
					"sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'
				},
				"sInfo": "Showing _END_ of _MAX_ records",
				"sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
				"sSearchPlaceholder": "Search...",
				"sLengthMenu": "Results :  _MENU_",
			},
			"stripeClasses": [],
			"lengthMenu": [7, 10, 20, 50],
			"pageLength": 7
		});
	</script>
</body>

</html>