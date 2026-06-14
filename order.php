<html>
<head>
    <link rel="stylesheet" href="\car_wash\order.css?v=<?php echo time();?>">
</head>
<body>
    <form action="p3.php" method="post">
        <center>
            <div class="container">
                <h1>PLANS</h1>

                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required><br><br>
                
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required><br><br>

                <label for="plan">Select Plan:</label>
                <select id="plan" name="plan" required>
                    <option value="basic">Basic - 4000</option>
                    <option value="standard">Standard - 6000</option>
                    <option value="premium">Premium - 9000</option>
                </select><br><br>
                
                <label for="date">Date:</label>
                <input type="date" id="date" name="date" required><br><br>
                
                <label for="time">Time:</label>
                <input type="time" id="time" name="time" required><br><br>
                
                <input type="submit" value="Submit"><br><br>
            </div>
        </center>
    </form>
</body>
</html>
