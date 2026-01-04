<?php
	include("function/session.php");
	include("db/dbconn.php");

	$id = (int) $_SESSION['id'];
	$query = $conn->query("SELECT * FROM customer WHERE customerid = '$id'") or die(mysqli_error());
	$fetch = $query->fetch_array();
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

<!-- ข้อมูลผู้ใช้ -->
<div id="profile" class="modal hide fade" style="width:700px;">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal">x</button>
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

	<div id="content">
		<legend>คำถามที่พบบ่อย (FAQ)</legend>

		<h4>มีบริการจัดส่งหรือไม่?</h4>
		<p style="text-indent:60px;">
			มีบริการจัดส่งสินค้าผ่านบริษัทขนส่ง LBC และ 2GO เท่านั้น
		</p>
		<hr>

		<h4>มีบริการส่งด่วนหรือไม่?</h4>
		<p style="text-indent:60px;">
			ไม่มีบริการส่งด่วน ทางร้านให้บริการจัดส่งปกติเท่านั้น
		</p>
		<hr>

		<h4>จะได้รับสินค้าเมื่อไหร่?</h4>
		<p style="text-indent:60px;">
			พื้นที่ใกล้เคียงใช้เวลาประมาณ 2–3 วัน และต่างจังหวัดใช้เวลาประมาณ 4–6 วัน
		</p>
		<hr>

		<h4>ชำระเงินอย่างไร?</h4>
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
