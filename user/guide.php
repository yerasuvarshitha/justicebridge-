<?php
require_once '../db.php';
require_once '../auth.php';
requireLogin();

$currentUser = getCurrentUser($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Guide | JusticeBridge</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f4f9f4; color: #1a2e2c; }
        
        :root {
            --primary-green: #2c7a4d;
            --primary-blue: #1e6f9f;
            --accent-yellow: #f5b042;
            --pure-white: #ffffff;
            --text-dark: #1a2e2c;
            --serif: 'Cormorant Garamond', serif;
        }
        
        .navbar {
            background: var(--pure-white);
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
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
            align-items: center;
            flex-wrap: wrap;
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
        
        .user-name {
            font-weight: 600;
            color: var(--primary-green);
            background: #e8f3ec;
            padding: 0.5rem 1rem;
            border-radius: 2rem;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem 5%;
        }
        
        .guide-header {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .guide-header h1 {
            font-family: var(--serif);
            font-size: 2.5rem;
            color: var(--primary-green);
            margin-bottom: 0.5rem;
        }
        
        .steps-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }
        
        .step-card {
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }
        
        .step-card:hover {
            transform: translateY(-5px);
        }
        
        .step-number {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-green), var(--primary-blue));
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            margin: 0 auto 1rem;
        }
        
        .step-card h3 {
            font-family: var(--serif);
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: var(--primary-green);
        }
        
        .faq-section {
            background: white;
            border-radius: 1rem;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .faq-section h2 {
            font-family: var(--serif);
            font-size: 1.8rem;
            color: var(--primary-green);
            margin-bottom: 1.5rem;
            text-align: center;
        }
        
        .faq-item {
            margin-bottom: 1rem;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .faq-question {
            padding: 1rem;
            background: #f9fafb;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 0.5rem;
            transition: background 0.3s;
        }
        
        .faq-question:hover {
            background: #f3f4f6;
        }
        
        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            padding: 0 1rem;
            color: #666;
        }
        
        .faq-item.active .faq-answer {
            max-height: 200px;
            padding: 1rem;
        }
        
        .tips-section {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            border-radius: 1rem;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .tips-section h3 {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #92400e;
            margin-bottom: 1rem;
        }
        
        .tips-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }
        
        .tip-item {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.5rem;
            background: rgba(255,255,255,0.7);
            border-radius: 0.5rem;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.7rem 1.5rem;
            border-radius: 2rem;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: var(--primary-green);
            color: white;
        }
        
        .btn-primary:hover {
            background: #236b41;
            transform: translateY(-2px);
        }
        
        .btn-outline {
            border: 2px solid var(--primary-green);
            color: var(--primary-green);
            background: transparent;
        }
        
        .support-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 1.5rem;
        }
        
        .footer-section {
            background: var(--text-dark);
            color: #ccc;
            text-align: center;
            padding: 2rem;
            margin-top: 3rem;
        }
        
        @media (max-width: 768px) {
            .navbar { flex-direction: column; }
            .nav-links { justify-content: center; }
            .steps-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo"><a href="../index.php">JusticeBridge</a></div>
        <ul class="nav-links">
            <li><a href="user-dashboard.php">Dashboard</a></li>
            <li><a href="profile.php">Profile</a></li>
            <li><a href="guide.php" class="active">Guide</a></li>
            <li><a href="../complaint.php">File Complaint</a></li>
            <li><a href="../track.php">Track</a></li>
            <li><a href="../feedback.php">Feedback</a></li>
            <li><a href="../logout.php">Logout</a></li>
            <li><span class="user-name"><i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?></span></li>
        </ul>
    </nav>
    
    <div class="container">
        <div class="guide-header">
            <h1><i class="fas fa-book-open"></i> User Guide</h1>
            <p>Everything you need to know about using JusticeBridge</p>
        </div>
        
        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">1</div>
                <h3>Create Account</h3>
                <p>Sign up with your email and phone number to get started.</p>
            </div>
            <div class="step-card">
                <div class="step-number">2</div>
                <h3>File Complaint</h3>
                <p>Fill in the complaint form with all necessary details.</p>
            </div>
            <div class="step-card">
                <div class="step-number">3</div>
                <h3>Get Complaint ID</h3>
                <p>Receive a unique ID to track your complaint status.</p>
            </div>
            <div class="step-card">
                <div class="step-number">4</div>
                <h3>Track Progress</h3>
                <p>Use your ID to check real-time status updates.</p>
            </div>
            <div class="step-card">
                <div class="step-number">5</div>
                <h3>Get Resolution</h3>
                <p>Receive final resolution and closure of your complaint.</p>
            </div>
            <div class="step-card">
                <div class="step-number">6</div>
                <h3>Share Feedback</h3>
                <p>Help us improve by sharing your experience.</p>
            </div>
        </div>
        
        <div class="faq-section">
            <h2><i class="fas fa-question-circle"></i> Frequently Asked Questions</h2>
            <div class="faq-item" onclick="toggleFAQ(this)">
                <div class="faq-question">
                    <span>How do I file a complaint?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">Click on "File Complaint" in the navigation menu, fill in your details, provide a clear description of your issue, and submit. You'll receive a unique Complaint ID instantly.</div>
            </div>
            <div class="faq-item" onclick="toggleFAQ(this)">
                <div class="faq-question">
                    <span>How long does resolution take?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">Resolution time varies by case complexity. Simple complaints may be resolved in 2-3 weeks, while complex cases may take 2-3 months.</div>
            </div>
            <div class="faq-item" onclick="toggleFAQ(this)">
                <div class="faq-question">
                    <span>Is my information secure?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">Yes, we use industry-standard encryption and security measures to protect your personal data.</div>
            </div>
            <div class="faq-item" onclick="toggleFAQ(this)">
                <div class="faq-question">
                    <span>Can I edit my complaint?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">Once submitted, complaints cannot be edited. Please contact support for any corrections.</div>
            </div>
            <div class="faq-item" onclick="toggleFAQ(this)">
                <div class="faq-question">
                    <span>What if my complaint is rejected?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">You'll receive a reason for rejection. You can file a new complaint with additional information.</div>
            </div>
            <div class="faq-item" onclick="toggleFAQ(this)">
                <div class="faq-question">
                    <span>Is there a fee to file a complaint?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">No, filing a complaint on JusticeBridge is completely free for all citizens.</div>
            </div>
        </div>
        
        <div class="tips-section">
            <h3><i class="fas fa-lightbulb"></i> Pro Tips</h3>
            <div class="tips-list">
                <div class="tip-item"><i class="fas fa-check-circle"></i> Be specific and detailed in your complaint</div>
                <div class="tip-item"><i class="fas fa-paperclip"></i> Attach relevant evidence and documents</div>
                <div class="tip-item"><i class="fas fa-phone"></i> Keep your contact information updated</div>
                <div class="tip-item"><i class="fas fa-save"></i> Save your Complaint ID immediately</div>
                <div class="tip-item"><i class="fas fa-bell"></i> Enable notifications for updates</div>
                <div class="tip-item"><i class="fas fa-clock"></i> Check your dashboard regularly</div>
            </div>
        </div>
        
        <div style="text-align: center;">
            <h3 style="margin-bottom: 1rem;">Need More Help?</h3>
            <div class="support-buttons">
                <a href="../feedback.php" class="btn btn-primary"><i class="fas fa-comment"></i> Send Feedback</a>
                <a href="../track.php" class="btn btn-outline"><i class="fas fa-search"></i> Track Complaint</a>
                <a href="../complaint.php" class="btn btn-outline"><i class="fas fa-plus"></i> File Complaint</a>
            </div>
        </div>
    </div>
    
    <footer class="footer-section">
        <p>&copy; <?php echo date('Y'); ?> JusticeBridge. All rights reserved.</p>
    </footer>
    
    <script>
        function toggleFAQ(element) {
            element.classList.toggle('active');
        }
    </script>
</body>
</html>