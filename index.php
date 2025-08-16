<?php
// Gift ideas array
$giftIdeas = [
    "Birthday" => [
        "low" => ["Personalized Mug", "Photo Frame", "Keychain"],
        "medium" => ["Perfume", "Headphones", "Backpack"],
        "high" => ["Smartwatch", "Tablet", "Designer Handbag"]
    ],
    "Anniversary" => [
        "low" => ["Handmade Card", "Chocolate Box", "Flower Bouquet"],
        "medium" => ["Jewelry", "Dinner Voucher", "Couple T-Shirts"],
        "high" => ["Vacation Trip", "Luxury Watch", "Customized Jewelry"]
    ],
    "Graduation" => [
        "low" => ["Notebook", "Pen Set", "Motivational Book"],
        "medium" => ["Smart Speaker", "Laptop Bag", "Camera"],
        "high" => ["Laptop", "iPad", "Professional Camera"]
    ]
];

// Handle form submission
$result = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $occasion = $_POST["occasion"];
    $budget = $_POST["budget"];
    if (isset($giftIdeas[$occasion][$budget])) {
        $result = $giftIdeas[$occasion][$budget];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Gift Ideas</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f7f7f7; text-align: center; }
        .container { margin: 50px auto; padding: 20px; max-width: 500px; background: #fff; border-radius: 10px; box-shadow: 0 0 10px #ccc; }
        h1 { color: #333; }
        label { display: block; margin: 10px 0 5px; }
        select, button { padding: 10px; width: 100%; margin-bottom: 15px; }
        .results { margin-top: 20px; }
        .idea { background: #e3f2fd; margin: 5px; padding: 10px; border-radius: 5px; }
    </style>
</head>
<body>
<div class="container">
    <h1>🎁 Gift Ideas</h1>
    <form method="POST">
        <label for="occasion">Select Occasion:</label>
        <select name="occasion" required>
            <option value="">-- Choose --</option>
            <option value="Birthday">Birthday</option>
            <option value="Anniversary">Anniversary</option>
            <option value="Graduation">Graduation</option>
        </select>

        <label for="budget">Select Budget:</label>
        <select name="budget" required>
            <option value="">-- Choose --</option>
            <option value="low">Low</option>
            <option value="medium">Medium</option>
            <option value="high">High</option>
        </select>

        <button type="submit">Get Ideas</button>
    </form>

    <?php if (!empty($result)): ?>
        <div class="results">
            <h2>Suggested Gifts:</h2>
            <?php foreach ($result as $idea): ?>
                <div class="idea"><?php echo htmlspecialchars($idea); ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
