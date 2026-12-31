<?php
require 'connect.php';

// CREATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare(
        'INSERT INTO exam_festivals (festivalname, festivalID) VALUES (:festival_name, :festivalID)'
    );
    $stmt->execute([
        'festival_name'     => $_POST['festival_name'],
        'festivalID' => $_POST['festivalID'],
    ]);
    header('Location: index.php');
    exit;
}

$festivals = $pdo->query('SELECT * FROM exam_cities')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add city</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>ADD CITY</h1>

<form method="post">
    <input type="text" name="name" required>
    <select name="courseID" required>
        <?php foreach ($cities as $city): ?>
            <option value="<?= (int) $course['festivalID'] ?>">
                <?= htmlspecialchars($course['festivalname']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Add</button>
</form>

<p><a href="index.php">Back</a></p>

</body>
</html>	