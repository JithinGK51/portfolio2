<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Get profile data
$profile = getProfileData();
$skills = getSkills();
$projects = getProjects();
$blogPosts = getBlogPosts();
$analytics = getAnalytics();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($profile['name']); ?> - Portfolio</title>
    <link rel="stylesheet" href="./assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body data-theme="light">
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <span><?php echo htmlspecialchars($profile['name']); ?></span>
            </div>
            <div class="nav-menu">
                <a href="#home" class="nav-link">Home</a>
                <a href="#about" class="nav-link">About</a>
                <a href="#projects" class="nav-link">Projects</a>
                <a href="#resume" class="nav-link">Resume</a>
                <a href="#blog" class="nav-link">Blog</a>
                <a href="#contact" class="nav-link">Contact</a>
            </div>
            <div class="nav-toggle">
                <button class="theme-toggle" id="themeToggle">
                    <i class="fas fa-moon"></i>
                </button>
                <button class="menu-toggle" id="menuToggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </nav>

    <!-- Home Section -->
    <section id="home" class="hero-section">
        <!-- Beach Waves (Light Mode) -->
        <div class="waves">
            <div class="wave"></div>
            <div class="wave"></div>
            <div class="wave"></div>
        </div>
        
        <!-- Beach Sparkles/Seafoam (Light Mode) -->
        <div class="sparkles">
            <div class="sparkle"></div>
            <div class="sparkle"></div>
            <div class="sparkle"></div>
            <div class="sparkle"></div>
            <div class="sparkle"></div>
            <div class="sparkle"></div>
            <div class="sparkle"></div>
            <div class="sparkle"></div>
        </div>
        
        <!-- Beach Seagulls (Light Mode) -->
        <div class="seagulls">
            <div class="seagull"></div>
            <div class="seagull"></div>
            <div class="seagull"></div>
        </div>
        
        <!-- Beach Shells (Light Mode) -->
        <div class="beach-shells">
            <div class="beach-shell"></div>
            <div class="beach-shell"></div>
            <div class="beach-shell"></div>
        </div>
        
        <!-- Space Stars (Dark Mode) -->
        <div class="space-stars">
            <div class="star"></div>
            <div class="star"></div>
            <div class="star"></div>
            <div class="star"></div>
            <div class="star"></div>
            <div class="star"></div>
            <div class="star"></div>
            <div class="star"></div>
            <div class="star"></div>
            <div class="star"></div>
            <div class="star"></div>
            <div class="star"></div>
        </div>
        
        <!-- Space Planets (Dark Mode) -->
        <div class="space-planets">
            <div class="planet planet-1"></div>
            <div class="planet planet-2"></div>
            <div class="planet planet-3"></div>
        </div>
        
        <!-- Space Comets (Dark Mode) -->
        <div class="space-comets">
            <div class="comet comet-1"></div>
            <div class="comet comet-2"></div>
        </div>
        
        <!-- Space Nebula (Dark Mode) -->
        <div class="space-nebula">
            <div class="nebula nebula-1"></div>
            <div class="nebula nebula-2"></div>
        </div>
        
        <!-- Aurora Borealis (Dark Mode) -->
        <div class="aurora-borealis">
            <div class="aurora-wave"></div>
            <div class="aurora-wave"></div>
            <div class="aurora-wave"></div>
        </div>
        
        <!-- Floating Clouds -->
        <div class="clouds">
            <div class="cloud"></div>
            <div class="cloud"></div>
            <div class="cloud"></div>
        </div>
        
        <!-- Drifting Clouds -->
        <div class="drifting-cloud"></div>
        <div class="drifting-cloud"></div>
        
        <!-- Wind Waving Elements -->
        <div class="wind-elements">
            <div class="wind-wave"></div>
            <div class="wind-wave"></div>
            <div class="wind-wave"></div>
            <div class="wind-wave"></div>
            <div class="wind-wave"></div>
            <div class="wind-wave"></div>
            <div class="wind-wave"></div>
            <div class="wind-wave"></div>
        </div>
        
        <!-- Binary Rain Animation (Dark Mode) -->
        <div class="binary-rain">
            <!-- Binary Rain Columns -->
            <div class="binary-column">
                <div class="binary-character">1</div>
                <div class="binary-character">0</div>
                <div class="binary-character">1</div>
                <div class="binary-character">0</div>
                <div class="binary-character">1</div>
            </div>
            <div class="binary-column">
                <div class="binary-character">0</div>
                <div class="binary-character">1</div>
                <div class="binary-character">0</div>
                <div class="binary-character">1</div>
                <div class="binary-character">0</div>
            </div>
            <div class="binary-column">
                <div class="binary-character">1</div>
                <div class="binary-character">1</div>
                <div class="binary-character">0</div>
                <div class="binary-character">0</div>
                <div class="binary-character">1</div>
            </div>
            <div class="binary-column">
                <div class="binary-character">0</div>
                <div class="binary-character">0</div>
                <div class="binary-character">1</div>
                <div class="binary-character">1</div>
                <div class="binary-character">0</div>
            </div>
            <div class="binary-column">
                <div class="binary-character">1</div>
                <div class="binary-character">0</div>
                <div class="binary-character">1</div>
                <div class="binary-character">0</div>
                <div class="binary-character">1</div>
            </div>
            <div class="binary-column">
                <div class="binary-character">0</div>
                <div class="binary-character">1</div>
                <div class="binary-character">0</div>
                <div class="binary-character">1</div>
                <div class="binary-character">0</div>
            </div>
            <div class="binary-column">
                <div class="binary-character">1</div>
                <div class="binary-character">1</div>
                <div class="binary-character">0</div>
                <div class="binary-character">0</div>
                <div class="binary-character">1</div>
            </div>
            <div class="binary-column">
                <div class="binary-character">0</div>
                <div class="binary-character">0</div>
                <div class="binary-character">1</div>
                <div class="binary-character">1</div>
                <div class="binary-character">0</div>
            </div>
            <div class="binary-column">
                <div class="binary-character">1</div>
                <div class="binary-character">0</div>
                <div class="binary-character">1</div>
                <div class="binary-character">0</div>
                <div class="binary-character">1</div>
            </div>
            <div class="binary-column">
                <div class="binary-character">0</div>
                <div class="binary-character">1</div>
                <div class="binary-character">0</div>
                <div class="binary-character">1</div>
                <div class="binary-character">0</div>
            </div>
        </div>
        
        <!-- Sun and UV Rays Animation (Light Mode) -->
        <div class="sun-container">
            <div class="sun">
                <div class="sun-core"></div>
                <div class="sun-glow"></div>
                <div class="sun-inner-glow"></div>
            </div>
            <div class="uv-rays">
                <div class="uv-ray"></div>
                <div class="uv-ray"></div>
                <div class="uv-ray"></div>
                <div class="uv-ray"></div>
                <div class="uv-ray"></div>
                <div class="uv-ray"></div>
                <div class="uv-ray"></div>
                <div class="uv-ray"></div>
                <div class="uv-ray"></div>
                <div class="uv-ray"></div>
                <div class="uv-ray"></div>
                <div class="uv-ray"></div>
            </div>
            <div class="sun-particles">
                <div class="sun-particle"></div>
                <div class="sun-particle"></div>
                <div class="sun-particle"></div>
                <div class="sun-particle"></div>
                <div class="sun-particle"></div>
                <div class="sun-particle"></div>
                <div class="sun-particle"></div>
                <div class="sun-particle"></div>
            </div>
            <!-- Heat Wave Effects -->
            <div class="heat-waves">
                <div class="heat-wave"></div>
                <div class="heat-wave"></div>
                <div class="heat-wave"></div>
                <div class="heat-wave"></div>
                <div class="heat-wave"></div>
            </div>
            <!-- Light Rays -->
            <div class="light-rays">
                <div class="light-ray"></div>
                <div class="light-ray"></div>
                <div class="light-ray"></div>
                <div class="light-ray"></div>
                <div class="light-ray"></div>
                <div class="light-ray"></div>
            </div>
            <!-- Summer Elements -->
            <div class="summer-elements">
                <div class="butterfly"></div>
                <div class="butterfly"></div>
                <div class="butterfly"></div>
                <div class="bird"></div>
                <div class="bird"></div>
            </div>
        </div>
        
        <div class="hero-container">
            <div class="hero-content">
                <h1 class="hero-title"><?php echo htmlspecialchars($profile['name']); ?></h1>
                <p class="hero-tagline"><?php echo htmlspecialchars($profile['tagline']); ?></p>
                <div class="hero-buttons">
                    <a href="#projects" class="btn btn-primary">View My Work</a>
                    <a href="#contact" class="btn btn-secondary">Get In Touch</a>
                </div>
            </div>
            <div class="profile-image">
                <img src="./<?php echo htmlspecialchars($profile['image']); ?>" alt="Profile Picture" class="profile-pic">
            </div>
        </div>
        
        <div class="scroll-indicator">
            <div class="scroll-arrow"></div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about-section">
        <div class="container">
            <h2 class="section-title">About Me</h2>
            <div class="about-content">
                <div class="about-text">
                    <p><?php echo nl2br(htmlspecialchars($profile['bio'])); ?></p>
                    <div class="social-links">
                        <?php if ($profile['github']): ?>
                            <a href="<?php echo htmlspecialchars($profile['github']); ?>" target="_blank" class="social-link">
                                <i class="fab fa-github"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($profile['linkedin']): ?>
                            <a href="<?php echo htmlspecialchars($profile['linkedin']); ?>" target="_blank" class="social-link">
                                <i class="fab fa-linkedin"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($profile['twitter']): ?>
                            <a href="<?php echo htmlspecialchars($profile['twitter']); ?>" target="_blank" class="social-link">
                                <i class="fab fa-twitter"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="skills-container">
                    <h3>Skills & Expertise</h3>
                    <div class="skills-grid">
                        <?php foreach ($skills as $skill): ?>
                            <div class="skill-item" data-percentage="<?php echo $skill['percentage']; ?>">
                                <div class="skill-info">
                                    <span class="skill-name"><?php echo htmlspecialchars($skill['name']); ?></span>
                                    <span class="skill-percentage"><?php echo $skill['percentage']; ?>%</span>
                                </div>
                                <div class="skill-bar">
                                    <div class="skill-progress" style="width: <?php echo $skill['percentage']; ?>%"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects" class="projects-section">
        <div class="container">
            <h2 class="section-title">My Projects</h2>
            <div class="projects-grid">
                <?php foreach ($projects as $project): ?>
                    <div class="project-card" data-project-id="<?php echo $project['id']; ?>">
                        <div class="project-image">
                            <?php if (!empty($project['image']) && file_exists('./' . $project['image'])): ?>
                                <img src="./<?php echo htmlspecialchars($project['image']); ?>" alt="<?php echo htmlspecialchars($project['title']); ?>">
                            <?php else: ?>
                                <div class="no-image-placeholder">
                                    <i class="fas fa-image"></i>
                                    <span>No Image</span>
                                </div>
                            <?php endif; ?>
                            <div class="project-overlay">
                                <div class="project-links">
                                    <?php if ($project['github_link']): ?>
                                        <a href="<?php echo htmlspecialchars($project['github_link']); ?>" target="_blank" class="project-link">
                                            <i class="fab fa-github"></i>
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($project['live_link']): ?>
                                        <a href="<?php echo htmlspecialchars($project['live_link']); ?>" target="_blank" class="project-link">
                                            <i class="fas fa-external-link-alt"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="project-content">
                            <h3 class="project-title"><?php echo htmlspecialchars($project['title']); ?></h3>
                            <p class="project-description"><?php echo htmlspecialchars($project['description']); ?></p>
                            <div class="project-tags">
                                <?php 
                                $tags = explode(',', $project['tags']);
                                foreach ($tags as $tag): 
                                    $tag = trim($tag);
                                    if ($tag):
                                ?>
                                    <span class="project-tag"><?php echo htmlspecialchars($tag); ?></span>
                                <?php 
                                    endif;
                                endforeach; 
                                ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Resume Section -->
    <section id="resume" class="resume-section">
        <div class="container">
            <h2 class="section-title">Resume</h2>
            <div class="resume-content">
                <div class="resume-text">
                    <p>Download my resume to learn more about my experience and qualifications.</p>
                    <?php if ($profile['resume']): ?>
                        <a href="./<?php echo htmlspecialchars($profile['resume']); ?>" download class="btn btn-primary">
                            <i class="fas fa-download"></i> Download Resume
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Blog Section -->
    <section id="blog" class="blog-section">
        <div class="container">
            <h2 class="section-title">Latest Blog Posts</h2>
            <div class="blog-grid">
                <?php foreach (array_slice($blogPosts, 0, 6) as $post): ?>
                    <article class="blog-card">
                        <div class="blog-image">
                            <?php if (!empty($post['image']) && file_exists('./' . $post['image'])): ?>
                                <img src="./<?php echo htmlspecialchars($post['image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>">
                            <?php else: ?>
                                <div class="no-image-placeholder">
                                    <i class="fas fa-image"></i>
                                    <span>No Image</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="blog-content">
                            <div class="blog-meta">
                                <span class="blog-date"><?php echo date('M d, Y', strtotime($post['created_at'])); ?></span>
                            </div>
                            <h3 class="blog-title"><?php echo htmlspecialchars($post['title']); ?></h3>
                            <p class="blog-excerpt"><?php echo htmlspecialchars(substr($post['content'], 0, 150)) . '...'; ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact-section">
        <div class="container">
            <h2 class="section-title">Get In Touch</h2>
            <div class="contact-content">
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <span><?php echo htmlspecialchars($profile['email']); ?></span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?php echo htmlspecialchars($profile['location']); ?></span>
                    </div>
                </div>
                <form class="contact-form" id="contactForm">
                    <div class="form-group">
                        <input type="text" id="name" name="name" required placeholder="Your Name">
                    </div>
                    <div class="form-group">
                        <input type="email" id="email" name="email" required placeholder="Your Email">
                    </div>
                    <div class="form-group">
                        <textarea id="message" name="message" required placeholder="Your Message" rows="5"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($profile['name']); ?>. All rights reserved.</p>
        </div>
    </footer>

    <script src="./assets/js/main.js"></script>
</body>
</html>
