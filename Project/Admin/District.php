<?php
include("../Assets/Connection/Connection.php");
include('Header.php');

// Insert District
if (isset($_POST['btn_submit'])) {
    $district = trim($_POST['txt_district']);
    $chkQry = "SELECT * FROM tbl_district WHERE district_name='" . $district . "'";
    $chkRes = $Con->query($chkQry);

    if ($chkRes->num_rows > 0) {
        echo "<script>alert('District already exists!');window.location='District.php';</script>";
    } else {
        $insQry = "INSERT INTO tbl_district (district_name) VALUES ('" . $district . "')";
        if ($Con->query($insQry)) {
            echo "<script>alert('District Added Successfully!');window.location='District.php';</script>";
        }
    }
}

// Delete District
if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_district WHERE district_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
        echo "<script>alert('District Deleted Successfully!');window.location='District.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>District Management</title>
  <style>
    .form-container, .table-container {width: 90%; margin: 20px auto;}
  </style>
</head>
<body>

<!-- Add District Form -->
<div class="form-container card p-4 shadow-sm">
  <h4 class="mb-3">Manage District</h4>
  <form method="post" action="">
    <div class="mb-3">
      <label for="txt_district" class="form-label">District</label>
      <input type="text" name="txt_district" id="txt_district" class="form-control" required
             placeholder="Enter District Name"
             pattern="^[A-Z]+[a-zA-Z ]*$"
             title="Name Allows Only Alphabets, Spaces and First Letter Must Be Capital Letter"/>
    </div>
    <div class="text-center">
      <button type="submit" name="btn_submit" class="btn btn-success">
        <i class="fa fa-plus"></i> Submit
      </button>
      <button type="reset" class="btn btn-secondary">
        <i class="fa fa-refresh"></i> Reset
      </button>
    </div>
  </form>
</div>

<!-- District List -->
<div class="table-container card p-4 shadow-sm">
  <h4 class="mb-3">District List</h4>
  <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle text-center mb-0">
      <thead class="table-light">
        <tr>
          <th style="width:80px;">SI NO</th>
          <th>District Name</th>
          <th style="width:120px;">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $i = 0;
        $selQry = "SELECT * FROM tbl_district ORDER BY district_name ASC";
        $res = $Con->query($selQry);

        if ($res->num_rows > 0) {
            while ($data = $res->fetch_assoc()) {
                $i++;
        ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td><?php echo $data['district_name']; ?></td>
          <td>
            <a href="District.php?did=<?php echo $data['district_id']; ?>" 
               class="btn btn-danger btn-sm"
               onclick="return confirm('Are you sure you want to delete this district?')">
              <i class="fa fa-trash"></i> Delete
            </a>
          </td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr>
          <td colspan="3" class="text-muted">No Districts Found</td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<?php include('Footer.php'); ?>
</body>
</html>
