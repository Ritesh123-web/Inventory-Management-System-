<?php
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

session_start();
include __DIR__ . "/config/db.php";
require_once __DIR__ . "/phpmailer/src/PHPMailer.php";
require_once __DIR__ . "/phpmailer/src/SMTP.php";
require_once __DIR__ . "/phpmailer/src/Exception.php";

// Keep PHP time and MySQL time in the same timezone for token expiry.
date_default_timezone_set("Asia/Kolkata");
$conn->query("SET time_zone = '+05:30'");

$loginMessage = "";
$loginMessageType = "";
$forgotMessage = "";
$forgotMessageType = "";
$forgotEmailValue = "";
$keepForgotModalOpen = false;

// Gmail SMTP settings.
// Replace these with your real Gmail address and Gmail App Password.
$smtpConfig = [
    "host" => "smtp.gmail.com",
    "port" => 587,
    "username" => "riteshparida84@gmail.com",
    "password" => "tkvswvpqxudjlimz",
    "from_email" => "riteshparida84@gmail.com",
    "from_name" => "Inventory Management System",
];

function sendResetMail(array $smtpConfig, string $toEmail, string $toName, string $resetLink): array
{
    if ($smtpConfig["username"] === "yourgmail@gmail.com" || $smtpConfig["password"] === "your-16-digit-app-password") {
        return [
            "sent" => false,
            "message" => "Please update your Gmail address and Gmail App Password in login.php before sending reset emails.",
        ];
    }

    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = $smtpConfig["host"];
        $mail->SMTPAuth = true;
        $mail->Username = $smtpConfig["username"];
        $mail->Password = $smtpConfig["password"];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = (int) $smtpConfig["port"];
        $mail->CharSet = "UTF-8";

        $mail->setFrom($smtpConfig["from_email"], $smtpConfig["from_name"]);
        $mail->addAddress($toEmail, $toName);
        $mail->isHTML(true);

        $safeResetLink = htmlspecialchars($resetLink, ENT_QUOTES, "UTF-8");

        $mail->Subject = "Password Reset Request";
        $mail->Body = "
            <div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#1f2937;\">
                <h2 style=\"margin-bottom:12px;\">Password Reset Request</h2>
                <p>Hello " . htmlspecialchars($toName, ENT_QUOTES, "UTF-8") . ",</p>
                <p>Click below link to reset your password.</p>
                <p>This reset link will expire in 1 hour.</p>
                <p style=\"margin:20px 0;\">
                    <a href=\"" . $safeResetLink . "\" style=\"display:inline-block;padding:12px 20px;background:#2563eb;color:#ffffff;text-decoration:none;border-radius:8px;\">Reset Password</a>
                </p>
                <p>If the button does not work, copy and paste this link into your browser:</p>
                <p style=\"word-break:break-all;\">" . $safeResetLink . "</p>
            </div>
        ";
        $mail->AltBody = "Click below link to reset your password: " . $resetLink;

        $mail->send();

        return [
            "sent" => true,
            "message" => "Password reset email sent successfully. Please check your inbox.",
        ];
    } catch (Exception $exception) {
        return [
            "sent" => false,
            "message" => "Email could not be sent. Mailer Error: " . $exception->getMessage(),
        ];
    }
}

if (isset($_GET["success"]) && $_GET["success"] === "registered") {
    $loginMessage = "Registration successful. Please wait for admin approval before logging in.";
    $loginMessageType = "success";
}

// Forgot password request.
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["forgot_email"])) {
    $keepForgotModalOpen = true;
    $forgotEmailValue = trim($_POST["forgot_email"]);

    if ($forgotEmailValue === "") {
        $forgotMessage = "Email is required.";
        $forgotMessageType = "error";
    } elseif (!filter_var($forgotEmailValue, FILTER_VALIDATE_EMAIL)) {
        $forgotMessage = "Please enter a valid email address.";
        $forgotMessageType = "error";
    } else {
        $stmt = $conn->prepare("SELECT id, name, email FROM users WHERE email = ? LIMIT 1");

        if ($stmt) {
            $stmt->bind_param("s", $forgotEmailValue);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();

            if ($user) {
                try {
                    // Use a secure 64-character token for the reset link.
                    $token = bin2hex(random_bytes(32));
                } catch (\Throwable $exception) {
                    $token = "";
                }

                if ($token === "") {
                    $forgotMessage = "Could not create a secure reset token. Please try again.";
                    $forgotMessageType = "error";
                } else {
                    $expireAt = date("Y-m-d H:i:s", time() + 3600);
                    $updateStmt = $conn->prepare("UPDATE users SET reset_token = ?, token_expire = ? WHERE id = ?");

                    if ($updateStmt) {
                        $updateStmt->bind_param("ssi", $token, $expireAt, $user["id"]);

                        if ($updateStmt->execute()) {
                            $resetLink = "http://10.83.161.198/invexa25/reset_password.php?token=" . urlencode($token);
                            $mailResult = sendResetMail($smtpConfig, $user["email"], $user["name"], $resetLink);
                            $forgotMessage = $mailResult["message"];
                            $forgotMessageType = $mailResult["sent"] ? "success" : "error";
                        } else {
                            $forgotMessage = "Could not save the reset token. Please try again.";
                            $forgotMessageType = "error";
                        }

                        $updateStmt->close();
                    } else {
                        $forgotMessage = "Could not prepare the reset token update.";
                        $forgotMessageType = "error";
                    }
                }
            } else {
                $forgotMessage = "Email not found.";
                $forgotMessageType = "error";
            }
        } else {
            $forgotMessage = "Could not prepare the email lookup.";
            $forgotMessageType = "error";
        }
    }
}

// Login request.
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["login"])) {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $loginMessage = "Please enter both email and password.";
        $loginMessageType = "error";
    } else {
        $stmt = $conn->prepare("SELECT id, name, email, password, role, status FROM users WHERE email = ? LIMIT 1");

        if ($stmt) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();

            if ($user) {
                if (password_verify($password, $user["password"])) {
                    if ($user["status"] !== "approved") {
                        $loginMessage = "Your account is waiting for admin approval.";
                        $loginMessageType = "error";
                    } else {
                        $_SESSION["user_id"] = $user["id"];
                        $_SESSION["name"] = $user["name"];
                        $_SESSION["email"] = $user["email"];
                        $_SESSION["role"] = $user["role"];

                        // Save login activity using a prepared statement.
                        $logStmt = $conn->prepare("INSERT INTO activity_log (user, action, status) VALUES (?, ?, ?)");

                        if ($logStmt) {
                            $action = "Login";
                            $status = "Success";
                            $logStmt->bind_param("sss", $user["name"], $action, $status);
                            $logStmt->execute();
                            $logStmt->close();
                        }

                        if (strtolower(trim($user["role"])) === "admin") {
                            header("Location: admindashboard.php");
                        } else {
                            header("Location: staffdashboard.php");
                        }
                        exit;
                    }
                } else {
                    $loginMessage = "Wrong password.";
                    $loginMessageType = "error";
                }
            } else {
                $loginMessage = "User not found.";
                $loginMessageType = "error";
            }
        } else {
            $loginMessage = "Could not prepare the login request.";
            $loginMessageType = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>IMS Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
:root{
  --overlay: rgba(2,6,23,0.75);
  --card-bg: rgba(255,255,255,0.12);
  --text: #ffffff;
  --muted: #cbd5e1;
  --input-bg: rgba(255,255,255,0.2);
  --accent1: #38bdf8;
  --accent2: #2563eb;
  --success-bg: rgba(34,197,94,0.18);
  --success-border: rgba(74,222,128,0.55);
  --error-bg: rgba(239,68,68,0.16);
  --error-border: rgba(248,113,113,0.55);
  --info-bg: rgba(59,130,246,0.14);
  --info-border: rgba(96,165,250,0.45);
}
body.light{
  --overlay: rgba(241,245,249,0.85);
  --card-bg: rgba(255,255,255,0.65);
  --text: #020617;
  --muted: #334155;
  --input-bg: rgba(255,255,255,0.9);
  --success-bg: rgba(34,197,94,0.14);
  --success-border: rgba(34,197,94,0.3);
  --error-bg: rgba(239,68,68,0.12);
  --error-border: rgba(239,68,68,0.28);
  --info-bg: rgba(59,130,246,0.10);
  --info-border: rgba(59,130,246,0.22);
}
*{margin:0;padding:0;box-sizing:border-box;font-family:"Poppins",sans-serif;}
body{
  min-height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  background:linear-gradient(var(--overlay), var(--overlay)),url("images/loginbgr.jpg");
  background-size:cover;
  background-position:center;
  padding:20px;
}
.login-box{
  width:380px;
  padding:35px;
  border-radius:20px;
  background:var(--card-bg);
  backdrop-filter:blur(18px);
  box-shadow:0 25px 50px rgba(0,0,0,0.5);
  position:relative;
}
.theme-switch{position:absolute;top:15px;right:15px;}
.theme-switch input{display:none;}
.toggle{
  width:54px;height:28px;background:#94a3b8;border-radius:30px;cursor:pointer;position:relative;
}
.toggle::before{
  content:"🌙";position:absolute;width:22px;height:22px;top:3px;left:4px;background:#fff;border-radius:50%;
  display:flex;align-items:center;justify-content:center;font-size:8px;font-weight:600;color:#0f172a;transition:0.4s;
}
input:checked + .toggle{background:#38bdf8;}
input:checked + .toggle::before{transform:translateX(26px);content:"☀️";}
.login-box h2{text-align:center;color:var(--text);margin-bottom:6px;}
.login-box p{text-align:center;font-size:14px;color:var(--muted);margin-bottom:25px;}
.role-select{display:flex;gap:10px;margin-bottom:22px;}
.role-select input{display:none;}
.role-select label{
  flex:1;padding:10px 0;text-align:center;border-radius:12px;background:rgba(255,255,255,0.15);
  color:var(--text);cursor:pointer;
}
.role-select input:checked + label{
  background:linear-gradient(135deg,var(--accent1),var(--accent2));
  box-shadow:0 8px 20px rgba(56,189,248,0.6);
}
.input-box{margin-bottom:18px;}
.input-box input{
  width:100%;padding:12px 15px;border:none;border-radius:12px;outline:none;
  background:var(--input-bg);color:var(--text);
}
.input-box input::placeholder,
.modal-content input::placeholder{color:var(--muted);}
.forgot{
  display:flex;
  justify-content:flex-end;
  margin-bottom:20px;
}
.forgot a{
  font-size:13px;
  color:var(--accent1);
  text-decoration:none;
}
.forgot a:hover{text-decoration:underline;}
.login-btn{
  width:100%;padding:12px;border:none;border-radius:14px;
  background:linear-gradient(135deg,var(--accent1),var(--accent2));
  color:#fff;font-size:15px;font-weight:600;cursor:pointer;
}
.register{margin-top:22px;text-align:center;font-size:14px;color:var(--text);}
.register a{color:var(--accent1);text-decoration:none;font-weight:500;}
.register a:hover{text-decoration:underline;}
.message-box{
  padding:12px 14px;
  border-radius:12px;
  font-size:13px;
  line-height:1.5;
  margin-bottom:18px;
  color:var(--text);
  border:1px solid transparent;
}
.message-box.success{
  background:var(--success-bg);
  border-color:var(--success-border);
}
.message-box.error{
  background:var(--error-bg);
  border-color:var(--error-border);
}
.message-box.info{
  background:var(--info-bg);
  border-color:var(--info-border);
}
.modal{
  position:fixed;
  inset:0;
  background:rgba(2,6,23,0.72);
  display:none;
  justify-content:center;
  align-items:center;
  padding:20px;
  z-index:999;
}
.modal-content{
  width:min(420px, 100%);
  padding:28px;
  border-radius:22px;
  background:linear-gradient(180deg, rgba(255,255,255,0.16), rgba(255,255,255,0.08));
  backdrop-filter:blur(18px);
  text-align:left;
  position:relative;
  box-shadow:0 28px 60px rgba(15,23,42,0.35);
}
.modal-badge{
  width:48px;
  height:48px;
  border-radius:14px;
  display:flex;
  align-items:center;
  justify-content:center;
  background:linear-gradient(135deg,var(--accent1),var(--accent2));
  color:#fff;
  font-size:18px;
  font-weight:700;
  margin-bottom:14px;
}
.modal-content h3{color:var(--text);margin-bottom:8px;}
.modal-content p{
  font-size:13px;
  color:var(--muted);
  margin-bottom:16px;
  line-height:1.6;
}
.modal-content input{
  width:100%;
  padding:12px;
  border:none;
  border-radius:12px;
  background:var(--input-bg);
  color:var(--text);
  margin-bottom:16px;
  outline:none;
}
.forgot-submit-btn{
  width:100%;
  padding:12px;
  border:none;
  border-radius:14px;
  background:linear-gradient(135deg,var(--accent1),var(--accent2));
  color:#fff;
  font-size:14px;
  font-weight:600;
  cursor:pointer;
}
.close{
  position:absolute;
  top:12px;
  right:12px;
  width:36px;
  height:36px;
  border:none;
  border-radius:50%;
  background:rgba(255,255,255,0.12);
  color:var(--text);
  font-size:20px;
  cursor:pointer;
}
.error{font-size:12px;color:#fca5a5;margin-top:5px;}
input.error-border{box-shadow:0 0 0 2px rgba(248,113,113,0.8);}
@media (max-width: 480px){
  .login-box{
    width:100%;
    padding:28px 22px;
  }
  .modal-content{
    padding:24px 20px;
  }
}
</style>
</head>

<body>

<div class="login-box">

  <div class="theme-switch">
    <input type="checkbox" id="themeToggle">
    <label for="themeToggle" class="toggle"></label>
  </div>

  <h2>Inventory Management System</h2>
  <p>Admin and Staff Login</p>

  <?php if ($loginMessage !== ""): ?>
    <div class="message-box <?php echo htmlspecialchars($loginMessageType, ENT_QUOTES, "UTF-8"); ?>">
      <?php echo htmlspecialchars($loginMessage, ENT_QUOTES, "UTF-8"); ?>
    </div>
  <?php endif; ?>

  <form method="POST" id="loginForm">
    <div class="role-select">
      <input type="radio" name="role" id="admin" value="admin" checked>
      <label for="admin">Admin</label>

      <input type="radio" name="role" id="staff" value="staff">
      <label for="staff">Staff</label>
    </div>

    <div class="input-box">
      <input type="email" name="email" placeholder="Email address">
    </div>

    <div class="input-box">
      <input type="password" name="password" placeholder="Password">
    </div>

    <div class="forgot">
      <a href="#" onclick="openModal(); return false;">Forgot Password?</a>
    </div>

    <button type="submit" name="login" class="login-btn">Login</button>
  </form>

  <div class="register">
    New staff member?
    <a href="register.php">Register here</a>
  </div>

</div>

<div class="modal" id="forgotModal">
  <div class="modal-content">
    <button type="button" class="close" onclick="closeModal()" aria-label="Close forgot password modal">&times;</button>
    <div class="modal-badge">FP</div>
    <h3>Forgot Password</h3>
    <p>Enter your registered email address. The form submits to <strong>login.php</strong> and creates a reset link that stays valid for 1 hour.</p>

    <?php if ($forgotMessage !== ""): ?>
      <div class="message-box <?php echo htmlspecialchars($forgotMessageType, ENT_QUOTES, "UTF-8"); ?>">
        <?php echo htmlspecialchars($forgotMessage, ENT_QUOTES, "UTF-8"); ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="login.php">
      <input
        type="email"
        name="forgot_email"
        placeholder="Email address"
        value="<?php echo htmlspecialchars($forgotEmailValue, ENT_QUOTES, "UTF-8"); ?>"
        required
      >
      <button type="submit" class="forgot-submit-btn">Send Reset Link</button>
    </form>
  </div>
</div>

<script src="js/auth.js"></script>

<?php if ($keepForgotModalOpen): ?>
<script>
openModal();
document.querySelector('#forgotModal input[name="forgot_email"]')?.focus();
</script>
<?php endif; ?>
 
</body>
</html>
