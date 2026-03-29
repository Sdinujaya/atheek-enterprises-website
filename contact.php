<?php
require __DIR__ . "/config/db.php";
include __DIR__ . "/includes/header.php";

$success = "";
$error = "";

$pref_subject = $_GET['subject'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $subject = trim($_POST['subject'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $comment = trim($_POST['comment'] ?? '');

  if ($name === '' || $email === '' || $subject === '' || $comment === '') {
    $error = "Please fill all required fields.";
  } else {
    $stmt = $conn->prepare("INSERT INTO inquiries (name, email, subject, phone, comment) VALUES (:n,:e,:s,:p,:c)");
    $stmt->execute([
      ':n' => $name,
      ':e' => $email,
      ':s' => $subject,
      ':p' => $phone,
      ':c' => $comment
    ]);
    $success = "Thanks! Your inquiry has been sent.";
  }
}
?>

<h1>Contact / Inquiry</h1>

<?php if($success): ?>
  <div class="card" style="border-color:rgba(47,107,255,0.35); background:rgba(47,107,255,0.08);">
    <?php echo htmlspecialchars($success); ?>
  </div>
<?php endif; ?>

<?php if($error): ?>
  <div class="card" style="border-color:rgba(255,59,48,0.35); background:rgba(255,59,48,0.08);">
    <?php echo htmlspecialchars($error); ?>
  </div>
<?php endif; ?>

<!-- Contact layout: Form + Office Info -->
<div class="contact-grid" style="margin-top:16px;">

  <!-- LEFT: Form -->
  <div class="card">
    <h3 style="margin-bottom:10px;">Send us a message</h3>

    <form class="form" method="POST">
      <input name="name" placeholder="Your Name *" required>
      <input name="email" type="email" placeholder="Email *" required>
      <input name="subject" placeholder="Subject *" value="<?php echo htmlspecialchars($pref_subject); ?>" required>
      <input name="phone" placeholder="Phone (optional)">
      <textarea name="comment" placeholder="Your Message *" required></textarea>
      <button class="btn" type="submit" style="width:100%;">Send</button>
    </form>
  </div>

  <!-- RIGHT: Office Info + Map -->
  <div class="card">
    <h3 style="margin-bottom:10px;">Our Office</h3>

    <div class="contact-info">
      <div class="info-row">
        <div class="info-label">Hotline</div>
        <div class="info-value">011 266 4979</div>
      </div>

      <div class="info-row">
        <div class="info-label">Mobile</div>
        <div class="info-value">+94 72 410 1005 / +94 72 155 0555</div>
      </div>

      <div class="info-row">
        <div class="info-label">Email</div>
        <div class="info-value">
          <a href="mailto:atheekenterprisescmb@gmail.com">atheekenterprisescmb@gmail.com</a>
        </div>
      </div>
    </div>

    <div class="map-wrap" style="margin-top:14px;">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d247.544829322626!2d79.86494938887424!3d6.924361526852465!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2s!5e0!3m2!1sen!2slk!4v1773509935801!5m2!1sen!2slk"
        width="600" height="450"
        style="border:0;"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>
  </div>

</div>

<?php include __DIR__ . "/includes/footer.php"; ?>