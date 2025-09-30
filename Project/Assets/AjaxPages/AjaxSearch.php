<?php
include("../Connection/Connection.php");
?>
<table width="200" border="1" id="result">
    <tr>
      <td><em>SI NO</em></td>
      <td>NAME</td>
      <td>PHOTO</td>
      <td>AMOUNT</td>
      <td>CATEGORY</td>
      <td>SUBCATEGORY</td>
      <td>SEAT NO</td>
      <td>ACTION</td>
    </tr>
    <?php
	$i=0;
	$selQry="select * from tbl_vehicle v inner join tbl_subcategory s on s.subcategory_id=v.subcategory_id inner join tbl_category c on c.category_id=s.category_id where v.subcategory_id='".$_GET['did']."' ";
	$row=$Con->query($selQry);
	while($data=$row->fetch_assoc())
	{
		$i++;
	?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data['vehicle_name']?></td>
      <td><img src="../Assets/Files/User/Photo/<?php echo $data['vehicle_photo'] ?>" width="150" height="150"/></td>
      <td><?php echo $data['vehicle_amount']?></td>
      <td><?php echo $data['category_name']?></td>
      <td><?php echo $data['subcategory_name']?></td>
      <td><?php echo $data['seat_id']?></td>
      <td><a href="Request.php?Aid=<?php echo $data['vehicle_id']?>">Request</a></td>
    </tr>
    <?php
	}
	?>
  </table>