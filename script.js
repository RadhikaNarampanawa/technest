document.addEventListener('DOMContentLoaded', function() {

    const ctaButton = document.getElementById('cta-button');

    const heroTitle = document.querySelector('.hero h2');

    ctaButton.addEventListener('click', function() {
        heroTitle.textContent = 'You just made this interactive!';
        
        ctaButton.textContent = 'Awesome!';
        ctaButton.style.backgroundColor = '#28a745';
    });

});