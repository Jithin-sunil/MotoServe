<?php
session_start();
include("../Assets/Connection/Connection.php");


$selQry = "SELECT * FROM tbl_user WHERE user_id='" . $_SESSION['uid'] . "'";
$res = $Con->query($selQry);
$data = $res->fetch_assoc();

if (isset($_POST["btn_submit"])) {
    $currentPassword = $_POST["txt_password"];
    $newPassword = $_POST["txt_newpassword"];
    $rePassword = $_POST["txt_repassword"];

    if ($data['user_password'] == $currentPassword) {
        if ($newPassword == $rePassword) {
            $upQry = "UPDATE tbl_user SET user_password ='" . $newPassword . "' WHERE user_id='" . $_SESSION['uid'] . "'";
            if ($Con->query($upQry)) {
                ?>
                <script>
                    alert("Password Updated Successfully");
                    window.location = "../User/MyProfile.php";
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
<h2>Change Password</h2>

<form id="form1" name="form1" method="post" action="">
  <table width="500" border="0" cellpadding="10" class="table table-borderless">
    <tr>
      <td>Current Password</td>
      <td><input class="form-control" type="password" name="txt_password" id="txt_password" required /></td>
    </tr>
    <tr>
      <td>New Password</td>
      <td><input class="form-control" type="password" name="txt_newpassword" id="txt_newpassword" required  /></td>
    </tr>
    <tr>
      <td>Confirm New Password</td>
      <td><input class="form-control" type="password" name="txt_repassword" id="txt_repassword" required /></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input class="btn btn-primary" type="submit" name="btn_submit" id="btn_submit" value="Update Password" />
        <input class="btn btn-secondary" type="reset" name="btn_reset" id="btn_reset" value="Reset" />
      </td>
    </tr>
  </table>
</form>
</div>
<?php include("Footer.php"); ?>