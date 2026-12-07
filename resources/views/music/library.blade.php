@extends('layouts.music')

@section('title', 'VIBE//MUSIC - LIBRARY.DIR')

@section('content')
<div class="space-y-6 font-mono">

    {{-- HEADER --}}
    <div class="p-5" style="border:1px solid #1c4020;background:#030603;">
        <div class="text-[9px] tracking-widest mb-2" style="color:#1c4020;">[LIBRARY] PUSTAKA_MUSIK.DIR &mdash; USER DATA</div>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-lg font-bold tracking-widest term-glow" style="color:#00ff41;">&gt; PUSTAKA_MUSIK.DIR</h1>
                <p class="text-[10px] mt-1" style="color:#2a6e30;">$ Kelola lagu favorit, playlist, dan riwayat musik yang kamu dengarkan.</p>
            </div>
            <button onclick="openModal('createPlaylistModal')" class="term-btn text-[10px] px-4 py-2"
                    style="color:#000;background:#00b32c;border-color:#00b32c;">
                + BUAT PLAYLIST BARU
            </button>
        </div>
    </div>

    {{-- TABS --}}
    <div class="flex items-center gap-1" style="border-bottom:1px solid #1c4020;padding-bottom:8px;">
        <button onclick="switchTab('likedTab')" id="btn-likedTab" class="tab-btn term-btn text-[10px] px-4 py-2"
                style="color:#000;background:#00ff41;border-color:#00ff41;">
            LAGU DISUKAI
        </button>
        <button onclick="switchTab('playlistTab')" id="btn-playlistTab" class="tab-btn term-btn text-[10px] px-4 py-2">
            PLAYLIST SAYA
        </button>
        <button onclick="switchTab('historyTab')" id="btn-historyTab" class="tab-btn term-btn text-[10px] px-4 py-2">
            RIWAYAT
        </button>
    </div>

    {{-- TAB 1: LIKED SONGS --}}
    <div id="likedTab" class="tab-content space-y-3">
        <div class="flex items-center justify-between">
            <div class="text-[9px] tracking-widest" style="color:#1c4020;">-- LIKED_SONGS.INDEX --</div>
            <span id="likedCountBadge" class="text-[10px] font-mono" style="color:#2a6e30;">0 Lagu</span>
        </div>
        <div id="likedSongsContainer" class="space-y-2"></div>
    </div>

    {{-- TAB 2: PLAYLISTS --}}
    <div id="playlistTab" class="tab-content hidden space-y-3">
        <div class="flex items-center justify-between">
            <div class="text-[9px] tracking-widest" style="color:#1c4020;">-- PLAYLIST.DIR --</div>
            <button onclick="openModal('createPlaylistModal')" class="term-btn text-[9px] px-3">+ PLAYLIST BARU</button>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3" id="playlistContainer"></div>
    </div>

    {{-- TAB 3: HISTORY --}}
    <div id="historyTab" class="tab-content hidden space-y-3">
        <div class="flex items-center justify-between">
            <div class="text-[9px] tracking-widest" style="color:#1c4020;">-- PLAY_HISTORY.LOG --</div>
            <span class="text-[10px] font-mono" style="color:#2a6e30;">Hari ini</span>
        </div>
        <div id="historyContainer" class="space-y-2"></div>
    </div>

</div>

{{-- CREATE PLAYLIST MODAL --}}
<div id="createPlaylistModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" style="background:rgba(0,0,0,0.92);">
    <div class="term-modal w-full max-w-md">
        <div class="px-4 py-3 flex items-center justify-between" style="border-bottom:1px solid #1c4020;">
            <div class="text-[10px] font-mono tracking-widest" style="color:#00ff41;">BUAT PLAYLIST BARU</div>
            <button onclick="closeModal('createPlaylistModal')" class="term-btn text-[9px] px-2">X</button>
        </div>

        <form onsubmit="handleCreatePlaylist(event)" class="p-4 space-y-4">
            <div>
                <label class="block text-[9px] font-mono tracking-widest mb-1" style="color:#1c4020;">NAMA PLAYLIST:</label>
                <input type="text" id="playlistName" required placeholder="CONTOH: LAGU_MALAM_HARI"
                       class="term-input text-[11px] uppercase">
            </div>
            <div>
                <label class="block text-[9px] font-mono tracking-widest mb-1" style="color:#1c4020;">DESKRIPSI:</label>
                <textarea id="playlistDesc" placeholder="Deskripsi playlist..." rows="2"
                          class="term-input text-[11px]"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2" style="border-top:1px solid #1c4020;">
                <button type="button" onclick="closeModal('createPlaylistModal')" class="term-btn text-[9px] px-4">BATAL</button>
                <button type="submit" class="term-btn text-[9px] px-4"
                        style="color:#000;background:#00b32c;border-color:#00b32c;">BUAT PLAYLIST</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function switchTab(tabId) {
        document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.style.color = '';
            btn.style.background = '';
            btn.style.borderColor = '';
        });

        const activeEl = document.getElementById(tabId);
        if (activeEl) activeEl.classList.remove('hidden');
        const activeBtn = document.getElementById('btn-' + tabId);
        if (activeBtn) {
            activeBtn.style.color = '#000';
            activeBtn.style.background = '#00ff41';
            activeBtn.style.borderColor = '#00ff41';
        }
    }

    function openModal(id) {
        const el = document.getElementById(id);
        if (el) { el.classList.remove('hidden'); el.classList.add('flex'); }
    }

    function closeModal(id) {
        const el = document.getElementById(id);
        if (el) { el.classList.add('hidden'); el.classList.remove('flex'); }
    }

    // RENDER LIKED SONGS
    window.renderLikedSongs = function() {
        const container = document.getElementById('likedSongsContainer');
        const badge = document.getElementById('likedCountBadge');
        if (!container || !window.vibeLibrary) return;

        const liked = window.vibeLibrary.getLikedSongs();
        if (badge) badge.textContent = `${liked.length} Lagu`;

        if (liked.length === 0) {
            container.innerHTML = `
                <div style="border:1px solid #1c4020;background:#030603;padding:24px;text-align:center;">
                    <div style="font-size:24px;color:#2a6e30;margin-bottom:8px;">♥</div>
                    <h4 style="font-size:11px;font-weight:bold;color:#00ff41;font-family:monospace;">[EMPTY] Belum ada lagu yang disukai</h4>
                    <p style="font-size:10px;color:#2a6e30;font-family:monospace;margin-top:4px;">$ Putar lagu &amp; klik tombol ♥ pada player untuk menambahkan.</p>
                </div>
            `;
            return;
        }

        container.innerHTML = '';
        liked.forEach((song, idx) => {
            const card = document.createElement('div');
            card.style.cssText = 'border:1px solid #1c4020;background:#040804;padding:10px 12px;display:flex;align-items:center;justify-content:space-between;gap:12px;cursor:pointer;transition:all 0.15s;';
            card.onmouseover = function() { this.style.borderColor='#00b32c';this.style.background='#001a08'; };
            card.onmouseout = function() { this.style.borderColor='#1c4020';this.style.background='#040804'; };
            card.onclick = function() { playSong(song.title, song.artist, song.cover, song.ytid || ''); };

            const safeTitle = (song.title || '').replace(/"/g, '&quot;');
            const safeArtist = (song.artist || '').replace(/"/g, '&quot;');
            const safeCover = song.cover || 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=300';
            const safeDuration = song.duration || '03:30';

            card.innerHTML = `
                <div style="display:flex;align-items:center;gap:12px;min-width:0;flex:1;">
                    <img src="${safeCover}" onerror="this.src='https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=300'"
                         style="width:44px;height:44px;object-fit:cover;border:1px solid #1c4020;filter:sepia(30%) hue-rotate(80deg) saturate(70%) brightness(0.85);flex-shrink:0;">
                    <div style="min-width:0;flex:1;">
                        <h3 style="font-size:11px;font-weight:bold;color:#00ff41;font-family:monospace;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${safeTitle}</h3>
                        <p style="font-size:10px;color:#2a6e30;font-family:monospace;">${safeArtist}</p>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:8px;flex-shrink:0;">
                    <span style="font-size:9px;color:#1c4020;font-family:monospace;">${safeDuration}</span>
                    <button onclick="event.stopPropagation(); window.vibeLibrary.toggleLike(${JSON.stringify(song).replace(/"/g, '&quot;')});"
                            style="background:transparent;border:1px solid #1c4020;color:#ff4444;font-size:10px;padding:2px 6px;cursor:pointer;font-family:monospace;"
                            title="Hapus dari lagu disukai">♥ DEL</button>
                    <button style="background:#00ff41;border:none;padding:4px 8px;cursor:pointer;">
                        <svg style="width:12px;height:12px;" fill="#000" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </button>
                </div>
            `;
            container.appendChild(card);
        });
    };

    // RENDER PLAYLISTS
    window.renderPlaylists = function() {
        const container = document.getElementById('playlistContainer');
        if (!container || !window.vibeLibrary) return;

        const playlists = window.vibeLibrary.getPlaylists();
        if (playlists.length === 0) {
            container.innerHTML = `
                <div style="grid-column:span 3;border:1px solid #1c4020;background:#030603;padding:24px;text-align:center;">
                    <div style="font-size:24px;color:#2a6e30;margin-bottom:8px;">◈</div>
                    <h4 style="font-size:11px;font-weight:bold;color:#00ff41;font-family:monospace;">[EMPTY] Belum ada playlist</h4>
                    <p style="font-size:10px;color:#2a6e30;font-family:monospace;margin-top:4px;">$ Klik &ldquo;+ BUAT PLAYLIST BARU&rdquo; untuk mulai.</p>
                </div>
            `;
            return;
        }

        container.innerHTML = '';
        playlists.forEach(pl => {
            const songs = pl.songs || [];
            const countText = `${songs.length} lagu`;
            const card = document.createElement('div');
            card.style.cssText = 'border:1px solid #1c4020;background:#040804;padding:14px;cursor:pointer;transition:all 0.15s;display:flex;align-items:center;justify-content:space-between;gap:12px;';
            card.onmouseover = function() { this.style.borderColor='#00b32c';this.style.background='#001a08'; };
            card.onmouseout = function() { this.style.borderColor='#1c4020';this.style.background='#040804'; };
            card.onclick = function() {
                if (songs.length > 0) {
                    window.playlistQueue = songs.map(s => ({ title: s.title, artist: s.artist, coverUrl: s.cover, youtubeId: s.ytid }));
                    window.currentTrackIndex = 0;
                    const first = songs[0];
                    playSong(first.title, first.artist, first.cover, first.ytid);
                    showToast(`▶ Memutar playlist "${pl.name}" (${songs.length} lagu)`, '♪');
                } else {
                    showToast(`[INFO] Playlist "${pl.name}" masih kosong.`, '⚠️');
                }
            };

            card.innerHTML = `
                <div style="display:flex;align-items:center;gap:12px;min-width:0;flex:1;">
                    <div style="width:48px;height:48px;display:flex;align-items:center;justify-content:center;border:1px solid #1c4020;background:#001a08;font-size:20px;flex-shrink:0;">
                        ${pl.icon || '♪'}
                    </div>
                    <div style="min-width:0;flex:1;">
                        <h3 style="font-size:11px;font-weight:bold;color:#00ff41;font-family:monospace;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${pl.name}</h3>
                        <p style="font-size:10px;color:#2a6e30;font-family:monospace;">${countText} &bull; &gt; PUTAR</p>
                    </div>
                </div>
                <button onclick="event.stopPropagation(); if(confirm('Hapus playlist \\'${pl.name}\\'?')) { window.vibeLibrary.deletePlaylist('${pl.id || pl.name}'); }"
                        style="background:transparent;border:1px solid #6b1212;color:#6b1212;font-size:9px;padding:3px 7px;cursor:pointer;font-family:monospace;flex-shrink:0;"
                        onmouseover="this.style.color='#ff4444';this.style.borderColor='#ff4444';" onmouseout="this.style.color='#6b1212';this.style.borderColor='#6b1212';"
                        title="Hapus Playlist">DEL</button>
            `;
            container.appendChild(card);
        });
    };

    // RENDER HISTORY
    window.renderHistory = function() {
        const container = document.getElementById('historyContainer');
        if (!container || !window.vibeLibrary) return;

        const histories = window.vibeLibrary.getHistory();
        if (histories.length === 0) {
            container.innerHTML = `
                <div style="border:1px solid #1c4020;background:#030603;padding:24px;text-align:center;">
                    <p style="font-size:10px;color:#2a6e30;font-family:monospace;">[EMPTY] Belum ada riwayat musik yang diputar.</p>
                </div>
            `;
            return;
        }

        container.innerHTML = '';
        histories.forEach(hs => {
            const card = document.createElement('div');
            card.style.cssText = 'border:1px solid #1c4020;background:#040804;padding:10px 12px;display:flex;align-items:center;justify-content:space-between;cursor:pointer;transition:all 0.15s;';
            card.onmouseover = function() { this.style.borderColor='#00b32c';this.style.background='#001a08'; };
            card.onmouseout = function() { this.style.borderColor='#1c4020';this.style.background='#040804'; };
            card.onclick = function() { playSong(hs.title, hs.artist, hs.cover, hs.ytid || ''); };

            const safeTitle = (hs.title || '').replace(/"/g, '&quot;');
            const safeArtist = (hs.artist || '').replace(/"/g, '&quot;');
            const safeCover = hs.cover || 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=300';
            const safeTime = hs.time || 'Baru saja';

            card.innerHTML = `
                <div style="display:flex;align-items:center;gap:12px;min-width:0;">
                    <img src="${safeCover}" onerror="this.src='https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=300'"
                         style="width:40px;height:40px;object-fit:cover;border:1px solid #1c4020;filter:sepia(30%) hue-rotate(80deg) saturate(70%) brightness(0.85);">
                    <div style="min-width:0;">
                        <h4 style="font-size:11px;font-weight:bold;color:#00ff41;font-family:monospace;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:200px;">${safeTitle}</h4>
                        <p style="font-size:10px;color:#2a6e30;font-family:monospace;">${safeArtist}</p>
                    </div>
                </div>
                <span style="font-size:9px;color:#1c4020;font-family:monospace;flex-shrink:0;">${safeTime}</span>
            `;
            container.appendChild(card);
        });
    };

    function handleCreatePlaylist(e) {
        e.preventDefault();
        const input = document.getElementById('playlistName');
        const descInput = document.getElementById('playlistDesc');
        const name = input ? input.value.trim() : '';
        const desc = descInput ? descInput.value.trim() : '';

        if (!name || !window.vibeLibrary) return;

        window.vibeLibrary.createPlaylist(name, desc);
        if (input) input.value = '';
        if (descInput) descInput.value = '';
        closeModal('createPlaylistModal');
        switchTab('playlistTab');
    }

    window.removeEventListener('vibe:liked-changed', window.renderLikedSongs);
    window.addEventListener('vibe:liked-changed', window.renderLikedSongs);
    window.removeEventListener('vibe:playlists-changed', window.renderPlaylists);
    window.addEventListener('vibe:playlists-changed', window.renderPlaylists);
    window.removeEventListener('vibe:history-changed', window.renderHistory);
    window.addEventListener('vibe:history-changed', window.renderHistory);

    window.renderLikedSongs();
    window.renderPlaylists();
    window.renderHistory();
</script>
@endpush
@endsection
