<footer>
    <style>
        footer {
            background: #1c1c1c;
            color: #ddd;
            padding: 1.5rem 1rem;
            font-family: 'Times New Roman', Times, serif;
            font-size: 13px;
        }

        .footer-content {
            max-width: 1000px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
        }

        .footer-section h4 {
            color: #e6b05aff;;
            margin-bottom: 0.5rem;
            font-size: 15px;
        }

        .footer-section p,
        .footer-section a,
        .footer-section li {
            color: #aaa;
            line-height: 1.4;
            font-size: 13px;
        }

        .footer-section ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-section ul li {
            margin-bottom: 0.3rem;
        }

        .footer-section a {
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-section a:hover {
            color: #e6b05aff;
        }

        .newsletter-form {
            display: flex;
            gap: 5px;
            flex-direction: column;
        }

        .newsletter-form input[type="email"] {
            padding: 8px;
            font-size: 12px;
            border-radius: 3px;
            border: none;
        }

        .newsletter-form button {
            padding: 8px;
            font-size: 12px;
            background-color: white;
            color: #1c1c1c;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .newsletter-form button:hover {
            background-color: #e6b05aff;;
        }

        .footer-bottom {
            text-align: center;
            margin-top: 1rem;
            border-top: 1px solid #444;
            padding-top: 1rem;
            color: #888;
            font-size: 12px;
        }

        .newsletter-message {
            margin-top: 10px;
            padding: 10px;
            border-radius: 3px;
            font-size: 13px;
        }

        .newsletter-message.success {
            background-color: #2ecc71;
            color: white;
        }

        .newsletter-message.error {
            background-color: #e74c3c;
            color: white;
        }
    </style>

    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h4>Travelers</h4>
                <p>Your gateway to unforgettable journeys. Discover new places, cultures, and adventures with us.</p>
            </div>

            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="../../../index.php">Home</a></li>
                    <li><a href="../../pages/about.php">About Us</a></li>
                    <li><a href="../../pages/contactus.php">Contact</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h4>Contact Info</h4>
                <p>Email: travelers@gmail.com</p>
                <p>Phone: +977 9863202166</p>
                <p>Location: 3 No. Gate, Miruwa, Pokhara</p>
            </div>

            <div class="footer-section newsletter">
                <h4>Subscribe</h4>
                <p>Get travel tips and exclusive offers.</p>

                <?php
                $type = "success";
                if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["email"])) {
                    $email = trim($_POST["email"]);
                    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $message = "Thank you! You've subscribed.";
                        $type = "success";
                    } else {
                        $message = "Invalid email. Try again.";
                        $type = "error";
                    }
                }
                ?>

                <?php if (!empty($message)): ?>
                    <div class="newsletter-message <?= $type ?>"><?= htmlspecialchars($message); ?></div>
                <?php endif; ?>

                <form action="#" method="post" class="newsletter-form">
                    <input type="email" name="email" placeholder="Your email" required>
                    <button type="submit">Subscribe</button>
                </form>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?php echo date("Y"); ?> Travelers. All rights reserved.</p>
        </div>
    </div>
</footer>
