<?php
	include("function/session.php");
	include("db/dbconn.php");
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
				ยินดีต้อนรับ:&nbsp;
				<a href="#profile" data-toggle="modal">
					<i class="icon-user icon-white"></i>
					<?php echo $fetch['firstname']; ?>&nbsp;<?php echo $fetch['lastname']; ?>
				</a>
			</li>
		</ul>
	</div>

	<!-- หน้าข้อมูลบัญชี -->
	<div id="profile" class="modal hide fade" tabindex="-1" role="dialog" aria-hidden="true" style="width:700px;">
		<div class="modal-header">
			<button type="button" class="close" data-dismiss="modal">x</button>
			<h3>บัญชีของฉัน</h3>
		</div>
		<div class="modal-body">
			<table align="center">
				<tr>
					<td class="profile">ชื่อ:</td>
					<td class="profile"><?php echo $fetch['firstname']." ".$fetch['mi']." ".$fetch['lastname']; ?></td>
				</tr>
				<tr>
					<td class="profile">ที่อยู่:</td>
					<td class="profile"><?php echo $fetch['address']; ?></td>
				</tr>
				<tr>
					<td class="profile">ประเทศ:</td>
					<td class="profile"><?php echo $fetch['country']; ?></td>
				</tr>
				<tr>
					<td class="profile">รหัสไปรษณีย์:</td>
					<td class="profile"><?php echo $fetch['zipcode']; ?></td>
				</tr>
				<tr>
					<td class="profile">เบอร์มือถือ:</td>
					<td class="profile"><?php echo $fetch['mobile']; ?></td>
				</tr>
				<tr>
					<td class="profile">โทรศัพท์:</td>
					<td class="profile"><?php echo $fetch['telephone']; ?></td>
				</tr>
				<tr>
					<td class="profile">อีเมล:</td>
					<td class="profile"><?php echo $fetch['email']; ?></td>
				</tr>
			</table>
		</div>
		<div class="modal-footer">
			<a href="account.php?id=<?php echo $fetch['customerid']; ?>">
				<input type="button" class="btn btn-success" value="แก้ไขบัญชี">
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

		<img src="img/contactus.jpg" style="width:1150px; height:250px; border:1px solid #000;">
		<br><br>

		<div id="content">
			<form method="post">
				<table style="position:relative; left:25%;">
					<tr>
						<td style="font-size:20px;">อีเมล:</td>
						<td>
							<input type="email" name="email" value="<?php echo $fetch['email']; ?>" style="width:400px;" disabled>
						</td>
					</tr>
					<tr>
						<td style="font-size:20px;">ข้อความ:</td>
						<td>
							<textarea name="message" style="width:400px; height:300px;" required></textarea>
						</td>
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
			if(isset($_POST['send'])){
				$email = $fetch['email'];
				$message = $_POST['message'];
				$conn->query("INSERT INTO contact (email, message) VALUES ('$email', '$message')") or die(mysqli_error());
			}
		?>
	</div>

	<div id="footer">
		<div class="foot">
			<label>ลิขสิทธิ์ ©</label>
			<p>Online Shoe Store Inc. 2017 พัฒนาโดย <a href="https://code-projects.org/">Code-Projects</a></p>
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
