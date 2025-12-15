// Enhanced Home Page Animations
document.addEventListener('DOMContentLoaded', function() {
    
    // Typing Animation for Hero Section
    const typedText = document.querySelector('.typed-text');
    const rotatingText = document.querySelector('.rotating-text');
    
    if (typedText) {
        const typedStrings = [
            'Excellence',
            'Professionalism',
            'Innovation',
            'Success',
            'Quality'
        ];
        
        let typedIndex = 0;
        let charIndex = 0;
        let isDeleting = false;
        let typingSpeed = 100;
        
        function typeWriter() {
            const currentString = typedStrings[typedIndex];
            
            if (isDeleting) {
                typedText.textContent = currentString.substring(0, charIndex - 1);
                charIndex--;
                typingSpeed = 50;
            } else {
                typedText.textContent = currentString.substring(0, charIndex + 1);
                charIndex++;
                typingSpeed = 100;
            }
            
            if (!isDeleting && charIndex === currentString.length) {
                typingSpeed = 1500;
                isDeleting = true;
            } else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                typedIndex = (typedIndex + 1) % typedStrings.length;
                typingSpeed = 500;
            }
            
            setTimeout(typeWriter, typingSpeed);
        }
        
        setTimeout(typeWriter, 2000);
    }
    
    // Rotating Text Animation
    if (rotatingText) {
        const rotatingStrings = [
            'Professional Technology Solutions',
            'Fast Passport Services',
            'Creative Video Editing',
            'Custom Web Development',
            'Innovative Logo Design',
            'True Online Works',
            'Other Digital Services'
        ];
        
        let rotateIndex = 0;
        
        function rotateText() {
            rotatingText.style.opacity = '0';
            rotatingText.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                rotatingText.textContent = rotatingStrings[rotateIndex];
                rotatingText.style.opacity = '1';
                rotatingText.style.transform = 'translateY(0)';
                rotateIndex = (rotateIndex + 1) % rotatingStrings.length;
            }, 500);
        }
        
        // Initial text
        rotatingText.textContent = rotatingStrings[0];
        
        // Rotate every 3 seconds
        setInterval(rotateText, 3000);
    }
    
    // Scroll-triggered Animations
    const animateOnScroll = () => {
        const elements = document.querySelectorAll('.animate-on-scroll');
        
        elements.forEach(element => {
            const elementTop = element.getBoundingClientRect().top;
            const elementVisible = 150;
            
            if (elementTop < window.innerHeight - elementVisible) {
                element.classList.add('animated');
            }
        });
    };
    
    window.addEventListener('scroll', animateOnScroll);
    animateOnScroll(); // Initial check
    
    // Service Cards Hover Animation
    const serviceCards = document.querySelectorAll('.service-card');
    serviceCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-15px) scale(1.05)';
            this.style.boxShadow = '0 25px 50px rgba(0, 0, 0, 0.15)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
            this.style.boxShadow = '0 10px 30px rgba(0, 0, 0, 0.1)';
        });
    });
    
    // Counter Animations
    const counters = document.querySelectorAll('.counter');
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
    
    // Start counters when in view
    const statsObserver = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting) {
            animateCounters();
        }
    });
    
    const statsSection = document.querySelector('.stats-section');
    if (statsSection) {
        statsObserver.observe(statsSection);
    }
    
    // Text Reveal Animation
    const textRevealElements = document.querySelectorAll('.text-reveal');
    textRevealElements.forEach(element => {
        const text = element.textContent;
        element.innerHTML = '';
        
        for (let i = 0; i < text.length; i++) {
            const span = document.createElement('span');
            span.textContent = text[i];
            span.style.animationDelay = `${i * 0.05}s`;
            element.appendChild(span);
        }
    });
    
    // Floating Animation for Elements
    const floatingElements = document.querySelectorAll('.float-element');
    floatingElements.forEach((element, index) => {
        element.style.animationDelay = `${index * 0.5}s`;
    });
});

// Add CSS for text animations
const animationStyles = document.createElement('style');
animationStyles.textContent = `
    .text-reveal span {
        display: inline-block;
        opacity: 0;
        transform: translateY(20px);
        animation: revealLetter 0.5s forwards;
    }
    
    @keyframes revealLetter {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .float-element {
        animation: floatElement 6s ease-in-out infinite;
    }
    
    @keyframes floatElement {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-20px);
        }
    }
    
    .animated {
        animation: fadeInUp 1s ease forwards;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .highlight {
        color: #ffd700;
        text-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
    }
    
    .pulse {
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.7;
        }
    }
`;
document.head.appendChild(animationStyles);