<?php
include("../Assets/Connection/Connection.php");
include("Header.php");
?>

<div class="row g-4">
  <div class="col-12">
    <div class="card shadow-sm">
      <div class="card-header">
        <h5 class="mb-0">User Feedbacks</h5>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th style="width: 90px;">Sl.No</th>
                <th>Feedback</th>
                <th>User Details</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $i = 0;
              $selQry = "SELECT * FROM tbl_feedback f 
                         INNER JOIN tbl_user u ON u.user_id = f.user_id";
              $res = $Con->query($selQry);
              while ($data = $res->fetch_assoc()) {
                  $i++;
              ?>
              <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $data['feedback_content']; ?></td>
                <td>
                  <div class="fw-semibold"><?php echo $data['user_name']; ?></div>
                  <div class="text-muted small"><?php echo $data['user_email']; ?></div>
                </td>
              </tr>
              <?php } ?>
              <?php if ($i === 0) { ?>
              <tr>
                <td colspan="3" class="text-center text-muted">No Feedbacks Found</td>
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
