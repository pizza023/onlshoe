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
	<script src="js/bootstrap.js"></script>
	<script src="js/jquery-1.7.2.min.js"></script>
	<script src="js/carousel.js"></script>
	<script src="js/button.js"></script>
	<script src="js/dropdown.js"></script>
	<script src="js/tab.js"></script>
	<script src="js/tooltip.js"></script>
	<script src="js/popover.js"></script>
	<script src="js/collapse.js"></script>
	<script src="js/modal.js"></script>
	<script src="js/scrollspy.js"></script>
	<script src="js/alert.js"></script>
	<script src="js/transition.js"></script>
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

	<!-- Modal เข้าสู่ระบบ -->
	<div id="login" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="width:400px;">
		<div class="modal-header">
			<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
			<h3 id="myModalLabel">เข้าสู่ระบบ</h3>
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
			<button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">ปิด</button>
			</form>
		</div>
	</div>

	<!-- Modal สมัครสมาชิก -->
	<div id="signup" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="width:700px;">
		<div class="modal-header">
			<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
			<h3 id="myModalLabel">สมัครสมาชิก</h3>
		</div>
		<div class="modal-body">
			<center>
			<form method="post">
				<input type="text" name="firstname" placeholder="ชื่อ" required>
				<input type="text" name="mi" placeholder="ชื่อกลาง (อักษรตัวเดียว)" maxlength="1" required>
				<input type="text" name="lastname" placeholder="นามสกุล" required>
				<input type="text" name="address" placeholder="ที่อยู่" style="width:430px;" required>
				<input type="text" name="country" placeholder="จังหวัด" required>
				<input type="text" name="zipcode" placeholder="รหัสไปรษณีย์" required maxlength="4">
				<input type="text" name="mobile" placeholder="เบอร์มือถือ" maxlength="11">
				<input type="text" name="telephone" placeholder="เบอร์โทรศัพท์" maxlength="8">
				<input type="email" name="email" placeholder="อีเมล" required>
				<input type="password" name="password" placeholder="รหัสผ่าน" required>
		</div>
		<div class="modal-footer">
			<input type="submit" class="btn btn-primary" name="signup" value="สมัครสมาชิก">
			<button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">ปิด</button>
			</form>
		</div>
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

		<img src="img/about1.jpg" style="width:1150px; height:250px; border:1px solid #000;">
		<br><br>

		<legend>เกี่ยวกับเรา</legend>
		<div id="content">
			<legend><h3>พันธกิจ</h3></legend>
			<h4 style="text-indent:60px;">
				เพื่อจัดหารองเท้าคุณภาพสูงที่เหมาะกับสไตล์ของนักกีฬา และก้าวขึ้นเป็นหนึ่งในผู้นำด้านรองเท้ากีฬาในประเทศ
			</h4>
			<br>
			<legend><h3>วิสัยทัศน์</h3></legend>
			<h4 style="text-indent:60px;">
				ร้านขายรองเท้าออนไลน์ ที่สร้างแรงบันดาลใจ กระตุ้นพลัง และมอบความมุ่งมั่นให้กับผู้ที่รักในกีฬา
			</h4>
			<br>
		</div>
		<br>
	</div>

	<br>
	<div id="footer">
		<div class="foot">
			<label style="font-size:17px;"> ลิขสิทธิ์ &copy; </label>
			<p style="font-size:25px;">ร้านขายรองเท้าออนไลน์ 2017 พัฒนาโดย <a href="https://code-projects.org/">Code-Projects</a></p>
		</div>

		<div id="foot">
			<h4>ลิงก์</h4>
			<ul>
				<a href="http://www.facebook.com/OnlineShoeStore"><li>Facebook</li></a>
				<a href="http://www.twitter.com/OnlineShoeStore"><li>Twitter</li></a>
				<a href="http://www.pinterest.com/OnlineShoeStore"><li>Pinterest</li></a>
				<a href="http://www.tumblr.com/OnlineShoeStore"><li>Tumblr</li></a>
			</ul>
		</div>
	</div>
</body>
</html>
