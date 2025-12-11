<?php 
include 'config.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyInfotech Computer Institute</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <a href="#" class="logo">SkyInfotech</a>
            <ul class="nav-links">
                <li><a href="#home" class="active">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#gallery">Gallery</a></li>
                <li><a href="#blog">Blog</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            <div class="menu-toggle">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="parallax hero-section" data-parallax="scroll" data-image-src="images/hero-bg.jpg">
        <div class="hero-content">
            <h1>Empowering Your Digital Future</h1>
            <p>Join the best computer institute in town and master in-demand tech skills</p>
            <div class="cta-buttons">
                <a href="#courses" class="btn primary">Explore Courses</a>
                <a href="#contact" class="btn secondary">Contact Us</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about-section">
        <div class="container">
            <div class="section-header">
                <h2>About Our Institute</h2>
                <p>Transforming lives through technology education</p>
            </div>
            <div class="about-content">
                <div class="about-text" data-parallax="scroll" data-position="left">
                    <h3>Who We Are</h3>
                    <p>SkyInfotech Computer Institute has been a pioneer in IT education since 2005. We've trained over 10,000 students who are now working in top tech companies worldwide.</p>
                    <p>Our mission is to provide affordable, quality education in emerging technologies to empower individuals and communities.</p>
                    <ul class="about-features">
                        <li><i class="fas fa-check-circle"></i> Certified Instructors</li>
                        <li><i class="fas fa-check-circle"></i> Hands-on Training</li>
                        <li><i class="fas fa-check-circle"></i> Job Placement Assistance</li>
                        <li><i class="fas fa-check-circle"></i> Modern Computer Labs</li>
                    </ul>
                </div>
                <div class="about-image" data-parallax="scroll" data-position="right">
                    <img src="images/about-img.jpeg" alt="Our Institute">
                </div>
            </div>
        </div>
    </section>

    <!-- Courses Section -->
    
<section id="courses" class="parallax courses-section" data-parallax="scroll" data-image-src="images/courses-bg.jpeg">
    <div class="container">
        <div class="section-header">
            <h2>Our Courses</h2>
            <p>Comprehensive programs for all skill levels</p>
        </div>
        <div class="courses-grid">
            <?php
            $result = mysqli_query($conn, "SELECT * FROM courses");
            
            while ($row = mysqli_fetch_assoc($result)) {
            ?>
                <div class="course-card">
                    <div class="course-icon">
                        <i class="<?php echo $row['icon']; ?>"></i>
                    </div>
                    <h3><?php echo $row['title']; ?></h3>
                    <p><?php echo $row['description']; ?></p>
                    <!-- Updated enroll button linking to enroll.php -->
                    <a href="enroll.php?course_id=<?php echo $row['id']; ?>" 
                    class="btn enroll-btn enroll-course-btn" 
                    data-course-id="<?php echo $row['id']; ?>"
                    data-course-title="<?php echo htmlspecialchars($row['title']); ?>">
                        Enroll Now
                    </a>
                </div>
            <?php } ?>
        </div>
        <div class="text-center">
            <a href="#" class="btn primary">View All Courses</a>
        </div>
    </div>
</section>

    <!-- Gallery Section -->
   
<section id="gallery" class="gallery-section">
    <div class="container">
        <div class="section-header">
            <h2>Our Gallery</h2>
            <p>Moments from our institute</p>
        </div>
        <div class="gallery-grid">
            <?php
            // Fetch gallery images from database
            $gallery_query = "SELECT * FROM gallery ORDER BY id DESC";
            $gallery_result = mysqli_query($conn, $gallery_query);
            
            // Check if there are images
            if(mysqli_num_rows($gallery_result) > 0) {
                $speeds = [0.1, 0.2, 0.3, 0.4]; // Parallax speeds
                $counter = 0;
                
                while($gallery = mysqli_fetch_assoc($gallery_result)) {
                    $speed = $speeds[$counter % count($speeds)]; // Cycle through speeds
            ?>
            <div class="gallery-item" data-parallax="scroll" data-speed="<?php echo $speed; ?>">
                <img src="uploads/<?php echo htmlspecialchars($gallery['image']); ?>" 
                     alt="<?php echo htmlspecialchars($gallery['title']); ?>">
                <div class="gallery-overlay">
                    <?php if(!empty($gallery['title'])): ?>
                    <h3><?php echo htmlspecialchars($gallery['title']); ?></h3>
                    <?php endif; ?>
                </div>
            </div>
            <?php
                    $counter++;
                }
            } else {
                // If no images in database, show message
                echo '<div class="no-gallery-message" style="grid-column: 1/-1; text-align: center; padding: 40px;">
                        <i class="fas fa-images" style="font-size: 48px; color: #ccc; margin-bottom: 20px;"></i>
                        <h3>Gallery Coming Soon</h3>
                        <p>Photos will be added soon. Check back later!</p>
                      </div>';
            }
            ?>
        </div>
    </div>
</section>

    <!-- Blog Section -->
    <section id="blog" class="parallax blog-section" data-parallax="scroll" data-image-src="images/blog-bg.jpeg">
        <div class="container">
            <div class="section-header">
                <h2>Latest Blogs</h2>
                <p>Insights and updates from our institute</p>
            </div>
            <div class="blog-grid">
    <?php
    include('config.php'); // Adjust path as needed
    
    $result = mysqli_query($conn, "SELECT * FROM blogs WHERE status = 'published' ORDER BY created_at DESC LIMIT 3");
    
    if(mysqli_num_rows($result) > 0) {
        $parallax_speeds = [0.2, 0.3, 0.4];
        $counter = 0;
        
        while ($row = mysqli_fetch_assoc($result)) {
            $speed = $parallax_speeds[$counter];
    ?>
    <article class="blog-post" data-parallax="scroll" data-speed="<?php echo $speed; ?>">
        <div class="blog-image">
            <?php if(!empty($row['image_path'])): ?>
                <img src="<?php echo htmlspecialchars($row['image_path']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
            <?php else: ?>
                <div class="no-image-placeholder">
                    <i class="fas fa-image"></i>
                    <span>No Image</span>
                </div>
            <?php endif; ?>
        </div>
        <div class="blog-content">
            <span class="blog-date">
                <?php echo date('F j, Y', strtotime($row['created_at'])); ?>
            </span>
            <h3><?php echo htmlspecialchars($row['title']); ?></h3>
            <p>
                <?php 
                if(!empty($row['excerpt'])) {
                    echo htmlspecialchars($row['excerpt']);
                } else {
                    $content = strip_tags($row['content']);
                    echo htmlspecialchars(substr($content, 0, 100)) . '...';
                }
                ?>
            </p>
            <a href="blog-single.php?id=<?php echo $row['id']; ?>" class="read-more">
                Read More <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </article>
    <?php 
            $counter++;
            if($counter >= 3) break; // Limit to 3 posts
        }
    } else {
        echo '<div class="no-blogs-message"><p>No blog posts available yet. Check back soon!</p></div>';
    }
    ?>
</div>
            <div class="text-center">
                <a href="#" class="btn primary">View All Blogs</a>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact-section">
        <div class="container">
            <div class="section-header">
                <h2>Contact Us</h2>
                <p>Get in touch with our team</p>
            </div>
            <div class="contact-content">
                <div class="contact-info" data-parallax="scroll" data-position="left">
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <h3>Address</h3>
                        <p>Madhyabindy-10, Aarungkhola</p>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-phone-alt"></i>
                        <h3>Phone</h3>
                        <p>+977 9847270265</p>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-envelope"></i>
                        <h3>Email</h3>
                        <p>skyinfotech252@gmail.com</p>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-clock"></i>
                        <h3>Working Hours</h3>
                        <p>Monday - Friday: 9am - 6pm</p>
                        <p>Saturday: 10am - 4pm</p>
                    </div>
                </div>
                <div class="contact-form" data-parallax="scroll" data-position="right">
                    <form action="admin/save_contact.php" method="POST">
                        <div class="form-group">
                            <input type="text" name="name" placeholder="Your Name" required>
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" placeholder="Your Email" required>
                        </div>
                        <div class="form-group">
                            <input type="text" name="subject" placeholder="Subject">
                        </div>
                        <div class="form-group">
                            <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
                        </div>
                        <button type="submit" class="btn primary">Send Message</button>
                    </form>

                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-col">
                    <h3>SkyInfotech</h3>
                    <p>Empowering individuals with cutting-edge technology education since 2005.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#courses">Courses</a></li>
                        <li><a href="#gallery">Gallery</a></li>
                        <li><a href="#blog">Blog</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Courses</h3>
                    <ul>
                        <li><a href="#">Web Development</a></li>
                        <li><a href="#">Mobile App Development</a></li>
                        <li><a href="#">Data Science</a></li>
                        <li><a href="#">Cyber Security</a></li>
                        <li><a href="#">Graphic Design</a></li>
                        <li><a href="#">Digital Marketing</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Newsletter</h3>
                    <p>Subscribe to our newsletter for the latest updates.</p>
                    <form class="newsletter-form">
                        <input type="email" placeholder="Your Email" required>
                        <button type="submit"><i class="fas fa-paper-plane"></i></button>
                    </form>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2023 SkyInfotech Computer Institute. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/parallax.js/1.5.0/parallax.min.js"></script>
    <script src="script.js"></script>
</body>
</html>