// Enhanced JavaScript for Student Management System
document.addEventListener("DOMContentLoaded", function () {
  console.log("SMS Enhanced System Loaded");

  // ========== Mobile Menu Toggle ==========
  const mobileMenuToggle = document.getElementById("mobileMenuToggle");
  const navBar = document.querySelector(".nav-bar");

  if (mobileMenuToggle && navBar) {
    mobileMenuToggle.addEventListener("click", function () {
      navBar.classList.toggle("mobile-active");
      this.querySelector("i").classList.toggle("fa-bars");
      this.querySelector("i").classList.toggle("fa-times");
    });
  }

  // ========== Animated Counters (FIXED) ==========
  const counters = document.querySelectorAll(".stat-number");

  counters.forEach(counter => {
    const target = parseInt(counter.getAttribute("data-target"));
    let count = 0;
    const speed = target / 100;

    function updateCounter() {
      count += speed;
      if (count < target) {
        counter.textContent = Math.floor(count);
        requestAnimationFrame(updateCounter);
      } else {
        counter.textContent = target;
      }
    }

    updateCounter();
  });

  // ========== Smooth Scroll ==========
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener("click", function (e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute("href"));
      if (target) {
        target.scrollIntoView({
          behavior: "smooth",
          block: "start"
        });
      }
    });
  });

  // ========== Active Navigation Highlight ==========
  const currentLocation = window.location.pathname;
  const navLinks = document.querySelectorAll(".nav-link");

  navLinks.forEach(link => {
    const linkPath = new URL(link.href).pathname;
    if (
      currentLocation === linkPath ||
      (currentLocation === "/" && linkPath.endsWith("index.php"))
    ) {
      link.classList.add("active");
    }
  });

  // ========== Form Animations ==========
  const forms = document.querySelectorAll("form");

  forms.forEach(form => {
    const inputs = form.querySelectorAll("input, select, textarea");

    inputs.forEach(input => {
      input.addEventListener("focus", function () {
        this.parentElement.classList.add("input-focused");
      });

      input.addEventListener("blur", function () {
        this.parentElement.classList.remove("input-focused");

        if (this.hasAttribute("required") && !this.value) {
          this.style.borderColor = "#ef4444";
        } else {
          this.style.borderColor = "#10b981";
        }
      });

      input.addEventListener("input", function () {
        this.style.borderColor = "#6366f1";
      });
    });

    form.addEventListener("submit", function () {
      const submitBtn = this.querySelector('button[type="submit"]');
      if (submitBtn) {
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
        submitBtn.style.opacity = "0.7";
        submitBtn.disabled = true;
      }
    });
  });

  // ========== Parallax Effect ==========
  const heroSection = document.querySelector(".hero-section");
  if (heroSection) {
    window.addEventListener("scroll", () => {
      const scrolled = window.pageYOffset;
      const shapes = document.querySelectorAll(".hero-shape");

      shapes.forEach((shape, index) => {
        const speed = (index + 1) * 0.1;
        shape.style.transform = `translateY(${scrolled * speed}px)`;
      });
    });
  }

  // ========== Feature Card 3D Effect ==========
  const featureCards = document.querySelectorAll(".feature-card");

  featureCards.forEach(card => {
    card.addEventListener("mousemove", e => {
      const rect = card.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;

      const centerX = rect.width / 2;
      const centerY = rect.height / 2;

      const rotateX = (y - centerY) / 10;
      const rotateY = (centerX - x) / 10;

      card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-10px)`;
    });

    card.addEventListener("mouseleave", () => {
      card.style.transform = "perspective(1000px) rotateX(0) rotateY(0) translateY(0)";
    });
  });

  // ========== Scroll To Top Button ==========
  const scrollToTopBtn = document.createElement("button");
  scrollToTopBtn.innerHTML = '<i class="fas fa-arrow-up"></i>';
  scrollToTopBtn.className = "scroll-to-top";

  Object.assign(scrollToTopBtn.style, {
    position: "fixed",
    bottom: "30px",
    right: "30px",
    width: "50px",
    height: "50px",
    borderRadius: "50%",
    background: "linear-gradient(135deg, #6366f1, #8b5cf6)",
    color: "white",
    border: "none",
    cursor: "pointer",
    display: "none",
    alignItems: "center",
    justifyContent: "center",
    fontSize: "20px",
    boxShadow: "0 4px 15px rgba(99, 102, 241, 0.4)",
    transition: "all 0.3s ease",
    zIndex: "999"
  });

  document.body.appendChild(scrollToTopBtn);

  window.addEventListener("scroll", () => {
    scrollToTopBtn.style.display = window.pageYOffset > 300 ? "flex" : "none";
  });

  scrollToTopBtn.addEventListener("click", () => {
    window.scrollTo({ top: 0, behavior: "smooth" });
  });

  scrollToTopBtn.addEventListener("mouseenter", function () {
    this.style.transform = "translateY(-5px) scale(1.1)";
  });

  scrollToTopBtn.addEventListener("mouseleave", function () {
    this.style.transform = "translateY(0) scale(1)";
  });

  // ========== Auto Dismiss Alerts ==========
  const alerts = document.querySelectorAll(".alert");

  alerts.forEach(alert => {
    setTimeout(() => {
      alert.style.opacity = "0";
      alert.style.transform = "translateY(-20px)";
      setTimeout(() => alert.remove(), 300);
    }, 5000);
  });

  console.log("%c Welcome to Student Management System! ",
    "background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 10px 20px; font-size: 16px;");
});
