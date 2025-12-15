// Text Animations for Nigat Tech Homepage
document.addEventListener('DOMContentLoaded', function() {
    
    // Typewriter Effect for Hero Section
    const heroText = document.querySelector('.hero-text-animated');
    if (heroText) {
        const texts = [
            'Innovative Technology Solutions',
            'Professional Passport Services',
            'Expert Video Editing',
            'Custom Web Development',
            'Creative Logo Design'
        ];
        
        let currentIndex = 0;
        let currentText = '';
        let isDeleting = false;
        let typingSpeed = 100;
        
        function typeWriter() {
            const fullText = texts[currentIndex];
            
            if (isDeleting) {
                currentText = fullText.substring(0, currentText.length - 1);
                typingSpeed = 50;
            } else {
                currentText = fullText.substring(0, currentText.length + 1);
                typingSpeed = 100;
            }
            
            heroText.textContent = currentText;
            
            if (!isDeleting && currentText === fullText) {
                typingSpeed = 1500; // Pause at end
                isDeleting = true;
            } else if (isDeleting && currentText === '') {
                isDeleting = false;
                currentIndex = (currentIndex + 1) % texts.length;
                typingSpeed = 500; // Pause before next text
            }
            
            setTimeout(typeWriter, typingSpeed);
        }
        
        setTimeout(typeWriter, 1000);
    }
    
    // Counter Animation for Stats
    const counters = document.querySelectorAll('.stat-counter');
    const animationSpeed = 200;
    
    const animateCounters = () => {
        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-target'));
            const current = parseInt(counter.textContent);
            const increment = target / animationSpeed;
            
            if (current < target) {
                counter.textContent = Math.ceil(current + increment);
                setTimeout(animateCounters, 1);
            } else {
                counter.textContent = target;
            }
        });
    };
    
    // Scroll-triggered animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-visible');
                
                // Start counter animation when stats section is visible
                if (entry.target.classList.contains('stats-section')) {
                    animateCounters();
                }
            }
        });
    }, observerOptions);
    
    // Observe animated elements
    document.querySelectorAll('.animate-on-scroll').forEach(el => {
        observer.observe(el);
    });
    
    // Mobile-friendly touch animations
    const serviceCards = document.querySelectorAll('.service-card');
    serviceCards.forEach(card => {
        card.addEventListener('touchstart', function() {
            this.classList.add('touch-active');
        });
        
        card.addEventListener('touchend', function() {
            this.classList.remove('touch-active');
        });
    });
});

// Mobile detection and optimization
function isMobileDevice() {
    return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
}

// Adjust animations for mobile
if (isMobileDevice()) {
    // Reduce animation intensity on mobile
    document.documentElement.style.setProperty('--animation-speed', '1.2s');
}