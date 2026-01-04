<?php
	include("function/session.php");
	include("db/dbconn.php");
?>
<!DOCTYPE html>
<html>
<head>
	<title>ร้านขายรองเท้าออนไลน์</title>
	<link rel="icon" href="img/logo.jpg" />
	<link rel = "stylesheet" type = "text/css" href="css/style.css" media="all">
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
				$query = $conn->query ("SELECT * FROM customer WHERE customerid = '$id' ") or die (mysqli_error());
				$fetch = $query->fetch_array ();
			?>

			<ul>
				<li><a href="function/logout.php"><i class="icon-off icon-white"></i>ออกจากระบบ</a></li>
				<li>ยินดีต้อนรับ:&nbsp;&nbsp;&nbsp;
					<a href="#profile" data-toggle="modal">
						<i class="icon-user icon-white"></i>
						<?php echo $fetch['firstname']; ?>&nbsp;<?php echo $fetch['lastname'];?>
					</a>
				</li>
			</ul>
	</div>

	<div id="profile" class="modal hide fade" tabindex="-1" role="dialog" aria-hidden="true" style="width:700px;">
		<div class="modal-header">
			<button type="button" class="close" data-dismiss="modal">x</button>
			<h3>บัญชีของฉัน</h3>
		</div>
		<div class="modal-body">
			<?php
				$id = (int) $_SESSION['id'];
				$query = $conn->query ("SELECT * FROM customer WHERE customerid = '$id' ") or die (mysqli_error());
				$fetch = $query->fetch_array ();
			?>
			<center>
			<form method="post">
				<table>
					<tr>
						<td class="profile">ชื่อ:</td>
						<td class="profile"><?php echo $fetch['firstname'];?> <?php echo $fetch['mi'];?> <?php echo $fetch['lastname'];?></td>
					</tr>
					<tr>
						<td class="profile">ที่อยู่:</td>
						<td class="profile"><?php echo $fetch['address'];?></td>
					</tr>
					<tr>
						<td class="profile">ประเทศ:</td>
						<td class="profile"><?php echo $fetch['country'];?></td>
					</tr>
					<tr>
						<td class="profile">รหัสไปรษณีย์:</td>
						<td class="profile"><?php echo $fetch['zipcode'];?></td>
					</tr>
					<tr>
						<td class="profile">เบอร์มือถือ:</td>
						<td class="profile"><?php echo $fetch['mobile'];?></td>
					</tr>
					<tr>
						<td class="profile">เบอร์โทรศัพท์:</td>
						<td class="profile"><?php echo $fetch['telephone'];?></td>
					</tr>
					<tr>
						<td class="profile">อีเมล:</td>
						<td class="profile"><?php echo $fetch['email'];?></td>
					</tr>
				</table>
			</center>
		</div>
		<div class="modal-footer">
			<a href="account.php?id=<?php echo $fetch['customerid']; ?>">
				<input type="button" class="btn btn-success" value="แก้ไขข้อมูลบัญชี">
			</a>
			<button class="btn btn-danger" data-dismiss="modal">ปิด</button>
		</div>
		</form>
	</div>

<br>
<div id="container">
	<div class="nav">
		<ul>
			<li><a href="home.php"><i class="icon-home"></i>หน้าแรก</a></li>
			<li><a href="product1.php"><i class="icon-th-list"></i>สินค้า</a></li>
			<li><a href="aboutus1.php"><i class="icon-bookmark"></i>เกี่ยวกับเรา</a></li>
			<li><a href="contactus1.php"><i class="icon-inbox"></i>ติดต่อเรา</a></li>
			<li><a href="privacy1.php"><i class="icon-info-sign"></i>นโยบายความเป็นส่วนตัว</a></li>
			<li><a href="faqs1.php"><i class="icon-question-sign"></i>คำถามที่พบบ่อย</a></li>
		</ul>
	</div>

	<br><br>

	<div id="content">
		<legend><h3>นโยบายความเป็นส่วนตัว</h3></legend>

		<p>
			บริษัท ร้านขายรองเท้าออนไลน์ จำกัด ให้ความสำคัญกับความเป็นส่วนตัวของผู้เข้าชมเว็บไซต์
			และดูแลข้อมูลของท่านอย่างรอบคอบ นโยบายความเป็นส่วนตัวนี้อธิบายถึงข้อมูลที่เราเก็บรวบรวม
			วิธีการนำไปใช้งาน และมาตรการในการปกป้องข้อมูลของท่าน
		</p>

		<hr>

		<h4>การปกป้องข้อมูลของผู้เข้าชม</h4>
		<p>
			เพื่อปกป้องข้อมูลที่ท่านให้ไว้ เราได้ใช้มาตรการรักษาความปลอดภัยหลายรูปแบบ
			ข้อมูลส่วนบุคคลของท่านจะถูกจัดเก็บไว้ในระบบที่มีการป้องกัน
			และเข้าถึงได้เฉพาะผู้ที่ได้รับอนุญาตเท่านั้น
			อย่างไรก็ตาม การส่งข้อมูลผ่านอินเทอร์เน็ตอาจมีความเสี่ยง
			ผู้ใช้ควรใช้ความระมัดระวังในการเปิดเผยข้อมูลส่วนตัว
		</p>

		<hr>

		<h4>การใช้คุกกี้ (Cookies)</h4>
		<p>
			คุกกี้คือไฟล์ข้อมูลขนาดเล็กที่เว็บไซต์ส่งไปยังคอมพิวเตอร์ของท่าน
			เพื่อใช้ในการจดจำตัวตนและพฤติกรรมการใช้งาน
			ซึ่งช่วยให้เราปรับปรุงประสบการณ์การใช้งานเว็บไซต์ให้ดียิ่งขึ้น
		</p>
		<p>
			ท่านสามารถตั้งค่าเบราว์เซอร์เพื่อปิดการใช้งานคุกกี้ได้
			อย่างไรก็ตาม การปิดคุกกี้อาจทำให้บางฟังก์ชันของเว็บไซต์ไม่สามารถใช้งานได้
		</p>

		<hr>

		<h4>นโยบายออนไลน์</h4>
		<p>
			นโยบายความเป็นส่วนตัวนี้ใช้กับข้อมูลที่เก็บผ่านเว็บไซต์เท่านั้น
			ไม่รวมถึงข้อมูลที่เก็บจากช่องทางอื่น
			และอยู่ภายใต้กฎหมายและข้อบังคับที่เกี่ยวข้อง
		</p>
	</div>
</div>

<br>
<div id="footer">
	<div class="foot">
		<label style="font-size:17px;">ลิขสิทธิ์ ©</label>
		<p style="font-size:25px;">ร้านขายรองเท้าออนไลน์ 2017</p>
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
