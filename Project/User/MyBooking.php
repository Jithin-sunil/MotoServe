<?php
session_start();
include("../Assets/Connection/Connection.php");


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

$selQry = "SELECT * 
           FROM tbl_booking b 
           INNER JOIN tbl_services s ON b.services_id = s.services_id 
           INNER JOIN tbl_servicecenter c ON s.servicecenter_id = c.servicecenter_id 
           LEFT JOIN tbl_staff st ON b.staff_id = st.staff_id 
           WHERE b.user_id = '" . $_SESSION['uid'] . "' 
           ORDER BY b.booking_date DESC";
$row = $Con->query($selQry);
?>

<?php include("Header.php"); ?>
<div class="container" style="padding:40px 0; padding-top:150px;">
<h2>My Bookings</h2>

<table class="table table-striped table-bordered" width="100%">
  <tr>
    <th>SI. NO</th>
    <th>Service Center</th>
    <th>Service Description</th>
    <th>Booking Date</th>
    <th>Booking To Date</th>
    <th>Booking Time</th>
    <th>Extra Details</th>
    <th>Status</th>
    <th>Staff</th>
    <th>Bill</th>
  </tr>
  <?php
  $i = 0;
  if ($row->num_rows > 0) {
      while ($data = $row->fetch_assoc()) {
          $i++;
          ?>
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $data['servicecenter_name']; ?></td>
            <td><?php echo $data['service_description']; ?></td>
            <td><?php echo $data['booking_date']; ?></td>
            <td><?php echo $data['booking_todate'] ?: 'None'; ?></td>
            <td><?php echo $data['booking_time']; ?></td>
            <td><?php echo $data['booking_details'] ?: 'None'; ?></td>
            <td>
              <?php 
              if ($data['booking_status'] == 7) {
                  echo 'Service Complete (Payment Pending)';
              } else {
                  echo $statusLabels[$data['booking_status']] ?? $data['booking_status'];
              }
              ?>
            </td>
            <td><?php echo $data['booking_status'] >= 3 ? ($data['staff_name'] ?: 'None') : 'None'; ?></td>
            <td>
              <?php if ($data['booking_status'] == 7 && $data['booking_amount']) { ?>
                <a href="Payment.php?bid=<?php echo $data['booking_id']; ?>">Pay Now</a><br />
                Amount: <?php echo $data['booking_amount']; ?>
              <?php } elseif ($data['booking_status'] >= 7 && $data['booking_bill']) { ?>
                <a href="../Assets/Files/Bills/<?php echo $data['booking_bill']; ?>" target="_blank">View Bill</a><br />
                Amount: <?php echo $data['booking_amount']; ?>
              <?php } else { ?>
                None
              <?php } ?>
            </td>
          </tr>
          <?php
      }
  } else {
      ?>
      <tr>
        <td colspan="10" align="center">No Bookings Found</td>
      </tr>
      <?php
  }
  ?>
</table>
</div>
<?php include("Footer.php"); ?>