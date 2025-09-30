<?php
include("../Assets/Connection/Connection.php");
session_start();

if(isset($_POST['btn_submit'])) {
    $content = $_POST["txt_content"];
    $insQry = "INSERT INTO tbl_feedback(feedback_content, user_id) 
               VALUES('".$content."', '".$_SESSION['uid']."')";
    if($Con->query($insQry)) {
        ?>
        <script>
        alert("Feedback sent successfully");
        window.location="Feedback.php";
        </script>
        <?php
    }
}

if(isset($_GET['delid'])) {
    $delQry = "DELETE FROM tbl_feedback WHERE feedback_id='".$_GET['delid']."' AND user_id='".$_SESSION['uid']."'";
    if($Con->query($delQry)) {
        ?>
        <script>
        alert("Deleted successfully");
        window.location="Feedback.php";
        </script>
        <?php
    }
}
?>

<?php include("Header.php"); ?>
<div class="container" style="padding:40px 0; padding-top:150px;">

<h2>Submit Feedback</h2>
<form id="form1" name="form1" method="post" action="">
  <table width="600" border="0" cellpadding="10" class="table table-borderless">
    <tr>
      <td>Content</td>
      <td><input class="form-control" type="text" name="txt_content" id="txt_content" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input class="btn btn-primary" type="submit" name="btn_submit" value="Submit" />
      </td>
    </tr>
  </table>
</form>

<h2>My Feedbacks</h2>
<table class="table table-striped table-bordered" width="100%">
  <tr>
    <td>SL NO</td>
    <td>Content</td>
    <td>Action</td>
  </tr>

  <?php
  $i = 0;
  $selQry = "SELECT * FROM tbl_feedback WHERE user_id='".$_SESSION['uid']."' ORDER BY feedback_id DESC";
  $cat = $Con->query($selQry);
  while($data = $cat->fetch_assoc()) {
      $i++;
  ?>
  <tr>
    <td><?php echo $i; ?></td>
    <td><?php echo $data['feedback_content']; ?></td>
    <td>
      <a href="Feedback.php?delid=<?php echo $data['feedback_id']; ?>" onclick="return confirm('Are you sure to delete?')">Delete</a>
    </td>
  </tr>
  <?php } ?>
</table>
</div>
<?php include("Footer.php"); ?>
