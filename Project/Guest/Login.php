<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST['btn_submit'])) {
    $Email = $_POST['txt_email'];
    $Password = $_POST['txt_password'];
    
    $selAdmin = "SELECT * FROM tbl_admin WHERE admin_email='" . $Email . "' AND admin_password='" . $Password . "'";
    $resultAdmin = $Con->query($selAdmin);
    
    $selUser = "SELECT * FROM tbl_user WHERE user_email='" . $Email . "' AND user_password='" . $Password . "'";
    $resultUser = $Con->query($selUser);
        
    $selStaff = "SELECT * FROM tbl_staff WHERE staff_email='" . $Email . "' AND staff_password='" . $Password . "'";
    $resultStaff = $Con->query($selStaff);
    
    if ($rowUser = $resultUser->fetch_assoc()) {
        $_SESSION['uid'] = $rowUser['user_id'];
        header("location:../User/HomePage.php");
    }
    
    else if ($rowStaff = $resultStaff->fetch_assoc()) {
        $_SESSION['stid'] = $rowStaff['staff_id'];
        header("location:../Staff/HomePage.php");
    }
    else if ($rowAdmin = $resultAdmin->fetch_assoc()) {
        $_SESSION['aid'] = $rowAdmin['admin_id'];
        header("location:../Admin/HomePage.php");
    }
    else {
        ?>
        <script>
        alert("Invalid Login");
        window.location = "Login.php";
        </script>
        <?php
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>MotoServ • Login</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
<style>
html, body {
	margin: 0;
	padding: 0;
	height: 100%;
	font-family: 'Poppins', Arial, Helvetica, sans-serif;
	background: linear-gradient(135deg, #0f172a 0%, #111827 35%, #0b1220 100%);
}
.page {
	min-height: 100vh;
	display: flex;
	align-items: center;
	justify-content: center;
	padding: 24px;
}
.container {
	width: 100%;
	max-width: 960px;
	display: grid;
	grid-template-columns: 1fr 1fr;
	gap: 24px;
	background: #ffffff;
	border-radius: 16px;
	box-shadow: 0 20px 60px rgba(0,0,0,0.35);
	overflow: hidden;
}
.brand {
	background: radial-gradient(1200px 800px at -10% -10%, #0ea5e9 0%, transparent 60%),
	            radial-gradient(1000px 600px at 120% 120%, #22d3ee 0%, transparent 60%),
	            linear-gradient(135deg, #0f172a, #0b1220);
	color: #e5f7ff;
	padding: 40px 32px;
	display: flex;
	flex-direction: column;
	justify-content: center;
}
.brand-header { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; }
.logo { width: 44px; height: 44px; border-radius: 10px; background: linear-gradient(135deg, #22d3ee, #0ea5e9); display: inline-flex; align-items: center; justify-content: center; color: #0b1220; font-weight: 800; font-size: 20px; }
.brand h1 { margin: 0; font-size: 28px; font-weight: 700; }
.brand p { margin: 8px 0 24px 0; color: #cceefe; }
.brand .lottie { width: 100%; max-width: 480px; margin: 0 auto; }

.form { padding: 32px 28px; display: flex; flex-direction: column; justify-content: center; }
.form h2 { margin: 0 0 8px 0; font-size: 24px; color: #0f172a; font-weight: 700; }
.form .subtitle { margin: 0 0 24px 0; color: #475569; font-size: 14px; }
.field { display: flex; flex-direction: column; margin-bottom: 16px; }
.label { font-size: 13px; color: #0f172a; margin-bottom: 6px; font-weight: 600; }
.input { border: 1px solid #e5e7eb; border-radius: 10px; padding: 12px 14px; font-size: 14px; outline: none; background: #ffffff; transition: border-color .2s ease, box-shadow .2s ease; width: 100%; }
.input:focus { border-color: #0ea5e9; box-shadow: 0 0 0 4px rgba(14,165,233,0.15); }
.password-wrap { position: relative; }
.toggle-pass { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); border: none; background: transparent; cursor: pointer; color: #0ea5e9; font-weight: 600; }
.actions { display: flex; align-items: center; gap: 12px; margin-top: 8px; }
.btn-primary, .btn-secondary { padding: 12px 16px; border-radius: 10px; border: none; cursor: pointer; font-weight: 600; font-size: 14px; }
.btn-primary { background: linear-gradient(135deg, #0ea5e9, #22d3ee); color: #0b1220; }
.btn-primary:hover { filter: brightness(0.95); }
.btn-secondary { background: #eef2f7; color: #0f172a; }
.helper { margin-top: 10px; font-size: 13px; color: #475569; }
@media (max-width: 900px) { .container { grid-template-columns: 1fr; } .brand { display: none; } }
</style>
<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
</head>

<body>
<div class="page">
	<div class="container">
		<div class="brand">
			<div class="brand-header">
				<div class="logo">MS</div>
				<div>
					<h1>MotoServ</h1>
					<p>Welcome back! Continue your trusted bike servicing bookings.</p>
				</div>
			</div>
			<lottie-player class="lottie" src="https://lottie.host/24befd76-955c-485a-8784-9064ec872251/tTXctamKG4.json" background="transparent" speed="1" loop autoplay></lottie-player>
		</div>
		<div class="form">
			<h2>Sign in</h2>
			<p class="subtitle">Use your email and password to access MotoServ.</p>
			<form id="form1" name="form1" method="post" action="" onsubmit="return validateLogin()">
				<div class="field">
					<label class="label" for="txt_email">Email</label>
					<input class="input" type="email" name="txt_email" id="txt_email" placeholder="name@email.com" required />
				</div>
				<div class="field">
					<label class="label" for="txt_password">Password</label>
					<div class="password-wrap">
						<input class="input" type="password" name="txt_password" id="txt_password" placeholder="Your password" minlength="6" required />
						<button type="button" class="toggle-pass" onclick="togglePassword(this)"><i class="fa-solid fa-eye"></i></button>
					</div>
				</div>
				<div class="actions">
					<input class="btn-primary" type="submit" name="btn_submit" id="btn_submit" value="Sign in" />
					<input class="btn-secondary" type="reset" value="Reset" />
				</div>
				<p class="helper">New to MotoServ? <a href="UserRegistration.php" style="color:#0ea5e9; text-decoration:none; font-weight:600;">Create an account</a></p>
			</form>
		</div>
	</div>
</div>
</body>
</html>
<script>
function togglePassword(btn) {
	var wrap = btn && btn.closest('.password-wrap');
	if (!wrap) return;
	var el = wrap.querySelector('input');
	var icon = btn.querySelector('i');
	if (!el || !icon) return;
	if (el.type === 'password') {
		el.type = 'text';
		icon.classList.remove('fa-eye');
		icon.classList.add('fa-eye-slash');
	} else {
		el.type = 'password';
		icon.classList.remove('fa-eye-slash');
		icon.classList.add('fa-eye');
	}
}
function validateLogin() {
	var email = document.getElementById('txt_email').value.trim();
	var pass = document.getElementById('txt_password').value;
	if (!email || !pass) return false;
	return true;
}
</script>