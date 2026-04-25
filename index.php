<?php
require_once 'db.php';
require_once 'auth.php';
// Get dynamic data
$systemStats = getSystemStats($conn);
$recentComplaints = getRecentComplaints($conn);
$testimonials = getTestimonials($conn);
$counterStats = getCounterStats($conn);

// Handle newsletter subscription
$newsletterMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subscribe'])) {
    $email = $_POST['newsletter_email'] ?? '';
    $result = subscribeEmail($conn, $email);
    $newsletterMsg = $result['message'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="JusticeBridge - Empowering citizens through transparency and accountability in the justice system">
    <meta name="keywords" content="justice, complaint, transparency, legal aid, citizen rights">
    <meta name="author" content="JusticeBridge">
    <title>JusticeBridge | Empowering Fairness & Transparency</title>
    
    <!-- Fonts - Serif Fonts for Elegance -->
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        /* COMPLETE FULL SCREEN RESET - NO UNWANTED SPACES */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html, body {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #f4f9f4;
            color: #1a2e2c;
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        /* CSS Variables */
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
        
        /* Navbar - Full Width */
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
        
        /* Main Content - No Extra Spacing */
        main {
            flex: 1;
            width: 100%;
        }
        
        /* Container - Full Width with Proper Padding */
        .container {
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 0;
        }
        
        /* Inner Content Wrapper */
        .content-wrapper {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 5%;
        }
        
        /* Hero Section - Full Width No Gaps */
        .hero-section {
            position: relative;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.55)), url('https://images.unsplash.com/photo-1589829545856-d10d557cf95f?w=1920&h=800&fit=crop') center/cover no-repeat;
            width: 100%;
            padding: 5rem 5%;
            margin: 0;
            text-align: center;
            color: var(--pure-white);
        }
        
        .hero-content h1 {
            font-size: clamp(2.5rem, 8vw, 5rem);
            font-weight: 800;
            font-family: var(--serif);
            margin-bottom: 1rem;
        }
        
        .hero-tagline {
            font-size: clamp(1.2rem, 3vw, 1.8rem);
            margin-bottom: 1rem;
            font-weight: 500;
        }
        
        .hero-desc {
            font-size: 1rem;
            max-width: 700px;
            margin: 1rem auto;
            line-height: 1.7;
        }
        
        .hero-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
            flex-wrap: wrap;
        }
        
        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 3rem;
            flex-wrap: wrap;
        }
        
        .hero-stats .stat-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            padding: 1rem 2rem;
            border-radius: 1rem;
            text-align: center;
            min-width: 130px;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary-green);
            font-family: var(--serif);
            display: block;
        }
        
        .stat-label {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
            color: var(--text-dark);
        }
        
        /* Announcement Bar */
        .announcement-bar {
            background: linear-gradient(90deg, var(--primary-green), var(--primary-blue));
            color: white;
            padding: 0.8rem;
            text-align: center;
            font-weight: 500;
            width: 100%;
        }
        
        /* Section Common Styles */
        section {
            width: 100%;
        }
        
        .section-padding {
            padding: 4rem 5%;
        }
        
        .section-title {
            text-align: center;
            font-size: clamp(1.8rem, 4vw, 2.5rem);
            margin-bottom: 2.5rem;
            font-family: var(--serif);
            font-weight: 700;
            color: var(--text-dark);
        }
        
        .section-title:after {
            content: '';
            display: block;
            width: 70px;
            height: 3px;
            background: var(--accent-yellow);
            margin: 0.8rem auto;
        }
        
        /* Image Cards Grid */
        .image-card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .image-card {
            background: white;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .image-card:hover {
            transform: translateY(-8px);
        }
        
        .image-card-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }
        
        .image-card-content {
            padding: 1.5rem;
            flex: 1;
        }
        
        .image-card-content h3 {
            font-family: var(--serif);
            font-size: 1.4rem;
            margin-bottom: 0.5rem;
            color: var(--primary-green);
        }
        
        .image-card-content p {
            color: #555;
            line-height: 1.6;
        }
        
        /* Stats Counter Section */
        .stats-counter-section {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--primary-blue) 100%);
            color: white;
            text-align: center;
        }
        
        .counter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
        }
        
        .counter-item {
            background: rgba(255,255,255,0.12);
            padding: 1.5rem;
            border-radius: 1rem;
        }
        
        .counter-number {
            font-size: 2.8rem;
            font-weight: 800;
            font-family: var(--serif);
        }
        
        .counter-label {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 0.5rem;
        }
        
        /* Resources Section */
        .resources-section {
            background: white;
            border-radius: 1rem;
        }
        
        .resources-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
        }
        
        .resource-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            border-bottom: 1px solid #eee;
        }
        
        .resource-icon {
            width: 55px;
            height: 55px;
            background: var(--light-bg);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-blue);
            font-size: 1.4rem;
            flex-shrink: 0;
        }
        
        .resource-text h4 {
            font-family: var(--serif);
            font-size: 1.2rem;
            margin-bottom: 0.3rem;
            color: var(--primary-green);
        }
        
        .resource-text p {
            color: #666;
            font-size: 0.85rem;
        }
        
        /* Process Timeline */
        .process-section {
            background: linear-gradient(135deg, #e8f3ec, #d9e9f0);
        }
        
        .timeline {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1.5rem;
        }
        
        .timeline-step {
            flex: 1;
            text-align: center;
            min-width: 180px;
            padding: 1.2rem;
            background: rgba(255,255,255,0.7);
            border-radius: 1rem;
        }
        
        .step-number {
            width: 60px;
            height: 60px;
            background: var(--primary-green);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            margin: 0 auto 1rem;
            font-family: var(--serif);
        }
        
        .timeline-step h4 {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            color: var(--primary-green);
        }
        
        .timeline-step p {
            font-size: 0.85rem;
            color: #555;
        }
        
        /* Features Grid */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 2rem;
        }
        
        .feature-card {
            background: white;
            padding: 1.8rem;
            border-radius: 1rem;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        
        .feature-card i {
            font-size: 2.5rem;
            color: var(--primary-blue);
            margin-bottom: 1rem;
        }
        
        .feature-card h3 {
            font-family: var(--serif);
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
        }
        
        .feature-card p {
            color: #666;
            font-size: 0.9rem;
        }
        
        .feature-link {
            display: inline-block;
            margin-top: 1rem;
            color: var(--primary-blue);
            font-weight: 600;
            text-decoration: none;
            font-size: 0.9rem;
        }
        
        /* Testimonial Section */
        .testimonial-slider {
            background: white;
            padding: 2.5rem;
            text-align: center;
            border-radius: 1rem;
        }
        
        .testimonial-title {
            font-family: var(--serif);
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
        }
        
        .testimonial-content {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .testimonial-text {
            font-size: 1.1rem;
            font-style: italic;
            line-height: 1.7;
            color: #444;
            margin-bottom: 1rem;
        }
        
        .testimonial-author {
            font-weight: 700;
            color: var(--primary-green);
        }
        
        .testimonial-rating {
            color: var(--accent-yellow);
            margin-top: 0.5rem;
            letter-spacing: 2px;
        }
        
        .testimonial-dots {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 1.5rem;
        }
        
        .dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #ccc;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .dot.active {
            background: var(--primary-green);
            width: 25px;
            border-radius: 5px;
        }
        
        /* Trust Badges */
        .trust-badge {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            flex-wrap: wrap;
        }
        
        .badge-item {
            background: white;
            padding: 0.8rem 1.5rem;
            border-radius: 2rem;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            font-weight: 600;
            font-size: 0.85rem;
        }
        
        .badge-item i {
            color: var(--accent-yellow);
            margin-right: 0.5rem;
        }
        
        /* Recent Section */
        .recent-section {
            background: white;
            padding: 1.5rem;
            border-radius: 1rem;
        }
        
        .recent-section h3 {
            font-family: var(--serif);
            font-size: 1.4rem;
            margin-bottom: 1rem;
        }
        
        .complaint-preview-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.8rem;
            border-bottom: 1px solid #eee;
        }
        
        .complaint-preview-item span:first-child {
            font-weight: 500;
        }
        
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 2rem;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-verified { background: #dbeafe; color: #1e40af; }
        .status-in_review { background: #e0e7ff; color: #3730a3; }
        .status-in_progress { background: #c7d2fe; color: #312e81; }
        .status-resolved { background: #d1fae5; color: #065f46; }
        .status-rejected { background: #fee2e2; color: #991b1b; }
        
        .view-all {
            display: inline-block;
            margin-top: 1rem;
            color: var(--primary-blue);
            font-weight: 600;
            text-decoration: none;
        }
        
        /* Partners Section */
        .partners-section {
            text-align: center;
        }
        
        .partner-logos {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            flex-wrap: wrap;
        }
        
        .partner-logo {
            background: white;
            padding: 0.8rem 1.5rem;
            border-radius: 0.8rem;
            font-weight: 600;
            color: var(--primary-blue);
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }
        
        /* Newsletter Section */
        .newsletter-section {
            background: linear-gradient(135deg, #e8f3ec, #d9e9f0);
            text-align: center;
            padding: 2rem;
            border-radius: 1rem;
        }
        
        .newsletter-section h3 {
            font-family: var(--serif);
            font-size: 1.6rem;
            margin-bottom: 0.5rem;
        }
        
        .newsletter-form {
            display: flex;
            gap: 1rem;
            max-width: 500px;
            margin: 1.5rem auto 0;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .newsletter-form input {
            flex: 1;
            padding: 0.8rem 1.2rem;
            border: none;
            border-radius: 2rem;
            font-family: inherit;
            min-width: 220px;
        }
        
        .newsletter-message {
            margin-top: 1rem;
            padding: 0.5rem;
            border-radius: 0.5rem;
        }
        
        .newsletter-message.success {
            background: #d1fae5;
            color: #065f46;
        }
        
        .newsletter-message.error {
            background: #fee2e2;
            color: #991b1b;
        }
        
        /* FAQ Section */
        .faq-list details {
            background: white;
            padding: 1rem 1.2rem;
            border-radius: 0.8rem;
            margin-bottom: 0.8rem;
        }
        
        .faq-list summary {
            font-weight: 700;
            cursor: pointer;
            color: var(--primary-green);
        }
        
        .faq-list p {
            margin-top: 0.5rem;
            padding-top: 0.5rem;
            border-top: 1px solid #eee;
            color: #555;
        }
        
        /* Category Pills */
        .category-pills {
            display: flex;
            gap: 0.8rem;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 1.5rem;
        }
        
        .pill {
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(4px);
            padding: 0.5rem 1.2rem;
            border-radius: 2rem;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
        }
        
        .pill:hover {
            background: var(--accent-yellow);
            color: var(--text-dark);
        }
        
        /* Quick Tip */
        .quick-tip {
            background: rgba(245,176,66,0.95);
            color: #333;
            padding: 0.8rem 1.2rem;
            border-radius: 0.8rem;
            margin-top: 1.5rem;
            font-size: 0.85rem;
            font-weight: 500;
            display: inline-block;
        }
        
        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.8rem 1.8rem;
            border-radius: 2rem;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
            text-decoration: none;
        }
        
        .btn-primary {
            background: var(--accent-yellow);
            color: #333;
        }
        
        .btn-primary:hover {
            background: #e6a030;
            transform: translateY(-2px);
        }
        
        .btn-outline {
            background: transparent;
            border: 2px solid white;
            color: white;
        }
        
        .btn-outline:hover {
            background: white;
            color: var(--primary-blue);
            transform: translateY(-2px);
        }
        
        /* Footer */
        .footer-section {
            background: var(--text-dark);
            color: #ccc;
            text-align: center;
            padding: 2.5rem 5%;
            margin-top: 0;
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
        
        /* Responsive - No Unwanted Spaces */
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
            
            .hero-section {
                padding: 3rem 5%;
            }
            
            .hero-stats {
                gap: 1rem;
            }
            
            .hero-stats .stat-card {
                padding: 0.8rem 1rem;
                min-width: 100px;
            }
            
            .stat-number {
                font-size: 1.8rem;
            }
            
            .section-padding {
                padding: 3rem 5%;
            }
            
            .timeline {
                flex-direction: column;
                align-items: center;
            }
            
            .timeline-step {
                width: 100%;
                max-width: 280px;
            }
            
            .footer-grid {
                text-align: center;
                gap: 1.5rem;
            }
        }
        
        @media (max-width: 480px) {
            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
            
            .hero-stats {
                flex-direction: column;
                align-items: center;
            }
            
            .hero-stats .stat-card {
                width: 100%;
                max-width: 180px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo"><a href="index.php">JusticeBridge</a></div>
        <ul class="nav-links">
            <li><a href="index.php" class="active">Home</a></li>
            <li><a href="complaint.php">File Complaint</a></li>
            <li><a href="track.php">Track</a></li>
            <li><a href="feedback.php">Feedback</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="login.php">Login</a></li>
        </ul>
    </nav>
    
    <main>
        <!-- Announcement Bar -->
        <div class="announcement-bar">
            Track your complaint in real-time | 24x7 Support Available | Justice Delivered Transparently
        </div>
        
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="hero-content">
                <h1>JusticeBridge</h1>
                <p class="hero-tagline">Empowering citizens through transparency and accountability</p>
                <p class="hero-desc">File complaints, track progress, and access real-time justice metrics — all in one bridge to fairness.</p>
                
                <div class="hero-buttons">
                    <a href="complaint.php" class="btn btn-primary">File a Complaint</a>
                    <a href="track.php" class="btn btn-outline">Track Complaint</a>
                    <a href="dashboard.php" class="btn btn-outline">Live Dashboard</a>
                </div>
                
                <div class="category-pills">
                    <span class="pill" data-category="Police misconduct">Police Matters</span>
                    <span class="pill" data-category="Judicial delay">Judicial Delay</span>
                    <span class="pill" data-category="Corruption">Corruption Reports</span>
                    <span class="pill" data-category="Harassment">Harassment Cases</span>
                    <span class="pill" data-category="Land dispute">Land Disputes</span>
                </div>
            </div>
            
            <div class="hero-stats">
                <div class="stat-card">
                    <span class="stat-number"><?php echo number_format($systemStats['total_complaints']); ?></span>
                    <span class="stat-label">Total Complaints</span>
                </div>
                <div class="stat-card">
                    <span class="stat-number"><?php echo number_format($systemStats['resolved_complaints']); ?></span>
                    <span class="stat-label">Resolved</span>
                </div>
                <div class="stat-card">
                    <span class="stat-number"><?php echo number_format($systemStats['in_progress']); ?></span>
                    <span class="stat-label">In Progress</span>
                </div>
                <div class="stat-card">
                    <span class="stat-number"><?php echo $systemStats['resolution_rate']; ?>%</span>
                    <span class="stat-label">Resolution Rate</span>
                </div>
            </div>
            
            <div class="quick-tip">
                Quick Tip: Your complaint ID will be sent instantly. Keep it safe for tracking
            </div>
        </section>
        
        <!-- Section 1: Justice in Action - Image Cards -->
        <div class="content-wrapper">
            <section class="section-padding image-cards-section">
                <h2 class="section-title">Justice in Action</h2>
                <div class="image-card-grid">
                    <div class="image-card">
                        <img class="image-card-img" src="https://images.unsplash.com/photo-1589829545856-d10d557cf95f?w=600&h=400&fit=crop" alt="Courtroom justice">
                        <div class="image-card-content">
                            <h3>Fast Track Courts</h3>
                            <p>Dedicated fast-track courts ensuring swift resolution of pending cases and timely justice delivery.</p>
                        </div>
                    </div>
                    <div class="image-card">
                        <img class="image-card-img" src="https://images.unsplash.com/photo-1450101499163-c8848c66ca85?w=600&h=400&fit=crop" alt="Legal consultation">
                        <div class="image-card-content">
                            <h3>Free Legal Aid</h3>
                            <p>Access to free legal consultation and representation for underprivileged citizens through our partner network.</p>
                        </div>
                    </div>
                    <div class="image-card">
                        <img class="image-card-img" src="https://images.unsplash.com/photo-1505664194779-8beaceb93744?w=600&h=400&fit=crop" alt="Digital justice">
                        <div class="image-card-content">
                            <h3>Digital Evidence Portal</h3>
                            <p>Submit digital evidence securely and track your case progress through our encrypted online portal.</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        
        <!-- Section 2: Impact Statistics - Full Width -->
        <section class="stats-counter-section section-padding">
            <div class="content-wrapper">
                <h2 class="section-title" style="color: white;">Our Impact in Numbers</h2>
                <div class="counter-grid">
                    <div class="counter-item">
                        <div class="counter-number"><?php echo number_format($counterStats['complaints_filed']); ?></div>
                        <div class="counter-label">Complaints Filed</div>
                    </div>
                    <div class="counter-item">
                        <div class="counter-number"><?php echo number_format($counterStats['resolved_successfully']); ?></div>
                        <div class="counter-label">Successfully Resolved</div>
                    </div>
                    <div class="counter-item">
                        <div class="counter-number">98</div>
                        <div class="counter-label">Citizen Satisfaction</div>
                    </div>
                    <div class="counter-item">
                        <div class="counter-number">24</div>
                        <div class="counter-label">Partner Districts</div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Section 3: Legal Resources -->
        <div class="content-wrapper">
            <section class="section-padding resources-section">
                <h2 class="section-title">Legal Resources & Guides</h2>
                <div class="resources-grid">
                    <div class="resource-item">
                        <div class="resource-icon"><i class="fas fa-gavel"></i></div>
                        <div class="resource-text">
                            <h4>Know Your Rights</h4>
                            <p>Comprehensive guide to fundamental rights and legal remedies available to every citizen.</p>
                        </div>
                    </div>
                    <div class="resource-item">
                        <div class="resource-icon"><i class="fas fa-book"></i></div>
                        <div class="resource-text">
                            <h4>Step by Step Guide</h4>
                            <p>How to file a formal complaint and navigate the legal process effectively.</p>
                        </div>
                    </div>
                    <div class="resource-item">
                        <div class="resource-icon"><i class="fas fa-balance-scale"></i></div>
                        <div class="resource-text">
                            <h4>Legal Glossary</h4>
                            <p>Simple explanations of common legal terms used in court proceedings and complaints.</p>
                        </div>
                    </div>
                    <div class="resource-item">
                        <div class="resource-icon"><i class="fas fa-phone-alt"></i></div>
                        <div class="resource-text">
                            <h4>Emergency Helplines</h4>
                            <p>Direct access to legal aid hotlines and women safety helplines across all states.</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        
        <!-- Section 4: Process Timeline - Full Width -->
        <section class="process-section section-padding">
            <div class="content-wrapper">
                <h2 class="section-title">How JusticeBridge Works</h2>
                <div class="timeline">
                    <div class="timeline-step">
                        <div class="step-number">01</div>
                        <h4>File Complaint</h4>
                        <p>Submit your complaint online with details</p>
                    </div>
                    <div class="timeline-step">
                        <div class="step-number">02</div>
                        <h4>Verification</h4>
                        <p>Team verifies within 48 hours</p>
                    </div>
                    <div class="timeline-step">
                        <div class="step-number">03</div>
                        <h4>Review Process</h4>
                        <p>Legal experts review and forward</p>
                    </div>
                    <div class="timeline-step">
                        <div class="step-number">04</div>
                        <h4>Resolution</h4>
                        <p>Track until final resolution</p>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Features Grid -->
        <div class="content-wrapper">
            <section class="section-padding">
                <div class="features-grid">
                    <div class="feature-card">
                        <i class="fas fa-balance-scale"></i>
                        <h3>Transparent Process</h3>
                        <p>Every complaint is tracked publicly with real-time status updates.</p>
                        <a href="about.php" class="feature-link">Learn more</a>
                    </div>
                    <div class="feature-card">
                        <i class="fas fa-chart-line"></i>
                        <h3>Live Dashboard</h3>
                        <p>Real-time justice metrics and resolution statistics at your fingertips.</p>
                        <a href="dashboard.php" class="feature-link">View stats</a>
                    </div>
                    <div class="feature-card">
                        <i class="fas fa-comment-dots"></i>
                        <h3>Community Feedback</h3>
                        <p>Share your experience and help us improve the justice system.</p>
                        <a href="feedback.php" class="feature-link">Give feedback</a>
                    </div>
                    <div class="feature-card">
                        <i class="fas fa-mobile-alt"></i>
                        <h3>Mobile Friendly</h3>
                        <p>Access JusticeBridge from any device. File complaints on the go.</p>
                    </div>
                </div>
            </section>
        </div>
        
        <!-- Testimonial Section -->
        <div class="content-wrapper">
            <section class="section-padding">
                <div class="testimonial-slider">
                    <h3 class="testimonial-title">What People Say</h3>
                    <div class="testimonial-content" id="testimonialContainer">
                        <?php if (!empty($testimonials)): ?>
                            <?php $first = $testimonials[0]; ?>
                            <p class="testimonial-text">"<?php echo htmlspecialchars($first['message']); ?>"</p>
                            <p class="testimonial-author">- <?php echo htmlspecialchars($first['name']); ?></p>
                            <div class="testimonial-rating">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <?php if($i <= $first['rating']): ?>
                                        <i class="fas fa-star"></i>
                                    <?php else: ?>
                                        <i class="far fa-star"></i>
                                    <?php endif; ?>
                                <?php endfor; ?>
                            </div>
                        <?php else: ?>
                            <p class="testimonial-text">"This platform has transformed how citizens access justice. Truly revolutionary!"</p>
                            <p class="testimonial-author">- Satisfied Citizen</p>
                            <div class="testimonial-rating">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="testimonial-dots" id="testimonialDots">
                        <?php for($i = 0; $i < max(3, count($testimonials)); $i++): ?>
                            <div class="dot <?php echo $i === 0 ? 'active' : ''; ?>" data-index="<?php echo $i; ?>"></div>
                        <?php endfor; ?>
                    </div>
                </div>
            </section>
        </div>
        
        <!-- Trust Badges -->
        <div class="content-wrapper">
            <section class="section-padding" style="padding-top: 0;">
                <div class="trust-badge">
                    <div class="badge-item"><i class="fas fa-shield-alt"></i> ISO Certified Process</div>
                    <div class="badge-item"><i class="fas fa-lock"></i> Data Protected</div>
                    <div class="badge-item"><i class="fas fa-clock"></i> 48hr Initial Response</div>
                    <div class="badge-item"><i class="fas fa-users"></i> <?php echo number_format($counterStats['complaints_filed']); ?>+ Citizens Served</div>
                </div>
            </section>
        </div>
        
        <!-- Recent Complaints -->
        <div class="content-wrapper">
            <section class="section-padding" style="padding-top: 0;">
                <div class="recent-section">
                    <h3>Recently Filed Complaints</h3>
                    <div id="recentComplaintsPreview">
                        <?php foreach($recentComplaints as $complaint): ?>
                            <div class="complaint-preview-item">
                                <span><?php echo htmlspecialchars($complaint['title']); ?></span>
                                <span class="status-badge status-<?php echo str_replace('_', '-', $complaint['status']); ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $complaint['status'])); ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <a href="dashboard.php" class="view-all">View All Complaints</a>
                </div>
            </section>
        </div>
        
        <!-- Partner Organizations -->
        <div class="content-wrapper">
            <section class="section-padding partners-section">
                <h2 class="section-title">Our Partner Organizations</h2>
                <div class="partner-logos">
                    <div class="partner-logo">National Legal Aid</div>
                    <div class="partner-logo">Human Rights Council</div>
                    <div class="partner-logo">Women Justice Forum</div>
                    <div class="partner-logo">Citizen Rights Alliance</div>
                    <div class="partner-logo">Legal Services Authority</div>
                </div>
            </section>
        </div>
        
        <!-- Newsletter Section -->
        <div class="content-wrapper">
            <section class="section-padding">
                <div class="newsletter-section">
                    <h3>Stay Updated</h3>
                    <p>Subscribe to receive justice alerts, policy updates, and transparency reports</p>
                    <form method="POST" action="" class="newsletter-form">
                        <input type="email" name="newsletter_email" id="newsletterEmail" placeholder="Enter your email address" required>
                        <button type="submit" name="subscribe" class="btn btn-primary">Subscribe</button>
                    </form>
                    <?php if($newsletterMsg): ?>
                        <div class="newsletter-message <?php echo strpos($newsletterMsg, 'Successfully') !== false ? 'success' : 'error'; ?>">
                            <?php echo htmlspecialchars($newsletterMsg); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </div>
        
        <!-- FAQ Section -->
        <div class="content-wrapper">
            <section class="section-padding">
                <h2 class="section-title">Frequently Asked Questions</h2>
                <div class="faq-list">
                    <details>
                        <summary>How do I file a complaint?</summary>
                        <p>Click on the "File Complaint" button in the navigation menu or hero section. Fill in your details, provide a description of your issue, select the appropriate category, and submit. You will receive a unique complaint ID for tracking.</p>
                    </details>
                    <details>
                        <summary>How can I track my complaint?</summary>
                        <p>Use the "Track Complaint" feature in the navigation menu. Enter your unique complaint ID to view the current status and history of your complaint.</p>
                    </details>
                    <details>
                        <summary>Is my data secure?</summary>
                        <p>Yes, we use industry-standard encryption and security measures to protect your personal information and complaint details.</p>
                    </details>
                    <details>
                        <summary>How long does resolution take?</summary>
                        <p>Resolution time varies depending on the complexity of the case. Simple complaints may be resolved within 2-3 weeks, while complex cases may take longer. You can track progress in real-time.</p>
                    </details>
                </div>
            </section>
        </div>
    </main>
    
    <!-- Footer -->
    <footer class="footer-section">
        <div class="footer-grid">
            <div class="footer-col">
                <h4>JusticeBridge</h4>
                <p>Empowering citizens through transparency and accountability in the justice system.</p>
            </div>
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="complaint.php">File Complaint</a></li>
                    <li><a href="track.php">Track Complaint</a></li>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="feedback.php">Feedback</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Contact</h4>
                <ul>
                    <li><i class="fas fa-envelope"></i> support@justicebridge.com</li>
                    <li><i class="fas fa-phone"></i> +91 1800-XXX-XXXX</li>
                    <li><i class="fas fa-map-marker-alt"></i> New Delhi, India</li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Legal</h4>
                <ul>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Cookie Policy</a></li>
                </ul>
            </div>
        </div>
        <hr>
        <div class="copyright">
            &copy; <?php echo date('Y'); ?> JusticeBridge. All rights reserved. Empowering Justice Through Transparency.
        </div>
    </footer>

    <script>
        // Testimonial slider functionality
        const testimonials = <?php echo json_encode($testimonials); ?>;
        let currentTestimonial = 0;
        
        function updateTestimonial(index) {
            if (testimonials.length === 0) return;
            
            const testimonial = testimonials[index % testimonials.length];
            const container = document.getElementById('testimonialContainer');
            
            let ratingHtml = '';
            for (let i = 1; i <= 5; i++) {
                ratingHtml += i <= testimonial.rating ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
            }
            
            container.innerHTML = `
                <p class="testimonial-text">"${testimonial.message.replace(/"/g, '&quot;')}"</p>
                <p class="testimonial-author">- ${testimonial.name}</p>
                <div class="testimonial-rating">${ratingHtml}</div>
            `;
            
            // Update dots
            const dots = document.querySelectorAll('.dot');
            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === (index % dots.length));
            });
        }
        
        // Add click handlers to dots
        document.querySelectorAll('.dot').forEach((dot, i) => {
            dot.addEventListener('click', () => {
                currentTestimonial = i;
                updateTestimonial(i);
            });
        });
        
        // Auto-rotate testimonials if there are multiple
        if (testimonials.length > 1) {
            setInterval(() => {
                currentTestimonial = (currentTestimonial + 1) % testimonials.length;
                updateTestimonial(currentTestimonial);
            }, 8000);
        }
        
        // Category pills functionality
        document.querySelectorAll('.pill').forEach(pill => {
            pill.addEventListener('click', () => {
                const category = pill.getAttribute('data-category');
                window.location.href = `complaint.php?category=${encodeURIComponent(category)}`;
            });
        });
    </script>
</body>
</html>