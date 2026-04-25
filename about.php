<?php
require_once 'auth.php';


// about.php - About Us Page
// This page provides information about JusticeBridge organization

// Page metadata for SEO
$pageTitle = "About JusticeBridge | Our Mission & Leadership";
$pageDescription = "Learn about JusticeBridge's mission to bridge the gap between citizens and justice institutions through transparency, technology, and trust.";
$pageKeywords = "justice, transparency, legal aid, about us, mission, leadership";

// Team member data (in production, this would come from a database)
$teamMembers = [
    [
        "name" => "Dr. Anjali Sharma",
        "position" => "Founder & Executive Director",
        "bio" => "Former Supreme Court advocate with 20+ years of experience in constitutional law.",
        "image" => "https://images.unsplash.com/photo-1560250097-0b93528c311a?w=300&h=300&fit=crop",
        "social" => ["linkedin" => "#", "twitter" => "#"]
    ],
    [
        "name" => "Vikram Mehta",
        "position" => "Head of Legal Operations",
        "bio" => "Expert in legal process optimization and digital justice delivery systems.",
        "image" => "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=300&h=300&fit=crop",
        "social" => ["linkedin" => "#", "twitter" => "#"]
    ],
    [
        "name" => "Priya Nair",
        "position" => "Technology Director",
        "bio" => "Leading digital transformation in legal tech with over 15 years of experience.",
        "image" => "https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=300&h=300&fit=crop",
        "social" => ["linkedin" => "#", "twitter" => "#"]
    ],
    [
        "name" => "Rajesh Khanna",
        "position" => "Policy Advisor",
        "bio" => "Former government advisor specializing in judicial reforms and policy making.",
        "image" => "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=300&h=300&fit=crop",
        "social" => ["linkedin" => "#", "twitter" => "#"]
    ]
];

// Core values data
$coreValues = [
    [
        "icon" => "fa-eye",
        "title" => "Transparency",
        "description" => "Every step of the complaint process is visible and accountable to the public. We believe in open communication and complete visibility."
    ],
    [
        "icon" => "fa-bolt",
        "title" => "Efficiency",
        "description" => "Fast resolution tracking and real-time updates on complaint status. Streamlined processes for quicker justice delivery."
    ],
    [
        "icon" => "fa-handshake",
        "title" => "Accessibility",
        "description" => "Free and easy-to-use platform accessible to all citizens regardless of background, location, or technical expertise."
    ],
    [
        "icon" => "fa-shield-alt",
        "title" => "Security",
        "description" => "Your data is protected with industry-standard encryption and privacy measures. Complete confidentiality guaranteed."
    ]
];

// Milestones data
$milestones = [
    ["year" => "2022", "title" => "Foundation", "description" => "JusticeBridge was founded with a vision for transparent justice"],
    ["year" => "2023", "title" => "First Resolution", "description" => "Successfully resolved first citizen complaint within 14 days"],
    ["year" => "2024", "title" => "Expansion", "description" => "Expanded operations to 24 districts across the nation"],
    ["year" => "2025", "title" => "Milestone", "description" => "Served over 5000 citizens with 98% satisfaction rate"]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="<?php echo $pageDescription; ?>">
    <meta name="keywords" content="<?php echo $pageKeywords; ?>">
    <meta name="author" content="JusticeBridge">
    <title><?php echo $pageTitle; ?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        /* Complete CSS for About Page - Full Screen */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html, body {
            width: 100%;
            min-height: 100vh;
            background: #f4f9f4;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            color: #1a2e2c;
            line-height: 1.6;
            display: flex;
            flex-direction: column;
        }
        
        :root {
            --primary-green: #2c7a4d;
            --primary-blue: #1e6f9f;
            --accent-yellow: #f5b042;
            --pure-white: #ffffff;
            --light-bg: #f4f9f4;
            --text-dark: #1a2e2c;
            --serif: 'Cormorant Garamond', serif;
            --sans: 'Inter', sans-serif;
        }
        
        /* Navbar */
        .navbar {
            background: var(--pure-white);
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            width: 100%;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .logo a {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-green);
            text-decoration: none;
            font-family: var(--serif);
        }
        
        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }
        
        .nav-links a {
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .nav-links a:hover,
        .nav-links a.active {
            color: var(--primary-blue);
        }
        
        /* Main Container */
        main {
            flex: 1;
            width: 100%;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem 5%;
        }
        
        /* Page Header */
        .page-header {
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 3px solid var(--accent-yellow);
            display: inline-block;
        }
        
        .page-header h1 {
            font-family: var(--serif);
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .page-header p {
            color: #666;
            font-size: 1rem;
        }
        
        /* About Hero Section */
        .about-hero {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--primary-blue) 100%);
            border-radius: 1.5rem;
            padding: 3rem;
            margin-bottom: 3rem;
            color: white;
            text-align: center;
        }
        
        .about-content h2 {
            font-family: var(--serif);
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        
        .about-content p {
            font-size: 1.1rem;
            line-height: 1.7;
            max-width: 800px;
            margin: 0 auto;
        }
        
        /* Values Grid */
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .value-card {
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }
        
        .value-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
        }
        
        .value-card i {
            font-size: 2.5rem;
            color: var(--primary-blue);
            margin-bottom: 1rem;
        }
        
        .value-card h3 {
            font-family: var(--serif);
            font-size: 1.5rem;
            margin-bottom: 0.8rem;
            color: var(--primary-green);
        }
        
        .value-card p {
            color: #666;
            line-height: 1.6;
        }
        
        /* Section Title */
        .section-title {
            text-align: center;
            font-size: 2rem;
            margin-bottom: 2rem;
            font-family: var(--serif);
            font-weight: 700;
            color: var(--text-dark);
            position: relative;
        }
        
        .section-title:after {
            content: '';
            display: block;
            width: 70px;
            height: 3px;
            background: var(--accent-yellow);
            margin: 0.8rem auto;
        }
        
        /* Team Section */
        .team-section {
            margin-bottom: 3rem;
        }
        
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }
        
        .team-card {
            background: white;
            border-radius: 1rem;
            overflow: hidden;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }
        
        .team-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
        }
        
        .team-card img {
            width: 100%;
            height: 280px;
            object-fit: cover;
        }
        
        .team-card h4 {
            font-family: var(--serif);
            font-size: 1.3rem;
            margin: 1rem 0 0.3rem;
            color: var(--primary-green);
        }
        
        .team-card p {
            color: #666;
            padding: 0 1rem 1rem;
            font-size: 0.9rem;
        }
        
        /* Milestones Section */
        .milestones-section {
            margin-bottom: 3rem;
        }
        
        .milestones-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 2rem;
        }
        
        .milestone-card {
            background: white;
            padding: 1.8rem;
            border-radius: 1rem;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            border-left: 4px solid var(--accent-yellow);
        }
        
        .milestone-card:hover {
            transform: translateX(5px);
        }
        
        .milestone-year {
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary-green);
            font-family: var(--serif);
            display: block;
        }
        
        .milestone-title {
            font-size: 1.2rem;
            font-weight: 700;
            margin: 0.5rem 0;
            color: var(--text-dark);
        }
        
        .milestone-description {
            color: #666;
            font-size: 0.9rem;
        }
        
        /* Stats Section */
        .stats-section {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--primary-blue) 100%);
            border-radius: 1.5rem;
            padding: 3rem;
            margin-bottom: 3rem;
            text-align: center;
            color: white;
        }
        
        .stats-grid-about {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .stat-item {
            background: rgba(255,255,255,0.12);
            padding: 1.5rem;
            border-radius: 1rem;
            backdrop-filter: blur(4px);
        }
        
        .stat-number-large {
            font-size: 2.8rem;
            font-weight: 800;
            font-family: var(--serif);
            display: block;
        }
        
        .stat-label-about {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 0.5rem;
        }
        
        /* Footer */
        .footer-section {
            background: var(--text-dark);
            color: #ccc;
            text-align: center;
            padding: 2.5rem 5%;
            margin-top: 3rem;
            width: 100%;
        }
        
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            text-align: left;
            margin-bottom: 2rem;
        }
        
        .footer-col h4 {
            color: white;
            font-family: var(--serif);
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }
        
        .footer-col ul {
            list-style: none;
        }
        
        .footer-col ul li {
            margin-bottom: 0.5rem;
        }
        
        .footer-col a {
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer-col a:hover {
            color: var(--accent-yellow);
        }
        
        .footer-col i {
            margin-right: 0.5rem;
            color: var(--accent-yellow);
        }
        
        hr {
            border-color: #444;
            margin: 1.5rem 0;
        }
        
        .copyright {
            font-size: 0.8rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                padding: 1rem 5%;
            }
            
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 1rem;
            }
            
            .container {
                padding: 1rem 5%;
            }
            
            .about-hero {
                padding: 2rem;
            }
            
            .page-header h1 {
                font-size: 2rem;
            }
            
            .values-grid,
            .team-grid,
            .milestones-grid {
                gap: 1.5rem;
            }
            
            .footer-grid {
                text-align: center;
                gap: 1.5rem;
            }
        }
        
        @media (max-width: 480px) {
            .about-content h2 {
                font-size: 1.5rem;
            }
            
            .stat-number-large {
                font-size: 2rem;
            }
            
            .section-title {
                font-size: 1.6rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo"><a href="index.php">JusticeBridge</a></div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="complaint.php">File Complaint</a></li>
            <li><a href="track.php">Track</a></li>
            <li><a href="feedback.php">Feedback</a></li>
            <li><a href="about.php" class="active">About</a></li>
        </ul>
    </nav>
    
    <main>
        <div class="container">
            <!-- Page Header -->
            <div class="page-header">
                <h1>About JusticeBridge</h1>
                <p>Our mission is to bridge the gap between citizens and justice institutions</p>
            </div>
            
            <!-- About Hero Section -->
            <div class="about-hero">
                <div class="about-content">
                    <h2>Our Mission</h2>
                    <p>To bridge the gap between citizens and justice institutions through transparency, technology, and trust. We believe that every citizen deserves access to a fair and transparent justice system. JusticeBridge was founded with the vision of making justice accessible, accountable, and efficient for all.</p>
                </div>
            </div>
            
            <!-- Core Values - Dynamic PHP Loop -->
            <div class="values-grid">
                <?php foreach ($coreValues as $value): ?>
                <div class="value-card">
                    <i class="fas <?php echo $value['icon']; ?>"></i>
                    <h3><?php echo htmlspecialchars($value['title']); ?></h3>
                    <p><?php echo htmlspecialchars($value['description']); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Impact Statistics -->
            <div class="stats-section">
                <h2 style="font-family: var(--serif); margin-bottom: 1rem;">Our Impact</h2>
                <div class="stats-grid-about">
                    <div class="stat-item">
                        <span class="stat-number-large">5000+</span>
                        <div class="stat-label-about">Citizens Served</div>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number-large">98%</span>
                        <div class="stat-label-about">Satisfaction Rate</div>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number-large">24</span>
                        <div class="stat-label-about">Partner Districts</div>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number-large">14</span>
                        <div class="stat-label-about">Avg Resolution Days</div>
                    </div>
                </div>
            </div>
            
            <!-- Milestones Section - Dynamic PHP Loop -->
            <div class="milestones-section">
                <h2 class="section-title">Our Journey</h2>
                <div class="milestones-grid">
                    <?php foreach ($milestones as $milestone): ?>
                    <div class="milestone-card">
                        <span class="milestone-year"><?php echo $milestone['year']; ?></span>
                        <div class="milestone-title"><?php echo htmlspecialchars($milestone['title']); ?></div>
                        <div class="milestone-description"><?php echo htmlspecialchars($milestone['description']); ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Team Section - Dynamic PHP Loop -->
            <div class="team-section">
                <h2 class="section-title">Our Leadership</h2>
                <div class="team-grid">
                    <?php foreach ($teamMembers as $member): ?>
                    <div class="team-card">
                        <img src="<?php echo htmlspecialchars($member['image']); ?>" alt="<?php echo htmlspecialchars($member['name']); ?>">
                        <h4><?php echo htmlspecialchars($member['name']); ?></h4>
                        <p><?php echo htmlspecialchars($member['position']); ?></p>
                        <?php if (isset($member['bio'])): ?>
                        <p style="font-size: 0.8rem; padding: 0 1rem 1rem;"><?php echo htmlspecialchars($member['bio']); ?></p>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </main>
    
    <!-- Footer -->
    <footer class="footer-section">
        <div class="footer-inner">
            <div class="footer-grid">
                <div class="footer-col">
                    <h4>JusticeBridge</h4>
                    <p>Empowering citizens through transparency and accountability</p>
                </div>
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="complaint.php">File Complaint</a></li>
                        <li><a href="track.php">Track Status</a></li>
                        <li><a href="dashboard.php">Dashboard</a></li>
                        <li><a href="about.php">About Us</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Contact</h4>
                    <p><i class="fas fa-envelope"></i> support@justicebridge.org</p>
                    <p><i class="fas fa-phone"></i> +91 1800 123 4567</p>
                    <p><i class="fas fa-map-marker-alt"></i> New Delhi, India</p>
                </div>
                <div class="footer-col">
                    <h4>Follow Us</h4>
                    <p><i class="fab fa-twitter"></i> <a href="#">Twitter</a></p>
                    <p><i class="fab fa-facebook"></i> <a href="#">Facebook</a></p>
                    <p><i class="fab fa-linkedin"></i> <a href="#">LinkedIn</a></p>
                </div>
            </div>
            <hr>
            <p class="copyright">&copy; <?php echo date('Y'); ?> JusticeBridge — transparency, accountability, action</p>
        </div>
    </footer>
    
    <!-- Simple JS for any client-side interactions -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add any interactive features here
            console.log('About page loaded with PHP backend');
        });
    </script>
</body>
</html>