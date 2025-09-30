<?php
include("../Assets/Connection/Connection.php");
include('Header.php');

if (isset($_POST['btn_submit'])) {
    $description = $_POST['txt_description'];
    $price = $_POST['txt_price'];
    $servicetype = $_POST['sel_servicetype'];
    $servicecenter_id = $_GET['sid'];

    $insQry = "INSERT INTO tbl_services(servicecenter_id, servicetype_id, service_price, service_description) 
               VALUES ('" . $servicecenter_id . "','" . $servicetype . "','" . $price . "','" . $description . "')";
    if ($Con->query($insQry)) {
        echo "<script>alert('Service Added Successfully');window.location = 'Service.php?sid=".$_GET['sid']."';</script>";
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_services WHERE services_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
        echo "<script>alert('Service Deleted Successfully');window.location = 'Service.php?sid=".$_GET['sid']."';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Add Service</title>
<style>
  .form-container,.table-container{width:70%;margin:20px auto}
</style>
</head>
<body>
<div class="form-container card p-4 shadow-sm">
  <h4 class="mb-3">Add New Service</h4>
  <form action="" method="post" name="form1" id="form1">
    <div class="mb-3">
      <label for="txt_description" class="form-label">Description</label>
      <textarea name="txt_description" id="txt_description" class="form-control" rows="3" required></textarea>
    </div>
    <div class="mb-3">
      <label for="txt_price" class="form-label">Price</label>
      <input type="text" name="txt_price" id="txt_price" class="form-control" required
             pattern="[0-9]+(\.[0-9]{1,2})?" title="Enter a valid price"/>
    </div>
    <div class="mb-3">
      <label for="sel_servicetype" class="form-label">Service Type</label>
      <select name="sel_servicetype" id="sel_servicetype" class="form-control" required>
        <option value="">--Select Service Type--</option>
        <?php
        $selCatQry = "SELECT * FROM tbl_servicetype";
        $rowCat = $Con->query($selCatQry);
        while ($dataCat = $rowCat->fetch_assoc()) {
            echo "<option value='".$dataCat['servicetype_id']."'>".$dataCat['servicetype_name']."</option>";
        }
        ?>
      </select>
    </div>
    <div class="text-center">
      <input type="submit" name="btn_submit" id="btn_submit" class="btn btn-success" value="Add Service"/>
      <input type="reset" class="btn btn-secondary" value="Reset"/>
    </div>
  </form>
</div>

<div class="table-container card p-4 shadow-sm">
  <h4 class="mb-3">My Services</h4>
  <table class="table table-bordered text-center">
    <thead class="table-light">
      <tr>
        <th>SI. NO</th>
        <th>Description</th>
        <th>Price</th>
        <th>Service Type</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
    <?php
    $selQry = "SELECT * FROM tbl_services p INNER JOIN tbl_servicetype s ON p.servicetype_id=s.servicetype_id WHERE p.servicecenter_id='" . $_GET['sid'] . "'";
    $i = 0;
    $row = $Con->query($selQry);
    if ($row->num_rows > 0) {
        while ($data = $row->fetch_assoc()) {
            $i++;
            echo "<tr>";
            echo "<td>".$i."</td>";
            echo "<td>".$data['service_description']."</td>";
            echo "<td>".$data['service_price']."</td>";
            echo "<td>".$data['servicetype_name']."</td>";
            echo "<td><a href='Service.php?did=".$data['services_id']."&sid=".$_GET['sid']."' class='btn btn-danger btn-sm' onclick=\"return confirm('Are you sure you want to delete this service?');\"><i class='fa fa-trash'></i> Delete</a></td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No Services Found</td></tr>";
    }
    ?>
    </tbody>
  </table>
</div>
<?php include('Footer.php'); ?>
</body>
</html>
