<?php
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}
if (!isset($_SESSION['uid']) || empty($_SESSION['uid'])) {
	?>
	<script>
		alert("Please login to continue");
		window.location = "../Guest/Login.php";
	</script>
	<?php
	exit();
}
?>
<!doctype html>
<html lang="en">

<head>
	<title>MotoServ &mdash; Bike Servicing</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700;900&display=swap" rel="stylesheet">

	<link rel="stylesheet" href="fonts/icomoon/style.css">

	<link rel="stylesheet" href="../Assets/Templates/Main/css/bootstrap.min.css">
	<link rel="stylesheet" href="../Assets/Templates/Main/css/bootstrap-datepicker.css">
	<link rel="stylesheet" href="../Assets/Templates/Main/css/jquery.fancybox.min.css">
	<link rel="stylesheet" href="../Assets/Templates/Main/css/owl.carousel.min.css">
	<link rel="stylesheet" href="../Assets/Templates/Main/css/owl.theme.default.min.css">
	<link rel="stylesheet" href="fonts/flaticon/font/flaticon.css">
	<link rel="stylesheet" href="../Assets/Templates/Main/css/aos.css">

	<link rel="stylesheet" href="../Assets/Templates/Main/css/style.css">
	<style>
	.site-navbar {
		background: linear-gradient(180deg, rgba(0, 0, 0, 0.55) 0%, rgba(0, 0, 0, 0.35) 60%, rgba(0, 0, 0, 0) 100%);
	}
	.site-logo a {
		color: #ffffff !important;
		text-shadow: 0 1px 2px rgba(0, 0, 0, 0.6);
	}
	.site-menu.main-menu>li>a {
		color: #f8fafc !important;
		text-shadow: 0 1px 2px rgba(0, 0, 0, 0.6);
	}
	.site-menu.main-menu>li>a:hover {
		color: #22d3ee !important;
	}
	.site-menu-toggle .icon-menu {
		color: #ffffff;
	}
	</style>
</head>

<body>

	<div class="site-wrap" id="home-section">

		<div class="site-mobile-menu site-navbar-target">
			<div class="site-mobile-menu-header">
				<div class="site-mobile-menu-close mt-3">
					<span class="icon-close2 js-menu-toggle"></span>
				</div>
			</div>
			<div class="site-mobile-menu-body"></div>
		</div>

		<header class="site-navbar site-navbar-target" role="banner">

			<div class="container">
				<div class="row align-items-center position-relative">

					<div class="col-3">
						<div class="site-logo">
							<a href="HomePage.php"><strong>MotoServ</strong></a>
						</div>
					</div>

					<div class="col-9  text-right">

						<span class="d-inline-block d-lg-none"><a href="#"
								class=" site-menu-toggle js-menu-toggle py-5 "><span
									class="icon-menu h3 text-black"></span></a></span>

						<nav class="site-navigation text-right ml-auto d-none d-lg-block" role="navigation">
							<ul class="site-menu main-menu js-clone-nav ml-auto ">
								<li><a href="HomePage.php" class="nav-link">Home</a></li>
								<li><a href="ViewServiceCenter.php" class="nav-link">Service Centers</a></li>
								<li><a href="MyBooking.php" class="nav-link">My Bookings</a></li>
								<li><a href="MyProfile.php" class="nav-link">My Profile</a></li>
								<li><a href="Complaint.php" class="nav-link">Complaint</a></li>
								<li><a href="Feedback.php" class="nav-link">Feedback</a></li>
								<li><a href="Logout.php" class="nav-link" style="color:#22d3ee; font-weight:700;">Logout</a></li>
							</ul>
						</nav>
					</div>

				</div>
			</div>

		</header>

