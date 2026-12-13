const API_BASE_URL = `${window.location.origin}/api/v1`;

class ApiService {
    constructor() {
        this.token = localStorage.getItem('auth_token');
        this.user = JSON.parse(localStorage.getItem('user') || 'null');
    }

    setToken(token) {
        this.token = token;
        localStorage.setItem('auth_token', token);
    }

    setUser(user) {
        this.user = user;
        localStorage.setItem('user', JSON.stringify(user));
    }

    clearToken() {
        this.token = null;
        this.user = null;
        localStorage.removeItem('auth_token');
        localStorage.removeItem('user');
    }

    async request(endpoint, options = {}) {
        const headers = {
            'Accept': 'application/json',
            ...options.headers,
        };

        if (!(options.body instanceof FormData)) {
            headers['Content-Type'] = 'application/json';
        }

        if (this.token) {
            headers['Authorization'] = `Bearer ${this.token}`;
        }

        const response = await fetch(`${API_BASE_URL}${endpoint}`, {
            ...options,
            headers,
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || 'Request failed');
        }

        return data;
    }

    get(endpoint) {
        return this.request(endpoint, { method: 'GET' });
    }

    post(endpoint, body) {
        return this.request(endpoint, {
            method: 'POST',
            body: JSON.stringify(body),
        });
    }

    put(endpoint, body) {
        return this.request(endpoint, {
            method: 'PUT',
            body: JSON.stringify(body),
        });
    }

    patch(endpoint, body) {
        return this.request(endpoint, {
            method: 'PATCH',
            body: JSON.stringify(body),
        });
    }

    delete(endpoint) {
        return this.request(endpoint, { method: 'DELETE' });
    }

    async register(name, email, password, password_confirmation) {
        const data = await this.post('/register', { name, email, password, password_confirmation });
        this.setToken(data.token);
        this.setUser(data.user);
        return data;
    }

    async login(email, password) {
        const data = await this.post('/login', { email, password });
        this.setToken(data.token);
        this.setUser(data.user);
        return data;
    }

    async logout() {
        try {
            await this.post('/logout');
        } finally {
            this.clearToken();
        }
    }

    async getUser() {
        return this.get('/user');
    }

    async getProducts(params = {}) {
        const query = new URLSearchParams(params).toString();
        return this.get(`/products${query ? '?' + query : ''}`);
    }

    async getFeaturedProducts() {
        return this.get('/products/featured');
    }

    async getBestsellers() {
        return this.get('/products/bestsellers');
    }

    async getProduct(identifier) {
        return this.get(`/products/${identifier}`);
    }

    async getHomeContent() {
        return this.get('/home-content');
    }

    async getCategories() {
        return this.get('/categories');
    }

    async getCategory(slug) {
        return this.get(`/categories/${slug}`);
    }

    async getCart() {
        return this.get('/cart');
    }

    async addToCart(productId, quantity, priceType = 'supplier', tierId = null, selectedOptions = {}, supplierId = null) {
        const data = { product_id: productId, quantity, price_type: priceType };
        if (supplierId !== null && supplierId !== undefined) {
            data.supplier_id = supplierId;
        }
        if (tierId) {
            data.tier_id = tierId;
        }
        if (selectedOptions && Object.keys(selectedOptions).length > 0) {
            data.selected_options = selectedOptions;
        }
        return this.post('/cart/add', data);
    }

    async updateCartItem(id, quantity, priceType = null) {
        const data = { quantity };
        if (priceType) {
            data.price_type = priceType;
        }
        return this.put(`/cart/${id}`, data);
    }

    async removeFromCart(id) {
        return this.delete(`/cart/${id}`);
    }

    async clearCart() {
        return this.delete('/cart');
    }

    async getOrders(params = {}) {
        const query = new URLSearchParams(params).toString();
        return this.get(`/orders${query ? '?' + query : ''}`);
    }

    async getOrder(id) {
        return this.get(`/orders/${id}`);
    }

    async getOrderTracking(id) {
        return this.get(`/orders/${id}/tracking`);
    }

    async createOrder(orderData) {
        return this.post('/orders', orderData);
    }

    async getRewardsWallet() {
        return this.get('/rewards/wallet');
    }

    async redeemRechargeCard(code) {
        return this.post('/rewards/redeem-card', { code });
    }

    async previewRewardsDiscount(points, subtotal = null) {
        const payload = { points };
        if (subtotal !== null && subtotal !== undefined) {
            payload.subtotal = subtotal;
        }
        return this.post('/rewards/discount-preview', payload);
    }

    async getNotifications(params = {}) {
        const query = new URLSearchParams(params).toString();
        return this.get(`/notifications${query ? '?' + query : ''}`);
    }

    async getUnreadNotificationCount() {
        return this.get('/notifications/unread-count');
    }

    async markNotificationAsRead(id) {
        return this.post(`/notifications/${id}/read`);
    }

    async markAllNotificationsAsRead() {
        return this.post('/notifications/read-all');
    }

    async getMessages() {
        return this.get('/messages');
    }

    async getMessageThreads(params = {}) {
        const query = new URLSearchParams(params).toString();
        return this.get(`/messages/threads${query ? '?' + query : ''}`);
    }

    async createMessageThread(content, subject = 'Special Order', type = 'special_order') {
        return this.post('/messages/threads', { content, subject, type });
    }

    async createSpecialOrder(request) {
        return this.post('/messages/special-orders', request);
    }

    async getMessageThread(id) {
        return this.get(`/messages/threads/${id}`);
    }

    async sendThreadMessage(threadId, content) {
        return this.post(`/messages/threads/${threadId}/messages`, { content });
    }

    async getConversation(userId) {
        return this.get(`/messages/conversation/${userId}`);
    }

    async sendMessage(receiverId, content) {
        return this.post('/messages/send', { receiver_id: receiverId, content });
    }

    async getUnreadMessageCount() {
        return this.get('/messages/unread-count');
    }

    async adminGetMessageThreads(params = {}) {
        const query = new URLSearchParams(params).toString();
        return this.get(`/admin/message-threads${query ? '?' + query : ''}`);
    }

    async adminGetMessageThread(id) {
        return this.get(`/admin/message-threads/${id}`);
    }

    async adminAcceptMessageThread(id) {
        return this.request(`/admin/message-threads/${id}/accept`, { method: 'PATCH' });
    }

    async adminDeclineMessageThread(id, declineReason = '') {
        return this.request(`/admin/message-threads/${id}/decline`, {
            method: 'PATCH',
            body: JSON.stringify({ decline_reason: declineReason }),
        });
    }

    async adminResolveMessageThread(id, resolutionNote = '') {
        return this.request(`/admin/message-threads/${id}/resolve`, {
            method: 'PATCH',
            body: JSON.stringify({ resolution_note: resolutionNote }),
        });
    }

    async adminReplyToMessageThread(id, content) {
        return this.post(`/admin/message-threads/${id}/messages`, { content });
    }

    async getWishlists() {
        return this.get('/wishlists');
    }

    async addToWishlist(productId) {
        return this.post('/wishlists/add', { product_id: productId });
    }

    async removeFromWishlist(productId) {
        return this.delete(`/wishlists/${productId}`);
    }

    async checkWishlist(productId) {
        return this.get(`/wishlists/check/${productId}`);
    }

    async checkTier(productId, quantity) {
        return this.get(`/products/check-tier?product_id=${productId}&quantity=${quantity}`);
    }

    async getProductReactions(productId) {
        return this.get(`/products/${productId}/reactions`);
    }

    async toggleReaction(productId, type) {
        return this.post(`/products/${productId}/reactions`, { type });
    }

    async getProductComments(productId) {
        return this.get(`/products/${productId}/comments`);
    }

    async addComment(productId, content) {
        return this.post(`/products/${productId}/comments`, { content });
    }

    async deleteComment(productId, commentId) {
        return this.delete(`/products/${productId}/comments/${commentId}`);
    }

    async getProductStats(productId) {
        return this.get(`/products/${productId}/stats`);
    }

    async recordProductShare(productId, channel = 'copy') {
        return this.post(`/products/${productId}/shares`, { channel });
    }

    async vendorGet(endpoint) {
        return this.get(`/vendor${endpoint}`);
    }

    async vendorPost(endpoint, body) {
        return this.request(`/vendor${endpoint}`, {
            method: 'POST',
            body: body instanceof FormData ? body : JSON.stringify(body),
        });
    }

    async vendorDelete(endpoint) {
        return this.delete(`/vendor${endpoint}`);
    }

    async vendorPatch(endpoint, body) {
        return this.request(`/vendor${endpoint}`, {
            method: 'PATCH',
            body: JSON.stringify(body),
        });
    }

    isAuthenticated() {
        return !!this.token;
    }

    getUserName() {
        return this.user?.name || 'User';
    }
}

const api = new ApiService();

function setNotificationBadgeValue(count) {
    const badges = document.querySelectorAll('[data-notification-badge]');
    const displayValue = count > 99 ? '99+' : String(count);

    badges.forEach(badge => {
        if (count > 0) {
            badge.textContent = displayValue;
            badge.classList.remove('hidden');
        } else {
            badge.textContent = '';
            badge.classList.add('hidden');
        }
    });
}

async function refreshNotificationBadges() {
    const badges = document.querySelectorAll('[data-notification-badge]');
    if (!badges.length) return;

    if (!api.isAuthenticated()) {
        setNotificationBadgeValue(0);
        return;
    }

    try {
        const data = await api.getUnreadNotificationCount();
        setNotificationBadgeValue(Number(data.count) || 0);
    } catch (error) {
        setNotificationBadgeValue(0);
    }
}

function showToast(message, type = 'success') {
    const toast = document.getElementById('toast');
    if (toast) {
        const messageEl = toast.querySelector('span');
        if (messageEl) messageEl.textContent = message;
        toast.classList.remove('opacity-0', 'pointer-events-none');
        toast.classList.add('opacity-100');
        setTimeout(() => {
            toast.classList.remove('opacity-100');
            toast.classList.add('opacity-0', 'pointer-events-none');
        }, 2000);
    }
}

function showAuthModal() {
    const modal = document.getElementById('auth-modal');
    if (modal) modal.classList.remove('hidden');
}

function hideAuthModal() {
    const modal = document.getElementById('auth-modal');
    if (modal) modal.classList.add('hidden');
}

function updateAuthUI() {
    const authButtons = document.getElementById('auth-buttons');
    const userMenu = document.getElementById('user-menu');
    const userNameDisplay = document.getElementById('user-name-display');
    const loginBtnDesktop = document.getElementById('login-btn-desktop');
    const logoutBtnDesktop = document.getElementById('logout-btn-desktop');
    const panelLinks = [
        document.getElementById('role-panel-link-desktop'),
        document.getElementById('role-panel-link-mobile'),
    ].filter(Boolean);
    
    if (api.isAuthenticated()) {
        if (authButtons) authButtons.classList.add('hidden');
        if (userMenu) userMenu.classList.remove('hidden');
        if (userNameDisplay) userNameDisplay.textContent = api.getUserName();
        if (loginBtnDesktop) loginBtnDesktop.classList.add('hidden');
        if (logoutBtnDesktop) logoutBtnDesktop.classList.remove('hidden');

        panelLinks.forEach(link => {
            const label = link.querySelector('span');
            const role = api.user?.role;

            if (role === 'admin' || role === 'employee') {
                link.href = '/admin';
                if (label) label.textContent = role === 'employee' ? 'Employee Panel' : 'Admin Panel';
                link.classList.remove('hidden');
                link.classList.add('flex');
            } else if (role === 'seller' || role === 'factory') {
                link.href = '/seller';
                if (label) label.textContent = role === 'factory' ? 'Factory Panel' : 'Seller Panel';
                link.classList.remove('hidden');
                link.classList.add('flex');
            } else {
                link.classList.add('hidden');
                link.classList.remove('flex');
            }
        });
    } else {
        if (authButtons) authButtons.classList.remove('hidden');
        if (userMenu) userMenu.classList.add('hidden');
        if (loginBtnDesktop) loginBtnDesktop.classList.remove('hidden');
        if (logoutBtnDesktop) logoutBtnDesktop.classList.add('hidden');
        panelLinks.forEach(link => {
            link.classList.add('hidden');
            link.classList.remove('flex');
        });
    }

    if (window.lucide) lucide.createIcons();
    ensureCardRechargeNavLinks();
    refreshNotificationBadges();
}

function ensureCardRechargeNavLinks() {
    const role = api.user?.role;
    const allowedRoles = ['customer', 'seller', 'factory'];
    const existingLinks = document.querySelectorAll('[data-card-recharge-nav]');

    if (!api.isAuthenticated() || !allowedRoles.includes(role)) {
        existingLinks.forEach(link => link.closest('li')?.remove());
        return;
    }

    const currentPath = window.location.pathname;
    document.querySelectorAll('nav ul, #side-menu ul').forEach(list => {
        if (list.querySelector('[data-card-recharge-nav]')) return;

        const ordersLink = Array.from(list.querySelectorAll('a')).find(link => {
            const href = link.getAttribute('href') || '';
            return href.endsWith('/orders') || href === '/orders';
        });

        if (!ordersLink) return;

        const item = document.createElement('li');
        item.innerHTML = `
            <a href="/card-recharge" data-card-recharge-nav
                class="flex items-center p-2 ${currentPath === '/card-recharge' ? 'text-rose-500 bg-rose-100 dark:bg-rose-500/20 dark:text-rose-300' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700'} rounded-lg">
                <i data-lucide="credit-card" class="w-5 h-5 mr-3 ${currentPath === '/card-recharge' ? '' : 'text-gray-500 dark:text-gray-400'}"></i>Card Recharge
            </a>
        `;
        ordersLink.closest('li')?.after(item);
    });

    if (window.lucide) lucide.createIcons();
}

async function handleLogin(e) {
    e.preventDefault();
    const form = e.target;
    const email = form.querySelector('[name="email"]').value;
    const password = form.querySelector('[name="password"]').value;
    const errorEl = document.getElementById('auth-error');

    try {
        await api.login(email, password);
        hideAuthModal();
        updateAuthUI();
        if (typeof updateMobileAuthUI === 'function') updateMobileAuthUI();
        showToast('Login successful!');
        form.reset();
        if (errorEl) errorEl.classList.add('hidden');
        if (sessionStorage.getItem('tradyB.specialOrderReturn') === '1') {
            sessionStorage.removeItem('tradyB.specialOrderReturn');
            window.location.assign('/special-order');
        }
    } catch (error) {
        if (errorEl) {
            errorEl.textContent = error.message;
            errorEl.classList.remove('hidden');
        }
    }
}

async function handleRegister(e) {
    e.preventDefault();
    const form = e.target;
    const name = form.querySelector('[name="name"]').value;
    const email = form.querySelector('[name="email"]').value;
    const password = form.querySelector('[name="password"]').value;
    const password_confirmation = form.querySelector('[name="password_confirmation"]').value;
    const errorEl = document.getElementById('auth-error');

    try {
        await api.register(name, email, password, password_confirmation);
        hideAuthModal();
        updateAuthUI();
        if (typeof updateMobileAuthUI === 'function') updateMobileAuthUI();
        showToast('Registration successful!');
        form.reset();
        if (errorEl) errorEl.classList.add('hidden');
        if (sessionStorage.getItem('tradyB.specialOrderReturn') === '1') {
            sessionStorage.removeItem('tradyB.specialOrderReturn');
            window.location.assign('/special-order');
        }
    } catch (error) {
        if (errorEl) {
            errorEl.textContent = error.message;
            errorEl.classList.remove('hidden');
        }
    }
}

async function handleLogout() {
    try {
        await api.logout();
        updateAuthUI();
        if (typeof updateMobileAuthUI === 'function') updateMobileAuthUI();
        showToast('Logged out successfully');
    } catch (error) {
        api.clearToken();
        updateAuthUI();
        if (typeof updateMobileAuthUI === 'function') updateMobileAuthUI();
    }
}

document.addEventListener('DOMContentLoaded', () => {
    updateAuthUI();
});
