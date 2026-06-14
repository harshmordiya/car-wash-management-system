<html>
	<head>
		<title>LOGIN PAGE</title>
		<link rel="stylesheet" href="\car_wash\hl.css?v=<?php echo time();?>">
	</head>
	<center>
	<body>
		<div class="container">
		<form action="p2.php" method="post"><br><br>

		<div class="input">
		<h1>LOGIN PAGE</h1>
			<lable>Email:</lable>
			<input type="email" name="email" required="true"><br><br>
			<lable>Password:</lable>
			<input type="password" name="password"><br><br>
		</div>
		<button type="submit">LOG IN</button>
		<p>Already have an account?<a href="index.php">register</a></p>
	</form>
	<script>
		  document.getElementById('loginForm').addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent default form submission

            // Capture form data
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const errorMessage = document.getElementById('errorMessage');

            // Send data using Fetch API
            fetch('login.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams({
                    email: email,
                    password: password
                })
            })
            .then(response => response.json()) // Parse JSON response
            .then(data => {
                if (data.status === 'success') {
                    // On successful login, redirect to dashboard.php
                    window.location.href = 'admindashbod.php';
                } else {
                    // Display error message if login fails
                    errorMessage.textContent = data.message;
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        });

	</script>
	</body>
</center>
</html>