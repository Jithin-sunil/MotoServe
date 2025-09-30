<?php
include("../Assets/Connection/Connection.php");
include("Header.php");
?>

<div class="row g-4">
  <div class="col-12">
    <div class="card shadow-sm">
      <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0">User List</h5>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th style="width: 70px;">SI. NO</th>
                <th style="width: 80px;">Photo</th>
                <th>Name</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Address</th>
                <th>District</th>
                <th>Place</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $i = 0;
              $selQry = "SELECT u.*, p.place_name, d.district_name
                         FROM tbl_user u
                         LEFT JOIN tbl_place p ON p.place_id = u.place_id
                         LEFT JOIN tbl_district d ON d.district_id = p.district_id
                         ORDER BY u.user_name";
              $row = $Con->query($selQry);
              if ($row && $row->num_rows > 0) {
                while ($data = $row->fetch_assoc()) {
                  $i++;
              ?>
              <tr>
                <td><?php echo $i; ?></td>
                <td>
                  <?php if (!empty($data['user_photo'])) { ?>
                    <img src="../Assets/Files/User/Photo/<?php echo $data['user_photo']; ?>" alt="photo" width="60" height="60" class="rounded" />
                  <?php } else { ?>
                    <span class="text-muted small">No Photo</span>
                  <?php } ?>
                </td>
                <td><?php echo $data['user_name']; ?></td>
                <td><?php echo $data['user_email']; ?></td>
                <td><?php echo $data['user_contact']; ?></td>
                <td><?php echo $data['user_address']; ?></td>
                <td><?php echo isset($data['district_name']) ? $data['district_name'] : '—'; ?></td>
                <td><?php echo isset($data['place_name']) ? $data['place_name'] : '—'; ?></td>
              </tr>
              <?php
                }
              } else { ?>
              <tr>
                <td colspan="8" class="text-center text-muted">No Users Found</td>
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


