<?php

	ini_set('display_errors','off');
    include("session.php");
	include("inc/dbconn.php");
	date_default_timezone_set("Asia/Dubai");
	require_once "Mail.php";
	include("date-calculator.php");

    $user = $_SESSION["username"];
    $today = date("Y-m-d");
	$date = $_REQUEST['date'];
	$shift = $_REQUEST['shift'];
	$location = $_REQUEST['location'];
	$primary_location = $_REQUEST['location'];

	if($date =="")
	{
		$date = $today;
	}
	
	if($shift =="" && $location =="")
	{
		$sql = "SELECT * FROM employee WHERE estatus='Active'";
		$sql2 = "SELECT * FROM attendance WHERE date='$date' AND attendance_status!='0'";
		$sql4 = "SELECT * FROM leave_date WHERE date='$date' AND status='1'";
	}else{
		if($location =="")
		{
			$sql = "SELECT * FROM employee WHERE estatus='Active' AND shift='$shift'";
			$sql2 = "SELECT * FROM attendance WHERE date='$date' AND shift='$shift' AND attendance_status!='0'";
			$sql4 = "SELECT * FROM leave_date WHERE date='$date' AND status='1' AND shift='$shift'";
		}else{
			$sql = "SELECT * FROM employee WHERE estatus='Active' AND location='$location'";
			$sql2 = "SELECT * FROM attendance WHERE date='$date' AND attendance_status!='0' AND primary_location='$location'";
			$sql4 = "SELECT * FROM leave_date WHERE date='$date' AND status='1' AND primary_locations='$location'";
		}
	}
	$result = $conn->query($sql);
	$num_employees = $result->num_rows;

	$result2 = $conn->query($sql2);
	$num_present = $result2->num_rows;

	$num_absent = $num_employees-$num_present;
    
    $result4 = $conn->query($sql4);
    $inform_count = $un_inform = $compoff = 0;
    while($row4 = $result4->fetch_assoc())
    {
        $leave_id = $row4['leave_id'];

        $sql5 = "SELECT * FROM leave_list WHERE id='$leave_id'";
        $result5 = $conn->query($sql5);
        $row5 = $result5->fetch_assoc();

        if($row5['leave_type']=="Informed")
        {
            $inform_count++;
        }
    }

	if(isset($_POST['search']))
	{
		$date = $_POST['date'];
		$shift = $_POST['shift'];
		$location = $_POST['location'];

		header("location: attendance-report-new.php?date=$date&shift=$shift&location=$location");
	}
	
?>



<!DOCTYPE html>
<html lang="en">
<head>

	<!-- META ============================================= -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="keywords" content="" />
	<meta name="author" content="" />
	<meta name="robots" content="" />
	
	<!-- DESCRIPTION -->
	<meta name="description" content="Add Project | TIME SHEET" />
	
	<!-- OG -->
	<meta property="og:title" content="Add Project | TIME SHEET" />
	<meta property="og:description" content="Add Project | TIME SHEET" />
	<meta property="og:image" content="" />
	<meta name="format-detection" content="telephone=no">
	
	<!-- FAVICONS ICON ============================================= -->
	<link rel="icon" href="../assets/assets/images/favicon.ico" type="image/x-icon" />
	<link rel="shortcut icon" type="image/x-icon" href="../assets/images/favicon.ico" />

	<link rel="stylesheet" type="text/css" href="../assets/vendors/datatables/bootstrap.css">
	<link rel="stylesheet" type="text/css" href="../assets/vendors/datatables/dataTables.bootstrap4.min.css">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css">
	
	<!-- PAGE TITLE HERE ============================================= -->
	<title>Add Radius | TIME SHEET</title>
	
	<!-- MOBILE SPECIFIC ============================================= -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	
	<!--[if lt IE 9]>
	<script src="../assets/js/html5shiv.min.js"></script>
	<script src="../assets/js/respond.min.js"></script>
	<![endif]-->
	
	<!-- All PLUGINS CSS ============================================= -->
	<link rel="stylesheet" type="text/css" href="../assets/css/assets.css">
	<link rel="stylesheet" type="text/css" href="../assets/vendors/calendar/fullcalendar.css">
	
	<!-- TYPOGRAPHY ============================================= -->
	<link rel="stylesheet" type="text/css" href="../assets/css/typography.css">
	
	<!-- SHORTCODES ============================================= -->
	<link rel="stylesheet" type="text/css" href="../assets/css/shortcodes/shortcodes.css">
	
	<!-- STYLESHEETS ============================================= -->
	<link rel="stylesheet" type="text/css" href="../assets/css/style.css">
	<link rel="stylesheet" type="text/css" href="../assets/css/dashboard.css">
	<link class="skin" rel="stylesheet" type="text/css" href="../assets/css/color/color-1.css">

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css">

	<style>
        body 
        {
            font-family: Rubik;font-size: 16px;
        }
        .ttr-sidebar-navi a 
        {
            text-decoration: none !important;
        }

        .bootstrap-select.btn-group .dropdown-menu li a 
        {
            color: #000;
        }
        .form-control 
        {
			box-shadow: none;
			height: 40px !important;
			font-size: 13px;
			line-height: 20px;
			padding: 9px 12px;
			border-radius: 0;
		}
        select.selectpicker1 option
        {
            font-size: 16px;
        }
		.select2-container--default .select2-selection--single .select2-selection__rendered 
		{
			color: #444;
			line-height: 40px;
			height : 40px;
		}

		.select2-container .select2-selection--single .select2-selection__rendered 
		{
			display: block;
			padding: 9px 12px;
			overflow: hidden;
			text-overflow: ellipsis;
			white-space: nowrap;
		}
		.select2-container--default .select2-selection--single 
		{
			height : 40px !important; 
			background-color: #fff !important;
			border-radius: 0px !important;
		}
		.btns
		{
			width : 50px;
			color : #fff;
			background-color : green;
		}
		.hide1
		{
			display : none;
		}
		select option:disabled
		{
			background-color: #EEEEEE;
			font-weight: bold;
		}
		.breadcrumb-title{
			font-family: Segoe UI;
			font-style: normal;
			font-weight: bold;
			font-size: 22px;
			line-height: 40px;
			/* identical to box height */
			display: flex;
			align-items: center;
			text-transform: capitalize;
			/* Dark Blue */
			color: #254C9E;
		}
		.widget-box{
			border:none !important;
		}
		.col-form-label{
			font-family: Segoe UI !important;
			font-style: normal !important;
			font-weight: 600 !important;
			font-size: 14px !important;
			line-height: 21px !important;

			/* #828282 */

			color: #828282 !important;

		}
		select{
			font-family: Segoe UI !important;
			font-style: normal !important;
			background: #FFFFFF !important;
			border: 1px solid #E9E9E9 !important;
			box-sizing: border-box !important;
			border-radius: 4px !important;
		}
		time{
			font-family: Segoe UI !important;
			font-style: normal !important;
			background: #FFFFFF !important;
			border: 1px solid #E9E9E9 !important;
			box-sizing: border-box !important;
			border-radius: 4px !important;
		}
		.btn{
			background: #00773C;
			border-radius: 4px;
			font-family: Segoe UI;
			font-style: normal;
			font-weight: 600;
			font-size: 14px;
			line-height: 21px;
			text-transform: capitalize;
			color: #FFFFFF;
			border: none !important;
		}
		div.dataTables_wrapper div.dataTables_length label {
			display: none !important;
		}
		div.table-responsive > div.dataTables_wrapper > div.row {
			background: white !important;
			border-bottom:  0.5px solid #C4C4C4;
		}
		#dataTableExample1_previous{
			font-family: Segoe UI !important;
			font-style: normal !important;
			font-weight: normal !important;
			font-size: 16px !important;
			line-height: 21px !important;

			/* Dark Green */

			color: #00773C !important;
		}
		#dataTableExample1_next{
			font-family: Segoe UI !important;
			font-style: normal !important;
			font-weight: normal !important;
			font-size: 16px !important;
			line-height: 21px !important;

			/* Dark Green */

			color: #00773C !important;
		}
		tr:nth-child(even) {
            background-color: #FFFFFF;
        }
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #FAFAFA;
        }
		.table.dataTable thead .sorting:after, table.dataTable thead .sorting_asc:after, table.dataTable thead .sorting_desc:after, table.dataTable thead .sorting_asc_disabled:after, table.dataTable thead .sorting_desc_disabled:after{
			display: none;
		}
		.table.dataTable thead .sorting:before, table.dataTable thead .sorting_asc:before, table.dataTable thead .sorting_desc:before, table.dataTable thead .sorting_asc_disabled:before, table.dataTable thead .sorting_desc_disabled:before {
			display : none;
		}
		b{
            color: #828282, 100%;
            font-family: Segoe UI;
            font-style: normal;
            font-weight: bold;
            font-size: 12px;
        }
		.dataTables_info{
			font-family: Segoe UI !important;
			font-style: normal !important;
			font-weight: normal !important;
			font-size: 16px !important;
			line-height: 21px !important;
			color: red  !important;
		}
		.demo{
			width: fit-content;
			margin:  0px !important;
			padding-left: 20px !important;
			padding-right: 20px !important;
			font-family: Segoe UI;
			font-style: normal;
			font-weight: bold;
			font-size: 14px;
			line-height: 19px;
			/* identical to box height */

			text-transform: capitalize;

			color: #FFFFFF;
		}
		.dataTables_info, .paginate_button {
			font-family: Segoe UI !important;
			font-style: normal !important;
			font-weight: normal !important;
			font-size: 16px !important;
			line-height: 21px !important;
			color: #939393 !important;
		}
		.widget-box{
            border-radius: 10px;
        }
		#heading{
			font-family: Segoe UI;
			font-style: normal;
			font-weight: bold;
			font-size: 28px;
			line-height: 40px;
			/* identical to box height */

			display: flex;
			align-items: center;
			text-transform: capitalize;

			/* Dark Blue */

			color: #254C9E;
		}
		.dataTables_filter > label{
			color: #fff !important;
		}
		.dataTables_info, .paginate_button{
			color: #fff !important;
		}
		.current{
			color: black !important;
			border: none !important;

		}
		.table-responsive {
			overflow: hidden;
			border:  0.5px solid #C4C4C4 !important;
			border-radius: 10px;
		}
		.card{
			border: none;
		}
		#dataTableExample1_previous {
			font-family: Segoe UI !important;
			font-style: normal !important;
			font-weight: normal !important;
			font-size: 16px !important;
			line-height: 21px !important;
			color: #00773C !important;
		}
		#dataTableExample1_next {
			font-family: Segoe UI !important;
			font-style: normal !important;
			font-weight: normal !important;
			font-size: 16px !important;
			line-height: 21px !important;
			color: #00773C !important;
		}
		.dataTables_paginate a.paginate_button {
			padding: 2px 10px;
			font-size: 13px;
			border: 0.5px solid #c6d2d9;
			border-radius: 50px;
			cursor: pointer;
			margin: 0px 5px;
			color: #999;
		}
		.dataTables_paginate a.current {
			background: #fff;
			color: #999;
		}
		table thead th {
			font-family: Segoe UI !important;
			font-style: normal !important;
			font-weight: 600 !important;
			font-size: 14px !important;
			color: #828282 !important;		
		}
		.project{
			font-family: Segoe UI;
			font-style: normal;
			font-weight: 600;
			font-size: 14px;
			line-height: 21px;
			display: flex;
			align-items: center;

			/* Light Blue */

			color: #00AAEB;
		}
		.data{
			font-family: Segoe UI;
			font-style: normal;
			font-weight: normal;
			font-size: 16px;
			line-height: 21px;

			/* Text */

			color: #272727;
		}
		<style>
        .modal {
            display: none; /* Hidden by default */
            position: fixed; /* Stay in place */
            z-index: 1; /* Sit on top */
            left: 0;
            top: 0;
            width: 100%; /* Full width */
            height: 100%; /* Full height */
            overflow: auto; /* Enable scroll if needed */
            background-color: rgb(0,0,0); /* Fallback color */
            background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
        }

            /* Modal Content/Box */
            .modal-content {
            background-color: #fefefe;
            margin-left: 24%; /* 15% from the top and centered */
            margin-top: 5%;
            padding: 20px;
            border: 1px solid #888;
            width: 75%; /* Could be more or less, depending on screen size */
        }

            /* The Close Button */
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

            .close:hover,
            .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }
        .chart{
            cursor: pointer;
        }
        #header{
            background: #FF9800;
            color: white;
        }
        .chart_heading{
            font-size: 20px;
            font-family: Segoe UI;
            font-weight: 600;
        }
        .total-application{
            background-color: #9C27B0 !important;
        }
        .hired{
            background-color: #8DC63F;
        }
        .interview{
            background-color: #E91E63;
        }
        .rejected{
            background-color: #FF9800;
        }
        .widget-card {
            padding: 6px !important;
        }
        h4{
            font-family: Segoe UI;
            font-style: normal;
            font-weight: 600;
            font-size: 14px !important;
            line-height: 21px;
            text-transform: capitalize;

            color: #FFFFFF;
        }
        #downloadLink{
            text-decoration: none;
        }
        span{
            margin-right: 4px;
        }
        .head-sec{
            padding: 9px;
            padding-bottom: 0px;
            border: 1px solid #F2F2F2;
        }
        .chart{
            border: 1px solid #F2F2F2;
        }
        .chart-title{
            font-family: Segoe UI;
            font-style: normal;
            font-weight: 600;
            font-size: 16px;
            line-height: 21px;
            text-transform: capitalize;

            /* Gray 1 */

            color: #333333;
        }
		.dataTables_info, .paginate_button {
			color: black !important;
		}


	</style>
	<script>
	function Save()
	{
		var pname = document.getElementById("pname").value;
		var pid = document.getElementById("pid").value;
		var pdivision = document.getElementById("pdivision").value;
		var pbudget = document.getElementById("pbudget").value;
		if(pname == "")
		{
			$("#pname").css("border", "1px solid red");
        	return false;
		}
		if(pid == "")
		{
			$("#pid").css("border", "1px solid red");
        	return false;
		}
		if(pdivision == "")
		{
			$("#pdivision").css("border", "1px solid red");
        	return false;
		}
		if(pbudget == "")
		{
			$("#pbudget").css("border", "1px solid red");
        	return false;
		}

	}

</script>
	
</head>
<body class="ttr-opened-sidebar ttr-pinned-sidebar">
	
	<!-- header start -->
	<?php include_once("inc/header.php");?>
	<!-- header end -->
	<!-- Left sidebar menu start -->
	<?php include_once("inc/sidebar.php");?>
	<!-- Left sidebar menu end -->

	<!--Main container start -->
	<main class="ttr-wrapper">
		<div class="container-fluid">	
		
			<div class="db-breadcrumb row">
				<div class="col-sm-10">
					<h4 class="breadcrumb-title">Today Attendance Report</h4>
				</div>
			</div>

			<div class="row m-b30">
				<div class="col-lg-12 ">
					<div class="widget-box">
						<div class="widget-inner">
							<form class="edit-profile" method="post">
								<div class="">
									<div class="form-group row">
										<div class="col-sm-12">
											<select name="location" class="form-control">
                                                <option value selected disabled>Select Location</option>
                                                <?php
                                                    $sql2 = "SELECT * FROM primary_locations ORDER BY location_name ASC";
                                                    $result2 = $conn->query($sql2);
                                                    while($row2 = $result2->fetch_assoc())
                                                    {
                                                        ?>
                                                            <option value="<?php echo $row2['location_name'];?>"><?php echo $row2['location_name'];?></option>
                                                        <?php
                                                    }
                                                ?>
                                            </select>
										</div>
									</div>
									<div class="form-group row">
										<div class="col-sm-6">
											<input type="date" name="date" class="form-control" value="<?php echo $date;?>">
										</div>
										<div class="col-sm-6">
											<select name="shift" class="form-control">
												<option value selected disabled>Select Shift</option>
												<?php
													$sql = "SELECT * FROM shift ORDER BY name ASC";
													$result = $conn->query($sql);
													while($row = $result->fetch_assoc())
													{
														$selected_shift = "";
														if($row['id'] == $shift)
														{
															$selected_shift = "selected";
														}
														?>
															<option value="<?php echo $row['id'];?>" <?php echo $selected_shift;?>><?php echo $row['name'];?> - (<?php echo date('h:i A', strtotime($row['intime'])).' - '.date('h:i A', strtotime($row['outtime']));?>)</option>
														<?php
													}
												?>
											</select>
										</div>
									</div>
									<div class="form-group row">

										<div class="col-sm-10"></div>

										<div class="col-sm-2">
											<input type="submit" name="search" class="btn" value="Search" style="float: right">
										</div>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>

			<div class="row m-b30">
				<div class="col-lg-12 m-t30">
                    <div class="col-md-6 col-lg-4 col-xl-4 col-sm-6 col-12">
                        <a href="" id="downloadLink" class="total-application">
                            <div class="widget-card total-application">					 
                                <div class="wc-item">
                                    <h4 class="wc-title">
                                        <img src="../assets/images/page-icons/document.png" alt="" class="icon">Total Employee<span class="counter" style="float:right;margin-top:22px !important;"><?php echo $num_employees;?></span>
                                    </h4>
                                </div>				      
                            </div>
                        </a>
                    </div>
                    <div class="col-md-6 col-lg-4 col-xl-4 col-sm-6 col-12">
                        <a href="" id="downloadLink" class="total-application">
                            <div class="widget-card total-application">					 
                                <div class="wc-item">
                                    <h4 class="wc-title">
                                        <img src="../assets/images/page-icons/document.png" alt="" class="icon">Total Present<span class="counter" style="float:right;margin-top:22px !important;"><?php echo $num_present;?></span>
                                    </h4>
                                </div>				      
                            </div>
                        </a>
                    </div>
                    <div class="col-md-6 col-lg-4 col-xl-4 col-sm-6 col-12">
                        <a href="" id="downloadLink">
                            <div class="widget-card interview">					 
                                <div class="wc-item ">
                                    <h4 class="wc-title">
                                        <img src="../assets/images/page-icons/person.png" alt="" class="icon">Total Absent<span class="counter" style="float:right;margin-top:22px !important;"><?php echo $num_absent;?></span>
                                    </h4>
                                </div>				      
                            </div>
                        </a>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-6 col-sm-6 col-12">
                        <a href="" id="downloadLink">
                            <div class="widget-card rejected">					 
                                <div class="wc-item">
                                    <h4 class="wc-title">
                                        <img src="../assets/images/page-icons/like.png" alt="" class="icon">Informed Leave<span class="counter" style="float:right;margin-top:22px !important;"><?php echo $inform_count;?></span>
                                    </h4>
                                </div>				      
                            </div>
                        </a>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-6 col-sm-6 col-12">
                        <a href="" id="downloadLink">
                            <div class="widget-card hired">					 
                                <div class="wc-item">
                                    <h4 class="wc-title">
                                        <img src="../assets/images/page-icons/DISLIKE.png" alt="" class="icon">Un-Informed Leave<span class="counter" style="float:right;margin-top:22px !important;"><?php echo $num_absent-$inform_count;?></span>
                                    </h4>
                                </div>				      
                            </div>
                        </a>
                    </div>
				</div>
			</div>
		</div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 m-b30">
                <div class="card">
                    <div class="card-content">
                        <div class="table-responsive">
                            <table id="dataTableExample1" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th><b>S.NO</b></th>
                                        <th style="text-align:left;"><b>Employee Name</b></th>
                                        <th style="text-align:left;"><b>Employee ID</b></th>
                                        <th style="text-align:left;"><b>Shift</b></th>
                                        <th style="text-align:left;"><center><b>Location</b></center></th>
                                        <th style="text-align:left;"><center><b>Punch in time</b></center></th>
                                        <th style="text-align:left;"><center><b>Punch out time</b></center></th>
                                        <th style="text-align:left;"><center><b>Delay Time</b></center></th>
                                        <th style="text-align:left;"><center><b>Working Hourse</b></center></th>
                                        <th style="text-align:left;"><center><b>Attendance Status</b></center></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if($shift == "" && $primary_location =="")
                                    {
                                        $sql6 = "SELECT * FROM employee WHERE estatus='Active'";
                                    }else{
                                        if($primary_location =="")
                                        {
                                            $sql6 = "SELECT * FROM employee WHERE shift='$shift' AND estatus='Active'";
                                        }else{
                                            $sql6 = "SELECT * FROM employee WHERE location='$primary_location' AND estatus='Active'";
                                        }
                                    }
                                    $result6 = $conn->query($sql6);
                                    $sno = 1;
                                    while($row6 = $result6->fetch_assoc())
                                    {
                                        $emp_id = $row6['id'];
                                        $shift_id = $row6['shift'];
                                        $name = $row6['name'];
                                        $user_id = $row6['userid'];
                                        $attendance_status = $intime = $outtime = $delay_time = $working_hrs = $sub_location = "N/A";

                                        $sql3 = "SELECT * FROM shift WHERE id='$shift_id'";
                                        $result3 = $conn->query($sql3);
                                        $row3 = $result3->fetch_assoc();

										$shift_name = $row3['name'];
                                        
                                        $sql = "SELECT * FROM attendance WHERE date='$date' AND userid='$emp_id'";
                                        $result = $conn->query($sql);
                                        if($result->num_rows > 0)
                                        {
										
                                            $row = $result->fetch_assoc();
                                        
                                            $userid = $row['userid'];
                                            $punch_in_location = $row['location'];
											$intime = $row['intime'];
											$outtime = $row['outtime'];
											$delay_time = $row['delay_time'];
											$working_hrs = $row['working_hrs'];
    
                                            $sql2 = "SELECT * FROM location WHERE id='$punch_in_location'";
                                            $result2 = $conn->query($sql2);
                                            $row2 = $result2->fetch_assoc();

											$sub_location = $row2['sub_location'];
    
                                            if($row['outtime'] != null)
                                            {
                                                switch($row['attendance_status'])
                                                {
                                                    case '0':
                                                        $attendance_status = "Absent";
                                                        break;
                                                    case '0.5':
                                                        $attendance_status = "Half Day";
                                                        break;
                                                    case '1':
                                                        $attendance_status = "Full Day";
                                                        break;
                                                }
    
                                            }else{
                                                $attendance_status = "Pending";
                                            }
                                        }else{
                                            $attendance_status = "Absent";
                                        }
                                        
                                        ?>
                                            <tr>
                                                <td><center><?php echo $sno++;?></center></td>
                                                <td><center><?php echo $name;?></center></td>
                                                <td><center><?php echo $user_id;?></center></td>
                                                <td><center><?php echo $shift_name;?></center></td>
                                                <td><center><?php echo $sub_location;?></center></td>
                                                <td><center><?php echo $intime;?></center></td>
                                                <td><center><?php echo $outtime;?></center></td>
                                                <td><center><?php echo $delay_time;?></center></td>
                                                <td><center><?php echo $working_hrs;?></center></td>
                                                <td><center><?php echo $attendance_status;?></center></td>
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
	</main>
	<div class="ttr-overlay"></div>

<!-- External JavaScripts -->
<script src="../assets/js/jquery.min.js"></script>
<script src="../assets/vendors/datatables/dataTables.bootstrap4.min.js"></script>
<script src="../assets/vendors/datatables/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.print.min.js"></script>
<script src="../assets/js/admin.js"></script>

<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.7.5/js/bootstrap-select.min.js"></script>

<script>
$(function() {
setTimeout(function() { $("#hideDiv").fadeOut(1500); }, 5000)
})
</script>
<script>
// Start of jquery datatable
	$('#dataTableExample1').DataTable({
		"dom": 'Bfrtip',
		"buttons": [
			'excel'
		],
		"iDisplayLength": 50
	});
	
	function get(date)
	{
		window.location.replace('http://localhost/timesheet/attendance-report.php?date='+date);
	}
</script>
</body>
</html>