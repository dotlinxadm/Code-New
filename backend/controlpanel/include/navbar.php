<div class="header-container fixed-top">
    <header class="header navbar navbar-expand-sm">
        <a href="javascript:void(0);" class="sidebarCollapse" data-placement="bottom"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-menu"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg></a>
        <ul class="navbar-item flex-row">
            <li class="nav-item align-self-center page-heading">
                <div class="page-header">
                    <div class="page-title">
                        <h3><?php echo $pageName ?></h3>
                    </div>
                </div>
            </li>
        </ul>
        <ul class="navbar-item flex-row search-ul">
            <li class="nav-item align-self-center search-animated">
                <?php
                    if($control_id == 0 || $control_id == 1){
                ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search toggle-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        <form class="form-inline search-full form-inline search" role="search">
                            <div class="search-bar">
                                <input type="text" class="form-control search-form-control ml-lg-auto" id="input-search" placeholder="Search Shops...">
                            </div>
                            <div class="search-box" style="display: none">
                                <?php
                                    $sql = "SELECT * FROM login WHERE control='2' ORDER BY login_name ASC";
                                    $result = $conn->query($sql);
                                    while($shopLogin = $result->fetch_assoc()){
                                        $shop_id = $shopLogin['login_id'];
                                        $city_id = $shopLogin['city_id'];

                                        $sql1 = "SELECT * FROM city WHERE city_id='$city_id'";
                                        $result1 = $conn->query($sql1);
                                        $cityLogin1 = $result1->fetch_assoc();

                                        $sql1 = "SELECT * FROM shop WHERE login_id='$shop_id'";
                                        $result1 = $conn->query($sql1);
                                        if($result1->num_rows){
                                            $shopLogin1 = $result1->fetch_assoc();

                                            $shopName = $shopLogin['login_name'];
                                            $cityName = $cityLogin1['city_name'];
                                            $shopImage = $shopLogin1['shop_image'];
                                ?>
                                            <a href="view-shop.php?login_id=<?php echo $shop_id ?>" class="items">
                                                <div class="search-flex">
                                                    <img class="search-img" src="<?php echo $shopImage ?>" alt="">
                                                    <p class="search-text"><?php echo $shopName.' - '.$cityName ?></p>
                                                </div>
                                            </a>
                                <?php
                                        }
                                    }
                                ?>
                            </div>
                        </form>
                <?php
                    }
                ?>
            </li>
            <?php
                if($control_id == 0 || $control_id == 1 || $control_id == 8){
            ?>
                <!-- <li class="nav-item align-self-center">
                    <form action="users.php" method="post">
                        <div class="row userdetails">
                            <div class="col-sm-10">
                                <input type="text" name="email" id="email" class="form-control search-form-control ml-lg-auto" placeholder="Search Phone or Email or Name" autocomplete="off" style="height:35px;margin-top:5px;margin-left:8px !important" required>
                            </div>
                            <div class="col-sm-1">
                                <input class="form-control btn btn-primary" name="search" id="search" type="submit" value="Search" style="width:100px;background-color:#770668 !important">
                            </div>
                        </div>
                    </form>
                </li> -->
            <?php
                }
            ?>
        </ul>
        <ul class="navbar-item flex-row navbar-dropdown">
            <li>
                <?php
                    if($control_id == 2){
                        $sql = "SELECT login_name FROM login WHERE control='2' AND login_id='$login_id'";
                        $result = $conn->query($sql);
                        $shopLogin = $result->fetch_assoc();
                ?>
                        <h5 style="color: #fff; margin: 15px 15px 0px 0px;"><?php echo $shopLogin['login_name'] ?></h5>
                <?php
                    }
                ?>
            </li>
            <li>
                <?php
                    if($control_id == 2){
                        ?>
                            <label class="switch s-icons s-outline s-outline-success mr-2" style="margin-bottom: 0px !important;margin-top: 5px !important;margin-right: 0 !important;">
                                    <?php
                                    if($shop_open_status == 0)
                                    {
                                        $color = "red";
                                        $title = "Off";
                                        ?>
                                            <input type="checkbox" id="switch" onclick="shopStatus(<?php echo $login_id;?>)">
                                        <?php
                                    }else{
                                        $color = "green";
                                        $title = "Live";
                                        ?>
                                            <input type="checkbox" id="switch" style="border: 1px solid green !important" onclick="shopStatus(<?php echo $login_id;?>)" checked>
                                        <?php
                                    }
                            ?>
                                    <span class="slider round" id="zone_of" style="margin-top: 10px;border: 2px solid white;background: <?php echo $color;?>"></span>
                            </label>
                        <?php
                    }
                ?>
            </li>
            <li class="nav-item dropdown user-profile-dropdown  order-lg-0 order-1">
                <a href="javascript:void(0);" class="nav-link dropdown-toggle user" id="userProfileDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <!-- <img src="assets/img/90x90.jpg" alt="avatar"> -->
                    <div class="avatar avatar-sm">
                        <span class="avatar-title rounded-circle">SP<span>
                    </div>
                </a>
                <div class="dropdown-menu position-absolute" aria-labelledby="userProfileDropdown">
                    <div class="user-profile-section">
                        <div class="media mx-auto">
                            <!-- <img src="assets/img/90x90.jpg" class="img-fluid mr-2" alt="avatar"> -->
                            <div class="avatar avatar-sm">
                                <span class="avatar-title rounded-circle">SP</span>
                            </div>
                            <div class="media-body">
                                <h5>Moving Bazaar</h5>
                                <p><?php echo $control_name ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="dropdown-item">
                        <a href="change-password.php">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-unlock"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 9.9-1"></path></svg>
                            <span> Change Password</span>
                        </a>
                    </div>
                    <div class="dropdown-item">
                        <a href="javascript:void(0);" onclick="logOut()">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-log-out"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg> <span>Log Out</span>
                        </a>
                    </div>
                </div>
            </li>
        </ul>
    </header>
</div>