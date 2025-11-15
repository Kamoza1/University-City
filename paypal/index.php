<?php
session_start();
require_once('../includes/config.inc.php');

// Validate session and check if National ID is set
if (!isset($_SESSION['National_id'])) {
    die("Unauthorized access");
}

$national_id = $_SESSION['National_id'];

// Fetch student details based on National ID
$stmt = $conn->prepare("SELECT * FROM students WHERE National_id = ?");
$stmt->bind_param("s", $national_id);
$stmt->execute();
$result = $stmt->get_result();

if ($_SESSION['status'] == 'approved') {
    $price_with_food = 500.00;
    $price_without_food = 350.00;
}

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بوابة الدفع</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="wrapper">
        <h1>بوابة الدفع</h1>
        <?php while ($row = $result->fetch_assoc()): ?>
        <div class="col__box">
            <h5>الطالب: <?php echo htmlspecialchars($row['first_name']); ?></h5>
            <h5>الرقم القومي: <?php echo htmlspecialchars($row['National_id']); ?></h5>
            <h2>أسعار السكن الجامعي:</h2>
            <ul>
                <li>السعر مع الطعام: <?php echo htmlspecialchars($price_with_food); ?> جنيه مصري</li>
                <li>السعر بدون طعام: <?php echo htmlspecialchars($price_without_food); ?> جنيه مصري</li>
            </ul>
            <form class="paypal" action="request.php" method="post" id="paypal_form">
                <input type="hidden" name="National_id" value="<?php echo htmlspecialchars($row['National_id']); ?>">
                <input type="hidden" name="currency_code" value="USD">
                <input type="hidden" name="first_name" value="<?php echo htmlspecialchars($row['first_name']); ?>">
                <input type="submit" name="submit" value="ادفع الآن" class="btn__default">
                <button class="btn__default" href ="../query.php">  العوده</button>
            </form>
        </div>
        <?php endwhile; ?>
    </div>
</body>
</html>