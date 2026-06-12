<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include __DIR__ . '/config/db.php';

$pageTitle = 'Contact Invexa';
$activePage = 'contact';

$allowedTopics = [
    'General support',
    'Onboarding',
    'Implementation',
    'Urgent issue',
];

$formData = [
    'name' => '',
    'email' => '',
    'phone' => '',
    'company' => '',
    'topic' => 'General support',
    'message' => '',
];

$formErrors = [];
$formSuccess = isset($_GET['success']) && $_GET['success'] === '1';

if (empty($_SESSION['contact_csrf_token'])) {
    $_SESSION['contact_csrf_token'] = bin2hex(random_bytes(32));
}

$tableReady = mysqli_query($conn, "
    CREATE TABLE IF NOT EXISTS contact_messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(120) NOT NULL,
        email VARCHAR(190) NOT NULL,
        phone VARCHAR(40) DEFAULT '',
        company VARCHAR(190) DEFAULT '',
        topic VARCHAR(120) NOT NULL,
        message TEXT NOT NULL,
        ip_address VARCHAR(45) DEFAULT '',
        user_agent VARCHAR(255) DEFAULT '',
        status VARCHAR(20) DEFAULT 'new',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData['name'] = trim($_POST['name'] ?? '');
    $formData['email'] = trim($_POST['email'] ?? '');
    $formData['phone'] = trim($_POST['phone'] ?? '');
    $formData['company'] = trim($_POST['company'] ?? '');
    $formData['topic'] = trim($_POST['topic'] ?? 'General support');
    $formData['message'] = trim($_POST['message'] ?? '');
    $csrfToken = $_POST['csrf_token'] ?? '';
    $honeypot = trim($_POST['website'] ?? '');

    if (!$tableReady) {
        $formErrors[] = 'Contact storage is not ready. Please check the database connection.';
    }

    if (!hash_equals($_SESSION['contact_csrf_token'], $csrfToken)) {
        $formErrors[] = 'Your session expired. Please refresh the page and try again.';
    }

    if ($honeypot !== '') {
        $formErrors[] = 'Unable to submit the contact form.';
    }

    if ($formData['name'] === '' || mb_strlen($formData['name']) < 2) {
        $formErrors[] = 'Please enter your name.';
    }

    if (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $formErrors[] = 'Please enter a valid email address.';
    }

    if ($formData['phone'] !== '' && mb_strlen($formData['phone']) > 40) {
        $formErrors[] = 'Phone number is too long.';
    }

    if ($formData['company'] !== '' && mb_strlen($formData['company']) > 190) {
        $formErrors[] = 'Company name is too long.';
    }

    if (!in_array($formData['topic'], $allowedTopics, true)) {
        $formData['topic'] = 'General support';
    }

    if ($formData['message'] === '' || mb_strlen($formData['message']) < 10) {
        $formErrors[] = 'Please enter a message with at least 10 characters.';
    }

    if (empty($formErrors)) {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO contact_messages (name, email, phone, company, topic, message, ip_address, user_agent, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'new')"
        );

        if ($stmt) {
            $ipAddress = substr($_SERVER['REMOTE_ADDR'] ?? '', 0, 45);
            $userAgent = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255);

            mysqli_stmt_bind_param(
                $stmt,
                'ssssssss',
                $formData['name'],
                $formData['email'],
                $formData['phone'],
                $formData['company'],
                $formData['topic'],
                $formData['message'],
                $ipAddress,
                $userAgent
            );

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                $_SESSION['contact_csrf_token'] = bin2hex(random_bytes(32));
                header('Location: contact.php?success=1#contact-form');
                exit;
            }

            $formErrors[] = 'Unable to save your message right now. Please try again.';
            mysqli_stmt_close($stmt);
        } else {
            $formErrors[] = 'Unable to prepare the contact form request.';
        }
    }
}

include __DIR__ . '/includes/marketing_header.php';
?>

    <section class="content-section" id="contact-form">
      <div class="contact-directory-grid">
        <article class="form-card contact-directory-card">
          <span class="route-tag">Send Message</span>
          <h2 class="section-title">Send us a message.</h2>
          <p class="section-copy">
            Share your question clearly and the support team can review it and reply through the details you provide.
          </p>

          <?php if ($formSuccess): ?>
            <div class="status-banner status-success">
              Your message has been sent successfully. Our support team will review it and reply soon.
            </div>
          <?php endif; ?>

          <?php if (!empty($formErrors)): ?>
            <div class="status-banner status-error">
              <ul class="status-list">
                <?php foreach ($formErrors as $error): ?>
                  <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <form method="POST" action="contact.php#contact-form" novalidate>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['contact_csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
            <div class="form-honeypot" aria-hidden="true">
              <label for="website">Website</label>
              <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
            </div>

            <div class="form-grid">
              <div class="field-group">
                <label for="name">Your name</label>
                <input
                  id="name"
                  name="name"
                  type="text"
                  value="<?= htmlspecialchars($formData['name'], ENT_QUOTES, 'UTF-8') ?>"
                  placeholder="Enter your name"
                  required
                >
              </div>

              <div class="field-group">
                <label for="email">Email address</label>
                <input
                  id="email"
                  name="email"
                  type="email"
                  value="<?= htmlspecialchars($formData['email'], ENT_QUOTES, 'UTF-8') ?>"
                  placeholder="Enter your email"
                  required
                >
              </div>

              <div class="field-group">
                <label for="phone">Phone number</label>
                <input
                  id="phone"
                  name="phone"
                  type="text"
                  value="<?= htmlspecialchars($formData['phone'], ENT_QUOTES, 'UTF-8') ?>"
                  placeholder="Optional phone number"
                >
              </div>

              <div class="field-group">
                <label for="company">Company</label>
                <input
                  id="company"
                  name="company"
                  type="text"
                  value="<?= htmlspecialchars($formData['company'], ENT_QUOTES, 'UTF-8') ?>"
                  placeholder="Company or business name"
                >
              </div>

              <div class="field-group full">
                <label for="topic">Topic</label>
                <select id="topic" name="topic">
                  <?php foreach ($allowedTopics as $topic): ?>
                    <option value="<?= htmlspecialchars($topic, ENT_QUOTES, 'UTF-8') ?>"<?= $formData['topic'] === $topic ? ' selected' : '' ?>>
                      <?= htmlspecialchars($topic, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="field-group full">
                <label for="message">Message</label>
                <textarea
                  id="message"
                  name="message"
                  placeholder="Describe your request clearly"
                  required
                ><?= htmlspecialchars($formData['message'], ENT_QUOTES, 'UTF-8') ?></textarea>
              </div>
            </div>

            <div class="form-actions">
              <button class="btn-primary" type="submit">Send message</button>
              <p class="form-note">Include enough detail so the team can respond without extra back-and-forth.</p>
            </div>
          </form>
        </article>
      </div>
    </section>

<?php include __DIR__ . '/includes/marketing_footer.php'; ?>
