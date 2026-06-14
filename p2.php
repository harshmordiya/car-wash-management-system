<?php
session_start();
$con=mysqli_connect("localhost","root","","harsh_mordiya");
if(!$con)
{
  echo 'not connected';
}
$email=$_POST['email'];
$password=$_POST['password'];
$sql="select * from car_wash where email='$email' and password='$password'";
$res=mysqli_query($con,$sql);

$_SESSION['email']=$_POST['email'];
if($res->num_rows > 0){
	while($row = $res->fetch_assoc()) {
		$tname=$row['email'];
		$tpassword=$row['password'];
		if($email==$tname && $password==$tpassword)
		{
			echo '<script>
			alert("login successfully");
			window.location="home.php"
			</script>';
		}
	}
}else{
	echo '<script>
	alert("no");
	window.location="login.php"
	</script>';
}
?>