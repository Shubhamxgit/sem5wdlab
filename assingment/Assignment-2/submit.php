<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

function escape($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function getField($name) {
    if (isset($_POST[$name]) && is_string($_POST[$name])) {
        return trim($_POST[$name]);
    }
    return '';
}

$name = getField('full_name');
$email = getField('email');
$rollNumber = getField('roll_no');
$semester = getField('semester');
$workshopCode = getField('workshop');
$reason = getField('reason');

$workshops = [
    'web' => 'Web Development',
    'python' => 'Python Basics',
    'cloud' => 'Cloud Computing'
];

$errors = [];

if ($name === '') {
    $errors[] = 'Please enter your name.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}
if (!preg_match('/^[A-Za-z0-9]{2,20}$/', $rollNumber)) {
    $errors[] = 'Roll number must be 2 to 20 letters or numbers.';
}
if (!in_array($semester, ['1', '2', '3', '4', '5', '6', '7', '8'], true)) {
    $errors[] = 'Please select a semester.';
}
if (!isset($workshops[$workshopCode])) {
    $errors[] = 'Please select a workshop.';
}
if (strlen($reason) > 800) {
    $errors[] = 'Your reason is too long.';
}

if (count($errors) === 0) {
    try {
        require_once __DIR__ . '/storage.php';
        saveRegistration($name, $email, $rollNumber, $semester, $workshopCode, $reason);
    } catch (Throwable $error) {
        error_log('Registration database save failed.');
        $errors[] = 'Your registration could not be saved. Please try again later.';
        http_response_code(503);
    }
}

if (count($errors) > 0) {
    if (http_response_code() !== 503) {
        http_response_code(422);
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo count($errors) > 0 ? 'Check your registration' : 'Registration complete'; ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main>
    <header>
      <p class="label">Web Technology Lab</p>
      <?php if (count($errors) > 0): ?>
        <h1>Please check your form</h1>
        <p>Fix the following details and submit again.</p>
      <?php else: ?>
        <h1>Registration complete</h1>
        <p>Your registration details are shown below.</p>
      <?php endif; ?>
    </header>

    <?php if (count($errors) > 0): ?>
      <ul class="errors">
        <?php foreach ($errors as $error): ?>
          <li><?php echo escape($error); ?></li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <dl class="details">
        <div><dt>Full name</dt><dd><?php echo escape($name); ?></dd></div>
        <div><dt>Email</dt><dd><?php echo escape($email); ?></dd></div>
        <div><dt>Roll number</dt><dd><?php echo escape($rollNumber); ?></dd></div>
        <div><dt>Semester</dt><dd><?php echo escape($semester); ?></dd></div>
        <div><dt>Workshop</dt><dd><?php echo escape($workshops[$workshopCode]); ?></dd></div>
        <div><dt>Reason</dt><dd><?php echo $reason === '' ? 'Not provided' : escape($reason); ?></dd></div>
      </dl>
    <?php endif; ?>

    <a class="button" href="index.html">Back to registration form</a>
  </main>
</body>
</html>
