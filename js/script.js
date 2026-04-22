document.addEventListener('DOMContentLoaded', () => {

  const fullpageWrapper = document.getElementById('fullpage-wrapper');
  const sections = document.querySelectorAll('.section');
  const totalSections = sections.length;
  let currentSectionIndex = 0;
  let isScrolling = false;
  const scrollDuration = 700; // ms, should match CSS transition

  // Function to move to a specific section index
  function goToSection(index) {
    if (index >= 0 && index < totalSections) {
      currentSectionIndex = index;
      const offset = -currentSectionIndex * 100;
      fullpageWrapper.style.transform = `translateY(${offset}vh)`;

      // Optional: Add/Remove active class if you want to highlight the current section
      sections.forEach((sec, i) => {
        sec.classList.remove('active-section');
      });
      sections[currentSectionIndex].classList.add('active-section');
    }
  }

  // Handle scroll events (mouse wheel)
  function handleScroll(e) {
    // Prevent default scrolling
    e.preventDefault();

    if (isScrolling) return;
    
    // Determine scroll direction
    const direction = e.deltaY > 0 ? 1 : -1; // 1 for down, -1 for up

    if (direction > 0 && currentSectionIndex < totalSections - 1) {
      // Scroll Down
      isScrolling = true;
      goToSection(currentSectionIndex + 1);
    } else if (direction < 0 && currentSectionIndex > 0) {
      // Scroll Up
      isScrolling = true;
      goToSection(currentSectionIndex - 1);
    }
    
    // Set timeout to prevent rapid scrolling
    setTimeout(() => {
      isScrolling = false;
    }, scrollDuration);
  }

  // Handle keyboard events (Arrow Up/Down)
  function handleKeyDown(e) {
    if (isScrolling) return;

    if (e.key === 'ArrowDown' && currentSectionIndex < totalSections - 1) {
      e.preventDefault();
      isScrolling = true;
      goToSection(currentSectionIndex + 1);
    } else if (e.key === 'ArrowUp' && currentSectionIndex > 0) {
      e.preventDefault();
      isScrolling = true;
      goToSection(currentSectionIndex - 1);
    }
    
    // Set timeout to prevent rapid key presses
    if (isScrolling) {
      setTimeout(() => {
        isScrolling = false;
      }, scrollDuration);
    }
  }

  // Initialize the first section
  goToSection(0);

  // Attach event listeners
  if (fullpageWrapper) {
    document.addEventListener('wheel', handleScroll, { passive: false });
    document.addEventListener('keydown', handleKeyDown);
  }

  /* ---------- 1) Highlight active nav link ---------- */
  (function highlightActiveNav() {
    const currentFile = location.pathname.split('/').pop() || 'home.php';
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

}); // END DOMContentLoaded

/* ---------- 6) FAQ TOGGLE ---------- */
const faqItems = document.querySelectorAll('.faq-item');

faqItems.forEach(item => {
  const question = item.querySelector('.faq-question');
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
});

