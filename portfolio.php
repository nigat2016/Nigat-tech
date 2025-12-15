<?php
require_once '../includes/config.php';
$pageTitle = "My Portfolio - Nigat Tech";
?>
<?php include '../includes/header.php'; ?>

<style>
    /* Portfolio Styles */
    .portfolio-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 80px 0;
        text-align: center;
    }
    
    .portfolio-hero h1 {
        font-size: 3rem;
        margin-bottom: 20px;
    }
    
    .portfolio-hero p {
        font-size: 1.2rem;
        max-width: 700px;
        margin: 0 auto;
        opacity: 0.9;
    }
    
    /* Portfolio Filter */
    .portfolio-filter {
        padding: 40px 0;
        background: #f8fafc;
    }
    
    .filter-buttons {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 15px;
    }
    
    .filter-btn {
        padding: 12px 25px;
        background: white;
        border: 2px solid #e2e8f0;
        border-radius: 50px;
        color: #64748b;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .filter-btn:hover,
    .filter-btn.active {
        background: #2563eb;
        color: white;
        border-color: #2563eb;
    }
    
    /* Portfolio Grid */
    .portfolio-grid {
        padding: 60px 0;
    }
    
    .projects-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 30px;
        margin-top: 40px;
    }
    
    .project-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }
    
    .project-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }
    
    .project-image {
        width: 100%;
        height: 250px;
        overflow: hidden;
    }
    
    .project-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    
    .project-card:hover .project-image img {
        transform: scale(1.1);
    }
    
    .project-content {
        padding: 25px;
    }
    
    .project-category {
        display: inline-block;
        background: #dbeafe;
        color: #1e40af;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 500;
        margin-bottom: 15px;
    }
    
    .project-title {
        font-size: 1.5rem;
        color: #1e293b;
        margin-bottom: 10px;
    }
    
    .project-description {
        color: #64748b;
        line-height: 1.6;
        margin-bottom: 20px;
    }
    
    .project-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 20px;
    }
    
    .project-tag {
        background: #f1f5f9;
        color: #475569;
        padding: 5px 12px;
        border-radius: 15px;
        font-size: 0.85rem;
    }
    
    .project-links {
        display: flex;
        gap: 15px;
    }
    
    .project-link {
        padding: 10px 20px;
        background: #2563eb;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }
    
    .project-link:hover {
        background: #1d4ed8;
        transform: translateY(-2px);
    }
    
    .project-link.secondary {
        background: #7c3aed;
    }
    
    /* Stats Section */
    .portfolio-stats {
        background: linear-gradient(135deg, #10b981, #06b6d4);
        color: white;
        padding: 60px 0;
        margin: 60px 0;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 30px;
        text-align: center;
    }
    
    .stat-item h3 {
        font-size: 2.5rem;
        margin-bottom: 10px;
    }
    
    /* CTA Section */
    .portfolio-cta {
        text-align: center;
        padding: 80px 0;
    }
    
    .portfolio-cta h2 {
        color: #2563eb;
        margin-bottom: 20px;
    }
    
    @media (max-width: 768px) {
        .projects-grid {
            grid-template-columns: 1fr;
        }
        
        .filter-buttons {
            flex-direction: column;
            align-items: center;
        }
        
        .filter-btn {
            width: 100%;
            max-width: 300px;
            text-align: center;
        }
    }
</style>

<!-- Hero Section -->
<section class="portfolio-hero">
    <div class="container">
        <h1>My Portfolio</h1>
        <p>A showcase of my best work, projects, and accomplishments in technology services.</p>
    </div>
</section>

<!-- Portfolio Filter -->
<section class="portfolio-filter">
    <div class="container">
        <div class="filter-buttons">
            <button class="filter-btn active" data-filter="all">All Projects</button>
            <button class="filter-btn" data-filter="web">Web Development</button>
            <button class="filter-btn" data-filter="passport">Passport Services</button>
            <button class="filter-btn" data-filter="video">Video Editing</button>
            <button class="filter-btn" data-filter="design">Logo Design</button>
            <button class="filter-btn" data-filter="other">Other Services</button>
        </div>
    </div>
</section>

<!-- Portfolio Grid -->
<section class="portfolio-grid">
    <div class="container">
        <div class="projects-grid">
            <!-- Project 1: Web Development -->
            <div class="project-card" data-category="web">
                <div class="project-image">
                    <img src="../assets/images/portfolio/web-project-1.jpg" 
                         alt="E-commerce Website"
                         onerror="this.src='https://images.unsplash.com/photo-1551650975-87deedd944c3?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80'">
                </div>
                <div class="project-content">
                    <span class="project-category">Web Development</span>
                    <h3 class="project-title">E-commerce Website</h3>
                    <p class="project-description">
                        Complete e-commerce solution with shopping cart, payment integration, 
                        and admin dashboard. Built with PHP, MySQL, and JavaScript.
                    </p>
                    <div class="project-tags">
                        <span class="project-tag">PHP</span>
                        <span class="project-tag">MySQL</span>
                        <span class="project-tag">JavaScript</span>
                        <span class="project-tag">Bootstrap</span>
                    </div>
                    <div class="project-links">
                        <a href="#" class="project-link">
                            <i class="fas fa-eye"></i> View Live
                        </a>
                        <a href="#" class="project-link secondary">
                            <i class="fas fa-code"></i> View Code
                        </a>
                    </div>
                </div>
            </div>

            <!-- Project 2: Passport Service System -->
            <div class="project-card" data-category="passport">
                <div class="project-image">
                    <img src="../assets/images/portfolio/passport-system.jpg" 
                         alt="Passport Service System"
                         onerror="this.src='https://images.unsplash.com/photo-1589829545856-d10d557cf95f?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80'">
                </div>
                <div class="project-content">
                    <span class="project-category">Passport Services</span>
                    <h3 class="project-title">Online Passport Application System</h3>
                    <p class="project-description">
                        Automated passport application processing system with document upload, 
                        payment processing, and status tracking.
                    </p>
                    <div class="project-tags">
                        <span class="project-tag">Document Upload</span>
                        <span class="project-tag">Payment Gateway</span>
                        <span class="project-tag">Tracking System</span>
                        <span class="project-tag">Secure Storage</span>
                    </div>
                    <div class="project-links">
                        <a href="#" class="project-link">
                            <i class="fas fa-info-circle"></i> Case Study
                        </a>
                    </div>
                </div>
            </div>

            <!-- Project 3: Video Editing -->
            <div class="project-card" data-category="video">
                <div class="project-image">
                    <img src="../assets/images/portfolio/video-project.jpg" 
                         alt="Corporate Video Series"
                         onerror="this.src='https://images.unsplash.com/photo-1593359677879-a4bb92f829d1?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80'">
                </div>
                <div class="project-content">
                    <span class="project-category">Video Editing</span>
                    <h3 class="project-title">Corporate Video Series</h3>
                    <p class="project-description">
                        Complete video production and editing for a corporate client, including 
                        color grading, motion graphics, and sound design.
                    </p>
                    <div class="project-tags">
                        <span class="project-tag">Adobe Premiere</span>
                        <span class="project-tag">After Effects</span>
                        <span class="project-tag">Color Grading</span>
                        <span class="project-tag">Motion Graphics</span>
                    </div>
                    <div class="project-links">
                        <a href="#" class="project-link" data-video="corporate-video">
                            <i class="fas fa-play"></i> Watch Video
                        </a>
                    </div>
                </div>
            </div>

            <!-- Project 4: Logo Design -->
            <div class="project-card" data-category="design">
                <div class="project-image">
                    <img src="../assets/images/portfolio/logo-design.jpg" 
                         alt="Brand Identity Package"
                         onerror="this.src='https://images.unsplash.com/photo-1545235617-9465d2a55698?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80'">
                </div>
                <div class="project-content">
                    <span class="project-category">Logo Design</span>
                    <h3 class="project-title">Complete Brand Identity</h3>
                    <p class="project-description">
                        Complete brand identity package including logo design, color palette, 
                        typography, and brand guidelines for a startup company.
                    </p>
                    <div class="project-tags">
                        <span class="project-tag">Logo Design</span>
                        <span class="project-tag">Brand Identity</span>
                        <span class="project-tag">Vector Graphics</span>
                        <span class="project-tag">Style Guide</span>
                    </div>
                    <div class="project-links">
                        <a href="#" class="project-link">
                            <i class="fas fa-download"></i> View Designs
                        </a>
                    </div>
                </div>
            </div>

            <!-- Project 5: Business Website -->
            <div class="project-card" data-category="web">
                <div class="project-image">
                    <img src="../assets/images/portfolio/business-website.jpg" 
                         alt="Business Website"
                         onerror="this.src='https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80'">
                </div>
                <div class="project-content">
                    <span class="project-category">Web Development</span>
                    <h3 class="project-title">Business Consulting Website</h3>
                    <p class="project-description">
                        Responsive business website with service pages, client testimonials, 
                        contact forms, and integrated booking system.
                    </p>
                    <div class="project-tags">
                        <span class="project-tag">Responsive Design</span>
                        <span class="project-tag">Contact Forms</span>
                        <span class="project-tag">SEO Optimized</span>
                        <span class="project-tag">Fast Loading</span>
                    </div>
                    <div class="project-links">
                        <a href="#" class="project-link">
                            <i class="fas fa-external-link-alt"></i> Visit Site
                        </a>
                    </div>
                </div>
            </div>

            <!-- Project 6: Mobile App UI -->
            <div class="project-card" data-category="other">
                <div class="project-image">
                    <img src="../assets/images/portfolio/mobile-app.jpg" 
                         alt="Mobile App UI Design"
                         onerror="this.src='https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80'">
                </div>
                <div class="project-content">
                    <span class="project-category">UI/UX Design</span>
                    <h3 class="project-title">Mobile Banking App UI</h3>
                    <p class="project-description">
                        User interface design for a mobile banking application with focus on 
                        user experience, security, and ease of use.
                    </p>
                    <div class="project-tags">
                        <span class="project-tag">UI Design</span>
                        <span class="project-tag">UX Research</span>
                        <span class="project-tag">Prototyping</span>
                        <span class="project-tag">Figma</span>
                    </div>
                    <div class="project-links">
                        <a href="#" class="project-link">
                            <i class="fas fa-mobile-alt"></i> View Prototype
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Portfolio Stats -->
<section class="portfolio-stats">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item">
                <h3 class="counter" data-target="120">0</h3>
                <p>Projects Completed</p>
            </div>
            <div class="stat-item">
                <h3 class="counter" data-target="85">0</h3>
                <p>Happy Clients</p>
            </div>
            <div class="stat-item">
                <h3 class="counter" data-target="500">0</h3>
                <p>Hours of Work</p>
            </div>
            <div class="stat-item">
                <h3 class="counter" data-target="98">0</h3>
                <p>Success Rate</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="portfolio-cta">
    <div class="container">
        <h2>Have a Project in Mind?</h2>
        <p style="max-width: 600px; margin: 0 auto 30px; color: #64748b;">
            Let's discuss your project and create something amazing together. 
            Whether it's web development, passport services, or creative design, 
            I'm here to help you succeed.
        </p>
        <a href="contact.php" class="btn btn-primary" style="padding: 15px 40px; font-size: 1.1rem;">
            <i class="fas fa-paper-plane"></i> Start Your Project
        </a>
    </div>
</section>

<!-- Video Modal -->
<div class="video-modal" id="videoModal">
    <div class="modal-content">
        <span class="close-modal">&times;</span>
        <div class="video-container">
            <iframe width="560" height="315" src="" frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen></iframe>
        </div>
    </div>
</div>

<script>
// Portfolio Filtering
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const projectCards = document.querySelectorAll('.project-card');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');
            
            const filterValue = this.getAttribute('data-filter');
            
            // Show/hide projects based on filter
            projectCards.forEach(card => {
                if (filterValue === 'all' || card.getAttribute('data-category') === filterValue) {
                    card.style.display = 'block';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 100);
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 300);
                }
            });
        });
    });
    
    // Counter Animation
    const counters = document.querySelectorAll('.counter');
    const speed = 200;
    
    const animateCounters = () => {
        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            const count = +counter.innerText;
            const increment = target / speed;
            
            if (count < target) {
                counter.innerText = Math.ceil(count + increment);
                setTimeout(animateCounters, 1);
            } else {
                counter.innerText = target;
            }
        });
    };
    
    // Start counter animation when stats section is in view
    const statsSection = document.querySelector('.portfolio-stats');
    const observer = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting) {
            animateCounters();
            observer.unobserve(statsSection);
        }
    });
    
    if (statsSection) {
        observer.observe(statsSection);
    }
    
    // Video Modal
    const videoLinks = document.querySelectorAll('[data-video]');
    const videoModal = document.getElementById('videoModal');
    const closeModal = document.querySelector('.close-modal');
    
    videoLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const videoId = this.getAttribute('data-video');
            // In a real implementation, you would load the actual video
            const videoUrl = `https://www.youtube.com/embed/dQw4w9WgXcQ`; // Example URL
            
            const iframe = videoModal.querySelector('iframe');
            iframe.src = videoUrl;
            
            videoModal.style.display = 'flex';
        });
    });
    
    closeModal.addEventListener('click', function() {
        videoModal.style.display = 'none';
        const iframe = videoModal.querySelector('iframe');
        iframe.src = '';
    });
    
    window.addEventListener('click', function(e) {
        if (e.target === videoModal) {
            videoModal.style.display = 'none';
            const iframe = videoModal.querySelector('iframe');
            iframe.src = '';
        }
    });
});

// Add modal styles
const modalStyle = document.createElement('style');
modalStyle.textContent = `
    .video-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.9);
        z-index: 9999;
        justify-content: center;
        align-items: center;
    }
    
    .modal-content {
        position: relative;
        width: 90%;
        max-width: 800px;
        background: white;
        border-radius: 10px;
        padding: 20px;
    }
    
    .close-modal {
        position: absolute;
        top: 10px;
        right: 15px;
        font-size: 30px;
        color: #333;
        cursor: pointer;
    }
    
    .video-container {
        position: relative;
        padding-bottom: 56.25%;
        height: 0;
        overflow: hidden;
    }
    
    .video-container iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }
`;
document.head.appendChild(modalStyle);
</script>

<?php include '../includes/footer.php'; ?>