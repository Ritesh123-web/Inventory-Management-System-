<?php
include __DIR__ . "/config/db.php";

// Match PHP time with MySQL time so the expiry check is consistent.
date_default_timezone_set("Asia/Kolkata");
$conn->query("SET time_zone = '+05:30'");

$message = "";
$messageType = "";
$showForm = false;
$debugMode = false;
$debugInfo = [
    "url_token" => "",
    "matched_db_token" => "",
    "token_expire" => "",
    "mysql_now" => "",
    "status" => "",
];

$token = $_GET["token"] ?? "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $token = $_POST["token"] ?? $token;
}

$token = trim($token);
$debugInfo["url_token"] = $token;

if ($token === "") {
    $message = "Invalid reset link.";
    $messageType = "error";
    $debugInfo["status"] = "No token received from URL.";
} elseif (!preg_match('/^[a-f0-9]{64}$/i', $token)) {
    $message = "Invalid reset token format.";
    $messageType = "error";
    $debugInfo["status"] = "Token format is not valid hex.";
} else {
    $timeResult = $conn->query("SELECT NOW() AS mysql_now");

    if ($timeResult && $timeRow = $timeResult->fetch_assoc()) {
        $debugInfo["mysql_now"] = $timeRow["mysql_now"];
    }

    // First check whether the exact token exists in the database.
    $exactStmt = $conn->prepare("SELECT id, email, reset_token, token_expire FROM users WHERE reset_token = ? LIMIT 1");

    if ($exactStmt) {
        $exactStmt->bind_param("s", $token);
        $exactStmt->execute();
        $exactResult = $exactStmt->get_result();
        $exactUser = $exactResult->fetch_assoc();
        $exactStmt->close();

        if ($exactUser) {
            $debugInfo["matched_db_token"] = $exactUser["reset_token"];
            $debugInfo["token_expire"] = $exactUser["token_expire"];
        }

        // Validate the token and expiry using MySQL NOW().
        $checkStmt = $conn->prepare("SELECT id, email, reset_token, token_expire FROM users WHERE reset_token = ? AND token_expire > NOW() LIMIT 1");

        if ($checkStmt) {
            $checkStmt->bind_param("s", $token);
            $checkStmt->execute();
            $result = $checkStmt->get_result();
            $user = $result->fetch_assoc();
            $checkStmt->close();

            if (!$user) {
                if ($exactUser) {
                    $message = "This reset link has expired.";
                    $messageType = "error";
                    $debugInfo["status"] = "Token matched, but token_expire is not greater than MySQL NOW().";
                } else {
                    $message = "This reset link is invalid.";
                    $messageType = "error";
                    $debugInfo["status"] = "No exact token match found in the database.";
                }

                error_log(
                    "Reset token debug | url_token={$debugInfo['url_token']} | db_token={$debugInfo['matched_db_token']} | token_expire={$debugInfo['token_expire']} | mysql_now={$debugInfo['mysql_now']} | status={$debugInfo['status']}"
                );
            } else {
                $showForm = true;
                $debugInfo["matched_db_token"] = $user["reset_token"];
                $debugInfo["token_expire"] = $user["token_expire"];
                $debugInfo["status"] = "Token matched and is not expired.";

                if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_password"])) {
                    $newPassword = $_POST["new_password"] ?? "";

                    if (trim($newPassword) === "") {
                        $message = "Please enter a new password.";
                        $messageType = "error";
                    } elseif (strlen($newPassword) < 6) {
                        $message = "Password must be at least 6 characters.";
                        $messageType = "error";
                    } else {
                        // Only clear the token after the password is updated successfully.
                        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                        $updateStmt = $conn->prepare("UPDATE users SET password = ?, reset_token = NULL, token_expire = NULL WHERE id = ?");

                        if ($updateStmt) {
                            $updateStmt->bind_param("si", $hashedPassword, $user["id"]);

                            if ($updateStmt->execute()) {
                                $message = "Password updated successfully. You can now log in with your new password.";
                                $messageType = "success";
                                $showForm = false;
                            } else {
                                $message = "Could not update the password. Please try again.";
                                $messageType = "error";
                            }

                            $updateStmt->close();
                        } else {
                            $message = "Could not prepare the password update.";
                            $messageType = "error";
                        }
                    }
                }
            }
        } else {
            $message = "Could not verify the reset token.";
            $messageType = "error";
            $debugInfo["status"] = "Could not prepare the token validation query.";
        }
    } else {
        $message = "Could not verify the reset token.";
        $messageType = "error";
        $debugInfo["status"] = "Could not prepare the exact token lookup query.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reset Password</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
:root{
  --overlay: rgba(2,6,23,0.78);
  --card-bg: rgba(255,255,255,0.12);
  --text: #ffffff;
  --muted: #cbd5e1;
  --input-bg: rgba(255,255,255,0.16);
  --accent1: #38bdf8;
  --accent2: #2563eb;
  --success-bg: rgba(34,197,94,0.16);
  --success-border: rgba(74,222,128,0.5);
  --error-bg: rgba(239,68,68,0.14);
  --error-border: rgba(248,113,113,0.48);
}
*{margin:0;padding:0;box-sizing:border-box;font-family:"Poppins",sans-serif;}
body{
  min-height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  padding:20px;
  background:linear-gradient(var(--overlay), var(--overlay)), url("images/loginbgr.jpg");
  background-size:cover;
  background-position:center;
}
.reset-card{
  width:min(440px, 100%);
  padding:32px 28px;
  border-radius:24px;
  background:var(--card-bg);
  backdrop-filter:blur(18px);
  box-shadow:0 24px 48px rgba(0,0,0,0.4);
}
.badge{
  width:54px;
  height:54px;
  border-radius:16px;
  display:flex;
  align-items:center;
  justify-content:center;
  background:linear-gradient(135deg,var(--accent1),var(--accent2));
  color:#fff;
  font-size:18px;
  font-weight:700;
  margin-bottom:16px;
}
h2{
  color:var(--text);
  margin-bottom:8px;
}
p{
  color:var(--muted);
  font-size:14px;
  line-height:1.6;
  margin-bottom:20px;
}
.message-box{
  padding:12px 14px;
  border-radius:14px;
  margin-bottom:18px;
  font-size:13px;
  line-height:1.5;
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
.input-box{
  margin-bottom:16px;
}
.input-box input{
  width:100%;
  padding:12px 14px;
  border:none;
  border-radius:14px;
  background:var(--input-bg);
  color:var(--text);
  outline:none;
}
.input-box input::placeholder{
  color:var(--muted);
}
.submit-btn{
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
.back-link{
  display:inline-block;
  margin-top:18px;
  color:#bfdbfe;
  text-decoration:none;
  font-size:14px;
}
.back-link:hover{
  text-decoration:underline;
}
.debug-box{
  margin-top:18px;
  padding:12px 14px;
  border-radius:14px;
  background:rgba(15,23,42,0.22);
  border:1px solid rgba(148,163,184,0.25);
}
.debug-box h3{
  color:var(--text);
  font-size:14px;
  margin-bottom:10px;
}
.debug-box p{
  margin-bottom:8px;
  font-size:12px;
  line-height:1.5;
  word-break:break-all;
}
</style>
</head>
<body>

<div class="reset-card">
  <div class="badge">RP</div>
  <h2>Reset Password</h2>
  <p>Create a new password for your account. This page only works if the reset token exists and is not expired.</p>

  <?php if ($message !== ""): ?>
    <div class="message-box <?php echo htmlspecialchars($messageType, ENT_QUOTES, "UTF-8"); ?>">
      <?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?>
    </div>
  <?php endif; ?>

  <?php if ($showForm): ?>
    <form method="POST" action="reset_password.php?token=<?php echo urlencode($token); ?>">
      <input type="hidden" name="token" value="<?php echo htmlspecialchars($token, ENT_QUOTES, "UTF-8"); ?>">

      <div class="input-box">
        <input type="password" name="new_password" placeholder="Enter new password" required>
      </div>

      <button type="submit" name="update_password" class="submit-btn">Update Password</button>
    </form>
  <?php endif; ?>

  <?php if ($debugMode): ?>
    <div class="debug-box">
      <h3>Temporary Debug</h3>
      <p><strong>Token from URL:</strong> <?php echo htmlspecialchars($debugInfo["url_token"], ENT_QUOTES, "UTF-8"); ?></p>
      <p><strong>Matched DB token:</strong> <?php echo htmlspecialchars($debugInfo["matched_db_token"], ENT_QUOTES, "UTF-8"); ?></p>
      <p><strong>Token expire:</strong> <?php echo htmlspecialchars($debugInfo["token_expire"], ENT_QUOTES, "UTF-8"); ?></p>
      <p><strong>MySQL NOW():</strong> <?php echo htmlspecialchars($debugInfo["mysql_now"], ENT_QUOTES, "UTF-8"); ?></p>
      <p><strong>Status:</strong> <?php echo htmlspecialchars($debugInfo["status"], ENT_QUOTES, "UTF-8"); ?></p>
    </div>
  <?php endif; ?>

  <a href="login.php" class="back-link">Back to login</a>
</div>

</body>
</html>
