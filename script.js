document.addEventListener('DOMContentLoaded', function() {
    // Mobile Menu Toggle
    const menuToggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.nav-links');
    
    menuToggle.addEventListener('click', function() {
        navLinks.classList.toggle('active');
        this.querySelector('i').classList.toggle('fa-times');
        this.querySelector('i').classList.toggle('fa-bars');
    });
    
    // Smooth Scrolling for Navigation Links
    document.querySelectorAll('nav a').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            if(targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if(targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 80,
                    behavior: 'smooth'
                });
                
                // Close mobile menu if open
                if(navLinks.classList.contains('active')) {
                    navLinks.classList.remove('active');
                    menuToggle.querySelector('i').classList.remove('fa-times');
                    menuToggle.querySelector('i').classList.add('fa-bars');
                }
            }
        });
    });
    
    // Add active class to current section in navigation
    const sections = document.querySelectorAll('section');
    const navItems = document.querySelectorAll('nav a');
    
    window.addEventListener('scroll', function() {
        let current = '';
        
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.clientHeight;
            
            if(pageYOffset >= (sectionTop - 300)) {
                current = section.getAttribute('id');
            }
        });
        
        navItems.forEach(item => {
            item.classList.remove('active');
            if(item.getAttribute('href') === `#${current}`) {
                item.classList.add('active');
            }
        });
        
        // Add background to navbar on scroll
        if(window.scrollY > 100) {
            document.querySelector('.navbar').classList.add('scrolled');
        } else {
            document.querySelector('.navbar').classList.remove('scrolled');
        }
    });
    
    // Initialize Parallax Effects
    if(typeof Parallax !== 'undefined') {
        // Hero section parallax
        const heroParallax = new Parallax(document.querySelector('.hero-section'));
        
        // About section parallax
        const aboutText = document.querySelector('.about-text');
        const aboutImage = document.querySelector('.about-image');
        
        window.addEventListener('scroll', function() {
            const scrollPosition = window.scrollY;
            
            if(aboutText) {
                aboutText.style.transform = `translateX(${scrollPosition * 0.1}px)`;
            }
            
            if(aboutImage) {
                aboutImage.style.transform = `translateX(${-scrollPosition * 0.1}px)`;
            }
        });
        
        // Course cards parallax effect
        const courseCards = document.querySelectorAll('.course-card');
        
        courseCards.forEach(card => {
            const speed = card.getAttribute('data-speed') || 0.2;
            
            window.addEventListener('scroll', function() {
                const scrollPosition = window.scrollY;
                card.style.transform = `translateY(${scrollPosition * speed}px)`;
            });
        });
        
        // Gallery items parallax effect
        const galleryItems = document.querySelectorAll('.gallery-item');
        
        galleryItems.forEach((item, index) => {
            const speed = 0.1 + (index * 0.1);
            
            window.addEventListener('scroll', function() {
                const scrollPosition = window.scrollY;
                item.style.transform = `translateY(${scrollPosition * speed}px)`;
            });
        });
    }
    
    // Contact Form Submission
    const contactForm = document.getElementById('contactForm');
    if(contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form values
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const subject = document.getElementById('subject').value;
            const message = document.getElementById('message').value;
            
            // Here you would typically send the data to a server
            // For demo purposes, we'll just show an alert
            alert(`Thank you, ${name}! Your message has been received. We'll contact you soon at ${email}.`);
            
            // Reset form
            contactForm.reset();
        });
    }
    
    // Newsletter Form Submission
    const newsletterForm = document.querySelector('.newsletter-form');
    if(newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = this.querySelector('input').value;
            alert(`Thank you for subscribing with ${email}! You'll receive our updates soon.`);
            
            this.querySelector('input').value = '';
        });
    }
});

// Enrollment button functionality
document.addEventListener('DOMContentLoaded', function() {
    // Enrollment modal functionality (optional)
    const enrollButtons = document.querySelectorAll('.enroll-btn');
    const enrollmentModal = document.createElement('div');
    enrollmentModal.className = 'enrollment-modal';
    enrollmentModal.innerHTML = `
        <div class="modal-content">
            <h2>Course Enrollment</h2>
            <form id="enrollmentForm">
                <div class="form-group">
                    <input type="text" placeholder="Full Name" required>
                </div>
                <div class="form-group">
                    <input type="email" placeholder="Email Address" required>
                </div>
                <div class="form-group">
                    <input type="tel" placeholder="Phone Number" required>
                </div>
                <div class="form-group">
                    <select required>
                        <option value="">Select Course</option>
                        <!-- Options will be added dynamically -->
                    </select>
                </div>
                <button type="submit" class="btn primary">Submit Enrollment</button>
                <button type="button" class="btn secondary close-modal">Cancel</button>
            </form>
        </div>
    `;
    
    document.body.appendChild(enrollmentModal);
    
    enrollButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            // If you want to use modal instead of direct link
            const courseName = this.getAttribute('data-course');
            const courseLink = this.getAttribute('href');
            
            // If it's a direct link to enrollment page
            if (courseLink !== '#') {
                // Allow normal link behavior
                return;
            }
            
            // Otherwise show modal
            e.preventDefault();
            
            // Update modal with course info
            const modalTitle = enrollmentModal.querySelector('h2');
            const selectElement = enrollmentModal.querySelector('select');
            
            modalTitle.textContent = `Enroll in ${courseName}`;
            selectElement.innerHTML = `<option value="${courseName}">${courseName}</option>`;
            
            enrollmentModal.classList.add('active');
        });
    });
    
    // Close modal
    enrollmentModal.addEventListener('click', function(e) {
        if (e.target.classList.contains('enrollment-modal') || 
            e.target.classList.contains('close-modal')) {
            this.classList.remove('active');
        }
    });
    
    // Handle form submission
    document.getElementById('enrollmentForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        // Here you can add AJAX submission or form handling
        alert('Thank you for your interest! We will contact you shortly.');
        enrollmentModal.classList.remove('active');
        this.reset();
    });
});

// Enrollment system functions
document.addEventListener('DOMContentLoaded', function() {
    // Handle course enrollment clicks
    const enrollButtons = document.querySelectorAll('.enroll-course-btn');
    
    enrollButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            const courseId = this.getAttribute('data-course-id');
            const courseTitle = this.getAttribute('data-course-title');
            
            // Store course info for the enroll page
            localStorage.setItem('selectedCourseId', courseId);
            localStorage.setItem('selectedCourseTitle', courseTitle);
            
            // Optional: Show confirmation before redirecting
            const confirmEnroll = confirm(`You're about to enroll in: ${courseTitle}\n\nClick OK to proceed to enrollment form.`);
            
            if (!confirmEnroll) {
                e.preventDefault();
            }
        });
    });
    
    // Pre-fill course info on enroll page if coming from courses
    if (window.location.pathname.includes('enroll.php')) {
        const urlParams = new URLSearchParams(window.location.search);
        const courseId = urlParams.get('course_id');
        
        // If course_id is in URL, auto-fill the course field
        if (courseId) {
            // Fetch course details via AJAX if needed
            fetchCourseDetails(courseId);
        } else {
            // Check localStorage for course info
            const storedCourseId = localStorage.getItem('selectedCourseId');
            const storedCourseTitle = localStorage.getItem('selectedCourseTitle');
            
            if (storedCourseId && storedCourseTitle) {
                document.getElementById('course_name').value = storedCourseTitle;
                // You could add a hidden field for course_id
                const courseIdField = document.querySelector('input[name="course_id"]');
                if (courseIdField) {
                    courseIdField.value = storedCourseId;
                }
            }
        }
    }
    
    // Enrollment form validation
    const enrollmentForm = document.getElementById('enrollmentForm');
    if (enrollmentForm) {
        enrollmentForm.addEventListener('submit', function(e) {
            const phone = document.getElementById('phone').value;
            const email = document.getElementById('email').value;
            
            // Phone validation (Nepali format)
            const phoneRegex = /^[9][6-9]\d{8}$/;
            if (!phoneRegex.test(phone.replace(/\D/g, ''))) {
                e.preventDefault();
                alert('Please enter a valid Nepali phone number (starting with 98, 97, 96, etc.)');
                return false;
            }
            
            // Email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                alert('Please enter a valid email address');
                return false;
            }
            
            // Show loading animation
            const submitBtn = this.querySelector('.submit-btn');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            submitBtn.disabled = true;
            
            // Allow form submission
            return true;
        });
    }
    
    // Function to fetch course details
    function fetchCourseDetails(courseId) {
        // You could implement AJAX call here if needed
        // For now, the course info is already loaded via PHP
    }
    
    // Form input formatting
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            let value = this.value.replace(/\D/g, '');
            if (value.length > 10) {
                value = value.slice(0, 10);
            }
            
            // Format as +977 98-XXXX-XXX
            if (value.length > 0) {
                value = '+977 ' + value;
            }
            this.value = value;
        });
    }
});

// Smooth scroll to enroll form from courses
function scrollToEnroll(courseId, courseTitle) {
    // Store in localStorage for enroll page
    localStorage.setItem('selectedCourseId', courseId);
    localStorage.setItem('selectedCourseTitle', courseTitle);
    
    // Redirect to enroll page
    window.location.href = `enroll.php?course_id=${courseId}&course=${encodeURIComponent(courseTitle)}`;
}

// Course enrollment modal (optional)
function showEnrollmentModal(courseId, courseTitle) {
    const modal = document.createElement('div');
    modal.className = 'enrollment-modal';
    modal.innerHTML = `
        <div class="modal-content">
            <h2>Enroll in ${courseTitle}</h2>
            <p>You'll be redirected to the enrollment form.</p>
            <div class="modal-buttons">
                <button onclick="window.location.href='enroll.php?course_id=${courseId}'" class="btn primary">
                    Continue to Enrollment
                </button>
                <button onclick="this.closest('.enrollment-modal').remove()" class="btn secondary">
                    Cancel
                </button>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    setTimeout(() => modal.classList.add('active'), 10);
}
