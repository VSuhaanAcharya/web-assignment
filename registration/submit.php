<?php
// Simple PHP form handler – No MySQL, only CSV storage and display.

// Helper: sanitize
function clean($v){
    return htmlspecialchars(trim($v), ENT_QUOTES, 'UTF-8');
}

// Collect sanitized form data
$fullname = clean($_POST['fullname'] ?? '');
$email    = clean($_POST['email'] ?? '');
$phone    = clean($_POST['phone'] ?? '');
$course   = clean($_POST['course'] ?? '');
$dob      = clean($_POST['dob'] ?? '');
$address  = clean($_POST['address'] ?? '');
$agree    = isset($_POST['agree']) ? 'Yes' : 'No';

// Validate required
if(!$fullname || !$email || !$phone || $agree !== 'Yes'){
    die("Error: Missing required fields.");
}

// Save to CSV
$csv_file = __DIR__ . "/save.csv";

// Create file with header if new
if(!file_exists($csv_file)){
    $header = ["Time","Full Name","Email","Phone","Course","DOB","Address","Agreed"];
    $f = fopen($csv_file, "w");
    fputcsv($f, $header);
    fclose($f);
}

// Append record
$f = fopen($csv_file, "a");
fputcsv($f, [date("Y-m-d H:i:s"), $fullname, $email, $phone, $course, $dob, $address, $agree]);
fclose($f);

// Display formatted output
?>
<!doctype html>
<html>
<head>
  <title>Submitted</title>
  <meta charset="utf-8"/>
  <style>
    body{font-family:Arial;background:#f0f3f7;padding:20px;}
    .box{max-width:600px;margin:auto;background:white;padding:20px;border-radius:8px;box-shadow:0 4px 10px rgba(0,0,0,0.1);}
    table{width:100%;border-collapse:collapse;}
    td{padding:10px;border-bottom:1px solid #ddd;}
    .key{font-weight:bold;width:30%;}
    a.btn{display:inline-block;margin-top:15px;padding:10px;background:#0077ee;color:white;text-decoration:none;border-radius:6px;}
  </style>
</head>
<body>

<div class="box">
  <h2>Your Submission</h2>
  <table>
    <tr><td class="key">Full Name</td><td><?= $fullname ?></td></tr>
    <tr><td class="key">Email</td><td><?= $email ?></td></tr>
    <tr><td class="key">Phone</td><td><?= $phone ?></td></tr>
    <tr><td class="key">Course</td><td><?= $course ?></td></tr>
    <tr><td class="key">Date of Birth</td><td><?= $dob ?></td></tr>
    <tr><td class="key">Address</td><td><?= nl2br($address) ?></td></tr>
    <tr><td class="key">Agreed</td><td><?= $agree ?></td></tr>
  </table>

  <a class="btn" href="../public/index.html">Submit Another</a>
</div>

</body>
</html>
