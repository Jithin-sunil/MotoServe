<?php
include("../Assets/Connection/Connection.php");
include('Header.php');

if (isset($_POST['btn_submit'])) {
    $name = $_POST['txt_name'];

    $checkQry = "SELECT * FROM tbl_servicetype WHERE servicetype_name='" . $name . "'";
    $checkRes = $Con->query($checkQry);

    if ($checkRes->num_rows > 0) {
        echo "<script>alert('Service Type already exists!');window.location='ServiceType.php';</script>";
    } else {
        $insQry = "INSERT INTO tbl_servicetype (servicetype_name) VALUES ('" . $name . "')";
        if ($Con->query($insQry)) {
            echo "<script>alert('Service Type Registered Successfully!');window.location='ServiceType.php';</script>";
        }
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_servicetype WHERE servicetype_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
        echo "<script>alert('Service Type Deleted Successfully!');window.location='ServiceType.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Service Type Management</title>
<style>
  .form-container, .table-container { width: 70%; margin: 20px auto; }
  .form-container h4, .table-container h4 { margin-bottom: 20px; }
</style>
</head>
<body>

<div class="form-container card p-4 shadow-sm">
  <h4>Register Service Type</h4>
  <form method="post" action="">
    <div class="mb-3">
      <label for="txt_name" class="form-label">Name</label>
      <input type="text" name="txt_name" id="txt_name" class="form-control" required placeholder="Enter Service Type Name" />
    </div>
    <div class="text-center">
      <input type="submit" name="btn_submit" class="btn btn-success" value="Submit" />
      <input type="reset" class="btn btn-secondary" value="Reset" />
    </div>
  </form>
</div>

<div class="table-container card p-4 shadow-sm">
  <h4>Registered Service Types</h4>
  <table class="table table-bordered text-center">
    <thead class="table-light">
      <tr>
        <th>SI NO</th>
        <th>Name</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $i = 0;
      $selQry = "SELECT * FROM tbl_servicetype";
      $res = $Con->query($selQry);
      if ($res->num_rows > 0) {
          while ($row = $res->fetch_assoc()) {
              $i++;
      ?>
      <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $row['servicetype_name']; ?></td>
        <td>
          <a href="ServiceType.php?did=<?php echo $row['servicetype_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this service type?')">Delete</a>
        </td>
      </tr>
      <?php
          }
      } else {
      ?>
      <tr>
        <td colspan="3">No Service Types Found</td>
      </tr>
      <?php
      }
      ?>
    </tbody>
  </table>
</div>

<?php include('Footer.php'); ?>
</body>
</html>
