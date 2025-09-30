<?php
include("../Assets/Connection/Connection.php");
include("Header.php");
?>

<div class="row g-4">
  <div class="col-12">
    <div class="card shadow-sm">
      <div class="card-header">
        <h5 class="mb-0">Service Center List</h5>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th style="width: 90px;">SI. NO</th>
                <th>Name</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Address</th>
                <th>District</th>
                <th>Place</th>
                <th>Logo</th>
                <th style="width: 140px;">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $i = 0;
              $selQry = "SELECT * FROM tbl_servicecenter o 
                         INNER JOIN tbl_place p ON p.place_id = o.place_id 
                         INNER JOIN tbl_district d ON d.district_id = p.district_id";
              $row = $Con->query($selQry);
              if ($row->num_rows > 0) {
                  while ($data = $row->fetch_assoc()) {
                      $i++;
              ?>
              <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $data['servicecenter_name']; ?></td>
                <td><?php echo $data['servicecenter_email']; ?></td>
                <td><?php echo $data['servicecenter_contact']; ?></td>
                <td><?php echo $data['servicecenter_address']; ?></td>
                <td><?php echo $data['district_name']; ?></td>
                <td><?php echo $data['place_name']; ?></td>
                <td>
                  <img src="../Assets/Files/ServiceCenter/Photo/<?php echo $data['servicecenter_logo']; ?>" alt="logo" width="70" height="70" class="rounded" />
                </td>
                <td>
                  <a class="btn btn-sm btn-primary" href="Service.php?sid=<?php echo $data['servicecenter_id']; ?>">Add Service</a>
                </td>
              </tr>
              <?php
                  }
              } else { ?>
                <tr>
                  <td colspan="9" class="text-center text-muted">No Service Centers Found</td>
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