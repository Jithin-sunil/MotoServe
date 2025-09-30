<?php
session_start();
include("../Assets/Connection/Connection.php");

if (!isset($_SESSION['uid']) || empty($_SESSION['uid'])) {
    ?>
    <script>
        alert("Please login to book a service");
        window.location = "../User/login.php";
    </script>
    <?php
    exit();
}

if (!isset($_GET['sid']) || empty($_GET['sid'])) {
    ?>
    <script>
        alert("Invalid service center");
        window.location = "ViewServiceCenter.php";
    </script>
    <?php
    exit();
}

$sid = $_GET['sid'];

// Validate service center exists
$selCenterQry = "SELECT servicecenter_name FROM tbl_servicecenter WHERE servicecenter_id='" . $sid . "'";
$centerRow = $Con->query($selCenterQry);
if (!$centerRow || $centerRow->num_rows == 0) {
    ?>
    <script>
        alert("Service center not found");
        window.location = "ViewServiceCenter.php";
    </script>
    <?php
    exit();
}
$centerData = $centerRow->fetch_assoc();
$centerName = $centerData['servicecenter_name'];

// Determine service IDs (single via GET or multiple via POST)
$serviceIds = [];
$serviceDescriptions = [];
if (isset($_GET['pid']) && !empty($_GET['pid'])) {
    $serviceIds = [$_GET['pid']];
} elseif (isset($_POST['chk_service']) && !empty($_POST['chk_service'])) {
    $serviceIds = $_POST['chk_service'];
}

if (empty($serviceIds)) {
    ?>
    <script>
        alert("No services selected");
        window.location = "ViewServices.php?sid=<?php echo $sid ?>";
    </script>
    <?php
    exit();
}

// Validate services and collect descriptions
foreach ($serviceIds as $pid) {
    $selServiceQry = "SELECT service_description FROM tbl_services WHERE services_id='" . $pid . "' AND servicecenter_id='" . $sid . "'";
    $serviceRow = $Con->query($selServiceQry);
    if ($serviceRow->num_rows > 0) {
        $serviceData = $serviceRow->fetch_assoc();
        $serviceDescriptions[$pid] = $serviceData['service_description'];
    } else {
        ?>
        <script>
            alert("One or more services not found");
            window.location = "ViewServices.php?sid=<?php echo $sid ?>";
        </script>
        <?php
        exit();
    }
}

if (isset($_POST["btn_submit"])) {
    $bookingDate = $_POST["txt_date"];
    $bookingTime = $_POST["txt_time"];
    $bookingDetails = $_POST["txt_details"];

    if (empty($bookingDate) || empty($bookingTime)) {
        ?>
        <script>
            alert("Please enter booking date and time");
            window.location = "BookService.php?sid=<?php echo $sid ?>";
        </script>
        <?php
    } else {
        $success = true;
        foreach ($serviceIds as $pid) {
            $insQry = "INSERT INTO tbl_booking(user_id, services_id, booking_todate, booking_time, booking_details,booking_date) 
                       VALUES ('" . $_SESSION['uid'] . "', '" . $pid . "', '" . $bookingDate . "', '" . $bookingTime . "', '" . $bookingDetails . "',CURDATE())";
            if (!$Con->query($insQry)) {
                $success = false;
            }
        }
        if ($success) {
            ?>
            <script>
                alert("Services Booked Successfully");
                window.location = "ViewServices.php?sid=<?php echo $sid ?>";
            </script>
            <?php
        } else {
            ?>
            <script>
                alert("Failed to book one or more services");
                window.location = "BookService.php?sid=<?php echo $sid ?>";
            </script>
            <?php
        }
    }
}
?>

<?php include("Header.php"); ?>
<div class="container" style="padding:40px 0; padding-top:150px;">
<h2>Book Service at <?php echo $centerName ?></h2>
<form id="form1" name="form1" method="post" action="">
  <table width="600" border="0" cellpadding="10" class="table table-borderless">
    <tr>
      <td>Service Center</td>
      <td><?php echo $centerName ?></td>
    </tr>
    <tr>
      <td>Selected Service(s)</td>
      <td>
        <?php
        foreach ($serviceIds as $pid) {
            echo htmlspecialchars($serviceDescriptions[$pid]) . "<br />";
        }
        ?>
        <?php foreach ($serviceIds as $pid) { ?>
            <input type="hidden" name="chk_service[]" value="<?php echo $pid ?>" />
        <?php } ?>
      </td>
    </tr>
    <tr>
      <td>Booking Date</td>
      <td><input class="form-control" type="date" name="txt_date" id="txt_date" required /></td>
    </tr>
    <tr>
      <td>Booking Time</td>
      <td><input class="form-control" type="time" name="txt_time" id="txt_time" required /></td>
    </tr>
    <tr>
      <td>Extra Details</td>
      <td><textarea class="form-control" name="txt_details" id="txt_details" cols="30" rows="4" placeholder="Enter bike model or additional details (optional)"></textarea></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input class="btn btn-primary" type="submit" name="btn_submit" id="btn_submit" value="Book Service" />
        <input class="btn btn-secondary" type="reset" name="btn_reset" id="btn_reset" value="Reset" />
      </td>
    </tr>
  </table>
</form>
</div>
<?php include("Footer.php"); ?>