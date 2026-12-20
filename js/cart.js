/**
 * PARFUMANTO Slide-Out Shopping Bag Drawer (js/cart.js)
 * Opens and closes the bag drawer. All cart changes are handled by PHP forms in cart.php.
 */

document.addEventListener('DOMContentLoaded', function () {
    var cartDrawer     = document.getElementById('cartDrawer');
    var drawerBackdrop = document.getElementById('drawerBackdrop');
    var openCartBtn    = document.getElementById('openCartBtn');
    var mobileCartBtn  = document.getElementById('mobileCartBtn');
    var closeCartBtn   = document.getElementById('closeCartBtn');

    function openCartDrawer() {
        if (!cartDrawer || !drawerBackdrop) return;
        cartDrawer.classList.add('is-open');
        cartDrawer.setAttribute('aria-hidden', 'false');
        drawerBackdrop.classList.add('is-open');
    }

    if (openCartBtn) {
        openCartBtn.addEventListener('click', openCartDrawer);
    }
    if (mobileCartBtn) {
        mobileCartBtn.addEventListener('click', openCartDrawer);
    }
    if (closeCartBtn) {
        closeCartBtn.addEventListener('click', function () {
            if (window.closeAllDrawers) {
                window.closeAllDrawers();
            }
        });
    }

    // Re-open the drawer automatically after adding or updating an item
    if (window.location.search.indexOf('cart_open=1') !== -1) {
        openCartDrawer();
    }
});
