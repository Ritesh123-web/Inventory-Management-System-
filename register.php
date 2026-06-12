<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ================= GET INPUT =================
    $name       = trim($_POST['name'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $password   = $_POST['password'] ?? '';
    $cpass      = $_POST['cpassword'] ?? '';
    $phone      = trim($_POST['phone'] ?? '');
    $address    = trim($_POST['address'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $dob        = $_POST['dob'] ?? '';
    $role       = "staff";
    $status     = "pending";

    // ================= EMPTY CHECK =================
    if (
        $name === '' || $email === '' || $password === '' || $cpass === '' ||
        $phone === '' || $address === '' || $department === '' || $dob === ''
    ) {
        die("All fields are required.");
    }

    // ================= EMAIL VALIDATION =================
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format.");
    }

    // ================= PASSWORD VALIDATION =================
    if (strlen($password) < 6) {
        die("Password must be at least 6 characters.");
    }

    if ($password !== $cpass) {
        die("Passwords do not match.");
    }

    // ================= MOBILE VALIDATION =================

// Must be 10 digits starting 6-9
if (!preg_match('/^[6-9][0-9]{9}$/', $phone)) {
    die("Enter a valid 10-digit Indian mobile number.");
}

// Reject if all digits same (9999999999, 6666666666 etc.)
if (count(array_unique(str_split($phone))) === 1) {
    die("Mobile number cannot contain same digit repeated 10 times.");
}

    // ================= DATE VALIDATION =================
    $dateObj = DateTime::createFromFormat('Y-m-d', $dob);
    if (!$dateObj || $dateObj->format('Y-m-d') !== $dob) {
        die("Invalid Date of Birth format.");
    }

    if ($dob > date('Y-m-d')) {
        die("Date of Birth cannot be in the future.");
    }

    // ================= CHECK EMAIL EXISTS =================
    $checkEmail = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $checkEmail->bind_param("s", $email);
    $checkEmail->execute();
    $checkEmail->store_result();

    if ($checkEmail->num_rows > 0) {
        die("Email already registered.");
    }
    $checkEmail->close();

    // ================= CHECK MOBILE EXISTS =================
    $checkPhone = $conn->prepare("SELECT id FROM users WHERE phone = ?");
    $checkPhone->bind_param("s", $phone);
    $checkPhone->execute();
    $checkPhone->store_result();

    if ($checkPhone->num_rows > 0) {
        die("Mobile number already registered.");
    }
    $checkPhone->close();

    // ================= HASH PASSWORD =================
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // ================= INSERT USER =================
    $stmt = $conn->prepare(
        "INSERT INTO users 
        (name, email, password, phone, address, department, dob, role, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssssssss",
        $name,
        $email,
        $hashedPassword,
        $phone,
        $address,
        $department,
        $dob,
        $role,
        $status
    );

    if ($stmt->execute()) {
        header("Location: login.php?success=registered");
        exit;
    } else {
        die("Registration failed. Please try again.");
    }

    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>IMS Staff Registration</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="css/register.css">
<style>
  .register-box h2,
.register-box p {
  text-align: center;
}

:root{
  --overlay: rgba(2,6,23,0.75);
  --card-bg: rgba(255,255,255,0.12);
  --text: #ffffff;
  --muted: #cbd5e1;
  --input-bg: rgba(255,255,255,0.2);
  --accent1: #38bdf8;
  --accent2: #2563eb;
  --error: #f87171;
}

body.light{
  --overlay: rgba(241,245,249,0.9);
  --card-bg: rgba(255,255,255,0.75);
  --text: #020617;
  --muted: #334155;
  --input-bg: rgba(255,255,255,0.95);
}

*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:"Poppins",sans-serif;
}

body{
  min-height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  background:
    linear-gradient(var(--overlay), var(--overlay)),
    url("images/registerbg.jpg") center/cover no-repeat;
}

/* ===== CARD ===== */
.register-box{
  width:420px;
  padding:35px;
  border-radius:20px;
  background:var(--card-bg);
  backdrop-filter:blur(18px);
  box-shadow:0 25px 50px rgba(0,0,0,0.5);
  position:relative;
}
.input-box select {
  color: var(--muted);
}

body.light .input-box select {
  color: #020617;
}
/* Fix select text in dark mode */
.input-box select {
  color: var(--text);
  appearance: none;
}

/* Fix dropdown option colors */
.input-box select option {
  color: #000;
  background: #fff;
}

/* Light mode select */
body.light .input-box select {
  color: #020617;
}

/* ===== TOGGLE CONTAINER ===== */
.theme-switch{
  position: absolute;
  top: 15px;
  right: 15px;
}

/* Hide default checkbox */
.theme-switch input{
  display: none;
}

/* ===== TOGGLE BACKGROUND ===== */
.toggle{
  width: 54px;
  height: 28px;
  background: #94a3b8;      /* dark gray */
  border-radius: 30px;
  cursor: pointer;
  position: relative;
  transition: background 0.3s ease;
}

/* ===== TOGGLE CIRCLE ===== */
.toggle::before{
  content: "🌙";
  position: absolute;
  width: 22px;
  height: 22px;
  top: 3px;
  left: 4px;
  background: #ffffff;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 12px;
  transition: transform 0.3s ease, content 0.3s ease;
}

/* ===== WHEN CHECKED (LIGHT MODE) ===== */
.theme-switch input:checked + .toggle{
  background: #38bdf8;   /* blue */
}

/* Move circle to right + change icon */
.theme-switch input:checked + .toggle::before{
  transform: translateX(26px);
  content: "☀️";
}

/* ===== INPUTS ===== */
.input-box{
  margin-bottom:16px;
}
.input-box input,
.input-box select{
  width:100%;
  padding:12px 15px;
  border:none;
  border-radius:12px;
  outline:none;
  background:var(--input-bg);
  color:var(--text);
}
.error-msg{
  font-size:12px;
  color:var(--error);
  margin-top:5px;
  display:none;
}
.error-border{
  box-shadow:0 0 0 2px rgba(248,113,113,0.8);
}

/* ===== BUTTON ===== */
.register-btn{
  width:100%;
  padding:12px;
  border:none;
  border-radius:14px;
  background:linear-gradient(135deg,var(--accent1),var(--accent2));
  color:#fff;
  font-size:15px;
  font-weight:600;
  cursor:pointer;
}

/* ===== FOOTER ===== */
.footer-link{
  margin-top:20px;
  text-align:center;
  font-size:14px;
  color:var(--text);
}
.footer-link a{
  color:var(--accent1);
  text-decoration:none;
}
</style>
</head>

<body>

<div class="register-box">
<div class="theme-switch">
  <input type="checkbox" id="themeToggle">
  <label for="themeToggle" class="toggle"></label>
</div>
  <h2>Staff Registration</h2>
  <p>Inventory Management System</p>

  <form method="POST">

<div class="input-box">
  <input type="text" name="name" placeholder="Full Name" required>
</div>

<div class="input-box">
  <input type="email" name="email" placeholder="Email" required>
</div>

<div class="input-box">
  <input type="password" name="password" placeholder="Password" required>
</div>

<div class="input-box">
  <input type="password" name="cpassword" placeholder="Confirm Password" required>
</div>

<div class="input-box">
    <input type="tel"
           id="phone"
           name="phone"
           placeholder="Enter 10 digit mobile number"
           maxlength="10"
           required>
</div>
<div class="input-box">
  <input type="text" name="address" placeholder="Address" required>
</div>

<div class="input-box">
  <select name="department" required>
    <option value="">Select Department</option>
    <option value="Sales">Sales</option>
    <option value="Store">Store</option>
    <option value="Accounts">Accounts</option>
    <option value="IT">IT</option>
  </select>
</div>

<div class="input-box">
  <input type="date" name="dob" max="<?php echo date('Y-m-d'); ?>" required>
</div>

<button type="submit" class="register-btn">
  Submit for Approval
</button>

</form>
</div>

<script src="js/authregister.js"></script>
<script>
document.getElementById("phone").addEventListener("input", function () {
    this.value = this.value.replace(/[^0-9]/g, '').slice(0,10);

    if (this.value.length === 10) {
        let allSame = /^(\d)\1{9}$/.test(this.value);
        if (allSame) {
            alert("Mobile number cannot contain same digit repeated 10 times.");
            this.value = "";
        }
    }
});
</script>
</body>
</html>
