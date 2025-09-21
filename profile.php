<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "This is a POST request.";
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo "This is a GET request.";
} else {
    echo "Request method: " . $_SERVER['REQUEST_METHOD'];
}

// Get form data safely
$name = htmlspecialchars($_POST['name'] ?? '');
$email = htmlspecialchars($_POST['email'] ?? '');
$gender = htmlspecialchars($_POST['gender'] ?? '');
$country = htmlspecialchars($_POST['country'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Profile</title>
  <link rel="stylesheet" href="style.css"> <!-- reuse same styles -->
</head>
<body>
  <div class="form-container">
    <h2><span class="stars">˖ ࣪ ⊹</span>&nbsp;&nbsp;&nbsp;Profile&nbsp;&nbsp;&nbsp;<span class="stars">⊹ ࣪ ˖</span></h2>

    <form>
      <?php echo "hello";?>
      <div class="full-width-left">
        <label><strong>Name:</strong></label>
        <p><?php echo $name; ?></p>
      </div>

      <div class="full-width-left">
        <label><strong>Email:</strong></label>
        <p><?php echo $email; ?></p>
      </div>

      <div class="full-width-left">
        <label><strong>Gender:</strong></label>
        <p><?php echo $gender; ?></p>
      </div>

      <div class="full-width-left">
        <label><strong>Country:</strong></label>
        <p><?php echo $country; ?></p>
      </div>
    </form>
  </div>
</body>
</html>
