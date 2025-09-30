<?php
include('Header.php');
include('../Assets/Connection/Connection.php');

// Fetch counts
$userCount        = $Con->query("SELECT COUNT(*) as c FROM tbl_user")->fetch_assoc()['c'];
$serviceCenterCnt = $Con->query("SELECT COUNT(*) as c FROM tbl_servicecenter")->fetch_assoc()['c'];
$bookingCount     = $Con->query("SELECT COUNT(*) as c FROM tbl_booking")->fetch_assoc()['c'];
$totalIncome      = $Con->query("SELECT IFNULL(SUM(booking_amount*0.05),0) as amt 
                                 FROM tbl_booking 
                                 WHERE booking_status=9")->fetch_assoc()['amt'];
?>

<div class="row">
  <!-- Users -->
  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm p-3">
      <div class="d-flex align-items-center">
        <div class="bg-primary text-white rounded-circle p-3 me-3">
          <i class="ti ti-users fs-4"></i>
        </div>
        <div>
          <h6 class="fw-semibold mb-1">Total Users</h6>
          <h4 class="fw-bold mb-0"><?php echo $userCount; ?></h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Service Centers -->
  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm p-3">
      <div class="d-flex align-items-center">
        <div class="bg-success text-white rounded-circle p-3 me-3">
          <i class="ti ti-building fs-4"></i>
        </div>
        <div>
          <h6 class="fw-semibold mb-1">Service Centers</h6>
          <h4 class="fw-bold mb-0"><?php echo $serviceCenterCnt; ?></h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Bookings -->
  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm p-3">
      <div class="d-flex align-items-center">
        <div class="bg-warning text-white rounded-circle p-3 me-3">
          <i class="ti ti-calendar fs-4"></i>
        </div>
        <div>
          <h6 class="fw-semibold mb-1">Total Bookings</h6>
          <h4 class="fw-bold mb-0"><?php echo $bookingCount; ?></h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Income -->
  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm p-3">
      <div class="d-flex align-items-center">
        <div class="bg-danger text-white rounded-circle p-3 me-3">
          <i class="ti ti-currency-rupee fs-4"></i>
        </div>
        <div>
          <h6 class="fw-semibold mb-1">Total Income (5%)</h6>
          <h4 class="fw-bold mb-0">₹<?php echo $totalIncome; ?></h4>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Recent Services -->
<div class="col-lg-12">
  <div class="card w-100">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Recent Services</h5>
      <div class="row">
        <?php
        $services = $Con->query("SELECT s.*, t.servicetype_name, c.servicecenter_name 
                                 FROM tbl_services s 
                                 INNER JOIN tbl_servicetype t ON s.servicetype_id=t.servicetype_id
                                 INNER JOIN tbl_servicecenter c ON s.servicecenter_id=c.servicecenter_id
                                 ORDER BY s.services_id DESC LIMIT 4");
        while($row = $services->fetch_assoc()) {
        ?>
        <div class="col-sm-6 col-xl-3">
          <div class="card overflow-hidden rounded-2">
            <div class="card-body pt-3 p-4">
              <h6 class="fw-semibold fs-4"><?php echo $row['servicetype_name']; ?></h6>
              <p class="mb-1">Center: <?php echo $row['servicecenter_name']; ?></p>
              <p class="mb-1">Desc: <?php echo $row['service_description']; ?></p>
              <div class="d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold fs-4 mb-0">₹<?php echo $row['service_price']; ?></h6>
              </div>
            </div>
          </div>
        </div>
        <?php } ?>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <!-- Recent Bookings -->
  <div class="col-lg-6">
    <div class="card w-100">
      <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Recent Bookings</h5>
        <div class="table-responsive">
          <table class="table text-nowrap mb-0 align-middle">
            <thead class="text-dark fs-4">
              <tr>
                <th>ID</th>
                <th>User</th>
                <th>Service</th>
                <th>Amount</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $qry = $Con->query("SELECT b.*, u.user_name, s.service_description 
                                  FROM tbl_booking b
                                  INNER JOIN tbl_user u ON b.user_id=u.user_id 
                                  INNER JOIN tbl_services s ON b.services_id=s.services_id 
                                  ORDER BY b.booking_id DESC LIMIT 5");
              while($r = $qry->fetch_assoc()) {
                $status = ($r['booking_status']==9) ? 'Completed' : 'Pending';
              ?>
              <tr>
                <td><?php echo $r['booking_id']; ?></td>
                <td><?php echo $r['user_name']; ?></td>
                <td><?php echo $r['service_description']; ?></td>
                <td>₹<?php echo $r['booking_amount']; ?></td>
                <td>
                  <span class="badge bg-<?php echo ($status=='Completed')?'success':'warning'; ?>">
                    <?php echo $status; ?>
                  </span>
                </td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Latest Complaints -->
  <div class="col-lg-6">
    <div class="card w-100">
      <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Latest Complaints</h5>
        <div class="table-responsive">
          <table class="table text-nowrap mb-0 align-middle">
            <thead class="text-dark fs-4">
              <tr>
                <th>ID</th>
                <th>User</th>
                <th>Title</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $complaints = $Con->query("SELECT c.*, u.user_name 
                                         FROM tbl_complaint c 
                                         INNER JOIN tbl_user u ON c.user_id=u.user_id 
                                         ORDER BY c.complaint_id DESC LIMIT 5");
              while($c = $complaints->fetch_assoc()) {
                $cstatus = ($c['complaint_status']==0) ? "Pending" : "Replied";
              ?>
              <tr>
                <td><?php echo $c['complaint_id']; ?></td>
                <td><?php echo $c['user_name']; ?></td>
                <td><?php echo $c['complaint_title']; ?></td>
                <td><?php echo $cstatus; ?></td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
include('Footer.php');
?>
