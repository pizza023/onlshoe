<?php
	include("function/login.php");
	include("function/customer_signup.php");
?>
<!DOCTYPE html>
<html>
<head>
	<title>ร้านรองเท้าออนไลน์</title>
	<link rel="icon" href="img/logo.jpg" />
	<link rel="stylesheet" type="text/css" href="css/style.css" media="all">
	<link rel="stylesheet" type="text/css" href="css/bootstrap.css">
	<script src="js/jquery-1.7.2.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
</head>
<body>

<div id="header">
	<img src="img/logo.jpg">
	<label>ร้านรองเท้าออนไลน์</label>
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

<!-- สมัครสมาชิก -->
<div id="signup" class="modal hide fade" style="width:700px;">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal">x</button>
		<h3>สมัครสมาชิก</h3>
	</div>
	<div class="modal-body">
		<form method="post">
			<center>
				<input type="text" name="firstname" placeholder="ชื่อจริง" required>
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

	<div id="content">
		<legend>คำถามที่พบบ่อย (FAQ)</legend>

		<h4>มีบริการจัดส่งหรือไม่?</h4>
		<p style="text-indent:60px;">
			มีบริการจัดส่งสินค้าผ่านบริษัทขนส่ง LBC และ 2GO เท่านั้น
		</p>
		<hr>

		<h4>มีบริการจัดส่งถึงบ้านหรือไม่?</h4>
		<p style="text-indent:60px;">
			ไม่มีบริการจัดส่งถึงบ้าน ทางร้านให้บริการจัดส่งผ่านบริษัทขนส่งเท่านั้น
		</p>
		<hr>

		<h4>จะได้รับสินค้าเมื่อไหร่?</h4>
		<p style="text-indent:60px;">
			พื้นที่ใกล้เคียงใช้เวลาประมาณ 2–3 วัน และต่างจังหวัดใช้เวลาประมาณ 4–6 วัน
		</p>
		<hr>

		<h4>สามารถชำระเงินได้อย่างไร?</h4>
		<p style="text-indent:60px;">
			ชำระเงินผ่านระบบ PayPal เท่านั้น
		</p>
	</div>
</div>

<div id="footer">
	<div class="foot">
		<label>ลิขสิทธิ์ ©</label>
		<p>Online Shoe Store Inc. 2017</p>
	</div>

	<div id="foot">
		<h4>ลิงก์</h4>
		<ul>
			<li>Facebook</li>
			<li>Twitter</li>
			<li>Pinterest</li>
			<li>Tumblr</li>
		</ul>
	</div>
</div>

</body>
</html>
