@extends('layouts.music')

@section('title', 'VIBE//MUSIC - HOME TERMINAL')

@section('content')
<div class="space-y-8 font-mono">

    {{-- HERO BANNER --}}
    <div class="relative overflow-hidden p-6" style="border:1px solid #1c4020;background:#030603;">
        <div class="absolute inset-0 opacity-5" style="background:repeating-linear-gradient(0deg,transparent,transparent 2px,#00ff41 2px,#00ff41 4px);"></div>
        <div class="relative z-10">
            <div class="text-[9px] font-mono mb-3 tracking-widest" style="color:#1c4020;">
                [BOOT] VIBE//MUSIC AUDIO TERMINAL v1.0.0 &mdash; SYSTEM READY
            </div>
            <h1 class="text-2xl font-bold tracking-widest mb-2 term-glow cursor-blink" style="color:#00ff41;">
                DENGARKAN MUSIK &amp; NIKMATI ROOM BERSAMA_
            </h1>
            <p class="text-sm mb-5" style="color:#2a6e30;">
                &gt; Temukan ribuan lagu rekomendasi, buat playlist favoritmu, atau buat listening room bareng teman secara realtime.
            </p>
            <div class="flex items-center gap-3">
                <a href="{{ route('music.search') }}" class="term-btn px-5 py-2 text-[11px]"
                   style="color:#000;background:#00ff41;border-color:#00ff41;box-shadow:0 0 12px rgba(0,255,65,0.4);">
                    &gt; CARI_LAGU.EXE
                </a>
                <a href="{{ route('music.rooms') }}" class="term-btn px-5 py-2 text-[11px]">
                    &gt; MASUK_ROOM.SH
                </a>
            </div>
        </div>
    </div>

    {{-- TERUSLAH MENDENGARKAN --}}
    <section>
        <div class="flex items-center justify-between mb-3">
            <div class="text-[9px] tracking-widest" style="color:#1c4020;">-- CONTINUE_LISTENING --</div>
            <a href="{{ route('music.library') }}" class="text-[10px] font-mono" style="color:#2a6e30;">&gt; LIHAT SEMUA</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            @php
                $continueListening = [
                    ['title' => '夜に駆ける (Racing Into The Night)', 'artist' => 'YOASOBI', 'cover' => 'https://yt3.googleusercontent.com/-smFMOtNB5Zu8EINwbq_FQUXbBp2mguY2-w0MLxcVU0-osix9gV6IF3IuIBkeWlhck8RBQ9shgKCfDw=w120-h120-l90-rj', 'duration' => '04:22', 'ytid' => 'by4SYYWlhEs'],
                    ['title' => 'アイドル (Idol)', 'artist' => 'YOASOBI', 'cover' => 'https://yt3.googleusercontent.com/AjWNrfzz6BqjRL5diZ-bPxFqGOsNk20xS6jcqoQWpNGWdch404mDWKVBkl4s9n74aLjXJWgldqm3Dc8=w120-h120-l90-rj', 'duration' => '03:34', 'ytid' => 'ZRtdQ81jPUQ'],
                    ['title' => '怪物 (Monster)', 'artist' => 'YOASOBI', 'cover' => 'https://yt3.googleusercontent.com/CS9aE9fPqjKPhj2VBlDPhTq15nZquoSIiT9W9AKBwnr_kkSKnTTYnHky1HmMLgtIfHzudKSlfqYU88wi=w120-h120-l90-rj', 'duration' => '03:26', 'ytid' => 'dy90tA3TT1c'],
                ];
            @endphp
            @foreach($continueListening as $item)
            <div onclick="playSong('{{ addslashes($item['title']) }}', '{{ addslashes($item['artist']) }}', '{{ $item['cover'] }}', '{{ $item['ytid'] ?? '' }}')"
                 class="group term-box flex items-center gap-3 p-3 cursor-pointer transition-all duration-200"
                 style="border-color:#1c4020;" onmouseover="this.style.borderColor='#00b32c';this.style.background='#001a08';" onmouseout="this.style.borderColor='#1c4020';this.style.background='#040804';">
                <img src="{{ $item['cover'] }}" alt="{{ $item['title'] }}" class="w-12 h-12 flex-shrink-0 term-cover" style="border:1px solid #1c4020;">
                <div class="flex-1 min-w-0">
                    <h3 class="text-[11px] font-bold truncate" style="color:#00ff41;">{{ $item['title'] }}</h3>
                    <p class="text-[10px] truncate" style="color:#2a6e30;">{{ $item['artist'] }}</p>
                </div>
                <span class="text-[10px] font-mono" style="color:#1c4020;">{{ $item['duration'] }}</span>
                <div class="w-6 h-6 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity" style="background:#00ff41;">
                    <svg class="w-3 h-3" fill="#000" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    {{-- PERSONALIZED FOLLOWED ARTISTS SECTION --}}
    <section id="followedArtistsSection" class="hidden space-y-3">
        <div class="flex items-center justify-between">
            <div class="text-[9px] tracking-widest" style="color:#1c4020;">-- ARTIST_FOLLOW.ALGO --</div>
            <span id="followedCountBadge" class="text-[10px] font-mono" style="color:#2a6e30;">0 Artis Di-follow</span>
        </div>
        <div id="followedArtistsCards" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3"></div>
    </section>

    {{-- REKOMENDASI LAGU --}}
    <section>
        <div class="flex items-center justify-between mb-3">
            <div class="text-[9px] tracking-widest" style="color:#1c4020;">-- REKOMENDASI_SPESIAL.DB --</div>
            <a href="{{ route('music.search') }}" class="text-[10px] font-mono" style="color:#2a6e30;">&gt; JELAJAHI</a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3">
            @if(count($recommendations) > 0)
                @foreach($recommendations as $rec)
                @php
                    $recTitle = $rec['title'] ?? 'Lagu';
                    $recArtist = is_string($rec['artist'] ?? null)
                        ? $rec['artist']
                        : (isset($rec['artists'][0]['name']) ? $rec['artists'][0]['name'] : 'Artis');
                    $recCover = is_string($rec['thumbnail'] ?? null) && !empty($rec['thumbnail'])
                        ? $rec['thumbnail']
                        : (isset($rec['thumbnails'][0]['url']) ? $rec['thumbnails'][0]['url'] : 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=300');
                    $recYtId = $rec['youtube_id'] ?? ($rec['videoId'] ?? '');
                @endphp
                <div onclick="playSong('{{ addslashes($recTitle) }}', '{{ addslashes($recArtist) }}', '{{ $recCover }}', '{{ $recYtId }}')"
                     class="group term-box cursor-pointer transition-all duration-200 p-2"
                     onmouseover="this.style.borderColor='#00b32c';this.style.background='#001a08';" onmouseout="this.style.borderColor='#1c4020';this.style.background='#040804';">
                    <div class="relative mb-2 aspect-square overflow-hidden" style="border:1px solid #1c4020;">
                        <img src="{{ $recCover }}" referrerpolicy="no-referrer"
                             onerror="this.onerror=null;this.src='{{ $recYtId ? 'https://i.ytimg.com/vi/' . $recYtId . '/hqdefault.jpg' : 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=300' }}'"
                             alt="{{ $recTitle }}" class="w-full h-full object-cover term-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center" style="background:rgba(0,0,0,0.6);">
                            <div class="w-8 h-8 flex items-center justify-center" style="background:#00ff41;">
                                <svg class="w-4 h-4 ml-0.5" fill="#000" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            </div>
                        </div>
                    </div>
                    <h3 class="text-[10px] font-bold truncate" style="color:#00ff41;">{{ $recTitle }}</h3>
                    <p class="text-[9px] truncate" style="color:#2a6e30;">{{ $recArtist }}</p>
                </div>
                @endforeach
            @else
                @php
                    $fallbackRecs = [
                        ['title' => 'ハルカ (Haruka)', 'artist' => 'YOASOBI', 'cover' => 'https://yt3.googleusercontent.com/1MHUMxR-99XhjSFYzgOewhG32w91DIW7RTW90EEIh1CkPcMD2R5SNoajkt-24Hq6Zs2lPcgtMHdQZMxL1A=w800-h800-l90-rj', 'ytid' => 'VoozNIvzEG8'],
                        ['title' => '祝福 (The Blessing)', 'artist' => 'YOASOBI', 'cover' => 'https://yt3.googleusercontent.com/yZS5cGvyeDKPkCI5cmlD3p_O_CCjE4N6msFalbOEhuRytLta0QgzjPbJbzlh2KGzmEiG6sLafrzEf1Vx=w800-h800-l90-rj', 'ytid' => '2eNEQ0cQtkI'],
                        ['title' => '勇者 (Yuusha)', 'artist' => 'YOASOBI', 'cover' => 'https://yt3.googleusercontent.com/EZ56u4kGKYrWetlA-SVcWGtOSH9BbdJ5-PSWZFnt7FsIYWO6CWOTvbtuHln-ezY-rn8GdOELKnKm3p20=w800-h800-l90-rj', 'ytid' => 'M4-XU0a2hf0'],
                        ['title' => '群青 (Gunjou)', 'artist' => 'YOASOBI', 'cover' => 'https://yt3.googleusercontent.com/sSicL8DW8R3MvJHZTJXcnpVLePKSVyHRYl-GpBCOWzULQOqRut_C3nd2hpOYkpXFWE2xPIW--qY4hym1TA=w800-h800-l90-rj', 'ytid' => 'dGZqpVCJP3k'],
                        ['title' => 'たぶん (Probably)', 'artist' => 'YOASOBI', 'cover' => 'https://yt3.googleusercontent.com/sSicL8DW8R3MvJHZTJXcnpVLePKSVyHRYl-GpBCOWzULQOqRut_C3nd2hpOYkpXFWE2xPIW--qY4hym1TA=w800-h800-l90-rj', 'ytid' => 'rgNdeflYdYw'],
                    ];
                @endphp
                @foreach($fallbackRecs as $rec)
                <div onclick="playSong('{{ addslashes($rec['title']) }}', '{{ addslashes($rec['artist']) }}', '{{ $rec['cover'] }}', '{{ $rec['ytid'] ?? '' }}')"
                     class="group term-box cursor-pointer transition-all duration-200 p-2"
                     onmouseover="this.style.borderColor='#00b32c';this.style.background='#001a08';" onmouseout="this.style.borderColor='#1c4020';this.style.background='#040804';">
                    <div class="relative mb-2 aspect-square overflow-hidden" style="border:1px solid #1c4020;">
                        <img src="{{ $rec['cover'] }}" alt="{{ $rec['title'] }}" class="w-full h-full object-cover term-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center" style="background:rgba(0,0,0,0.6);">
                            <div class="w-8 h-8 flex items-center justify-center" style="background:#00ff41;">
                                <svg class="w-4 h-4 ml-0.5" fill="#000" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            </div>
                        </div>
                    </div>
                    <h3 class="text-[10px] font-bold truncate" style="color:#00ff41;">{{ $rec['title'] }}</h3>
                    <p class="text-[9px] truncate" style="color:#2a6e30;">{{ $rec['artist'] }}</p>
                </div>
                @endforeach
            @endif
        </div>
    </section>

    {{-- PLAYLIST KAMU --}}
    <section>
        <div class="flex items-center justify-between mb-3">
            <div class="text-[9px] tracking-widest" style="color:#1c4020;">-- PLAYLIST.DIR --</div>
            <a href="{{ route('music.library') }}" class="text-[10px] font-mono" style="color:#2a6e30;">&gt; KELOLA PLAYLIST</a>
        </div>
        <div id="homePlaylistsContainer" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
            @php
                $myPlaylists = [
                    ['name' => 'Favorit Saya', 'icon' => '[FAV]', 'count' => '12 lagu', 'title' => '夜に駆ける', 'artist' => 'YOASOBI', 'cover' => 'https://yt3.googleusercontent.com/-smFMOtNB5Zu8EINwbq_FQUXbBp2mguY2-w0MLxcVU0-osix9gV6IF3IuIBkeWlhck8RBQ9shgKCfDw=w800-h800-l90-rj', 'ytid' => 'by4SYYWlhEs'],
                    ['name' => 'Night Vibe', 'icon' => '[NGT]', 'count' => '8 lagu', 'title' => 'たぶん (Probably)', 'artist' => 'YOASOBI', 'cover' => 'https://yt3.googleusercontent.com/sSicL8DW8R3MvJHZTJXcnpVLePKSVyHRYl-GpBCOWzULQOqRut_C3nd2hpOYkpXFWE2xPIW--qY4hym1TA=w800-h800-l90-rj', 'ytid' => 'rgNdeflYdYw'],
                    ['name' => 'Energi & Workout', 'icon' => '[GYM]', 'count' => '15 lagu', 'title' => 'Kick Back', 'artist' => 'Kenshi Yonezu', 'cover' => 'https://yt3.googleusercontent.com/NzNwvpFBVqnTcsoC68ryZidkX9c0e6yH0g5txpIpHIRT95iyK9KfEgIDWURm0NhVCqrDskVWEtsPCLZP=w800-h800-l90-rj', 'ytid' => 'NMA_isZYsYQ'],
                    ['name' => 'Chill & Relax', 'icon' => '[CHL]', 'count' => '6 lagu', 'title' => 'ハルカ (Haruka)', 'artist' => 'YOASOBI', 'cover' => 'https://yt3.googleusercontent.com/1MHUMxR-99XhjSFYzgOewhG32w91DIW7RTW90EEIh1CkPcMD2R5SNoajkt-24Hq6Zs2lPcgtMHdQZMxL1A=w800-h800-l90-rj', 'ytid' => 'VoozNIvzEG8'],
                ];
            @endphp
            @foreach($myPlaylists as $pl)
            <div onclick="playSong('{{ addslashes($pl['title']) }}', '{{ addslashes($pl['artist']) }}', '{{ $pl['cover'] }}', '{{ $pl['ytid'] }}')"
                 class="term-box p-3 cursor-pointer transition-all duration-200 flex flex-col justify-between h-28"
                 onmouseover="this.style.borderColor='#00b32c';this.style.background='#001a08';" onmouseout="this.style.borderColor='#1c4020';this.style.background='#040804';">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold font-mono" style="color:#00ff41;">{{ $pl['icon'] }}</span>
                    <span class="text-[9px] font-mono" style="color:#1c4020;">{{ $pl['count'] }}</span>
                </div>
                <div>
                    <h3 class="text-[10px] font-bold truncate" style="color:#00ff41;">{{ $pl['name'] }}</h3>
                    <p class="text-[9px]" style="color:#2a6e30;">&gt; PUTAR ▶</p>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    {{-- FAVORIT & MIRIP --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- FAVORIT --}}
        <section class="term-box p-4 space-y-3">
            <div class="text-[9px] tracking-widest pb-2" style="color:#1c4020;border-bottom:1px solid #1c4020;">-- FAVORIT_SERING_DIDENGARKAN --</div>
            @php
                $favorites = [
                    ['title' => 'アイドル (Idol)', 'artist' => 'YOASOBI', 'count' => '42x diputar', 'cover' => 'https://yt3.googleusercontent.com/AjWNrfzz6BqjRL5diZ-bPxFqGOsNk20xS6jcqoQWpNGWdch404mDWKVBkl4s9n74aLjXJWgldqm3Dc8=w120-h120-l90-rj', 'ytid' => 'ZRtdQ81jPUQ'],
                    ['title' => '夜に駆ける (Racing Into The Night)', 'artist' => 'YOASOBI', 'count' => '38x diputar', 'cover' => 'https://yt3.googleusercontent.com/-smFMOtNB5Zu8EINwbq_FQUXbBp2mguY2-w0MLxcVU0-osix9gV6IF3IuIBkeWlhck8RBQ9shgKCfDw=w120-h120-l90-rj', 'ytid' => 'by4SYYWlhEs'],
                    ['title' => '怪物 (Monster)', 'artist' => 'YOASOBI', 'count' => '25x diputar', 'cover' => 'https://yt3.googleusercontent.com/CS9aE9fPqjKPhj2VBlDPhTq15nZquoSIiT9W9AKBwnr_kkSKnTTYnHky1HmMLgtIfHzudKSlfqYU88wi=w120-h120-l90-rj', 'ytid' => 'dy90tA3TT1c'],
                ];
            @endphp
            @foreach($favorites as $idx => $fav)
            <div onclick="playSong('{{ addslashes($fav['title']) }}', '{{ addslashes($fav['artist']) }}', '{{ $fav['cover'] }}', '{{ $fav['ytid'] ?? '' }}')"
                 class="flex items-center gap-3 p-2 cursor-pointer transition-all"
                 onmouseover="this.style.background='#001a08';" onmouseout="this.style.background='transparent';">
                <span class="text-[10px] font-bold font-mono w-5 text-center" style="color:#1c4020;">0{{ $idx + 1 }}</span>
                <img src="{{ $fav['cover'] }}" class="w-10 h-10 term-cover flex-shrink-0" style="border:1px solid #1c4020;">
                <div class="flex-1 min-w-0">
                    <h4 class="text-[11px] font-bold truncate" style="color:#00ff41;">{{ $fav['title'] }}</h4>
                    <p class="text-[10px]" style="color:#2a6e30;">{{ $fav['artist'] }}</p>
                </div>
                <span class="text-[9px] font-mono px-2 py-0.5" style="color:#00b32c;border:1px solid #1c4020;">{{ $fav['count'] }}</span>
            </div>
            @endforeach
        </section>

        {{-- MIRIP --}}
        <section class="term-box p-4 space-y-3">
            <div class="text-[9px] tracking-widest pb-2" style="color:#1c4020;border-bottom:1px solid #1c4020;">-- SIMILAR_TRACKS.ALGO --</div>
            @php
                $similar = [
                    ['title' => '廻廻奇譚 (Kaikai Kitan)', 'artist' => 'Eve', 'cover' => 'https://yt3.googleusercontent.com/TsbW_LVdVZIjYX2SGGu0X5OxTnj-zZLYXUC66RRUfq94GW6iSuIQU6PVO64Z_pKp-ldWJ6YXVL2xvXEQbA=w800-h800-l90-rj', 'ytid' => 'isY3rtuSsK8'],
                    ['title' => 'Kick Back', 'artist' => 'Kenshi Yonezu', 'cover' => 'https://yt3.googleusercontent.com/NzNwvpFBVqnTcsoC68ryZidkX9c0e6yH0g5txpIpHIRT95iyK9KfEgIDWURm0NhVCqrDskVWEtsPCLZP=w800-h800-l90-rj', 'ytid' => 'NMA_isZYsYQ'],
                    ['title' => '残響散歌 (Zankyosanka)', 'artist' => 'Aimer', 'cover' => 'https://yt3.googleusercontent.com/WJsfqIlLhWYLspnYKvF2FXAxHb8j8bEwt7J9tM4Mi_gRikmiupb9T5XcXSwUr59FhxX7ZsYQ-PGFAw3T=w800-h800-l90-rj', 'ytid' => 'd6NPs3OQIAU'],
                ];
            @endphp
            @foreach($similar as $sim)
            <div onclick="playSong('{{ addslashes($sim['title']) }}', '{{ addslashes($sim['artist']) }}', '{{ $sim['cover'] }}', '{{ $sim['ytid'] ?? '' }}')"
                 class="flex items-center gap-3 p-2 cursor-pointer transition-all"
                 onmouseover="this.style.background='#001a08';" onmouseout="this.style.background='transparent';">
                <img src="{{ $sim['cover'] }}" class="w-10 h-10 term-cover flex-shrink-0" style="border:1px solid #1c4020;">
                <div class="flex-1 min-w-0">
                    <h4 class="text-[11px] font-bold truncate" style="color:#00ff41;">{{ $sim['title'] }}</h4>
                    <p class="text-[10px]" style="color:#2a6e30;">{{ $sim['artist'] }}</p>
                </div>
                <button class="term-btn text-[9px] px-3">PUTAR</button>
            </div>
            @endforeach
        </section>
    </div>

    {{-- ARTIS POPULER --}}
    <section>
        <div class="text-[9px] tracking-widest mb-3" style="color:#1c4020;">-- ARTIST_INDEX.DB --</div>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3">
            @php
                $artists = [
                    ['name' => 'YOASOBI', 'role' => 'J-Pop Duo', 'image' => 'https://yt3.googleusercontent.com/8BbiNyyI7TOxlf0x0R-4JZB8x7cw-ML-yOjF8QW8rHSrViZacf-AqD-eqg2ccvbYr5C9URAa_vTJI3k=w800-h800-p-l90-rj', 'topSong' => 'アイドル (Idol)', 'ytid' => 'ZRtdQ81jPUQ'],
                    ['name' => 'Eve', 'role' => 'Singer-Songwriter', 'image' => 'https://yt3.googleusercontent.com/hiar_wkWCP-9PjHNFDdF6TXvNNbMYH6SyvzBdDopY438UWB4DwuGIuARcq3kUf8nCUjox0N_pVu5GDQ=w800-h800-p-l90-rj', 'topSong' => '廻廻奇譚 (Kaikai Kitan)', 'ytid' => 'isY3rtuSsK8'],
                    ['name' => 'Kenshi Yonezu', 'role' => 'Artist / Producer', 'image' => 'https://yt3.googleusercontent.com/rvoJpoc0bOs8cIpf3Lcf7zB8aPZpMbGtrTduAb2o7RI6ADokPbgR64iMA5P7dwu6LLDgg6HCz_hEww=w800-h800-p-l90-rj', 'topSong' => 'Kick Back', 'ytid' => 'NMA_isZYsYQ'],
                    ['name' => 'Aimer', 'role' => 'J-Pop Vocalist', 'image' => 'https://yt3.googleusercontent.com/yVcNQW4uRZJZufIUes4rNRjgIXS-zhe36ScDaEVMf67FRoLdMO6qk1QfYB7sJRdNc1ncp9kGtqVti6I=w800-h800-p-l90-rj', 'topSong' => '残響散歌 (Zankyosanka)', 'ytid' => 'd6NPs3OQIAU'],
                    ['name' => 'Official HIGE DANdism', 'role' => 'Pop Rock Band', 'image' => 'https://yt3.googleusercontent.com/beJAMRm4Fei9DIYc0_Fnyg8zTRHf122p5xmKRd18Bsl0B_usth9jw31aW0JVtdJbmM6nfCgv64nvs9Y=w800-h800-p-l90-rj', 'topSong' => 'Pretender', 'ytid' => '37W7Y2RRyiM'],
                ];
            @endphp
            @foreach($artists as $art)
            <div onclick="playSong('{{ addslashes($art['topSong']) }}', '{{ addslashes($art['name']) }}', '{{ $art['image'] }}', '{{ $art['ytid'] }}')"
                 class="group term-box p-3 text-center cursor-pointer transition-all duration-200"
                 onmouseover="this.style.borderColor='#00b32c';this.style.background='#001a08';" onmouseout="this.style.borderColor='#1c4020';this.style.background='#040804';">
                <img src="{{ $art['image'] }}" alt="{{ $art['name'] }}"
                     class="w-16 h-16 object-cover mx-auto mb-2 term-cover" style="border-radius:50%;border:1px solid #1c4020;">
                <h3 class="text-[10px] font-bold truncate" style="color:#00ff41;">{{ $art['name'] }}</h3>
                <p class="text-[9px] truncate" style="color:#2a6e30;">{{ $art['role'] }}</p>
            </div>
            @endforeach
        </div>
    </section>

</div>

@push('scripts')
<script>
    window.refreshFollowedArtistSection = function() {
        const section = document.getElementById('followedArtistsSection');
        const container = document.getElementById('followedArtistsCards');
        const badge = document.getElementById('followedCountBadge');

        const followed = JSON.parse(localStorage.getItem('followed_artists') || '[]');

        if (!followed || followed.length === 0) {
            if (section) section.classList.add('hidden');
            return;
        }

        if (section) section.classList.remove('hidden');
        if (badge) badge.textContent = `${followed.length} Artis Di-follow`;

        if (container) {
            container.innerHTML = '';
            followed.forEach(artist => {
                const card = document.createElement('div');
                card.style.cssText = 'border:1px solid #1c4020;background:#040804;padding:10px;cursor:pointer;transition:all 0.15s;';
                card.onmouseover = function() { this.style.borderColor='#00b32c';this.style.background='#001a08'; };
                card.onmouseout = function() { this.style.borderColor='#1c4020';this.style.background='#040804'; };
                card.onclick = function() { playSong(artist, artist, ''); };
                card.innerHTML = `
                    <div style="width:100%;padding-top:100%;position:relative;background:#001a08;border:1px solid #1c4020;margin-bottom:8px;">
                        <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;">
                            <span style="font-size:14px;color:#00ff41;font-family:monospace;">[ART]</span>
                        </div>
                        <div style="position:absolute;top:4px;right:4px;background:#00ff41;color:#000;font-size:8px;font-weight:bold;padding:1px 4px;font-family:monospace;">FOLLOW</div>
                    </div>
                    <h3 style="font-size:10px;font-weight:bold;color:#00ff41;font-family:monospace;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${artist}</h3>
                    <p style="font-size:9px;color:#2a6e30;font-family:monospace;">&gt; Di-follow</p>
                `;
                container.appendChild(card);
            });
        }
    };

    window.renderHomePlaylists = function() {
        const container = document.getElementById('homePlaylistsContainer');
        if (!container || !window.vibeLibrary) return;

        const playlists = window.vibeLibrary.getPlaylists();
        if (!playlists || playlists.length === 0) return;

        container.innerHTML = playlists.slice(0, 8).map(pl => {
            const count = pl.songs ? pl.songs.length : (parseInt(pl.count) || 0);
            const firstSong = (pl.songs && pl.songs.length > 0) ? pl.songs[0] : null;

            const safeTitle = firstSong ? (firstSong.title || '').replace(/'/g, "\\'") : '';
            const safeArtist = firstSong ? (firstSong.artist || '').replace(/'/g, "\\'") : '';
            const cover = firstSong ? (firstSong.cover || firstSong.coverUrl || '') : '';
            const ytid = firstSong ? (firstSong.ytid || firstSong.youtubeId || '') : '';

            const clickAction = firstSong
                ? `playSong('${safeTitle}', '${safeArtist}', '${cover}', '${ytid}')`
                : `window.location.href='{{ route('music.library') }}'`;

            return `
            <div onclick="${clickAction}"
                 style="border:1px solid #1c4020;background:#040804;padding:12px;cursor:pointer;transition:all 0.15s;display:flex;flex-direction:column;justify-content:space-between;height:112px;"
                 onmouseover="this.style.borderColor='#00b32c';this.style.background='#001a08';" onmouseout="this.style.borderColor='#1c4020';this.style.background='#040804';">
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <span style="font-size:10px;color:#00ff41;font-family:monospace;">[PL]</span>
                    <span style="font-size:9px;font-family:monospace;color:#1c4020;">${count} lagu</span>
                </div>
                <div>
                    <h3 style="font-size:10px;font-weight:bold;color:#00ff41;font-family:monospace;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${pl.name}</h3>
                    <p style="font-size:9px;color:#2a6e30;font-family:monospace;">&gt; PUTAR</p>
                </div>
            </div>`;
        }).join('');
    };

    window.removeEventListener('vibe:playlists-changed', window.renderHomePlaylists);
    window.addEventListener('vibe:playlists-changed', window.renderHomePlaylists);

    document.addEventListener('DOMContentLoaded', function() {
        if (typeof window.refreshFollowedArtistSection === 'function') window.refreshFollowedArtistSection();
        if (typeof window.renderHomePlaylists === 'function') window.renderHomePlaylists();
    });

    if (typeof window.refreshFollowedArtistSection === 'function') window.refreshFollowedArtistSection();
    if (typeof window.renderHomePlaylists === 'function') window.renderHomePlaylists();
</script>
@endpush
@endsection