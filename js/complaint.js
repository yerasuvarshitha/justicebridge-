document.getElementById('complaintForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const name = document.getElementById('complainantName').value;
    const email = document.getElementById('complainantEmail').value;
    const phone = document.getElementById('complainantPhone').value;
    const category = document.getElementById('complaintCategory').value;
    const desc = document.getElementById('complaintDesc').value;
    
    if(!name || !email || !phone || !category || !desc) {
        showResult('Please fill all required fields', 'error');
        return;
    }
    
    const newId = "JB-" + (window.appData.complaints.length + 1001);
    const newComplaint = {
        id: newId,
        name: name,
        email: email,
        phone: phone,
        category: category,
        desc: desc,
        status: "submitted",
        date: new Date().toISOString().slice(0,10)
    };
    
    window.appData.complaints.unshift(newComplaint);
    refreshStats();
    
    showResult(`Complaint filed successfully! Your Complaint ID is: ${newId}. Please save this ID for tracking.`, 'success');
    document.getElementById('complaintForm').reset();
    
    setTimeout(() => {
        document.getElementById('complaintResult').style.display = 'none';
    }, 8000);
});

function showResult(message, type) {
    const resultDiv = document.getElementById('complaintResult');
    resultDiv.className = `alert alert-${type}`;
    resultDiv.innerHTML = message;
    resultDiv.style.display = 'block';
}