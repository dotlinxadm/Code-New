<?php
    ini_set('display_errors','off');
    include("session.php");
    include("inc/dbconn.php");

    $message="";

    if(isset($_POST['save']))
    {
        $file = $_FILES['xl']['tmp_name'];
        $date = $_POST['date'];

        $handle = fopen($file, "r");
        $c = 0;
        while(($filesop = fgetcsv($handle, 1000, ",")) !== false)
        {
            $emp_id = $filesop[0];
            $Pay_Mode = $filesop[1];
            $Bank_Name = $filesop[2];
            $ac_no = $filesop[3];
            $ESIC_ID = $filesop[4];
            $pf_id = $filesop[5];
            $PF_UAN_No = $filesop[6];
            $PAN_No = $filesop[7];
            $Total_Gross_Salary = $filesop[8];
            $Worked_Days = $filesop[9];
            $Leave_Day = $filesop[10];
            $LOP = $filesop[11];
            $Over_time = $filesop[12];
            $late_time = $filesop[13];
            $Permission = $filesop[14];
            $Basic = $filesop[15];
            $HRA = $filesop[16];
            $Dearness = $filesop[17];
            $CCA = $filesop[18];
            $Transport = $filesop[19];
            $Night_Shift = $filesop[20];
            $ARREARS = $filesop[21];
            $Over_Time2 = $filesop[22];
            $Total_Earnings = $filesop[23];
            $Other = $filesop[24];
            $Other_Deduction = $filesop[25];
            $PF = $filesop[26];
            $ESI = $filesop[27];
            $TDS = $filesop[28];
            $Advance = $filesop[29];
            $Total_Deduction = $filesop[30];
            $Net_Pay = $filesop[31];
            $TAKEN = $filesop[32];
            $BALANCE = $filesop[33];

            if($c != 0)
            {
                $sql = "INSERT INTO payslip(userid,Pay_Mode,Bank_Name,ac_no,ESIC_ID,pf_id,PF_UAN_No,PAN_No,Total_Gross_Salary,Worked_Days,Leave_Day,LOP,Over_time,late_time,Permission,Basic,HRA,Dearness,CCA,Transport,Night_Shift,ARREARS,Over_Time2,Total_Earnings,Other,Other_Deduction,PF,ESI,TDS,Advance,Total_Deduction,Net_Pay,cl_enjoyed,cl_balance,date) VALUES ('$emp_id','$Pay_Mode','$Bank_Name','$ac_no','$ESIC_ID','$pf_id','$PF_UAN_No','$PAN_No','$Total_Gross_Salary','$Worked_Days','$Leave_Day','$LOP','$Over_time','$late_time','$Permission','$Basic','$HRA','$Dearness','$CCA','$Transport','$Night_Shift','$ARREARS','$Over_Time2','$Total_Earnings','$Other','$Other_Deduction','$PF','$ESI','$TDS','$Advance','$Total_Deduction','$Net_Pay','$TAKEN','$BALANCE','$date')";
                if($conn->query($sql) ==TRUE)
                {
                    header("location: payslip.php?msg=Upload Success!");
                }else{
                    header("location: payslip.php?msg=Upload Failed!");
                }
            }
            $c++;
        }

        $imgtype = Pathinfo($_FILES['xl']['name'],PATHINFO_EXTENSION);
        $imgname = "pay_slips/".$date.".".$imgtype;
        if(move_uploaded_file($_FILES["xl"]["tmp_name"], $imgname))
        {
            $sql2 = "INSERT INTO payslip_file(file_path,date) VALUES ('$imgname','$date')";
            if($conn->query($sql2)==TRUE)
            {
                header("Location: payslip.php?msg=Updated");
            }else{
                header("location: payslip.php?msg=500");
            }
        }
        else{
            header("location: payslip.php?msg=403");
        }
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
<meta property="og:title" content="Add Payslip | TIME SHEET" />
<meta property="og:description" content="Add Project | TIME SHEET" />
<meta property="og:image" content="" />
<meta name="format-detection" content="telephone=no">

<!-- FAVICONS ICON ============================================= -->
<link rel="icon" href="../assets/assets/images/favicon.ico" type="image/x-icon" />
<link rel="shortcut icon" type="image/x-icon" href="../assets/images/favicon.ico" />

<link rel="stylesheet" type="text/css" href="../assets/vendors/datatables/bootstrap.css">
<link rel="stylesheet" type="text/css" href="../assets/vendors/datatables/dataTables.bootstrap4.min.css">

<!-- PAGE TITLE HERE ============================================= -->
<title>Add Payslip | TIME SHEET</title>

<!-- MOBILE SPECIFIC ============================================= -->
<meta name="viewport" content="width=device-width, initial-scale=1">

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
        .widget-box{
            border-radius: 10px;
        }
        #heading{
            font-family: Segoe UI;
            font-style: normal;
            font-weight: bold;
            font-size: 24px;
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
        select.form-control:not([size]):not([multiple]) {
            height : auto;
        }
    </style>	
</head>
<body class="ttr-opened-sidebar ttr-pinned-sidebar">

<!-- header start -->
<?php 
    include_once("inc/header.php");
?>
<!-- header end -->
<!-- Left sidebar menu start -->
<?php 
    include_once("inc/sidebar.php");
?>
<!-- Left sidebar menu end -->

<!--Main container start -->
<main class="ttr-wrapper">
    <div class="container-fluid">	
        <div class="db-breadcrumb">
            <h4 class="breadcrumb-title" id="heading">Add Payslip</h4>
        </div>
        <div class="row m-b30">
            <div class="col-lg-12 ">
                <div class="widget-box">
                    <div class="widget-inner">
                    <?php if($_REQUEST['msg'] != ""){ ?>
                            <div id="hideDiv">
                            <p class="success"><?php echo $_REQUEST['msg']; ?></p>
                            </div>
                        <?php } ?>
                            <div id="hideDiv"><?php if($message!="") { echo $message; } ?></div>
                    
                        <form class="edit-profile" method="post" enctype="multipart/form-data">
                            <div class="row mb-3">
                                <div class="col-sm-6">
                                    <input type="file" name="xl" id="" class="form-control" required>
                                </div>
                                <div class="col-sm-6">
                                    <input type="date" name="date" id="" class="form-control" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-11"></div>
                                <div class="col-sm-1">
                                    <input type="submit" name="save" class="btn" value="Add"/>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="row m-b30">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-content">
                        <div class="table-responsive">
                            <table id="dataTableExample1" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th style="text-align: left">File</th>
                                        <th style="text-align: left">Payslip Date</th>
                                        <th style="text-align: left">Delete</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $sql = "SELECT * FROM payslip_file ORDER BY id DESC";
                                        $result = $conn->query($sql);
                                        $sno = 1;
                                        while($row = $result->fetch_assoc())
                                        {
                                           
                                            ?>
                                                <tr>
                                                    <td class="project-name"><a href="<?php echo "../".$row['file_path'];?>" target="_blank"><?php echo $row['file_path'];?></a></td>
                                                    <td><?php echo date('d-m-Y', strtotime($row['date']));?></td>
                                                    <td><a style="margin-left: 10px" href="delete-payslip.php?id=<?php echo $row["id"] ?>" title="Delete" onClick="return confirm('Sure to Delete this Division !');"><i class="fa fa-trash" aria-hidden="true"></i></a></td>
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
    </div>
</main>
<div class="ttr-overlay"></div>
<!-- External JavaScripts -->
<script src="../assets/js/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.7.5/js/bootstrap-select.min.js"></script>
<script src="../assets/js/admin.js"></script>
<script>
    $(function() {
        setTimeout(function() { $("#hideDiv").fadeOut(1500); }, 5000)
    })
</script>
</body>
</html>