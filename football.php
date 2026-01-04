<?php
	include("function/login.php");
	include("function/customer_signup.php");
?>
<!DOCTYPE html>
<html>
<head>
	<title>ร้านขายรองเท้าออนไลน์</title>
	<link rel="icon" href="img/logo.jpg" />
	<link rel="stylesheet" type="text/css" href="css/style.css" media="all">
	<link rel="stylesheet" type="text/css" href="css/bootstrap.css">
	<script src="js/jquery-1.7.2.min.js"></script>
	<script src="js/bootstrap.js"></script>
	<script src="js/bootstrap.min.js"></script>
</head>
<body>
	<div id="header">
		<img src="img/logo.jpg">
		<label>ร้านขายรองเท้าออนไลน์</label>
		<ul>
			<li><a href="#signup" data-toggle="modal">สมัครสมาชิก</a></li>
			<li><a href="#login" data-toggle="modal">เข้าสู่ระบบ</a></li>
		</ul>
	</div>

	<!-- เข้าสู่ระบบ -->
	<div id="login" class="modal hide fade" style="width:400px;">
		<div class="modal-header">
			<button type="button" class="close" data-dismiss="modal">x</button>
			<h3>เข้าสู่ระบบ</h3>
		</div>
		<div class="modal-body">
			<form method="post">
				<center>
					<input type="email" name="email" placeholder="อีเมล" style="width:250px;">
					<input type="password" name="password" placeholder="รหัสผ่าน" style="width:250px;">
				</center>
		</div>
		<div class="modal-footer">
			<input class="btn btn-primary" type="submit" name="login" value="เข้าสู่ระบบ">
			<button class="btn btn-danger" data-dismiss="modal">ปิด</button>
			</form>
		</div>
	</div>

	<!-- แจ้งเตือนให้ล็อกอินก่อนซื้อ -->
	<div id="login1" class="modal hide fade" style="width:400px;">
		<div class="modal-header">
			<button type="button" class="close" data-dismiss="modal">x</button>
			<h3>กรุณาเข้าสู่ระบบก่อนทำการสั่งซื้อ</h3>
		</div>
		<div class="modal-body">
			<form method="post">
				<center>
					<input type="email" name="email" placeholder="อีเมล" style="width:250px;">
					<input type="password" name="password" placeholder="รหัสผ่าน" style="width:250px;">
				</center>
		</div>
		<div class="modal-footer">
			<p style="float:left;">ยังไม่มีบัญชี? <a href="#signup" data-toggle="modal">สมัครสมาชิก</a></p>
			<input class="btn btn-primary" type="submit" name="login" value="เข้าสู่ระบบ">
			<button class="btn btn-danger" data-dismiss="modal">ปิด</button>
			</form>
		</div>
	</div>

	<!-- สมัครสมาชิก -->
	<div id="signup" class="modal hide fade" style="width:700px;">
		<div class="modal-header">
			<button type="button" class="close" data-dismiss="modal">x</button>
			<h3>สมัครสมาชิก</h3>
		</div>
		<div class="modal-body">
			<center>
			<form method="post">
				<input type="text" name="firstname" placeholder="ชื่อ" required>
				<input type="text" name="mi" placeholder="อักษรย่อชื่อกลาง" maxlength="1" required>
				<input type="text" name="lastname" placeholder="นามสกุล" required>
				<input type="text" name="address" placeholder="ที่อยู่" style="width:430px;" required>
				<input type="text" name="country" placeholder="จังหวัด" required>
				<input type="text" name="zipcode" placeholder="รหัสไปรษณีย์" maxlength="5" required>
				<input type="text" name="mobile" placeholder="เบอร์มือถือ" maxlength="11">
				<input type="text" name="telephone" placeholder="เบอร์โทรศัพท์บ้าน" maxlength="8">
				<input type="email" name="email" placeholder="อีเมล" required>
				<input type="password" name="password" placeholder="รหัสผ่าน" required>
			</center>
		</div>
		<div class="modal-footer">
			<input type="submit" class="btn btn-primary" name="signup" value="สมัครสมาชิก">
			<button class="btn btn-danger" data-dismiss="modal">ปิด</button>
		</div>
		</form>
	</div>

	<div id="container">

		<!-- เมนูหลัก -->
		<div class="nav">
			<ul>
				<li><a href="index.php"><i class="icon-home"></i> หน้าแรก</a></li>
				<li><a href="product.php"><i class="icon-th-list"></i> สินค้า</a></li>
				<li><a href="aboutus.php"><i class="icon-bookmark"></i> เกี่ยวกับเรา</a></li>
				<li><a href="contactus.php"><i class="icon-inbox"></i> ติดต่อเรา</a></li>
				<li><a href="privacy.php"><i class="icon-info-sign"></i> นโยบายความเป็นส่วนตัว</a></li>
				<li><a href="faqs.php"><i class="icon-question-sign"></i> คำถามที่พบบ่อย</a></li>
			</ul>
		</div>

		<!-- หมวดสินค้า -->
		<div class="nav1">
			<ul>
				<li><a href="product.php">บาสเกตบอล</a></li>
				<li>|</li>
				<li><a href="football.php" class="active" style="color:#111;">ฟุตบอล</a></li>
				<li>|</li>
				<li><a href="running.php">วิ่ง</a></li>
			</ul>
		</div>

		<div id="content">
			<div id="product">

				<?php
				$query = $conn->query("SELECT * FROM product WHERE category='football' ORDER BY product_id DESC");

				while ($fetch = $query->fetch_array()) {

					$pid = $fetch['product_id'];
					$query1 = $conn->query("SELECT * FROM stock WHERE product_id='$pid'");
					$rows = $query1->fetch_array();

					if ($rows['qty'] > 5) {
						echo "<div class='float'><center>";
						echo "<a href='details.php?id=".$fetch['product_id']."'>
								<img class='img-polaroid' src='photo/".$fetch['product_image']."' height='300' width='300'>
							  </a>";
						echo "<br>".$fetch['product_name'];
						echo "<br>฿ ".$fetch['product_price'];
						echo "<br><b>ไซส์ :</b> ".$fetch['product_size'];
						echo "</center></div>";
					}
				}
				?>
			</div>
		</div>
	</div>

	<div id="footer">
		<div class="foot">
			<p>© ร้านขายรองเท้าออนไลน์ 2017</p>
		</div>
	</div>
</body>
</html>
