<?php
include("../Assets/Connection/Connection.php");

if (isset($_POST['btn_submit'])) {
    $name = $_POST['txt_name'];
    $email = $_POST['txt_email'];
    $password = $_POST['txt_password'];

    $checkQry = "SELECT * FROM tbl_admin WHERE admin_email='" . $email . "'";
    $checkRes = $Con->query($checkQry);

    if ($checkRes->num_rows > 0) {
        ?>
        <script>
            alert("Email already exists!");
            window.location = "AdminRegistration.php";
        </script>
        <?php
    } else {
        $insQry = "INSERT INTO tbl_admin (admin_name, admin_email, admin_password) VALUES ('" . $name . "','" . $email . "','" . $password . "')";
        if ($Con->query($insQry)) {
            ?>
            <script>
                alert("Admin Registered Successfully!");
                window.location = "AdminRegistration.php";
            </script>
            <?php
        }
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_admin WHERE admin_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
        ?>
        <script>
            alert("Admin Deleted Successfully!");
            window.location = "AdminRegistration.php";
        </script>
        <?php
    }
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Admin Registration</title>
</head>

<body>
<h2>Admin Registration</h2>
<form id="form1" name="form1" method="post" action="">
  <table width="400" border="1" cellpadding="10">
    <tr>
      <td>NAME</td>
      <td><input type="text" name="txt_name" id="txt_name" required /></td>
    </tr>
    <tr>
      <td>EMAIL</td>
      <td><input type="email" name="txt_email" id="txt_email" required /></td>
    </tr>
    <tr>
      <td>PASSWORD</td>
      <td><input type="password" name="txt_password" id="txt_password" required /></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
        <input type="reset" value="Reset" />
      </td>
    </tr>
  </table>
</form>

<h3>Registered Admins</h3>
<table width="500" border="1" cellpadding="10">
  <tr>
    <th>SI. NO</th>
    <th>Name</th>
    <th>Email</th>
    <th>Action</th>
  </tr>
  <?php
  $i = 0;
  $selQry = "SELECT * FROM tbl_admin";
  $res = $Con->query($selQry);
  if ($res->num_rows > 0) {
      while ($row = $res->fetch_assoc()) {
          $i++;
          ?>
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $row['admin_name']; ?></td>
            <td><?php echo $row['admin_email']; ?></td>
            <td><a href="AdminRegistration.php?did=<?php echo $row['admin_id']; ?>">Delete</a></td>
          </tr>
          <?php
      }
  } else {
      ?>
      <tr>
        <td colspan="4" align="center">No Admins Found</td>
      </tr>
      <?php
  }
  ?>
</table>
</body>
</html>
