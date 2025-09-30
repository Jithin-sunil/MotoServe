<?php
session_start();
include("../Assets/Connection/Connection.php");


$selQry = "SELECT * FROM tbl_staff WHERE staff_id='" . $_SESSION['stid'] . "'";
$res = $Con->query($selQry);
$data = $res->fetch_assoc();

if (isset($_POST["btn_submit"])) {
    $currentPassword = $_POST["txt_password"];
    $newPassword = $_POST["txt_newpassword"];
    $rePassword = $_POST["txt_repassword"];

    if ($data['staff_password'] == $currentPassword) {
        if ($newPassword == $rePassword) {
            $upQry = "UPDATE tbl_staff SET staff_password ='" . $newPassword . "' WHERE staff_id='" . $_SESSION['stid'] . "'";
            if ($Con->query($upQry)) {
                ?>
                <script>
                    alert("Password Updated Successfully");
                    window.location = "MyProfile.php";
                </script>
                <?php
            }
        } else {
            ?>
            <script>
                alert("The new passwords do not match.");
                window.location = "ChangePassword.php";
            </script>
            <?php
        }
    } else {
        ?>
        <script>
            alert("The current password you entered is incorrect.");
            window.location = "ChangePassword.php";
        </script>
        <?php
    }
}
?>

<?php include("Header.php"); ?>
<div class="container" style="padding:40px 0; padding-top:150px;">
<h2 class="mb-4">Change Password</h2>

<div class="card shadow-sm">
  <div class="card-body">
    <form id="form1" name="form1" method="post" action="">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Current Password</label>
          <input class="form-control" type="password" name="txt_password" id="txt_password" required />
        </div>
        <div class="col-md-6">
          <label class="form-label">New Password</label>
          <input class="form-control" type="password" name="txt_newpassword" id="txt_newpassword" required />
        </div>
        <div class="col-md-6">
          <label class="form-label">Confirm New Password</label>
          <input class="form-control" type="password" name="txt_repassword" id="txt_repassword" required />
        </div>
      </div>
      <div class="mt-3">
        <input class="btn btn-primary" type="submit" name="btn_submit" id="btn_submit" value="Update Password" />
        <input class="btn btn-secondary" type="reset" name="btn_reset" id="btn_reset" value="Reset" />
      </div>
    </form>
  </div>
</div>

</div>
<?php include("Footer.php"); ?>