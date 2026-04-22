<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NexCipta | Home</title>
  <link rel="icon" type="image/png" href="IMG\logo head.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="css/stylehome.css">
</head>
<body>

  <!-- HEADER -->
  <header class="navbar">
    <div class="logo">
      <a href="home.php">
        <img src="IMG\NexCiptaLogo.png" alt="NexCipta Logo">
      </a>
    </div>
    <nav>
      <ul>
        <li><a href="home.php" class="active">HOME</a></li>
        <li class="dropdown">
          <a href="#">SERVICES ▾</a>
          <ul class="dropdown-content">
            <li><a href="sds.php">Drone Surveillance</a></li>
            <li><a href="sdm.php">Drone Mapping</a></li>
            <li><a href="ssm.php">Support & Maintenance</a></li>
          </ul>
        </li>
        <li><a href="about.php">ABOUT</a></li>
        <li><a href="contact.php">CONTACT</a></li>
        <li><a href="login.php">LOG IN</a></li>
      </ul>
    </nav>
    <div class="search-bar">
      <input type="text" placeholder="Search..." id="searchInput">
    </div>
  </header>

  <!-- SNAP SCROLL CONTAINER -->
  <div class="snap-scroll-container">

    <!-- SECTION 1: HERO HOME -->
    <section class="snap-section herohome">
      <div class="herohome-text">
        <br><br><br>
        <h2>Empowering Industries Through<br><span>Smart Drone Technology</span></h2>
        <p>
          NexCipta delivers innovative aerial solutions that transform how businesses monitor, map, 
          and maintain their operations – ensuring safety, accuracy, and efficiency from above.
        </p>
        <button onclick="window.location.href='about.php'">
          Learn More
        </button>
      </div>
      <div class="herohome-img">
        <img src="IMG\Home.jpeg" alt="heroimg">
      </div>
    </section>

    <!-- SECTION 2: WELCOME -->
    <section class="snap-section welcome">
      <div class="welcome-content">
        <h3>Elevate Your Vision</h3>
        <h1>Welcome To NexCipta</h1>
        <p>
          At NexCipta, we specialize in delivering innovative drone solutions that redefine aerial operations. 
          Our services include drone surveillance, aerial mapping, and comprehensive support and maintenance. 
          Whether for urban development, environmental monitoring, or private projects, NexCipta offers reliable, 
          high-quality drone services designed to make data collection smarter and more efficient.
        </p>
      </div>
    </section>

    <!-- SECTION 3: OUR SERVICES -->
    <section class="snap-section service">
      <h2>Our Services</h2>
      <div class="service-grid">
        <div class="service-box">
          <div class="text-group">
            <p class="title">Drone Surveillance</p>
            <p>Real-time monitoring for security and site operations.</p>
          </div>
          <h3>01</h3>
        </div>

        <div class="service-box">
          <div class="text-group">
            <p class="title">Drone Mapping</p>
            <p>High-precision aerial mapping for planning and analytics.</p>
          </div>
          <h3>02</h3>
        </div>

        <div class="service-box">
          <div class="text-group">
            <p class="title">Support & Maintenance</p>
            <p>Reliable upkeep for hardware and software systems.</p>
          </div>
          <h3>03</h3>
        </div>
      </div>
    </section>

    <!-- SECTION 4: LATEST ACHIEVEMENTS -->
    <section class="snap-section achievement">
      <br>
      <h2>Latest Achievements</h2>
      <div class="achievement-grid">
        <div class="achievement-item">
          <img src="IMG\ach1.jpg" alt="Award">
          <div class="overlay-text">NexCipta Wins "Best Drone Innovation Award 2025".</div>
        </div>

        <div class="achievement-item">
          <img src="IMG\ach2.jpeg" alt="Platform Launch">
          <div class="overlay-text">Successful Launch of NexMap 2.0 Platform.</div>
        </div>

        <div class="achievement-item">
          <img src="IMG\ach3.jpeg" alt="Partnership">
          <div class="overlay-text">Strategic Partnership Signed with AeroTech Global.</div>
        </div>

        <div class="achievement-item">
          <img src="IMG\ach4.jpeg" alt="Green Project">
          <div class="overlay-text">Supporting Green Projects with Smart Drone Surveillance.</div>
        </div>
      </div>
    </section>

    <!-- SECTION 5: OUR IMPACT -->
    <section class="snap-section impact-section">
      <div class="impact-container">
        <div class="impact-left">
          <h2>Our Impact</h2>
          <p>See how NexCipta is making a difference in aerial operations.</p>
        </div>

        <div class="impact-right">
          <div class="impact-grid">
            <div class="impact-box">
              <span class="impact-value">500+</span>
              <span class="impact-desc">Successful Drone Missions</span>
            </div>

            <div class="impact-box">
              <span class="impact-value">250 km²</span>
              <span class="impact-desc">Area Mapped with Precision</span>
            </div>

            <div class="impact-box">
              <span class="impact-value">100%</span>
              <span class="impact-desc">Customer Satisfaction</span>
            </div>

            <div class="impact-box">
              <span class="impact-value">24/7</span>
              <span class="impact-desc">Support & Monitoring</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION 6: CALL-TO-ACTION -->
    <section class="snap-section cta-section">
      <img src="IMG\CTA.png" alt="" class="cta-bg">
      <div class="cta-container">
        <h2>Ready to Elevate Your Operations?</h2>
        <br>
        <p>Click the button below to send us a quick message and we'll respond as soon as possible.</p>
        <br>
        <a href="#" class="cta-button">Send Message</a>
      </div>
    </section>

    <!-- SECTION 7: TRUSTED PARTNERS -->
    <section class="snap-section partners">
      <div class="container">
        <h2>Our Trusted Partners</h2>
        <p>We collaborate with leading companies to deliver innovative drone solutions that empower industries and transform operations.</p>
        <div class="partners-grid">
          <img src="IMG\AvioNeu.png" alt="AvionNeu">
          <img src="IMG\EcoMonitor.png" alt="EcoMonitor Solutions">
          <img src="IMG\NextGen.png" alt="NextGen Robatiss">
          <img src="IMG\UrbainBorde.png" alt="UrbainBorde Ltd">
          <img src="IMG\Greenscend.png" alt="Greenscend">
          <img src="IMG\Skyridia.png" alt="Skyridia">
        </div>
      </div>
    </section>

    <!-- SECTION 8: FOOTER -->
    <footer class="snap-section">
      <br>
      <div class="footer-content">
        <div class="footer-logo">
          <img src="IMG\NexCiptaLogo.png" alt="NexCipta Logo">
        </div>

        <div class="footer-links">
          <h3>Follow Us</h3>
          <p>
            <a href="https://www.facebook.com" target="_blank">Facebook</a><br> 
            <a href="https://www.instagram.com" target="_blank">Instagram</a><br> 
            <a href="https://www.x.com" target="_blank">Twitter</a>
          </p>
        </div>

        <div class="footer-hours">
          <h3>Business Hours</h3>
          <p>Monday to Friday,<br>9 AM – 6 PM</p>
        </div>

        <div class="footer-contact">
          <h3>Contact Us</h3>
          <p>
            <i class="fa-solid fa-location-dot"></i> Level 12, Aetheris Tower,<br>
            Jalan Rencana 9, NeoTech District,
            63000 Cyberjaya,<br>
            Selangor, Malaysia
          </p>
          <p>
            <i class="fa-solid fa-map-pin"></i> 2.9284, 101.6571<br>
            <i class="fa-solid fa-envelope"></i> enquiries@nexcipta.com<br>
            <i class="fa-solid fa-phone"></i> +60 3 7770 8822 / 8823
          </p>
        </div>
      </div>

      <p class="copyright">
        Copyright © 2025 NexCipta | All Rights Reserved
      </p>
    </footer>

  </div>

  <!-- Popup Modal -->
  <div class="popup-overlay" id="popupOverlay">
    <div class="popup-box">
      <span class="close-popup" id="closePopup">&times;</span>
      <h3>Send Us a Message</h3>

      <label for="topic">Topic</label>
      <input type="text" id="topic" placeholder="Enter your topic">

      <label for="message">Message</label>
      <textarea id="message" rows="5" placeholder="Write your message..."></textarea>

      <button class="submit-popup">Submit</button>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {

      /* ---------- 1) Highlight active nav link ---------- */
      (function highlightActiveNav() {
        const currentFile = location.pathname.split('/').pop() || 'index.html';
        document.querySelectorAll('nav a').forEach(link => {
          const href = link.getAttribute('href');
          if (!href) return;
          if (href === currentFile || href === location.pathname) {
            link.classList.add('active');
          } else {
            link.classList.remove('active');
          }
        });
      })();

      /* ---------- 2) Smooth scroll for in-page anchors ---------- */
      document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
          const target = document.querySelector(this.getAttribute('href'));
          if (!target) return;
          e.preventDefault();
          target.scrollIntoView({ behavior: 'smooth' });
        });
      });

      /* ---------- 3) Search + highlight logic ---------- */
      const searchBar = document.querySelector('.search-bar');
      const searchInput = document.getElementById('searchInput');

      if (searchBar && searchInput) {
        searchBar.style.display = 'block';

        searchInput.addEventListener('keypress', function (event) {
          if (event.key === 'Enter') {
            event.preventDefault();
            const keyword = this.value.trim();
            if (!keyword) return;

            removeHighlights(document.body);
            highlightKeyword(document.body, keyword);
          }
        });
      }

      function escapeRegExp(string) {
        return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
      }

      function highlightKeyword(rootElement, keyword) {
        const re = new RegExp(escapeRegExp(keyword), 'gi');

        const walker = document.createTreeWalker(
          rootElement,
          NodeFilter.SHOW_TEXT,
          {
            acceptNode(node) {
              if (!node.nodeValue.trim()) return NodeFilter.FILTER_REJECT;
              const parentName = node.parentNode && node.parentNode.nodeName;
              if (['SCRIPT', 'STYLE', 'MARK', 'INPUT', 'TEXTAREA', 'OPTION'].includes(parentName)) {
                return NodeFilter.FILTER_REJECT;
              }
              return re.test(node.nodeValue) ? NodeFilter.FILTER_ACCEPT : NodeFilter.FILTER_REJECT;
            }
          },
          false
        );

        const nodes = [];
        while (walker.nextNode()) nodes.push(walker.currentNode);

        nodes.forEach(textNode => {
          const parent = textNode.parentNode;
          const span = document.createElement('span');
          span.innerHTML = textNode.nodeValue.replace(re, '<mark>$&</mark>');
          parent.replaceChild(span, textNode);
        });
      }

      function removeHighlights(rootElement) {
        const marks = rootElement.querySelectorAll('mark');
        marks.forEach(mark => mark.replaceWith(document.createTextNode(mark.textContent)));

        rootElement.querySelectorAll('span').forEach(span => {
          if (span.childNodes.length === 1 && span.childNodes[0].nodeType === Node.TEXT_NODE && !span.attributes.length) {
            span.replaceWith(document.createTextNode(span.textContent));
          }
        });
      }

      /* ---------- 4) CTA POPUP ---------- */
      const ctaBtn = document.querySelector(".cta-button");
      const popupOverlay = document.getElementById("popupOverlay");
      const closePopup = document.getElementById("closePopup");
      const submitBtn = document.querySelector(".submit-popup");
      const topicInput = document.getElementById("topic");
      const messageInput = document.getElementById("message");

      if (ctaBtn && popupOverlay && closePopup && submitBtn) {

        // Create message element
        const confirmationMsg = document.createElement('div');
        confirmationMsg.style.color = '#a52a2a';
        confirmationMsg.style.marginTop = '10px';
        confirmationMsg.style.fontWeight = 'bold';
        confirmationMsg.style.display = 'none';
        submitBtn.parentNode.appendChild(confirmationMsg);

        // Open popup
        ctaBtn.addEventListener("click", (e) => {
          e.preventDefault();
          popupOverlay.style.display = "flex";
          confirmationMsg.style.display = 'none';
        });

        // Close popup
        closePopup.addEventListener("click", () => {
          popupOverlay.style.display = "none";
        });

        popupOverlay.addEventListener("click", (e) => {
          if (e.target === popupOverlay) {
            popupOverlay.style.display = "none";
          }
        });

        // Submit button functionality
        submitBtn.addEventListener("click", () => {
          const topic = topicInput.value.trim();
          const message = messageInput.value.trim();

          if (!topic || !message) {
            confirmationMsg.textContent = "Please fill in both Topic and Message!";
            confirmationMsg.style.display = 'block';
            return;
          }

          // Show confirmation message
          confirmationMsg.textContent = "Message submitted successfully!";
          confirmationMsg.style.display = 'block';

          // Clear inputs and close popup after 1.5 seconds
          setTimeout(() => {
            topicInput.value = "";
            messageInput.value = "";
            popupOverlay.style.display = "none";
            confirmationMsg.style.display = 'none';
          }, 1500);
        });
      }

      /* ---------- 5) KEYBOARD ARROW NAVIGATION ---------- */
      const snapContainer = document.querySelector('.snap-scroll-container');
      const snapSections = document.querySelectorAll('.snap-section');
      let currentSectionIndex = 0;
      let isScrolling = false;

      // Function to scroll to a specific section
      function scrollToSection(index) {
        if (index >= 0 && index < snapSections.length && !isScrolling) {
          isScrolling = true;
          currentSectionIndex = index;
          
          snapSections[index].scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });

          // Prevent rapid scrolling
          setTimeout(() => {
            isScrolling = false;
          }, 800);
        }
      }

      // Detect which section is currently in view
      function updateCurrentSection() {
        const scrollTop = snapContainer.scrollTop;
        const viewportHeight = window.innerHeight;
        
        snapSections.forEach((section, index) => {
          const sectionTop = section.offsetTop;
          const sectionHeight = section.offsetHeight;
          
          // Check if section is mostly in view
          if (scrollTop >= sectionTop - viewportHeight / 2 && 
              scrollTop < sectionTop + sectionHeight - viewportHeight / 2) {
            currentSectionIndex = index;
          }
        });
      }

      // Listen for scroll events to update current section
      snapContainer.addEventListener('scroll', () => {
        if (!isScrolling) {
          updateCurrentSection();
        }
      });

      // Keyboard arrow key navigation
      document.addEventListener('keydown', (e) => {
        // Check if user is typing in an input field
        const activeElement = document.activeElement;
        const isInputFocused = activeElement.tagName === 'INPUT' || 
                              activeElement.tagName === 'TEXTAREA';
        
        // Only handle arrow keys if not typing in input fields
        if (!isInputFocused) {
          switch(e.key) {
            case 'ArrowDown':
              e.preventDefault();
              scrollToSection(currentSectionIndex + 1);
              break;
              
            case 'ArrowUp':
              e.preventDefault();
              scrollToSection(currentSectionIndex - 1);
              break;
          }
        }
      });

      // Initialize current section on page load
      updateCurrentSection();

    }); // END DOMContentLoaded

    /* ---------- 6) FAQ TOGGLE ---------- */
    // runs outside DOMContentLoaded for compatibility
    const faqItems = document.querySelectorAll('.faq-item');

    faqItems.forEach(item => {
      const question = item.querySelector('.faq-question');
      if (question) {
        question.addEventListener('click', () => {
          const answer = item.querySelector('.faq-answer');
          const isVisible = answer.style.display === 'block';
          answer.style.display = isVisible ? 'none' : 'block';

          // Toggle arrow rotation
          if(!isVisible){
            item.classList.add('active');
          } else {
            item.classList.remove('active');
          }
        });
      }
    });
  </script>

</body>
</html>