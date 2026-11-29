<?php
				include_once('../Database/connect.php');
				include_once('session.php');
				include_once("header.php");
				$list=mysqli_query($con,"select * from booking");
				echo "<div class='codes'>
				<div class='container'>
				<h3 class='w3ls-hdg' align='center'>ORDERS</h3>
				<div class='grid_3 grid_5 '><br/>
					<table class='table table-bordered' >
						<thead>
							<tr>
								<th>Id</th>
								<th>User Name</th>
								<th>Email</th>
								<th>Mobile No</th>
								<th>Theme</th>
								<th>Theme Name</th>
								<th>Price</th>
								<th>Event Date</th><th></th>
							</tr>
						</thead>";
						
				while($q = mysqli_fetch_assoc($list))
				{
					echo '<tbody><tr> <td><span class="badge">'.$q['id'].'</span></td><td>'.$q['nm'].'</td><td>'.$q['email'].'</td><td>'.$q['mo'].'</td><td><img src="../images/'.$q['theme'].'" height="150" width="220"></td><td>'.$q['thm_nm'].'</td><td>'.$q['price'].'</td><td>'.$q['date'].'</td><td>';
				?>
				<a href="delete_book.php?id=<?php echo $q['id'];?>" onClick="return  confirm('Do you want to Delete Y/N')"><u>Delete</u></a></td></tr><?php } ?>
				</tbody></table></div></div></div>";
		<?php
				include_once("footer.php");
?>