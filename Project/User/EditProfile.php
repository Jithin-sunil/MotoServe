<?php
include("../Assets/Connection/Connection.php");
session_start();


$selQry = "SELECT * FROM tbl_user WHERE user_id='" . $_SESSION['uid'] . "'";
$row = $Con->query($selQry);
$data = $row->fetch_assoc();

if (isset($_POST["btn_submit"])) {
    $name = $_POST["txt_name"];
    $email = $_POST["txt_email"];
    $contact = $_POST["txt_contact"];
    $address = $_POST["txt_address"];

    $checkQry = "SELECT * FROM tbl_user WHERE user_email='" . $email . "' AND user_id!='" . $_SESSION['uid'] . "'";
    $checkRes = $Con->query($checkQry);

    if ($checkRes->num_rows > 0) {
        ?>
        <script>
            alert("Email already exists!");
            window.location = "EditProfile.php";
        </script>
        <?php
    } else {
        $upQry = "UPDATE tbl_user SET user_name='" . $name . "', user_email='" . $email . "', user_contact='" . $contact . "', user_address='" . $address . "' 
                  WHERE user_id='" . $_SESSION['uid'] . "'";

        if ($Con->query($upQry)) {
            ?>
            <script>
                alert("Profile Updated Successfully");
                window.location = "MyProfile.php";
            </script>
            <?php
        }
    }
}
?>

<?php include("Header.php"); ?>
<div class="container" style="padding:40px 0; padding-top:150px;">

<h2>Edit Profile</h2>
<form id="form1" name="form1" method="post" action="">
  <table width="600" border="0" cellpadding="10" class="table table-borderless">
    <tr>
      <td>Name</td>
      <td><input class="form-control" type="text" name="txt_name" id="txt_name" value="<?php echo $data['user_name'] ?>" required /></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><input class="form-control" type="email" name="txt_email" id="txt_email" value="<?php echo $data['user_email'] ?>" required /></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><input class="form-control" type="text" name="txt_contact" id="txt_contact" value="<?php echo $data['user_contact'] ?>" required  /></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><textarea class="form-control" name="txt_address" id="txt_address" cols="30" rows="4" required><?php echo $data['user_address'] ?></textarea></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input class="btn btn-primary" type="submit" name="btn_submit" id="btn_submit" value="Update" />
        <input class="btn btn-secondary" type="reset" name="btn_reset" id="btn_reset" value="Reset" />
      </td>
    </tr>
  </table>
</form>
</div>
<?php include("Footer.php"); ?>