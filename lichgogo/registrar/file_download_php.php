<?php 
session_start();
require '../connection1.php';
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
<table>
	<thead>
		<th>certeficate</th>
		<th>download</th>
	</thead>
	<tbody>
		<?php 
		$sql="select * from certificates";
         $result=mysqli_query($connect,$sql);
		if (mysqli_num_rows($result) > 0) {
			while ($row=$result->fetch_assoc()) {
				$file_path="output/".$row['certificate_code'];
				?>
				<tr>
					<td><?php echo $row['certificate_code']; ?></td>
				<td><a href="<?php echo $file_path;?>" download>Downloads</a></td>
				</tr>
				
				<?php 
				}
					}else{

                  ?>
                  <tr><td>no such file uploaded</td></tr>

                  <?php } ?>
					
	</tbody>
</table>
</body>
</html>
<?php 
$connect->close();
 ?>