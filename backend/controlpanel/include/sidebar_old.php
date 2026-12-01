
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
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather sidebarCollapse feather-chevrons-left"><polyline points="11 17 6 12 11 7"></polyline><polyline points="18 17 13 12 18 7"></polyline></svg>
            </li>
        </ul>
		<ul class="list-unstyled menu-categories" id="accordionExample">
			<?php
				if($control_id != 9){
			?>
					<li class="menu <?php echo $dashboardActivation?>">
						<?php
							if($dashboardToggle == ''){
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
			if($control_id == 0){
		?>
				<li class="menu menu-heading">
					<div class="heading">
						<span>Master Control</span>
					</div>
				</li>
				<li class="menu <?php echo $cityActivation ?>">
					<?php
						if($cityToggle == ''){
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
				<!-- <li class="menu <?php echo $userActivation ?>">
					<?php
						if($userToggle == ''){
							$userToggle = 'false';
						}
					?>
					<a href="users.php" aria-expanded="<?php echo $userToggle ?>" class="dropdown-toggle">
						<div class="">
						<img src="assets/img/sidebar-icons/Admin.png" alt="User">
							<span> Users</span>
						</div>
					</a>
				</li> -->
				<li class="menu <?php echo $userDatabase ?>">
					<?php
						if($userDatabaseToggle == ''){
							$userDatabaseToggle = 'false';
						}
					?>
					<a href="userDatabase.php" aria-expanded="<?php echo $userDatabaseToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Payment Report.png" alt="Cancel Order">
							<span>User Database</span>
						</div>
					</a>
				</li>
				<!-- <li class="menu <?php echo $shopLoginStatus ?>">
					<?php
						if($shopLoginStatusToggle == ''){
							$shopLoginStatusToggle = 'false';
						}
					?>
					<a href="allShopOnlineStatusHistory.php" aria-expanded="<?php echo $shopLoginStatusToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Shop.png" alt="Cancel Order">
							<span>Shop Online Status</span>
						</div>
					</a>
				</li> -->
				<li class="menu <?php echo $serviceActivation ?>">
					<?php
						if($serviceToggle == ''){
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
				<!-- <li class="menu <?php echo $adminAccessActivation ?>">
					<?php
						if($adminAccessToggle == ''){
							$adminAccessToggle = 'false';
						}
					?>
					<a href="admin_access.php" aria-expanded="<?php echo $adminAccessToggle ?>" class="dropdown-toggle">
						<div class="">
						<img src="assets/img/sidebar-icons/Service.png" alt="Dashboard">
							<span> Admin Access </span>
						</div>
					</a>
				</li> -->
				<li class="menu <?php echo $deliveryPartnerActivation ?>">
					<?php
						if($deliveryPartnerToggle == ''){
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
				<li class="menu <?php echo $offerActivation ?>">
					<?php
						if($offerToggle == ''){
							$offerToggle = 'false';
						}
					?>
					<a href="offers.php" aria-expanded="<?php echo $offerToggle ?>" class="dropdown-toggle">
						<div class="">
						<img src="assets/img/sidebar-icons/Offers.png" alt="Offers">
							<span> Offers</span>
						</div>
					</a>
				</li>
				<!-- <li class="menu <?php echo $redeemPointsOfferActivation ?>">
					<?php
						if($redeemPointsOfferToggle == ''){
							$redeemPointsOfferToggle = 'false';
						}
					?>
					<a href="redeem_points_offer.php" aria-expanded="<?php echo $redeemPointsOfferToggle ?>" class="dropdown-toggle">
						<div class="">
						<img src="assets/img/sidebar-icons/Offers.png" alt="Offers">
							<span> Redeem Points Offers</span>
						</div>
					</a>
				</li> -->
				<!-- <li class="menu <?php echo $redeemPointsRequestActivation ?>">
					<?php
						if($redeemPointsRequestToggle == ''){
							$redeemPointsRequestToggle = 'false';
						}
					?>
					<a href="redeem_points_request.php" aria-expanded="<?php echo $redeemPointsRequestToggle ?>" class="dropdown-toggle">
						<div class="">
						<img src="assets/img/sidebar-icons/Offers.png" alt="Offers">
							<span> Redeem Points Request</span>
						</div>
					</a>
				</li> -->
				<li class="menu <?php echo $createaccountActivation ?>">
					<?php
						if($createaccountToggle == ''){
							$createaccountToggle = 'false';
						}
					?>
					<a href="create_account.php" aria-expanded="<?php echo $createaccountToggle ?>" class="dropdown-toggle">
						<div class="">
						<img src="assets/img/sidebar-icons/Admin.png" alt="User">
							<span> Create Account</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $tipAmountActivation ?>">
					<?php
						if($tipAmountToggle == ''){
							$tipAmountToggle = 'false';
						}
					?>
					<a href="tip_amount.php" aria-expanded="<?php echo $tipAmountToggle ?>" class="dropdown-toggle">
						<div class="">
						<img src="assets/img/sidebar-icons/Payment Report.png" alt="Controls">
							<span> Tip Amount</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $controlActivation ?>">
					<?php
						if($controlToggle == ''){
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
				<!-- <li class="menu <?php echo $scratchActivation ?>">
					<?php
						if($scratchToggle == ''){
							$scratchToggle = 'false';
						}
					?>
					<a href="scratch_card.php" aria-expanded="<?php echo $scratchToggle ?>" class="dropdown-toggle">
						<div class="">
						<img src="assets/img/sidebar-icons/Controls.png" alt="Controls">
							<span> Scratch Card</span>
						</div>
					</a>
				</li> -->
				<li class="menu menu-heading">
					<div class="heading">
						<span>Menus</span>
					</div>
				</li>
				<li class="menu <?php echo $shopActivation ?>">
					<?php
						if($shopToggle == ''){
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
				<li class="menu <?php echo $timeActivation ?>">
					<?php
						if($timingToggle == ''){
							$timingToggle = 'false';
						}
					?>
					<a href="timing_slab.php" aria-expanded="<?php echo $timingToggle ?>" class="dropdown-toggle">
						<div class="">
						<img src="assets/img/sidebar-icons/Timing.png" alt="Timing">
							<span> Timing</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $newsActivation ?>">
					<?php
						if($newsToggle == ''){
							$newsToggle = 'false';
						}
					?>
					<a href="news-feed.php" aria-expanded="<?php echo $newsToggle ?>" class="dropdown-toggle">
						<div class="">
						<img src="assets/img/sidebar-icons/News Feed.png" alt="News Feed">
							<span> News Feeds</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $bannerActivation ?>">
					<?php
						if($bannerToggle == ''){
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
				<li class="menu <?php echo $splashActivation ?>">
					<?php
						if($splashToggle == ''){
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
				<li class="menu <?php echo $cuisineActivation ?>">
					<?php
						if($cuisineToggle == ''){
							$cuisineToggle = 'false';
						}
					?>
					<a href="cuisine.php" aria-expanded="<?php echo $cuisineToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Cuisine.png" alt="Cuisine">
							<span> Cuisine</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $topBrandActivation ?>">
					<?php
						if($topBrandToggle == ''){
							$topBrandToggle = 'false';
						}
					?>
					<a href="top_brands.php" aria-expanded="<?php echo $topBrandToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Admin.png" alt="Top Brands">
							<span> Top Brand</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $instractionActivation ?>">
					<?php
						if($instractionToggle == ''){
							$instractionToggle = 'false';
						}
					?>
					<a href="delivery-instraction.php" aria-expanded="<?php echo $instractionToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Instrction.png" alt="Instrction">
							<span> Instruction</span>
						</div>
					</a>
				</li>
				<!-- <li class="menu <?php echo $deliverychargeActivation ?>">
					<?php
						if($deliverychargeToggle == ''){
							$deliverychargeToggle = 'false';
						}
					?>
					<a href="pickup-delivery-charge.php" aria-expanded="<?php echo $deliverychargeToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Pick & Delivery Report.png" alt="Pick & Delivery Report">
							<span> Connect Category</span>
						</div>
					</a>
				</li> -->
				<li class="menu <?php echo $unitActivation ?>">
					<?php
						if($unitToggle == ''){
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
				<li class="menu <?php echo $timeslotActivation ?>">
					<?php
						if($timeslotToggle == ''){
							$timeslotToggle = 'false';
						}
					?>
					<a href="tomorrow-timeslot.php" aria-expanded="<?php echo $timeslotToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Time slot.png" alt="Dashboard">
							<span> Time Slot</span>
						</div>
					</a>
				</li>
				<!-- <li class="menu <?php echo $preorderActivation ?>">
					<?php
						if($preorderToggle == ''){
							$preorderToggle = 'false';
						}
					?>
					<a href="all-preorder.php" aria-expanded="<?php echo $preorderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Pre Order.png" alt="Pre Order">
							<span> Pre Order Shop</span>
						</div>
					</a>
				</li> -->
				<!-- <li class="menu <?php echo $timerActivation ?>">
					<?php
						if($timerToggle == ''){
							$timerToggle = 'false';
						}
					?>
					<a href="add-timer.php" aria-expanded="<?php echo $timerToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Pre Order.png" alt="Pre Order">
							<span> Timer</span>
						</div>
					</a>
				</li> -->

				<li class="menu menu-heading">
					<div class="heading">
						<span>Notification</span>
					</div>
				</li>
				<li class="menu <?php echo $shopNotificationActivation ?>">
					<?php
						if($shopshopNotificationToggle == ''){
							$shopshopNotificationToggle = 'false';
						}
					?>
					<a href="merchant_notification.php" aria-expanded="<?php echo $shopshopNotificationToggle ?>" class="dropdown-toggle">
						<div class="">
						<img src="assets/img/sidebar-icons/Shop.png" alt="Shop">
							<span> Shop Notification</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $riderNotificationActivation ?>">
					<?php
						if($riderNotificationToggle == ''){
							$riderNotificationToggle = 'false';
						}
					?>
					<a href="rider_notification.php" aria-expanded="<?php echo $riderNotificationToggle ?>" class="dropdown-toggle">
						<div class="">
						<img src="assets/img/sidebar-icons/Delivery Partner.png" alt="Delivery Partner">
							<span> Delivery Partner Notification</span>
						</div>
					</a>
				</li>

				<li class="menu menu-heading">
					<div class="heading">
						<span>Moving Bazaar Orders</span>
					</div>
				</li>
				<li class="menu <?php echo $liveorderActivation ?>">
					<?php
						if($liveorderToggle == ''){
							$liveorderToggle = 'false';
						}
					?>
					<a href="live-orders.php" aria-expanded="<?php echo $liveorderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/All Order.png" alt="Live Order">
							<span>Live Orders</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $neworderActivation ?>">
					<?php
						if($neworderToggle == ''){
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
				<li class="menu <?php echo $acceptorderActivation ?>">
					<?php
						if($acceptorderToggle == ''){
							$acceptorderToggle = 'false';
						}
					?>
					<a href="accept-orders.php" aria-expanded="<?php echo $acceptorderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Accept Order.png" alt="Accept Order">
							<span>Accept Order</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $pickuporderActivation ?>">
					<?php
						if($pickuporderToggle == ''){
							$pickuporderToggle = 'false';
						}
					?>
					<a href="pickup-orders.php" aria-expanded="<?php echo $pickuporderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Accept Order.png" alt="Pickup Order">
							<span>Pickup Order</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $deliverorderActivation ?>">
					<?php
						if($deliverorderToggle == ''){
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
						if($cancelorderToggle == ''){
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
						<span>Other Orders</span>
					</div>
				</li>
				<li class="menu <?php echo $liveOtherOrderActivation ?>">
					<?php
						if($liveOtherOrderToggle == ''){
							$liveOtherOrderToggle = 'false';
						}
					?>
					<a href="live-other-orders.php" aria-expanded="<?php echo $liveOtherOrderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/All Order.png" alt="Live Order">
							<span>Live Orders</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $newOtherOrderActivation ?>">
					<?php
						if($newOtherOrderToggle == ''){
							$newOtherOrderToggle = 'false';
						}
					?>
					<a href="new-other-orders.php" aria-expanded="<?php echo $newOtherOrderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/New Order.png" alt="New Order">
							<span>New Order</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $acceptOtherOrderActivation ?>">
					<?php
						if($acceptOtherOrderToggle == ''){
							$acceptOtherOrderToggle = 'false';
						}
					?>
					<a href="accept-other-orders.php" aria-expanded="<?php echo $acceptOtherOrderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Accept Order.png" alt="Accept Order">
							<span>Accept Order</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $pickupOtherOrderActivation ?>">
					<?php
						if($pickupOtherOrderToggle == ''){
							$pickupOtherOrderToggle = 'false';
						}
					?>
					<a href="pickup-other-orders.php" aria-expanded="<?php echo $pickupOtherOrderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Accept Order.png" alt="Pickup Order">
							<span>Pickup Order</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $deliverOtherOrderActivation ?>">
					<?php
						if($deliverOtherOrderToggle == ''){
							$deliverOtherOrderToggle = 'false';
						}
					?>
					<a href="deliver-other-orders.php" aria-expanded="<?php echo $deliverOtherOrderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Deliver Order.png" alt="Deliver Order">
							<span>Deliver Order</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $cancelOtherOrderActivation ?>">
					<?php
						if($cancelOtherOrderToggle == ''){
							$cancelOtherOrderToggle = 'false';
						}
					?>
					<a href="cancel-other-orders.php" aria-expanded="<?php echo $cancelOtherOrderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Cancel Order.png" alt="Cancel Order">
							<span>Cancel Order</span>
						</div>
					</a>
				</li>
				<!-- <li class="menu <?php echo $pendingorderActivation ?>">
					<?php
						if($pendingorderToggle == ''){
							$pendingorderToggle = 'false';
						}
					?>
					<a href="pending-orders.php" aria-expanded="<?php echo $pendingorderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Pending Order.png" alt="Pending Order">
							<span>Pending Order</span>
						</div>
					</a>
				</li> -->
				<!-- <li class="menu menu-heading">
					<div class="heading">
						<span>Pre Orders</span>
					</div>
				</li>
				<li class="menu <?php echo $neworderpreActivation ?>">
					<?php
						if($neworderpreToggle == ''){
							$neworderpreToggle = 'false';
						}
					?>
					<a href="new-orders-preorder.php" aria-expanded="<?php echo $neworderpreToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/New Order.png" alt="New Order">
							<span>New Order</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $acceptorderpreActivation ?>">
					<?php
						if($acceptorderpreToggle == ''){
							$acceptorderpreToggle = 'false';
						}
					?>
					<a href="accept-orders-preorder.php" aria-expanded="<?php echo $acceptorderpreToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Accept Order.png" alt="Accept Order">
							<span>Accept Order</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $pickuporderpreActivation ?>">
					<?php
						if($pickuporderpreToggle == ''){
							$pickuporderpreToggle = 'false';
						}
					?>
					<a href="pickup-orders-preorder.php" aria-expanded="<?php echo $pickuporderpreToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Accept Order.png" alt="Pickup Order">
							<span>Pickup Order</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $deliverorderpreActivation ?>">
					<?php
						if($deliverorderpreToggle == ''){
							$deliverorderpreToggle = 'false';
						}
					?>
					<a href="deliver-orders-preorder.php" aria-expanded="<?php echo $deliverorderpreToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Deliver Order.png" alt="Deliver Order">
							<span>Deliver Order</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $cancelorderpreActivation ?>">
					<?php
						if($cancelorderpreToggle == ''){
							$cancelorderpreToggle = 'false';
						}
					?>
					<a href="cancel-orders-preorder.php" aria-expanded="<?php echo $cancelorderpreToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Cancel Order.png" alt="Cancel Order">
							<span>Cancel Order</span>
						</div>
					</a>
				</li> -->
				<!-- <li class="menu menu-heading">
					<div class="heading">
						<span>Batch Orders</span>
					</div>
				</li>
				<li class="menu <?php echo $liveBatchOrderActivation ?>">
					<?php
						if($liveBatchOrderToggle == ''){
							$liveBatchOrderToggle = 'false';
						}
					?>
					<a href="live-batch-orders.php" aria-expanded="<?php echo $liveBatchOrderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/New Order.png" alt="All Order">
							<span>Live Orders</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $newbatchorderActivation ?>">
					<?php
						if($batchorderToggle == ''){
							$batchorderToggle = 'false';
						}
					?>
					<a href="new-batch.php" aria-expanded="<?php echo $batchorderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/New Order.png" alt="All Order">
							<span>New Orders</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $acceptbatchorderActivation ?>">
					<?php
						if($acceptbatchorderToggle == ''){
							$acceptbatchorderToggle = 'false';
						}
					?>
					<a href="accept-batch-order.php" aria-expanded="<?php echo $acceptbatchorderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Accept Order.png" alt="All Order">
							<span>Accept Orders</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $pickupbatchorderActivation ?>">
					<?php
						if($pickupbatchorderToggle == ''){
							$pickupbatchorderToggle = 'false';
						}
					?>
					<a href="pickup-batch-order.php" aria-expanded="<?php echo $pickupbatchorderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Accept Order.png" alt="Pickeup Order">
							<span>Pickedup Orders</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $deliverbatchorderActivation ?>">
					<?php
						if($deliverbatchorderToggle == ''){
							$deliverbatchorderToggle = 'false';
						}
					?>
					<a href="delivered-batch-order.php" aria-expanded="<?php echo $deliverbatchorderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Deliver Order.png" alt="Pickeup Order">
							<span>Delivered Orders</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $cancelledbatchorderActivation ?>">
					<?php
						if($cancelledbatchorderToggle == ''){
							$cancelledbatchorderToggle = 'false';
						}
					?>
					<a href="cancelled-batch-order.php" aria-expanded="<?php echo $cancelledbatchorderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Cancel Order.png" alt="All Order">
							<span>Cancelled Orders</span>
						</div>
					</a>
				</li> -->
				<li class="menu menu-heading">
					<div class="heading">
						<span>All Order</span>
					</div>
				</li>
				<li class="menu <?php echo $allorderActivation ?>">
					<?php
						if($allorderToggle == ''){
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
				<!-- <li class="menu menu-heading">
					<div class="heading">
						<span>Connect Orders</span>
					</div>
				</li>
				<li class="menu <?php echo $liveConnectActivation ?>">
					<?php
						if($liveConnectToggle == ''){
							$liveConnectToggle = 'false';
						}
					?>
					<a href="live-connect-orders.php" aria-expanded="<?php echo $liveConnectToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Pending Order.png" alt="Pending Order">
							<span>Live Orders</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $pendingorderconnectActivation ?>">
					<?php
						if($pendingorderconnectToggle == ''){
							$pendingorderconnectToggle = 'false';
						}
					?>
					<a href="pending-orders-connect.php" aria-expanded="<?php echo $pendingorderconnectToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Pending Order.png" alt="Pending Order">
							<span>New Order</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $acceptorderconnectActivation ?>">
					<?php
						if($acceptorderconnectToggle == ''){
							$acceptorderconnectToggle = 'false';
						}
					?>
					<a href="accept-orders-connect.php" aria-expanded="<?php echo $acceptorderconnectToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Accept Order.png" alt="Accept Order">
							<span>Accept Order</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $pickuporderconnectActivation ?>">
					<?php
						if($pickuporderconnectToggle == ''){
							$pickuporderconnectToggle = 'false';
						}
					?>
					<a href="pickup-orders-connect.php" aria-expanded="<?php echo $pickuporderconnectToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Accept Order.png" alt="Pickup Order">
							<span>Pickup Order</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $deliverorderconnectActivation ?>">
					<?php
						if($deliverorderconnectToggle == ''){
							$deliverorderconnectToggle = 'false';
						}
					?>
					<a href="deliver-orders-connect.php" aria-expanded="<?php echo $deliverorderconnectToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Deliver Order.png" alt="Deliver Order">
							<span>Deliver Order</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $cancelorderconnectActivation ?>">
					<?php
						if($cancelorderconnectToggle == ''){
							$cancelorderconnectToggle = 'false';
						}
					?>
					<a href="cancel-orders-connect.php" aria-expanded="<?php echo $cancelorderconnectToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Cancel Order.png" alt="Cancel Order">
							<span>Cancel Order</span>
						</div>
					</a>
				</li> -->

				<li class="menu menu-heading">
					<div class="heading">
						<span>Create Order</span>
					</div>
				</li>
				<li class="menu <?php echo $createNormalOrderActivation ?>">
					<?php
						if($createNormalOrderToggle == ''){
							$createNormalOrderToggle = 'false';
						}
					?>
					<a href="create-normal-order.php" aria-expanded="<?php echo $createNormalOrderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/New Order.png" alt="All Order">
							<span>Normal Order</span>
						</div>
					</a>
				</li>
				<!-- <li class="menu <?php echo $createConnectOrderActivation ?>">
					<?php
						if($createConnectOrderToggle == ''){
							$createConnectOrderToggle = 'false';
						}
					?>
					<a href="create-connect-batch-order.php" aria-expanded="<?php echo $createConnectOrderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/New Order.png" alt="All Order">
							<span>Connect & Batch Orders</span>
						</div>
					</a>
				</li> -->
				<li class="menu <?php echo $createOtherOrderActivation ?>">
					<?php
						if($createOtherOrderToggle == ''){
							$createOtherOrderToggle = 'false';
						}
					?>
					<a href="create-other-order.php" aria-expanded="<?php echo $createOtherOrderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/New Order.png" alt="Other Order">
							<span>Other Order</span>
						</div>
					</a>
				</li>

				<li class="menu menu-heading">
					<div class="heading">
						<span>Reports</span>
					</div>
				</li>
				<li class="menu <?php echo $reportActivation ?>">
					<?php
						if($dailyreportToggle == ''){
							$dailyreportToggle = 'false';
						}
					?>
					<a href="daily-report.php" aria-expanded="<?php echo $dailyreportToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Daily Report.png" alt="Daily Report">
							<span>Daily Report</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $paymentreportActivation ?>">
					<?php
						if($paymentreportToggle == ''){
							$paymentreportToggle = 'false';
						}
					?>
					<a href="payment-report.php" aria-expanded="<?php echo $paymentreportToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Payment Report.png" alt="Payment Report">
							<span>Payment Report</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $shopreportActivation ?>">
					<?php
						if($shopreportToggle == ''){
							$shopreportToggle = 'false';
						}
					?>
					<a href="view-shop-order-details.php" aria-expanded="<?php echo $shopreportToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Shop.png" alt="Shop Report">
							<span>Shop Report</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $pickdeliveryActivation ?>">
					<?php
						if($pickdeliveryreportToggle == ''){
							$pickdeliveryreportToggle = 'false';
						}
					?>
					<a href="pick-delivery-report.php" aria-expanded="<?php echo $pickdeliveryreportToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Pickup & Delivery.png" alt="Pickup & Delivery">
							<span>Pick & Delivery Report</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $deliveryboyActivation ?>">
					<?php
						if($deliveryboyreportToggle == ''){
							$deliveryboyreportToggle = 'false';
						}
					?>
					<a href="delivery-boy-report.php" aria-expanded="<?php echo $deliveryboyreportToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Delivery Partner.png" alt="Delivery Partner">
							<span>Delivery Boy Report</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $ratingReportActivation ?>">
					<?php
						if($ratingReportToggle == ''){
							$ratingReportToggle = 'false';
						}
					?>
					<a href="ratingReport.php" aria-expanded="<?php echo $ratingReportToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Delivery Partner.png" alt="Delivery Partner">
							<span>Rating Report</span>
						</div>
					</a>
				</li>
				<!-- <li class="menu <?php echo $appOrderReportActivation ?>">
					<?php
						if($appOrderReportToggle == ''){
							$appOrderReportToggle = 'false';
						}
					?>
					<a href="appOrderReport.php" aria-expanded="<?php echo $appOrderReportToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Payment Report.png" alt="Payment Report">
							<span>App Order Report</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $onlinePaymentOrdersActivation ?>">
					<?php
						if($onlinePaymentOrdersToggle == ''){
							$onlinePaymentOrdersToggle = 'false';
						}
					?>
					<a href="onlinePaymentOrders.php" aria-expanded="<?php echo $onlinePaymentOrdersToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Payment Report.png" alt="Payment Report">
							<span>Online Order Report</span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $codToOnlineOrderActivation ?>">
					<?php
						if($codToOnlineToggle == ''){
							$codToOnlineToggle = 'false';
						}
					?>
					<a href="codToOnline.php" aria-expanded="<?php echo $codToOnlineToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Payment Report.png" alt="Payment Report">
							<span>COD To Online</span>
						</div>
					</a>
				</li> -->
		<?php
			} else if ($control_id == 9){
		?>
				<li class="menu <?php echo $orderActivation ?>">
					<?php
						if($orderToggle == ''){
							$orderToggle = 'false';
						}
					?>
					<a href="director-order.php" aria-expanded="<?php echo $orderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/All Order.png" alt="Dashboard">
							<span> Orders </span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $riderActivation ?>">
					<?php
						if($riderToggle == ''){
							$riderToggle = 'false';
						}
					?>
					<a href="director-rider.php" aria-expanded="<?php echo $riderToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Delivery Partner.png" alt="Dashboard">
							<span> Rider </span>
						</div>
					</a>
				</li>
				<li class="menu <?php echo $shopActivation ?>">
					<?php
						if($shopToggle == ''){
							$shopToggle = 'false';
						}
					?>
					<a href="director-shop.php" aria-expanded="<?php echo $shopToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Shop.png" alt="Dashboard">
							<span> Shop </span>
						</div>
					</a>
				</li>
		<?php
			} else if($control_id == 11){
		?>
				<li class="menu <?php echo $userDatabase ?>">
					<?php
						if($userDatabaseToggle == ''){
							$userDatabaseToggle = 'false';
						}
					?>
					<a href="userDatabase.php" aria-expanded="<?php echo $userDatabaseToggle ?>" class="dropdown-toggle">
						<div class="">
							<img src="assets/img/sidebar-icons/Payment Report.png" alt="Cancel Order">
							<span>User Database</span>
						</div>
					</a>
				</li>
		<?php
			} else{
		?>
				<?php
					if (in_array("185", $accessUserArray)){
				?>
						<li class="menu <?php echo $deliveryExecutivesActivation?>">
							<?php
								if($deliveryExecutivesToggle == ''){
									$deliveryExecutivesToggle = 'false';
								}
							?>
							<a href="delivery-executives.php" aria-expanded="<?php echo $deliveryExecutivesToggle ?>" class="dropdown-toggle">
								<div class="">
									<img src="assets/img/sidebar-icons/Dashboard.png" alt="Dashboard">
									<span> Delivery Executives</span>
								</div>
							</a>
						</li>
				<?php
					}
				?>

				<?php
					if (in_array("47", $accessUserArray) || in_array("94", $accessUserArray) || in_array("51", $accessUserArray) || in_array("50", $accessUserArray) || in_array("65", $accessUserArray) || in_array("70", $accessUserArray) || in_array("76", $accessUserArray) || in_array("78", $accessUserArray) || in_array("83", $accessUserArray) || in_array("85", $accessUserArray) || in_array("86", $accessUserArray) || in_array("191", $accessUserArray)){
				?>
						<li class="menu menu-heading">
							<div class="heading">
								<span>Master Control</span>
							</div>
						</li>
						<?php
							if (in_array("47", $accessUserArray)){
						?>
								<li class="menu <?php echo $cityActivation ?>">
									<?php
										if($cityToggle == ''){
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
						<?php
							}
						?>
						<?php
							if($control_id == 1){
								if (in_array("48", $accessUserArray)){
						?>
									<li class="menu <?php echo $areaActivation ?>">
										<?php
											if($areaToggle == ''){
												$areaToggle = 'false';
											}
										?>
										<a href="view-city.php" aria-expanded="<?php echo $areaToggle ?>" class="dropdown-toggle">
											<div class="">
											<img src="assets/img/sidebar-icons/City.png" alt="City">
												<span> Area</span>
											</div>
										</a>
									</li>
						<?php
								}
							}
						?>
						<!-- <li class="menu <?php echo $userActivation ?>">
							<?php
								if($userToggle == ''){
									$userToggle = 'false';
								}
							?>
							<a href="users.php" aria-expanded="<?php echo $userToggle ?>" class="dropdown-toggle">
								<div class="">
								<img src="assets/img/sidebar-icons/Admin.png" alt="User">
									<span> Users</span>
								</div>
							</a>
						</li> -->
						<?php
							if (in_array("94", $accessUserArray)){
						?>
								<li class="menu <?php echo $userDatabase ?>">
									<?php
										if($userDatabaseToggle == ''){
											$userDatabaseToggle = 'false';
										}
									?>
									<a href="userDatabase.php" aria-expanded="<?php echo $userDatabaseToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Payment Report.png" alt="Cancel Order">
											<span>User Database</span>
										</div>
									</a>
								</li>
						<?php
							}
						?>
						<?php
							if (in_array("191", $accessUserArray)){
						?>
								<!-- <li class="menu <?php echo $shopLoginStatus ?>">
									<?php
										if($shopLoginStatusToggle == ''){
											$shopLoginStatusToggle = 'false';
										}
									?>
									<a href="allShopOnlineStatusHistory.php" aria-expanded="<?php echo $shopLoginStatusToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Shop.png" alt="Cancel Order">
											<span>Shop Online Status</span>
										</div>
									</a>
								</li> -->
						<?php
							}
						?>
						<?php
							if($control_id != 6 && $control_id != 8){
								if (in_array("51", $accessUserArray)){
						?>
									<li class="menu <?php echo $serviceActivation ?>">
										<?php
											if($serviceToggle == ''){
												$serviceToggle = 'false';
											}
										?>
										<?php
											if($control_id == 1){
										?>
												<a href="city-service.php" aria-expanded="<?php echo $serviceToggle ?>" class="dropdown-toggle">
										<?php
											} else{
										?>
												<a href="service.php" aria-expanded="<?php echo $serviceToggle ?>" class="dropdown-toggle">
										<?php
											}
										?>
											<div class="">
											<img src="assets/img/sidebar-icons/Service.png" alt="Dashboard">
												<span> Market </span>
											</div>
										</a>
									</li>
						<?php
								}
							}
						?>
						<?php
							if (in_array("50", $accessUserArray)){
						?>
								<li class="menu <?php echo $deliveryPartnerActivation ?>">
									<?php
										if($deliveryPartnerToggle == ''){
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
						<?php
							}
						?>
						<?php
							if (in_array("65", $accessUserArray)){
						?>
								<li class="menu <?php echo $offerActivation ?>">
									<?php
										if($offerToggle == ''){
											$offerToggle = 'false';
										}
									?>
									<a href="offers.php" aria-expanded="<?php echo $offerToggle ?>" class="dropdown-toggle">
										<div class="">
										<img src="assets/img/sidebar-icons/Offers.png" alt="Offers">
											<span> Offers</span>
										</div>
									</a>
								</li>
						<?php
							}
						?>
						<?php
							if (in_array("70", $accessUserArray)){
						?>
								<!-- <li class="menu <?php echo $redeemPointsOfferActivation ?>">
									<?php
										if($redeemPointsOfferToggle == ''){
											$redeemPointsOfferToggle = 'false';
										}
									?>
									<a href="redeem_points_offer.php" aria-expanded="<?php echo $redeemPointsOfferToggle ?>" class="dropdown-toggle">
										<div class="">
										<img src="assets/img/sidebar-icons/Offers.png" alt="Offers">
											<span> Redeem Points Offers</span>
										</div>
									</a>
								</li> -->
						<?php
							}
						?>
						<?php
							if (in_array("76", $accessUserArray)){
						?>
								<!-- <li class="menu <?php echo $redeemPointsRequestActivation ?>">
									<?php
										if($redeemPointsRequestToggle == ''){
											$redeemPointsRequestToggle = 'false';
										}
									?>
									<a href="redeem_points_request.php" aria-expanded="<?php echo $redeemPointsRequestToggle ?>" class="dropdown-toggle">
										<div class="">
										<img src="assets/img/sidebar-icons/Offers.png" alt="Offers">
											<span> Redeem Points Request</span>
										</div>
									</a>
								</li> -->
						<?php
							}
						?>
						<?php
							if (in_array("78", $accessUserArray)){
						?>
								<li class="menu <?php echo $createaccountActivation ?>">
									<?php
										if($createaccountToggle == ''){
											$createaccountToggle = 'false';
										}
									?>
									<a href="create_account.php" aria-expanded="<?php echo $createaccountToggle ?>" class="dropdown-toggle">
										<div class="">
										<img src="assets/img/sidebar-icons/Admin.png" alt="User">
											<span> Create Account</span>
										</div>
									</a>
								</li>
						<?php
							}
						?>
						<?php
							if (in_array("83", $accessUserArray)){
						?>
								<li class="menu <?php echo $tipAmountActivation ?>">
									<?php
										if($tipAmountToggle == ''){
											$tipAmountToggle = 'false';
										}
									?>
									<a href="tip_amount.php" aria-expanded="<?php echo $tipAmountToggle ?>" class="dropdown-toggle">
										<div class="">
										<img src="assets/img/sidebar-icons/Payment Report.png" alt="Controls">
											<span> Tip Amount</span>
										</div>
									</a>
								</li>
						<?php
							}
						?>
						<?php
							if (in_array("85", $accessUserArray)){
						?>
								<li class="menu <?php echo $controlActivation ?>">
									<?php
										if($controlToggle == ''){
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
						<?php
							}
						?>
						<?php
							if (in_array("86", $accessUserArray)){
						?>
								<!-- <li class="menu <?php echo $scratchActivation ?>">
									<?php
										if($scratchToggle == ''){
											$scratchToggle = 'false';
										}
									?>
									<a href="scratch_card.php" aria-expanded="<?php echo $scratchToggle ?>" class="dropdown-toggle">
										<div class="">
										<img src="assets/img/sidebar-icons/Controls.png" alt="Controls">
											<span> Scratch Card</span>
										</div>
									</a>
								</li> -->
						<?php
							}
						?>
				<?php
					}
				?>

				<?php
					if (in_array("49", $accessUserArray) || in_array("95", $accessUserArray) || in_array("103", $accessUserArray) || in_array("107", $accessUserArray) || in_array("115", $accessUserArray) || in_array("120", $accessUserArray) || in_array("125", $accessUserArray) || in_array("129", $accessUserArray) || in_array("130", $accessUserArray) || in_array("134", $accessUserArray) || in_array("138", $accessUserArray) || in_array("139", $accessUserArray) || in_array("188", $accessUserArray)){
				?>

						<li class="menu menu-heading">
							<div class="heading">
								<span>Menus</span>
							</div>
						</li>
						<?php
							if (in_array("49", $accessUserArray)){
						?>
								<li class="menu <?php echo $shopActivation ?>">
									<?php
										if($shopToggle == ''){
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
						<?php
							}
						?>
						<?php
							if($control_id == 2){
								if (in_array("190", $accessUserArray)){
						?>
									<li class="menu <?php echo $shopCategoryActivation ?>">
										<?php
											if($shopCategoryToggle == ''){
												$shopCategoryToggle = 'false';
											}
										?>
										<a href="category.php?login_id=<?php echo $login_id;?>" aria-expanded="<?php echo $shopCategoryToggle ?>" class="dropdown-toggle">
											<div class="">
												<img src="assets/img/sidebar-icons/New Order.png" alt="Category">
												<span>Category</span>
											</div>
										</a>
									</li>
						<?php
								}

								if(in_array("188", $accessUserArray)){
						?>
									<li class="menu <?php echo $shopproductActivation ?>">
										<?php
											if($shopproductToggle == ''){
												$shopproductToggle = 'false';
											}
										?>
										<a href="product.php?login_id=<?php echo $login_id;?>" aria-expanded="<?php echo $shopproductToggle ?>" class="dropdown-toggle">
											<div class="">
												<img src="assets/img/sidebar-icons/Cancel Order.png" alt="Cancel Order">
												<span>Products</span>
											</div>
										</a>
									</li>
						<?php
								}
							}
						?>
						<?php
							if (in_array("95", $accessUserArray)){
						?>
								<li class="menu <?php echo $timeActivation ?>">
									<?php
										if($timingToggle == ''){
											$timingToggle = 'false';
										}
									?>
									<a href="timing_slab.php" aria-expanded="<?php echo $timingToggle ?>" class="dropdown-toggle">
										<div class="">
										<img src="assets/img/sidebar-icons/Timing.png" alt="Timing">
											<span> Timing</span>
										</div>
									</a>
								</li>
						<?php
							}
						?>
						<?php
							if (in_array("103", $accessUserArray)){
						?>
								<li class="menu <?php echo $newsActivation ?>">
									<?php
										if($newsToggle == ''){
											$newsToggle = 'false';
										}
									?>
									<a href="news-feed.php" aria-expanded="<?php echo $newsToggle ?>" class="dropdown-toggle">
										<div class="">
										<img src="assets/img/sidebar-icons/News Feed.png" alt="News Feed">
											<span> News Feeds</span>
										</div>
									</a>
								</li>
						<?php
							}
						?>
						<?php
							if (in_array("107", $accessUserArray)){
						?>
								<li class="menu <?php echo $bannerActivation ?>">
									<?php
										if($bannerToggle == ''){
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
						<?php
							}
						?>
						<?php
							if (in_array("115", $accessUserArray)){
						?>
								<li class="menu <?php echo $splashActivation ?>">
									<?php
										if($splashToggle == ''){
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
						<?php
							}
						?>
						<?php
							if (in_array("120", $accessUserArray)){
						?>
								<li class="menu <?php echo $cuisineActivation ?>">
									<?php
										if($cuisineToggle == ''){
											$cuisineToggle = 'false';
										}
									?>
									<a href="cuisine.php" aria-expanded="<?php echo $cuisineToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Cuisine.png" alt="Cuisine">
											<span> Cuisine</span>
										</div>
									</a>
								</li>
						<?php
							}
						?>
						<?php
							if (in_array("125", $accessUserArray)){
						?>
								<li class="menu <?php echo $topBrandActivation ?>">
									<?php
										if($topBrandToggle == ''){
											$topBrandToggle = 'false';
										}
									?>
									<a href="top_brands.php" aria-expanded="<?php echo $topBrandToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Admin.png" alt="Top Brands">
											<span> Top Brand</span>
										</div>
									</a>
								</li>
						<?php
							}
						?>
						<?php
							if (in_array("129", $accessUserArray)){
						?>
								<li class="menu <?php echo $instractionActivation ?>">
									<?php
										if($instractionToggle == ''){
											$instractionToggle = 'false';
										}
									?>
									<a href="delivery-instraction.php" aria-expanded="<?php echo $instractionToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Instrction.png" alt="Instrction">
											<span> Instruction</span>
										</div>
									</a>
								</li>
						<?php
							}
						?>
						<!-- <?php
							if (in_array("130", $accessUserArray)){
						?>
								<li class="menu <?php echo $deliverychargeActivation ?>">
									<?php
										if($deliverychargeToggle == ''){
											$deliverychargeToggle = 'false';
										}
									?>
									<a href="pickup-delivery-charge.php" aria-expanded="<?php echo $deliverychargeToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Pick & Delivery Report.png" alt="Pick & Delivery Report">
											<span> Connect Category</span>
										</div>
									</a>
								</li>
						<?php
							}
						?> -->
						<?php
							if (in_array("134", $accessUserArray)){
						?>
								<li class="menu <?php echo $unitActivation ?>">
									<?php
										if($unitToggle == ''){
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
						<?php
							}
						?>
						<?php
							if (in_array("138", $accessUserArray)){
						?>
								<li class="menu <?php echo $timeslotActivation ?>">
									<?php
										if($timeslotToggle == ''){
											$timeslotToggle = 'false';
										}
									?>
									<a href="tomorrow-timeslot.php" aria-expanded="<?php echo $timeslotToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Time slot.png" alt="Dashboard">
											<span> Time Slot</span>
										</div>
									</a>
								</li>
						<?php
							}
						?>
						<?php
							if (in_array("139", $accessUserArray)){
						?>
								<!-- <li class="menu <?php echo $preorderActivation ?>">
									<?php
										if($preorderToggle == ''){
											$preorderToggle = 'false';
										}
									?>
									<a href="all-preorder.php" aria-expanded="<?php echo $preorderToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Pre Order.png" alt="Pre Order">
											<span> Pre Order Shop</span>
										</div>
									</a>
								</li> -->
						<?php
							}
						?>
				<?php
					}
				?>

				<?php
					if (in_array("186", $accessUserArray) || in_array("187", $accessUserArray)){
				?>
						<li class="menu menu-heading">
							<div class="heading">
								<span>Notification</span>
							</div>
						</li>
						<?php
							if (in_array("186", $accessUserArray)){
						?>
								<li class="menu <?php echo $shopNotificationActivation ?>">
									<?php
										if($shopshopNotificationToggle == ''){
											$shopshopNotificationToggle = 'false';
										}
									?>
									<a href="merchant_notification.php" aria-expanded="<?php echo $shopshopNotificationToggle ?>" class="dropdown-toggle">
										<div class="">
										<img src="assets/img/sidebar-icons/Shop.png" alt="Shop">
											<span> Shop Notification</span>
										</div>
									</a>
								</li>
						<?php
							}
						?>
						<?php
							if (in_array("187", $accessUserArray)){
						?>
								<li class="menu <?php echo $riderNotificationActivation ?>">
									<?php
										if($riderNotificationToggle == ''){
											$riderNotificationToggle = 'false';
										}
									?>
									<a href="rider_notification.php" aria-expanded="<?php echo $riderNotificationToggle ?>" class="dropdown-toggle">
										<div class="">
										<img src="assets/img/sidebar-icons/Delivery Partner.png" alt="Delivery Partner">
											<span> Delivery Partner Notification</span>
										</div>
									</a>
								</li>
						<?php
							}
						?>
				<?php
					}
				?>

				<?php
					if (in_array("147", $accessUserArray) || in_array("148", $accessUserArray) || in_array("149", $accessUserArray) || in_array("150", $accessUserArray) || in_array("151", $accessUserArray) || in_array("152", $accessUserArray) || in_array("153", $accessUserArray) || in_array("154", $accessUserArray)){
				?>
						<li class="menu menu-heading">
							<div class="heading">
								<span>Moving Bazaar Orders</span>
							</div>
						</li>
						<?php
							if (in_array("147", $accessUserArray)){
						?>
								<li class="menu <?php echo $liveorderActivation ?>">
									<?php
										if($liveorderToggle == ''){
											$liveorderToggle = 'false';
										}
									?>
									<a href="live-orders.php" aria-expanded="<?php echo $liveorderToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/All Order.png" alt="Live Order">
											<span>Live Orders</span>
										</div>
									</a>
								</li>
						<?php
							}
						?>
						<?php
							if (in_array("148", $accessUserArray)){
						?>
								<li class="menu <?php echo $neworderActivation ?>">
									<?php
										if($neworderToggle == ''){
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
							}
						?>
						<?php
							if (in_array("149", $accessUserArray)){
						?>
								<li class="menu <?php echo $acceptorderActivation ?>">
									<?php
										if($acceptorderToggle == ''){
											$acceptorderToggle = 'false';
										}
									?>
									<a href="accept-orders.php" aria-expanded="<?php echo $acceptorderToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Accept Order.png" alt="Accept Order">
											<span>Accept Order</span>
										</div>
									</a>
								</li>
						<?php
							}
						?>
						<?php
							if (in_array("150", $accessUserArray)){
						?>
								<li class="menu <?php echo $pickuporderActivation ?>">
									<?php
										if($pickuporderToggle == ''){
											$pickuporderToggle = 'false';
										}
									?>
									<a href="pickup-orders.php" aria-expanded="<?php echo $pickuporderToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Accept Order.png" alt="Pickup Order">
											<span>Pickup Order</span>
										</div>
									</a>
								</li>
						<?php
							}
						?>
						<?php
							if (in_array("151", $accessUserArray)){
						?>
								<li class="menu <?php echo $deliverorderActivation ?>">
									<?php
										if($deliverorderToggle == ''){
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
						<?php
							}
						?>
						<?php
							if (in_array("152", $accessUserArray)){
						?>
								<li class="menu <?php echo $cancelorderActivation ?>">
									<?php
										if($cancelorderToggle == ''){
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
						<?php
							}
						?>
						<?php
							if (in_array("153", $accessUserArray)){
						?>
								<!-- <li class="menu <?php echo $pendingorderActivation ?>">
									<?php
										if($pendingorderToggle == ''){
											$pendingorderToggle = 'false';
										}
									?>
									<a href="pending-orders.php" aria-expanded="<?php echo $pendingorderToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Pending Order.png" alt="Pending Order">
											<span>Pending Order</span>
										</div>
									</a>
								</li> -->
						<?php
							}
						?>
						<?php
							if (in_array("154", $accessUserArray)){
						?>
								<!-- <li class="menu <?php echo $preorderlistActivation ?>">
									<?php
										if($preorderlistToggle == ''){
											$preorderlistToggle = 'false';
										}
									?>
									<a href="preorder.php" aria-expanded="<?php echo $preorderlistToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Pre Order.png" alt="Pre Order">
											<span> Pre Order</span>
										</div>
									</a>
								</li> -->
						<?php
							}
						?>
				<?php
					}
				?>

				<?php
					if (in_array("154", $accessUserArray) || in_array("155", $accessUserArray) || in_array("156", $accessUserArray) || in_array("157", $accessUserArray) || in_array("158", $accessUserArray) || in_array("159", $accessUserArray)){
				?>
						<li class="menu menu-heading">
							<div class="heading">
								<span>Pre Orders</span>
							</div>
						</li>
						<?php
							if (in_array("154", $accessUserArray)){
						?>
								<!-- <li class="menu <?php echo $neworderpreActivation ?>">
									<?php
										if($neworderpreToggle == ''){
											$neworderpreToggle = 'false';
										}
									?>
									<a href="new-orders-preorder.php" aria-expanded="<?php echo $neworderpreToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/New Order.png" alt="New Order">
											<span>New Order</span>
										</div>
									</a>
								</li> -->
						<?php
							}
						?>
						<?php
							if (in_array("155", $accessUserArray)){
						?>
								<!-- <li class="menu <?php echo $acceptorderpreActivation ?>">
									<?php
										if($acceptorderpreToggle == ''){
											$acceptorderpreToggle = 'false';
										}
									?>
									<a href="accept-orders-preorder.php" aria-expanded="<?php echo $acceptorderpreToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Accept Order.png" alt="Accept Order">
											<span>Accept Order</span>
										</div>
									</a>
								</li> -->
						<?php
							}
						?>
						<?php
							if (in_array("156", $accessUserArray)){
						?>
								<!-- <li class="menu <?php echo $pickuporderpreActivation ?>">
									<?php
										if($pickuporderpreToggle == ''){
											$pickuporderpreToggle = 'false';
										}
									?>
									<a href="pickup-orders-preorder.php" aria-expanded="<?php echo $pickuporderpreToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Accept Order.png" alt="Pickup Order">
											<span>Pickup Order</span>
										</div>
									</a>
								</li> -->
						<?php
							}
						?>
						<?php
							if (in_array("157", $accessUserArray)){
						?>
								<!-- <li class="menu <?php echo $deliverorderpreActivation ?>">
									<?php
										if($deliverorderpreToggle == ''){
											$deliverorderpreToggle = 'false';
										}
									?>
									<a href="deliver-orders-preorder.php" aria-expanded="<?php echo $deliverorderpreToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Deliver Order.png" alt="Deliver Order">
											<span>Deliver Order</span>
										</div>
									</a>
								</li> -->
						<?php
							}
						?>
						<?php
							if (in_array("158", $accessUserArray)){
						?>
								<!-- <li class="menu <?php echo $cancelorderpreActivation ?>">
									<?php
										if($cancelorderpreToggle == ''){
											$cancelorderpreToggle = 'false';
										}
									?>
									<a href="cancel-orders-preorder.php" aria-expanded="<?php echo $cancelorderpreToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Cancel Order.png" alt="Cancel Order">
											<span>Cancel Order</span>
										</div>
									</a>
								</li> -->
						<?php
							}
						?>
						<?php
						 	// Always disable
							if (in_array("159", $accessUserArray)){
						?>
								<!-- <li class="menu <?php echo $pendingorderpreActivation ?>">
									<?php
										if($pendingorderpreToggle == ''){
											$pendingorderpreToggle = 'false';
										}
									?>
									<a href="pending-orders-preorder.php" aria-expanded="<?php echo $pendingorderpreToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Pending Order.png" alt="Pending Order">
											<span>Pending Order</span>
										</div>
									</a>
								</li> -->
						<?php
							}
						?>
				<?php
					}
				?>

				<?php
					if (in_array("160", $accessUserArray) || in_array("161", $accessUserArray) || in_array("162", $accessUserArray) || in_array("163", $accessUserArray) || in_array("164", $accessUserArray) || in_array("165", $accessUserArray)){
				?>
						<!-- <li class="menu menu-heading">
							<div class="heading">
								<span>Batch Orders</span>
							</div>
						</li> -->
						<?php
							if (in_array("160", $accessUserArray)){
						?>
								<!-- <li class="menu <?php echo $liveBatchOrderActivation ?>">
									<?php
										if($liveBatchOrderToggle == ''){
											$liveBatchOrderToggle = 'false';
										}
									?>
									<a href="live-batch-orders.php" aria-expanded="<?php echo $liveBatchOrderToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/New Order.png" alt="All Order">
											<span>Live Orders</span>
										</div>
									</a>
								</li> -->
						<?php
							}
						?>
						<?php
							if (in_array("161", $accessUserArray)){
						?>
								<!-- <li class="menu <?php echo $newbatchorderActivation ?>">
									<?php
										if($batchorderToggle == ''){
											$batchorderToggle = 'false';
										}
									?>
									<a href="new-batch.php" aria-expanded="<?php echo $batchorderToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/New Order.png" alt="All Order">
											<span>New Orders</span>
										</div>
									</a>
								</li> -->
						<?php
							}
						?>
						<?php
							if (in_array("162", $accessUserArray)){
						?>
								<!-- <li class="menu <?php echo $acceptbatchorderActivation ?>">
									<?php
										if($acceptbatchorderToggle == ''){
											$acceptbatchorderToggle = 'false';
										}
									?>
									<a href="accept-batch-order.php" aria-expanded="<?php echo $acceptbatchorderToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Accept Order.png" alt="All Order">
											<span>Accept Orders</span>
										</div>
									</a>
								</li> -->
						<?php
							}
						?>
						<?php
							if (in_array("163", $accessUserArray)){
						?>
								<!-- <li class="menu <?php echo $pickupbatchorderActivation ?>">
									<?php
										if($pickupbatchorderToggle == ''){
											$pickupbatchorderToggle = 'false';
										}
									?>
									<a href="pickup-batch-order.php" aria-expanded="<?php echo $pickupbatchorderToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Accept Order.png" alt="Pickeup Order">
											<span>Pickedup Orders</span>
										</div>
									</a>
								</li> -->
						<?php
							}
						?>
						<?php
							if (in_array("164", $accessUserArray)){
						?>
								<!-- <li class="menu <?php echo $deliverbatchorderActivation ?>">
									<?php
										if($deliverbatchorderToggle == ''){
											$deliverbatchorderToggle = 'false';
										}
									?>
									<a href="delivered-batch-order.php" aria-expanded="<?php echo $deliverbatchorderToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Deliver Order.png" alt="Pickeup Order">
											<span>Delivered Orders</span>
										</div>
									</a>
								</li> -->
						<?php
							}
						?>
						<?php
							if (in_array("165", $accessUserArray)){
						?>
								<!-- <li class="menu <?php echo $cancelledbatchorderActivation ?>">
									<?php
										if($cancelledbatchorderToggle == ''){
											$cancelledbatchorderToggle = 'false';
										}
									?>
									<a href="cancelled-batch-order.php" aria-expanded="<?php echo $cancelledbatchorderToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Cancel Order.png" alt="All Order">
											<span>Cancelled Orders</span>
										</div>
									</a>
								</li> -->
						<?php
							}
						?>
				<?php
					}
				?>

				<?php
					if (in_array("167", $accessUserArray)){
				?>
						<li class="menu menu-heading">
							<div class="heading">
								<span>All Order</span>
							</div>
						</li>
						<li class="menu <?php echo $allorderActivation ?>">
							<?php
								if($allorderToggle == ''){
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

				<!-- <?php
					if (in_array("168", $accessUserArray) || in_array("169", $accessUserArray) || in_array("170", $accessUserArray) || in_array("171", $accessUserArray) || in_array("172", $accessUserArray) || in_array("173", $accessUserArray)){
				?>
						<li class="menu menu-heading">
							<div class="heading">
								<span>Connect Orders</span>
							</div>
						</li>
						<?php
							if (in_array("168", $accessUserArray)){
						?>
								<li class="menu <?php echo $liveConnectActivation ?>">
									<?php
										if($liveConnectToggle == ''){
											$liveConnectToggle = 'false';
										}
									?>
									<a href="live-connect-orders.php" aria-expanded="<?php echo $liveConnectToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Pending Order.png" alt="Pending Order">
											<span>Live Orders</span>
										</div>
									</a>
								</li>
						<?php
							}
						?>
						<?php
							if (in_array("169", $accessUserArray)){
						?>
								<li class="menu <?php echo $pendingorderconnectActivation ?>">
									<?php
										if($pendingorderconnectToggle == ''){
											$pendingorderconnectToggle = 'false';
										}
									?>
									<a href="pending-orders-connect.php" aria-expanded="<?php echo $pendingorderconnectToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Pending Order.png" alt="Pending Order">
											<span>New Order</span>
										</div>
									</a>
								</li>
						<?php
							}
						?>
						<?php
							if (in_array("170", $accessUserArray)){
						?>
								<li class="menu <?php echo $acceptorderconnectActivation ?>">
									<?php
										if($acceptorderconnectToggle == ''){
											$acceptorderconnectToggle = 'false';
										}
									?>
									<a href="accept-orders-connect.php" aria-expanded="<?php echo $acceptorderconnectToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Accept Order.png" alt="Accept Order">
											<span>Accept Order</span>
										</div>
									</a>
								</li>
						<?php
							}
						?>
						<?php
							if (in_array("171", $accessUserArray)){
						?>
								<li class="menu <?php echo $pickuporderconnectActivation ?>">
									<?php
										if($pickuporderconnectToggle == ''){
											$pickuporderconnectToggle = 'false';
										}
									?>
									<a href="pickup-orders-connect.php" aria-expanded="<?php echo $pickuporderconnectToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Accept Order.png" alt="Pickup Order">
											<span>Pickup Order</span>
										</div>
									</a>
								</li>
						<?php
							}
						?>
						<?php
							if (in_array("172", $accessUserArray)){
						?>
								<li class="menu <?php echo $deliverorderconnectActivation ?>">
									<?php
										if($deliverorderconnectToggle == ''){
											$deliverorderconnectToggle = 'false';
										}
									?>
									<a href="deliver-orders-connect.php" aria-expanded="<?php echo $deliverorderconnectToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Deliver Order.png" alt="Deliver Order">
											<span>Deliver Order</span>
										</div>
									</a>
								</li>
						<?php
							}
						?>
						<?php
							if (in_array("173", $accessUserArray)){
						?>
								<li class="menu <?php echo $cancelorderconnectActivation ?>">
									<?php
										if($cancelorderconnectToggle == ''){
											$cancelorderconnectToggle = 'false';
										}
									?>
									<a href="cancel-orders-connect.php" aria-expanded="<?php echo $cancelorderconnectToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Cancel Order.png" alt="Cancel Order">
											<span>Cancel Order</span>
										</div>
									</a>
								</li>
						<?php
							}
						?>
				<?php
					}
				?> -->

				<?php
					if (in_array("175", $accessUserArray) || in_array("197", $accessUserArray) || in_array("198", $accessUserArray)){
				?>
						<li class="menu menu-heading">
							<div class="heading">
								<span>Create Order</span>
							</div>
						</li>
						<?php
							if (in_array("197", $accessUserArray)){
						?>
								<li class="menu <?php echo $createNormalOrderActivation ?>">
									<?php
										if($createNormalOrderToggle == ''){
											$createNormalOrderToggle = 'false';
										}
									?>
									<a href="create-normal-order.php" aria-expanded="<?php echo $createNormalOrderToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/New Order.png" alt="Normal Order">
											<span>Normal Order</span>
										</div>
									</a>
								</li>
						<?php
							}
						?>
						<?php
							if (in_array("175", $accessUserArray)){
						?>
								<!-- <li class="menu <?php echo $createConnectOrderActivation ?>">
									<?php
										if($createConnectOrderToggle == ''){
											$createConnectOrderToggle = 'false';
										}
									?>
									<a href="create-connect-batch-order.php" aria-expanded="<?php echo $createConnectOrderToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/New Order.png" alt="All Order">
											<span>Connect & Batch Orders</span>
										</div>
									</a>
								</li> -->
						<?php
							}
						?>
						<?php
							if (in_array("198", $accessUserArray)){
						?>
								<li class="menu <?php echo $createOtherOrderActivation ?>">
									<?php
										if($createOtherOrderToggle == ''){
											$createOtherOrderToggle = 'false';
										}
									?>
									<a href="create-other-order.php" aria-expanded="<?php echo $createOtherOrderToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/New Order.png" alt="Other Order">
											<span>Other Order</span>
										</div>
									</a>
								</li>
						<?php
							}
						?>
				<?php
					}
				?>

				<?php
					if (in_array("176", $accessUserArray) || in_array("177", $accessUserArray) || in_array("178", $accessUserArray) || in_array("179", $accessUserArray) || in_array("180", $accessUserArray) || in_array("181", $accessUserArray) || in_array("182", $accessUserArray) || in_array("183", $accessUserArray) || in_array("184", $accessUserArray) || in_array("189", $accessUserArray) || in_array("192", $accessUserArray)){
				?>
						<li class="menu menu-heading">
							<div class="heading">
								<span>Reports</span>
							</div>
						</li>
						<?php
							if (in_array("176", $accessUserArray)){
						?>
								<li class="menu <?php echo $reportActivation ?>">
									<?php
										if($dailyreportToggle == ''){
											$dailyreportToggle = 'false';
										}
									?>
									<a href="daily-report.php" aria-expanded="<?php echo $dailyreportToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Daily Report.png" alt="Daily Report">
											<span>Daily Report</span>
										</div>
									</a>
								</li>
						<?php
							}
						?>
						<?php
							if (in_array("177", $accessUserArray)){
						?>
								<li class="menu <?php echo $paymentreportActivation ?>">
									<?php
										if($paymentreportToggle == ''){
											$paymentreportToggle = 'false';
										}
									?>
									<a href="payment-report.php" aria-expanded="<?php echo $paymentreportToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Payment Report.png" alt="Payment Report">
											<span>Payment Report</span>
										</div>
									</a>
								</li>
						<?php
							}
						?>
						<?php
							if (in_array("178", $accessUserArray)){
						?>
								<li class="menu <?php echo $shopreportActivation ?>">
									<?php
										if($shopreportToggle == ''){
											$shopreportToggle = 'false';
										}
									?>
									<a href="view-shop-order-details.php" aria-expanded="<?php echo $shopreportToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Shop.png" alt="Shop Report">
											<span>Shop Report</span>
										</div>
									</a>
								</li>
						<?php
							}
						?>
						<?php
							if (in_array("179", $accessUserArray)){
						?>
								<li class="menu <?php echo $pickdeliveryActivation ?>">
									<?php
										if($pickdeliveryreportToggle == ''){
											$pickdeliveryreportToggle = 'false';
										}
									?>
									<a href="pick-delivery-report.php" aria-expanded="<?php echo $pickdeliveryreportToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Pickup & Delivery.png" alt="Pickup & Delivery">
											<span>Pick & Delivery Report</span>
										</div>
									</a>
								</li>
						<?php
							}
						?>
						<?php
							if (in_array("180", $accessUserArray)){
						?>
								<li class="menu <?php echo $deliveryboyActivation ?>">
									<?php
										if($deliveryboyreportToggle == ''){
											$deliveryboyreportToggle = 'false';
										}
									?>
									<a href="delivery-boy-report.php" aria-expanded="<?php echo $deliveryboyreportToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Delivery Partner.png" alt="Delivery Partner">
											<span>Delivery Boy Report</span>
										</div>
									</a>
								</li>
						<?php
							}
						?>
						<?php
							if (in_array("181", $accessUserArray)){
						?>
								<li class="menu <?php echo $ratingReportActivation ?>">
									<?php
										if($ratingReportToggle == ''){
											$ratingReportToggle = 'false';
										}
									?>
									<a href="ratingReport.php" aria-expanded="<?php echo $ratingReportToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Delivery Partner.png" alt="Delivery Partner">
											<span>Rating Report</span>
										</div>
									</a>
								</li>
						<?php
							}
						?>
						<?php
							if (in_array("182", $accessUserArray)){
						?>
								<!-- <li class="menu <?php echo $appOrderReportActivation ?>">
									<?php
										if($appOrderReportToggle == ''){
											$appOrderReportToggle = 'false';
										}
									?>
									<a href="appOrderReport.php" aria-expanded="<?php echo $appOrderReportToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Payment Report.png" alt="Payment Report">
											<span>App Order Report</span>
										</div>
									</a>
								</li> -->
						<?php
							}
						?>
						<?php
							if (in_array("189", $accessUserArray)){
						?>
								<!-- <li class="menu <?php echo $onlinePaymentOrdersActivation ?>">
									<?php
										if($onlinePaymentOrdersToggle == ''){
											$onlinePaymentOrdersToggle = 'false';
										}
									?>
									<a href="onlinePaymentOrders.php" aria-expanded="<?php echo $onlinePaymentOrdersToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Payment Report.png" alt="Payment Report">
											<span>Online Order Report</span>
										</div>
									</a>
								</li> -->
						<?php
							}
						?>
						<?php
							if (in_array("192", $accessUserArray)){
						?>
								<!-- <li class="menu <?php echo $codToOnlineOrderActivation ?>">
									<?php
										if($codToOnlineToggle == ''){
											$codToOnlineToggle = 'false';
										}
									?>
									<a href="codToOnline.php" aria-expanded="<?php echo $codToOnlineToggle ?>" class="dropdown-toggle">
										<div class="">
											<img src="assets/img/sidebar-icons/Payment Report.png" alt="Payment Report">
											<span>COD To Online</span>
										</div>
									</a>
								</li> -->
						<?php
							}
						?>
						<?php
							if($control_id == 10){
								if (in_array("184", $accessUserArray)){
						?>
									<li class="menu <?php echo $accountPaymentActivation ?>">
										<?php
											if($accountPaymentToggle == ''){
												$accountPaymentToggle = 'false';
											}
										?>
										<a href="accountPayment.php" aria-expanded="<?php echo $accountPaymentToggle ?>" class="dropdown-toggle">
											<div class="">
												<img src="assets/img/sidebar-icons/Payment Report.png" alt="Cancel Order">
												<span>Payment</span>
											</div>
										</a>
									</li>
						<?php
								}
							}
						?>
						<?php
							if($control_id == 2){
								if (in_array("183", $accessUserArray)){
						?>
									<li class="menu <?php echo $shopPayment ?>">
										<?php
											if($shopPaymentToggle == ''){
												$shopPaymentToggle = 'false';
											}
										?>
										<a href="shopPayment.php" aria-expanded="<?php echo $shopPaymentToggle ?>" class="dropdown-toggle">
											<div class="">
												<img src="assets/img/sidebar-icons/Payment Report.png" alt="Cancel Order">
												<span>Payment</span>
											</div>
										</a>
									</li>
						<?php
								}
							}
						?>
				<?php
					}
				?>
		<?php
			}
		?>
		</ul>
	</nav>
</div>