// Category pill prefill handling
if(sessionStorage.getItem('prefillCategory')) {
    const category = sessionStorage.getItem('prefillCategory');
    const categorySelect = document.getElementById('complaintCategory');
    if(categorySelect) {
        for(let option of categorySelect.options) {
            if(option.value === category || option.text === category) {
                option.selected = true;
                break;
            }
        }
    }
    sessionStorage.removeItem('prefillCategory');
}

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        const href = this.getAttribute('href');
        if(href !== '#' && href !== '#') {
            const target = document.querySelector(href);
            if(target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth' });
            }
        }
    });
});