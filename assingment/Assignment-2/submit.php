<?php
function field(string $name, int $maxLength): ?string {
    $value = $_POST[$name] ?? '';
    if (!is_string($value) || strlen($value) > $maxLength * 3 || str_contains($value, "\0")) {
        return null;
    }

    // The textarea counts each line break once. Form submissions can send it as CRLF.
    if ($name === 'reason') {
        $value = str_replace(["\r\n", "\r"], "\n", $value);
    }

    if (characterCount($value) > $maxLength) {
        return null;
    }

    return preg_replace('/^[\s\x{FEFF}]+|[\s\x{FEFF}]+$/u', '', $value);
}

function escape(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function characterCount(string $value): int {
    // Like the browser's maxlength, count supplementary Unicode characters as two units.
    $characters = preg_match_all('/./us', $value);
    if ($characters === false) {
        return PHP_INT_MAX;
    }
    $supplementary = preg_match_all('/[\x{10000}-\x{10FFFF}]/u', $value);
    return $characters + $supplementary;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html', true, 303);
    exit;
}

header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store');
$workshops = [
    'web' => 'Web Development',
    'python' => 'Python Basics',
    'cloud' => 'Cloud Computing',
];

$name = field('full_name', 80);
$email = field('email', 120);
$roll = field('roll_no', 20);
$semester = $_POST['semester'] ?? '';
$workshop = $_POST['workshop'] ?? '';
$reason = field('reason', 200);
$errors = [];

if ($name === null || $name === '') {
    $errors[] = 'Enter a full name of up to 80 characters.';
}
if ($email === null || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Enter a valid email address of up to 120 characters.';
}
if ($roll === null || !preg_match('/^[A-Za-z0-9]{2,20}$/D', $roll)) {
    $errors[] = 'Enter a roll number with 2–20 letters or numbers.';
}
if (!is_string($semester) || !preg_match('/^[1-8]$/D', $semester)) {
    $errors[] = 'Select a semester from 1 to 8.';
}
if (!is_string($workshop) || !isset($workshops[$workshop])) {
    $errors[] = 'Select a workshop from the list.';
}
if ($reason === null) {
    $errors[] = 'Enter up to 200 characters for your reason.';
}

if ($errors) {
    http_response_code(422);
} else {
    $details = [
        'Full name' => $name,
        'Student email' => $email,
        'Roll number' => strtoupper($roll),
        'Semester' => $semester,
        'Workshop' => $workshops[$workshop],
        'Reason for joining' => $reason === '' ? '—' : $reason,
    ];
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $errors ? 'Check your registration' : 'Registration successful' ?></title>
  <link rel="icon" href="data:,">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main>
    <header>
      <p class="label">Web Technology Lab</p>
      <h1><?= $errors ? 'Check your registration' : 'Registration successful' ?></h1>
      <p><?= $errors ? 'Review these fields and submit the form again.' : 'Here are the details you submitted.' ?></p>
    </header>
    <?php if ($errors): ?>
      <ul class="errors">
        <?php foreach ($errors as $error): ?>
          <li><?= escape($error) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <dl class="details">
        <?php foreach ($details as $label => $value): ?>
          <div>
            <dt><?= escape($label) ?></dt>
            <dd><?= escape($value) ?></dd>
          </div>
        <?php endforeach; ?>
      </dl>
    <?php endif; ?>
    <a class="button" href="index.html"><?= $errors ? 'Back to registration form' : 'Submit another registration' ?></a>
  </main>
</body>
</html>
