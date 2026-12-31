<?php
require 'connect.php'

?>
<!DOCTYPE HTML>  
<html>
<head>
</head>
<body>  

<?php
$name = $email = $gender = $comment = $website = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = trim($_POST["name"]);
  $email = trim($_POST["email"]);
  $website = trim($_POST["website"]);
  $gender = trim($_POST["gender"] ?? "");
}

?>

<h2>Festivals</h2>
<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">  
  Festival_name: <input type="text" name="name">
  <br><br>
  Days: <input type="text" name="email">
  <br><br>
  City_id: <input type="text" name="website">
  <br><br>
  <input type="submit" name="submit" value="Submit">  
</form>
</body>
</html>