<?php
session_start();
include("../Assets/Connection/Connection.php");

// Session validation handled in Header.php

// Status mapping
$statusLabels = [
    0 => 'Pending',
    1 => 'Accepted',
    2 => 'Rejected',
    3 => 'Assigned',
    4 => 'Collected',
    5 => 'Arrived at Service Center',
    6 => 'Service in Progress',
    7 => 'Service Complete',
    8 => 'Payment Completed',
    9 => 'Delivered'
];

// Handle status updates
if (isset($_GET['action']) && isset($_GET['bid'])) {
    $bookingId = $_GET['bid'];
    $action = $_GET['action'];
    $updQry = "";
    if ($action == 'collect') {
        $updQry = "UPDATE tbl_booking SET booking_status=4 WHERE booking_id='" . $bookingId . "' AND booking_status=3 AND staff_id='" . $_SESSION['stid'] . "'";
        $msg = "Status Updated to Collected";
        $errMsg = "Failed to update to Collected";
    } elseif ($action == 'arrived') {
        $updQry = "UPDATE tbl_booking SET booking_status=5 WHERE booking_id='" . $bookingId . "' AND booking_status=4 AND staff_id='" . $_SESSION['stid'] . "'";
        $msg = "Status Updated to Arrived at Service Center";
        $errMsg = "Failed to update to Arrived at Service Center";
    } elseif ($action == 'progress') {
        $updQry = "UPDATE tbl_booking SET booking_status=6 WHERE booking_id='" . $bookingId . "' AND booking_status=5 AND staff_id='" . $_SESSION['stid'] . "'";
        $msg = "Status Updated to Service in Progress";
        $errMsg = "Failed to update to Service in Progress";
    } elseif ($action == 'delivered') {
        $updQry = "UPDATE tbl_booking SET booking_status=9 WHERE booking_id='" . $bookingId . "' AND booking_status=8 AND staff_id='" . $_SESSION['stid'] . "'";
        $msg = "Status Updated to Delivered";
        $errMsg = "Failed to update to Delivered";
    }
    if ($updQry && $Con->query($updQry)) {
        ?>
        <script>
            alert("<?php echo $msg; ?>");
            window.location = "AssignedWork.php";
        </script>
        <?php
    } elseif ($updQry) {
        ?>
        <script>
            alert("<?php echo $errMsg; ?>");
            window.location = "AssignedWork.php";
        </script>
        <?php
    }
}

// Handle booking bill upload and amount for Service Complete
if (isset($_POST['btn_complete']) && isset($_POST['bid']) && isset($_FILES['booking_bill']) && isset($_POST['booking_amount'])) {
    $bookingId = $_POST['bid'];
    $bookingAmount = $_POST['booking_amount'];
    if ($bookingAmount <= 0) {
        ?>
        <script>
            alert("Please enter a valid amount");
            window.location = "AssignedWork.php";
        </script>
        <?php
    } else {
        $fileName = $_FILES['booking_bill']['name'];
        $fileTmp = $_FILES['booking_bill']['tmp_name'];
        $fileExt = pathinfo($fileName, PATHINFO_EXTENSION);
        $newFileName = "BookingBill_" . $bookingId . "_" . time() . "." . $fileExt;
        $uploadPath = "../Assets/Files/Bills/" . $newFileName;
        if (move_uploaded_file($fileTmp, $uploadPath)) {
            $updQry = "UPDATE tbl_booking SET booking_status=7, booking_bill='" . $newFileName . "', booking_amount='" . $bookingAmount . "', payment_status=0 
                       WHERE booking_id='" . $bookingId . "' AND booking_status=6 AND staff_id='" . $_SESSION['stid'] . "'";
            if ($Con->query($updQry)) {
                ?>
                <script>
                    alert("Service Completed and Booking Bill Uploaded");
                    window.location = "AssignedWork.php";
                </script>
                <?php
            } else {
                ?>
                <script>
                    alert("Failed to update to Service Complete");
                    window.location = "AssignedWork.php";
                </script>
                <?php
            }
        } else {
            ?>
            <script>
                alert("Failed to upload booking bill");
                window.location = "AssignedWork.php";
            </script>
            <?php
        }
    }
}

$selQry = "SELECT b.*, s.service_description, c.servicecenter_name, u.user_name 
           FROM tbl_booking b 
           INNER JOIN tbl_services s ON b.services_id = s.services_id 
           INNER JOIN tbl_servicecenter c ON s.servicecenter_id = c.servicecenter_id 
           INNER JOIN tbl_user u ON b.user_id = u.user_id 
           WHERE b.staff_id = '" . $_SESSION['stid'] . "' 
           ORDER BY b.booking_date DESC";
$row = $Con->query($selQry);
?>
<?php include("Header.php"); ?>
<div class="container" style="padding:40px 0; padding-top:150px;">
<h2 class="mb-4">Assigned Work</h2>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-striped align-middle mb-0">
        <thead>
          <tr>
            <th>#</th>
            <th>User</th>
            <th>Service Center</th>
            <th>Description</th>
            <th>Booking Date</th>
            <th>To Date</th>
            <th>Time</th>
            <th>Details</th>
            <th>Status</th>
            <th>Action</th>
            <th>Bill</th>
          </tr>
        </thead>
        <tbody>
        <?php
        $i = 0;
        if ($row->num_rows > 0) {
            while ($data = $row->fetch_assoc()) {
                $i++;
                ?>
                <tr>
                  <td><?php echo $i; ?></td>
                  <td><?php echo $data['user_name']; ?></td>
                  <td><?php echo $data['servicecenter_name']; ?></td>
                  <td><?php echo $data['service_description']; ?></td>
                  <td><?php echo $data['booking_date']; ?></td>
                  <td><?php echo $data['booking_todate'] ?: 'None'; ?></td>
                  <td><?php echo $data['booking_time']; ?></td>
                  <td><?php echo $data['booking_details'] ?: 'None'; ?></td>
                  <td><span class="badge bg-light text-dark"><?php echo $statusLabels[$data['booking_status']] ?? $data['booking_status']; ?></span></td>
                  <td>
                    <?php if ($data['booking_status'] == 3) { ?>
                      <a class="btn btn-sm btn-outline-primary" href="?action=collect&bid=<?php echo $data['booking_id']; ?>">Collected</a>
                    <?php } elseif ($data['booking_status'] == 4) { ?>
                      <a class="btn btn-sm btn-outline-primary" href="?action=arrived&bid=<?php echo $data['booking_id']; ?>">Arrived</a>
                    <?php } elseif ($data['booking_status'] == 5) { ?>
                      <a class="btn btn-sm btn-outline-primary" href="?action=progress&bid=<?php echo $data['booking_id']; ?>">In Progress</a>
                    <?php } elseif ($data['booking_status'] == 6) { ?>
                      <form method="post" enctype="multipart/form-data" class="d-flex gap-2 align-items-center">
                        <input type="hidden" name="bid" value="<?php echo $data['booking_id']; ?>" />
                        <input class="form-control form-control-sm" type="file" name="booking_bill" accept=".pdf,.jpg,.jpeg,.png" required />
                        <input class="form-control form-control-sm" style="max-width:160px;" type="number" name="booking_amount" min="0" step="0.01" placeholder="Amount" required />
                        <input class="btn btn-sm btn-success" type="submit" name="btn_complete" value="Complete" />
                      </form>
                    <?php } elseif ($data['booking_status'] == 7 && $data['payment_status'] == 0) { ?>
                      <span class="text-muted">Waiting Payment</span>
                    <?php } elseif ($data['booking_status'] == 8) { ?>
                      <a class="btn btn-sm btn-outline-success" href="?action=delivered&bid=<?php echo $data['booking_id']; ?>">Delivered</a>
                    <?php } else { ?>
                      <span class="text-muted">None</span>
                    <?php } ?>
                  </td>
                  <td>
                    <?php if ($data['booking_status'] >= 7 && $data['booking_bill']) { ?>
                      <a class="btn btn-sm btn-outline-secondary" href="../Assets/Files/Bills/<?php echo $data['booking_bill']; ?>" target="_blank">View Bill</a>
                    <?php } else { ?>
                      <span class="text-muted">None</span>
                    <?php } ?>
                  </td>
                </tr>
                <?php
            }
        } else {
            ?>
            <tr>
              <td colspan="11" align="center">No Assigned Work Found</td>
            </tr>
            <?php
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

</div>
<?php include("Footer.php"); ?>