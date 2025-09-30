<?php
session_start();
include("../Assets/Connection/Connection.php");
include("Header.php");
?>

<?php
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

if (isset($_GET['action']) && isset($_GET['bid'])) {
    $bookingId = $_GET['bid'];
    $action = $_GET['action'];

    if ($action == 'reject') {
        $updQry = "UPDATE tbl_booking SET booking_status=2 WHERE booking_id='$bookingId' AND booking_status=0";
        if ($Con->query($updQry)) {
            ?>
            <script>
                alert("Booking Rejected");
                window.location = "ViewBooking.php";
            </script>
            <?php
        } else {
            ?>
            <script>
                alert("Failed to reject booking");
                window.location = "ViewBooking.php";
            </script>
            <?php
        }
    } elseif ($action == 'assign' && isset($_GET['staff_id'])) {
        $staffId = $_GET['staff_id'];
        $updQry = "UPDATE tbl_booking SET staff_id='$staffId', booking_status=3 WHERE booking_id='$bookingId' AND booking_status=0";
        if ($Con->query($updQry)) {
            ?>
            <script>
                alert("Booking Assigned Successfully");
                window.location = "ViewBooking.php";
            </script>
            <?php
        } else {
            ?>
            <script>
                alert("Failed to assign booking");
                window.location = "ViewBooking.php";
            </script>
            <?php
        }
    }
}

$selQry = "SELECT b.*, s.service_description, c.servicecenter_name, u.user_name, st.staff_name 
           FROM tbl_booking b 
           INNER JOIN tbl_services s ON b.services_id = s.services_id 
           INNER JOIN tbl_servicecenter c ON s.servicecenter_id = c.servicecenter_id 
           INNER JOIN tbl_user u ON b.user_id = u.user_id 
           LEFT JOIN tbl_staff st ON b.staff_id = st.staff_id 
           ORDER BY b.booking_date DESC";
$row = $Con->query($selQry);

$staffList = [];
if (isset($_GET['action']) && $_GET['action'] == 'accept' && isset($_GET['bid'])) {
    $bookingId = $_GET['bid'];
    $selBookingQry = "SELECT b.*, s.servicecenter_id 
                      FROM tbl_booking b 
                      INNER JOIN tbl_services s ON b.services_id = s.services_id 
                      WHERE b.booking_id='$bookingId' AND b.booking_status=0";
    $bookingRow = $Con->query($selBookingQry);
    if ($bookingRow->num_rows > 0) {
        $bookingData = $bookingRow->fetch_assoc();
        $bookingServiceCenterId = $bookingData['servicecenter_id'];
        $selStaffQry = "SELECT * FROM tbl_staff WHERE servicecenter_id='$bookingServiceCenterId'";
        $staffRow = $Con->query($selStaffQry);
        while ($staffData = $staffRow->fetch_assoc()) {
            $staffList[] = $staffData;
        }
    }
}
?>
<div class="row g-4">
<?php if (!empty($staffList)) { ?>
  <div class="col-12">
    <div class="card shadow-sm">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Select Staff</h5>
        <span class="text-muted">Booking ID: <?php echo $_GET['bid']; ?></span>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th style="width: 90px;">SI. NO</th>
                <th>Staff Name</th>
                <th style="width: 140px;">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $j = 0;
              foreach ($staffList as $staff) {
                  $j++;
              ?>
              <tr>
                <td><?php echo $j; ?></td>
                <td><?php echo $staff['staff_name']; ?></td>
                <td>
                  <a class="btn btn-sm btn-primary" href="?action=assign&bid=<?php echo $_GET['bid']; ?>&staff_id=<?php echo $staff['staff_id']; ?>">Assign</a>
                </td>
              </tr>
              <?php } ?>
              <?php if (empty($staffList)) { ?>
              <tr>
                <td colspan="3" class="text-center text-muted">No Staff Available for this Service Center</td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
        <div class="mt-3">
          <a class="btn btn-outline-secondary" href="ViewBooking.php">Back to Bookings</a>
        </div>
      </div>
    </div>
  </div>
<?php } ?>

  <div class="col-12">
    <div class="card shadow-sm">
      <div class="card-header">
        <h5 class="mb-0">View Bookings</h5>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th style="width: 90px;">SI. NO</th>
                <th>User Name</th>
                <th>Service Center</th>
                <th>Service Description</th>
                <th>Booking Date</th>
                <th>Booking To Date</th>
                <th>Booking Time</th>
                <th>Extra Details</th>
                <th>Status</th>
                <th style="width: 160px;">Action</th>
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
                <td><?php echo $data['booking_todate'] ? $data['booking_todate'] : 'None'; ?></td>
                <td><?php echo $data['booking_time']; ?></td>
                <td><?php echo $data['booking_details'] ? $data['booking_details'] : 'None'; ?></td>
                <td>
                  <?php echo $data['booking_status'] == 7 ? 'Service Complete (Payment Pending)' : ($statusLabels[$data['booking_status']] ?? $data['booking_status']); ?>
                </td>
                <td>
                  <?php if ($data['booking_status'] == 0) { ?>
                    <a class="btn btn-sm btn-success me-1" href="?action=accept&bid=<?php echo $data['booking_id']; ?>">Accept</a>
                    <a class="btn btn-sm btn-danger" href="?action=reject&bid=<?php echo $data['booking_id']; ?>" onclick="return confirm('Reject this booking?');">Reject</a>
                  <?php } else { ?>
                    <?php echo $data['staff_name'] ? $data['staff_name'] : 'None'; ?>
                  <?php } ?>
                </td>
                <td>
                  <?php if ($data['booking_status'] >= 7 && !empty($data['booking_bill'])) { ?>
                    <a class="btn btn-sm btn-outline-primary" href="../Assets/Files/Bills/<?php echo $data['booking_bill']; ?>" target="_blank">View Bill</a>
                    <div class="small mt-1">Amount: <?php echo $data['booking_amount']; ?></div>
                  <?php } else { ?>
                    <span class="text-muted">None</span>
                  <?php } ?>
                </td>
              </tr>
              <?php
                  }
              } else { ?>
                <tr>
                  <td colspan="11" class="text-center text-muted">No Bookings Found</td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include("Footer.php"); ?>
