<?php
	include("function/session.php");
	include("db/dbconn.php");
?>
<!DOCTYPE html>
<html lang="th">
<head>
	<meta charset="utf-8">
	<title>bezzhop | ร้านรองเท้าออนไลน์</title>
	<link rel="stylesheet" type="text/css" href="css/style.css" media="all">
	<link rel="stylesheet" type="text/css" href="css/bootstrap.css">
	<script src="js/jquery-1.7.2.min.js"></script>
	<script src="js/bootstrap.js"></script>
</head>
<body>
	<div id="header">
		<img src="img/logo.jpg">
		<label>bezzhop</label>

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

	<!-- โปรไฟล์ -->
	<div id="profile" class="modal hide fade" tabindex="-1" role="dialog" style="width:700px;">
		<div class="modal-header">
			<button type="button" class="close" data-dismiss="modal">x</button>
			<h3>บัญชีของฉัน</h3>
		</div>
		<div class="modal-body">
			<table>
				<tr><td class="profile">ชื่อ :</td><td class="profile"><?php echo $fetch['firstname']." ".$fetch['lastname']; ?></td></tr>
				<tr><td class="profile">ที่อยู่ :</td><td class="profile"><?php echo $fetch['address']; ?></td></tr>
				<tr><td class="profile">ประเทศ :</td><td class="profile"><?php echo $fetch['country']; ?></td></tr>
				<tr><td class="profile">รหัสไปรษณีย์ :</td><td class="profile"><?php echo $fetch['zipcode']; ?></td></tr>
				<tr><td class="profile">เบอร์มือถือ :</td><td class="profile"><?php echo $fetch['mobile']; ?></td></tr>
				<tr><td class="profile">โทรศัพท์ :</td><td class="profile"><?php echo $fetch['telephone']; ?></td></tr>
				<tr><td class="profile">อีเมล :</td><td class="profile"><?php echo $fetch['email']; ?></td></tr>
			</table>
		</div>
		<div class="modal-footer">
			<a href="account.php?id=<?php echo $fetch['customerid']; ?>">
				<input type="button" class="btn btn-success" value="แก้ไขข้อมูล">
			</a>
			<button class="btn btn-danger" data-dismiss="modal">ปิด</button>
		</div>
	</div>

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

		<div class="nav1">
			<ul>
				<li><a href="product1.php">บาสเกตบอล</a></li>
				<li>|</li>
				<li><a href="football1.php">ฟุตบอล</a></li>
				<li>|</li>
				<li><a href="running1.php" class="active" style="color:#111;">วิ่ง</a></li>
			</ul>
			<a href="cart.php">
				<button class="btn btn-inverse" style="right:1%; position:fixed; top:10%;">
					<i class="icon-shopping-cart icon-white"></i> ตะกร้าสินค้า
				</button>
			</a>
		</div>

		<div id="content">
			<div id="product">
				<?php
					$query = $conn->query("SELECT * FROM product WHERE category='running' ORDER BY product_id DESC")
					or die(mysqli_error());

					while($fetch = $query->fetch_array()){
						$pid = $fetch['product_id'];
						$q = $conn->query("SELECT * FROM stock WHERE product_id='$pid'");
						$row = $q->fetch_array();

						if($row['qty'] > 5){
							echo "<div class='float'><center>";
							echo "<a href='details.php?id=".$pid."'>
									<img class='img-polaroid' src='photo/".$fetch['product_image']."' width='300' height='300'>
								  </a>";
							echo "<br>".$fetch['product_name'];
							echo "<br>ราคา ".$fetch['product_price']." บาท";
							echo "<h3 class='text-info'>ไซส์ : ".$fetch['product_size']."</h3>";
							echo "</center></div>";
						}
					}
				?>
			</div>
		</div>
	</div>

	<div id="footer">
		<div class="foot">
			<p style="font-size:22px;">© bezzhop 2025 | ร้านรองเท้าออนไลน์</p>
		</div>
	</div>
</body>
</html>
