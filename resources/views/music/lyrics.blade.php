@extends('layouts.music')

@section('title', 'VIBE//MUSIC - LYRICS.EXE')

@section('content')
<div class="flex flex-col h-[calc(100vh-185px)] min-h-[420px] gap-4 font-mono">

    {{-- FIXED LYRICS HEADER --}}
    <div id="lyricsHeader" class="flex-shrink-0 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4" style="border:1px solid #1c4020;background:#030603;">
        <div class="flex items-center gap-4 min-w-0">
            <img id="lyricsCover"
                 referrerpolicy="no-referrer"
                 src="{{ $cover ?: ($youtubeId ? 'https://i.ytimg.com/vi/' . $youtubeId . '/hqdefault.jpg' : 'data:image/svg+xml;utf8,' . rawurlencode('<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"120\" height=\"120\" viewBox=\"0 0 120 120\"><rect width=\"120\" height=\"120\" fill=\"#040804\"/><text x=\"50%\" y=\"54%\" dominant-baseline=\"middle\" text-anchor=\"middle\" fill=\"#00ff41\" font-family=\"monospace\" font-size=\"42\">♪</text></svg>')) }}"
                 alt="Cover"
                 class="w-16 h-16 object-cover flex-shrink-0" style="border:1px solid #1c4020;background:#040804;">
            <div class="min-w-0">
                <div class="text-[9px] tracking-widest mb-1" style="color:#1c4020;">
                    [LYRICS.EXE] REALTIME LYRICS VIEWER
                </div>
                <h1 id="lyricsTitle" class="text-base sm:text-lg font-bold truncate term-glow" style="color:#00ff41;">
                    {{ $title ?: 'BELUM ADA LAGU DIPUTAR' }}
                </h1>
                <p id="lyricsArtist" class="text-[11px] truncate" style="color:#2a6e30;">
                    {{ $artist ?: 'Pilih atau putar lagu untuk menampilkan lirik' }}
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2 flex-shrink-0 flex-wrap">
            <span id="lyricsSourceBadge" class="hidden text-[9px] px-2 py-1" style="border:1px solid #1c4020;color:#2a6e30;"></span>
            <div id="lyricsOffsetControls" class="hidden flex items-center gap-1">
                <button type="button" onclick="window.adjustLyricsOffset(-1000)" class="term-btn text-[10px] px-2 py-1.5" title="Mundurkan penanda lirik 1 detik">-1s</button>
                <button id="lyricsOffsetResetBtn" type="button" onclick="window.resetLyricsOffset()" class="term-btn text-[10px] px-2 py-1.5" title="Reset offset sinkronisasi">0s</button>
                <button type="button" onclick="window.adjustLyricsOffset(1000)" class="term-btn text-[10px] px-2 py-1.5" title="Majukan penanda lirik 1 detik">+1s</button>
            </div>
            <button id="autoScrollToggleBtn" type="button" onclick="window.toggleAutoScrollLyrics()" class="hidden term-btn text-[10px] px-3 py-1.5" title="Auto-Scroll Lirik">
                AUTO-SCROLL: ON
            </button>
            <button id="romajiToggleBtn" type="button" onclick="window.toggleRomajiLyrics()" class="hidden term-btn text-[10px] px-3 py-1.5" title="Tampilkan Lirik Romaji">
                ROMAJI: OFF
            </button>
            <button type="button" onclick="history.back()" class="term-btn text-[10px] px-3 py-1.5">
                &larr; KEMBALI
            </button>
        </div>
    </div>

    {{-- SCROLLABLE LYRICS BODY --}}
    <div id="lyricsContainer" class="flex-1 min-h-0 overflow-y-auto p-6" style="border:1px solid #1c4020;background:#040804;">
        <div id="lyricsStateEmpty" class="text-center py-12 space-y-2 {{ $youtubeId ? 'hidden' : '' }}">
            <div class="text-xs font-bold tracking-widest" style="color:#00b32c;">[STANDBY]</div>
            <p class="text-[11px]" style="color:#2a6e30;">
                Belum ada lagu yang sedang diputar. Putar lagu terlebih dahulu lalu klik ikon mic di bar pemutar.
            </p>
        </div>

        <div id="lyricsStateLoading" class="hidden text-center py-12 space-y-2">
            <div class="text-xs font-bold tracking-widest animate-pulse" style="color:#00ff41;">[LOADING]</div>
            <p class="text-[11px]" style="color:#2a6e30;">Mengambil lirik dari YouTube Music...</p>
        </div>

        <div id="lyricsStateUnavailable" class="hidden text-center py-12 space-y-2">
            <div class="text-xs font-bold tracking-widest" style="color:#2a6e30;">[NO LYRICS]</div>
            <p class="text-[11px]" style="color:#2a6e30;">Lirik tidak tersedia untuk lagu ini.</p>
        </div>

        <div id="lyricsPlainBody" class="hidden text-center text-sm sm:text-base leading-8 whitespace-pre-line select-text max-w-2xl mx-auto" style="color:#a8ffba;"></div>

        <div id="lyricsSyncedBody" class="hidden space-y-2.5 max-w-2xl mx-auto w-full text-center"></div>
    </div>

</div>

<script>
(function() {
    let syncedLines = [];
    let isEstimatedTiming = false;
    let syncInterval = null;
    let lastActiveIdx = -1;
    let syncOffsetMs = 0;
    let lineWeightThresholds = [];
    let activeYoutubeId = @json($youtubeId);
    let currentLyricsPayload = null;
    let isRomajiMode = localStorage.getItem('vibe_lyrics_romaji') === '1';
    let isAutoScroll = localStorage.getItem('vibe_lyrics_autoscroll') !== '0';

    function updateOffsetUI() {
        const btn = document.getElementById('lyricsOffsetResetBtn');
        if (!btn) return;
        const sec = (syncOffsetMs / 1000);
        btn.textContent = sec > 0 ? `+${sec}s` : `${sec}s`;
        if (syncOffsetMs !== 0) {
            btn.style.color = '#00ff41';
            btn.style.borderColor = '#00ff41';
        } else {
            btn.style.color = '';
            btn.style.borderColor = '';
        }
    }

    window.adjustLyricsOffset = function(deltaMs) {
        syncOffsetMs += deltaMs;
        lastActiveIdx = -1;
        updateOffsetUI();
    };

    window.resetLyricsOffset = function() {
        syncOffsetMs = 0;
        lastActiveIdx = -1;
        updateOffsetUI();
    };

    function updateRomajiButtonUI() {
        const btn = document.getElementById('romajiToggleBtn');
        if (!btn) return;
        if (isRomajiMode) {
            btn.textContent = 'ROMAJI: ON';
            btn.style.background = '#00ff41';
            btn.style.color = '#000';
            btn.style.borderColor = '#00ff41';
        } else {
            btn.textContent = 'ROMAJI: OFF';
            btn.style.background = '';
            btn.style.color = '';
            btn.style.borderColor = '';
        }
    }

    function updateAutoScrollButtonUI() {
        const btn = document.getElementById('autoScrollToggleBtn');
        if (!btn) return;
        if (isAutoScroll) {
            btn.textContent = 'AUTO-SCROLL: ON';
            btn.style.background = '#00ff41';
            btn.style.color = '#000';
            btn.style.borderColor = '#00ff41';
        } else {
            btn.textContent = 'AUTO-SCROLL: OFF';
            btn.style.background = '';
            btn.style.color = '';
            btn.style.borderColor = '';
        }
    }

    window.toggleAutoScrollLyrics = function() {
        isAutoScroll = !isAutoScroll;
        localStorage.setItem('vibe_lyrics_autoscroll', isAutoScroll ? '1' : '0');
        updateAutoScrollButtonUI();
    };

    function renderLyricsPayload() {
        if (!currentLyricsPayload || !currentLyricsPayload.available || !currentLyricsPayload.lyrics) {
            setViewState('lyricsStateUnavailable');
            return;
        }

        const data = currentLyricsPayload;
        const syncedBody = document.getElementById('lyricsSyncedBody');
        syncedBody.innerHTML = '';
        syncedLines = [];
        lastActiveIdx = -1;

        if (data.hasTimestamps && Array.isArray(data.lyrics)) {
            isEstimatedTiming = false;
            syncedLines = data.lyrics.map(line => ({
                text: (isRomajiMode && line.romaji) ? line.romaji : (line.text || '♪'),
                start_time: line.start_time,
                isBlank: false,
            }));
        } else {
            isEstimatedTiming = true;
            const rawText = (isRomajiMode && data.romaji) ? data.romaji : String(data.lyrics);
            const rawLines = rawText.split(/\r?\n/);
            syncedLines = rawLines.map(line => ({
                text: line.trim(),
                start_time: null,
                isBlank: line.trim() === '',
            }));
        }

        let playableOrder = 0;
        const playableLines = syncedLines.filter(l => !l.isBlank);
        const totalPlayable = playableLines.length;

        // Build character-weighted cumulative thresholds (0..1) for unsynced fallback
        lineWeightThresholds = [];
        let totalWeight = 0;
        playableLines.forEach(l => {
            totalWeight += Math.max(6, (l.text || '').length);
        });
        let runningWeight = 0;
        playableLines.forEach(l => {
            lineWeightThresholds.push(totalWeight > 0 ? (runningWeight / totalWeight) : 0);
            runningWeight += Math.max(6, (l.text || '').length);
        });

        syncedLines.forEach((line, idx) => {
            if (line.isBlank) {
                const spacer = document.createElement('div');
                spacer.className = 'h-3';
                syncedBody.appendChild(spacer);
                return;
            }

            const currentOrder = playableOrder++;
            const row = document.createElement('div');
            row.setAttribute('data-line-idx', idx);
            row.setAttribute('data-order', currentOrder);
            row.className = 'lyrics-line px-4 py-2 rounded cursor-pointer transition-all duration-300 flex items-center justify-center gap-2 text-sm sm:text-base';
            row.style.color = '#6fbf7b';
            row.style.border = '1px solid transparent';

            const marker = document.createElement('span');
            marker.className = 'lyrics-marker hidden text-xs font-bold flex-shrink-0';
            marker.style.color = '#00ff41';
            marker.textContent = '▶';

            const textSpan = document.createElement('span');
            textSpan.className = 'lyrics-text';
            textSpan.textContent = line.text;

            row.appendChild(marker);
            row.appendChild(textSpan);

            row.onclick = function() {
                const nativeAudio = document.getElementById('nativeAudioPlayer');
                if (!nativeAudio || !nativeAudio.src) return;

                if (!isEstimatedTiming && typeof line.start_time === 'number') {
                    nativeAudio.currentTime = Math.max(0, (line.start_time - syncOffsetMs) / 1000);
                } else if (isEstimatedTiming && nativeAudio.duration > 0 && totalPlayable > 0) {
                    const weightRatio = lineWeightThresholds[currentOrder] ?? (currentOrder / totalPlayable);
                    const ratio = 0.01 + weightRatio * 0.84;
                    nativeAudio.currentTime = Math.max(0, ratio * nativeAudio.duration - (syncOffsetMs / 1000));
                }
                if (nativeAudio.paused) nativeAudio.play();
            };

            syncedBody.appendChild(row);
        });

        setViewState('lyricsSyncedBody');
        startSyncHighlight();
    }

    window.toggleRomajiLyrics = function() {
        isRomajiMode = !isRomajiMode;
        localStorage.setItem('vibe_lyrics_romaji', isRomajiMode ? '1' : '0');
        updateRomajiButtonUI();
        renderLyricsPayload();
    };

    function setViewState(state) {
        const states = ['lyricsStateEmpty', 'lyricsStateLoading', 'lyricsStateUnavailable', 'lyricsPlainBody', 'lyricsSyncedBody'];
        states.forEach(id => {
            const el = document.getElementById(id);
            if (el) el.classList.add('hidden');
        });
        const activeEl = document.getElementById(state);
        if (activeEl) activeEl.classList.remove('hidden');
    }

    function stopSyncHighlight() {
        if (syncInterval) {
            clearInterval(syncInterval);
            syncInterval = null;
        }
    }

    function startSyncHighlight() {
        stopSyncHighlight();
        if (!syncedLines.length) return;

        syncInterval = setInterval(() => {
            const container = document.getElementById('lyricsSyncedBody');
            if (!container || container.classList.contains('hidden')) {
                stopSyncHighlight();
                return;
            }
            const nativeAudio = document.getElementById('nativeAudioPlayer');
            if (!nativeAudio || !nativeAudio.src) return;

            const lineEls = Array.from(container.querySelectorAll('[data-line-idx]'));
            if (!lineEls.length) return;

            let activeIdx = -1;
            const effectiveMs = Math.max(0, ((nativeAudio.currentTime || 0) * 1000) + syncOffsetMs);

            if (!isEstimatedTiming) {
                for (let i = 0; i < lineEls.length; i++) {
                    const lineIdx = parseInt(lineEls[i].getAttribute('data-line-idx'), 10);
                    const startMs = syncedLines[lineIdx]?.start_time ?? 0;
                    if (effectiveMs >= startMs) {
                        activeIdx = i;
                    } else {
                        break;
                    }
                }
            } else if (nativeAudio.duration > 0 && isFinite(nativeAudio.duration)) {
                const progress = (effectiveMs / 1000) / nativeAudio.duration;
                const adjusted = Math.max(0, Math.min(1, (progress - 0.01) / 0.84));
                activeIdx = 0;
                for (let i = 0; i < lineWeightThresholds.length; i++) {
                    if (adjusted >= lineWeightThresholds[i]) {
                        activeIdx = i;
                    } else {
                        break;
                    }
                }
            }

            if (activeIdx === lastActiveIdx) return;
            lastActiveIdx = activeIdx;

            lineEls.forEach((el, idx) => {
                const marker = el.querySelector('.lyrics-marker');
                if (idx === activeIdx) {
                    el.style.color = '#00ff41';
                    el.style.fontWeight = '700';
                    el.style.background = 'rgba(0, 255, 65, 0.08)';
                    el.style.border = '1px solid rgba(0, 255, 65, 0.4)';
                    el.style.boxShadow = '0 0 16px rgba(0, 255, 65, 0.18)';
                    el.style.textShadow = '0 0 10px rgba(0, 255, 65, 0.6)';
                    el.style.transform = 'scale(1.02)';
                    el.style.opacity = '1';
                    if (marker) marker.classList.remove('hidden');
                } else if (idx < activeIdx) {
                    el.style.color = '#2a6e30';
                    el.style.fontWeight = '400';
                    el.style.background = 'transparent';
                    el.style.border = '1px solid transparent';
                    el.style.boxShadow = 'none';
                    el.style.textShadow = 'none';
                    el.style.transform = 'scale(1)';
                    el.style.opacity = '0.7';
                    if (marker) marker.classList.add('hidden');
                } else {
                    el.style.color = '#6fbf7b';
                    el.style.fontWeight = '400';
                    el.style.background = 'transparent';
                    el.style.border = '1px solid transparent';
                    el.style.boxShadow = 'none';
                    el.style.textShadow = 'none';
                    el.style.transform = 'scale(1)';
                    el.style.opacity = '0.95';
                    if (marker) marker.classList.add('hidden');
                }
            });

            if (isAutoScroll && activeIdx >= 0 && lineEls[activeIdx]) {
                lineEls[activeIdx].scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }
        }, 100);
    }

    window.loadLyricsForSong = async function(song) {
        stopSyncHighlight();
        syncedLines = [];

        const titleEl = document.getElementById('lyricsTitle');
        const artistEl = document.getElementById('lyricsArtist');
        const coverEl = document.getElementById('lyricsCover');
        const sourceBadge = document.getElementById('lyricsSourceBadge');
        const romajiBtn = document.getElementById('romajiToggleBtn');
        const autoScrollBtn = document.getElementById('autoScrollToggleBtn');
        const offsetControls = document.getElementById('lyricsOffsetControls');
        currentLyricsPayload = null;
        syncOffsetMs = 0;
        updateOffsetUI();

        if (!song || !song.youtubeId) {
            if (titleEl) titleEl.textContent = 'BELUM ADA LAGU DIPUTAR';
            if (artistEl) artistEl.textContent = 'Pilih atau putar lagu untuk menampilkan lirik';
            if (sourceBadge) sourceBadge.classList.add('hidden');
            if (romajiBtn) romajiBtn.classList.add('hidden');
            if (autoScrollBtn) autoScrollBtn.classList.add('hidden');
            if (offsetControls) offsetControls.classList.add('hidden');
            setViewState('lyricsStateEmpty');
            return;
        }

        activeYoutubeId = song.youtubeId;
        if (titleEl) titleEl.textContent = song.title || 'Unknown Title';
        if (artistEl) artistEl.textContent = song.artist || 'Unknown Artist';
        if (coverEl) {
            const fallbackSvg = 'data:image/svg+xml;utf8,' + encodeURIComponent('<svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 120 120"><rect width="120" height="120" fill="#040804"/><text x="50%" y="54%" dominant-baseline="middle" text-anchor="middle" fill="#00ff41" font-family="monospace" font-size="42">♪</text></svg>');
            const ytThumb = `https://i.ytimg.com/vi/${encodeURIComponent(song.youtubeId)}/hqdefault.jpg`;
            let triedYt = false;
            coverEl.onerror = function() {
                if (!triedYt && coverEl.src !== ytThumb) {
                    triedYt = true;
                    coverEl.src = ytThumb;
                } else {
                    coverEl.onerror = null;
                    coverEl.src = fallbackSvg;
                }
            };
            coverEl.src = (song.coverUrl && song.coverUrl.trim() !== '') ? song.coverUrl : ytThumb;
        }
        if (sourceBadge) sourceBadge.classList.add('hidden');
        if (romajiBtn) romajiBtn.classList.add('hidden');
        if (autoScrollBtn) autoScrollBtn.classList.add('hidden');
        if (offsetControls) offsetControls.classList.add('hidden');

        setViewState('lyricsStateLoading');

        try {
            const nativeAudio = document.getElementById('nativeAudioPlayer');
            const dur = (nativeAudio && nativeAudio.duration && isFinite(nativeAudio.duration))
                ? Math.round(nativeAudio.duration)
                : 0;
            const qs = new URLSearchParams({
                title: song.title || '',
                artist: song.artist || '',
                duration: String(dur),
            }).toString();
            const res = await fetch(`/api/lyrics/${encodeURIComponent(song.youtubeId)}?${qs}`, {
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();

            if (!document.getElementById('lyricsContainer')) return;

            if (!data || !data.available || !data.lyrics) {
                setViewState('lyricsStateUnavailable');
                return;
            }

            currentLyricsPayload = data;

            if (data.source && sourceBadge) {
                sourceBadge.textContent = data.source;
                sourceBadge.classList.remove('hidden');
            }

            if (offsetControls) {
                offsetControls.classList.remove('hidden');
            }

            if (autoScrollBtn) {
                autoScrollBtn.classList.remove('hidden');
                updateAutoScrollButtonUI();
            }

            if (romajiBtn) {
                romajiBtn.classList.remove('hidden');
                updateRomajiButtonUI();
            }

            renderLyricsPayload();
        } catch (err) {
            setViewState('lyricsStateUnavailable');
        }
    };

    // Prefer live currentSongData from player engine, fallback to query params
    const liveSong = (typeof window.getCurrentSongData === 'function') ? window.getCurrentSongData() : null;
    if (liveSong && liveSong.youtubeId) {
        window.loadLyricsForSong(liveSong);
    } else if (activeYoutubeId) {
        window.loadLyricsForSong({
            youtubeId: activeYoutubeId,
            title: @json($title),
            artist: @json($artist),
            coverUrl: @json($cover)
        });
    } else {
        setViewState('lyricsStateEmpty');
    }
})();
</script>
@endsection
