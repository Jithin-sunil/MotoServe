<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_GET['del_id'])) {
    $complaintId = $_GET['del_id'];
    $delQry = "DELETE FROM tbl_complaint WHERE complaint_id = '" . $complaintId . "' AND user_id = '" . $_SESSION['uid'] . "'";
    if ($Con->query($delQry)) {
        header("Location: Complaint.php");
        exit();
    }
}

if (isset($_POST['btn_submit'])) {
    $title = $_POST['txt_title'];
    $content = $_POST['txt_content'];
    $userId = $_SESSION['uid'];

    $insQry = "INSERT INTO tbl_complaint(complaint_title, complaint_content, user_id, complaint_date) 
               VALUES ('" . $title . "', '" . $content . "', '" . $userId . "', curdate())";
               
    if ($Con->query($insQry)) {
        echo "<script>alert('Complaint Submitted Successfully'); window.location='Complaint.php';</script>";
    } else {
        echo "<script>alert('Failed to Submit Complaint');</script>";
    }
}
?>

<?php include("Header.php"); ?>
<div class="container" style="padding:40px 0; padding-top:150px;">


<h3>File a New Complaint</h3>
<form id="form1" name="form1" method="post" action="">
  <table border="0" cellpadding="10" class="table table-borderless" >
    <tr>
      <td>Title</td>
      <td><input class="form-control" type="text" name="txt_title" id="txt_title" required /></td>
    </tr>
    <tr>
      <td>Content</td>
      <td><textarea class="form-control" name="txt_content" id="txt_content" required rows="4" cols="30"></textarea></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input class="btn btn-primary" type="submit" name="btn_submit" id="btn_submit" value="Submit Complaint" />
      </td>
    </tr>
  </table>
</form>



<h3>My Complaints</h3>
<table class="table table-striped table-bordered" >
  <tr >
    <th>SI.NO</th>
    <th>Date</th>
    <th>Title</th>
    <th>Content</th>
    <th>Reply</th>
    <th>Action</th>
  </tr>
  <?php
  $i = 0;
  $selQry = "SELECT * FROM tbl_complaint WHERE user_id = '" . $_SESSION['uid'] . "' ORDER BY complaint_date DESC";
  $result = $Con->query($selQry);
  while ($data = $result->fetch_assoc()) {
      $i++;
  ?>
  <tr>
    <td><?php echo $i ?></td>
    <td><?php echo $data['complaint_date'] ?></td>
    <td><?php echo $data['complaint_title'] ?></td>
    <td><?php echo $data['complaint_content'] ?></td>
    <td>
      <?php
      if ($data['complaint_status'] == 0) {
          echo "Not Replied Yet";
      } else {
          echo $data['complaint_reply'];
      }
      ?>
    </td>
    <td>
      <a href="Complaint.php?del_id=<?php echo $data['complaint_id'] ?>" onclick="return confirm('Are you sure you want to delete this complaint?');">Delete</a>
    </td>
  </tr>
  <?php
  }
  ?>
</table>

</div>
<?php include("Footer.php"); ?>