document.querySelectorAll('.rating-stars i').forEach(star => {
    star.addEventListener('click', function() {
        const rating = parseInt(this.dataset.rating);
        document.getElementById('ratingValue').value = rating;
        document.querySelectorAll('.rating-stars i').forEach((s, idx) => {
            if(idx < rating) {
                s.className = 'fas fa-star active';
            } else {
                s.className = 'far fa-star';
            }
        });
    });
});

document.getElementById('feedbackForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const name = document.getElementById('feedbackName').value;
    const email = document.getElementById('feedbackEmail').value;
    const rating = parseInt(document.getElementById('ratingValue').value);
    const message = document.getElementById('feedbackMsg').value;
    const complaintId = document.getElementById('feedbackComplaintId').value;
    
    if(!name || !email || rating === 0 || !message) {
        showFeedbackResult('Please fill all required fields and provide a rating', 'error');
        return;
    }
    
    const newFeedback = {
        id: Date.now(),
        name: name,
        email: email,
        rating: rating,
        message: message,
        complaintId: complaintId || 'N/A',
        date: new Date().toISOString().slice(0,10)
    };
    
    if(!window.appData.feedbacks) window.appData.feedbacks = [];
    window.appData.feedbacks.unshift(newFeedback);
    
    showFeedbackResult('Thank you for your valuable feedback', 'success');
    document.getElementById('feedbackForm').reset();
    document.querySelectorAll('.rating-stars i').forEach(star => star.className = 'far fa-star');
    document.getElementById('ratingValue').value = 0;
    
    displayFeedbacks();
    
    setTimeout(() => {
        document.getElementById('feedbackResult').style.display = 'none';
    }, 4000);
});

function showFeedbackResult(message, type) {
    const resultDiv = document.getElementById('feedbackResult');
    resultDiv.className = `alert alert-${type}`;
    resultDiv.innerHTML = message;
    resultDiv.style.display = 'block';
}

function displayFeedbacks() {
    const container = document.getElementById('feedbackList');
    if(container && window.appData.feedbacks) {
        container.innerHTML = window.appData.feedbacks.slice(0, 5).map(f => `
            <div class="feedback-card">
                <div class="feedback-header">
                    <strong>${f.name}</strong>
                    <div class="feedback-rating">${'★'.repeat(f.rating)}${'☆'.repeat(5-f.rating)}</div>
                </div>
                <p class="feedback-message">"${f.message}"</p>
                <div class="feedback-footer">
                    <small>Complaint ID: ${f.complaintId}</small>
                    <small>${f.date}</small>
                </div>
            </div>
        `).join('');
    }
}

displayFeedbacks();