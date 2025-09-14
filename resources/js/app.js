import './bootstrap';

// Live reload functionality
console.log('Laravel Live Reload is active! 🚀');

// Add some interactive functionality to test live reload
document.addEventListener('DOMContentLoaded', function() {
    // Add click event to any element with class 'live-reload-test'
    const testElements = document.querySelectorAll('.live-reload-test');
    testElements.forEach(element => {
        element.addEventListener('click', function() {
            this.classList.toggle('live-reload-indicator');
        });
    });
});
