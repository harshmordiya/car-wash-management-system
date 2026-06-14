<?php

$servicePlans = [
    'basic' => [
        'name' => 'Basic Plan',
        'services' => ['Car Wash', 'Oil Change', 'Tire Rotation', 'Brake Inspection'],
        'price' => 4000
    ],
    'standard' => [
        'name' => 'Standard Plan',
        'services' => ['Car Wash', 'Oil Change', 'Tire Rotation', 'Brake Inspection', 'Battery Check'],
        'price' => 6000
    ],
    'premium' => [
        'name' => 'Premium Plan',
        'services' => ['Oil Change', 'Tire Rotation', 'Brake Inspection', 'Battery Check', 'Car Wash', 'Interior Cleaning'],
        'price' => 9000
    ]
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selectedPlanKey = $_POST['plan'] ?? '';
    $selectedPlan = $servicePlans[$selectedPlanKey] ?? null;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Service Plans</title>
    <link rel="stylesheet" href="sv.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="container">
        <h1 class="main-heading">Select a Car Service Plan</h1>

        <div class="form-container">
            <form method="POST">
                <h3 class="form-heading">Choose your plan:</h3>
                <label class="radio-option">
                    <input type="radio" name="plan" value="basic" required> Basic Plan (₹4000)
                </label><br>
                <label class="radio-option">
                    <input type="radio" name="plan" value="standard"> Standard Plan (₹6000)
                </label><br>
                <label class="radio-option">
                    <input type="radio" name="plan" value="premium"> Premium Plan (₹9000)
                </label><br><br>

                <input type="submit" class="btn-submit" value="Select Plan">
            </form>
        </div>

        <?php if (isset($selectedPlan)): ?>
            <div class="selected-plan">
                <h2>Selected Plan: <?php echo htmlspecialchars($selectedPlan['name']); ?></h2>
                <h3>Included Services:</h3>
                <ul>
                    <?php foreach ($selectedPlan['services'] as $service): ?>
                        <li><?php echo htmlspecialchars($service); ?></li>
                    <?php endforeach; ?>
                </ul>
                <h3>Total Cost: ₹<?php echo number_format($selectedPlan['price'], 2); ?></h3>

                <form method="POST" action="order.php">
                    <input type="hidden" name="planName" value="<?php echo htmlspecialchars($selectedPlan['name']); ?>">
                    <input type="hidden" name="planPrice" value="<?php echo htmlspecialchars($selectedPlan['price']); ?>">
                    <input type="submit" class="btn-buy" value="Buy Now">
                </form>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
