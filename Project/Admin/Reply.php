<?php
include("../Assets/Connection/Connection.php");
include('Header.php');


$complaintId = $_GET['cid'];

if (isset($_POST['btn_submit'])) {
    $reply = $_POST['txt_reply'];
    $upQry = "UPDATE tbl_complaint SET complaint_reply = '" . $reply . "', complaint_status = 1 WHERE complaint_id = '" . $complaintId . "'";
    if ($Con->query($upQry)) {
        echo "<script>alert('Reply Sent Successfully');window.location = 'ViewComplaint.php';</script>";
    } else {
        echo "<script>alert('Failed to send reply.');</script>";
    }
}

$selComp = "SELECT * FROM tbl_complaint WHERE complaint_id = '" . $complaintId . "'";
$resComp = $Con->query($selComp);
$dataComp = $resComp->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Reply to Complaint</title>
<style>
  .form-container {width: 70%;margin: 20px auto;}
</style>
</head>
<body>
<div class="form-container card p-4 shadow-sm">
  <h4 class="mb-3">Reply to Complaint</h4>
  <form method="post" action="">
    <div class="mb-3">
      <label class="form-label">Complaint Title</label>
      <input type="text" class="form-control" value="<?php echo $dataComp['complaint_title'] ?>" readonly />
    </div>
    <div class="mb-3">
      <label class="form-label">Complaint Content</label>
      <textarea class="form-control" rows="3" readonly><?php echo $dataComp['complaint_content'] ?></textarea>
    </div>
    <div class="mb-3">
      <label for="txt_reply" class="form-label">Your Reply</label>
      <textarea name="txt_reply" id="txt_reply" class="form-control" required rows="5"></textarea>
    </div>
    <div class="text-center">
      <input type="submit" name="btn_submit" id="btn_submit" class="btn btn-success" value="Submit Reply" />
    </div>
  </form>
</div>
<?php include('Footer.php'); ?>
</body>
</html>
