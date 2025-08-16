<?php
// Start session for login functionality
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "natural_remedies";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle message submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['message'])) {
    $message = trim($_POST['message']);
    
    if (!empty($message)) {
        // Get user ID if logged in, otherwise set to NULL
        $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : "NULL";
        
        // Prepare and execute the query
        $stmt = $conn->prepare("INSERT INTO chat_messages (user_id, message, is_admin) VALUES (?, ?, 0)");
        $stmt->bind_param("is", $user_id, $message);
        $stmt->execute();
        
        // Generate auto-response based on keywords in the message
        $auto_response = generateAutoResponse($message);
        
        if ($auto_response) {
            // Insert auto-response from herbal assistant
            $stmt = $conn->prepare("INSERT INTO chat_messages (user_id, message, is_admin) VALUES (NULL, ?, 1)");
            $stmt->bind_param("s", $auto_response);
            $stmt->execute();
        }
        
        // Redirect to prevent form resubmission
        header("Location: chat.php");
        exit();
    }
}

// Function to generate auto-responses based on keywords
function generateAutoResponse($message) {
    $message = strtolower($message);
    
    // Check for common keywords and return appropriate responses
    if (strpos($message, "hello") !== false || strpos($message, "hi") !== false || strpos($message, "hey") !== false) {
        return "Hello! Welcome to Natural Remedies Chat. How can I assist you with herbal remedies today?";
    }
    
    if (strpos($message, "cold") !== false || strpos($message, "flu") !== false || strpos($message, "cough") !== false) {
        return "For cold and flu symptoms, consider herbs like Echinacea, Elderberry, and Ginger. These can help boost your immune system and reduce symptoms. Would you like more specific information?";
    }
    
    if (strpos($message, "sleep") !== false || strpos($message, "insomnia") !== false) {
        return "Having trouble sleeping? Herbs like Valerian Root, Chamomile, Lavender, and Passionflower can help promote relaxation and better sleep. Try them as a tea before bedtime.";
    }
    
    if (strpos($message, "stress") !== false || strpos($message, "anxiety") !== false) {
        return "For stress and anxiety, adaptogenic herbs like Ashwagandha, Holy Basil, and Rhodiola can be very effective. Nervines like Lemon Balm and Skullcap are also helpful for immediate calming.";
    }
    
    if (strpos($message, "pain") !== false || strpos($message, "inflammation") !== false || strpos($message, "arthritis") !== false) {
        return "For pain and inflammation, consider anti-inflammatory herbs like Turmeric, Ginger, and Boswellia. White Willow Bark is nature's aspirin and can help with pain relief.";
    }
    
    if (strpos($message, "digest") !== false || strpos($message, "stomach") !== false || strpos($message, "nausea") !== false) {
        return "For digestive issues, herbs like Peppermint, Ginger, Fennel, and Chamomile can help soothe the digestive tract and reduce symptoms like bloating, gas, and nausea.";
    }
    
    // Default response if no keywords match
    return "Thank you for your message. Our herbal experts will review it and get back to you soon. In the meantime, feel free to explore our Herbal Guide for more information.";
}

// Get chat messages
$sql = "SELECT chat_messages.*, users.username 
        FROM chat_messages 
        LEFT JOIN users ON chat_messages.user_id = users.id 
        ORDER BY created_at ASC 
        LIMIT 50";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat - Natural Remedies</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Common styles from header.php */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        :root {
            --primary-color: #4a7c59;
            --secondary-color: #8cb369;
            --accent-color: #f4e285;
            --text-color: #333;
            --light-bg: #f9f9f9;
            --white: #ffffff;
        }
        
        body {
            background-color: var(--light-bg);
            color: var(--text-color);
            line-height: 1.6;
        }
        
        .header {
            background-color: var(--white);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
        }
        
        .logo {
            display: flex;
            align-items: center;
        }
        
        .logo img {
            height: 40px;
            margin-right: 10px;
        }
        
        .logo h1 {
            color: var(--primary-color);
            font-size: 1.5rem;
            font-weight: 700;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
        }
        
        .nav-links li {
            margin-left: 25px;
        }
        
        .nav-links a {
            text-decoration: none;
            color: var(--text-color);
            font-weight: 500;
            transition: color 0.3s ease;
            position: relative;
        }
        
        .nav-links a:hover {
            color: var(--primary-color);
        }
        
        .nav-links a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background-color: var(--primary-color);
            bottom: -5px;
            left: 0;
            transition: width 0.3s ease;
        }
        
        .nav-links a:hover::after {
            width: 100%;
        }
        
        .home-btn {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 20px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        
        .home-btn:hover {
            background-color: var(--secondary-color);
        }
        
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--primary-color);
        }
        
        @media (max-width: 768px) {
            .nav-links {
                display: none;
                position: absolute;
                top: 70px;
                left: 0;
                width: 100%;
                background-color: var(--white);
                flex-direction: column;
                padding: 20px;
                box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
            }
            
            .nav-links.active {
                display: flex;
            }
            
            .nav-links li {
                margin: 10px 0;
            }
            
            .mobile-menu-btn {
                display: block;
            }
        }
        
        /* Chat page specific styles */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
            display: grid;
            grid-template-columns: 3fr 1fr;
            gap: 30px;
        }
        
        .chat-section {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 80vh;
        }
        
        .chat-header {
            background-color: var(--primary-color);
            color: white;
            padding: 15px 20px;
            display: flex;
            align-items: center;
        }
        
        .chat-header h2 {
            font-size: 1.3rem;
            margin-left: 10px;
        }
        
        .chat-icon {
            font-size: 1.5rem;
        }
        
        .chat-messages {
            flex-grow: 1;
            padding: 20px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .message {
            max-width: 70%;
            padding: 12px 15px;
            border-radius: 10px;
            position: relative;
            line-height: 1.5;
            font-size: 0.95rem;
        }
        
        .message.user {
            align-self: flex-end;
            background-color: #e7f5e8;
            border-bottom-right-radius: 0;
        }
        
        .message.assistant {
            align-self: flex-start;
            background-color: #f0f0f0;
            border-bottom-left-radius: 0;
        }
        
        .message-info {
            font-size: 0.8rem;
            color: #777;
            margin-top: 5px;
        }
        
        .message.user .message-info {
            text-align: right;
        }
        
        .chat-form {
            padding: 15px;
            border-top: 1px solid #eee;
            display: flex;
            gap: 10px;
        }
        
        .chat-input {
            flex-grow: 1;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 25px;
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.3s ease;
        }
        
        .chat-input:focus {
            border-color: var(--primary-color);
        }
        
        .chat-submit {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 0 20px;
            border-radius: 25px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            font-weight: 500;
        }
        
        .chat-submit:hover {
            background-color: var(--secondary-color);
        }
        
        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }
        
        .sidebar-widget {
            background-color: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .sidebar-widget h3 {
            color: var(--primary-color);
            margin-bottom: 15px;
            position: relative;
            padding-bottom: 10px;
        }
        
        .sidebar-widget h3::after {
            content: '';
            position: absolute;
            width: 50px;
            height: 2px;
            background-color: var(--secondary-color);
            bottom: 0;
            left: 0;
        }
        
        .popular-topics {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
        .topic-btn {
            background-color: #f0f7f4;
            padding: 10px 15px;
            border-radius: 5px;
            text-align: left;
            cursor: pointer;
            transition: background-color 0.3s ease;
            border: none;
            font-size: 0.9rem;
            color: var(--text-color);
        }
        
        .topic-btn:hover {
            background-color: #e0efe4;
        }
        
        .herb-of-day {
            text-align: center;
        }
        
        .herb-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            overflow: hidden;
            margin: 0 auto 15px;
            border: 3px solid var(--secondary-color);
        }
        
        .herb-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .herb-name {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .herb-desc {
            font-size: 0.9rem;
            margin-bottom: 15px;
        }
        
        .herb-link {
            display: inline-block;
            background-color: var(--secondary-color);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 0.9rem;
            transition: background-color 0.3s ease;
        }
        
        .herb-link:hover {
            background-color: var(--primary-color);
        }
        
        .login-prompt {
            text-align: center;
            padding: 20px;
            background-color: #f9f5e3;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .login-prompt p {
            margin-bottom: 15px;
            font-size: 0.95rem;
        }
        
        .login-link {
            display: inline-block;
            background-color: var(--primary-color);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 0.9rem;
            transition: background-color 0.3s ease;
        }
        
        .login-link:hover {
            background-color: var(--secondary-color);
        }
        
        /* Responsive styles */
        @media (max-width: 992px) {
            .container {
                grid-template-columns: 1fr;
            }
            
            .message {
                max-width: 85%;
            }
        }
        
        @media (max-width: 768px) {
            .chat-section {
                height: 70vh;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="nav-container">
            <div class="logo">
                <img src="images/logo.png" alt="Natural Remedies Logo">
                <h1>Natural Remedies</h1>
            </div>
            
            <button class="mobile-menu-btn">☰</button>
            
            <ul class="nav-links">
                <li><a href="index.html">Home</a></li>
                <li><a href="findremedies.html">Find Remedies</a></li>
                <li><a href="emergencyhelp.html">Emergency Help</a></li>
                <li><a href="herbalguide.html">Herbal Guide</a></li>
                <li><a href="chat.php">Chat</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li><a href="profile.php">My Profile</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.html">Login</a></li>
                <?php endif; ?>
            </ul>
            
            <a href="index.html" class="home-btn">Back to Home</a>
        </div>
    </header>
    
    <!-- Main Content -->
    <div class="container">
        <section class="chat-section">
            <div class="chat-header">
                <div class="chat-icon">💬</div>
                <h2>Herbal Wellness Chat</h2>
            </div>
            
            <div class="chat-messages">
                <!-- Welcome message -->
                <div class="message assistant">
                    <div class="message-content">
                        Welcome to Natural Remedies Chat! I'm your herbal wellness assistant. How can I help you today? Feel free to ask about herbs, remedies, or wellness practices.
                    </div>
                    <div class="message-info">Herbal Assistant • Today</div>
                </div>
                
                <?php
                // Display chat messages
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        $messageClass = $row['is_admin'] ? 'assistant' : 'user';
                        $name = $row['is_admin'] ? 'Herbal Assistant' : ($row['username'] ? $row['username'] : 'Guest');
                        $date = date('M j, g:i a', strtotime($row['created_at']));
                        
                        echo '<div class="message ' . $messageClass . '">';
                        echo '<div class="message-content">' . htmlspecialchars($row['message']) . '</div>';
                        echo '<div class="message-info">' . $name . ' • ' . $date . '</div>';
                        echo '</div>';
                    }
                }
                ?>
            </div>
            
            <?php if(!isset($_SESSION['user_id'])): ?>
            <div class="login-prompt">
                <p>For a personalized experience and to save your chat history, please log in or create an account.</p>
                <a href="login.html" class="login-link">Login / Sign Up</a>
            </div>
            <?php endif; ?>
            
            <form class="chat-form" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <input type="text" class="chat-input" name="message" placeholder="Type your message here..." required>
                <button type="submit" class="chat-submit">Send</button>
            </form>
        </section>
        
        <div class="sidebar">
            <div class="sidebar-widget">
                <h3>Popular Topics</h3>
                <div class="popular-topics">
                    <button class="topic-btn" onclick="setMessage('What herbs are good for immune support?')">Immune Support Herbs</button>
                    <button class="topic-btn" onclick="setMessage('What can I use for better sleep?')">Natural Sleep Remedies</button>
                    <button class="topic-btn" onclick="setMessage('How can I reduce stress naturally?')">Stress Relief</button>
                    <button class="topic-btn" onclick="setMessage('What herbs help with digestion?')">Digestive Health</button>
                    <button class="topic-btn" onclick="setMessage('Natural remedies for headaches?')">Headache Relief</button>
                </div>
            </div>
            
            <div class="sidebar-widget herb-of-day">
                <h3>Herb of the Day</h3>
                <div class="herb-img">
                    <img src="images/herbs/lemon-balm.jpg" alt="Lemon Balm">
                </div>
                <div class="herb-name">Lemon Balm</div>
                <p class="herb-desc">A calming herb that reduces anxiety, promotes sleep, and supports digestive health.</p>
                <a href="herbalguide.html" class="herb-link">Learn More</a>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h3>Natural Remedies</h3>
                <p>Your trusted source for holistic wellness and natural healing solutions.</p>
                <div class="social-icons">
                    <a href="#"><span>Facebook</span></a>
                    <a href="#"><span>Instagram</span></a>
                    <a href="#"><span>Twitter</span></a>
                    <a href="#"><span>Pinterest</span></a>
                </div>
            </div>
            
            <div class="footer-section">
                <h3>Quick Links</h3>
                <a href="index.html">Home</a>
                <a href="findremedies.html">Find Remedies</a>
                <a href="emergencyhelp.html">Emergency Help</a>
                <a href="herbalguide.html">Herbal Guide</a>
                <a href="chat.php">Chat</a>
            </div>
            
            <div class="footer-section">
                <h3>Categories</h3>
                <a href="diet.html">Diet & Nutrition</a>
                <a href="fitness.html">Fitness & Movement</a>
                <a href="holistic.html">Holistic Practices</a>
                <a href="healthyage.html">Healthy Aging</a>
                <a href="mental.html">Mental Wellness</a>
            </div>
            
            <div class="footer-section">
                <h3>Contact Us</h3>
                <p>Email: info@naturalremedies.com</p>
                <p>Phone: (555) 123-4567</p>
                <p>Address: 123 Herbal Way, Wellness City</p>
            </div>
        </div>
        
        <div class="copyright">
            <p>&copy; 2023 Natural Remedies & Holistic Wellness. All rights reserved.</p>
        </div>
    </footer>
    
    <script>
        // Mobile menu toggle
        document.querySelector('.mobile-menu-btn').addEventListener('click', function() {
            document.querySelector('.nav-links').classList.toggle('active');
        });
        
        // Function to set message from topic buttons
        function setMessage(message) {
            document.querySelector('.chat-input').value = message;
            document.querySelector('.chat-input').focus();
        }
        
        // Auto-scroll to bottom of chat
        function scrollToBottom() {
            const chatMessages = document.querySelector('.chat-messages');
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
        
        // Call scroll function when page loads
        window.onload = scrollToBottom;
    </script>
</body>
</html>
