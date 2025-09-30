<?php
include("../Assets/Connection/Connection.php");
include('Header.php');

if (isset($_POST['btn_submit'])) {
    $name = $_POST['txt_name'];
    $email = $_POST['txt_email'];
    $contact = $_POST['txt_contact'];
    $address = $_POST['txt_address'];
    $password = $_POST['txt_password'];
    $place = $_POST['sel_place'];
    
    $photo = $_FILES['file_photo']['name'];
    $photopath = $_FILES['file_photo']['tmp_name'];
    move_uploaded_file($photopath, "../Assets/Files/Staff/Photo/" . $photo);
    
    $checkQry = "SELECT * FROM tbl_staff WHERE staff_email='" . $email . "'";
    $checkRes = $Con->query($checkQry);
    
    if ($checkRes->num_rows > 0) {
        echo "<script>alert('Email already exists!');window.location='StaffRegistration.php';</script>";
    } else {
        $insQry = "INSERT INTO tbl_staff (staff_name, staff_email, staff_contact, staff_address, staff_photo, staff_password, place_id) VALUES ('" . $name . "','" . $email . "','" . $contact . "','" . $address . "','" . $photo . "','" . $password . "','" . $place . "')";
        if ($Con->query($insQry)) {
            echo "<script>alert('Staff Registered Successfully!');window.location='StaffRegistration.php';</script>";
        }
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_staff WHERE staff_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
        echo "<script>alert('Staff Deleted Successfully!');window.location='StaffRegistration.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Staff Registration</title>
<style>
  .form-container, .table-container { width: 80%; margin: 20px auto; }
  .form-container h4, .table-container h4 { margin-bottom: 20px; }
  img { max-width: 100px; max-height: 100px; }
</style>
</head>
<body>

<div class="form-container card p-4 shadow-sm">
  <h4>Staff Registration</h4>
  <form method="post" action="" enctype="multipart/form-data">
    <div class="mb-3">
      <label for="txt_name" class="form-label">Name</label>
      <input type="text" name="txt_name" id="txt_name" class="form-control" required placeholder="Enter Name" />
    </div>
    <div class="mb-3">
      <label for="txt_email" class="form-label">Email</label>
      <input type="email" name="txt_email" id="txt_email" class="form-control" required placeholder="Enter Email" />
    </div>
    <div class="mb-3">
      <label for="txt_contact" class="form-label">Contact</label>
      <input type="text" name="txt_contact" id="txt_contact" class="form-control" required placeholder="Enter Contact" />
    </div>
    <div class="mb-3">
      <label for="txt_address" class="form-label">Address</label>
      <textarea name="txt_address" id="txt_address" class="form-control" rows="3" required placeholder="Enter Address"></textarea>
    </div>
    <div class="mb-3">
      <label for="sel_district" class="form-label">District</label>
      <select name="sel_district" id="sel_district" class="form-select" required onchange="getPlace(this.value)">
        <option value="">Select District</option>
        <?php
        $selQry = "SELECT * FROM tbl_district";
        $row = $Con->query($selQry);
        while ($data = $row->fetch_assoc()) {
        ?>
          <option value="<?php echo $data['district_id']; ?>"><?php echo $data['district_name']; ?></option>
        <?php } ?>
      </select>
    </div>
    <div class="mb-3">
      <label for="sel_place" class="form-label">Place</label>
      <select name="sel_place" id="sel_place" class="form-select" required>
        <option value="">Select Place</option>
      </select>
    </div>
    <div class="mb-3">
      <label for="file_photo" class="form-label">Photo</label>
      <input type="file" name="file_photo" id="file_photo" class="form-control" />
    </div>
    <div class="mb-3">
      <label for="txt_password" class="form-label">Password</label>
      <input type="password" name="txt_password" id="txt_password" class="form-control" required placeholder="Enter Password" />
    </div>
    <div class="text-center">
      <input type="submit" name="btn_submit" class="btn btn-success" value="Submit" />
      <input type="reset" class="btn btn-secondary" value="Reset" />
    </div>
  </form>
</div>

<div class="table-container card p-4 shadow-sm">
  <h4>Registered Staff</h4>
  <table class="table table-bordered text-center">
    <thead class="table-light">
      <tr>
        <th>SI NO</th>
        <th>Name</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Address</th>
        <th>District</th>
        <th>Place</th>
        <th>Photo</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $i = 0;
      $selQry = "SELECT * FROM tbl_staff s INNER JOIN tbl_place p ON p.place_id = s.place_id INNER JOIN tbl_district d ON p.district_id=d.district_id";
      $res = $Con->query($selQry);
      if ($res->num_rows > 0) {
          while ($row = $res->fetch_assoc()) {
              $i++;
      ?>
      <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $row['staff_name']; ?></td>
        <td><?php echo $row['staff_email']; ?></td>
        <td><?php echo $row['staff_contact']; ?></td>
        <td><?php echo $row['staff_address']; ?></td>
        <td><?php echo $row['district_name']; ?></td>
        <td><?php echo $row['place_name']; ?></td>
        <td><img src="../Assets/Files/Staff/Photo/<?php echo $row['staff_photo']; ?>" alt="Photo"></td>
        <td>
          <a href="StaffRegistration.php?did=<?php echo $row['staff_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this staff?')">Delete</a>
        </td>
      </tr>
      <?php
          }
      } else {
      ?>
      <tr>
        <td colspan="9">No Staff Found</td>
      </tr>
      <?php
      }
      ?>
    </tbody>
  </table>
</div>

<?php include('Footer.php'); ?>

<script src="../Assets/JQ/jQuery.js"></script>
<script>
function getPlace(did) {
  $.ajax({
    url: "../Assets/AjaxPages/AjaxPlace.php?did=" + did,
    success: function(result){
      $("#sel_place").html(result);
    }
  });
}
</script>

</body>
</html>
