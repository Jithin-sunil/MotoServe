<?php
session_start();
include("../Assets/Connection/Connection.php");



$sid = $_GET['sid'];

// Validate service center exists
$selCenterQry = "SELECT servicecenter_name FROM tbl_servicecenter WHERE servicecenter_id='" . $sid . "'";
$centerRow = $Con->query($selCenterQry);

$centerData = $centerRow->fetch_assoc();
$centerName = $centerData['servicecenter_name'];

$searchServiceType = "";
$whereClauses = ["p.servicecenter_id = '" . $sid . "'"];
if (isset($_POST['btn_search'])) {
    $searchServiceType = $_POST['sel_servicetype'];
    if (!empty($searchServiceType) && $searchServiceType != "select") {
        $whereClauses[] = "p.servicetype_id = '" . $searchServiceType . "'";
    }
}

$selQry = "SELECT p.*, s.servicetype_name 
           FROM tbl_services p 
           INNER JOIN tbl_servicetype s ON p.servicetype_id = s.servicetype_id 
           WHERE " . implode(" AND ", $whereClauses);
$row = $Con->query($selQry);
?>

<?php include("Header.php"); ?><div class="container" style="padding:40px 0; padding-top:150px;">
<h2 class="mb-4">Search Services for <?php echo $centerName ?></h2>

<form id="form1" name="form1" method="post" action="">
  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <div class="row g-3 align-items-end">
        <div class="col-md-6 col-lg-4">
          <label class="form-label">Service Type</label>
          <select class="form-control" name="sel_servicetype" id="sel_servicetype">
            <option value="select">Select Service Type</option>
            <?php
            $selTypeQry = "SELECT * FROM tbl_servicetype";
            $typeRow = $Con->query($selTypeQry);
            while ($typeData = $typeRow->fetch_assoc()) {
                $selected = ($searchServiceType == $typeData['servicetype_id']) ? "selected" : "";
            ?>
              <option value="<?php echo $typeData['servicetype_id'] ?>" <?php echo $selected ?>><?php echo $typeData['servicetype_name'] ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="col-md-6 col-lg-4">
          <button class="btn btn-primary" type="submit" name="btn_search" id="btn_search">Search</button>
          <a class="btn btn-secondary" href="ViewServices.php?sid=<?php echo $sid ?>">Reset</a>
        </div>
      </div>
    </div>
  </div>
</form>

<h2 class="mb-3">Services</h2>
<form id="form2" name="form2" method="post" action="BookService.php?sid=<?php echo $sid ?>">
  <div class="row">
    <?php
    $i = 0;
    if ($row->num_rows > 0) {
        while ($data = $row->fetch_assoc()) {
            $i++;
            ?>
            <div class="col-md-6 col-lg-4 mb-4">
              <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                  <h5 class="card-title mb-1"><?php echo $data['service_description']; ?></h5>
                  <p class="text-muted mb-2"><?php echo $data['servicetype_name']; ?></p>
                  <div class="d-flex align-items-center justify-content-between mt-2">
                    <span class="h6 mb-0 text-primary">₹ <?php echo $data['service_price']; ?></span>
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="chk_service[]" value="<?php echo $data['services_id'] ?>" id="svc_<?php echo $i; ?>">
                      <label class="form-check-label" for="svc_<?php echo $i; ?>">Select</label>
                    </div>
                  </div>
                  <div class="mt-3 text-end">
                    <a href="BookService.php?pid=<?php echo $data['services_id'] ?>&sid=<?php echo $sid ?>" class="btn btn-sm btn-outline-primary">Book Service</a>
                  </div>
                </div>
              </div>
            </div>
            <?php
        }
        ?>
        <div class="col-12">
          <div class="card shadow-sm">
            <div class="card-body text-center">
              <input class="btn btn-primary" type="submit" name="btn_book" id="btn_book" value="Book Selected Services" onclick="return validateSelection()" />
            </div>
          </div>
        </div>
        <?php
    } else {
        ?>
        <div class="col-12 text-center text-muted">No Services Found</div>
        <?php
    }
    ?>
  </div>
</form>
<script>
function validateSelection() {
    var checkboxes = document.getElementsByName('chk_service[]');
    var isChecked = false;
    for (var i = 0; i < checkboxes.length; i++) {
        if (checkboxes[i].checked) {
            isChecked = true;
            break;
        }
    }
    if (!isChecked) {
        alert("Please select at least one service to book");
        return false;
    }
    return true;
}
</script>
</div>
<?php include("Footer.php"); ?>

<script>
function validateSelection() {
    var checkboxes = document.getElementsByName('chk_service[]');
    var isChecked = false;
    for (var i = 0; i < checkboxes.length; i++) {
        if (checkboxes[i].checked) {
            isChecked = true;
            break;
        }
    }
    if (!isChecked) {
        alert("Please select at least one service to book");
        return false;
    }
    return true;
}
</script>