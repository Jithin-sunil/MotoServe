<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Header.php");
?>

<div class="row g-4">
  <div class="col-12">
    <div class="card shadow-sm">
      <div class="card-header">
        <h5 class="mb-0">Pending Complaints</h5>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th style="width: 90px;">SI.NO</th>
                <th>User Name</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Title</th>
                <th>Content</th>
                <th style="width: 120px;">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $i = 0;
              $selqry = "SELECT * 
                         FROM tbl_complaint c 
                         INNER JOIN tbl_user u ON c.user_id = u.user_id 
                         WHERE c.complaint_status = 0
                         ORDER BY  c.complaint_date DESC";
              $result = $Con->query($selqry);
              while ($data = $result->fetch_assoc()) {
                  $i++;
              ?>
              <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $data['user_name']; ?></td>
                <td><?php echo $data['user_email']; ?></td>
                <td><?php echo $data['user_contact']; ?></td>
                <td><?php echo $data['complaint_title']; ?></td>
                <td><?php echo $data['complaint_content']; ?></td>
                <td>
                  <a class="btn btn-sm btn-primary" href="Reply.php?cid=<?php echo $data['complaint_id']; ?>">Reply</a>
                </td>
              </tr>
              <?php } ?>
              <?php if ($i === 0) { ?>
              <tr>
                <td colspan="7" class="text-center text-muted">No Pending Complaints</td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12">
    <div class="card shadow-sm">
      <div class="card-header">
        <h5 class="mb-0">Replied Complaints</h5>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th style="width: 90px;">SI.NO</th>
                <th>User Name</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Title</th>
                <th>Content</th>
                <th>Reply</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $i = 0;
              $selqry = "SELECT * 
                         FROM tbl_complaint c 
                         INNER JOIN tbl_user u ON c.user_id = u.user_id 
                         WHERE c.complaint_status=1
                         ORDER BY  c.complaint_date DESC";
              $result = $Con->query($selqry);
              while ($data = $result->fetch_assoc()) {
                  $i++;
              ?>
              <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $data['user_name']; ?></td>
                <td><?php echo $data['user_email']; ?></td>
                <td><?php echo $data['user_contact']; ?></td>
                <td><?php echo $data['complaint_title']; ?></td>
                <td><?php echo $data['complaint_content']; ?></td>
                <td><?php echo $data['complaint_reply']; ?></td>
              </tr>
              <?php } ?>
              <?php if ($i === 0) { ?>
              <tr>
                <td colspan="7" class="text-center text-muted">No Replied Complaints</td>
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