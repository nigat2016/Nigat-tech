<?php
require_once '../includes/config.php';
$pageTitle = "About Us - Nigat Tech";
?>
<?php include '../includes/header.php'; ?>

<div class="simple-about-page">
    <div class="container">
        <div class="about-header">
            <h1>About Nigat Tech</h1>
            <p>Professional technology solutions with a personal touch</p>
        </div>
        
        <div class="about-content">
            <div class="founder-profile">
                <div class="founder-photo">
                    <img src="../assets/images/profile/your-photo.jpg.jpg" 
                         alt="Founder - Nigat Tech"
                         onerror="this.src='../assets/images/profile/default-avatar.jpg'">
                </div>
                
                <div class="founder-info">
                    <h2>Meet the Founder</h2>
                    <h3>Nigatu Desta</h3>
                    <p class="title">Founder & Lead Developer</p>
                    
                    <div class="experience">
                        <p><i class="fas fa-check-circle"></i> 3+ Years in Technology Industry</p>
                        <p><i class="fas fa-check-circle"></i> 30+ Satisfied Clients</p>
                        <p><i class="fas fa-check-circle"></i> Specialized in Passport Services</p>
                        <p><i class="fas fa-check-circle"></i> Full-Stack Web Development Expert</p>
                    </div>
                    
                    <p class="bio">
                        With a passion for technology and helping people, I founded Nigat Tech to provide 
                        reliable and efficient technology services. From passport processing to web 
                        development, each project is handled with care and professionalism.
                    </p>
                    
                    <div class="contact-buttons">
                        <a href="contact.php" class="btn btn-primary">
                            <i class="fas fa-envelope"></i> Contact Me
                        </a>
                        <a href="services.php" class="btn btn-secondary">
                            <i class="fas fa-list"></i> View Services
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="company-info">
                <h2>Our Story</h2>
                <p>Nigat Tech was founded with a simple mission: to make technology accessible and beneficial for everyone. What started as a one-person operation has grown into a trusted service provider for individuals and businesses alike.</p>
                
                <div class="values">
                    <div class="value-item">
                        <i class="fas fa-shield-alt"></i>
                        <h4>Reliability</h4>
                        <p>Consistent, dependable service you can count on</p>
                    </div>
                    <div class="value-item">
                        <i class="fas fa-bolt"></i>
                        <h4>Efficiency</h4>
                        <p>Fast turnaround without compromising quality</p>
                    </div>
                    <div class="value-item">
                        <i class="fas fa-handshake"></i>
                        <h4>Trust</h4>
                        <p>Building long-term relationships with clients</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.simple-about-page {
    padding: 60px 0;
}

.about-header {
    text-align: center;
    margin-bottom: 50px;
}

.about-header h1 {
    color: #2563eb;
    margin-bottom: 15px;
}

.founder-profile {
    display: flex;
    gap: 40px;
    margin-bottom: 60px;
    align-items: flex-start;
}

.founder-photo {
    flex: 0 0 300px;
}

.founder-photo img {
    width: 100%;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.founder-info {
    flex: 1;
}

.founder-info h2 {
    color: #2563eb;
    margin-bottom: 10px;
}

.founder-info h3 {
    color: #1e293b;
    margin-bottom: 5px;
}

.founder-info .title {
    color: #7c3aed;
    font-weight: 500;
    margin-bottom: 20px;
}

.experience {
    background: #f8fafc;
    padding: 20px;
    border-radius: 10px;
    margin: 20px 0;
}

.experience p {
    margin: 10px 0;
    color: #4b5563;
}

.experience i {
    color: #10b981;
    margin-right: 10px;
}

.bio {
    line-height: 1.8;
    color: #64748b;
    margin: 20px 0;
}

.contact-buttons {
    display: flex;
    gap: 15px;
    margin-top: 30px;
}

.company-info {
    background: #f8fafc;
    padding: 40px;
    border-radius: 15px;
}

.values {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
    margin-top: 40px;
}

.value-item {
    text-align: center;
    padding: 30px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

.value-item i {
    font-size: 2.5rem;
    color: #2563eb;
    margin-bottom: 20px;
}

@media (max-width: 768px) {
    .founder-profile {
        flex-direction: column;
    }
    
    .founder-photo {
        flex: 0 0 auto;
        width: 100%;
        max-width: 300px;
        margin: 0 auto;
    }
    
    .contact-buttons {
        flex-direction: column;
    }
}
</style>

<?php include '../includes/footer.php'; ?>
