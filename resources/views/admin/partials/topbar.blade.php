<header class="topbar">
    <div class="topbar-left">
        <button class="menu-trigger" id="sidebarOpen"><i class="fas fa-bars"></i></button>
        <div class="hidden md:flex flex-col">
            @php
                $adminName = $adminProfile->name ?? 'Admin';
                $firstName = explode(' ', trim($adminName))[0];
                $hour = date('H');
                if ($hour >= 5 && $hour < 12) {
                    $greeting = 'Selamat pagi';
                } elseif ($hour >= 12 && $hour < 15) {
                    $greeting = 'Selamat siang';
                } elseif ($hour >= 15 && $hour < 18) {
                    $greeting = 'Selamat sore';
                } else {
                    $greeting = 'Selamat malam';
                }
                
                $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                $dateStr = date('d') . ' ' . $months[date('n') - 1] . ' ' . date('Y');
            @endphp
            <h2 class="text-[15px] font-bold text-slate-900 leading-none mb-1">{{ $greeting }}, <span class="text-[#1599d3]">{{ $firstName }}</span></h2>
            <div class="text-[11px] font-medium text-slate-500 flex items-center gap-1.5">
                <i class="far fa-calendar-alt text-slate-400"></i> {{ $dateStr }}
            </div>
        </div>
    </div>

    <div class="topbar-actions flex items-center gap-3">
        @php
            $photoPath = $adminProfile->photo_path ?? null;
            $photoUrl = $photoPath ? asset('storage/' . $photoPath) . '?v=' . time() : null;
            $initials = strtoupper(substr($adminProfile->name ?? 'AD', 0, 2));
        @endphp

        <!-- Notifications -->
        <div class="relative flex items-center">
            <button id="notifBtn" onclick="document.getElementById('notifDropdownMenu').classList.toggle('hidden'); document.getElementById('profileDropdownMenu').classList.add('hidden'); event.stopPropagation();" class="relative text-slate-500 hover:text-[#1599d3] transition-colors p-2 mt-1">
                <i class="fas fa-bell text-[1.25rem] pointer-events-none"></i>
                @if (($unreadMessagesCount ?? 0) > 0)
                    <span id="notifBadge" class="absolute top-1 right-1 bg-red-500 text-white text-[9px] font-bold w-4 h-4 flex items-center justify-center rounded-full border-2 border-white shadow-sm leading-none pt-px pointer-events-none">{{ $unreadMessagesCount }}</span>
                @endif
            </button>
            
            <div id="notifDropdownMenu" class="hidden absolute right-0 top-[calc(100%+8px)] w-[380px] bg-white rounded-2xl shadow-[0_16px_48px_rgba(0,0,0,0.12)] border border-slate-100 z-[60] overflow-hidden" onclick="event.stopPropagation();">
                <!-- Header -->
                <div class="px-5 py-4 flex justify-between items-center border-b border-slate-100 bg-white">
                    <div class="flex items-center gap-2">
                        <h3 class="font-bold text-slate-800 text-[15px]">Notifikasi</h3>
                        @if (($unreadMessagesCount ?? 0) > 0)
                            <span class="bg-[#f1f5f9] text-[#475569] border border-[#e2e8f0] px-2 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wider">{{ $unreadMessagesCount }} BARU</span>
                        @endif
                    </div>
                    <button type="button" id="notifReadAll" class="text-[11px] font-bold text-[#1599d3] hover:text-[#0c62a2]">Tandai semua dibaca</button>
                </div>
                
                <!-- List -->
                <div id="notifList" class="max-h-[350px] overflow-y-auto bg-white">
                    @forelse($recentUnreadMessages ?? [] as $msg)
                        <a href="/admin/pesan-masuk/{{ $msg->id }}" class="flex items-start gap-4 p-4 hover:bg-slate-50 border-b border-slate-100 transition-colors relative group block">
                            <!-- Icon -->
                            <div class="w-10 h-10 rounded-full border border-slate-200 flex items-center justify-center shrink-0 mt-0.5 text-slate-600 bg-white group-hover:bg-blue-50 group-hover:text-blue-600 group-hover:border-blue-100 transition-colors">
                                <i class="fas fa-envelope text-sm"></i>
                            </div>
                            
                            <!-- Content -->
                            <div class="flex-1 min-w-0 pr-4">
                                <div class="flex justify-between items-baseline mb-1">
                                    <p class="text-[13px] font-bold text-slate-800 truncate pr-2">{{ $msg->subject }}</p>
                                    <p class="text-[10px] font-medium text-slate-400 shrink-0">{{ $msg->created_at->diffForHumans() }}</p>
                                </div>
                                <p class="text-[12px] font-medium text-slate-500 line-clamp-2 leading-relaxed">
                                    Pesan baru dari <strong class="text-slate-700">{{ $msg->name }}</strong>. Harap segera ditindaklanjuti.
                                </p>
                            </div>
                            
                            <!-- Unread Dot -->
                            <div class="absolute right-4 top-1/2 -translate-y-1/2 w-2 h-2 rounded-full bg-[#1599d3]"></div>
                        </a>
                    @empty
                        <div class="p-8 text-center flex flex-col items-center justify-center">
                            <div class="w-16 h-16 rounded-full bg-slate-50 flex items-center justify-center mb-3">
                                <i class="fas fa-bell-slash text-slate-300 text-2xl"></i>
                            </div>
                            <p class="text-sm font-bold text-slate-700">Belum ada notifikasi</p>
                            <p class="text-xs font-medium text-slate-400 mt-1">Notifikasi baru akan muncul di sini</p>
                        </div>
                    @endforelse
                </div>

                <!-- Footer -->
                <div class="p-3 border-t border-slate-100 bg-slate-50 text-center">
                    <a href="/admin/pesan-masuk" class="text-[12px] font-bold text-slate-700 hover:text-[#1599d3] flex items-center justify-center gap-1.5 transition-colors py-1">
                        Lihat Semua Notifikasi <i class="fas fa-chevron-right text-[10px]"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Profile Dropdown -->
        <div class="relative ml-2 flex items-center">
            <button onclick="document.getElementById('profileDropdownMenu').classList.toggle('hidden'); document.getElementById('notifDropdownMenu').classList.add('hidden'); event.stopPropagation();" class="flex items-center gap-3 bg-transparent hover:bg-slate-50 border border-transparent hover:border-slate-200 px-2.5 py-1.5 rounded-xl transition-all cursor-pointer">
                <div class="w-8 h-8 rounded-full overflow-hidden bg-[#1599d3] flex items-center justify-center text-white text-[11px] font-bold shrink-0 pointer-events-none">
                    @if ($photoUrl)
                        <img src="{{ $photoUrl }}" alt="{{ $firstName }}" class="w-full h-full object-cover">
                    @else
                        {{ $initials }}
                    @endif
                </div>
                <div class="hidden md:flex flex-col items-start text-left pointer-events-none">
                    <span class="text-[13px] font-bold text-slate-800 leading-none">{{ $firstName }}</span>
                    <span class="text-[10px] font-medium text-slate-500 mt-1 leading-none">Administrator</span>
                </div>
                <i class="fas fa-chevron-down text-slate-400 text-[10px] hidden md:block ml-1 pointer-events-none"></i>
            </button>
            
            <div id="profileDropdownMenu" class="hidden absolute right-0 top-[calc(100%+8px)] w-[220px] bg-white p-1.5 rounded-xl shadow-[0_16px_48px_rgba(0,0,0,0.12)] border border-slate-100 z-[60]" onclick="event.stopPropagation();">
                <div class="px-3 py-2.5 mb-1 flex items-center gap-3 border-b border-slate-100">
                    <div class="w-9 h-9 rounded-full overflow-hidden bg-gradient-to-br from-[#1599d3] to-[#0f7fb3] flex items-center justify-center text-white text-[12px] font-bold shrink-0">
                        @if ($photoUrl)
                            <img src="{{ $photoUrl }}" alt="{{ $firstName }}" class="w-full h-full object-cover">
                        @else
                            {{ $initials }}
                        @endif
                    </div>
                    <div>
                        <p class="text-[13px] font-bold text-slate-800 leading-tight">{{ $adminName }}</p>
                        <p class="text-[10px] font-medium text-slate-400 mt-0.5">Administrator</p>
                    </div>
                </div>
                
                <a href="/admin/profil" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-[13px] font-semibold text-slate-600 hover:bg-slate-50 hover:text-[#1599d3] transition-colors mt-1 block">
                    <div class="w-6 flex justify-center inline-block"><i class="far fa-user text-slate-400"></i></div> Profil Saya
                </a>
                
                <div class="h-px bg-slate-100 my-1 mx-2"></div>
                
                <form action="/admin/logout" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-[13px] font-semibold text-red-600 hover:bg-red-50 transition-colors text-left">
                        <div class="w-6 flex justify-center inline-block"><i class="fas fa-sign-out-alt opacity-70"></i></div> Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

<script>
    // Global click listener to close dropdowns when clicking outside
    document.addEventListener('click', function(event) {
        var notifDropdown = document.getElementById('notifDropdownMenu');
        var profileDropdown = document.getElementById('profileDropdownMenu');
        
        if (notifDropdown && !notifDropdown.classList.contains('hidden')) {
            notifDropdown.classList.add('hidden');
        }
        if (profileDropdown && !profileDropdown.classList.contains('hidden')) {
            profileDropdown.classList.add('hidden');
        }
    });

    (function () {
        const badge = document.getElementById('notifBadge');
        const list = document.getElementById('notifList');
        const readAll = document.getElementById('notifReadAll');
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
        let knownIds = new Set(JSON.parse(localStorage.getItem('mireka:notification-ids') || '[]'));
        let soundAllowed = localStorage.getItem('mireka:notification-audio-allowed') === '1';
        const escape = (value) => String(value || '').replace(/[&<>"']/g, char => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;', "'":'&#039;' }[char]));
        const ding = () => { try { const ctx = new (window.AudioContext || window.webkitAudioContext)(); const oscillator = ctx.createOscillator(); const gain = ctx.createGain(); oscillator.frequency.value = 880; gain.gain.setValueAtTime(.08, ctx.currentTime); gain.gain.exponentialRampToValueAtTime(.001, ctx.currentTime + .35); oscillator.connect(gain).connect(ctx.destination); oscillator.start(); oscillator.stop(ctx.currentTime + .35); } catch (_) {} };
        document.getElementById('notifBtn')?.addEventListener('click', () => { soundAllowed = true; localStorage.setItem('mireka:notification-audio-allowed', '1'); });
        const load = async () => {
            try {
                const response = await fetch('/admin/notifikasi', { headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
                if (!response.ok) return;
                const data = await response.json();
                const ids = data.notifications.map(n => n.id);
                if (soundAllowed && data.sound_enabled && ids.some(id => !knownIds.has(id))) ding();
                knownIds = new Set(ids); localStorage.setItem('mireka:notification-ids', JSON.stringify(ids));
                if (badge) { badge.textContent = data.unread_count > 99 ? '99+' : data.unread_count; badge.classList.toggle('hidden', !data.unread_count); }
                if (!list) return;
                list.innerHTML = data.notifications.length ? data.notifications.map(n => `<a href="${escape(n.url || '/admin')}" data-notification-id="${n.id}" class="flex items-start gap-3 p-4 hover:bg-slate-50 border-b border-slate-100"><span class="w-9 h-9 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center shrink-0"><i class="fas ${n.type === 'attendance' ? 'fa-clipboard-check' : n.type === 'admin' ? 'fa-user-shield' : 'fa-envelope'}"></i></span><span class="min-w-0 flex-1"><strong class="block text-[12px] text-slate-800">${escape(n.title)}</strong><span class="block mt-1 text-[11px] leading-4 text-slate-500">${escape(n.body)}</span><small class="block mt-1 text-[10px] text-slate-400">${escape(n.time)}</small></span>${n.read ? '' : '<i class="fas fa-circle text-[7px] text-[#1599d3]"></i>'}</a>`).join('') : '<div class="p-8 text-center text-sm font-semibold text-slate-400">Belum ada notifikasi</div>';
                list.querySelectorAll('[data-notification-id]').forEach(link => link.addEventListener('click', () => fetch(`/admin/notifikasi/${link.dataset.notificationId}/baca`, { method: 'PATCH', headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' } })));
            } catch (_) {}
        };
        readAll?.addEventListener('click', async () => { await fetch('/admin/notifikasi/baca-semua', { method: 'PATCH', headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' } }); load(); });
        load(); window.setInterval(load, 15000);
    })();
</script>
