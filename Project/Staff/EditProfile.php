<?php
include("../Assets/Connection/Connection.php");
session_start();

$selQry = "SELECT * FROM tbl_staff WHERE staff_id='" . $_SESSION['stid'] . "'";
$row = $Con->query($selQry);
$data = $row->fetch_assoc();

if (isset($_POST["btn_submit"])) {
    $name = $_POST["txt_name"];
    $email = $_POST["txt_email"];
    $contact = $_POST["txt_contact"];
    $address = $_POST["txt_address"];

    $checkQry = "SELECT * FROM tbl_staff WHERE staff_email='" . $email . "' AND staff_id!='" . $_SESSION['stid'] . "'";
    $checkRes = $Con->query($checkQry);

    if ($checkRes->num_rows > 0) {
        ?>
        <script>
            alert("Email already exists!");
            window.location = "EditProfile.php";
        </script>
        <?php
    } else {
        $upQry = "UPDATE tbl_staff SET staff_name='" . $name . "', staff_email='" . $email . "', staff_contact='" . $contact . "', staff_address='" . $address . "' 
                  WHERE staff_id='" . $_SESSION['stid'] . "'";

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
<h2 class="mb-4">Edit Profile</h2>

<div class="card shadow-sm">
  <div class="card-body">
    <form id="form1" name="form1" method="post" action="">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Name</label>
          <input class="form-control" type="text" name="txt_name" id="txt_name" value="<?php echo $data['staff_name'] ?>" required />
        </div>
        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input class="form-control" type="email" name="txt_email" id="txt_email" value="<?php echo $data['staff_email'] ?>" required />
        </div>
        <div class="col-md-6">
          <label class="form-label">Contact</label>
          <input class="form-control" type="text" name="txt_contact" id="txt_contact" value="<?php echo $data['staff_contact'] ?>" required />
        </div>
        <div class="col-md-12">
          <label class="form-label">Address</label>
          <textarea class="form-control" name="txt_address" id="txt_address" rows="4" required><?php echo $data['staff_address'] ?></textarea>
        </div>
      </div>
      <div class="mt-3">
        <input class="btn btn-primary" type="submit" name="btn_submit" id="btn_submit" value="Update" />
        <input class="btn btn-secondary" type="reset" name="btn_reset" id="btn_reset" value="Reset" />
      </div>
    </form>
  </div>
</div>

</div>
<?php include("Footer.php"); ?>