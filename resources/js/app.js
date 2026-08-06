import './bootstrap';

const applyAdminTheme = (theme) => {
    document.body?.classList.toggle('admin-dark', theme === 'dark');

    document.querySelectorAll('[data-admin-theme-icon="sun"]').forEach((icon) => {
        icon.classList.toggle('hidden', theme === 'dark');
    });

    document.querySelectorAll('[data-admin-theme-icon="moon"]').forEach((icon) => {
        icon.classList.toggle('hidden', theme !== 'dark');
    });
};

const savedAdminTheme = window.localStorage.getItem('mireka:admin-theme') || 'light';
applyAdminTheme(savedAdminTheme);

document.querySelectorAll('[data-admin-theme-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const nextTheme = document.body.classList.contains('admin-dark') ? 'light' : 'dark';
        window.localStorage.setItem('mireka:admin-theme', nextTheme);
        applyAdminTheme(nextTheme);
    });
});

document.querySelectorAll('[data-mobile-nav-toggle]').forEach((button) => {
    const nav = document.querySelector('[data-mobile-nav]');

    if (!nav) {
        return;
    }

    const setOpen = (isOpen) => {
        nav.classList.toggle('hidden', !isOpen);
        button.setAttribute('aria-expanded', String(isOpen));
    };

    button.addEventListener('click', () => {
        setOpen(nav.classList.contains('hidden'));
    });

    nav.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setOpen(false));
    });
});

const adminNotificationButton = document.querySelector('#notifBtn');
const adminNotificationDropdown = document.querySelector('#notifDropdown');

if (adminNotificationButton && adminNotificationDropdown) {
    const inboxUrl = '/admin/pesan-masuk';
    const notificationsUrl = '/admin/notifikasi-pesan';
    const pageTitle = document.title;

    const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;',
    }[char]));

    const shortText = (value, maxLength = 82) => {
        const text = String(value || '').trim();

        if (text.length <= maxLength) {
            return text;
        }

        return `${text.slice(0, maxLength - 1)}...`;
    };

    const ensureNotificationDot = (count) => {
        let dot = adminNotificationButton.querySelector('.dot');

        if (count > 0 && !dot) {
            dot = document.createElement('span');
            dot.className = 'dot';
            adminNotificationButton.appendChild(dot);
        }

        if (count <= 0) {
            dot?.remove();
        }
    };

    const updateSidebarBadges = (count) => {
        document.querySelectorAll('.sidebar-nav a[href="/admin/pesan-masuk"]').forEach((link) => {
            let badge = link.querySelector('.badge-nav');

            if (count > 0 && !badge) {
                badge = document.createElement('span');
                badge.className = 'badge-nav';
                badge.textContent = String(count);
                link.appendChild(badge);
            } else if (badge) {
                badge.textContent = String(count);
                badge.hidden = count <= 0;
            }
        });
    };

    const renderNotificationDropdown = ({ unread_count: unreadCount = 0, messages = [] } = {}) => {
        const unreadLabel = unreadCount > 0
            ? `${unreadCount} pesan baru`
            : 'Tidak ada pesan baru';

        const messageItems = messages.length
            ? messages.map((message) => `
                <a href="${inboxUrl}" style="align-items:flex-start;gap:10px;">
                    <i class="fas fa-envelope" style="color:#1599d3;margin-top:3px;"></i>
                    <span style="display:block;min-width:0;">
                        <strong style="display:block;font-size:0.82rem;color:var(--text-primary);">${escapeHtml(message.name || 'Pengunjung')}</strong>
                        <span style="display:block;margin-top:2px;font-size:0.74rem;line-height:1.35;color:var(--text-secondary);">${escapeHtml(shortText(message.message || 'Pengunjung memulai chat dengan MIRA.'))}</span>
                        <span style="display:block;margin-top:4px;font-size:0.66rem;font-weight:800;color:var(--text-muted);">${escapeHtml(message.source || 'MIRA')} ${message.time ? `- ${escapeHtml(message.time)}` : ''}</span>
                    </span>
                </a>
            `).join('')
            : `<a href="${inboxUrl}"><i class="fas fa-check-circle" style="color:#1599d3;"></i> Semua pesan sudah dibaca</a>`;

        adminNotificationDropdown.innerHTML = `
            <div class="dropdown-header">Notifikasi</div>
            <a href="${inboxUrl}"><i class="fas fa-envelope" style="color:#1599d3;"></i> ${unreadLabel}</a>
            <div class="divider"></div>
            ${messageItems}
            <div class="divider"></div>
            <a href="${inboxUrl}"><i class="fas fa-inbox"></i> Lihat semua</a>
        `;
    };

    const applyNotificationState = (data) => {
        const count = Number(data?.unread_count || 0);

        ensureNotificationDot(count);
        updateSidebarBadges(count);
        renderNotificationDropdown(data);

        document.title = count > 0 ? `(${count}) ${pageTitle}` : pageTitle;
    };

    const loadAdminNotifications = async () => {
        try {
            const response = await fetch(notificationsUrl, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!response.ok) {
                return;
            }

            applyNotificationState(await response.json());
        } catch (error) {
            console.error(error);
        }
    };

    loadAdminNotifications();
    window.setInterval(loadAdminNotifications, 15000);
    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) {
            loadAdminNotifications();
        }
    });
}

const revealElements = document.querySelectorAll('.reveal');

if ('IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                revealObserver.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.14,
        rootMargin: '0px 0px -60px 0px',
    });

    revealElements.forEach((element) => revealObserver.observe(element));
} else {
    revealElements.forEach((element) => element.classList.add('is-visible'));
}

document.querySelectorAll('[data-slider]').forEach((slider) => {
    const images = [...slider.querySelectorAll('[data-slider-image]')];
    const copies = [...slider.querySelectorAll('[data-slider-copy]')];
    const dots = [...slider.querySelectorAll('[data-slider-dot]')];
    const nextButton = slider.querySelector('[data-slider-next]');
    const prevButton = slider.querySelector('[data-slider-prev]');
    let activeIndex = 0;
    let timer;

    const setSlide = (index) => {
        activeIndex = (index + images.length) % images.length;

        images.forEach((image, imageIndex) => {
            image.classList.toggle('is-active', imageIndex === activeIndex);
        });

        copies.forEach((copy, copyIndex) => {
            copy.classList.toggle('is-active', copyIndex === activeIndex);
        });

        dots.forEach((dot, dotIndex) => {
            dot.classList.toggle('is-active', dotIndex === activeIndex);
        });
    };

    const start = () => {
        window.clearInterval(timer);
        timer = window.setInterval(() => setSlide(activeIndex + 1), 4200);
    };

    nextButton?.addEventListener('click', () => {
        setSlide(activeIndex + 1);
        start();
    });

    prevButton?.addEventListener('click', () => {
        setSlide(activeIndex - 1);
        start();
    });

    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            setSlide(index);
            start();
        });
    });

    slider.addEventListener('mouseenter', () => window.clearInterval(timer));
    slider.addEventListener('mouseleave', start);

    start();
});

document.querySelectorAll('[data-chatbot-toggle]').forEach((toggle) => {
    const storageKey = 'mireka:mira-chat';
    const legacyStorageKey = 'mireka:siva-chat';
    const panel = document.querySelector('[data-chatbot-panel]');
    const intro = document.querySelector('[data-chatbot-intro]');
    const introOpenButton = document.querySelector('[data-chatbot-intro-open]');
    const introCloseButton = document.querySelector('[data-chatbot-intro-close]');
    const closeButton = document.querySelector('[data-chatbot-close]');
    const minimizeButton = document.querySelector('[data-chatbot-minimize]');
    const lead = document.querySelector('[data-chatbot-lead]');
    const leadForm = document.querySelector('[data-chatbot-lead-form]');
    const chat = document.querySelector('[data-chatbot-chat]');
    const form = document.querySelector('[data-chatbot-form]');
    const input = document.querySelector('[data-chatbot-input]');
    const nameInput = document.querySelector('[data-chatbot-name]');
    const emailInput = document.querySelector('[data-chatbot-email]');
    const companyInput = document.querySelector('[data-chatbot-company]');
    const phoneInput = document.querySelector('[data-chatbot-phone]');
    const messages = document.querySelector('[data-chatbot-messages]');
    const promptButtons = document.querySelectorAll('[data-chatbot-prompt]');
    const initialMessage = messages?.innerHTML || '';

    if (!panel || !lead || !leadForm || !chat || !form || !input || !messages) {
        return;
    }

    let chatState = {
        profile: null,
        history: [],
        contactMessageId: null,
        contactPhone: null,
    };
    let isTyping = false;
    const siteContact = window.mirekaContact || {};
    const contactPhone = siteContact.whatsapp_phone || '+62 821 1555 2333';
    const contactEmail = siteContact.email || 'mireka.infrastruktur@gmail.com';
    const contactAddress = siteContact.address || 'Jl. Saluyu Indah II No. 20, Derwati, Rancasari, Kota Bandung, Jawa Barat';

    const answers = {
        layanan: 'PT Mitra Reka Infrastruktur menyediakan layanan konsultansi teknik dan manajemen, bukan sekadar produk.\n\nCakupan utama layanan kami:\n\n1. Perencanaan umum dan studi kelayakan\n2. Perencanaan teknik dan rekayasa konstruksi\n3. Survey teknis, GIS, hidrografi, geologi, dan geofisika\n4. Dokumen lingkungan dan pengembangan wilayah\n5. Tata ruang, perkotaan, lansekap, dan pemanfaatan ruang\n6. Pengawasan teknik dan pendampingan konstruksi\n7. Penelitian, bantuan teknis, konsultansi manajemen, dan jasa khusus\n\nContoh yang sering ditanyakan:\n- Rekayasa bangunan gedung hunian/non-hunian\n- Rekayasa sumber daya air, irigasi, sanitasi, dan pengendalian banjir\n- Rekayasa transportasi seperti jalan, jembatan, dan dokumen tender\n- Survey teristris, fotogrametri, hidrografi/batimetri, GIS, dan kadastral\n- Studi kelayakan, studi makro, studi perencanaan umum, dan bantuan teknis\n\nKamu sedang butuh untuk bidang apa: bangunan, sumber daya air, transportasi, tata ruang, survey, lingkungan, atau studi kelayakan?',
        sektor: 'Bidang layanan Mitra Reka terbagi dalam dua kelompok besar:\n\nLayanan konstruksi:\n- Rekayasa konstruksi bangunan gedung hunian dan non-hunian\n- Rekayasa teknik sipil sumber daya air\n- Rekayasa teknik sipil transportasi\n- Rekayasa lainnya, termasuk air bersih, sanitasi, lingkungan permukiman, dan persampahan\n- Pengembangan pemanfaatan ruang, wilayah, perkotaan, lingkungan bangunan, dan lansekap\n\nLayanan non-konstruksi:\n- Pengembangan pertanian dan pedesaan\n- Transportasi\n- Telematika\n- Jasa survey\n- Studi penelitian dan bantuan teknis\n- Konsultansi manajemen\n- Jasa khusus seperti surveyor independen, sertifikasi, inspeksi teknik, dan teknologi informasi\n\nKalau mau cepat, sebutkan sektor dan kebutuhan dokumennya. Misalnya: survey topografi, DED jalan, studi kelayakan, dokumen lingkungan, atau pengawasan proyek.',
        legalitas: 'Legalitas PT Mitra Reka Infrastruktur:\n\n- NIB: 1502240032249\n- NPWP: 04.960.553.8-429.000\n- Akta pendirian: No. 18, 29 Januari 2024\n- Pengesahan Kemenkumham: AHU-0011128.AH.01.01 Tahun 2024\n- Terdaftar dalam asosiasi profesional seperti INKINDO dan KADIN\n- Memiliki SBU konstruksi dan bidang non-konstruksi sesuai layanan perusahaan\n\nUntuk kebutuhan tender atau administrasi proyek, tim kami bisa bantu arahkan dokumen legalitas yang diperlukan.',
        kontak: `Kamu bisa menghubungi tim PT Mitra Reka Infrastruktur melalui:\n\nWhatsApp/Telepon: ${contactPhone}\nEmail: ${contactEmail}\nAlamat: ${contactAddress}\n\nKalau mau cepat, klik tanda panah di kanan atas chat ini untuk langsung membuka WhatsApp admin. Kirim ringkasan kebutuhan: nama proyek, lokasi, jenis layanan, target output, dan tenggat waktu.`,
        biaya: `Untuk estimasi biaya, tim Mitra Reka biasanya perlu membaca beberapa data awal terlebih dulu:\n\n- Jenis layanan yang dibutuhkan\n- Lokasi pekerjaan\n- Luas/volume/ruang lingkup pekerjaan\n- Target output, misalnya laporan survey, DED, RAB, dokumen tender, kajian, atau laporan pengawasan\n- Tenggat waktu dan kebutuhan administrasi tender\n\nSetelah itu kami bisa bantu susun arahan ruang lingkup dan kebutuhan penawaran. Kirim ringkasan proyek ke WhatsApp ${contactPhone} agar tim bisa menindaklanjuti.`,
        tender: 'Untuk kebutuhan tender atau proposal, Mitra Reka dapat membantu menyiapkan dan meninjau dokumen teknis sesuai ruang lingkup pekerjaan.\n\nYang biasanya dibutuhkan:\n- KAK/TOR atau brief pekerjaan\n- Lokasi dan kondisi eksisting\n- Output yang diminta pemberi kerja\n- Jadwal pelaksanaan\n- Kebutuhan tenaga ahli dan peralatan\n- Format dokumen administrasi/teknis bila sudah ada\n\nJika Anda sedang menyiapkan tender, sebutkan jenis paket pekerjaannya agar MIRA bisa arahkan layanan yang paling relevan.',
        survey: 'Untuk pekerjaan survey, Mitra Reka mencakup beberapa layanan seperti:\n\n- Survey teristris/topografi\n- Penginderaan jauh/fotogrametri\n- Survey hidrografi/batimetri\n- Sistem informasi geografi/GIS\n- Kadastral\n- Survey geologi dan geofisika\n\nOutput dapat diarahkan menjadi peta, data ukur, laporan survey, basis perencanaan, atau bahan teknis untuk DED/studi. Kebutuhan paling awal biasanya lokasi, luas area, jenis survey, dan format output yang diminta.',
        perencanaan: 'Untuk perencanaan teknis dan DED, Mitra Reka dapat menangani pekerjaan seperti:\n\n- Rekayasa bangunan gedung hunian/non-hunian\n- Rekayasa sumber daya air, irigasi, sanitasi, drainase, dan pengendalian banjir\n- Rekayasa transportasi seperti jalan, jembatan, dan dokumen tender\n- Pengembangan wilayah, perkotaan, pemanfaatan ruang, lansekap, dan lingkungan bangunan\n\nOutput yang umum: konsep desain, gambar kerja, spesifikasi teknis, RAB, dokumen tender, rekomendasi teknis, dan pendampingan fase konstruksi.',
        lingkungan: 'Untuk bidang lingkungan, Mitra Reka dapat membantu kajian dan perencanaan terkait:\n\n- Dokumen lingkungan\n- Penyehatan lingkungan permukiman\n- Pengolahan air bersih\n- Sanitasi dan saluran air\n- Pengelolaan persampahan\n- Lansekap dan ruang terbuka hijau\n- Mitigasi/adaptasi bencana dalam perencanaan ruang\n\nAgar arahnya tepat, sebutkan jenis kegiatan, lokasi, luas area, dan output yang dibutuhkan.',
        pengawasan: 'Untuk pengawasan teknik, Mitra Reka dapat membantu pemantauan pelaksanaan pekerjaan agar sesuai desain, spesifikasi, mutu, waktu, dan administrasi proyek.\n\nLingkup yang bisa diarahkan:\n- Review dokumen teknis\n- Monitoring progres pekerjaan\n- Pengendalian mutu dan volume\n- Koordinasi lapangan\n- Laporan pengawasan\n- Rekomendasi teknis saat ada perubahan kondisi lapangan\n\nSebutkan jenis proyek dan tahap pekerjaan saat ini agar kami bisa arahkan kebutuhan pengawasannya.',
        company: 'PT Mitra Reka Infrastruktur adalah perusahaan konsultan mandiri yang bergerak di bidang perencanaan umum, studi kelayakan, perencanaan teknik, dokumen lingkungan, pengawasan teknik, penelitian, survey, dan pengembangan wilayah.\n\nProfil singkat:\n- Nama: PT Mitra Reka Infrastruktur\n- Brand: Mitra Reka\n- Tagline: Konsultan Teknik & Manajemen\n- Berdiri: 2024\n- Domisili: Bandung, Jawa Barat\n- Alamat: Jl. Saluyu Indah II No. 20, Derwati, Rancasari, Kota Bandung\n\nFokus kerja kami adalah membantu kebutuhan teknis dan administrasi proyek agar dokumen, desain, kajian, dan pelaksanaan lebih terukur.',
        manajemen: 'Struktur manajemen Mitra Reka di company profile mencakup:\n\n- Komisaris Utama: Ir. Satria Wiguna Raisa Putra, S.T\n\nUntuk detail struktur lengkap, dokumen profil perusahaan bisa menjadi rujukan utama. Kalau kebutuhan Anda untuk tender, biasanya informasi manajemen, legalitas, asosiasi, dan SBU perlu disiapkan bersama.',
        selain: 'Selain layanan yang sudah disebutkan, Mitra Reka juga memiliki cakupan non-konstruksi dan jasa khusus.\n\nContoh tambahan yang bisa dibantu:\n- Telematika, termasuk telekomunikasi, perangkat keras, konten, dan aplikasi/perangkat lunak\n- Konsultansi manajemen, termasuk pelatihan SDM dan konsultasi manajemen fungsional\n- Jasa khusus seperti teknologi informasi, penilai/appraisal, surveyor independen, sertifikasi, inspeksi teknik, dan kehumasan\n- Pengembangan pertanian dan pedesaan\n- Transportasi dan regulasi/usaha jasa angkutan\n\nKalau kamu punya kebutuhan yang belum masuk daftar, jelaskan konteks proyeknya. MIRA akan bantu cocokkan ke layanan Mitra Reka yang paling dekat.',
        greeting: 'Halo, senang bisa bantu. Saya MIRA, asisten PT Mitra Reka Infrastruktur.\n\nAnda bisa tanya soal layanan, bidang pekerjaan, legalitas, survey, DED/perencanaan, studi kelayakan, dokumen lingkungan, pengawasan teknik, proposal/tender, profil perusahaan, atau kontak tim.',
        default: `Saya belum menemukan kategori yang sangat spesifik dari pertanyaan itu, tapi saya tetap bisa bantu arahkan.\n\nMitra Reka adalah konsultan teknik dan manajemen untuk perencanaan umum, studi kelayakan, perencanaan teknik, dokumen lingkungan, pengawasan teknik, penelitian, survey, dan pengembangan wilayah.\n\nAgar jawabannya lebih tepat, coba tambahkan salah satu info ini:\n- Jenis proyeknya apa\n- Lokasinya di mana\n- Butuh output apa, misalnya survey, DED, RAB, dokumen lingkungan, studi, atau pengawasan\n- Apakah untuk tender, perizinan, pelaksanaan, atau kajian awal\n\nKalau ingin cepat, hubungi WhatsApp ${contactPhone}.`,
    };

    const loadState = () => {
        try {
            const savedState = JSON.parse(window.localStorage.getItem(storageKey) || window.localStorage.getItem(legacyStorageKey) || '{}');

            if (savedState && typeof savedState === 'object') {
                const hasCurrentContactPhone = savedState.contactPhone === contactPhone;

                chatState = {
                    profile: savedState.profile || null,
                    contactMessageId: savedState.contactMessageId || null,
                    contactPhone,
                    history: hasCurrentContactPhone && Array.isArray(savedState.history)
                        ? savedState.history.map((message) => ({
                            ...message,
                            text: String(message.text || '').replaceAll('SIVA', 'MIRA'),
                        }))
                        : [],
                };
            }
        } catch {
            chatState = { profile: null, history: [], contactMessageId: null, contactPhone };
        }
    };

    const saveState = () => {
        chatState.contactPhone = contactPhone;
        window.localStorage.setItem(storageKey, JSON.stringify(chatState));
    };

    const getCsrfToken = () => document.querySelector('meta[name="csrf-token"]')?.content || '';

    const saveContactMessage = async (message = '') => {
        if (!chatState.profile) {
            return;
        }

        const response = await fetch('/pesan-masuk', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken(),
            },
            body: JSON.stringify({
                ...chatState.profile,
                message,
            }),
        });

        if (!response.ok) {
            throw new Error('Gagal menyimpan pesan.');
        }

        const data = await response.json();
        chatState.contactMessageId = data.id;
        saveState();
    };

    const updateContactMessage = async (message) => {
        if (!chatState.contactMessageId) {
            await saveContactMessage(message);
            return;
        }

        const response = await fetch(`/pesan-masuk/${chatState.contactMessageId}`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken(),
            },
            body: JSON.stringify({ message }),
        });

        if (!response.ok) {
            throw new Error('Gagal memperbarui pesan.');
        }
    };

    const addMessage = (text, type = 'bot', shouldSave = true) => {
        const message = document.createElement('div');
        message.className = `mira-message ${type === 'user' ? 'mira-user' : 'mira-ai'}`;
        if (type !== 'user') {
            const avatar = document.createElement('img');
            avatar.src = 'https://images.pexels.com/photos/774909/pexels-photo-774909.jpeg?auto=compress&cs=tinysrgb&w=80&h=80&fit=crop';
            avatar.alt = 'Mira IA';
            message.appendChild(avatar);
        }
        const content = document.createElement('div');
        const bubble = document.createElement('div');
        bubble.className = 'mira-bubble';
        bubble.textContent = text;
        const timestamp = document.createElement('time');
        timestamp.textContent = 'Baru saja';
        content.append(bubble, timestamp);
        message.appendChild(content);
        messages.appendChild(message);
        messages.scrollTo({ top: messages.scrollHeight, behavior: 'smooth' });

        if (shouldSave) {
            chatState.history.push({ text, type });
            chatState.history = chatState.history.slice(-30);
            saveState();
        }
    };

    const addTypingMessage = () => {
        const typing = document.createElement('div');
        typing.className = 'mira-message mira-ai mira-typing';
        typing.dataset.chatbotTyping = 'true';
        typing.innerHTML = '<img src="https://images.pexels.com/photos/774909/pexels-photo-774909.jpeg?auto=compress&cs=tinysrgb&w=80&h=80&fit=crop" alt="Mira IA"><div><div class="mira-bubble"><span></span><span></span><span></span></div><time>Mira sedang mengetik</time></div>';
        messages.appendChild(typing);
        messages.scrollTo({ top: messages.scrollHeight, behavior: 'smooth' });

        return typing;
    };

    const isAdminRequest = (question) => /\b(konsultasi|konsultasikan|penawaran|kerja sama|kerjasama|hubungi saya|bertanya lebih lanjut|hubungi admin)\b/i.test(question);

    const addAdminContactActions = () => {
        if (messages.querySelector('[data-mira-admin-actions]')) return;

        const actions = document.createElement('div');
        actions.dataset.miraAdminActions = 'true';
        actions.className = 'mira-admin-actions';
        const whatsappUrl = siteContact.whatsapp_url || `https://wa.me/${String(contactPhone).replace(/\D/g, '')}`;
        actions.innerHTML = `<a href="${whatsappUrl}" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i> Hubungi Admin via WhatsApp</a><a href="mailto:${contactEmail}"><i class="fas fa-envelope"></i> Kirim Email</a>`;
        messages.appendChild(actions);
        messages.scrollTo({ top: messages.scrollHeight, behavior: 'smooth' });
    };

    const respondWithDelay = (answer, question = '') => {
        isTyping = true;
        input.disabled = true;
        const typingBubble = addTypingMessage();

        window.setTimeout(() => {
            typingBubble.remove();
            addMessage(answer);
            if (isAdminRequest(question)) addAdminContactActions();
            input.disabled = false;
            isTyping = false;
            input.focus();
        }, 5000);
    };

    const getAnswer = (question) => {
        const normalized = question.toLowerCase();

        if (isAdminRequest(question)) {
            return 'Baik, permintaan Anda membutuhkan bantuan dari tim kami. Silakan hubungi admin melalui WhatsApp atau Email.';
        }

        if (normalized.includes('halo') || normalized.includes('hai') || normalized.includes('pagi') || normalized.includes('siang') || normalized.includes('sore')) {
            return answers.greeting;
        }

        if (normalized.includes('selain') || normalized.includes('lainnya') || normalized.includes('lain lagi')) {
            return answers.selain;
        }

        if (normalized.includes('profil') || normalized.includes('company') || normalized.includes('perusahaan') || normalized.includes('tentang') || normalized.includes('berdiri') || normalized.includes('alamat')) {
            return answers.company;
        }

        if (normalized.includes('manajemen') || normalized.includes('komisaris') || normalized.includes('direktur') || normalized.includes('struktur')) {
            return answers.manajemen;
        }

        if (normalized.includes('biaya') || normalized.includes('harga') || normalized.includes('budget') || normalized.includes('penawaran')) {
            return answers.biaya;
        }

        if (normalized.includes('tender') || normalized.includes('proposal') || normalized.includes('kak') || normalized.includes('tor')) {
            return answers.tender;
        }

        if (normalized.includes('survey') || normalized.includes('survei') || normalized.includes('topografi') || normalized.includes('gis') || normalized.includes('batimetri') || normalized.includes('hidrografi')) {
            return answers.survey;
        }

        if (normalized.includes('ded') || normalized.includes('desain') || normalized.includes('perencanaan') || normalized.includes('rab') || normalized.includes('gambar kerja') || normalized.includes('jalan') || normalized.includes('jembatan') || normalized.includes('gedung')) {
            return answers.perencanaan;
        }

        if (normalized.includes('lingkungan') || normalized.includes('amdal') || normalized.includes('ukl') || normalized.includes('upl') || normalized.includes('sanitasi') || normalized.includes('persampahan') || normalized.includes('air bersih')) {
            return answers.lingkungan;
        }

        if (normalized.includes('pengawasan') || normalized.includes('supervisi') || normalized.includes('monitoring') || normalized.includes('mutu')) {
            return answers.pengawasan;
        }

        if (normalized.includes('layanan') || normalized.includes('service') || normalized.includes('jasa')) {
            return answers.layanan;
        }

        if (normalized.includes('bidang') || normalized.includes('sektor')) {
            return answers.sektor;
        }

        if (normalized.includes('produk') || normalized.includes('apa saja') || normalized.includes('unggulan')) {
            return answers.layanan;
        }

        if (normalized.includes('legal') || normalized.includes('nib') || normalized.includes('sbu') || normalized.includes('npwp')) {
            return answers.legalitas;
        }

        if (normalized.includes('kontak') || normalized.includes('telp') || normalized.includes('email') || normalized.includes('hubungi')) {
            return answers.kontak;
        }

        return answers.default;
    };

    const openLead = () => {
        panel.classList.remove('hidden');
        intro?.classList.add('hidden');
        lead.classList.remove('hidden');
        chat.classList.add('hidden');
        toggle.setAttribute('aria-expanded', 'true');
        window.setTimeout(() => nameInput?.focus(), 40);
    };

    const openChat = () => {
        panel.classList.remove('hidden');
        intro?.classList.add('hidden');
        lead.classList.add('hidden');
        chat.classList.remove('hidden');
        toggle.setAttribute('aria-expanded', 'true');
        window.setTimeout(() => input.focus(), 40);
    };

    const closePanel = () => {
        panel.classList.add('hidden');
        toggle.setAttribute('aria-expanded', 'false');
    };

    const restoreHistory = () => {
        if (!chatState.history.length) {
            return;
        }

        messages.innerHTML = initialMessage;
        chatState.history.forEach((message) => {
            addMessage(message.text, message.type, false);
        });
    };

    loadState();
    restoreHistory();

    toggle.addEventListener('click', () => {
        if (panel.classList.contains('hidden')) {
            if (chatState.profile) {
                openChat();
            } else {
                openLead();
            }
        } else {
            closePanel();
        }
    });

    closeButton?.addEventListener('click', closePanel);
    minimizeButton?.addEventListener('click', closePanel);
    introOpenButton?.addEventListener('click', () => {
        if (chatState.profile) {
            openChat();
        } else {
            openLead();
        }
    });
    introCloseButton?.addEventListener('click', () => intro?.classList.add('hidden'));

    promptButtons.forEach((button) => {
        button.addEventListener('click', () => {
            if (isTyping) {
                return;
            }

            const prompt = button.dataset.chatbotPrompt || '';
            addMessage(button.textContent.trim(), 'user');
            openChat();
            respondWithDelay(answers[prompt] || answers.default, button.textContent.trim());
        });
    });

    leadForm.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (!leadForm.reportValidity()) {
            return;
        }

        chatState.profile = {
            name: nameInput?.value.trim() || '',
            email: emailInput?.value.trim() || '',
            company: companyInput?.value.trim() || '',
            phone: phoneInput?.value.trim() || '',
        };

        saveState();

        try {
            await saveContactMessage('Pengunjung memulai chat dengan MIRA.');
        } catch (error) {
            console.error(error);
        }

        openChat();
    });

    form.addEventListener('submit', (event) => {
        event.preventDefault();

        if (isTyping) {
            return;
        }

        const question = input.value.trim();

        if (!question) {
            return;
        }

        addMessage(question, 'user');
        input.value = '';
        updateContactMessage(question).catch((error) => console.error(error));
        respondWithDelay(getAnswer(question), question);
    });
});
