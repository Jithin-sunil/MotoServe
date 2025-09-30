<?php
include("../Assets/Connection/Connection.php");

if (isset($_POST['btn_submit'])) {
    $Name = $_POST['txt_name'];
    $Email = $_POST['txt_email'];
    $Address = $_POST['txt_address'];
    $Contact = $_POST['txt_contact'];
    $District = $_POST['sel_district'];
    $Place = $_POST['sel_place'];
    $password = $_POST['txt_password'];
    
    $Photo = $_FILES['file_photo']['name'];
    $Photopath = $_FILES['file_photo']['tmp_name'];
    move_uploaded_file($Photopath, "../Assets/Files/User/Photo/" . $Photo);
    
    $checkQry = "SELECT * FROM tbl_user WHERE user_email='" . $Email . "'";
    $checkRes = $Con->query($checkQry);
    
    if ($checkRes->num_rows > 0) {
        ?>
        <script>
            alert("Email already exists!");
            window.location = "UserRegistration.php";
        </script>
        <?php
    } else {
        $insQry = "INSERT INTO tbl_user(user_name, user_email, user_contact, user_address, user_photo, user_password, place_id) 
                   VALUES ('" . $Name . "','" . $Email . "','" . $Contact . "','" . $Address . "','" . $Photo . "','" . $password . "','" . $Place . "')";
        if ($Con->query($insQry)) {
            ?>
            <script>
                alert("User Registered Successfully");
                window.location = "Login.php";
            </script>
            <?php
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>MotoServ • User Registration</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
<style>
/* Layout */
html, body {
	margin: 0;
	padding: 0;
	height: 100%;
	font-family: 'Poppins', Arial, Helvetica, sans-serif;
	background: linear-gradient(135deg, #0f172a 0%, #111827 35%, #0b1220 100%);
	color: #0f172a;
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
	max-width: 1080px;
	display: grid;
	grid-template-columns: 1.1fr 1fr;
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
	position: relative;
}
.brand-header {
	display: flex;
	align-items: center;
	gap: 12px;
	margin-bottom: 16px;
}
.logo {
	width: 44px;
	height: 44px;
	border-radius: 10px;
	background: linear-gradient(135deg, #22d3ee, #0ea5e9);
	display: inline-flex;
	align-items: center;
	justify-content: center;
	color: #0b1220;
	font-weight: 800;
	font-size: 20px;
}
.brand h1 {
	margin: 0;
	font-size: 28px;
	font-weight: 700;
}
.brand p {
	margin: 8px 0 24px 0;
	color: #cceefe;
	font-weight: 400;
}
.brand .lottie {
	width: 100%;
	max-width: 520px;
	margin: 0 auto;
}
.form {
	padding: 32px 28px;
	display: flex;
	flex-direction: column;
	justify-content: center;
}
.form h2 {
	margin: 0 0 8px 0;
	font-size: 24px;
	color: #0f172a;
	font-weight: 700;
}
.form .subtitle {
	margin: 0 0 24px 0;
	color: #475569;
	font-size: 14px;
}
.grid {
	display: grid;
	grid-template-columns: 1fr 1fr;
	gap: 16px;
}
.full {
	grid-column: 1 / -1;
}
.field {
	display: flex;
	flex-direction: column;
}
.label {
	font-size: 13px;
	color: #0f172a;
	margin-bottom: 6px;
	font-weight: 600;
}
.input, .textarea, .select, .file {
	border: 1px solid #e5e7eb;
	border-radius: 10px;
	padding: 12px 14px;
	font-size: 14px;
	outline: none;
	background: #ffffff;
	transition: border-color .2s ease, box-shadow .2s ease;
}
.textarea { min-height: 96px; resize: vertical; }
.input:focus, .textarea:focus, .select:focus, .file:focus {
	border-color: #0ea5e9;
	box-shadow: 0 0 0 4px rgba(14,165,233,0.15);
}
.row {
	display: flex;
	align-items: center;
	gap: 10px;
}
.password-wrap { position: relative; }
.toggle-pass {
	position: absolute;
	right: 12px;
	top: 50%;
	transform: translateY(-50%);
	border: none;
	background: transparent;
	cursor: pointer;
	color: #0ea5e9;
	font-weight: 600;
}
.actions {
	display: flex;
	align-items: center;
	gap: 12px;
	margin-top: 8px;
}
.btn-primary, .btn-secondary {
	padding: 12px 16px;
	border-radius: 10px;
	border: none;
	cursor: pointer;
	font-weight: 600;
	font-size: 14px;
}
.btn-primary {
	background: linear-gradient(135deg, #0ea5e9, #22d3ee);
	color: #0b1220;
}
.btn-primary:hover { filter: brightness(0.95); }
.btn-secondary { background: #eef2f7; color: #0f172a; }
.helper {
	margin-top: 10px;
	font-size: 13px;
	color: #475569;
}
.photo-preview {
	width: 56px;
	height: 56px;
	border-radius: 10px;
	border: 1px dashed #cbd5e1;
	background: #f8fafc;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	color: #64748b;
	font-size: 12px;
	overflow: hidden;
}
.photo-preview img { width: 100%; height: 100%; object-fit: cover; }

/* Responsive */
@media (max-width: 960px) {
	.container { grid-template-columns: 1fr; }
	.brand { display: none; }
}
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- Lottie Player -->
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
					<p>Register to book trusted bike servicing near you.</p>
				</div>
			</div>
			<lottie-player class="lottie" src="https://lottie.host/24befd76-955c-485a-8784-9064ec872251/tTXctamKG4.json"  background="transparent" speed="1" loop autoplay></lottie-player>
		</div>
		<div class="form">
			<h2>Create your account</h2>
			<p class="subtitle">Join MotoServ for quick, hassle-free bike servicing bookings.</p>
			<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1" onsubmit="return validateForm()">
				<div class="grid">
					<div class="field">
						<label class="label" for="txt_name">Full name</label>
						<input class="input" type="text" name="txt_name" id="txt_name" placeholder="e.g., Rahul Kumar" required />
					</div>
					<div class="field">
						<label class="label" for="txt_email">Email</label>
						<input class="input" type="email" name="txt_email" id="txt_email" placeholder="name@email.com" required />
					</div>
					<div class="field full">
						<label class="label" for="txt_address">Address</label>
						<textarea class="textarea" name="txt_address" id="txt_address" placeholder="House, street, landmark" required></textarea>
					</div>
					<div class="field">
						<label class="label" for="txt_contact">Contact number</label>
						<input class="input" type="tel" name="txt_contact" id="txt_contact" placeholder="10-digit mobile" pattern="^[0-9]{10}$" maxlength="10" required />
					</div>
					<div class="field">
						<label class="label" for="sel_district">District</label>
						<select class="select" name="sel_district" id="sel_district" required onchange="getPlace(this.value)">
							<option value="select">Select District</option>
							<?php
							$selQry = "SELECT * FROM tbl_district";
							$row = $Con->query($selQry);
							while ($data = $row->fetch_assoc()) {
							?>
								<option value="<?php echo $data['district_id'] ?>"><?php echo $data['district_name'] ?></option>
							<?php } ?>
						</select>
					</div>
					<div class="field">
						<label class="label" for="sel_place">Place</label>
						<select class="select" name="sel_place" id="sel_place" required>
							<option value="select">Select Place</option>
						</select>
					</div>
					<div class="field">
						<label class="label" for="file_photo">Profile photo</label>
						<div class="row">
							<label class="file" style="flex:1; display:block;">
								<input class="input" type="file" name="file_photo" id="file_photo" accept="image/*" required onchange="previewPhoto(event)" />
							</label>
							<div class="photo-preview" id="photoPreview">IMG</div>
						</div>
						<div class="helper">Square image recommended. Max 5MB.</div>
					</div>
					<div class="field">
						<label class="label" for="txt_password">Password</label>
						<div class="password-wrap">
							<input class="input" type="password" name="txt_password" id="txt_password" placeholder="Minimum 6 characters" minlength="6" required />
							<button type="button" class="toggle-pass" onclick="togglePassword(this)"><i class="fa-solid fa-eye"></i></button>
						</div>
					</div>
					<div class="field full actions">
						<input class="btn-primary" type="submit" name="btn_submit" id="btn_submit" value="Create account" />
						<input class="btn-secondary" type="reset" value="Reset" />
					</div>
				</div>
				<p class="helper">Already have an account? <a href="Login.php" style="color:#0ea5e9; text-decoration:none; font-weight:600;">Sign in</a></p>
			</form>
		</div>
	</div>
</div>
</body>
</html>

<script src="../Assets/JQ/jQuery.js"></script>
<script>
  function getPlace(did) {
    $.ajax({
      url: "../Assets/AjaxPages/AjaxPlace.php?did=" + did,
      success: function (result) {
        $("#sel_place").html(result);
      }
    });
  }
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
  function previewPhoto(e) {
  	var file = e.target.files && e.target.files[0];
  	if (!file) return;
  	var reader = new FileReader();
  	reader.onload = function(evt) {
  		var pre = document.getElementById('photoPreview');
  		pre.innerHTML = '';
  		var img = document.createElement('img');
  		img.src = evt.target.result;
  		pre.appendChild(img);
  	};
  	reader.readAsDataURL(file);
  }
  function validateForm() {
  	var place = document.getElementById('sel_place').value;
  	if (place === 'select') {
  		alert('Please choose a place.');
  		return false;
  	}
  	return true;
  }
</script>