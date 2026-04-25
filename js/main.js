(function() {
    const navHTML = `
        <nav class="navbar">
            <div class="logo"><a href="index.html">JusticeBridge</a></div>
            <ul class="nav-links">
                <li><a href="index.html">Home</a></li>
                <li><a href="complaint.html">File Complaint</a></li>
                <li><a href="track.html">Track</a></li>
                <li><a href="dashboard.html">Dashboard</a></li>
                <li><a href="feedback.html">Feedback</a></li>
                <li><a href="about.html">About</a></li>
            </ul>
        </nav>
    `;
    
    const navbarContainer = document.getElementById('navbar-container');
    if (navbarContainer) navbarContainer.innerHTML = navHTML;
    
    const currentPage = window.location.pathname.split('/').pop();
    document.querySelectorAll('.nav-links a').forEach(link => {
        if (link.getAttribute('href') === currentPage) {
            link.classList.add('active');
        }
    });
})();

window.appData = {
    complaints: [
        { id: "JB-1001", name: "Ravi Kumar", category: "Police misconduct", desc: "Delayed FIR registration", status: "in-review", date: "2025-03-10", email: "ravi@example.com" },
        { id: "JB-1002", name: "Sneha Sharma", category: "Judicial delay", desc: "Case pending over 2 years", status: "resolved", date: "2025-02-18", email: "sneha@example.com" },
        { id: "JB-1003", name: "Amit Singh", category: "Corruption", desc: "Bribe demand by official", status: "in-progress", date: "2025-04-01", email: "amit@example.com" },
        { id: "JB-1004", name: "Priya Mehta", category: "Harassment", desc: "Workplace harassment complaint", status: "submitted", date: "2025-04-12", email: "priya@example.com" },
        { id: "JB-1005", name: "John Doe", category: "Land dispute", desc: "Illegal possession", status: "resolved", date: "2025-01-22", email: "john@example.com" }
    ],
    feedbacks: [
        { id: 1, name: "Ravi Kumar", rating: 5, message: "Excellent platform! My complaint was resolved quickly.", complaintId: "JB-1001", date: "2025-03-15" },
        { id: 2, name: "Sneha Sharma", rating: 4, message: "Good experience, tracking feature is very useful.", complaintId: "JB-1002", date: "2025-02-25" }
    ]
};

function refreshStats() {
    const comps = window.appData.complaints;
    const resolved = comps.filter(c => c.status === "resolved").length;
    const inProgress = comps.filter(c => c.status === "in-progress").length;
    const inReview = comps.filter(c => c.status === "in-review").length;
    const submitted = comps.filter(c => c.status === "submitted").length;
    window.appData.stats = { total: comps.length, resolved, inProgress, inReview, submitted };
}

refreshStats();