<?php
require_once '../config/database.php'; // adjust path if needed\


require_once '../api/config_api.php';

$message = '';
$messageType = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
$phone = htmlspecialchars($_POST['phone'] ?? '');
    $userMessage = htmlspecialchars($_POST['message'] ?? '');

    if ($name && $email  && $phone && $userMessage) {
        $stmt = $conn->prepare("INSERT INTO contact_us (full_name, email, phone, message) VALUES (?, ?,  ?,?)");
        if ($stmt) {
            $stmt->bind_param("ssss", $name, $email,$phone, $userMessage);
            if ($stmt->execute()) {
                $message = "Thank you for your message, $name! We'll get back to you soon.";
                $messageType = 'success';
            } else {
                $message = "Something went wrong. Please try again later.";
                $messageType = 'error';
            }
            $stmt->close();
        } else {
            $message = "Database error. Could not prepare statement.";
            $messageType = 'error';
        }
    } else {
        $message = 'Please fill in all required fields.';
        $messageType = 'error';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=0.5">
    <title>Contact Us - Travelers</title>
    <link rel="stylesheet" href="../assets/css/contact.css">
</head>
<body>
    
    <?php include '../includes/header.php'; ?>


    <main>
           
                <div class="hero-content">
                    <h1>Get In Touch</h1>
                    <p>We're here to help you with all your travel needs. Contact us today!</p>
                </div>
            </div>
        </section>

        <section class="contact-content">
            <div class="container">
                <div class="contact-wrapper">
                    <div class="contact-info">
                        <h2>Contact Information</h2>
                        
                            <div class="info-card">
                                <div class="info-icon"></div>
                                <h3>Call Us</h3>
                                <p>+977 9863202166</p>
                                <p>061-512324</p>
                            </div>
                            
                            <div class="info-card">
    <div class="info-icon"></div>
    <h3>Visit us</h3>
     <p>3 no gate Miruwa  </p>
    <p>Pokhara City, HC 12345</p>
   <!-- Map inside Office Hours card -->
    <div class="map-card" style="margin-top: 15px; height: 250px; border-radius: 10px;">
        <div id="map" style="width:100%; height:100%; border-radius:10px;"></div>
    </div>
</div></div>

                    <div class="contact-form-section">
                        <h2>Send Us a Message</h2>
                        
                        <?php if ($message): ?>
                            <div class="message <?php echo $messageType; ?>">
                                <?php echo $message; ?>
                            </div>
                        <?php endif; ?>
                      <form class="contact-form" method="POST" action="">
    <div class="form-group">
        <label for="name">Full Name *</label>
        <input type="text" id="name" name="name" required placeholder="Enter your full name">
    </div>

    <div class="form-group">
        <label for="email">Email Address *</label>
        <input type="email" id="email" name="email" required placeholder="Enter your email">
    </div>

    <div class="form-group">
        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" name="phone" placeholder=" +977 9XXXXXXXX">
    </div>

    <div class="form-group">
        <label for="message">Message *</label>
        <textarea id="message" name="message" rows="6" required placeholder="Please describe your inquiry or concern..."></textarea>
    </div>

    <button type="submit" class="btn-primary">Send Message</button>
</form>
</div>
</div>

      <section class="faq">
    <div class="container">
        <h2>Frequently Asked Questions</h2>
     
          


    <div class="faq-container">
      <?php 
      $faqs = [
          ["What is the best time to travel ?", "The best time is during spring (March to May) and autumn (September to November) when the weather is clear and ideal for sightseeing and trekking."],
          ["Do I need permits for trekking in Nepal?", "Yes, most trekking regions like Annapurna and Everest require permits. Trekking agencies usually arrange these permits for you."],
          ["What is the best way to travel within Nepal?", "You can use public buses, tourist buses, private cars, or domestic flights depending on the distance and comfort level you prefer."],
          ["How can I book hotels or guesthouses?", "You can book online via travel platforms or directly through local guesthouses. Booking in advance is recommended during peak tourist seasons."],
          ["Are there any safety precautions?", "Always be cautious in crowded places, secure your belongings, respect local customs, and follow the guidance of local authorities or guides."],

      ];
      foreach($faqs as $faq): ?>
        <div class="faq-item">
          <div class="faq-question">
            <h3><?= $faq[0] ?></h3>
            <span class="faq-toggle">+</span>
          </div>
          <div class="faq-answer">
            <p><?= $faq[1] ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<script>
// FAQ Accordion
// Select all FAQ questions and answers
document.querySelectorAll('.faq-question').forEach(btn => {
    btn.addEventListener('click', () => {
        const item = btn.parentElement; // clicked faq-item
        const ans = btn.nextElementSibling; // answer of clicked question

        // Toggle only this question
        if (item.classList.contains('active')) {
            item.classList.remove('active');
            ans.style.maxHeight = null;
        } else {
            item.classList.add('active');
            ans.style.maxHeight = ans.scrollHeight + "px";
        }
    });
});


</script>

                   
    </main>

     <?php include '../includes/include/footer.php'; ?>

    <script src="../assets/js/api.js"></script>
</main>
<script src="https://maps.googleapis.com/maps/api/js?key=<?php echo GOOGLE_MAPS_API_KEY; ?>&callback=initMap" async defer></script>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
  