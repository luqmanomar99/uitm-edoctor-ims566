// =====================================================================
// Pusat Kesihatan UiTM - e-Doctor Portal JavaScript
// Owner: Hafiz (UI/UX & Frontend Lead)
// =====================================================================

document.addEventListener('DOMContentLoaded', function () {

  // 1. Auto-Sliding Announcement Infographic Carousel (7 slides)
  const slider = document.getElementById('announcementSlider');
  if (slider) {
    const track = slider.querySelector('.pk-slider-track');
    const slides = slider.querySelectorAll('.pk-slide');
    const dots = slider.querySelectorAll('.pk-dot');
    const prevBtn = slider.querySelector('.pk-slider-prev');
    const nextBtn = slider.querySelector('.pk-slider-next');
    const progressBar = slider.querySelector('.pk-slider-progress');

    let currentIndex = 0;
    const total = slides.length;
    let timer = null;
    const intervalMs = 5500;

    function restartProgress() {
      if (!progressBar) return;
      progressBar.classList.remove('running');
      void progressBar.offsetWidth; // trigger reflow
      progressBar.classList.add('running');
    }

    function goToSlide(index) {
      currentIndex = (index + total) % total;
      track.style.transform = 'translateX(-' + (currentIndex * 100) + '%)';
      dots.forEach(function (dot, i) {
        dot.classList.toggle('active', i === currentIndex);
        dot.setAttribute('aria-current', i === currentIndex ? 'true' : 'false');
      });
      restartProgress();
    }

    function startAutoSlide() {
      stopAutoSlide();
      restartProgress();
      timer = setInterval(function () {
        goToSlide(currentIndex + 1);
      }, intervalMs);
    }

    function stopAutoSlide() {
      if (timer) clearInterval(timer);
      if (progressBar) progressBar.classList.remove('running');
    }

    if (prevBtn) {
      prevBtn.addEventListener('click', function (e) {
        e.preventDefault();
        goToSlide(currentIndex - 1);
        startAutoSlide();
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', function (e) {
        e.preventDefault();
        goToSlide(currentIndex + 1);
        startAutoSlide();
      });
    }

    dots.forEach(function (dot, idx) {
      dot.addEventListener('click', function () {
        goToSlide(idx);
        startAutoSlide();
      });
    });

    // Pause on hover
    slider.addEventListener('mouseenter', stopAutoSlide);
    slider.addEventListener('mouseleave', startAutoSlide);

    // Touch swipe support on mobile
    let touchStartX = 0;
    slider.addEventListener('touchstart', function (e) {
      touchStartX = e.changedTouches[0].screenX;
    }, { passive: true });
    slider.addEventListener('touchend', function (e) {
      const diff = e.changedTouches[0].screenX - touchStartX;
      if (Math.abs(diff) > 50) {
        goToSlide(diff < 0 ? currentIndex + 1 : currentIndex - 1);
        startAutoSlide();
      }
    }, { passive: true });

    startAutoSlide();
  }

  // 2. Smooth Scroll Reveal Animations (with safe fallback)
  const revealEls = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && revealEls.length > 0) {
    const observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1 });

    revealEls.forEach(function (el) { observer.observe(el); });
  } else {
    revealEls.forEach(function (el) { el.classList.add('is-visible'); });
  }

  // 3. Auto-scroll chat box to latest message
  const chatBox = document.getElementById('chatBox');
  if (chatBox) {
    chatBox.scrollTop = chatBox.scrollHeight;
  }

  // 4. Duration > 3 days warning on Doctor Consultation form
  const durationInput = document.getElementById('duration_days');
  const durationWarning = document.getElementById('durationWarning');
  if (durationInput && durationWarning) {
    function checkDuration() {
      const days = parseInt(durationInput.value, 10) || 0;
      durationWarning.classList.toggle('d-none', days <= 3);
    }
    durationInput.addEventListener('input', checkDuration);
    checkDuration();
  }

  // 5. Range slider live display (Stress level & Quit readiness)
  document.querySelectorAll('[data-range-output]').forEach(function (sliderEl) {
    const target = document.getElementById(sliderEl.getAttribute('data-range-output'));
    if (target) {
      target.textContent = sliderEl.value + ' / 10';
      sliderEl.addEventListener('input', function () {
        target.textContent = sliderEl.value + ' / 10';
      });
    }
  });

  // TODO (Hafiz): Add password vs confirm_password validation check on register.php!
});
