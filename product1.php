<?php
	include("function/session.php");
	include("db/dbconn.php");
?>
<!DOCTYPE html>
<html>
<head>
	<title>bezzhop | ร้านรองเท้าออนไลน์</title>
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
		<label>bezzhop</label>

			<?php
				$id = (int) $_SESSION['id'];
				$query = $conn->query("SELECT * FROM customer WHERE customerid = '$id'") or die (mysqli_error());
				$fetch = $query->fetch_array();
			?>

			<ul>
				<li><a href="function/logout.php"><i class="icon-off icon-white"></i>ออกจากระบบ</a></li>
				<li>
					ยินดีต้อนรับ:&nbsp;
					<a href="#profile" data-toggle="modal">
						<i class="icon-user icon-white"></i>
						<?php echo $fetch['firstname']; ?>&nbsp;<?php echo $fetch['lastname']; ?>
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
				$query = $conn->query("SELECT * FROM customer WHERE customerid = '$id'") or die (mysqli_error());
				$fetch = $query->fetch_array();
			?>
			<center>
			<form method="post">
				<table>
					<tr>
						<td class="profile">ชื่อ:</td>
						<td class="profile"><?php echo $fetch['firstname']." ".$fetch['mi']." ".$fetch['lastname']; ?></td>
					</tr>
					<tr>
						<td class="profile">ที่อยู่:</td>
						<td class="profile"><?php echo $fetch['address']; ?></td>
					</tr>
					<tr>
						<td class="profile">จังหวัด:</td>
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
						<td class="profile">เบอร์โทรศัพท์:</td>
						<td class="profile"><?php echo $fetch['telephone']; ?></td>
					</tr>
					<tr>
						<td class="profile">อีเมล:</td>
						<td class="profile"><?php echo $fetch['email']; ?></td>
					</tr>
				</table>
			</center>
		</div>
		<div class="modal-footer">
			<a href="account.php?id=<?php echo $fetch['customerid']; ?>">
				<input type="button" class="btn btn-success" value="แก้ไขข้อมูล">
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

	<div class="nav1">
		<ul>
			<li><a href="product1.php" class="active" style="color:#111;">บาสเกตบอล</a></li>
			<li>|</li>
			<li><a href="football1.php">ฟุตบอล</a></li>
			<li>|</li>
			<li><a href="running1.php">วิ่ง</a></li>
		</ul>
		<?php
			echo "<a href='cart.php?id=".$id."&action=view'>
					<button class='btn btn-inverse' style='right:1%; position:fixed; top:10%;'>
						<i class='icon-shopping-cart icon-white'></i> ดูตะกร้าสินค้า
					</button>
				  </a>";
		?>
	</div>

	<div id="content">
		<br><br>
		<div id="product">
			<form method="post">
			<?php
				include ('function/addcart.php');
				$query = $conn->query("SELECT * FROM product WHERE category='basketball' ORDER BY product_id DESC") or die (mysqli_error());

				while($fetch = $query->fetch_array()){
					$pid = $fetch['product_id'];
					$query1 = $conn->query("SELECT * FROM stock WHERE product_id = '$pid'") or die (mysqli_error());
					$rows = $query1->fetch_array();
					$qty = $rows['qty'];

					if($qty > 5){
						echo "<div class='float'>";
						echo "<center>";
						echo "<a href='details.php?id=".$fetch['product_id']."'>
								<img class='img-polaroid' src='photo/".$fetch['product_image']."' height='300px' width='300px'>
							  </a>";
						echo $fetch['product_name']."<br>";
						echo "ราคา ".$fetch['product_price']." บาท<br>";
						echo "<h3 class='text-info' style='position:absolute; margin-top:-90px; text-indent:15px;'>
								ไซส์: ".$fetch['product_size']."
							  </h3>";
						echo "</center>";
						echo "</div>";
					}
				}
			?>
			</form>
		</div>
	</div>
</div>

<br>
<div id="footer">
	<div class="foot">
		<label style="font-size:17px;">ลิขสิทธิ์ ©</label>
		<p style="font-size:25px;">bezzhop 2025 | ร้านรองเท้าออนไลน์</p>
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
