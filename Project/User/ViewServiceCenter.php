<?php
session_start();
include("../Assets/Connection/Connection.php");
$searchName = "";
$searchDistrict = "";
$searchPlace = "";

$whereClauses = [];
if (isset($_POST['btn_search'])) {
    $searchName = $_POST['txt_name'];
    $searchDistrict = $_POST['sel_district'];
    $searchPlace = $_POST['sel_place'];

    if (!empty($searchName)) {
        $whereClauses[] = "o.servicecenter_name LIKE '%" . $searchName . "%'";
    }
    if (!empty($searchDistrict) && $searchDistrict != "select") {
        $whereClauses[] = "p.district_id = '" . $searchDistrict . "'";
    }
    if (!empty($searchPlace) && $searchPlace != "select") {
        $whereClauses[] = "o.place_id = '" . $searchPlace . "'";
    }
}

$selQry = "SELECT o.*, p.place_name, d.district_name 
           FROM tbl_servicecenter o 
           INNER JOIN tbl_place p ON o.place_id = p.place_id 
           INNER JOIN tbl_district d ON p.district_id = d.district_id";
if (!empty($whereClauses)) {
    $selQry .= " WHERE " . implode(" AND ", $whereClauses);
}
$row = $Con->query($selQry);
?>

<?php include("Header.php"); ?>
<div class="container" style="padding:40px 0; padding-top:150px;">

<h2 class="mb-4">Search Service Centers</h2>
<form id="form1" name="form1" method="post" action="">
  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">Name</label>
          <input class="form-control" type="text" name="txt_name" id="txt_name" value="<?php echo $searchName ?>" placeholder="Enter service center name" />
        </div>
        <div class="col-md-4">
          <label class="form-label">District</label>
          <select class="form-control" name="sel_district" id="sel_district" onchange="getPlace(this.value)">
            <option value="select">Select District</option>
            <?php
            $selDistQry = "SELECT * FROM tbl_district";
            $distRow = $Con->query($selDistQry);
            while ($distData = $distRow->fetch_assoc()) {
                $selected = ($searchDistrict == $distData['district_id']) ? "selected" : "";
            ?>
              <option value="<?php echo $distData['district_id'] ?>" <?php echo $selected ?>><?php echo $distData['district_name'] ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Place</label>
          <select class="form-control" name="sel_place" id="sel_place">
            <option value="select">Select Place</option>
            <?php
            if (!empty($searchDistrict) && $searchDistrict != "select") {
                $selPlaceQry = "SELECT * FROM tbl_place WHERE district_id='" . $searchDistrict . "'";
                $placeRow = $Con->query($selPlaceQry);
                while ($placeData = $placeRow->fetch_assoc()) {
                    $selected = ($searchPlace == $placeData['place_id']) ? "selected" : "";
                    ?>
                    <option value="<?php echo $placeData['place_id'] ?>" <?php echo $selected ?>><?php echo $placeData['place_name'] ?></option>
                    <?php
                }
            }
            ?>
          </select>
        </div>
      </div>
      <div class="mt-3">
        <button class="btn btn-primary" type="submit" name="btn_search" id="btn_search">Search</button>
        <button class="btn btn-secondary" type="button" id="btn_reset" onclick="window.location='ViewServiceCenter.php'">Reset</button>
      </div>
    </div>
  </div>
</form>

<h2 class="mb-3">Service Centers</h2>
<div class="row">
  <?php
  $i = 0;
  if ($row->num_rows > 0) {
      while ($data = $row->fetch_assoc()) {
          $i++;
          ?>
          <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm">
              <img src="../Assets/Files/ServiceCenter/Photo/<?php echo $data['servicecenter_logo'] ?>" class="card-img-top" alt="Logo" style="height:180px; object-fit:cover;">
              <div class="card-body d-flex flex-column">
                <h5 class="card-title mb-1"><?php echo $data['servicecenter_name']; ?></h5>
                <p class="text-muted mb-2"><?php echo $data['district_name']; ?> • <?php echo $data['place_name']; ?></p>
                <p class="card-text" style="min-height:48px;">
                  <?php echo $data['servicecenter_address']; ?>
                </p>
                <div class="mt-auto d-flex justify-content-between align-items-center">
                  <span class="badge bg-light text-dark">📞 <?php echo $data['servicecenter_contact']; ?></span>
                  <a href="ViewServices.php?sid=<?php echo $data['servicecenter_id'] ?>" class="btn btn-primary btn-sm">View Services</a>
                </div>
              </div>
            </div>
          </div>
          <?php
      }
  } else {
      ?>
      <div class="col-12 text-center text-muted">No Service Centers Found</div>
      <?php
  }
  ?>
</div>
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
  // preload places if district preselected
  <?php if (!empty($searchDistrict) && $searchDistrict != "select") { ?>
  $(function(){ getPlace('<?php echo $searchDistrict; ?>'); });
  <?php } ?>
</script>
</div>
<?php include("Footer.php"); ?>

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
</script>