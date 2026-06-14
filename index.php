<html>
<head>
<link rel="stylesheet" href="\car_wash\register.css?v=<?php echo time();?>">

</head>
<body>
<form action="p1.php" method="post">
<center>

    <div class="container">
    <h1>REGISTRATION PAGE</h1>
        <lable>Name:</lable>
        <input type="text" name="name"  required></input><br><br>
        <lable>email:</lable>
        <input type="email" name="email"  required></input><br><br>
        <lable>Mobile_no:</lable>
        <input type="Mobile_no" name="Mobile_no"  required></input><br><br>
        <lable>password:</lable>
        <input type="password" name="password"  required></input><br><br>
        <lable>re_password:</lable>
        <input type="re_password" name="re_password" required></input><br><br>
        <input type="submit">
        <p>Already have an account?<a href="login.php">Login here</a></p>
    </div>

</center>

</body>
</html>