// Main JavaScript for Portfolio Website
document.addEventListener('DOMContentLoaded', function() {
    // Initialize all functionality
    initThemeToggle();
    initSmoothScrolling();
    initContactForm();
    initAnimations();
    initProjectTracking();
    initMobileMenu();
});

// Theme Toggle Functionality
function initThemeToggle() {
    const themeToggle = document.getElementById('themeToggle');
    const body = document.body;
    const icon = themeToggle.querySelector('i');
    
    // Load saved theme from localStorage
    const savedTheme = localStorage.getItem('theme') || 'light';
    body.setAttribute('data-theme', savedTheme);
    updateThemeIcon(icon, savedTheme);
    updateThemeAnimations(savedTheme);
    
    themeToggle.addEventListener('click', function() {
        const currentTheme = body.getAttribute('data-theme');
        const newTheme = currentTheme === 'light' ? 'dark' : 'light';
        
        body.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        updateThemeIcon(icon, newTheme);
        updateThemeAnimations(newTheme);
        
        // Add transition effect
        body.style.transition = 'background-color 0.3s ease, color 0.3s ease';
        setTimeout(() => {
            body.style.transition = '';
        }, 300);
    });
}

function updateThemeIcon(icon, theme) {
    if (theme === 'dark') {
        icon.className = 'fas fa-sun';
    } else {
        icon.className = 'fas fa-moon';
    }
}

function updateThemeAnimations(theme) {
    const binaryRain = document.querySelector('.binary-rain');
    const sunContainer = document.querySelector('.sun-container');
    
    // Beach elements (light mode)
    const waves = document.querySelector('.waves');
    const sparkles = document.querySelector('.sparkles');
    const seagulls = document.querySelector('.seagulls');
    const beachShells = document.querySelector('.beach-shells');
    
    // Space elements (dark mode)
    const spaceStars = document.querySelector('.space-stars');
    const spacePlanets = document.querySelector('.space-planets');
    const spaceComets = document.querySelector('.space-comets');
    const spaceNebula = document.querySelector('.space-nebula');
    const auroraBorealis = document.querySelector('.aurora-borealis');
    
    if (theme === 'dark') {
        // Show space elements
        if (binaryRain) binaryRain.style.opacity = '1';
        if (sunContainer) sunContainer.style.opacity = '0';
        if (spaceStars) spaceStars.style.opacity = '1';
        if (spacePlanets) spacePlanets.style.opacity = '1';
        if (spaceComets) spaceComets.style.opacity = '1';
        if (spaceNebula) spaceNebula.style.opacity = '1';
        if (auroraBorealis) auroraBorealis.style.opacity = '1';
        
        // Hide beach elements
        if (waves) waves.style.opacity = '0';
        if (sparkles) sparkles.style.opacity = '0';
        if (seagulls) seagulls.style.opacity = '0';
        if (beachShells) beachShells.style.opacity = '0';
    } else {
        // Show beach elements
        if (binaryRain) binaryRain.style.opacity = '0';
        if (sunContainer) sunContainer.style.opacity = '1';
        if (waves) waves.style.opacity = '1';
        if (sparkles) sparkles.style.opacity = '1';
        if (seagulls) seagulls.style.opacity = '1';
        if (beachShells) beachShells.style.opacity = '1';
        
        // Hide space elements
        if (spaceStars) spaceStars.style.opacity = '0';
        if (spacePlanets) spacePlanets.style.opacity = '0';
        if (spaceComets) spaceComets.style.opacity = '0';
        if (spaceNebula) spaceNebula.style.opacity = '0';
        if (auroraBorealis) auroraBorealis.style.opacity = '0';
    }
    
    // Update CSS custom properties for theme-based animations
    const root = document.documentElement;
    if (theme === 'dark') {
        root.style.setProperty('--sun-opacity', '0');
        root.style.setProperty('--uv-opacity', '0');
        root.style.setProperty('--wave-opacity', '0');
        root.style.setProperty('--seagull-opacity', '0');
        root.style.setProperty('--shell-opacity', '0');
        root.style.setProperty('--star-opacity', '1');
        root.style.setProperty('--planet-opacity', '1');
        root.style.setProperty('--comet-opacity', '1');
        root.style.setProperty('--nebula-opacity', '1');
        root.style.setProperty('--aurora-opacity', '1');
    } else {
        root.style.setProperty('--sun-opacity', '1');
        root.style.setProperty('--uv-opacity', '1');
        root.style.setProperty('--wave-opacity', '1');
        root.style.setProperty('--seagull-opacity', '1');
        root.style.setProperty('--shell-opacity', '1');
        root.style.setProperty('--star-opacity', '0');
        root.style.setProperty('--planet-opacity', '0');
        root.style.setProperty('--comet-opacity', '0');
        root.style.setProperty('--nebula-opacity', '0');
        root.style.setProperty('--aurora-opacity', '0');
    }
}

// Smooth Scrolling for Navigation Links
function initSmoothScrolling() {
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            const targetSection = document.querySelector(targetId);
            
            if (targetSection) {
                const offsetTop = targetSection.offsetTop - 80; // Account for fixed navbar
                
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
                
                // Update active nav link
                updateActiveNavLink(targetId);
            }
        });
    });
}

function updateActiveNavLink(activeId) {
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === activeId) {
            link.classList.add('active');
        }
    });
}

// Contact Form Handling
function initContactForm() {
    const contactForm = document.getElementById('contactForm');
    
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            // Show loading state
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
            submitBtn.disabled = true;
            
            // Send form data
            fetch('process_contact.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(data.message, 'success');
                    contactForm.reset();
                } else {
                    showNotification(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('An error occurred. Please try again.', 'error');
            })
            .finally(() => {
                // Reset button state
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        });
    }
}

// Show notification messages
function showNotification(message, type = 'info') {
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notification => notification.remove());
    
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <span class="notification-message">${message}</span>
            <button class="notification-close">&times;</button>
        </div>
    `;
    
    // Add styles
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#6366f1'};
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 10px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        z-index: 10000;
        transform: translateX(100%);
        transition: transform 0.3s ease;
        max-width: 400px;
    `;
    
    // Add to page
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.style.transform = 'translateX(0)';
    }, 100);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        removeNotification(notification);
    }, 5000);
    
    // Close button functionality
    const closeBtn = notification.querySelector('.notification-close');
    closeBtn.addEventListener('click', () => {
        removeNotification(notification);
    });
}

function removeNotification(notification) {
    notification.style.transform = 'translateX(100%)';
    setTimeout(() => {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 300);
}

// Animation on Scroll
function initAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
            }
        });
    }, observerOptions);
    
    // Observe elements for animation
    const animateElements = document.querySelectorAll('.project-card, .blog-card, .skill-item');
    animateElements.forEach(el => {
        observer.observe(el);
    });
}

// Project Click Tracking
function initProjectTracking() {
    const projectCards = document.querySelectorAll('.project-card');
    
    projectCards.forEach(card => {
        const projectId = card.dataset.projectId;
        
        // Track clicks on project cards
        card.addEventListener('click', function(e) {
            // Don't track if clicking on links
            if (e.target.closest('.project-link')) {
                return;
            }
            
            // Track project click
            trackProjectClick(projectId);
        });
        
        // Track clicks on project links
        const projectLinks = card.querySelectorAll('.project-link');
        projectLinks.forEach(link => {
            link.addEventListener('click', function() {
                trackProjectClick(projectId);
            });
        });
    });
}

function trackProjectClick(projectId) {
    // Send tracking data to server
    fetch('track_project_click.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            project_id: projectId
        })
    }).catch(error => {
        console.error('Error tracking project click:', error);
    });
}

// Mobile Menu Toggle
function initMobileMenu() {
    const menuToggle = document.getElementById('menuToggle');
    const navMenu = document.querySelector('.nav-menu');
    
    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            this.classList.toggle('active');
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!menuToggle.contains(e.target) && !navMenu.contains(e.target)) {
                navMenu.classList.remove('active');
                menuToggle.classList.remove('active');
            }
        });
        
        // Close menu when clicking on nav links
        const navLinks = navMenu.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                navMenu.classList.remove('active');
                menuToggle.classList.remove('active');
            });
        });
    }
}

// Parallax Effect for Hero Section
function initParallax() {
    const heroSection = document.querySelector('.hero-section');
    
    if (heroSection) {
        window.addEventListener('scroll', function() {
            const scrolled = window.pageYOffset;
            const rate = scrolled * -0.5;
            
            heroSection.style.transform = `translateY(${rate}px)`;
        });
    }
}

// Skill Progress Animation
function initSkillProgress() {
    const skillItems = document.querySelectorAll('.skill-item');
    
    const skillObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const skillItem = entry.target;
                const percentage = skillItem.dataset.percentage;
                const progressBar = skillItem.querySelector('.skill-progress');
                
                if (progressBar) {
                    progressBar.style.width = percentage + '%';
                    progressBar.style.animation = 'none';
                }
            }
        });
    }, { threshold: 0.5 });
    
    skillItems.forEach(item => {
        skillObserver.observe(item);
    });
}

// Typing Effect for Hero Title
function initTypingEffect() {
    const heroTitle = document.querySelector('.hero-title');
    
    if (heroTitle) {
        const text = heroTitle.textContent;
        heroTitle.textContent = '';
        
        let i = 0;
        const typeWriter = () => {
            if (i < text.length) {
                heroTitle.textContent += text.charAt(i);
                i++;
                setTimeout(typeWriter, 100);
            }
        };
        
        // Start typing effect after a delay
        setTimeout(typeWriter, 1000);
    }
}

// Lazy Loading for Images
function initLazyLoading() {
    const images = document.querySelectorAll('img[data-src]');
    
    const imageObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                imageObserver.unobserve(img);
            }
        });
    });
    
    images.forEach(img => {
        imageObserver.observe(img);
    });
}

// Binary Rain Animation
function initBinaryRain() {
    const binaryRain = document.querySelector('.binary-rain');
    if (!binaryRain) return;
    
    // Create dynamic binary characters
    function createBinaryStream() {
        const columns = binaryRain.querySelectorAll('.binary-column');
        
        // Animate binary columns
        columns.forEach((column, index) => {
            const characters = column.querySelectorAll('.binary-character');
            characters.forEach((char, charIndex) => {
                // Randomize binary characters
                char.textContent = Math.random() > 0.5 ? '1' : '0';
                
                // Add staggered animation delays
                char.style.animationDelay = `${(index * 2) + (charIndex * 0.5)}s`;
                
                // Randomize opacity for depth effect
                char.style.opacity = 0.3 + (Math.random() * 0.7);
            });
        });
    }
    
    // Initialize binary rain
    createBinaryStream();
    
    // Refresh binary rain every 20 seconds for variety
    setInterval(createBinaryStream, 20000);
    

}

// Scroll Progress Indicator
function initScrollProgress() {
    const progressBar = document.createElement('div');
    progressBar.className = 'scroll-progress';
    progressBar.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 0%;
        height: 3px;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        z-index: 10001;
        transition: width 0.1s ease;
    `;
    
    document.body.appendChild(progressBar);
    
    window.addEventListener('scroll', function() {
        const scrolled = (window.pageYOffset / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
        progressBar.style.width = scrolled + '%';
    });
}

// Initialize additional features
document.addEventListener('DOMContentLoaded', function() {
    initParallax();
    initSkillProgress();
    initTypingEffect();
    initLazyLoading();
    initScrollProgress();
    initBinaryRain();
});

// Add CSS for additional features
const additionalStyles = `
    .nav-menu.active {
        display: flex !important;
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: var(--bg-primary);
        flex-direction: column;
        padding: 1rem;
        box-shadow: var(--shadow-medium);
        border-top: 1px solid var(--border-color);
    }
    
    .menu-toggle.active span:nth-child(1) {
        transform: rotate(45deg) translate(5px, 5px);
    }
    
    .menu-toggle.active span:nth-child(2) {
        opacity: 0;
    }
    
    .menu-toggle.active span:nth-child(3) {
        transform: rotate(-45deg) translate(7px, -6px);
    }
    
    .animate-in {
        animation: fadeInUp 0.6s ease-out forwards;
    }
    
    .lazy {
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .lazy.loaded {
        opacity: 1;
    }
    
    @media (max-width: 768px) {
        .nav-menu {
            display: none;
        }
    }
`;

// Inject additional styles
const styleSheet = document.createElement('style');
styleSheet.textContent = additionalStyles;
document.head.appendChild(styleSheet);
