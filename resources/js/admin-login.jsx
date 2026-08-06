import React, { useState } from 'react';
import { createRoot } from 'react-dom/client';
import { BarChart3, CheckCircle2, Eye, EyeOff, KeyRound, LayoutDashboard, LockKeyhole, LogIn, ShieldCheck, Sparkles, UserRound, UsersRound } from 'lucide-react';
import './admin-login.css';

const h = React.createElement;
function AdminLogin({ action, token, oldUsername, status, error, homeUrl, logoUrl }) {
    const [visible, setVisible] = useState(false);
    const [loading, setLoading] = useState(false);
    const [toast, setToast] = useState(status ? { error: false, text: status } : error ? { error: true, text: error } : null);
    const help = () => { setToast({ error: false, text: 'Untuk bantuan akses, silakan hubungi administrator utama.' }); setTimeout(() => setToast(null), 4200); };
    return h('main', { className: 'admin-login' }, [
        h('div', { className: 'adl-ambient', key: 'ambient' }),
        h('section', { className: 'adl-shell', key: 'shell' }, [
            h('section', { className: 'adl-brand', key: 'brand' }, [
                h('div', { className: 'adl-brand-row', key: 'row' }, [h('div', { className: 'adl-logo', key: 'logo' }, h('img', { src: logoUrl, alt: 'Mitra Reka' })), h('div', { key: 'name' }, [h('b', { key: 'b' }, 'Mitra Reka'), h('span', { key: 's' }, 'Administrator')])]),
                h('div', { className: 'adl-copy', key: 'copy' }, [h('span', { className: 'adl-chip', key: 'chip' }, [h(Sparkles, { size: 13, key: 'i' }), 'Secure management']), h('h1', { key: 'h1' }, ['Administrator ', h('em', { key: 'em' }, 'Panel')]), h('p', { key: 'p' }, 'Kelola sistem absensi, data karyawan, dan laporan perusahaan dalam satu ruang kerja yang aman.')] ),
                h('div', { className: 'adl-workspace', key: 'workspace', 'aria-hidden': 'true' }, [
                    h('div', { className: 'adl-monitor', key: 'monitor' }, [h('div', { className: 'adl-monitor-bar', key: 'bar' }), h('div', { className: 'adl-menu', key: 'menu' }), h('div', { className: 'adl-dashboard', key: 'dash' }, [h('div', { className: 'adl-metrics', key: 'metrics' }, [h('i', { key: 'a' }), h('i', { key: 'b' }), h('i', { key: 'c' })]), h('div', { className: 'adl-chart', key: 'chart' }), h('div', { className: 'adl-donut', key: 'donut' })])]),
                    h('div', { className: 'adl-monitor-foot', key: 'foot' }), h('div', { className: 'adl-desk', key: 'desk' }), h('div', { className: 'adl-chair', key: 'chair' }), h('div', { className: 'adl-cup', key: 'cup' }),
                ]),
                h('div', { className: 'adl-benefits', key: 'benefits' }, [[ShieldCheck, 'Aman', 'Data terlindungi'], [LayoutDashboard, 'Cepat', 'Akses real-time'], [BarChart3, 'Akurat', 'Laporan terukur']].map(([Icon, title, desc]) => h('div', { key: title }, [h('span', { key: 'icon' }, h(Icon, { size: 17 })), h('b', { key: 'title' }, title), h('small', { key: 'desc' }, desc)]))),
            ]),
            h('section', { className: 'adl-login-side', key: 'right' }, h('div', { className: 'adl-card' }, [
                h('div', { className: 'adl-card-icon', key: 'icon' }, h(ShieldCheck, { size: 29 })), h('h2', { key: 'h2' }, 'Login Administrator'), h('p', { key: 'sub', className: 'adl-subtitle' }, 'Masuk menggunakan akun administrator untuk mengelola sistem.'),
                h('form', { action, method: 'POST', onSubmit: () => setLoading(true), key: 'form' }, [
                    h('input', { type: 'hidden', name: '_token', value: token, key: 'token' }),
                    h('label', { className: 'adl-field', key: 'username' }, [h('span', { key: 'l' }, 'Username'), h('div', { className: 'adl-input' }, [h(UserRound, { size: 18, key: 'i' }), h('input', { name: 'username', defaultValue: oldUsername, autoComplete: 'username', placeholder: 'Masukkan username', required: true, autoFocus: true, key: 'input' })])]),
                    h('label', { className: 'adl-field', key: 'password' }, [h('span', { key: 'l' }, 'Password'), h('div', { className: 'adl-input' }, [h(LockKeyhole, { size: 18, key: 'i' }), h('input', { type: visible ? 'text' : 'password', name: 'password', autoComplete: 'current-password', placeholder: 'Masukkan password', required: true, key: 'input' }), h('button', { type: 'button', onClick: () => setVisible(!visible), 'aria-label': visible ? 'Sembunyikan password' : 'Tampilkan password', key: 'eye' }, visible ? h(EyeOff, { size: 18 }) : h(Eye, { size: 18 }))])]),
                    h('div', { className: 'adl-options', key: 'options' }, [h('label', { key: 'check' }, [h('input', { name: 'remember', type: 'checkbox', key: 'input' }), h('i', { key: 'i' }), 'Ingat saya']), h('button', { type: 'button', onClick: help, key: 'help' }, 'Butuh bantuan?')]),
                    h('button', { className: 'adl-submit', type: 'submit', disabled: loading, key: 'submit' }, loading ? [h('i', { className: 'adl-spinner', key: 'spin' }), 'Memverifikasi...'] : [h(LogIn, { size: 18, key: 'i' }), 'Masuk sebagai Admin']),
                ]),
                h('div', { className: 'adl-safe', key: 'safe' }, [h(ShieldCheck, { size: 16, key: 'i' }), h('span', { key: 's' }, [h('b', { key: 'b' }, 'Sistem aman dan terenkripsi'), 'Hanya administrator berwenang yang dapat mengakses.'])]),
                h('a', { className: 'adl-home', href: homeUrl, key: 'home' }, 'Kembali ke website Mitra Reka'),
            ])),
        ]),
        toast && h('div', { className: `adl-toast ${toast.error ? 'error' : ''}`, key: 'toast' }, [toast.error ? h(KeyRound, { size: 18, key: 'i' }) : h(CheckCircle2, { size: 18, key: 'i' }), toast.text]),
    ]);
}
const root = document.getElementById('admin-login-root');
if (root) createRoot(root).render(h(AdminLogin, { ...root.dataset }));
