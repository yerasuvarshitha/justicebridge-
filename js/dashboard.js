function loadDashboard() {
    refreshStats();
    const s = window.appData.stats;
    
    document.getElementById('dashTotal') && (document.getElementById('dashTotal').innerText = s.total);
    document.getElementById('dashResolved') && (document.getElementById('dashResolved').innerText = s.resolved);
    document.getElementById('dashProgress') && (document.getElementById('dashProgress').innerText = s.inProgress);
    document.getElementById('dashReview') && (document.getElementById('dashReview').innerText = s.inReview);
    
    const categoryCount = {};
    window.appData.complaints.forEach(c => {
        categoryCount[c.category] = (categoryCount[c.category] || 0) + 1;
    });
    
    const categoryStatsDiv = document.getElementById('categoryStats');
    if(categoryStatsDiv) {
        categoryStatsDiv.innerHTML = Object.entries(categoryCount).map(([cat, count]) => `
            <div class="category-stat-item">
                <strong>${cat}</strong>
                <div class="stat-value-small">${count} complaints</div>
            </div>
        `).join('');
    }
    
    const complaintsListDiv = document.getElementById('complaintsList');
    if(complaintsListDiv) {
        complaintsListDiv.innerHTML = window.appData.complaints.map(c => `
            <div class="complaint-item">
                <div><strong>${c.id}</strong> - ${c.category}</div>
                <div>${c.name}</div>
                <div><span class="status-badge status-${c.status}">${c.status}</span></div>
                <div>${c.date}</div>
            </div>
        `).join('');
    }
}

function updateHomeStats() {
    if(!window.appData) return;
    refreshStats();
    const s = window.appData.stats;
    const total = s.total || 0;
    const resolved = s.resolved || 0;
    const resolutionRate = total > 0 ? Math.round((resolved / total) * 100) : 0;
    
    document.getElementById('stat-total') && (document.getElementById('stat-total').innerText = total);
    document.getElementById('stat-resolved') && (document.getElementById('stat-resolved').innerText = resolved);
    document.getElementById('stat-progress') && (document.getElementById('stat-progress').innerText = (s.inProgress || 0) + (s.inReview || 0));
    document.getElementById('stat-resolution-rate') && (document.getElementById('stat-resolution-rate').innerText = resolutionRate + '%');
    document.getElementById('counter-complaints') && (document.getElementById('counter-complaints').innerText = total);
    document.getElementById('counter-resolved') && (document.getElementById('counter-resolved').innerText = resolved);
}

function loadRecentPreview() {
    const container = document.getElementById('recentComplaintsPreview');
    if(container && window.appData && window.appData.complaints) {
        const recent = window.appData.complaints.slice(0, 3);
        if(recent.length === 0) {
            container.innerHTML = '<div class="empty-state">No complaints filed yet. Be the first</div>';
            return;
        }
        container.innerHTML = recent.map(c => `
            <div class="complaint-preview-item">
                <div><strong>${c.id}</strong> - ${c.category}</div>
                <div class="status-badge status-${c.status}">${c.status}</div>
            </div>
        `).join('');
    }
}

if(document.getElementById('dashTotal')) {
    loadDashboard();
}

if(document.getElementById('stat-total')) {
    updateHomeStats();
    loadRecentPreview();
}

const testimonials = [
    { text: "JusticeBridge helped me track my complaint in just 3 days. The transparency is unmatched", name: "Ravi Kumar", rating: 5 },
    { text: "Finally a platform that actually works. My land dispute got resolved within 2 weeks", name: "Priya Mehta", rating: 5 },
    { text: "The dashboard gives real insights. I could see exactly where my case stood", name: "Amit Singh", rating: 4 }
];

let currentTestimonial = 0;

function updateTestimonial(index) {
    const t = testimonials[index % testimonials.length];
    const container = document.getElementById('testimonialContainer');
    if(container) {
        container.innerHTML = `
            <div class="testimonial-content">
                <p class="testimonial-text">"${t.text}"</p>
                <p class="testimonial-author">- ${t.name}</p>
                <div class="testimonial-rating">
                    ${'★'.repeat(t.rating)}${'☆'.repeat(5-t.rating)}
                </div>
            </div>
        `;
    }
    const dots = document.querySelectorAll('.dot');
    dots.forEach((dot, i) => {
        dot.classList.toggle('active', i === index);
    });
}

function initTestimonials() {
    const dotsContainer = document.getElementById('testimonialDots');
    if(dotsContainer && testimonials.length) {
        dotsContainer.innerHTML = testimonials.map((_, i) => `<span class="dot ${i === 0 ? 'active' : ''}" data-index="${i}"></span>`).join('');
        dotsContainer.querySelectorAll('.dot').forEach(dot => {
            dot.addEventListener('click', () => {
                currentTestimonial = parseInt(dot.dataset.index);
                updateTestimonial(currentTestimonial);
            });
        });
        updateTestimonial(0);
        setInterval(() => {
            currentTestimonial = (currentTestimonial + 1) % testimonials.length;
            updateTestimonial(currentTestimonial);
        }, 5000);
    }
}

initTestimonials();

document.querySelectorAll('.pill').forEach(pill => {
    pill.addEventListener('click', function() {
        const category = this.getAttribute('data-category');
        if(category) {
            sessionStorage.setItem('prefillCategory', category);
            window.location.href = 'complaint.html';
        }
    });
});

document.getElementById('subscribeBtn')?.addEventListener('click', function() {
    const email = document.getElementById('newsletterEmail').value;
    const msgDiv = document.getElementById('newsletterMsg');
    if(email && email.includes('@') && email.includes('.')) {
        msgDiv.innerHTML = '<span class="success-msg">Subscribed successfully</span>';
        document.getElementById('newsletterEmail').value = '';
        setTimeout(() => msgDiv.innerHTML = '', 3000);
    } else {
        msgDiv.innerHTML = '<span class="error-msg">Please enter a valid email address</span>';
    }
});