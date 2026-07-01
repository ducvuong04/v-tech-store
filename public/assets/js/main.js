// ============================================================
// assets/js/main.js - Global Scripts & UI Helpers
// ============================================================

/**
 * Hiển thị thông báo Toast
 */
function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const toast = document.createElement('div');
    const colorClass = type === 'success' ? 'bg-green-600' : (type === 'error' ? 'bg-red-600' : 'bg-slate-800');
    const icon = type === 'success' ? 'check_circle' : (type === 'error' ? 'error' : 'info');

    toast.className = `flex items-center gap-3 px-5 py-3 rounded-xl shadow-2xl text-white text-sm font-bold opacity-0 translate-y-4 transition-all duration-300 ${colorClass}`;
    toast.innerHTML = `
        <span class="material-symbols-outlined">${icon}</span>
        <span>${message}</span>
    `;

    container.appendChild(toast);

    // Animate in
    setTimeout(() => {
        toast.classList.remove('opacity-0', 'translate-y-4');
    }, 10);

    // Animate out and remove
    setTimeout(() => {
        toast.classList.add('opacity-0', 'translate-y-4');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Format Helper
function formatCurrency(amount) {
    return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(amount).replace('₫', 'đ');
}

/**
 * Global SweetAlert2 Confirm Helpers
 */
function confirmForm(e, message) {
    e.preventDefault();
    const form = e.target;
    Swal.fire({
        title: 'Xác nhận',
        text: message,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e11d48',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: 'Đồng ý',
        cancelButtonText: 'Hủy'
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
}

function confirmLink(e, message, url) {
    e.preventDefault();
    Swal.fire({
        title: 'Xác nhận',
        text: message,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e11d48',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: 'Đồng ý',
        cancelButtonText: 'Hủy'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}

// Submit Newsletter Form
document.addEventListener('DOMContentLoaded', () => {
    const newsletterForm = document.getElementById('newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const emailInput = newsletterForm.querySelector('input[name="email"]');
            const email = emailInput ? emailInput.value.trim() : '';
            if (!email) {
                showToast('Vui lòng nhập địa chỉ email.', 'error');
                return;
            }

            const submitBtn = newsletterForm.querySelector('button[type="submit"]');
            const originalText = submitBtn ? submitBtn.innerText : 'Đăng ký';
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerText = 'Gửi...';
            }

            const formData = new FormData();
            formData.append('email', email);

            // Tự động tìm đường dẫn API cho đúng (từ bất kỳ trang nào)
            const apiPath = (window.location.pathname.includes('/admin/') ? '../' : '') + 'api/newsletter.php';

            fetch(apiPath, {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    newsletterForm.reset();
                } else {
                    showToast(data.message || 'Đăng ký thất bại.', 'error');
                }
            })
            .catch(() => {
                showToast('Không thể kết nối đến máy chủ.', 'error');
            })
            .finally(() => {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerText = originalText;
                }
            });
        });
    }
});
