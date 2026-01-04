<?php
$paypal_url='https://www.sandbox.paypal.com/cgi-bin/webscr'; // Test Paypal API URL
$paypal_id='yhannaki@gmail.com'; // Business email ID
?>
<?php
	include("function/session.php");
	include("db/dbconn.php");
?>
<!DOCTYPE html>
<html lang="th">
<head>
	<meta charset="UTF-8">
	<title>bezzhop | ร้านขายรองเท้าออนไลน์</title>
	<link rel="icon" href="img/logo.jpg" />
	<link rel="stylesheet" href="css/style.css">
	<link rel="stylesheet" href="css/bootstrap.css">

	<script src="js/jquery-1.7.2.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
</head>
<body>

<!-- HEADER -->
<div id="header">
	<img src="img/logo.jpg">
	<label>bezzhop</label>

	<?php
		$id = (int) $_SESSION['id'];
		$query = $conn->query("SELECT * FROM customer WHERE customerid = '$id'") or die($conn->error);
		$fetch = $query->fetch_array();
	?>

	<ul>
		<li><a href="function/logout.php"><i class="icon-off icon-white"></i> ออกจากระบบ</a></li>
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
		<button class="close" data-dismiss="modal">×</button>
		<h3>บัญชีของฉัน</h3>
	</div>
	<div class="modal-body">
		<table>
			<tr><td class="profile">ชื่อ :</td><td class="profile"><?php echo $fetch['firstname']." ".$fetch['mi']." ".$fetch['lastname']; ?></td></tr>
			<tr><td class="profile">ที่อยู่ :</td><td class="profile"><?php echo $fetch['address']; ?></td></tr>
			<tr><td class="profile">จังหวัด :</td><td class="profile"><?php echo $fetch['country']; ?></td></tr>
			<tr><td class="profile">รหัสไปรษณีย์ :</td><td class="profile"><?php echo $fetch['zipcode']; ?></td></tr>
			<tr><td class="profile">เบอร์มือถือ :</td><td class="profile"><?php echo $fetch['mobile']; ?></td></tr>
			<tr><td class="profile">โทรศัพท์ :</td><td class="profile"><?php echo $fetch['telephone']; ?></td></tr>
			<tr><td class="profile">อีเมล :</td><td class="profile"><?php echo $fetch['email']; ?></td></tr>
		</table>
	</div>
	<div class="modal-footer">
		<a href="account.php?id=<?php echo $fetch['customerid']; ?>" class="btn btn-success">แก้ไขข้อมูล</a>
		<button class="btn btn-danger" data-dismiss="modal">ปิด</button>
	</div>
</div>

<!-- NAV -->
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

<!-- ORDER SUMMARY -->
<form class="well" style="background:#fff;">
	<label style="font-size:25px;">สรุปรายการสั่งซื้อ</label>
	<table class="table" style="width:50%;">
		<tr>
			<th>จำนวน</th>
			<th>ชื่อสินค้า</th>
			<th>ไซซ์</th>
			<th>ราคา</th>
		</tr>

		<?php
		$t_id = $_GET['tid'];
		$query = $conn->query("SELECT * FROM transaction WHERE transaction_id='$t_id'") or die($conn->error);
		$fetch = $query->fetch_array();

		$amnt = $fetch['amount'];

		$query2 = $conn->query("
			SELECT * FROM transaction_detail 
			LEFT JOIN product ON product.product_id = transaction_detail.product_id 
			WHERE transaction_detail.transaction_id='$t_id'
		") or die($conn->error);

		while($row = $query2->fetch_array()){
			echo "<tr>
					<td>{$row['order_qty']}</td>
					<td>{$row['product_name']}</td>
					<td>{$row['product_size']}</td>
					<td>{$row['product_price']}</td>
				  </tr>";
		}
		?>
	</table>

	<h4>ยอดรวมทั้งหมด : ฿ <?php echo $amnt; ?></h4>
</form>

<!-- PAYPAL -->
<div class="pull-right">
<form action="<?php echo $paypal_url ?>" method="post">
	<input type="hidden" name="business" value="<?php echo $paypal_id; ?>">
	<input type="hidden" name="cmd" value="_xclick">
	<input type="hidden" name="item_name" value="bezzhop Shoes">
	<input type="hidden" name="item_number" value="<?php echo $t_id; ?>">
	<input type="hidden" name="amount" value="<?php echo $amnt; ?>">
	<input type="hidden" name="currency_code" value="THB">
	<input type="hidden" name="cancel_return" value="function/cancel.php">
	<input type="hidden" name="return" value="function/success.php">
	<input type="image"
		src="https://www.sandbox.paypal.com/en_US/i/btn/btn_buynowCC_LG.gif"
		border="0"
		alt="ชำระเงินด้วย PayPal">
</form>
</div>

</div>

<!-- FOOTER -->
<div id="footer">
	<div class="foot">
		<label>ลิขสิทธิ์ ©</label>
		<p>bezzhop 2017</p>
	</div>
</div>

</body>
</html>
