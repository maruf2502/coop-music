@extends('layouts.music')

@section('title', 'VIBE//MUSIC - GENRE.INDEX')

@section('content')
<div class="space-y-6 font-mono pb-6">

    {{-- HEADER --}}
    <div class="p-5" style="border:1px solid #1c4020;background:#030603;">
        <div class="text-[9px] tracking-widest mb-2" style="color:#1c4020;">[GENRE] GENRE DATABASE INDEX &mdash; SELECT CATEGORY</div>
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div>
                <h1 class="text-lg font-bold tracking-widest term-glow" style="color:#00ff41;">
                    &gt; GENRE &amp; SUASANA_MUSIK.DB
                </h1>
                <p class="text-[10px] mt-1" style="color:#2a6e30;">
                    $ Pilih genre untuk memuat 10 lagu paling populer secara instan.
                </p>
            </div>
            @if($activeGenre)
            <div class="p-3 flex items-center gap-3" style="border:1px solid #00b32c;background:#001a08;">
                <span class="text-[10px] font-mono font-bold" style="color:#00ff41;">[{{ strtoupper(substr($activeGenre['name'], 0, 3)) }}]</span>
                <div>
                    <p class="text-[9px] tracking-widest" style="color:#2a6e30;">GENRE TERPILIH</p>
                    <h3 class="text-[11px] font-bold" style="color:#00ff41;">{{ strtoupper($activeGenre['name']) }}</h3>
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- GENRE CARDS GRID --}}
    <div>
        <div class="text-[9px] tracking-widest mb-3" style="color:#1c4020;">-- GENRE_LIST[{{ count($genres) }}] --</div>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-2">
            @foreach($genres as $genre)
            @php
                $isSelected = ($selectedQuery && strtolower($selectedQuery) === strtolower($genre['query']));
                $shortLabel = '[' . strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $genre['name']), 0, 4)) . ']';
            @endphp
            <a href="{{ route('music.genres', ['g' => $genre['query']]) }}"
               class="group relative overflow-hidden h-28 p-3 flex flex-col justify-between transition-all duration-200"
               style="border:{{ $isSelected ? '2px solid #00ff41' : '1px solid #1c4020' }};background:{{ $isSelected ? '#001a08' : '#030603' }};"
               onmouseover="this.style.borderColor='#00b32c';this.style.background='#001a08';" onmouseout="this.style.borderColor='{{ $isSelected ? '#00ff41' : '#1c4020' }}';this.style.background='{{ $isSelected ? '#001a08' : '#030603' }}';">

                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold font-mono" style="color:#2a6e30;">{{ $shortLabel }}</span>
                    @if($isSelected)
                    <span class="text-[8px] font-bold font-mono" style="color:#00ff41;border:1px solid #00ff41;padding:1px 4px;">[ON]</span>
                    @endif
                </div>

                <div>
                    <h3 class="text-[10px] font-bold tracking-wider" style="color:#00ff41;">{{ strtoupper($genre['name']) }}</h3>
                    <p class="text-[9px]" style="color:#2a6e30;">&gt; 10 LAGU</p>
                </div>

                <div class="absolute inset-0 pointer-events-none opacity-5"
                     style="background:repeating-linear-gradient(0deg,transparent,transparent 3px,#00ff41 3px,#00ff41 4px);"></div>
            </a>
            @endforeach
        </div>
    </div>

    {{-- GENRE SONGS --}}
    @if($activeGenre)
    <section class="space-y-3" style="border-top:1px solid #1c4020;padding-top:16px;">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-[9px] tracking-widest" style="color:#1c4020;">
                    -- TOP_10: {{ strtoupper($activeGenre['name']) }} --
                </div>
                <p class="text-[10px]" style="color:#2a6e30;">$ Ringan &amp; cepat &bull; Hanya 10 lagu populer terbaik</p>
            </div>
            <a href="{{ route('music.genres') }}" class="term-btn text-[9px] px-3">SEMUA GENRE</a>
        </div>

        @if(count($genreSongs) > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1">
            @foreach($genreSongs as $index => $song)
            @php
                $sTitle = $song['title'] ?? 'Lagu Populer';
                $sArtist = is_string($song['artist'] ?? null) ? $song['artist'] : 'Artis';
                $sCover = is_string($song['thumbnail'] ?? null) && !empty($song['thumbnail'])
                    ? $song['thumbnail']
                    : 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=300';
                $sYtId = $song['youtube_id'] ?? '';
            @endphp
            <div onclick="playSong('{{ addslashes($sTitle) }}', '{{ addslashes($sArtist) }}', '{{ $sCover }}', '{{ $sYtId }}')"
                 class="group term-box flex items-center gap-3 p-2.5 cursor-pointer transition-all duration-150"
                 onmouseover="this.style.borderColor='#00b32c';this.style.background='#001a08';" onmouseout="this.style.borderColor='#1c4020';this.style.background='#040804';">

                <span class="text-[10px] font-black font-mono w-5 text-center flex-shrink-0" style="color:#2a6e30;">#{{ $index + 1 }}</span>
                <img src="{{ $sCover }}" referrerpolicy="no-referrer"
                     onerror="this.onerror=null;this.src='{{ $sYtId ? 'https://i.ytimg.com/vi/' . $sYtId . '/hqdefault.jpg' : 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=300' }}'"
                     alt="{{ $sTitle }}" class="w-11 h-11 object-cover flex-shrink-0 term-cover" style="border:1px solid #1c4020;">
                <div class="flex-1 min-w-0">
                    <h3 class="text-[10px] font-bold truncate" style="color:#00ff41;">{{ $sTitle }}</h3>
                    <p class="text-[9px] truncate" style="color:#2a6e30;">{{ $sArtist }}</p>
                </div>
                <button class="term-btn text-[9px] px-2">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                </button>
            </div>
            @endforeach
        </div>
        @else
        <div class="term-box p-6 text-center">
            <div class="text-[10px] font-mono mb-1" style="color:#1c4020;">[LOADING] FETCHING_SONGS.EXE...</div>
            <p class="text-[11px] font-mono" style="color:#2a6e30;">Memuat lagu untuk genre {{ $activeGenre['name'] }}...</p>
        </div>
        @endif
    </section>
    @else
    <div class="term-box p-5 text-center">
        <p class="text-[10px] font-mono" style="color:#2a6e30;">
            [TIP] &gt; Klik salah satu genre di atas untuk memuat 10 lagu paling populer.
        </p>
    </div>
    @endif

</div>
@endsection