/**
 * AMS Confirm Modal — custom popup pengganti window.confirm()
 */

window.amsToast = function({ message, type = 'success', duration = 3500 }) {
    const colors = {
        success: { bg: '#002b6a', icon: '✅', border: '#1a5276' },
        error:   { bg: '#dc2626', icon: '❌', border: '#b91c1c' },
        warning: { bg: '#d97706', icon: '⚠️', border: '#b45309' },
        info:    { bg: '#0284c7', icon: 'ℹ️', border: '#0369a1' },
    };
    const c = colors[type] || colors.success;
    let container = document.getElementById('ams-toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'ams-toast-container';
        container.style.cssText = 'position:fixed;top:20px;right:20px;z-index:99999;display:flex;flex-direction:column;gap:10px;';
        document.body.appendChild(container);
    }
    const toast = document.createElement('div');
    toast.style.cssText = `background:${c.bg};border-left:4px solid ${c.border};color:white;padding:14px 18px;border-radius:10px;box-shadow:0 8px 32px rgba(0,0,0,0.25);display:flex;align-items:center;gap:12px;min-width:280px;max-width:380px;font-family:inherit;font-size:14px;font-weight:500;animation:amsSlideIn .3s ease;opacity:1;transition:opacity .3s;`;
    toast.innerHTML = `<span style="font-size:18px">${c.icon}</span><span style="flex:1">${message}</span><button onclick="this.parentElement.remove()" style="background:rgba(255,255,255,0.2);border:none;color:white;width:22px;height:22px;border-radius:50%;cursor:pointer;font-size:14px;display:flex;align-items:center;justify-content:center;flex-shrink:0">×</button>`;
    container.appendChild(toast);
    setTimeout(() => { toast.style.opacity = '0'; setTimeout(() => toast.remove(), 300); }, duration);
};

window.amsConfirm = function({ title, message, type = 'danger', confirmText = 'Ya, Lanjutkan', cancelText = 'Batal', onConfirm }) {
    const icons = {
        danger:  { emoji: '🗑️', bg: '#fef2f2', ring: '#fca5a5', btn: '#dc2626', btnHover: '#b91c1c' },
        warning: { emoji: '⚠️', bg: '#fffbeb', ring: '#fcd34d', btn: '#d97706', btnHover: '#b45309' },
        info:    { emoji: 'ℹ️', bg: '#eff6ff', ring: '#93c5fd', btn: '#002b6a', btnHover: '#001f4f' },
        success: { emoji: '✅', bg: '#f0fdf4', ring: '#86efac', btn: '#16a34a', btnHover: '#15803d' },
        reset:   { emoji: '🔄', bg: '#f5f3ff', ring: '#c4b5fd', btn: '#7c3aed', btnHover: '#6d28d9' },
        password:{ emoji: '🔑', bg: '#eff6ff', ring: '#93c5fd', btn: '#002b6a', btnHover: '#001f4f' },
        lock:    { emoji: '🔒', bg: '#eff6ff', ring: '#93c5fd', btn: '#002b6a', btnHover: '#001f4f' },
        calc:    { emoji: '🧮', bg: '#eff6ff', ring: '#93c5fd', btn: '#002b6a', btnHover: '#001f4f' },
        close:   { emoji: '🚫', bg: '#fef2f2', ring: '#fca5a5', btn: '#dc2626', btnHover: '#b91c1c' },
    };
    const s = icons[type] || icons.danger;
    const overlay = document.createElement('div');
    overlay.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:99998;display:flex;align-items:center;justify-content:center;padding:20px;backdrop-filter:blur(2px);animation:amsFadeIn .2s ease;';
    overlay.innerHTML = `
        <div style="background:white;border-radius:20px;box-shadow:0 25px 60px rgba(0,0,0,0.3);width:100%;max-width:420px;overflow:hidden;animation:amsPopIn .25s ease;">
            <div style="background:${s.bg};padding:28px 28px 20px;text-align:center;border-bottom:1px solid ${s.ring}30;">
                <div style="width:64px;height:64px;border-radius:50%;background:white;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:0 0 0 6px ${s.ring}40;font-size:28px;">${s.emoji}</div>
                <h3 style="margin:0 0 8px;font-size:18px;font-weight:700;color:#111827;font-family:inherit;">${title}</h3>
                <p style="margin:0;font-size:14px;color:#6b7280;line-height:1.6;font-family:inherit;">${message}</p>
            </div>
            <div style="padding:20px 28px;display:flex;gap:12px;justify-content:flex-end;background:white;">
                <button id="ams-cancel-btn" style="padding:10px 22px;border-radius:10px;border:2px solid #e5e7eb;background:white;color:#374151;font-size:14px;font-weight:600;cursor:pointer;font-family:inherit;" onmouseover="this.style.background='#f9fafb'" onmouseout="this.style.background='white'">${cancelText}</button>
                <button id="ams-confirm-btn" style="padding:10px 22px;border-radius:10px;border:none;background:${s.btn};color:white;font-size:14px;font-weight:600;cursor:pointer;font-family:inherit;" onmouseover="this.style.background='${s.btnHover}'" onmouseout="this.style.background='${s.btn}'">${confirmText}</button>
            </div>
        </div>`;
    document.body.appendChild(overlay);
    document.body.style.overflow = 'hidden';
    const close = () => { overlay.style.animation = 'amsFadeOut .2s ease forwards'; setTimeout(() => { overlay.remove(); document.body.style.overflow = ''; }, 200); };
    overlay.querySelector('#ams-cancel-btn').onclick = close;
    overlay.querySelector('#ams-confirm-btn').onclick = () => { close(); if (onConfirm) onConfirm(); };
    overlay.addEventListener('click', e => { if (e.target === overlay) close(); });
    document.addEventListener('keydown', function esc(e) { if (e.key === 'Escape') { close(); document.removeEventListener('keydown', esc); } });
};

const style = document.createElement('style');
style.textContent = `
    @keyframes amsFadeIn  { from{opacity:0}to{opacity:1} }
    @keyframes amsFadeOut { from{opacity:1}to{opacity:0} }
    @keyframes amsPopIn   { from{opacity:0;transform:scale(.85) translateY(20px)}to{opacity:1;transform:scale(1) translateY(0)} }
    @keyframes amsSlideIn { from{opacity:0;transform:translateX(40px)}to{opacity:1;transform:translateX(0)} }
`;
document.head.appendChild(style);