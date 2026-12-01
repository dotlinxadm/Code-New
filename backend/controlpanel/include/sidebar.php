<div class="sidebar-wrapper sidebar-theme">
	<nav id="sidebar">
		<ul class="navbar-nav theme-brand flex-row  text-center">
			<li class="nav-item theme-text">
				<a href="dashboard.php" class="nav-link">
					<span style="color:#fff;font-size:24px;">Moving Bazaar</span>
					<!-- <img src="assets/img/navbar.png" style="height: 40px; width: 100px" class="mb-4"> -->
				</a>
			</li>
			<li class="nav-item toggle-sidebar">
				<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather sidebarCollapse feather-chevrons-left">
					<polyline points="11 17 6 12 11 7"></polyline>
					<polyline points="18 17 13 12 18 7"></polyline>
				</svg>
			</li>
		</ul>
		<ul class="list-unstyled menu-categories" id="accordionExample">
			<?php
			if ($control_id != 9) {
			?>
				<li class="menu <?php echo $dashboardActivation ?>">
					<?php
					if ($dashboardToggle == '') {
						$dashboardToggle = 'false';
					}
					?>
					<a href="dashboard.php" aria-expanded="<?php echo $dashboardToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Dashboard.png" alt="Dashboard">
							<span> Dashboard</span>
						</div>
					</a>
				</li>
			<?php
			}
			?>
			<?php
			if ($control_id == 0) {
			?>
				<li class="menu menu-heading">
					<div class="heading">
						<span>Master Control</span>
					</div>
				</li>
				<li class="menu <?php echo $cityActivation ?>">
					<?php
					if ($cityToggle == '') {
						$cityToggle = 'false';
					}
					?>
					<a href="city.php" aria-expanded="<?php echo $cityToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/City.png" alt="City">
							<span> City</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $userDatabase ?>">
					<?php
					if ($userDatabaseToggle == '') {
						$userDatabaseToggle = 'false';
					}
					?>
					<a href="userDatabase.php" aria-expanded="<?php echo $userDatabaseToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Admin.png" alt="Cancel Order">
							<span>User</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $serviceActivation ?>">
					<?php
					if ($serviceToggle == '') {
						$serviceToggle = 'false';
					}
					?>
					<a href="service.php" aria-expanded="<?php echo $serviceToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Service.png" alt="Dashboard">
							<span> Market </span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $deliveryPartnerActivation ?>">
					<?php
					if ($deliveryPartnerToggle == '') {
						$deliveryPartnerToggle = 'false';
					}
					?>
					<a href="delivery-partner.php" aria-expanded="<?php echo $deliveryPartnerToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Delivery Partner.png" alt="Delivery Partner">
							<span> Delivery Partner</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $controlActivation ?>">
					<?php
					if ($controlToggle == '') {
						$controlToggle = 'false';
					}
					?>
					<a href="controls.php" aria-expanded="<?php echo $controlToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Controls.png" alt="Controls">
							<span> Controls</span>
						</div>
					</a>
				</li>
				<li class="menu menu-heading">
					<div class="heading">
						<span>Menus</span>
					</div>
				</li>
				<li class="menu <?php echo $shopActivation ?>">
					<?php
					if ($shopToggle == '') {
						$shopToggle = 'false';
					}
					?>
					<a href="shop.php" aria-expanded="<?php echo $shopToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Shop.png" alt="Shop">
							<span> Shop</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $bannerActivation ?>">
					<?php
					if ($bannerToggle == '') {
						$bannerToggle = 'false';
					}
					?>
					<a href="app-banner.php" aria-expanded="<?php echo $bannerToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/App Banner.png" alt="App Banner">
							<span> App Banner</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $partnerActivation ?>">
					<?php
					if ($partnerToggle == '') {
						$partnerToggle = 'false';
					}
					?>
					<a href="partners.php" aria-expanded="<?php echo $partnerToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/App Banner.png" alt="Partners">
							<span> Partners</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $splashActivation ?>">
					<?php
					if ($splashToggle == '') {
						$splashToggle = 'false';
					}
					?>
					<a href="splash-banner.php" aria-expanded="<?php echo $splashToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Splash Banner.png" alt="Splash Banner">
							<span> Splash Banner</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $unitActivation ?>">
					<?php
					if ($unitToggle == '') {
						$unitToggle = 'false';
					}
					?>
					<a href="unit.php" aria-expanded="<?php echo $unitToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Unit.png" alt="Dashboard">
							<span> Unit</span>
						</div>
					</a>
				</li>

				<li class="menu menu-heading">
					<div class="heading">
						<span>Moving Bazaar Orders</span>
					</div>
				</li>
				<li class="menu <?php echo $neworderActivation ?>">
					<?php
					if ($neworderToggle == '') {
						$neworderToggle = 'false';
					}
					?>
					<a href="new-orders.php" aria-expanded="<?php echo $neworderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/New Order.png" alt="New Order">
							<span>New Order</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $shippedorderActivation ?>">
					<?php
					if ($shippedorderToggle == '') {
						$shippedorderToggle = 'false';
					}
					?>
					<a href="shipped-orders.php" aria-expanded="<?php echo $shippedorderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Accept Order.png" alt="Shipped Order">
							<span>Shipped Order</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $pickuporderActivation ?>">
					<?php
					if ($pickuporderToggle == '') {
						$pickuporderToggle = 'false';
					}
					?>
					<a href="pickup-orders.php" aria-expanded="<?php echo $pickuporderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Accept Order.png" alt="Pickup Order">
							<span>Out for Delivery</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $deliverorderActivation ?>">
					<?php
					if ($deliverorderToggle == '') {
						$deliverorderToggle = 'false';
					}
					?>
					<a href="deliver-orders.php" aria-expanded="<?php echo $deliverorderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Deliver Order.png" alt="Deliver Order">
							<span>Deliver Order</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $cancelorderActivation ?>">
					<?php
					if ($cancelorderToggle == '') {
						$cancelorderToggle = 'false';
					}
					?>
					<a href="cancel-orders.php" aria-expanded="<?php echo $cancelorderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Cancel Order.png" alt="Cancel Order">
							<span>Cancel Order</span>
						</div>
					</a>
				</li>
				<li class="menu menu-heading">
					<div class="heading">
						<span>All Order</span>
					</div>
				</li>
				<li class="menu <?php echo $allorderActivation ?>">
					<?php
					if ($allorderToggle == '') {
						$allorderToggle = 'false';
					}
					?>
					<a href="all-orders.php" aria-expanded="<?php echo $allorderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/All Order.png" alt="All Order">
							<span>All Order</span>
						</div>
					</a>
				</li>
			<?php
			} else if ($control_id == 2) {
			?>
				<li class="menu <?php echo $shopCategoryActivation ?>">
					<?php
					if ($shopCategoryToggle == '') {
						$shopCategoryToggle = 'false';
					}
					?>
					<a href="category.php?login_id=<?php echo $login_id; ?>" aria-expanded="<?php echo $shopCategoryToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/New Order.png" alt="Category">
							<span>Category</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $shopproductActivation ?>">
					<?php
					if ($shopproductToggle == '') {
						$shopproductToggle = 'false';
					}
					?>
					<a href="product.php?login_id=<?php echo $login_id; ?>" aria-expanded="<?php echo $shopproductToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Cancel Order.png" alt="Cancel Order">
							<span>Products</span>
						</div>
					</a>
				</li>
				<li class="menu menu-heading">
					<div class="heading">
						<span>Moving Bazaar Orders</span>
					</div>
				</li>
				<li class="menu <?php echo $neworderActivation ?>">
					<?php
					if ($neworderToggle == '') {
						$neworderToggle = 'false';
					}
					?>
					<a href="new-orders.php" aria-expanded="<?php echo $neworderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/New Order.png" alt="New Order">
							<span>New Order</span>
						</div>
					</a>
				</li>
			<?php
			} else if ($control_id == 3) {
			?>
				<li class="menu menu-heading">
					<div class="heading">
						<span>Moving Bazaar Orders</span>
					</div>
				</li>
				<li class="menu <?php echo $neworderActivation ?>">
					<?php
					if ($neworderToggle == '') {
						$neworderToggle = 'false';
					}
					?>
					<a href="new-orders.php" aria-expanded="<?php echo $neworderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/New Order.png" alt="New Order">
							<span>New Order</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $shippedorderActivation ?>">
					<?php
					if ($shippedorderToggle == '') {
						$shippedorderToggle = 'false';
					}
					?>
					<a href="shipped-orders.php" aria-expanded="<?php echo $shippedorderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Accept Order.png" alt="Shipped Order">
							<span>Shipped Order</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $pickuporderActivation ?>">
					<?php
					if ($pickuporderToggle == '') {
						$pickuporderToggle = 'false';
					}
					?>
					<a href="pickup-orders.php" aria-expanded="<?php echo $pickuporderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Accept Order.png" alt="Pickup Order">
							<span>Out for Delivery</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $deliverorderActivation ?>">
					<?php
					if ($deliverorderToggle == '') {
						$deliverorderToggle = 'false';
					}
					?>
					<a href="deliver-orders.php" aria-expanded="<?php echo $deliverorderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Deliver Order.png" alt="Deliver Order">
							<span>Deliver Order</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $cancelorderActivation ?>">
					<?php
					if ($cancelorderToggle == '') {
						$cancelorderToggle = 'false';
					}
					?>
					<a href="cancel-orders.php" aria-expanded="<?php echo $cancelorderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Cancel Order.png" alt="Cancel Order">
							<span>Cancel Order</span>
						</div>
					</a>
				</li>
				<li class="menu menu-heading">
					<div class="heading">
						<span>All Order</span>
					</div>
				</li>
				<li class="menu <?php echo $allorderActivation ?>">
					<?php
					if ($allorderToggle == '') {
						$allorderToggle = 'false';
					}
					?>
					<a href="all-orders.php" aria-expanded="<?php echo $allorderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/All Order.png" alt="All Order">
							<span>All Order</span>
						</div>
					</a>
				</li>
			<?php
			}
			?>
		</ul>
	</nav>
</div>