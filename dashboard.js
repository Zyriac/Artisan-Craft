// ----------------- Sidebar Toggle -----------------
document.getElementById('sidebarToggle')?.addEventListener('click', function () {
    const sidebar = document.querySelector('.sidebar');
    const content = document.querySelector('.content');
    const icon = this.querySelector('i');
    sidebar.classList.toggle('sidebar-minimized');
    content.classList.toggle('content-expanded');
    icon.classList.toggle('fa-chevron-left');
    icon.classList.toggle('fa-chevron-right');
});

// ----------------- Toast Notifications -----------------
function showToast(message, type='info') {
    let toast = document.getElementById('toast');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'toast';
        toast.className = 'fixed bottom-5 right-5 px-4 py-2 rounded-xl shadow-lg opacity-0 transition-opacity duration-300 pointer-events-none z-50';
        document.body.appendChild(toast);
    }
    toast.textContent = message;
    toast.style.backgroundColor = type === 'success' ? '#16a34a'
                            : type === 'error'   ? '#dc2626'
                            : '#2563eb';
    toast.classList.remove('opacity-0');
    toast.classList.add('opacity-100');
    setTimeout(() => {
        toast.classList.remove('opacity-100');
        toast.classList.add('opacity-0');
    }, 2000);
}

// ----------------- Wishlist & Cart Counts -----------------
function updateWishlistCount() {
    fetch('wishlist_count.php', { cache: 'no-store' })
        .then(res => res.json())
        .then(data => {
            const badge = document.getElementById('wishlist-count');
            if (!badge) return;
            if (data.count > 0) {
                badge.textContent = data.count;
                badge.classList.remove('hidden');
            } else badge.classList.add('hidden');
        })
        .catch(err => console.error('Failed to fetch wishlist count:', err));
}

function updateCartCount() {
    fetch('cart_count.php', { cache: 'no-store' })
        .then(res => res.json())
        .then(data => {
            const badge = document.getElementById('cart-count');
            if (!badge) return;
            if (data.count > 0) {
                badge.textContent = data.count;
                badge.classList.remove('hidden');
            } else badge.classList.add('hidden');
        })
        .catch(err => console.error('Failed to fetch cart count:', err));
}

// ----------------- Load Content via AJAX -----------------
function loadContent(url, clickedEl=null) {
    const content = document.getElementById('mainContent');
    if (!content) return;

    content.innerHTML = '<p class="text-gray-500">Loading...</p>';

    fetch(url, { cache: 'no-store' })
        .then(res => res.ok ? res.text() : Promise.reject('Failed to load'))
        .then(html => {
            content.innerHTML = html;
            if (url === 'order.php') recalcTotal();
        })
        .catch(err => content.innerHTML = `<p class="text-red-500">Error: ${err}</p>`);

    document.querySelectorAll('.nav-item').forEach(a => a.classList.remove('active'));
    if (clickedEl) clickedEl.classList.add('active');

    if (url === 'wishlist.php') setTimeout(updateWishlistCount, 300);
    if (url === 'cart.php') setTimeout(updateCartCount, 300);
}

// ----------------- Sidebar Navigation -----------------
document.addEventListener('click', function(e) {
    const link = e.target.closest('.nav-item[data-url]');
    if (!link) return;
    e.preventDefault();
    loadContent(link.getAttribute('data-url'), link);
});

// ----------------- Sorting & Filtering -----------------
document.addEventListener('click', function(e) {
    const btn = e.target.closest('.filter-btn, .sort-btn');
    if (!btn) return;

    const category = btn.dataset.category || '';
    const sort = btn.dataset.sort || '';
    const mainContent = document.getElementById('mainContent');
    if (!mainContent) return;

    mainContent.innerHTML = '<p class="text-gray-500">Loading...</p>';

    fetch(`products.php?category=${category}&sort=${sort}`, { cache: 'no-store' })
        .then(res => res.ok ? res.text() : Promise.reject('Failed to load'))
        .then(html => mainContent.innerHTML = html)
        .catch(err => mainContent.innerHTML = `<p class="text-red-500">Error: ${err}</p>`);
});

// ----------------- Cart & Wishlist Button Actions -----------------
document.getElementById('mainContent')?.addEventListener('click', function(e) {
    const btn = e.target.closest('button');
    if (!btn) return;

    const actionClasses = [
        'add-to-cart', 'wishlist', 'remove-from-wishlist',
        'move-to-cart', 'move-to-wishlist', 'remove-from-cart'
    ];
    if (!actionClasses.some(cls => btn.classList.contains(cls))) return;

    const productId = btn.dataset.id;
    if (!productId) return showToast('Product ID missing', 'error');

    let url = '';
    let removeEl = false;

    if (btn.classList.contains('add-to-cart')) url='add_to_cart.php';
    else if (btn.classList.contains('wishlist')) url='add_to_wishlist.php';
    else if (btn.classList.contains('remove-from-wishlist')) { url='remove_from_wishlist.php'; removeEl=true; }
    else if (btn.classList.contains('move-to-cart')) { url='move_to_cart.php'; removeEl=true; }
    else if (btn.classList.contains('move-to-wishlist')) { url='move_to_wishlist.php'; removeEl=true; }
    else if (btn.classList.contains('remove-from-cart')) { url='remove_from_cart.php'; removeEl=true; }

    fetch(url, {
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body: JSON.stringify({product_id: productId})
    })
    .then(res => res.json())
    .then(data => {
        showToast(data.message, data.status==='success'?'success':'error');
        if (removeEl && data.status==='success') {
            btn.closest('.cart-item, .wishlist-item')?.remove();
        }
        if (data.status==='success') {
            updateWishlistCount();
            updateCartCount();
        }
    })
    .catch(()=>showToast('Server error','error'));
});

// ----------------- Cart Quantity Update -----------------
document.getElementById('mainContent')?.addEventListener('change', function(e){
    const input = e.target.closest('.cart-quantity');
    if (!input) return;

    const productId = input.dataset.id;
    const quantity = parseInt(input.value);
    if (!productId || quantity < 1) return showToast('Invalid quantity','error');

    fetch('update_cart.php', {
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body: JSON.stringify({product_id: productId, quantity: quantity})
    })
    .then(res=>res.json())
    .then(data => {
        showToast(data.message, data.status==='success'?'success':'error');
        if (data.status==='success') updateCartCount();
    })
    .catch(()=>showToast('Server error','error'));
});

// ----------------- Order Page Total Calculation -----------------
function recalcTotal() {
    const mainContent = document.getElementById('mainContent');
    if (!mainContent) return;
    const orderPage = mainContent.querySelector('#order-page');
    if (!orderPage) return;

    let total = 0;
    orderPage.querySelectorAll('tbody tr').forEach(row => {
        const priceCell = row.children[1];
        const subtotalCell = row.querySelector('.subtotal');
        const qtyInput = row.querySelector('.order-quantity');
        if (!priceCell || !subtotalCell || !qtyInput) return;

        const price = parseFloat(priceCell.textContent.replace('₹','')) || 0;
        const qty = parseInt(qtyInput.value) || 1;
        const subtotal = price * qty;

        subtotalCell.textContent = '₹' + subtotal.toFixed(2);
        total += subtotal;
    });

    const totalEl = orderPage.querySelector('#order-total');
    if (totalEl) totalEl.textContent = '₹' + total.toFixed(2);
}

const observer = new MutationObserver(() => {
    const mainContent = document.getElementById('mainContent');
    if (mainContent?.querySelector('#order-page')) recalcTotal();
});
observer.observe(document.getElementById('mainContent'), { childList: true, subtree: true });

// ----------------- Address Management & Form -----------------
document.addEventListener('click', function(e){
    // Add new address
    if(e.target.matches('#addNewAddressBtn')) {
        const container = document.getElementById('newAddressContainer');
        container.classList.remove('hidden');

        const newBlock = document.createElement('div');
        newBlock.classList.add('address-block', 'mb-4', 'p-3', 'border', 'rounded', 'bg-gray-50');
        newBlock.innerHTML = `
            <label class="block text-sm font-medium text-gray-700">Label</label>
            <input type="text" name="label_new[]" placeholder="Home / Work" class="w-full mb-2 p-2 border rounded">
            <label class="block text-sm font-medium text-gray-700">Address Line 1</label>
            <input type="text" name="address_line1_new[]" class="w-full mb-2 p-2 border rounded" required>
            <label class="block text-sm font-medium text-gray-700">City</label>
            <input type="text" name="city_new[]" class="w-full mb-2 p-2 border rounded" required>
            <label class="block text-sm font-medium text-gray-700">State</label>
            <input type="text" name="state_new[]" class="w-full mb-2 p-2 border rounded" required>
            <label class="block text-sm font-medium text-gray-700">Postal Code</label>
            <input type="text" name="postal_code_new[]" class="w-full mb-2 p-2 border rounded" required>
            <label class="block text-sm font-medium text-gray-700">Phone</label>
            <input type="text" name="address_phone_new[]" class="w-full mb-2 p-2 border rounded">
            <button type="button" class="text-red-500 mt-1" onclick="this.parentElement.remove()">❌ Remove</button>
        `;
        container.appendChild(newBlock);
    }

    // Delete existing address
document.getElementById('mainContent')?.addEventListener('click', function(e){
    if(e.target.matches('.remove-address-btn')) {
        const addressId = e.target.dataset.id;
        if(!addressId) return showToast('Address ID missing','error');
        if(!confirm('Are you sure you want to delete this address?')) return;

        fetch('delete-address.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'id=' + encodeURIComponent(addressId)
        })
        .then(res => res.json())
        .then(data => {
            showToast(data.message, data.status==='success'?'success':'error');
            if(data.status==='success') {
                e.target.closest('.address-block')?.remove();
            }
        })
        .catch(()=>showToast('Could not delete address', 'error'));
    }
});
});

// ----------------- Customer Update Form Submission -----------------
document.addEventListener('submit', function(e){
    if(!e.target.matches('#customerUpdateForm')) return;
    e.preventDefault();

    const formData = new FormData(e.target);

    fetch('customer-update-handler.php', {
        method:'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        showToast(data.message, data.status==='success'?'success':'error');
        if(data.status==='success') loadContent('customer-profile.php');
    })
    .catch(()=>showToast('Server error, please try again','error'));
});

// ----------------- Default Load -----------------
document.addEventListener('DOMContentLoaded', ()=>{
    updateWishlistCount();
    updateCartCount();

    const defaultLink = document.querySelector('.nav-item[data-url="products.php"]');
    if(defaultLink) {
        defaultLink.classList.add('active');
        loadContent('products.php', defaultLink);
    }

    const params = new URLSearchParams(window.location.search);
    const status = params.get('status');
    const message = params.get('message');
    if(status && message){
        showToast(decodeURIComponent(message), status==='success'?'success':'error');
        window.history.replaceState({}, document.title, window.location.pathname);
    }
});
