<?php
	include("function/session.php");
	include("db/dbconn.php");
	include("function/cash.php");
	include("function/paypal.php");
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
					<?php echo $fetch['firstname']; ?> <?php echo $fetch['lastname']; ?>
				</a>
			</li>
		</ul>
	</div>

	<!-- โปรไฟล์ผู้ใช้ -->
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

		<?php
			if(isset($_GET['id'])){
				$id = $_GET['id'];
				$query = $conn->query("SELECT * FROM product WHERE product_id = '$id'");
				$row = $query->fetch_array();
		?>
		<center>
			<img class="img-polaroid" style="width:400px; height:350px;" src="photo/<?php echo $row['product_image']; ?>">
			<h2 class="text-uppercase bg-primary"><?php echo $row['product_name']; ?></h2>
			<h3>ราคา <?php echo $row['product_price']; ?> บาท</h3>
			<h3>ไซส์: <?php echo $row['product_size']; ?></h3>
			<a href="cart.php?id=<?php echo $id; ?>&action=add">
				<input type="submit" class="btn btn-inverse" value="เพิ่มลงตะกร้า">
			</a>
			<a href="product1.php">
				<button class="btn btn-inverse">ย้อนกลับ</button>
			</a>
		</center>
		<?php } ?>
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

		<div id="develop">
			<h4>ผู้พัฒนา</h4>
			<ul>
				<li>Allen Joshua Nicor</li>
				<li>Ryan Carl Biaquis</li>
			</ul>
		</div>
	</div>
</body>
</html>
