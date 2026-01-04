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
				ยินดีต้อนรับ:&nbsp;&nbsp;&nbsp;
				<a href="#profile" data-toggle="modal">
					<i class="icon-user icon-white"></i>
					<?php echo $fetch['firstname']; ?>&nbsp;<?php echo $fetch['lastname']; ?>
				</a>
			</li>
		</ul>
	</div>

	<div id="profile" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="width:700px;">
		<div class="modal-header">
			<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
			<h3 id="myModalLabel">บัญชีของฉัน</h3>
		</div>
		<div class="modal-body">
			<?php
				$id = (int) $_SESSION['id'];
				$query = $conn->query("SELECT * FROM customer WHERE customerid = '$id'") or die(mysqli_error());
				$fetch = $query->fetch_array();
			?>
			<center>
				<form method="post">
					<table>
						<tr>
							<td class="profile">ชื่อ-นามสกุล :</td>
							<td class="profile">
								<?php echo $fetch['firstname']; ?>&nbsp;
								<?php echo $fetch['mi']; ?>&nbsp;
								<?php echo $fetch['lastname']; ?>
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
				</form>
			</center>
		</div>
		<div class="modal-footer">
			<a href="account.php?id=<?php echo $fetch['customerid']; ?>">
				<input type="button" class="btn btn-success" name="edit" value="แก้ไขบัญชี">
			</a>
			<button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">ปิด</button>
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
		</div>
		<br>
	</div>

	<br>

	<div id="footer">
		<div class="foot">
			<label style="font-size:17px;"> ลิขสิทธิ์ &copy; </label>
			<p style="font-size:25px;">
				Online Shoe Store Inc. 2017 พัฒนาโดย
				<a href="https://code-projects.org/">Code-Projects</a>
			</p>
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
