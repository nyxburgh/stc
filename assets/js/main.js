/* ============================================================
   Senthamil College — Main JavaScript - Final
   ============================================================ */

$(document).ready(function () {

  // ---- Homepage Hero Carousel ----
  if ($('#heroCarousel').length) {
    // Bootstrap carousel is auto-init via data attrs
    // Custom: pause on hover
    $('#heroCarousel').on('mouseenter', function () {
      $(this).carousel('pause');
    }).on('mouseleave', function () {
      $(this).carousel('cycle');
    });
  }

  // ---- Owl Carousel: Initiatives Section ----
  if ($('.initiatives-owl').length) {
    $('.initiatives-owl').owlCarousel({
      loop: true,
      margin: 24,
      nav: true,
      dots: true,
      autoplay: true,
      autoplayTimeout: 4000,
      autoplayHoverPause: true,
      navText: [
        '<i class="fas fa-chevron-left"></i>',
        '<i class="fas fa-chevron-right"></i>'
      ],
      responsive: {
        0:   { items: 1 },
        576: { items: 2 },
        992: { items: 3 },
        1200:{ items: 4 }
      }
    });
  }

  // ---- News Ticker: duplicate items for seamless loop ----
  const ticker = document.querySelector('.ticker');
  if (ticker) {
    const items = ticker.innerHTML;
    ticker.innerHTML = items + items; // double for seamless loop
  }

  // ---- Sticky Navbar (entire nav-bar sticks from scroll > 0) ----
  var $navBar    = $('.nav-bar');
  var navBarHeight = $navBar.outerHeight();
  var $navSpacer = $('<div id="nav-sticky-spacer"></div>')
                    .css('height', navBarHeight)
                    .insertAfter($navBar)
                    .hide();

  $(window).on('scroll', function () {
    if ($(this).scrollTop() > 0) {
      if (!$navBar.hasClass('nav-sticky')) {
        $navBar.addClass('nav-sticky');
        $navSpacer.show();
      }
    } else {
      $navBar.removeClass('nav-sticky');
      $navSpacer.hide();
    }
  });

  // ---- Active nav link highlight ----
  const currentPage = window.location.pathname.split('/').pop();
  $('.sc-navbar .nav-link, .sc-navbar .dropdown-item').each(function () {
    const href = $(this).attr('href');
    if (href && href.split('/').pop() === currentPage) {
      $(this).addClass('active');
      $(this).closest('.nav-item.dropdown').find('> .nav-link').addClass('active');
    }
  });

  // ---- Smooth scroll for anchor links ----
  $('a[href^="#"]').not('[data-bs-toggle]').on('click', function (e) {
    const target = $(this.getAttribute('href'));
    if (target.length) {
      e.preventDefault();
      $('html, body').animate({ scrollTop: target.offset().top - 80 }, 500);
    }
  });

  // ---- Form Validation ----
  const forms = document.querySelectorAll('.sc-validate');
  forms.forEach(form => {
    form.addEventListener('submit', function (e) {
      if (!form.checkValidity()) {
        e.preventDefault();
        e.stopPropagation();
      }
      form.classList.add('was-validated');
    });
  });

  // ---- Application Form: auto-calculate totals ----
  function calcTotals() {
    let totalObt = 0, totalMax = 0;
    for (let i = 1; i <= 6; i++) {
      const obt = parseInt($(`#mark_obtained_${i}`).val()) || 0;
      const max = parseInt($(`#max_mark_${i}`).val()) || 0;
      totalObt += obt;
      totalMax += max;
    }
    $('#total_obtained').val(totalObt || '');
    $('#total_mark').val(totalMax || '');
  }

  $('[id^="mark_obtained_"], [id^="max_mark_"]').on('input', calcTotals);

  // ---- Gallery Lightbox (simple) ----
  $(document).on('click', '.gallery-img', function () {
    const src  = $(this).attr('src');
    const cap  = $(this).attr('alt') || '';
    $('#galleryModal .modal-body img').attr('src', src);
    $('#galleryModal .modal-footer span').text(cap);
    const modal = new bootstrap.Modal(document.getElementById('galleryModal'));
    modal.show();
  });

  // ---- Download link tracking (optional) ----
  $(document).on('click', '.dl-btn', function () {
    // Could log to analytics
    console.log('Download:', $(this).data('file'));
  });

  // ---- Mobile: close nav on link click ----
  $('.sc-navbar .nav-link:not(.dropdown-toggle), .sc-navbar .dropdown-item').on('click', function () {
    const toggler = document.querySelector('.navbar-toggler');
    const nav = document.getElementById('mainNav');
    if (nav && nav.classList.contains('show')) {
      toggler && toggler.click();
    }
  });

  // ---- Alert auto-dismiss ----
  setTimeout(function () {
    $('.alert.auto-dismiss').fadeOut(500, function () { $(this).remove(); });
  }, 5000);

});

// ---- Global: Format file size ----
function formatFileSize(bytes) {
  if (bytes < 1024) return bytes + ' B';
  if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
  return (bytes / 1048576).toFixed(1) + ' MB';
}

// ---- Confirm delete ----
function confirmDelete(msg) {
  return confirm(msg || 'Are you sure you want to delete this?');
}

// ---- Print page ----
function printPage() {
  window.print();
}