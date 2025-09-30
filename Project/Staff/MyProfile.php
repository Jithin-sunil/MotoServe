<?php
include("../Assets/Connection/Connection.php");
session_start();

$selQry = "SELECT * FROM tbl_staff u 
           INNER JOIN tbl_place p ON u.place_id = p.place_id 
           INNER JOIN tbl_district d ON p.district_id = d.district_id 
           WHERE staff_id='" . $_SESSION['stid'] . "'";
$row = $Con->query($selQry);
$data = $row->fetch_assoc();
?>

<?php include("Header.php"); ?>
<div class="container" style="padding:40px 0; padding-top:150px;">
<h2 class="mb-4">My Profile</h2>

<div class="row">
  <div class="col-lg-4 mb-4">
    <div class="card shadow-sm h-100">
      <div class="card-body text-center">
        <img src="../Assets/Files/Staff/Photo/<?php echo $data['staff_photo'] ?>" class="rounded-circle img-fluid mb-3" style="width:180px; height:180px; object-fit:cover;" alt="Profile Photo">
        <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
          <a href="EditProfile.php" class="btn btn-primary btn-sm">Edit Profile</a>
          <a href="ChangePassword.php" class="btn btn-outline-secondary btn-sm">Change Password</a>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="row mb-3">
          <div class="col-5 text-muted">Name</div>
          <div class="col-7"><?php echo $data["staff_name"] ?></div>
        </div>
        <div class="row mb-3">
          <div class="col-5 text-muted">Email</div>
          <div class="col-7"><?php echo $data["staff_email"] ?></div>
        </div>
        <div class="row mb-3">
          <div class="col-5 text-muted">Contact</div>
          <div class="col-7"><?php echo $data["staff_contact"] ?></div>
        </div>
        <div class="row mb-3">
          <div class="col-5 text-muted">Address</div>
          <div class="col-7"><?php echo $data["staff_address"] ?></div>
        </div>
        <div class="row mb-3">
          <div class="col-5 text-muted">District</div>
          <div class="col-7"><?php echo $data["district_name"] ?></div>
        </div>
        <div class="row">
          <div class="col-5 text-muted">Place</div>
          <div class="col-7"><?php echo $data["place_name"] ?></div>
        </div>
      </div>
    </div>
  </div>
</div>

</div>
<?php include("Footer.php"); ?>