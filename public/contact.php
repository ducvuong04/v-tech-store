<?php
require_once __DIR__ . '/../app/Core/config.php';
require_once __DIR__ . '/../app/Core/functions.php';
require_once __DIR__ . '/../app/Core/auth.php';
require_once __DIR__ . '/../app/Models/Cart.php';

$pageTitle = 'Liên hệ | V-Tech Store';
$pageDesc  = 'Liên hệ với V-Tech Store – Hotline 1900 1234, showroom tại Cầu Giấy Hà Nội. Gửi thắc mắc, góp ý hoặc yêu cầu báo giá ngay hôm nay.';
$user = currentUser();

require_once __DIR__ . '/includes/header.php';
?>
<style>
.contact-hero{background:linear-gradient(135deg,#0f172a 0%,#1e293b 60%,#7f1d1d 100%);padding:60px 0 80px;position:relative;overflow:hidden;}
.contact-hero::before{content:'';position:absolute;inset:0;background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");}
.info-card{background:rgba(255,255,255,.06);backdrop-filter:blur(12px);border:1px solid rgba(255,255,255,.12);border-radius:16px;padding:20px 24px;display:flex;align-items:flex-start;gap:16px;transition:all .25s;}
.info-card:hover{background:rgba(255,255,255,.1);transform:translateY(-2px);}
.info-icon{width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:22px;}
.form-input{width:100%;border:1.5px solid #e2e8f0;border-radius:12px;padding:12px 16px;font-size:.9rem;outline:none;transition:border-color .2s,box-shadow .2s;background:#fff;color:#1e293b;font-family:inherit;}
.form-input:focus{border-color:#dc2626;box-shadow:0 0 0 3px rgba(220,38,38,.1);}
.form-input.error-field{border-color:#dc2626;}
.form-label{display:block;font-size:.8rem;font-weight:700;color:#475569;margin-bottom:6px;text-transform:uppercase;letter-spacing:.05em;}
.subject-btn{border:1.5px solid #e2e8f0;border-radius:10px;padding:8px 16px;font-size:.82rem;font-weight:700;color:#64748b;cursor:pointer;transition:all .2s;background:#fff;white-space:nowrap;}
.subject-btn.active,.subject-btn:hover{border-color:#dc2626;color:#dc2626;background:#fff5f5;}
.upload-zone{border:2px dashed #cbd5e1;border-radius:12px;padding:24px;text-align:center;cursor:pointer;transition:all .2s;background:#f8fafc;}
.upload-zone:hover,.upload-zone.drag-over{border-color:#dc2626;background:#fff5f5;}
.submit-btn{width:100%;padding:14px;background:linear-gradient(135deg,#dc2626,#b91c1c);color:#fff;border:none;border-radius:12px;font-size:1rem;font-weight:800;cursor:pointer;transition:all .25s;font-family:inherit;display:flex;align-items:center;justify-content:center;gap:8px;}
.submit-btn:hover:not(:disabled){transform:translateY(-2px);box-shadow:0 8px 24px rgba(220,38,38,.4);}
.submit-btn:disabled{opacity:.6;cursor:not-allowed;transform:none;}
.hotline-badge{display:inline-flex;align-items:center;gap:8px;background:rgba(220,38,38,.15);border:1px solid rgba(220,38,38,.3);border-radius:999px;padding:6px 16px;color:#fca5a5;font-weight:700;font-size:.85rem;}
.status-dot{width:8px;height:8px;border-radius:50%;background:#22c55e;animation:pulse-green 2s infinite;}
@keyframes pulse-green{0%,100%{box-shadow:0 0 0 0 rgba(34,197,94,.4);}50%{box-shadow:0 0 0 6px rgba(34,197,94,0);}}
.map-wrapper{border-radius:16px;overflow:hidden;border:2px solid rgba(255,255,255,.12);aspect-ratio:4/3;}
@media(max-width:768px){.contact-grid{grid-template-columns:1fr!important;}.contact-hero{padding:40px 0 60px;}}
</style>

<!-- Hero -->
<div class="contact-hero">
  <div style="max-width:1200px;margin:0 auto;padding:0 24px;">
    <div style="text-align:center;color:#fff;margin-bottom:48px;">
      <div class="hotline-badge" style="margin:0 auto 20px;"><span class="status-dot"></span>Đang trực tuyến 8:00 – 22:00</div>
      <h1 style="font-size:clamp(2rem,5vw,3rem);font-weight:900;font-family:'Be Vietnam Pro',sans-serif;margin:0 0 12px;">Chúng tôi luôn lắng nghe bạn 💬</h1>
      <p style="color:#94a3b8;font-size:1.05rem;max-width:520px;margin:0 auto;">Gửi câu hỏi, yêu cầu báo giá hay góp ý — đội ngũ V-Tech sẽ phản hồi trong vòng <strong style="color:#fca5a5;">24 giờ</strong>.</p>
    </div>

    <div class="contact-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:32px;align-items:start;">

      <!-- ══ CỘT TRÁI: Thông tin liên hệ ══ -->
      <div style="display:flex;flex-direction:column;gap:20px;">

        <!-- Hotlines -->
        <div style="background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:20px;padding:28px;">
          <h2 style="color:#fff;font-size:1.1rem;font-weight:900;margin:0 0 20px;display:flex;align-items:center;gap:8px;">
            <span class="material-symbols-outlined" style="color:#f87171;">headset_mic</span>Hotline hỗ trợ
          </h2>
          <div style="display:flex;flex-direction:column;gap:14px;">
            <?php foreach([
              ['icon'=>'shopping_cart','color'=>'#34d399','label'=>'Mua hàng & Tư vấn','tel'=>'1900 1234','sub'=>'Miễn phí • 8:00–22:00'],
              ['icon'=>'home_repair_service','color'=>'#60a5fa','label'=>'Bảo hành & Sửa chữa','tel'=>'1900 5678','sub'=>'8:00–18:00 T2-T7'],
              ['icon'=>'gavel','color'=>'#f87171','label'=>'Khiếu nại & Phản ánh','tel'=>'1900 9999','sub'=>'8:00–17:00 T2-T6'],
            ] as $h): ?>
            <a href="tel:<?= str_replace(' ','',$h['tel']) ?>" class="info-card" style="text-decoration:none;">
              <div class="info-icon" style="background:<?= $h['color'] ?>22;">
                <span class="material-symbols-outlined" style="color:<?= $h['color'] ?>;font-size:22px;" aria-hidden="true"><?= $h['icon'] ?></span>
              </div>
              <div>
                <p style="color:#94a3b8;font-size:.75rem;font-weight:700;margin:0 0 2px;text-transform:uppercase;letter-spacing:.05em;"><?= $h['label'] ?></p>
                <p style="color:#fff;font-size:1.2rem;font-weight:900;margin:0 0 2px;font-family:'Be Vietnam Pro',sans-serif;"><?= $h['tel'] ?></p>
                <p style="color:#64748b;font-size:.78rem;margin:0;"><?= $h['sub'] ?></p>
              </div>
            </a>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Giờ & Địa chỉ -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
          <div class="info-card" style="flex-direction:column;gap:10px;">
            <div style="display:flex;align-items:center;gap:10px;">
              <div class="info-icon" style="background:#fbbf2422;"><span class="material-symbols-outlined" style="color:#fbbf24;">schedule</span></div>
              <span style="color:#fff;font-weight:800;font-size:.9rem;">Giờ mở cửa</span>
            </div>
            <div style="color:#94a3b8;font-size:.82rem;line-height:1.8;">
              <div>🗓 <strong style="color:#e2e8f0;">T2 – T6:</strong> 8:00 – 22:00</div>
              <div>🗓 <strong style="color:#e2e8f0;">T7 – CN:</strong> 9:00 – 20:00</div>
              <div>☎ <strong style="color:#e2e8f0;">Tổng đài:</strong> 8:00 – 22:00</div>
            </div>
          </div>
          <div class="info-card" style="flex-direction:column;gap:10px;">
            <div style="display:flex;align-items:center;gap:10px;">
              <div class="info-icon" style="background:#a78bfa22;"><span class="material-symbols-outlined" style="color:#a78bfa;">location_on</span></div>
              <span style="color:#fff;font-weight:800;font-size:.9rem;">Showroom</span>
            </div>
            <div style="color:#94a3b8;font-size:.82rem;line-height:1.8;">
              <div>📍 V-Tech Tower</div>
              <div>144 Xuân Thủy, Cầu Giấy</div>
              <div>Hà Nội</div>
              <a href="https://maps.google.com/?q=144+Xuân+Thủy,+Cầu+Giấy,+Hà+Nội" target="_blank" style="color:#f87171;font-weight:700;font-size:.78rem;">→ Chỉ đường</a>
            </div>
          </div>
        </div>

        <!-- Google Maps -->
        <div class="map-wrapper">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3724.097!2d105.7821!3d21.0381!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3135ab4cd0c66f05%3A0x51fcb0ee56c2c338!2zMTQ0IFh1w6RuIFRodeG7p3ksIENhuuG6p3UgR2nhuqV5LCBIYW4gTuG7mWk!5e0!3m2!1svi!2svn!4v1700000000000!5m2!1svi!2svn"
            width="100%" height="100%" style="border:0;display:block;" allowfullscreen loading="lazy"
            referrerpolicy="no-referrer-when-downgrade" title="Bản đồ V-Tech Store"></iframe>
        </div>
      </div>

      <!-- ══ CỘT PHẢI: Form gửi liên hệ ══ -->
      <div style="background:#fff;border-radius:20px;padding:32px;box-shadow:0 24px 60px rgba(0,0,0,.25);">
        <h2 style="font-size:1.3rem;font-weight:900;color:#1e293b;margin:0 0 6px;font-family:'Be Vietnam Pro',sans-serif;">Gửi tin nhắn cho chúng tôi</h2>
        <p style="color:#64748b;font-size:.875rem;margin:0 0 24px;">Điền thông tin bên dưới, chúng tôi sẽ phản hồi sớm nhất.</p>

        <!-- Success state (hidden) -->
        <div id="contact-success" style="display:none;text-align:center;padding:40px 20px;">
          <div style="width:72px;height:72px;background:#dcfce7;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
            <span class="material-symbols-outlined" style="color:#16a34a;font-size:36px;" aria-hidden="true">check_circle</span>
          </div>
          <h3 style="color:#15803d;font-size:1.2rem;font-weight:900;margin:0 0 8px;">Gửi thành công!</h3>
          <p style="color:#64748b;font-size:.9rem;margin:0 0 20px;" id="contact-success-msg"></p>
          <button onclick="resetContactForm()" style="background:#dc2626;color:#fff;border:none;border-radius:10px;padding:10px 24px;font-weight:700;cursor:pointer;font-family:inherit;">Gửi thêm tin nhắn</button>
        </div>

        <!-- Form -->
        <form id="contact-form" enctype="multipart/form-data" novalidate>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
            <div>
              <label class="form-label" for="cf-name">Họ tên <span style="color:#dc2626;">*</span></label>
              <input id="cf-name" name="full_name" type="text" class="form-input" placeholder="Nguyễn Văn A"
                     value="<?= e($user['name'] ?? '') ?>" autocomplete="name"/>
              <div class="field-error" id="err-name" style="color:#dc2626;font-size:.78rem;margin-top:4px;display:none;"></div>
            </div>
            <div>
              <label class="form-label" for="cf-phone">Số điện thoại</label>
              <input id="cf-phone" name="phone" type="tel" class="form-input" placeholder="09xxxxxxxx"
                     value="<?= e($user['phone'] ?? '') ?>" autocomplete="tel"/>
            </div>
          </div>

          <div style="margin-bottom:16px;">
            <label class="form-label" for="cf-email">Email <span style="color:#dc2626;">*</span></label>
            <input id="cf-email" name="email" type="email" class="form-input" placeholder="email@example.com"
                   value="<?= e($user['email'] ?? '') ?>" autocomplete="email"/>
            <div class="field-error" id="err-email" style="color:#dc2626;font-size:.78rem;margin-top:4px;display:none;"></div>
          </div>

          <div style="margin-bottom:16px;">
            <label class="form-label">Chủ đề</label>
            <div style="display:flex;flex-wrap:wrap;gap:8px;" id="subject-group">
              <?php foreach(['Tư vấn mua hàng','Bảo hành & Sửa chữa','Báo giá sỉ','Hợp tác kinh doanh','Góp ý & Phản ánh','Khác'] as $sub): ?>
              <button type="button" class="subject-btn" onclick="selectSubject(this,'<?= e($sub) ?>')"><?= e($sub) ?></button>
              <?php endforeach; ?>
            </div>
            <input type="hidden" name="subject" id="cf-subject"/>
          </div>

          <div style="margin-bottom:16px;">
            <label class="form-label" for="cf-message">Nội dung <span style="color:#dc2626;">*</span></label>
            <textarea id="cf-message" name="message" rows="5" class="form-input" style="resize:vertical;"
                      placeholder="Mô tả chi tiết câu hỏi hoặc yêu cầu của bạn..."></textarea>
            <div style="display:flex;justify-content:space-between;margin-top:4px;">
              <div class="field-error" id="err-message" style="color:#dc2626;font-size:.78rem;display:none;"></div>
              <span id="char-count" style="color:#94a3b8;font-size:.75rem;margin-left:auto;">0/1000</span>
            </div>
          </div>

          <div style="margin-bottom:24px;">
            <label class="form-label">Đính kèm ảnh <span style="color:#94a3b8;font-weight:400;">(tuỳ chọn, tối đa 5MB)</span></label>
            <div class="upload-zone" id="upload-zone" onclick="document.getElementById('cf-attachment').click()">
              <span class="material-symbols-outlined" style="color:#94a3b8;font-size:36px;display:block;margin-bottom:8px;" aria-hidden="true">upload_file</span>
              <p style="color:#64748b;font-size:.85rem;margin:0 0 4px;font-weight:600;">Nhấn để chọn ảnh hoặc kéo thả vào đây</p>
              <p style="color:#94a3b8;font-size:.78rem;margin:0;">JPG, PNG, WEBP, GIF</p>
            </div>
            <input type="file" id="cf-attachment" name="attachment" accept="image/*" style="display:none;" onchange="previewFile(this)"/>
            <div id="file-preview" style="display:none;margin-top:10px;padding:10px 14px;background:#f8fafc;border-radius:10px;border:1px solid #e2e8f0;display:none;align-items:center;gap:10px;">
              <img id="file-preview-img" src="" alt="preview" style="width:48px;height:48px;object-fit:cover;border-radius:6px;"/>
              <span id="file-preview-name" style="font-size:.82rem;color:#1e293b;font-weight:600;flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"></span>
              <button type="button" onclick="clearFile()" style="background:none;border:none;cursor:pointer;color:#dc2626;padding:4px;" title="Xoá file">
                <span class="material-symbols-outlined" style="font-size:18px;" aria-hidden="true">close</span>
              </button>
            </div>
          </div>

          <button type="submit" class="submit-btn" id="cf-submit">
            <span class="material-symbols-outlined" aria-hidden="true">send</span>
            Gửi tin nhắn
          </button>
          <div id="form-error" style="display:none;margin-top:12px;padding:10px 14px;background:#fee2e2;border:1px solid #fecaca;border-radius:10px;color:#b91c1c;font-size:.85rem;font-weight:600;"></div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Social & Additional Info -->
<section style="background:#f8fafc;padding:48px 0;border-top:1px solid #e2e8f0;">
  <div style="max-width:1200px;margin:0 auto;padding:0 24px;text-align:center;">
    <h2 style="font-size:1.4rem;font-weight:900;color:#1e293b;margin:0 0 8px;font-family:'Be Vietnam Pro',sans-serif;">Kết nối với V-Tech</h2>
    <p style="color:#64748b;margin:0 0 28px;">Theo dõi chúng tôi để nhận thông tin khuyến mãi mới nhất</p>
    <div style="display:flex;justify-content:center;flex-wrap:wrap;gap:12px;">
      <?php foreach([
        ['url'=>'https://facebook.com','icon'=>'f','color'=>'#1877f2','label'=>'Facebook'],
        ['url'=>'https://zalo.me','icon'=>'z','color'=>'#0068ff','label'=>'Zalo'],
        ['url'=>'https://youtube.com','icon'=>'▶','color'=>'#ff0000','label'=>'YouTube'],
        ['url'=>'https://tiktok.com','icon'=>'♪','color'=>'#010101','label'=>'TikTok'],
      ] as $soc): ?>
      <a href="<?= $soc['url'] ?>" target="_blank" rel="noopener"
         style="display:inline-flex;align-items:center;gap:8px;padding:10px 20px;border-radius:10px;background:<?= $soc['color'] ?>;color:#fff;font-weight:700;font-size:.9rem;text-decoration:none;transition:opacity .2s;"
         onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
        <span style="font-weight:900;"><?= $soc['icon'] ?></span> <?= $soc['label'] ?>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<script>
// ── Subject selection ──
function selectSubject(btn, val) {
    document.querySelectorAll('.subject-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('cf-subject').value = val;
}

// ── Char counter ──
document.getElementById('cf-message').addEventListener('input', function() {
    const len = this.value.length;
    document.getElementById('char-count').textContent = len + '/1000';
    if (len > 1000) this.value = this.value.slice(0, 1000);
});

// ── File preview ──
function previewFile(input) {
    const file = input.files[0];
    if (!file) return;
    const preview = document.getElementById('file-preview');
    document.getElementById('file-preview-name').textContent = file.name;
    const reader = new FileReader();
    reader.onload = e => { document.getElementById('file-preview-img').src = e.target.result; };
    reader.readAsDataURL(file);
    preview.style.display = 'flex';
}
function clearFile() {
    document.getElementById('cf-attachment').value = '';
    document.getElementById('file-preview').style.display = 'none';
}

// ── Drag & drop ──
const zone = document.getElementById('upload-zone');
['dragenter','dragover'].forEach(ev => zone.addEventListener(ev, e => { e.preventDefault(); zone.classList.add('drag-over'); }));
['dragleave','drop'].forEach(ev => zone.addEventListener(ev, e => { e.preventDefault(); zone.classList.remove('drag-over'); }));
zone.addEventListener('drop', e => {
    const dt = e.dataTransfer;
    if (dt.files[0]) {
        document.getElementById('cf-attachment').files = dt.files;
        previewFile(document.getElementById('cf-attachment'));
    }
});

// ── Form submit ──
document.getElementById('contact-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    clearErrors();

    const name    = document.getElementById('cf-name').value.trim();
    const email   = document.getElementById('cf-email').value.trim();
    const phone   = document.getElementById('cf-phone').value.trim();
    const message = document.getElementById('cf-message').value.trim();
    let valid = true;

    if (name.length < 2)   { showError('err-name', 'cf-name', 'Vui lòng nhập họ tên.'); valid = false; }
    if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { showError('err-email','cf-email','Email không hợp lệ.'); valid = false; }
    if (!email && !phone)  { showError('err-email','cf-email','Nhập email hoặc SĐT để chúng tôi liên hệ lại.'); valid = false; }
    if (message.length < 10){ showError('err-message','cf-message','Nội dung cần ít nhất 10 ký tự.'); valid = false; }
    if (!valid) return;

    const btn = document.getElementById('cf-submit');
    btn.disabled = true;
    btn.innerHTML = '<span class="material-symbols-outlined" style="animation:spin .8s linear infinite">progress_activity</span> Đang gửi...';

    const fd = new FormData(this);
    try {
        const res  = await fetch('api/contact_submit.php', { method:'POST', body: fd });
        const data = await res.json();
        if (data.success) {
            document.getElementById('contact-form').style.display = 'none';
            document.getElementById('contact-success-msg').textContent = data.message;
            document.getElementById('contact-success').style.display = 'block';
        } else {
            document.getElementById('form-error').textContent = data.message;
            document.getElementById('form-error').style.display = 'block';
        }
    } catch (error) {
        console.error('Lỗi gửi liên hệ:', error);
        document.getElementById('form-error').textContent = 'Lỗi kết nối. Vui lòng thử lại.';
        document.getElementById('form-error').style.display = 'block';
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<span class="material-symbols-outlined">send</span> Gửi tin nhắn';
    }
});

function showError(errId, inputId, msg) {
    const err = document.getElementById(errId);
    err.textContent = msg; err.style.display = 'block';
    document.getElementById(inputId)?.classList.add('error-field');
}
function clearErrors() {
    document.querySelectorAll('.field-error').forEach(el => el.style.display='none');
    document.querySelectorAll('.error-field').forEach(el => el.classList.remove('error-field'));
    document.getElementById('form-error').style.display = 'none';
}
function resetContactForm() {
    document.getElementById('contact-form').reset();
    document.getElementById('contact-form').style.display = 'block';
    document.getElementById('contact-success').style.display = 'none';
    clearFile();
    document.querySelectorAll('.subject-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('cf-subject').value = '';
    document.getElementById('char-count').textContent = '0/1000';
}
</script>
<style>@keyframes spin{to{transform:rotate(360deg)}}</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
