<?php
	include("function/login.php");
	include("function/customer_signup.php");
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
	<ul>
		<li><a href="#signup" data-toggle="modal">สมัครสมาชิก</a></li>
		<li><a href="#login" data-toggle="modal">เข้าสู่ระบบ</a></li>
	</ul>
</div>

<!-- LOGIN -->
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

<!-- SIGNUP -->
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

<br>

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
		<legend><h3>นโยบายความเป็นส่วนตัว</h3></legend>

		<p>
			ร้านขายรองเท้าออนไลน์ให้ความสำคัญกับความเป็นส่วนตัวของผู้ใช้งาน
			ข้อมูลของท่านจะถูกเก็บรักษาอย่างปลอดภัย และใช้เฉพาะในส่วนที่จำเป็นต่อการให้บริการเท่านั้น
		</p>

		<hr>

		<h4>การคุ้มครองข้อมูลผู้ใช้งาน</h4>
		<p>
			เราใช้มาตรการด้านความปลอดภัยหลายระดับเพื่อป้องกันข้อมูลส่วนบุคคล
			ข้อมูลจะถูกเข้าถึงได้เฉพาะเจ้าหน้าที่ที่ได้รับอนุญาตเท่านั้น
			อย่างไรก็ตาม การส่งข้อมูลผ่านอินเทอร์เน็ตมีความเสี่ยง ผู้ใช้งานควรพิจารณาด้วยตนเอง
		</p>

		<hr>

		<h4>การใช้คุกกี้ (Cookies)</h4>
		<p>
			คุกกี้คือไฟล์ข้อมูลขนาดเล็กที่ช่วยจดจำการใช้งานของคุณ
			เพื่อปรับปรุงประสบการณ์การใช้งานเว็บไซต์ เช่น การจดจำชื่อผู้ใช้
		</p>

		<p>
			คุณสามารถปิดการใช้งานคุกกี้ได้จากการตั้งค่าเบราว์เซอร์
			แต่อาจทำให้บางฟังก์ชันของเว็บไซต์ไม่สามารถใช้งานได้
		</p>

		<hr>

		<h4>นโยบายออนไลน์</h4>
		<p>
			นโยบายนี้ใช้กับข้อมูลที่เก็บผ่านเว็บไซต์เท่านั้น
			ไม่ครอบคลุมข้อมูลที่ได้รับจากช่องทางอื่น
		</p>
	</div>
</div>

<br>

<div id="footer">
	<div class="foot">
		<label>ลิขสิทธิ์ ©</label>
		<p>ร้านขายรองเท้าออนไลน์ 2017 พัฒนาโดย Code-Projects</p>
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
