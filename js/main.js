/**
 * PARFUMANTO Main UI Script (js/main.js)
 * Simple, beginner-friendly JavaScript for page interactions (no API calls).
 */

document.addEventListener('DOMContentLoaded', function () {

    // 1. Close flash notification banner
    var flashCloseBtns = document.querySelectorAll('.flash-close');
    for (var i = 0; i < flashCloseBtns.length; i++) {
        flashCloseBtns[i].addEventListener('click', function () {
            var banner = this.closest('.flash-banner');
            if (banner) {
                banner.remove();
            }
        });
    }

    // 2. Fixed header height and shadow on scroll
    var siteHeader = document.getElementById('siteHeader');
    function updateHeader() {
        if (!siteHeader) return;
        document.documentElement.style.setProperty('--header-h', siteHeader.offsetHeight + 'px');
        if (window.scrollY > 20) {
            siteHeader.classList.add('is-scrolled');
        } else {
            siteHeader.classList.remove('is-scrolled');
        }
    }
    updateHeader();
    window.addEventListener('scroll', updateHeader);
    window.addEventListener('resize', updateHeader);

    // 3. Make reveal elements visible
    var revealEls = document.querySelectorAll('[data-reveal]');
    for (var r = 0; r < revealEls.length; r++) {
        revealEls[r].classList.add('is-visible');
    }

    // 4. Home hero image slider
    var slides = document.querySelectorAll('.hero-slide');
    var dots   = document.querySelectorAll('.hero-dot');
    if (slides.length > 1) {
        var currentSlide = 0;

        function showSlide(index) {
            for (var s = 0; s < slides.length; s++) {
                slides[s].classList.remove('is-active');
                slides[s].setAttribute('aria-hidden', 'true');
            }
            for (var d = 0; d < dots.length; d++) {
                dots[d].classList.remove('is-active');
                dots[d].setAttribute('aria-pressed', 'false');
            }

            currentSlide = (index + slides.length) % slides.length;
            slides[currentSlide].classList.add('is-active');
            slides[currentSlide].setAttribute('aria-hidden', 'false');

            if (dots[currentSlide]) {
                dots[currentSlide].classList.add('is-active');
                dots[currentSlide].setAttribute('aria-pressed', 'true');
            }
        }

        var sliderTimer = setInterval(function () {
            showSlide(currentSlide + 1);
        }, 5500);

        dots.forEach(function (dot, idx) {
            dot.addEventListener('click', function () {
                clearInterval(sliderTimer);
                showSlide(idx);
                sliderTimer = setInterval(function () {
                    showSlide(currentSlide + 1);
                }, 5500);
            });
        });
    }

    // 5. Search overlay & simple local product suggestions (no API)
    var openSearchBtn  = document.getElementById('openSearchBtn');
    var closeSearchBtn = document.getElementById('closeSearchBtn');
    var searchOverlay  = document.getElementById('searchOverlay');
    var searchInput    = document.getElementById('overlaySearchInput');
    var searchResults  = document.getElementById('overlaySearchResults');

    if (openSearchBtn && searchOverlay) {
        openSearchBtn.addEventListener('click', function () {
            searchOverlay.classList.add('is-open');
            searchOverlay.setAttribute('aria-hidden', 'false');
            if (searchInput) searchInput.focus();
        });
    }

    if (closeSearchBtn && searchOverlay) {
        closeSearchBtn.addEventListener('click', function () {
            searchOverlay.classList.remove('is-open');
            searchOverlay.setAttribute('aria-hidden', 'true');
        });
    }

    if (searchInput && searchResults) {
        searchInput.addEventListener('input', function () {
            var query = searchInput.value.trim().toLowerCase();
            if (query.length < 2) {
                searchResults.innerHTML = '';
                return;
            }

            var allProducts = window.PARFUMANTO_PRODUCTS || [];
            var matches = [];

            for (var p = 0; p < allProducts.length; p++) {
                var item = allProducts[p];
                var text = (item.name + ' ' + item.brand + ' ' + item.notes + ' ' + item.fragrance_type).toLowerCase();
                if (text.indexOf(query) !== -1) {
                    matches.push(item);
                    if (matches.length === 6) break;
                }
            }

            if (matches.length === 0) {
                searchResults.innerHTML = '<p style="color:var(--text-muted);font-size:0.85rem;">No fragrances matched your search.</p>';
                return;
            }

            var html = '';
            for (var m = 0; m < matches.length; m++) {
                var match = matches[m];
                html += '<a class="search-suggestion-item" href="' + match.url + '">' +
                        '  <img src="' + match.image_url + '" alt="' + match.name + '">' +
                        '  <div class="search-suggestion-meta">' +
                        '    <h4>' + match.name + '</h4>' +
                        '    <span>' + match.brand + ' &middot; ' + match.price_formatted + '</span>' +
                        '  </div>' +
                        '</a>';
            }
            searchResults.innerHTML = html;
        });
    }

    // 6. Mobile navigation drawer & backdrop
    var mobileMenuOpen  = document.getElementById('mobileMenuOpen');
    var mobileMenuClose = document.getElementById('mobileMenuClose');
    var mobileDrawer    = document.getElementById('mobileDrawer');
    var drawerBackdrop  = document.getElementById('drawerBackdrop');

    function closeAllDrawers() {
        if (mobileDrawer) {
            mobileDrawer.classList.remove('is-open');
            mobileDrawer.setAttribute('aria-hidden', 'true');
        }
        var cartDrawer = document.getElementById('cartDrawer');
        if (cartDrawer) {
            cartDrawer.classList.remove('is-open');
            cartDrawer.setAttribute('aria-hidden', 'true');
        }
        if (drawerBackdrop) {
            drawerBackdrop.classList.remove('is-open');
        }
    }
    window.closeAllDrawers = closeAllDrawers;

    if (mobileMenuOpen && mobileDrawer && drawerBackdrop) {
        mobileMenuOpen.addEventListener('click', function () {
            mobileDrawer.classList.add('is-open');
            mobileDrawer.setAttribute('aria-hidden', 'false');
            drawerBackdrop.classList.add('is-open');
        });
    }
    if (mobileMenuClose) mobileMenuClose.addEventListener('click', closeAllDrawers);
    if (drawerBackdrop) drawerBackdrop.addEventListener('click', closeAllDrawers);

    // 7. Product page: thumbnail gallery switcher
    var mainImg = document.getElementById('productMainImg');
    document.querySelectorAll('.gallery-thumb').forEach(function (thumb) {
        thumb.addEventListener('click', function () {
            document.querySelectorAll('.gallery-thumb').forEach(function (t) {
                t.classList.remove('is-active');
            });
            thumb.classList.add('is-active');
            var newSrc = thumb.getAttribute('data-src');
            if (mainImg && newSrc) {
                mainImg.src = newSrc;
            }
        });
    });

    // 8. Product page: bottle size selector (30ml / 50ml / 100ml)
    var detailPrice = document.getElementById('productDetailPrice');
    var detailSizeInput = document.getElementById('detailSizeInput');
    document.querySelectorAll('.size-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.size-btn').forEach(function (b) {
                b.classList.remove('is-active');
            });
            btn.classList.add('is-active');

            var size  = btn.getAttribute('data-size');
            var price = btn.getAttribute('data-price');
            if (detailPrice && price) {
                detailPrice.textContent = '$' + parseFloat(price).toFixed(2);
            }
            if (detailSizeInput && size) {
                detailSizeInput.value = size;
            }
        });
    });

    // 9. Product page: notes & ingredients accordion
    document.querySelectorAll('.accordion-trigger').forEach(function (trigger) {
        trigger.addEventListener('click', function () {
            var item = trigger.closest('.accordion-item');
            if (!item) return;
            item.classList.toggle('is-open');
            var symbol = trigger.querySelector('.acc-symbol');
            if (symbol) {
                symbol.textContent = item.classList.contains('is-open') ? '−' : '+';
            }
        });
    });

    // 10. Product page: review star picker
    var starBtns    = document.querySelectorAll('.star-picker-btn');
    var ratingInput = document.getElementById('reviewRatingInput');
    if (starBtns.length > 0 && ratingInput) {
        function highlightStars(val) {
            starBtns.forEach(function (b) {
                var starVal = parseInt(b.getAttribute('data-value'), 10);
                b.classList.toggle('is-lit', starVal <= val);
            });
        }
        highlightStars(parseInt(ratingInput.value || '5', 10));

        starBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var val = parseInt(btn.getAttribute('data-value'), 10);
                ratingInput.value = val;
                highlightStars(val);
            });
        });
    }

    // 11. Simple client-side check before newsletter form submits
    var newsletterForm = document.getElementById('newsletterForm');
    var newsletterMsg  = document.getElementById('newsletterMessage');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function (e) {
            var emailInput = newsletterForm.querySelector('input[type="email"]');
            var email = emailInput ? emailInput.value.trim() : '';
            if (email === '' || email.indexOf('@') === -1 || email.indexOf('.') === -1) {
                e.preventDefault();
                if (newsletterMsg) {
                    newsletterMsg.textContent = 'Please enter a valid email address.';
                    newsletterMsg.style.color = '#8f1d2c';
                }
            }
        });
    }
});
