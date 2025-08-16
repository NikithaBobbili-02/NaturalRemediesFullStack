<?php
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

// Get search parameters
$condition = isset($_GET['condition']) ? $_GET['condition'] : '';
$symptom = isset($_GET['symptom']) ? $_GET['symptom'] : '';
$herb = isset($_GET['herb']) ? $_GET['herb'] : '';
$age_group = isset($_GET['age_group']) ? $_GET['age_group'] : '';

// Build the SQL query
$sql = "SELECT * FROM remedies WHERE 1=1";

if (!empty($condition)) {
    $sql .= " AND condition_name LIKE '%" . $conn->real_escape_string($condition) . "%'";
}

if (!empty($symptom)) {
    $sql .= " AND (symptoms LIKE '%" . $conn->real_escape_string($symptom) . "%' OR tags LIKE '%" . $conn->real_escape_string($symptom) . "%')";
}

if (!empty($herb)) {
    $sql .= " AND herbs LIKE '%" . $conn->real_escape_string($herb) . "%'";
}

if (!empty($age_group)) {
    $sql .= " AND suitable_for LIKE '%" . $conn->real_escape_string($age_group) . "%'";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - Natural Remedies</title>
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
        
        /* Search results specific styles */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 20px;
        }
        
        .search-summary {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }
        
        .search-summary h2 {
            color: var(--primary-color);
            margin-bottom: 15px;
        }
        
        .search-params {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .search-param {
            background-color: #f0f7f4;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.9rem;
            color: var(--primary-color);
        }
        
        .back-btn {
            display: inline-block;
            background-color: var(--secondary-color);
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 0.9rem;
            transition: background-color 0.3s ease;
        }
        
        .back-btn:hover {
            background-color: var(--primary-color);
        }
        
        .results-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .remedy-card {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .remedy-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .remedy-img {
            height: 200px;
            overflow: hidden;
        }
        
        .remedy-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .remedy-card:hover .remedy-img img {
            transform: scale(1.1);
        }
        
        .remedy-content {
            padding: 25px;
        }
        
        .remedy-content h3 {
            color: var(--primary-color);
            margin-bottom: 10px;
        }
        
        .remedy-meta {
            display: flex;
            margin-bottom: 15px;
            font-size: 0.9rem;
            color: #666;
        }
        
        .remedy-meta div {
            margin-right: 15px;
            display: flex;
            align-items: center;
        }
        
        .remedy-meta span {
            margin-left: 5px;
        }
        
        .remedy-description {
            margin-bottom: 20px;
            font-size: 0.95rem;
        }
        
        .remedy-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 20px;
        }
        
        .remedy-tag {
            background-color: #f0f7f4;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            color: var(--primary-color);
        }
        
        .remedy-btn {
            display: inline-block;
            background-color: var(--secondary-color);
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 0.9rem;
            transition: background-color 0.3s ease;
        }
        
        .remedy-btn:hover {
            background-color: var(--primary-color);
        }
        
        .no-results {
            text-align: center;
            padding: 40px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .no-results h3 {
            color: var(--primary-color);
            margin-bottom: 15px;
        }
        
        .no-results p {
            margin-bottom: 20px;
        }
        
        /* Footer styles */
        footer {
            background-color: var(--primary-color);
            color: white;
            padding: 40px 0;
            margin-top: 50px;
        }
        
        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            padding: 0 20px;
        }
        
        .footer-section h3 {
            font-size: 1.2rem;
            margin-bottom: 20px;
            position: relative;
        }
        
        .footer-section h3::after {
            content: '';
            position: absolute;
            width: 50px;
            height: 2px;
            background-color: var(--accent-color);
            bottom: -10px;
            left: 0;
        }
        
        .footer-section p, .footer-section a {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 10px;
            display: block;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer-section a:hover {
            color: var(--accent-color);
        }
        
        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .social-icons a {
            color: white;
            font-size: 1.2rem;
            transition: color 0.3s ease;
        }
        
        .social-icons a:hover {
            color: var(--accent-color);
        }
        
        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 30px;
            color: rgba(255, 255, 255, 0.7);
        }
        
        /* Responsive styles */
        @media (max-width: 768px) {
            .search-params {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .remedy-meta {
                flex-direction: column;
            }
            
            .remedy-meta div {
                margin-bottom: 5px;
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
                <li><a href="login.html">Login</a></li>
            </ul>
            
            <a href="index.html" class="home-btn">Back to Home</a>
        </div>
    </header>
    
    <!-- Main Content -->
    <div class="container">
        <div class="search-summary">
            <h2>Search Results</h2>
            <div class="search-params">
                <?php if (!empty($condition)): ?>
                    <div class="search-param">Condition: <?php echo htmlspecialchars($condition); ?></div>
                <?php endif; ?>
                
                <?php if (!empty($symptom)): ?>
                    <div class="search-param">Symptom: <?php echo htmlspecialchars($symptom); ?></div>
                <?php endif; ?>
                
                <?php if (!empty($herb)): ?>
                    <div class="search-param">Herb: <?php echo htmlspecialchars($herb); ?></div>
                <?php endif; ?>
                
                <?php if (!empty($age_group)): ?>
                    <div class="search-param">Age Group: <?php echo htmlspecialchars($age_group); ?></div>
                <?php endif; ?>
            </div>
            
            <a href="findremedies.html" class="back-btn">Modify Search</a>
        </div>
        
        <?php if ($result->num_rows > 0): ?>
            <div class="results-grid">
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="remedy-card">
                        <div class="remedy-img">
                            <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="<?php echo htmlspecialchars($row['remedy_name']); ?>">
                        </div>
                        <div class="remedy-content">
                            <h3><?php echo htmlspecialchars($row['remedy_name']); ?></h3>
                            <div class="remedy-meta">
                                <div>
                                    <span>Condition: <?php echo htmlspecialchars($row['condition_name']); ?></span>
                                </div>
                                <div>
                                    <span>Difficulty: <?php echo htmlspecialchars($row['difficulty_level']); ?></span>
                                </div>
                            </div>
                            <p class="remedy-description"><?php echo htmlspecialchars($row['short_description']); ?></p>
                            <div class="remedy-tags">
                                <?php 
                                $tags = explode(',', $row['tags']);
                                foreach($tags as $tag): 
                                    $tag = trim($tag);
                                    if (!empty($tag)):
                                ?>
                                    <span class="remedy-tag"><?php echo htmlspecialchars($tag); ?></span>
                                <?php 
                                    endif;
                                endforeach; 
                                ?>
                            </div>
                            <a href="remedy_detail.php?id=<?php echo $row['id']; ?>" class="remedy-btn">View Details</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-results">
                <h3>No Remedies Found</h3>
                <p>We couldn't find any remedies matching your search criteria. Try broadening your search or explore our popular categories.</p>
                <a href="findremedies.html" class="back-btn">Back to Search</a>
            </div>
        <?php endif; ?>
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
    </script>
</body>
</html>

<?php
// Close connection
$conn->close();
?>