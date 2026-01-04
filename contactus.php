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

	<!-- หน้าต่างเข้าสู่ระบบ -->
	<div id="login" class="modal hide fade" tabindex="-1" role="dialog" aria-hidden="true" style="width:400px;">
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

	<!-- หน้าต่างสมัครสมาชิก -->
	<div id="signup" class="modal hide fade" tabindex="-1" role="dialog" aria-hidden="true" style="width:700px;">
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
				<input type="text" name="zipcode" placeholder="รหัสไปรษณีย์" maxlength="4" required>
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

		<img src="img/contactus.jpg" style="width:1150px; height:250px; border:1px solid #000;">
		<br><br>

		<div id="content">
			<form method="post">
				<table style="position:relative; left:25%;">
					<tr>
						<td style="font-size:20px;">อีเมล:</td>
						<td><input type="email" name="email" placeholder="อีเมล" style="width:400px;"></td>
					</tr>
					<tr>
						<td style="font-size:20px;">ข้อความ:</td>
						<td><textarea name="message" style="width:400px; height:300px;" required></textarea></td>
					</tr>
					<tr>
						<td></td>
						<td>
							<button class="btn btn-info" name="send" style="width:300px;">
								<i class="icon icon-ok icon-white"></i> ส่งข้อความ
							</button>
							&nbsp;
							<a href="index.php">
								<button class="btn btn-danger" style="width:110px;">
									<i class="icon icon-remove icon-white"></i> ยกเลิก
								</button>
							</a>
						</td>
					</tr>
				</table>
			</form>
		</div>

		<?php
			// บันทึกข้อความติดต่อ
			if(isset($_POST['send'])){
				$email = $_POST['email'];
				$message = $_POST['message'];

				$conn->query("INSERT INTO `contact` (email, message) VALUES ('$email', '$message')")
				or die(mysqli_error());
			}
		?>

		<br>
	</div>

	<br>

	<div id="footer">
		<div class="foot">
			<label style="font-size:17px;">ลิขสิทธิ์ &copy;</label>
			<p style="font-size:25px;">
				ร้านขายรองเท้าออนไลน์ จำกัด 2017  
				พัฒนาโดย <a href="https://code-projects.org/">Code-Projects</a>
			</p>
		</div>

		<div id="foot">
			<h4>ลิงก์</h4>
			<ul>
				<a href="#"><li>Facebook</li></a>
				<a href="#"><li>Twitter</li></a>
				<a href="#"><li>Pinterest</li></a>
				<a href="#"><li>Tumblr</li></a>
			</ul>
		</div>
	</div>
</body>
</html>
