document.getElementById('trackBtn')?.addEventListener('click', function() {
    const trackId = document.getElementById('trackId').value.trim().toUpperCase();
    
    if(!trackId) {
        showTrackResult('Please enter a Complaint ID', 'error');
        return;
    }
    
    const complaint = window.appData.complaints.find(c => c.id === trackId);
    
    if(!complaint) {
        showTrackResult(`No complaint found with ID: ${trackId}. Please check and try again.`, 'error');
        return;
    }
    
    const statusMap = {
        'submitted': 'Submitted - Your complaint has been received',
        'in-review': 'Under Review - Our team is reviewing your complaint',
        'in-progress': 'In Progress - Action is being taken on your complaint',
        'resolved': 'Resolved - Your complaint has been successfully resolved'
    };
    
    const statusClass = complaint.status === 'resolved' ? 'status-resolved' : 
                       (complaint.status === 'in-progress' ? 'status-progress' : 'status-pending');
    
    showTrackResult(`
        <div class="track-detail-card">
            <h3>${complaint.id}</h3>
            <div class="track-info"><strong>Name:</strong> ${complaint.name}</div>
            <div class="track-info"><strong>Category:</strong> ${complaint.category}</div>
            <div class="track-info"><strong>Description:</strong> ${complaint.desc}</div>
            <div class="track-info"><strong>Status:</strong> <span class="status-badge ${statusClass}">${statusMap[complaint.status]}</span></div>
            <div class="track-info"><strong>Filed on:</strong> ${complaint.date}</div>
        </div>
    `, 'success');
});

function showTrackResult(message, type) {
    const resultDiv = document.getElementById('trackResult');
    resultDiv.className = `track-details ${type === 'error' ? 'alert-error' : ''}`;
    resultDiv.innerHTML = message;
    resultDiv.style.display = 'block';
}