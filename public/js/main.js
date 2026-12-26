document.addEventListener('DOMContentLoaded', function () {
  // Show / Hide password button toggle
  document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var targetId = btn.getAttribute('data-toggle-password');
      var input = document.getElementById(targetId);
      if (!input) return;

      var icon = btn.querySelector('i');
      if (input.type === 'password') {
        input.type = 'text';
        if (icon) {
          icon.classList.remove('bi-eye');
          icon.classList.add('bi-eye-slash');
        }
      } else {
        input.type = 'password';
        if (icon) {
          icon.classList.remove('bi-eye-slash');
          icon.classList.add('bi-eye');
        }
      }
    });
  });

  // Auto-fill medicine dosage, frequency & duration on Doctor Assessment page
  var medicineSelect = document.getElementById('medicine_id');
  if (medicineSelect) {
    medicineSelect.addEventListener('change', function () {
      var option = medicineSelect.options[medicineSelect.selectedIndex];
      if (!option || !option.value) return;

      var dosage = document.getElementById('rx_dosage');
      var frequency = document.getElementById('rx_frequency');
      var duration = document.getElementById('rx_duration');
      var stockInfo = document.getElementById('rx_stock_info');

      if (dosage) dosage.value = option.getAttribute('data-dosage') || '';
      if (frequency) frequency.value = option.getAttribute('data-frequency') || '';
      if (duration) duration.value = option.getAttribute('data-duration') || '';
      if (stockInfo) {
        var qty = option.getAttribute('data-stock') || '0';
        var form = option.getAttribute('data-form') || '';
        stockInfo.textContent = 'Form: ' + form + ' | Available stock: ' + qty;
      }
    });
  }

  // Stress / Readiness slider live number badge
  var levelSlider = document.getElementById('severity_level');
  var levelValue = document.getElementById('severity_value');
  if (levelSlider && levelValue) {
    levelValue.textContent = levelSlider.value + ' / 10';
    levelSlider.addEventListener('input', function () {
      levelValue.textContent = levelSlider.value + ' / 10';
    });
  }

  // Auto scroll chat room to latest message
  var chatBox = document.getElementById('chatBox');
  if (chatBox) {
    chatBox.scrollTop = chatBox.scrollHeight;
  }

  // Confirm delete actions cleanly
  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      var msg = form.getAttribute('data-confirm') || 'Are you sure?';
      if (!confirm(msg)) {
        e.preventDefault();
      }
    });
  });

  // Auto-slide health carousel continuously (cursor hover will NOT pause or reset timer, no visible timer shown)
  var healthCarouselEl = document.getElementById('healthCarousel');
  if (healthCarouselEl && typeof bootstrap !== 'undefined' && bootstrap.Carousel) {
    var healthCarousel = bootstrap.Carousel.getOrCreateInstance(healthCarouselEl, {
      interval: 5500,
      pause: false,
      wrap: true,
      ride: 'carousel',
      touch: true
    });
    healthCarousel.cycle();
  }
});
