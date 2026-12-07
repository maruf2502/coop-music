@extends('layouts.music')

@section('title', 'VIBE//MUSIC - SEARCH.EXE')

@section('content')
<div class="space-y-6 font-mono">

    {{-- SEARCH HEADER --}}
    <div class="p-5" style="border:1px solid #1c4020;background:#030603;">
        <div class="text-[9px] tracking-widest mb-3" style="color:#1c4020;">
            [SEARCH] VIBE//MUSIC SEARCH ENGINE &mdash; QUERY MODE ACTIVE
        </div>
        <h1 class="text-lg font-bold tracking-widest mb-3 term-glow" style="color:#00ff41;">
            &gt; CARI LAGU &amp; MUSIK_
        </h1>
        <p class="text-[10px] mb-4" style="color:#2a6e30;">
            $ Temukan jutaan lagu dari YouTube Music, dengarkan langsung atau tambahkan ke Room secara realtime.
        </p>

        <form action="{{ route('music.search') }}" method="GET" class="flex gap-2">
            <div class="relative flex-1">
                <input type="text" name="q" value="{{ $query }}" placeholder="KETIK JUDUL LAGU, PENYANYI, KATA KUNCI..."
                       class="term-input text-[11px]" style="width:100%;">
            </div>
            <button type="submit" class="term-btn px-5 text-[11px]" style="color:#000;background:#00ff41;border-color:#00ff41;box-shadow:0 0 12px rgba(0,255,65,0.4);">
                SEARCH
            </button>
        </form>

        {{-- TRENDING TAGS --}}
        <div class="flex items-center gap-2 mt-3 flex-wrap">
            <span class="text-[9px]" style="color:#1c4020;">TRENDING:</span>
            @foreach(['YOASOBI', 'J-Pop Hits', 'Lofi Chill', 'K-Pop Top 50', 'Rock Classics'] as $tag)
            <a href="{{ route('music.search', ['q' => $tag]) }}"
               class="term-btn text-[9px]">{{ strtoupper($tag) }}</a>
            @endforeach
        </div>
    </div>

    {{-- ERROR ALERT --}}
    @if($error)
    <div class="p-3 text-[10px] font-mono flex items-center gap-2" style="border:1px solid #6b1212;background:#1a0000;color:#ff4444;">
        <span>[ERR]</span>
        <span>{{ $error }}</span>
    </div>
    @endif

    {{-- RESULTS --}}
    @if($query)
    <div>
        <div class="flex items-center justify-between mb-3">
            <div class="text-[9px] tracking-widest" style="color:#1c4020;">
                -- HASIL PENCARIAN: "{{ strtoupper($query) }}" --
            </div>
            <span class="text-[10px] font-mono" style="color:#2a6e30;">{{ count($results) }} lagu ditemukan</span>
        </div>

        @if(count($results) > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
            @foreach($results as $item)
            @php
                $title = $item['title'] ?? 'Unknown Title';
                $artist = is_string($item['artist'] ?? null)
                    ? $item['artist']
                    : (isset($item['artists'][0]['name']) ? $item['artists'][0]['name'] : 'Unknown Artist');
                $album = is_string($item['album'] ?? null)
                    ? $item['album']
                    : (isset($item['album']['name']) ? $item['album']['name'] : 'Single');
                $cover = is_string($item['thumbnail'] ?? null) && !empty($item['thumbnail'])
                    ? $item['thumbnail']
                    : (isset($item['thumbnails'][0]['url']) ? $item['thumbnails'][0]['url'] : 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=150');
                $youtubeId = $item['youtube_id'] ?? ($item['videoId'] ?? '');
                $duration = is_numeric($item['duration'] ?? null)
                    ? gmdate('i:s', $item['duration'])
                    : ($item['duration'] ?? '3:30');
            @endphp
            <div data-title="{{ $title }}" data-artist="{{ $artist }}" data-cover="{{ $cover }}" data-youtube-id="{{ $youtubeId }}"
                 onclick="playSongFromBtn(this)"
                 class="group term-box flex items-center gap-3 p-2.5 cursor-pointer transition-all duration-150"
                 onmouseover="this.style.borderColor='#00b32c';this.style.background='#001a08';" onmouseout="this.style.borderColor='#1c4020';this.style.background='#040804';">
                <img src="{{ $cover }}" alt="{{ $title }}" referrerpolicy="no-referrer"
                     onerror="this.onerror=null;this.src='{{ $youtubeId ? 'https://i.ytimg.com/vi/' . $youtubeId . '/hqdefault.jpg' : 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=150' }}'"
                     class="w-14 h-14 object-cover flex-shrink-0 term-cover" style="border:1px solid #1c4020;">
                <div class="flex-1 min-w-0">
                    <h3 class="text-[11px] font-bold truncate" style="color:#00ff41;">{{ $title }}</h3>
                    <p class="text-[10px] truncate" style="color:#2a6e30;">{{ $artist }} &bull; <span style="color:#1c4020;">{{ $album }}</span></p>
                    <span class="text-[9px] font-mono" style="color:#1c4020;">{{ $duration }}</span>
                </div>
                <div class="flex items-center gap-1.5 flex-shrink-0">
                    <button data-title="{{ $title }}" data-artist="{{ $artist }}" data-cover="{{ $cover }}" data-youtube-id="{{ $youtubeId }}"
                            onclick="event.stopPropagation(); playSongFromBtn(this)"
                            class="term-btn px-2 py-1" title="Putar Lagu">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </button>
                    <button type="button"
                            onclick="event.stopPropagation(); window.openAddToPlaylistModalWithSong('{{ addslashes($title) }}', '{{ addslashes($artist) }}', '{{ $cover }}', '{{ $youtubeId }}', '{{ $duration }}')"
                            class="term-btn text-[9px] px-1.5" title="Tambah ke Playlist">+PL</button>
                    <a href="{{ route('music.rooms') }}" onclick="event.stopPropagation()" title="Ke Room"
                       class="term-btn text-[9px] px-1.5">RM</a>
                </div>
            </div>
            @endforeach
        </div>

        @else
        <div class="term-box p-8 text-center">
            <div class="text-[10px] font-mono mb-2" style="color:#1c4020;">[404] NO_RESULTS_FOUND</div>
            <p class="text-[11px] font-mono" style="color:#2a6e30;">Tidak ada lagu ditemukan untuk kata kunci ini.</p>
            <p class="text-[10px] font-mono mt-1" style="color:#1c4020;">$ Coba kata kunci yang berbeda...</p>
        </div>
        @endif
    </div>

    @else
    {{-- DEFAULT DISCOVERY --}}
    <div>
        <div class="text-[9px] tracking-widest mb-3" style="color:#1c4020;">-- POPULAR_SEARCH.LOG --</div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            @php
                $discoveries = [
                    ['title' => 'YOASOBI Full Album', 'query' => 'YOASOBI', 'label' => '[J-POP]'],
                    ['title' => 'Lofi Beats to Study', 'query' => 'Lofi Beats', 'label' => '[LOFI]'],
                    ['title' => 'J-Pop Viral TikTok', 'query' => 'J-Pop Viral', 'label' => '[VIRAL]'],
                    ['title' => 'Anime Opening OST', 'query' => 'Anime OST', 'label' => '[ANIME]'],
                ];
            @endphp
            @foreach($discoveries as $disc)
            <a href="{{ route('music.search', ['q' => $disc['query']]) }}"
               class="term-box p-4 text-center flex flex-col items-center gap-2 transition-all duration-150"
               onmouseover="this.style.borderColor='#00b32c';this.style.background='#001a08';" onmouseout="this.style.borderColor='#1c4020';this.style.background='#040804';">
                <span class="text-[10px] font-bold font-mono" style="color:#2a6e30;">{{ $disc['label'] }}</span>
                <span class="text-[10px] font-bold font-mono" style="color:#00ff41;">{{ strtoupper($disc['title']) }}</span>
            </a>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection