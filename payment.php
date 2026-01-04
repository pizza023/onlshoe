<?php
	include("function/session.php");
	include("db/dbconn.php");
?>
<!DOCTYPE html>
<html lang="th">
<head>
	<meta charset="utf-8">
	<title>ร้านขายรองเท้าออนไลน์</title>
	<link rel="icon" href="img/logo.jpg" />
	<link rel="stylesheet" type="text/css" href="css/style.css" media="all">
	<link rel="stylesheet" type="text/css" href="css/bootstrap.css">
	<script src="js/jquery-1.7.2.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
</head>
<body>

<div id="header">
	<img src="img/logo.jpg">
	<label>ร้านขายรองเท้าออนไลน์</label>

	<?php
		$id = (int) $_SESSION['id'];
		$query = $conn->query("SELECT * FROM customer WHERE customerid = '$id'") or die(mysqli_error());
		$fetch = $query->fetch_array();
	?>

	<ul>
		<li>
			<a href="function/logout.php">
				<i class="icon-off icon-white"></i> ออกจากระบบ
			</a>
		</li>
		<li>
			ยินดีต้อนรับ :
			<a href="#profile" data-toggle="modal">
				<i class="icon-user icon-white"></i>
				<?php echo $fetch['firstname']." ".$fetch['lastname']; ?>
			</a>
		</li>
	</ul>
</div>

<!-- PROFILE -->
<div id="profile" class="modal hide fade" style="width:700px;">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal">x</button>
		<h3>บัญชีของฉัน</h3>
	</div>
	<div class="modal-body">
		<?php
			$id = (int) $_SESSION['id'];
			$query = $conn->query("SELECT * FROM customer WHERE customerid = '$id'") or die(mysqli_error());
			$fetch = $query->fetch_array();
		?>
		<center>
			<table>
				<tr>
					<td class="profile">ชื่อ-นามสกุล :</td>
					<td class="profile">
						<?php echo $fetch['firstname']." ".$fetch['mi']." ".$fetch['lastname']; ?>
					</td>
				</tr>
				<tr>
					<td class="profile">ที่อยู่ :</td>
					<td class="profile"><?php echo $fetch['address']; ?></td>
				</tr>
				<tr>
					<td class="profile">จังหวัด :</td>
					<td class="profile"><?php echo $fetch['country']; ?></td>
				</tr>
				<tr>
					<td class="profile">รหัสไปรษณีย์ :</td>
					<td class="profile"><?php echo $fetch['zipcode']; ?></td>
				</tr>
				<tr>
					<td class="profile">เบอร์มือถือ :</td>
					<td class="profile"><?php echo $fetch['mobile']; ?></td>
				</tr>
				<tr>
					<td class="profile">เบอร์โทรศัพท์ :</td>
					<td class="profile"><?php echo $fetch['telephone']; ?></td>
				</tr>
				<tr>
					<td class="profile">อีเมล :</td>
					<td class="profile"><?php echo $fetch['email']; ?></td>
				</tr>
			</table>
		</center>
	</div>
	<div class="modal-footer">
		<a href="account.php?id=<?php echo $fetch['customerid']; ?>">
			<input type="button" class="btn btn-success" value="แก้ไขข้อมูลบัญชี">
		</a>
		<button class="btn btn-danger" data-dismiss="modal">ปิด</button>
	</div>
</div>

<br>

<div id="container">
	<div class="nav">
		<ul>
			<li><a href="home.php"><i class="icon-home"></i> หน้าแรก</a></li>
			<li><a href="product1.php"><i class="icon-th-list"></i> สินค้า</a></li>
			<li><a href="aboutus1.php"><i class="icon-bookmark"></i> เกี่ยวกับเรา</a></li>
			<li><a href="contactus1.php"><i class="icon-inbox"></i> ติดต่อเรา</a></li>
			<li><a href="privacy1.php"><i class="icon-info-sign"></i> นโยบายความเป็นส่วนตัว</a></li>
			<li><a href="faqs1.php"><i class="icon-question-sign"></i> คำถามที่พบบ่อย</a></li>
		</ul>
	</div>

	<br>

	<form action="https://www.sandbox.paypal.com/cgi-bin/webscr" method="post">
<?php
$cusid=$_POST['cusid'];
$total=$_POST['total'];
$time=$_POST['time'];
$portal=$_POST['portal'];
$distination=$_POST['distination'];
$transactioncode=$_POST['transactioncode'];

$charge = ($portal=='Delivery') ? 50 : 0;
$charge1 = ($distination=='Outside City') ? 50 : 0;

$grandtotal = $total + $charge + $charge1;
?>

	<input type="hidden" name="cmd" value="_xclick">
	<input type="hidden" name="business" value="mamma__1330248786_biz@yahoo.com">
	<input type="hidden" name="item_name" value="<?php echo $cusid; ?>">
	<input type="hidden" name="item_number" value="<?php echo $transactioncode; ?>">
	<input type="hidden" name="amount" value="<?php echo $grandtotal; ?>">
	<input type="hidden" name="currency_code" value="PHP">

	<div style="margin:0 auto; width:120px;">
		<input type="image" src="images/button.jpg" name="submit"
		alt="ชำระเงินผ่าน PayPal">
	</div>

	</form>
</div>

</body>
</html>
