import React, { useState } from 'react';
import { createRoot } from 'react-dom/client';
import { ArrowRight, Check, CheckCircle2, Eye, EyeOff, KeyRound, LockKeyhole, LogIn, Mail, Quote, ShieldCheck, Sparkles, UserRound } from 'lucide-react';
import './attendance-login.css';

const h = React.createElement;

function Field({ label, icon: Icon, children }) {
    return h('label', { className: 'al-field' }, [
        h('span', { className: 'al-label', key: 'label' }, [h(Icon, { size: 15, key: 'icon' }), label]),
        children,
    ]);
}

function LoginApp({ action, token, oldLogin, status, error, homeUrl, logoUrl }) {
    const [showPin, setShowPin] = useState(false);
    const [submitting, setSubmitting] = useState(false);
    const [toast, setToast] = useState(status ? { type: 'success', text: status } : error ? { type: 'error', text: error } : null);
    const [login, setLogin] = useState(oldLogin || '');

    const notify = (type, text) => {
        setToast({ type, text });
        window.setTimeout(() => setToast(null), 4200);
    };

    return h('main', { className: 'attendance-login' }, [
        h('div', { className: 'al-glow al-glow-one', key: 'g1' }),
        h('div', { className: 'al-glow al-glow-two', key: 'g2' }),
        h('section', { className: 'al-shell', key: 'shell' }, [
            h('section', { className: 'al-brand', key: 'brand' }, [
                h('div', { className: 'al-brand-top', key: 'top' }, [
                    h('div', { className: 'al-logo', key: 'logo' }, logoUrl ? h('img', { src: logoUrl, alt: 'Mitra Reka' }) : h(Check, { size: 21 })),
                    h('div', { key: 'name' }, [h('strong', { key: 's' }, 'Absensi'), h('span', { key: 'sp' }, 'Karyawan')]),
                ]),
                h('div', { className: 'al-intro', key: 'intro' }, [
                    h('span', { className: 'al-kicker', key: 'kicker' }, [h(Sparkles, { size: 14, key: 'i' }), 'Portal karyawan']),
                    h('h1', { key: 'h' }, ['Selamat datang', h('span', { key: 'wave' }, ' 👋')]),
                    h('h2', { key: 'h2' }, 'Sistem Absensi Karyawan'),
                    h('p', { key: 'p' }, 'Kelola kehadiran Anda dengan mudah, aman, dan terhubung dari mana saja.'),
                ]),
                h('div', { className: 'al-scene', key: 'scene', 'aria-hidden': 'true' }, [
                    h('div', { className: 'al-city', key: 'city' }), h('div', { className: 'al-desk', key: 'desk' }),
                    h('div', { className: 'al-person', key: 'person' }, [h('i', { key: 'head' }), h('b', { key: 'body' }), h('em', { key: 'arm' })]),
                    h('div', { className: 'al-laptop', key: 'laptop' }), h('div', { className: 'al-plant', key: 'plant' }),
                    h('div', { className: 'al-attendance-card al-in', key: 'in' }, [h('div', { className: 'al-mini-icon', key: 'i' }, h(LogIn, { size: 16 })), h('div', { key: 'c' }, [h('b', { key: 'b' }, 'Absen Masuk'), h('small', { key: 's' }, '08:00 WIB')]), h(CheckCircle2, { size: 15, key: 'check' })]),
                    h('div', { className: 'al-attendance-card al-out', key: 'out' }, [h('div', { className: 'al-mini-icon', key: 'i' }, h(KeyRound, { size: 16 })), h('div', { key: 'c' }, [h('b', { key: 'b' }, 'Absen Pulang'), h('small', { key: 's' }, '17:00 WIB')]), h(CheckCircle2, { size: 15, key: 'check' })]),
                ]),
                h('blockquote', { key: 'quote' }, [h(Quote, { size: 25, key: 'q' }), h('p', { key: 'p' }, 'Kedisiplinan adalah jembatan antara tujuan dan pencapaian.'), h('cite', { key: 'c' }, '— Jim Rohn')]),
            ]),
            h('section', { className: 'al-login-side', key: 'side' }, [
                h('div', { className: 'al-login-card', key: 'card' }, [
                    h('div', { className: 'al-login-icon', key: 'icon' }, h(LockKeyhole, { size: 28 })),
                    h('h2', { key: 'title' }, 'Masuk ke Akun'),
                    h('p', { className: 'al-login-subtitle', key: 'subtitle' }, 'Gunakan akun yang telah diberikan oleh admin perusahaan.'),
                    h('form', { action, method: 'POST', onSubmit: () => setSubmitting(true), key: 'form' }, [
                        h('input', { type: 'hidden', name: '_token', value: token, key: 'token' }),
                        h(Field, { label: 'Email / Username', icon: UserRound, key: 'login' }, h('div', { className: 'al-input-wrap' }, [h(UserRound, { size: 18, key: 'icon' }), h('input', { type: 'text', id: 'login', name: 'login', value: login, onChange: e => setLogin(e.target.value), placeholder: 'Masukkan email atau username', required: true, autoFocus: true, key: 'input' })])),
                        h(Field, { label: 'PIN', icon: LockKeyhole, key: 'pin' }, h('div', { className: 'al-input-wrap' }, [h(LockKeyhole, { size: 18, key: 'icon' }), h('input', { type: showPin ? 'text' : 'password', id: 'pin', name: 'pin', placeholder: 'Masukkan PIN Anda', required: true, key: 'input' }), h('button', { type: 'button', className: 'al-visibility', onClick: () => setShowPin(!showPin), 'aria-label': showPin ? 'Sembunyikan PIN' : 'Tampilkan PIN', key: 'button' }, showPin ? h(EyeOff, { size: 18 }) : h(Eye, { size: 18 }))])),
                        h('div', { className: 'al-form-options', key: 'options' }, [h('label', { className: 'al-check', key: 'remember' }, [h('input', { type: 'checkbox', key: 'input' }), h('span', { key: 'box' }), 'Ingat saya']), h('button', { type: 'button', onClick: () => notify('info', 'Silakan hubungi admin perusahaan untuk bantuan akun atau PIN.'), key: 'help' }, 'Lupa PIN?')]),
                        h('button', { className: 'al-submit', type: 'submit', disabled: submitting, key: 'submit' }, submitting ? [h('span', { className: 'al-spinner', key: 'spinner' }), 'Memverifikasi...'] : [h(LogIn, { size: 18, key: 'icon' }), 'Masuk']),
                    ]),
                    h('div', { className: 'al-security', key: 'security' }, [h(ShieldCheck, { size: 17, key: 'icon' }), h('span', { key: 'text' }, [h('b', { key: 'b' }, 'Aman dan terenkripsi'), 'Data Anda dilindungi bersama kami.'])]),
                    h('a', { href: homeUrl, className: 'al-back', key: 'back' }, [h(ArrowRight, { size: 15, key: 'i' }), 'Kembali ke Beranda']),
                ]),
            ]),
        ]),
        toast && h('div', { className: `al-toast ${toast.type}`, role: 'status', key: 'toast' }, [toast.type === 'error' ? h(Mail, { size: 18, key: 'i' }) : h(CheckCircle2, { size: 18, key: 'i' }), h('span', { key: 's' }, toast.text)]),
    ]);
}

const root = document.getElementById('attendance-login-root');
if (root) createRoot(root).render(h(LoginApp, { ...root.dataset }));
