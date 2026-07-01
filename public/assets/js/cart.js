// ============================================================
// assets/js/cart.js - Xử lý giỏ hàng qua API
// ============================================================

const API_BASE = (window.SITE_URL || '/v_tech_store') + '/api/cart.php';

/**
 * Thêm vào giỏ hàng
 */
async function addToCart(productId, qty = 1, color = '', storage = '') {
    try {
        const formData = new FormData();
        formData.append('product_id', productId);
        formData.append('qty', qty);
        formData.append('color', color);
        formData.append('storage', storage);

        const res = await fetch(`${API_BASE}?action=add`, {
            method: 'POST',
            body: formData
        });
        const data = await res.json();

        if (data.success) {
            showToast('Đã thêm sản phẩm vào giỏ hàng!', 'success');
            if (typeof updateCartBadge === 'function') {
                updateCartBadge(data.count);
            }
        } else {
            showToast(data.message || 'Có lỗi xảy ra', 'error');
        }
    } catch (e) {
        showToast('Không thể kết nối đến máy chủ', 'error');
        console.error(e);
    }
}

/**
 * Cập nhật số lượng (trang giỏ hàng)
 */
async function updateCartItem(itemId, qty) {
    if (qty < 1) return; // Không cho về 0 trừ khi ấn nút xoá
    try {
        const formData = new FormData();
        formData.append('item_id', itemId);
        formData.append('qty', qty);

        const res = await fetch(`${API_BASE}?action=update`, {
            method: 'POST',
            body: formData
        });
        const data = await res.json();

        if (data.success) {
            if (typeof renderCartInfo === 'function') renderCartInfo(); // Callback trên trang cart.php
            if (typeof updateCartBadge === 'function') updateCartBadge(data.count);
        } else {
            showToast(data.message, 'error');
        }
    } catch (e) {
        showToast('Lỗi cập nhật', 'error');
    }
}

/**
 * Xóa item
 */
async function removeCartItem(itemId) {
    Swal.fire({
        title: 'Xóa sản phẩm?',
        text: 'Bạn có chắc muốn bỏ sản phẩm này khỏi giỏ hàng?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e11d48',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: 'Đồng ý',
        cancelButtonText: 'Hủy'
    }).then(async (result) => {
        if (result.isConfirmed) {
            try {
                const formData = new FormData();
                formData.append('item_id', itemId);

                const res = await fetch(`${API_BASE}?action=remove`, {
                    method: 'POST',
                    body: formData
                });
                const data = await res.json();

                if (data.success) {
                    showToast('Đã xóa khỏi giỏ', 'success');
                    if (typeof renderCartInfo === 'function') renderCartInfo();
                    if (typeof updateCartBadge === 'function') updateCartBadge(data.count);
                }
            } catch (e) {
                showToast('Lỗi hệ thống', 'error');
            }
        }
    });
}

/**
 * Áp dụng mã giảm giá
 */
async function applyCoupon(code) {
    if (!code.trim()) {
        showToast('Vui lòng nhập mã giảm giá', 'error');
        return;
    }
    try {
        const formData = new FormData();
        formData.append('code', code);

        const res = await fetch(`${API_BASE}?action=coupon`, {
            method: 'POST',
            body: formData
        });
        const data = await res.json();

        if (data.success) {
            showToast(data.message, 'success');
            if (typeof renderCartInfo === 'function') renderCartInfo();
        } else {
            showToast(data.message, 'error');
        }
    } catch (e) {
        showToast('Lỗi hệ thống', 'error');
    }
}

/**
 * Gỡ mã giảm giá
 */
async function removeCoupon() {
    try {
        const res = await fetch(`${API_BASE}?action=remove_coupon`, { method: 'POST' });
        const data = await res.json();
        if (data.success) {
            showToast('Đã gỡ mã giảm giá', 'success');
            if (typeof renderCartInfo === 'function') renderCartInfo();
        }
    } catch (e) {
        showToast('Lỗi hệ thống', 'error');
    }
}
