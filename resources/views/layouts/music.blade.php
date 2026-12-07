<!DOCTYPE html>
<html lang="id" class="dark h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'VIBE//MUSIC - AUDIO TERMINAL')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* ================================================
           TERMINAL / CRT THEME - VIBE//MUSIC AUDIO SYSTEM
        ================================================ */
        :root {
            --term-bg:      #000000;
            --term-bg2:     #030603;
            --term-panel:   #040804;
            --term-green:   #00ff41;
            --term-dim:     #00b32c;
            --term-muted:   #2a6e30;
            --term-border:  #1c4020;
            --term-active:  #001a08;
            --term-text:    #a0d4a0;
            --term-faint:   #3a5c3f;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'JetBrains Mono', 'Courier New', Courier, monospace;
            background: var(--term-bg);
            color: var(--term-green);
        }

        /* CRT Scanlines */
        body::after {
            content: '';
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: repeating-linear-gradient(
                0deg,
                transparent,
                transparent 2px,
                rgba(0, 18, 4, 0.20) 2px,
                rgba(0, 18, 4, 0.20) 4px
            );
            pointer-events: none;
            z-index: 9998;
        }

        /* Blink animation */
        @keyframes termBlink {
            0%, 49% { opacity: 1; }
            50%, 100% { opacity: 0; }
        }

        /* Subtle phosphor flicker */
        @keyframes termFlicker {
            0%  { opacity: 1; }
            92% { opacity: 1; }
            93% { opacity: 0.93; }
            94% { opacity: 1; }
            97% { opacity: 0.96; }
            100% { opacity: 1; }
        }

        .term-flicker { animation: termFlicker 9s infinite; }

        .cursor-blink::after {
            content: '_';
            animation: termBlink 1s step-end infinite;
            color: var(--term-green);
        }

        /* Phosphor glow effects */
        .term-glow {
            text-shadow: 0 0 6px var(--term-green), 0 0 14px rgba(0,255,65,0.35);
        }
        .term-glow-dim {
            text-shadow: 0 0 5px var(--term-dim), 0 0 10px rgba(0,179,44,0.2);
        }

        /* Terminal box containers */
        .term-box {
            border: 1px solid var(--term-border);
            background: var(--term-panel);
        }
        .term-box-active {
            border: 1px solid var(--term-dim);
            background: var(--term-active);
            box-shadow: 0 0 12px rgba(0,179,44,0.08) inset;
        }

        /* Album / photo cover tint (green phosphor tint) */
        .term-cover {
            filter: sepia(30%) hue-rotate(80deg) saturate(70%) brightness(0.85);
        }
        .term-cover:hover { filter: sepia(10%) hue-rotate(80deg) saturate(90%) brightness(1); }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: #000; }
        ::-webkit-scrollbar-thumb { background: var(--term-border); border-radius: 0; }
        ::-webkit-scrollbar-thumb:hover { background: var(--term-muted); }

        /* Selection */
        ::selection { background: var(--term-green); color: #000; }

        /* Terminal button */
        .term-btn {
            font-family: 'JetBrains Mono', monospace;
            font-size: 10px;
            font-weight: 600;
            color: var(--term-dim);
            background: transparent;
            border: 1px solid var(--term-border);
            padding: 3px 8px;
            cursor: pointer;
            transition: all 0.1s ease;
            letter-spacing: 0.04em;
            white-space: nowrap;
        }
        .term-btn:hover {
            color: #000;
            background: var(--term-green);
            border-color: var(--term-green);
            box-shadow: 0 0 8px rgba(0,255,65,0.45);
        }
        .term-btn.active {
            color: #000;
            background: var(--term-dim);
            border-color: var(--term-dim);
            box-shadow: 0 0 6px rgba(0,179,44,0.4);
        }

        /* Navigation item */
        .term-nav-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 7px 10px;
            font-size: 11px;
            font-family: 'JetBrains Mono', monospace;
            font-weight: 500;
            color: var(--term-muted);
            border: 1px solid transparent;
            transition: all 0.12s ease;
            text-decoration: none;
            letter-spacing: 0.03em;
        }
        .term-nav-item:hover {
            color: var(--term-green);
            border-color: var(--term-border);
            background: var(--term-active);
        }
        .term-nav-item.active {
            color: var(--term-green);
            border-color: var(--term-dim);
            background: var(--term-active);
            text-shadow: 0 0 6px rgba(0,255,65,0.4);
        }

        /* Terminal input */
        .term-input {
            background: #000;
            border: 1px solid var(--term-border);
            color: var(--term-green);
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            padding: 6px 10px;
            outline: none;
            transition: border-color 0.1s ease, box-shadow 0.1s ease;
            border-radius: 0;
            width: 100%;
        }
        .term-input::placeholder { color: var(--term-faint); }
        .term-input:focus {
            border-color: var(--term-dim);
            box-shadow: 0 0 8px rgba(0,179,44,0.25);
        }

        /* Modal */
        .term-modal {
            background: #000;
            border: 1px solid var(--term-dim);
            color: var(--term-green);
            font-family: 'JetBrains Mono', monospace;
            box-shadow: 0 0 40px rgba(0,255,65,0.12), 0 0 80px rgba(0,179,44,0.06);
        }

        /* Range sliders */
        input[type="range"] {
            -webkit-appearance: none;
            appearance: none;
            width: 100%;
            background: transparent;
            cursor: pointer;
            outline: none;
        }

        #seekBar { height: 14px; display: flex; align-items: center; }

        #seekBar::-webkit-slider-runnable-track {
            height: 3px;
            border-radius: 0;
            background: linear-gradient(to right, #00ff41 var(--seek-progress, 0%), #1c4020 var(--seek-progress, 0%));
        }
        #seekBar:hover::-webkit-slider-runnable-track { height: 4px; }

        #seekBar::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 10px; height: 10px;
            border-radius: 0;
            background: #00ff41;
            border: 1px solid #00ff41;
            box-shadow: 0 0 8px rgba(0,255,65,0.9);
            margin-top: -3.5px;
            transition: transform 0.1s ease, box-shadow 0.1s ease;
        }
        #seekBar:hover::-webkit-slider-thumb {
            transform: scale(1.4);
            box-shadow: 0 0 14px rgba(0,255,65,1);
        }
        #seekBar::-moz-range-track { height: 3px; background: #1c4020; border: none; border-radius: 0; }
        #seekBar::-moz-range-progress { height: 3px; background: #00ff41; border-radius: 0; }
        #seekBar::-moz-range-thumb {
            width: 10px; height: 10px; border-radius: 0;
            background: #00ff41; border: 1px solid #00ff41;
            box-shadow: 0 0 8px rgba(0,255,65,0.9);
        }

        #volumeBar { height: 14px; display: flex; align-items: center; }
        #volumeBar::-webkit-slider-runnable-track {
            height: 2px; border-radius: 0;
            background: linear-gradient(to right, #00b32c var(--vol-progress, 80%), #1c4020 var(--vol-progress, 80%));
        }
        #volumeBar:hover::-webkit-slider-runnable-track { height: 3px; }
        #volumeBar::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 8px; height: 8px; border-radius: 0;
            background: #00b32c; border: 1px solid #00b32c;
            box-shadow: 0 0 4px rgba(0,179,44,0.7);
            margin-top: -3px;
            transition: transform 0.1s ease;
        }
        #volumeBar:hover::-webkit-slider-thumb { transform: scale(1.2); }
        #volumeBar::-moz-range-track { height: 2px; background: #1c4020; border: none; }
        #volumeBar::-moz-range-progress { height: 2px; background: #00b32c; }
        #volumeBar::-moz-range-thumb {
            width: 8px; height: 8px; border-radius: 0;
            background: #00b32c; border: 1px solid #00b32c;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-black text-green-400 h-full flex flex-col overflow-hidden term-flicker" style="font-family:'JetBrains Mono',monospace;">

<div class="flex flex-1 h-[calc(100vh-90px)] overflow-hidden">

    <!-- SIDEBAR -->
    <aside class="w-60 bg-black flex flex-col flex-shrink-0 h-[calc(100vh-90px)] z-20" style="border-right:1px solid #1c4020;">

        <!-- SCROLLABLE TOP SECTION -->
        <div class="flex-1 overflow-y-auto min-h-0 p-4">
            <!-- TERMINAL LOGO -->
            <a href="{{ route('music.home') }}" class="block mb-5 group">
                <div class="p-3" style="border:1px solid #1c4020;background:#030603;">
                    <div class="text-[9px] font-mono mb-0.5" style="color:#2a6e30;">VIBE//MUSIC v1.0.0</div>
                    <div class="text-sm font-bold tracking-widest term-glow" style="color:#00ff41;">AUDIO TERMINAL</div>
                    <div class="text-[9px] font-mono mt-1 cursor-blink" style="color:#1c4020;">SYSTEM READY</div>
                </div>
            </a>

            <!-- NAV MENU -->
            <div class="text-[9px] font-mono mb-2 tracking-widest" style="color:#1c4020;">-- NAVIGATION --</div>
            <nav class="space-y-0.5">
                <a href="{{ route('music.home') }}"
                   class="term-nav-item {{ request()->routeIs('music.home') ? 'active' : '' }}">
                    <span style="color:#2a6e30;">{{ request()->routeIs('music.home') ? '>>' : ' >' }}</span>
                    <span>HOME</span>
                </a>

                <a href="{{ route('music.search') }}"
                   class="term-nav-item {{ request()->routeIs('music.search') ? 'active' : '' }}">
                    <span style="color:#2a6e30;">{{ request()->routeIs('music.search') ? '>>' : ' >' }}</span>
                    <span>SEARCH</span>
                </a>

                <a href="{{ route('music.genres') }}"
                   class="term-nav-item {{ request()->routeIs('music.genres') ? 'active' : '' }}">
                    <span style="color:#2a6e30;">{{ request()->routeIs('music.genres') ? '>>' : ' >' }}</span>
                    <span>GENRES</span>
                </a>

                <a href="{{ route('music.rooms') }}"
                   class="term-nav-item {{ request()->routeIs('music.rooms*') || request()->routeIs('music.room*') ? 'active' : '' }}">
                    <span style="color:#2a6e30;">{{ request()->routeIs('music.rooms*') || request()->routeIs('music.room*') ? '>>' : ' >' }}</span>
                    <span class="flex-1">LISTEN.ROOM</span>
                    <span class="text-[8px] font-bold px-1 animate-pulse" style="color:#00ff41;border:1px solid #1c4020;">LIVE</span>
                </a>

                <a href="{{ route('music.library') }}"
                   class="term-nav-item {{ request()->routeIs('music.library') ? 'active' : '' }}">
                    <span style="color:#2a6e30;">{{ request()->routeIs('music.library') ? '>>' : ' >' }}</span>
                    <span>LIBRARY</span>
                </a>
            </nav>
        </div>

        <!-- QUICK JOIN ROOM — always visible at bottom -->
        <div class="flex-shrink-0 p-4" style="border-top:1px solid #1c4020;">
            <div class="text-[9px] font-mono tracking-widest mb-2" style="color:#1c4020;">-- JOIN.ROOM --</div>
            <div class="p-3" style="border:1px solid #1c4020;background:#030603;">
                <div class="flex items-center gap-2 mb-2">
                    <span class="w-1.5 h-1.5 animate-pulse" style="background:#00ff41;box-shadow:0 0 4px #00ff41;"></span>
                    <span class="text-[10px] font-mono" style="color:#2a6e30;">MASUK ROOM</span>
                </div>
                <form action="{{ route('music.rooms') }}" method="GET" class="flex gap-1.5">
                    <input type="text" name="code" placeholder="CODE: AB12CD"
                           class="term-input flex-1 text-[10px] uppercase" style="width:auto;">
                    <button type="submit" class="term-btn px-3">GO</button>
                </form>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT AREA -->
    <main class="flex-1 flex flex-col overflow-y-auto bg-black">
        <!-- TOPBAR -->
        <header class="sticky top-0 z-30 px-5 py-3 flex items-center justify-between" style="background:#000;border-bottom:1px solid #1c4020;">
            <div class="flex items-center gap-3">
                <span class="text-[11px] font-mono" style="color:#1c4020;">$&gt;</span>
                <form id="topbarSearchForm" action="{{ route('music.search') }}" method="GET" class="relative w-72">
                    <input id="topbarSearchInput" type="text" name="q" value="{{ request('q') }}" autocomplete="off"
                           placeholder="SEARCH tracks, artists, albums..."
                           class="term-input pl-8 text-[10px]" style="width:288px;">
                    <svg class="w-3 h-3 absolute left-2.5 top-2.5" style="color:#2a6e30;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <div id="topbarSearchDropdown"
                         class="hidden absolute left-0 top-full mt-1.5 w-96 max-w-[90vw] z-50 font-mono overflow-hidden"
                         style="background:#030603;border:1px solid #00b32c;box-shadow:0 8px 30px rgba(0,255,65,0.18);">
                    </div>
                </form>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('music.rooms') }}" class="term-btn hidden sm:inline-flex items-center gap-1">
                    + NEW ROOM
                </a>

                @auth
                <div class="relative group">
                    <button type="button" class="term-btn flex items-center gap-2 pr-2">
                        <div class="w-5 h-5 flex items-center justify-center text-[10px] font-bold" style="background:#001a08;border:1px solid #1c4020;color:#00ff41;">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <span class="text-[10px] max-w-[90px] truncate hidden md:inline-block" style="color:#00b32c;">{{ Auth::user()->name }}</span>
                        <span style="color:#1c4020;font-size:9px;">v</span>
                    </button>

                    <div class="absolute right-0 mt-1 w-44 z-50 py-1 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-150" style="background:#000;border:1px solid #1c4020;box-shadow:0 4px 24px rgba(0,255,65,0.08);">
                        <div class="px-3 py-2" style="border-bottom:1px solid #1c4020;">
                            <p class="text-[10px] font-bold truncate font-mono" style="color:#00ff41;">{{ Auth::user()->name }}</p>
                            <p class="text-[9px] truncate font-mono" style="color:#2a6e30;">{{ Auth::user()->email }}</p>
                        </div>
                        <a href="{{ route('music.library') }}" class="flex items-center gap-2 px-3 py-2 text-[10px] font-mono transition" style="color:#2a6e30;" onmouseover="this.style.color='#00ff41';this.style.background='#001a08';" onmouseout="this.style.color='#2a6e30';this.style.background='transparent';">
                            &gt; LIBRARY
                        </a>
                        <form action="{{ route('logout') }}" method="POST" style="border-top:1px solid #1c4020;">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 text-[10px] font-mono text-left transition" style="color:#6b1212;" onmouseover="this.style.color='#ff4444';this.style.background='#1a0000';" onmouseout="this.style.color='#6b1212';this.style.background='transparent';">
                                &gt; LOGOUT
                            </button>
                        </form>
                    </div>
                </div>
                @else
                <div class="flex items-center gap-1.5">
                    <a href="{{ route('login') }}" class="term-btn">LOGIN</a>
                    <a href="{{ route('register') }}" class="term-btn" style="color:#000;background:#00b32c;border-color:#00b32c;">REGISTER</a>
                </div>
                @endauth
            </div>
        </header>

        <!-- PAGE BODY CONTENT -->
        <div id="pageContentContainer" class="p-6 pb-12 flex-1">
            @yield('content')
        </div>
    </main>

    <!-- RIGHT NOW PLAYING SIDEBAR -->
    <aside id="rightSidebar" class="w-72 bg-black flex flex-col h-[calc(100vh-90px)] min-h-0 overflow-y-auto shrink-0 transition-all duration-300 p-4 space-y-4 z-20" style="border-left:1px solid #1c4020;">

        <!-- HEADER -->
        <div class="flex items-center justify-between pb-2" style="border-bottom:1px solid #1c4020;">
            <div class="text-[9px] font-mono tracking-widest" style="color:#2a6e30;">NOW.PLAYING</div>
            <button onclick="toggleRightSidebar()" class="term-btn px-2 py-0.5 text-[9px]">X</button>
        </div>

        <!-- ALBUM COVER -->
        <div class="space-y-3">
            <div class="relative aspect-square overflow-hidden" style="border:1px solid #1c4020;">
                <img id="rightCover" referrerpolicy="no-referrer" src="https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=800&auto=format&fit=crop&q=80"
                     alt="Album Cover" class="w-full h-full object-cover term-cover transition-all duration-500">
                <div class="absolute bottom-0 left-0 right-0 p-2" style="background:linear-gradient(to top,rgba(0,0,0,0.9),transparent);">
                    <div class="text-[9px] font-mono" style="color:#1c4020;">[NOW PLAYING]</div>
                </div>
            </div>

            <div class="flex items-start justify-between gap-2">
                <div class="min-w-0 flex-1">
                    <h2 id="rightTitle" class="text-xs font-bold leading-snug line-clamp-2 font-mono term-glow-dim" style="color:#00ff41;">NO TRACK LOADED</h2>
                    <p id="rightArtist" class="text-[10px] font-mono truncate mt-0.5" style="color:#2a6e30;">SELECT A TRACK</p>
                </div>
                <button onclick="togglePlayerLike()" id="rightLikeBtn" class="term-btn px-2 py-1 text-[9px] shrink-0">
                    <svg id="rightHeartIcon" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-4.5-4.5M12 6.318a4.5 4.5 0 00-4.5-4.5"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- ARTIST INFO -->
        <div class="term-box p-3 space-y-3">
            <div class="text-[9px] font-mono tracking-widest pb-1" style="color:#1c4020;border-bottom:1px solid #1c4020;">-- ARTIST INFO --</div>

            <div class="h-20 overflow-hidden relative" style="border:1px solid #1c4020;">
                <img id="rightArtistBanner" src="https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=800&auto=format&fit=crop&q=80"
                     class="w-full h-full object-cover term-cover">
                <div class="absolute inset-0" style="background:rgba(0,0,0,0.5);"></div>
            </div>

            <div class="space-y-2">
                <div class="flex items-center justify-between gap-2">
                    <div class="min-w-0 flex-1">
                        <h3 id="rightArtistName" class="text-[11px] font-bold font-mono truncate flex items-center gap-1" style="color:#00ff41;">
                            <span>ARTIST NAME</span>
                            <span class="text-[8px] px-0.5" style="color:#2a6e30;border:1px solid #1c4020;">[V]</span>
                        </h3>
                        <p id="rightArtistListeners" class="text-[10px] font-mono" style="color:#2a6e30;">-- listeners</p>
                    </div>
                    <button id="followArtistBtn" onclick="toggleFollowArtist()" class="term-btn px-2 py-1 text-[9px] shrink-0">FOLLOW</button>
                </div>
                <p id="rightArtistBio" class="text-[10px] font-mono leading-relaxed line-clamp-3" style="color:#1c4020;">Music artist profile loaded from stream database.</p>
            </div>
        </div>

        <!-- CREDITS -->
        <div class="term-box p-3 space-y-2">
            <div class="flex items-center justify-between text-[9px] font-mono" style="border-bottom:1px solid #1c4020;padding-bottom:6px;">
                <span style="color:#2a6e30;">-- CREDITS --</span>
                <span style="color:#1c4020;cursor:pointer;">SHOW ALL</span>
            </div>
            <div class="flex items-center justify-between pt-1">
                <div>
                    <h5 id="rightCreditArtist" class="text-[11px] font-bold font-mono" style="color:#00ff41;">ARTIST</h5>
                    <p class="text-[9px] font-mono" style="color:#2a6e30;">MAIN.ARTIST</p>
                </div>
                <button id="creditFollowBtn" onclick="toggleFollowArtist()" class="term-btn px-2 py-1 text-[9px]">FOLLOW</button>
            </div>
        </div>
    </aside>

</div>


<!-- GLOBAL FIXED BOTTOM PLAYER BAR -->
<footer id="playerBar" class="h-[90px] bg-black px-4 flex items-center justify-between z-30 relative" style="border-top:1px solid #1c4020;box-shadow:0 -4px 24px rgba(0,255,65,0.04);">
    <!-- SONG INFO -->
    <div class="flex items-center gap-2 w-1/4 min-w-0">
        <img id="playerCover" referrerpolicy="no-referrer" src="https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=150&auto=format&fit=crop&q=80"
             alt="Track Cover" class="w-12 h-12 object-cover flex-shrink-0 term-cover" style="border:1px solid #1c4020;">
        <div class="overflow-hidden min-w-0 flex-1">
            <h4 id="playerTitle" class="text-[11px] font-bold truncate font-mono term-glow-dim" style="color:#00ff41;">NO TRACK LOADED</h4>
            <p id="playerArtist" class="text-[10px] truncate font-mono" style="color:#2a6e30;">SELECT A TRACK</p>
        </div>
        <!-- LIKE BUTTON -->
        <button id="playerLikeBtn" class="term-btn px-1.5 py-1 shrink-0" title="Add to Favorites">
            <svg id="likeHeartIcon" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-4.5-4.5M12 6.318a4.5 4.5 0 00-4.5-4.5"></path>
            </svg>
        </button>
        <!-- ADD TO PLAYLIST BUTTON -->
        <button id="addToPlaylistBtn" onclick="openAddToPlaylistModal()" class="term-btn text-[9px] px-1.5 shrink-0" title="Add to Playlist">+PL</button>
    </div>

    <!-- CONTROLS & PROGRESS BAR -->
    <div class="flex flex-col items-center w-2/4 max-w-xl">
        <div class="flex items-center gap-2 mb-2">
            <button id="shuffleBtn" class="term-btn text-[9px] px-2" title="Shuffle">SHF</button>
            <button id="prevBtn" class="term-btn px-2" title="Previous">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M6 6h2v12H6zm3.5 6l8.5 6V6z"/></svg>
            </button>
            <button id="playPauseBtn" class="font-mono text-[10px] font-bold px-4 py-1.5 transition-all" style="background:#00ff41;color:#000;border:1px solid #00ff41;min-width:52px;box-shadow:0 0 12px rgba(0,255,65,0.4);">
                <svg id="playIcon" class="w-4 h-4 ml-0.5 inline" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                <svg id="pauseIcon" class="w-4 h-4 inline hidden" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
            </button>
            <button id="nextBtn" class="term-btn px-2" title="Next">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M6 18l8.5-6L6 6v12zM16 6v12h2V6h-2z"/></svg>
            </button>
            <button id="repeatBtn" class="term-btn text-[9px] px-2 flex items-center gap-0.5" title="Repeat">
                RPT<span id="repeatBadge" class="text-[8px] font-extrabold hidden">1</span>
            </button>
        </div>
        <div class="w-full flex items-center gap-2">
            <span id="currentTime" class="text-[10px] font-mono" style="color:#1c4020;">0:00</span>
            <div class="flex-1 relative">
                <input id="seekBar" type="range" min="0" max="100" value="0" step="0.1">
            </div>
            <span id="totalDuration" class="text-[10px] font-mono" style="color:#1c4020;">0:00</span>
        </div>
    </div>

    <!-- VOLUME & EXTRA ACTIONS -->
    <div class="flex items-center justify-end gap-2 w-1/4">
        <button id="lyricsToggleBtn" type="button" onclick="window.openLyricsPage()"
                class="term-btn px-2 py-1 flex items-center justify-center" title="Lirik Lagu">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 10v2a7 7 0 0 1-14 0v-2M12 19v4M8 23h8"/>
            </svg>
        </button>
        <a href="{{ route('music.rooms') }}" class="term-btn text-[9px] px-2" title="Listening Room">ROOM</a>
        <div class="flex items-center gap-1.5">
            <span id="volumeIcon" class="text-[10px] font-mono" style="color:#1c4020;">VOL</span>
            <input id="volumeBar" type="range" min="0" max="100" value="80" class="w-20">
        </div>
        <button id="toggleRightSidebarBtn" onclick="toggleRightSidebar()"
                class="term-btn text-[9px] px-2" title="Toggle Info Panel">INFO</button>
    </div>
</footer>


<!-- TOP SPA PROGRESS LOADING BAR -->
<div id="spaProgressBar" class="fixed top-0 left-0 h-0.5 z-50 transition-all duration-300 w-0 pointer-events-none" style="background:#00ff41;box-shadow:0 0 6px rgba(0,255,65,0.8);"></div>

<!-- ACTIVE OFF-SCREEN YOUTUBE PLAYER CONTAINER -->
<div style="position: fixed; bottom: 0; right: 0; width: 240px; height: 180px; opacity: 0.001; pointer-events: none; z-index: -1;">
    <div id="ytPlayerDiv"></div>
</div>
<!-- OPENTUNE NATIVE DIRECT AUDIO STREAM PLAYER -->
<audio id="nativeAudioPlayer" preload="auto" class="hidden"></audio>



<!-- TOAST NOTIFICATION -->
<div id="toastNotification" class="fixed bottom-24 right-6 z-50 bg-black font-mono text-[11px] px-3 py-2 transition-all duration-300 transform translate-y-10 opacity-0 pointer-events-none flex items-center gap-2" style="border:1px solid #00b32c;box-shadow:0 0 20px rgba(0,179,44,0.25);">
    <span class="text-[9px]" style="color:#2a6e30;">[SYS]</span>
    <span id="toastIcon" class="hidden"></span>
    <span id="toastMessage" style="color:#00ff41;">SYSTEM MESSAGE</span>
</div>

<!-- MODAL ADD TO PLAYLIST -->
<div id="addToPlaylistModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" style="background:rgba(0,0,0,0.92);">
    <div class="term-modal w-full max-w-md">
        <!-- Modal header -->
        <div class="px-4 py-3 flex items-center justify-between" style="border-bottom:1px solid #1c4020;">
            <div class="text-[10px] font-mono tracking-widest" style="color:#00ff41;">ADD TRACK TO PLAYLIST</div>
            <button onclick="closeAddToPlaylistModal()" class="term-btn text-[9px] px-2">X</button>
        </div>

        <!-- Track preview -->
        <div class="px-4 py-3 flex items-center gap-3" style="border-bottom:1px solid #1c4020;background:#030603;">
            <img id="modalTrackCover" src="https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=150" class="w-10 h-10 object-cover term-cover shrink-0" style="border:1px solid #1c4020;">
            <div class="min-w-0 flex-1">
                <h4 id="modalTrackTitle" class="text-[11px] font-bold truncate font-mono" style="color:#00ff41;">NO TRACK SELECTED</h4>
                <p id="modalTrackArtist" class="text-[10px] truncate font-mono" style="color:#2a6e30;">SELECT A TRACK FIRST</p>
            </div>
        </div>

        <!-- Existing playlists -->
        <div class="px-4 py-3 space-y-2">
            <div class="text-[9px] font-mono tracking-widest mb-2" style="color:#1c4020;">-- SELECT PLAYLIST --</div>
            <div id="existingPlaylistsList" class="space-y-1 max-h-48 overflow-y-auto">
                <!-- Populated by JS -->
            </div>
        </div>

        <!-- Create new playlist -->
        <div class="px-4 py-3 space-y-2" style="border-top:1px solid #1c4020;">
            <button id="toggleNewPlaylistFormBtn" onclick="toggleNewPlaylistForm()" class="term-btn w-full text-[10px] py-2">
                + CREATE NEW PLAYLIST
            </button>
            <form id="newPlaylistInlineForm" onsubmit="handleCreateAndAddPlaylist(event)" class="hidden space-y-2 pt-2" style="border-top:1px solid #1c4020;margin-top:8px;padding-top:8px;">
                <label class="block text-[9px] font-mono tracking-widest mb-1" style="color:#1c4020;">PLAYLIST NAME:</label>
                <input type="text" id="newPlaylistNameInput" required placeholder="ex: CHILL TRACKS"
                       class="term-input text-[11px]">
                <div class="flex justify-end gap-2 pt-1">
                    <button type="button" onclick="toggleNewPlaylistForm()" class="term-btn text-[9px] px-3">CANCEL</button>
                    <button type="submit" class="term-btn text-[9px] px-3" style="color:#000;background:#00b32c;border-color:#00b32c;">CREATE + ADD</button>
                </div>
            </form>
        </div>

        <div class="px-4 py-3 flex justify-end" style="border-top:1px solid #1c4020;">
            <button onclick="closeAddToPlaylistModal()" class="term-btn text-[9px] px-4">CLOSE</button>
        </div>
    </div>
</div>

<script src="https://www.youtube.com/iframe_api"></script>

<script>
    // Global Player Engine & Features
    let ytPlayer = null;
    let isYtReady = false;
    let pendingVideoId = null;
    let updateTimer = null;
    let isShuffle = false;
    let isLooping = false; // Single track loop
    let isLiked = false;
    let currentSongData = null;

    window.playlistQueue = [];
    window.currentTrackIndex = -1;
    let isFallbackAttempt = false;
    let isSeeking = false;


    const playPauseBtn = document.getElementById('playPauseBtn');
    const playIcon = document.getElementById('playIcon');
    const pauseIcon = document.getElementById('pauseIcon');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const shuffleBtn = document.getElementById('shuffleBtn');
    const repeatBtn = document.getElementById('repeatBtn');
    const repeatBadge = document.getElementById('repeatBadge');
    
    const playerLikeBtn = document.getElementById('playerLikeBtn');
    const likeHeartIcon = document.getElementById('likeHeartIcon');
    
    const playerTitle = document.getElementById('playerTitle');
    const playerArtist = document.getElementById('playerArtist');
    const playerCover = document.getElementById('playerCover');
    const seekBar = document.getElementById('seekBar');
    const currentTimeEl = document.getElementById('currentTime');
    const totalDurationEl = document.getElementById('totalDuration');
    const volumeBar = document.getElementById('volumeBar');

    function formatTime(seconds) {
        if (!seconds || isNaN(seconds)) return "0:00";
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return `${mins}:${secs < 10 ? '0' : ''}${secs}`;
    }

    function showToast(message, icon = '✨') {
        const toast = document.getElementById('toastNotification');
        document.getElementById('toastIcon').textContent = icon;
        document.getElementById('toastMessage').textContent = message;

        toast.classList.remove('translate-y-10', 'opacity-0', 'pointer-events-none');
        toast.classList.add('translate-y-0', 'opacity-100');

        setTimeout(() => {
            toast.classList.remove('translate-y-0', 'opacity-100');
            toast.classList.add('translate-y-10', 'opacity-0', 'pointer-events-none');
        }, 3000);
    }

    // Called automatically by YouTube Iframe API
    function onYouTubeIframeAPIReady() {
        ytPlayer = new YT.Player('ytPlayerDiv', {
            height: '200',
            width: '200',
            playerVars: {
                'autoplay': 1,
                'controls': 0,
                'disablekb': 1,
                'fs': 0,
                'modestbranding': 1,
                'rel': 0,
                'origin': window.location.origin,
                'enablejsapi': 1
            },
            events: {
                'onReady': () => { 
                    isYtReady = true; 
                    if (pendingVideoId) {
                        try {
                            ytPlayer.loadVideoById({ videoId: pendingVideoId });
                            ytPlayer.playVideo();
                        } catch(err) {}
                        pendingVideoId = null;
                    }
                },
                'onStateChange': onPlayerStateChange,
                'onError': async (e) => {
                    console.warn('YouTube Player Error Code:', e.data);
                    if (!currentSongData) return;

                    const rawTitle = currentSongData.title || '';
                    const failedId = currentSongData.youtubeId || '';

                    // Directly stream the exact clicked youtubeId via local FastAPI audio proxy
                    if (failedId && !isFallbackAttempt) {
                        isFallbackAttempt = true;
                        showToast('⚡ Memuat Audio Stream...', '🎧');
                        const nativeAudio = document.getElementById('nativeAudioPlayer');
                        if (!nativeAudio) return;

                        if (ytPlayer && typeof ytPlayer.pauseVideo === 'function') {
                            try { ytPlayer.pauseVideo(); } catch(err) {}
                        }

                        nativeAudio.volume = volumeBar ? (volumeBar.value / 100) : 0.8;
                        nativeAudio.src = `http://127.0.0.1:8001/audio/${encodeURIComponent(failedId)}`;

                        nativeAudio.onerror = function(err) {
                            console.warn('Native audio stream failed:', err);
                            isFallbackAttempt = false;
                            showToast(`⚠️ Audio "${rawTitle}" tidak dapat diputar.`, '⚠️');
                        };

                        nativeAudio.ontimeupdate = function() {
                            if (isSeeking) return;
                            currentTimeEl.textContent = formatTime(nativeAudio.currentTime);
                            totalDurationEl.textContent = formatTime(nativeAudio.duration);
                            if (nativeAudio.duration > 0 && isFinite(nativeAudio.duration)) {
                                const pct = (nativeAudio.currentTime / nativeAudio.duration) * 100;
                                seekBar.value = pct;
                                updateSeekBarFill(pct);
                            }
                        };

                        nativeAudio.onended = function() {
                            playNextTrack();
                        };

                        try {
                            await nativeAudio.play();
                            playIcon.classList.add('hidden');
                            pauseIcon.classList.remove('hidden');
                            startProgressTimer();
                            return;
                        } catch(err) {
                            console.warn('Native audio play error:', err);
                        }
                    }

                    isFallbackAttempt = false;
                }
            }
        });
    }








    function onPlayerStateChange(event) {
        if (event.data === YT.PlayerState.PLAYING) {
            playIcon.classList.add('hidden');
            pauseIcon.classList.remove('hidden');
            startProgressTimer();
        } else if (event.data === YT.PlayerState.PAUSED || event.data === YT.PlayerState.CUED) {
            playIcon.classList.remove('hidden');
            pauseIcon.classList.add('hidden');
            stopProgressTimer();
        } else if (event.data === YT.PlayerState.ENDED) {
            playIcon.classList.remove('hidden');
            pauseIcon.classList.add('hidden');
            stopProgressTimer();
            if (isLooping) {
                if (ytPlayer && typeof ytPlayer.seekTo === 'function') {
                    ytPlayer.seekTo(0);
                    ytPlayer.playVideo();
                }
            } else {
                playNextTrack();
            }
        }
    }

    function updateSeekBarFill(percent) {
        seekBar.style.setProperty('--seek-progress', percent + '%');
    }

    function updateVolumeBarFill(percent) {
        volumeBar.style.setProperty('--vol-progress', percent + '%');
    }

    // Initialize volume bar fill
    updateVolumeBarFill(volumeBar.value);

    function startProgressTimer() {
        stopProgressTimer();
        updateTimer = setInterval(() => {
            if (isSeeking) return; // Don't update while user is dragging

            // 1. If Native Audio player is active and playing
            const nativeAudio = document.getElementById('nativeAudioPlayer');
            if (nativeAudio && nativeAudio.src && !nativeAudio.paused) {
                const cur = nativeAudio.currentTime || 0;
                const dur = nativeAudio.duration || 0;

                currentTimeEl.textContent = formatTime(cur);
                if (dur > 0 && !isNaN(dur) && isFinite(dur)) {
                    totalDurationEl.textContent = formatTime(dur);
                    const pct = (cur / dur) * 100;
                    seekBar.value = pct;
                    updateSeekBarFill(pct);
                }
                return;
            }

            // 2. If YouTube Player is active
            if (ytPlayer && typeof ytPlayer.getCurrentTime === 'function') {
                try {
                    const cur = ytPlayer.getCurrentTime() || 0;
                    const dur = (typeof ytPlayer.getDuration === 'function') ? (ytPlayer.getDuration() || 0) : 0;

                    currentTimeEl.textContent = formatTime(cur);
                    if (dur > 0 && !isNaN(dur) && isFinite(dur)) {
                        totalDurationEl.textContent = formatTime(dur);
                        const pct = (cur / dur) * 100;
                        seekBar.value = pct;
                        updateSeekBarFill(pct);
                    }
                } catch(err) {}
            }
        }, 200);
    }

    function stopProgressTimer() {
        if (updateTimer) clearInterval(updateTimer);
    }

    // High-Resolution Thumbnail Transformer (Fixes low-res / blurry album cover images)
    function getHighResImage(url, youtubeId = '') {
        if (!url || url.trim() === '') {
            if (youtubeId) {
                return `https://i.ytimg.com/vi/${encodeURIComponent(youtubeId)}/hqdefault.jpg`;
            }
            return 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=800&auto=format&fit=crop&q=80';
        }
        return url.replace(/=w\d+-h\d+/g, '=w544-h544')
                  .replace(/=s\d+/g, '=s544');
    }

    // =========================================================================
    // REAL-TIME VIBEMUSIC LIBRARY & FAVORITES STORE (Zero-refresh reactivity)
    // =========================================================================
    const DEFAULT_LIKED_SONGS = [
        { title: '夜に駆ける (Racing Into The Night)', artist: 'YOASOBI', cover: 'https://yt3.googleusercontent.com/-smFMOtNB5Zu8EINwbq_FQUXbBp2mguY2-w0MLxcVU0-osix9gV6IF3IuIBkeWlhck8RBQ9shgKCfDw=w800-h800-l90-rj', duration: '04:22', ytid: 'by4SYYWlhEs' },
        { title: 'アイドル (Idol)', artist: 'YOASOBI', cover: 'https://yt3.googleusercontent.com/AjWNrfzz6BqjRL5diZ-bPxFqGOsNk20xS6jcqoQWpNGWdch404mDWKVBkl4s9n74aLjXJWgldqm3Dc8=w800-h800-l90-rj', duration: '03:34', ytid: 'ZRtdQ81jPUQ' },
        { title: '怪物 (Monster)', artist: 'YOASOBI', cover: 'https://yt3.googleusercontent.com/CS9aE9fPqjKPhj2VBlDPhTq15nZquoSIiT9W9AKBwnr_kkSKnTTYnHky1HmMLgtIfHzudKSlfqYU88wi=w800-h800-l90-rj', duration: '03:26', ytid: 'dy90tA3TT1c' }
    ];

    const DEFAULT_PLAYLISTS = [
        {
            id: 'fav-1',
            name: 'Favorit Saya',
            icon: '❤️',
            bg: 'from-rose-500 to-pink-600',
            songs: [
                { title: '夜に駆ける (Racing Into The Night)', artist: 'YOASOBI', cover: 'https://yt3.googleusercontent.com/-smFMOtNB5Zu8EINwbq_FQUXbBp2mguY2-w0MLxcVU0-osix9gV6IF3IuIBkeWlhck8RBQ9shgKCfDw=w800-h800-l90-rj', ytid: 'by4SYYWlhEs' },
                { title: 'アイドル (Idol)', artist: 'YOASOBI', cover: 'https://yt3.googleusercontent.com/AjWNrfzz6BqjRL5diZ-bPxFqGOsNk20xS6jcqoQWpNGWdch404mDWKVBkl4s9n74aLjXJWgldqm3Dc8=w800-h800-l90-rj', ytid: 'ZRtdQ81jPUQ' }
            ]
        },
        {
            id: 'pl-2',
            name: 'Night Vibe Playlist',
            icon: '🌙',
            bg: 'from-indigo-600 to-purple-800',
            songs: [
                { title: 'たぶん (Probably)', artist: 'YOASOBI', cover: 'https://yt3.googleusercontent.com/sSicL8DW8R3MvJHZTJXcnpVLePKSVyHRYl-GpBCOWzULQOqRut_C3nd2hpOYkpXFWE2xPIW--qY4hym1TA=w800-h800-l90-rj', ytid: 'rgNdeflYdYw' },
                { title: 'ハルカ (Haruka)', artist: 'YOASOBI', cover: 'https://yt3.googleusercontent.com/1MHUMxR-99XhjSFYzgOewhG32w91DIW7RTW90EEIh1CkPcMD2R5SNoajkt-24Hq6Zs2lPcgtMHdQZMxL1A=w800-h800-l90-rj', ytid: 'VoozNIvzEG8' }
            ]
        },
        {
            id: 'pl-3',
            name: 'Energi & Workout',
            icon: '⚡',
            bg: 'from-amber-500 to-orange-600',
            songs: [
                { title: 'Kick Back', artist: 'Kenshi Yonezu', cover: 'https://yt3.googleusercontent.com/NzNwvpFBVqnTcsoC68ryZidkX9c0e6yH0g5txpIpHIRT95iyK9KfEgIDWURm0NhVCqrDskVWEtsPCLZP=w800-h800-l90-rj', ytid: 'NMA_isZYsYQ' },
                { title: '怪物 (Monster)', artist: 'YOASOBI', cover: 'https://yt3.googleusercontent.com/CS9aE9fPqjKPhj2VBlDPhTq15nZquoSIiT9W9AKBwnr_kkSKnTTYnHky1HmMLgtIfHzudKSlfqYU88wi=w800-h800-l90-rj', ytid: 'dy90tA3TT1c' }
            ]
        },
        {
            id: 'pl-4',
            name: 'Chill & Relaxation',
            icon: '☕',
            bg: 'from-teal-600 to-emerald-800',
            songs: [
                { title: 'ハルカ (Haruka)', artist: 'YOASOBI', cover: 'https://yt3.googleusercontent.com/1MHUMxR-99XhjSFYzgOewhG32w91DIW7RTW90EEIh1CkPcMD2R5SNoajkt-24Hq6Zs2lPcgtMHdQZMxL1A=w800-h800-l90-rj', ytid: 'VoozNIvzEG8' },
                { title: 'Pretender', artist: 'Official HIGE DANdism', cover: 'https://yt3.googleusercontent.com/aixVDum8bIjxh-zawNsilqtKif-lH5ogu3B5eUMGp6BPilm5_iYJs5aon8gDUa5Cd5ec67lClIkEwoE6=w800-h800-l90-rj', ytid: '37W7Y2RRyiM' }
            ]
        }
    ];

    const DEFAULT_HISTORY = [
        { title: '夜に駆ける (Racing Into The Night)', artist: 'YOASOBI', time: '10 menit yang lalu', cover: 'https://yt3.googleusercontent.com/-smFMOtNB5Zu8EINwbq_FQUXbBp2mguY2-w0MLxcVU0-osix9gV6IF3IuIBkeWlhck8RBQ9shgKCfDw=w800-h800-l90-rj', ytid: 'by4SYYWlhEs' },
        { title: 'アイドル (Idol)', artist: 'YOASOBI', time: '35 menit yang lalu', cover: 'https://yt3.googleusercontent.com/AjWNrfzz6BqjRL5diZ-bPxFqGOsNk20xS6jcqoQWpNGWdch404mDWKVBkl4s9n74aLjXJWgldqm3Dc8=w800-h800-l90-rj', ytid: 'ZRtdQ81jPUQ' },
        { title: '怪物 (Monster)', artist: 'YOASOBI', time: '2 jam yang lalu', cover: 'https://yt3.googleusercontent.com/CS9aE9fPqjKPhj2VBlDPhTq15nZquoSIiT9W9AKBwnr_kkSKnTTYnHky1HmMLgtIfHzudKSlfqYU88wi=w800-h800-l90-rj', ytid: 'dy90tA3TT1c' },
        { title: 'ハルカ (Haruka)', artist: 'YOASOBI', time: 'Kemarin', cover: 'https://yt3.googleusercontent.com/1MHUMxR-99XhjSFYzgOewhG32w91DIW7RTW90EEIh1CkPcMD2R5SNoajkt-24Hq6Zs2lPcgtMHdQZMxL1A=w800-h800-l90-rj', ytid: 'VoozNIvzEG8' }
    ];

    window.vibeLibrary = {
        getLikedSongs: function() {
            const raw = localStorage.getItem('vibe_liked_songs');
            if (!raw) {
                localStorage.setItem('vibe_liked_songs', JSON.stringify(DEFAULT_LIKED_SONGS));
                return DEFAULT_LIKED_SONGS;
            }
            try { return JSON.parse(raw); } catch(e) { return DEFAULT_LIKED_SONGS; }
        },
        isLiked: function(title, ytid) {
            const list = this.getLikedSongs();
            return list.some(s => (ytid && s.ytid === ytid) || (title && s.title.toLowerCase() === title.toLowerCase()));
        },
        toggleLike: function(song) {
            if (!song || !song.title) return false;
            let list = this.getLikedSongs();
            const idx = list.findIndex(s => 
                (song.youtubeId && s.ytid === song.youtubeId) || 
                (song.ytid && s.ytid === song.ytid) || 
                (s.title.toLowerCase() === song.title.toLowerCase())
            );

            let likedNow = false;
            if (idx === -1) {
                list.unshift({
                    title: song.title,
                    artist: song.artist || 'Unknown Artist',
                    cover: song.coverUrl || song.cover || 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=800',
                    ytid: song.youtubeId || song.ytid || '',
                    duration: song.duration || '03:30',
                    addedAt: Date.now()
                });
                likedNow = true;
                showToast(`❤️ "${song.title}" ditambahkan ke Lagu Yang Disukai!`, '❤️');
            } else {
                list.splice(idx, 1);
                likedNow = false;
                showToast(`💔 Lagu dihapus dari Lagu Yang Disukai.`, '💔');
            }

            localStorage.setItem('vibe_liked_songs', JSON.stringify(list));
            this.syncPlayerLikeState(song.title, song.youtubeId || song.ytid);
            window.dispatchEvent(new CustomEvent('vibe:liked-changed', { detail: { list, likedNow, song } }));
            return likedNow;
        },
        syncPlayerLikeState: function(title, ytid) {
            const liked = this.isLiked(title, ytid);
            isLiked = liked;
            if (playerLikeBtn && likeHeartIcon) {
                if (liked) {
                    likeHeartIcon.setAttribute('fill', 'currentColor');
                    playerLikeBtn.classList.add('text-rose-500');
                    playerLikeBtn.classList.remove('text-zinc-500');
                } else {
                    likeHeartIcon.setAttribute('fill', 'none');
                    playerLikeBtn.classList.remove('text-rose-500');
                    playerLikeBtn.classList.add('text-zinc-500');
                }
            }
        },
        getPlaylists: function() {
            const raw = localStorage.getItem('vibe_playlists');
            if (!raw) {
                localStorage.setItem('vibe_playlists', JSON.stringify(DEFAULT_PLAYLISTS));
                return DEFAULT_PLAYLISTS;
            }
            try { return JSON.parse(raw); } catch(e) { return DEFAULT_PLAYLISTS; }
        },
        createPlaylist: function(name, description = '', initialSong = null) {
            const trimmed = (name || '').trim();
            if (!trimmed) return null;
            let playlists = this.getPlaylists();

            const icons = ['🎵', '🔥', '✨', '🎧', '🌙', '⚡', '☕', '🎸', '🌟'];
            const gradients = [
                'from-indigo-600 to-purple-800',
                'from-rose-500 to-pink-600',
                'from-amber-500 to-orange-600',
                'from-teal-600 to-emerald-800',
                'from-fuchsia-600 to-pink-700',
                'from-cyan-600 to-blue-800'
            ];

            const newPl = {
                id: 'pl-' + Date.now(),
                name: trimmed,
                description: description || '',
                icon: icons[Math.floor(Math.random() * icons.length)],
                bg: gradients[Math.floor(Math.random() * gradients.length)],
                songs: initialSong ? [{
                    title: initialSong.title,
                    artist: initialSong.artist || 'Unknown Artist',
                    cover: initialSong.coverUrl || initialSong.cover || '',
                    ytid: initialSong.youtubeId || initialSong.ytid || '',
                    duration: initialSong.duration || '03:30'
                }] : []
            };

            playlists.unshift(newPl);
            localStorage.setItem('vibe_playlists', JSON.stringify(playlists));
            showToast(`🎉 Playlist "${trimmed}" berhasil dibuat!`, '📁');
            window.dispatchEvent(new CustomEvent('vibe:playlists-changed', { detail: { playlists, newPl } }));
            return newPl;
        },
        addSongToPlaylist: function(playlistIdOrName, song) {
            if (!song || !song.title) return false;
            let playlists = this.getPlaylists();
            const pl = playlists.find(p => p.id === playlistIdOrName || p.name.toLowerCase() === playlistIdOrName.toLowerCase());
            if (!pl) return false;

            if (!pl.songs) pl.songs = [];
            const exists = pl.songs.some(s => (song.youtubeId && s.ytid === song.youtubeId) || (s.title.toLowerCase() === song.title.toLowerCase()));
            if (exists) {
                showToast(`ℹ️ Lagu sudah ada di playlist "${pl.name}".`, 'ℹ️');
                return true;
            }

            pl.songs.unshift({
                title: song.title,
                artist: song.artist || 'Unknown Artist',
                cover: song.coverUrl || song.cover || '',
                ytid: song.youtubeId || song.ytid || '',
                duration: song.duration || '03:30'
            });

            localStorage.setItem('vibe_playlists', JSON.stringify(playlists));
            showToast(`✨ "${song.title}" berhasil ditambahkan ke "${pl.name}"!`, '📁');
            window.dispatchEvent(new CustomEvent('vibe:playlists-changed', { detail: { playlists } }));
            return true;
        },
        deletePlaylist: function(playlistIdOrName) {
            let playlists = this.getPlaylists();
            playlists = playlists.filter(p => p.id !== playlistIdOrName && p.name !== playlistIdOrName);
            localStorage.setItem('vibe_playlists', JSON.stringify(playlists));
            showToast(`🗑️ Playlist dihapus.`, 'ℹ️');
            window.dispatchEvent(new CustomEvent('vibe:playlists-changed', { detail: { playlists } }));
        },
        getHistory: function() {
            const raw = localStorage.getItem('vibe_history');
            if (!raw) {
                localStorage.setItem('vibe_history', JSON.stringify(DEFAULT_HISTORY));
                return DEFAULT_HISTORY;
            }
            try { return JSON.parse(raw); } catch(e) { return DEFAULT_HISTORY; }
        },
        addHistory: function(song) {
            if (!song || !song.title) return;
            let history = this.getHistory();
            history = history.filter(h => h.title.toLowerCase() !== song.title.toLowerCase());
            history.unshift({
                title: song.title,
                artist: song.artist || 'Unknown Artist',
                cover: song.cover || song.coverUrl || '',
                ytid: song.ytid || song.youtubeId || '',
                time: 'Baru saja'
            });
            if (history.length > 25) history = history.slice(0, 25);
            localStorage.setItem('vibe_history', JSON.stringify(history));
            window.dispatchEvent(new CustomEvent('vibe:history-changed', { detail: { history } }));
        }
    };

    // Helper to trigger view updates across all pages
    window.vibeSyncLibraryPageViews = function() {
        if (typeof window.renderLikedSongs === 'function') window.renderLikedSongs();
        if (typeof window.renderPlaylists === 'function') window.renderPlaylists();
        if (typeof window.renderHistory === 'function') window.renderHistory();
        if (typeof window.renderHomePlaylists === 'function') window.renderHomePlaylists();
    };

    // Followed Artists Management System (Personalization Algorithm)
    window.followedArtists = JSON.parse(localStorage.getItem('followed_artists') || '[]');

    function isArtistFollowed(artistName) {
        if (!artistName) return false;
        return window.followedArtists.includes(artistName.trim());
    }

    function toggleFollowArtist() {
        if (!currentSongData || !currentSongData.artist) {
            showToast('Pilih lagu terlebih dahulu!', '⚠️');
            return;
        }

        const artist = currentSongData.artist.trim();
        const idx = window.followedArtists.indexOf(artist);

        if (idx === -1) {
            window.followedArtists.push(artist);
            localStorage.setItem('followed_artists', JSON.stringify(window.followedArtists));
            showToast(`✨ Anda sekarang mengikuti ${artist}! Beranda disesuaikan.`, '✅');
        } else {
            window.followedArtists.splice(idx, 1);
            localStorage.setItem('followed_artists', JSON.stringify(window.followedArtists));
            showToast(`Batal mengikuti ${artist}.`, 'ℹ️');
        }

        updateFollowButtons(artist);

        // Notify home page if recommendation refresh is available
        if (typeof window.refreshFollowedArtistSection === 'function') {
            window.refreshFollowedArtistSection();
        }
    }

    function updateFollowButtons(artist) {
        const followBtn = document.getElementById('followArtistBtn');
        const creditBtn = document.getElementById('creditFollowBtn');
        const isFollowed = isArtistFollowed(artist);

        [followBtn, creditBtn].forEach(btn => {
            if (!btn) return;
            if (isFollowed) {
                btn.textContent = '✓ FOLLOWING';
                btn.className = 'term-btn';
                btn.style.color = '#000';
                btn.style.background = '#00b32c';
                btn.style.borderColor = '#00b32c';
            } else {
                btn.textContent = 'FOLLOW';
                btn.className = 'term-btn';
                btn.style.color = '';
                btn.style.background = '';
                btn.style.borderColor = '';
            }
        });
    }

    function toggleRightSidebar() {
        const sidebar = document.getElementById('rightSidebar');
        const btn = document.getElementById('toggleRightSidebarBtn');
        if (sidebar) {
            sidebar.classList.toggle('hidden');
            if (btn) {
                btn.classList.toggle('bg-indigo-500/15');
                btn.classList.toggle('bg-zinc-800');
            }
        }
    }

    window.playSongFromBtn = function(btn) {
        if (!btn) return;
        const title = btn.getAttribute('data-title') || '';
        const artist = btn.getAttribute('data-artist') || '';
        const cover = btn.getAttribute('data-cover') || '';
        const ytid = btn.getAttribute('data-youtube-id') || '';
        window.playSong(title, artist, cover, ytid);
    };

    window.playSong = function(title, artist, coverUrl, youtubeId = '') {
        isFallbackAttempt = false;
        currentSongData = { title, artist, coverUrl, youtubeId };

        const nativeAudio = document.getElementById('nativeAudioPlayer');
        if (nativeAudio) {
            nativeAudio.pause();
            nativeAudio.removeAttribute('src');
            nativeAudio.load();
        }


        const cleanId = (youtubeId || '').trim();
        const highResCover = getHighResImage(coverUrl, cleanId);
        const ytFallbackThumb = cleanId ? `https://i.ytimg.com/vi/${encodeURIComponent(cleanId)}/hqdefault.jpg` : '';

        playerTitle.textContent = title || 'Unknown Title';
        playerArtist.textContent = artist || 'Unknown Artist';
        playerCover.onerror = ytFallbackThumb ? function() {
            playerCover.onerror = null;
            playerCover.src = ytFallbackThumb;
        } : null;
        playerCover.src = highResCover;

        // Update Right Sidebar Details
        const rightCover = document.getElementById('rightCover');
        const rightTitle = document.getElementById('rightTitle');
        const rightArtist = document.getElementById('rightArtist');
        const rightArtistName = document.getElementById('rightArtistName');
        const rightArtistBanner = document.getElementById('rightArtistBanner');
        const rightCreditArtist = document.getElementById('rightCreditArtist');
        const rightArtistBio = document.getElementById('rightArtistBio');

        if (rightCover) {
            rightCover.onerror = ytFallbackThumb ? function() {
                rightCover.onerror = null;
                rightCover.src = ytFallbackThumb;
            } : null;
            rightCover.src = highResCover;
        }
        if (rightTitle) rightTitle.textContent = title || 'Unknown Title';
        if (rightArtist) rightArtist.textContent = artist || 'Unknown Artist';
        if (rightArtistName) rightArtistName.querySelector('span').textContent = artist || 'Unknown Artist';
        if (rightCreditArtist) rightCreditArtist.textContent = artist || 'Unknown Artist';
        if (rightArtistBanner) rightArtistBanner.src = highResCover;
        if (rightArtistBio) {
            rightArtistBio.textContent = `${artist || 'Artis ini'} menyajikan karya musik terbaik dengan aransemen nada memukau yang didengarkan oleh jutaan pencinta musik.`;
        }

        updateFollowButtons(artist);

        // Sync Heart / Like status with reactive store
        window.vibeLibrary.syncPlayerLikeState(title, cleanId);

        // Record song to real-time history
        window.vibeLibrary.addHistory({
            title: title || 'Unknown Title',
            artist: artist || 'Unknown Artist',
            cover: highResCover,
            ytid: cleanId
        });

        // Add to queue if not present
        const existingIdx = window.playlistQueue.findIndex(item => item.youtubeId === cleanId && cleanId !== '');
        if (existingIdx !== -1) {
            window.currentTrackIndex = existingIdx;
        } else {
            window.playlistQueue.push({ title, artist, coverUrl: highResCover, youtubeId: cleanId });
            window.currentTrackIndex = window.playlistQueue.length - 1;
        }


        currentTimeEl.textContent = "0:00";
        totalDurationEl.textContent = "0:00";
        seekBar.value = 0;
        updateSeekBarFill(0);

        playIcon.classList.add('hidden');
        pauseIcon.classList.remove('hidden');

        if (cleanId !== '') {
            startNativeAudio(cleanId, title);
            if (typeof window.loadLyricsForSong === 'function' && window.location.pathname === '/lyrics') {
                window.loadLyricsForSong(currentSongData);
            }
        } else {
            // No youtubeId provided — search for the song via API to find a real videoId
            let cleanQuery = `${title} ${artist}`
                .replace(/Lagu Populer/gi, '')
                .replace(/Populer/gi, '')
                .replace(/\([^)]*\)/g, '')
                .replace(/\[[^\]]*\]/g, '')
                .trim();
            if (!cleanQuery) cleanQuery = artist || title || 'YOASOBI';

            showToast('🔍 Mencari lagu...', '🎵');

            fetch(`/search?q=${encodeURIComponent(cleanQuery)}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            })
            .then(res => res.json())
            .then(data => {
                if (data && data.results && data.results.length > 0) {
                    const found = data.results.find(item => item.youtube_id);
                    if (found && found.youtube_id) {
                        currentSongData.youtubeId = found.youtube_id;
                        // Update queue entry
                        if (window.playlistQueue[window.currentTrackIndex]) {
                            window.playlistQueue[window.currentTrackIndex].youtubeId = found.youtube_id;
                        }
                        if (found.thumbnail) {
                            const hrCover = getHighResImage(found.thumbnail);
                            playerCover.src = hrCover;
                            const rc = document.getElementById('rightCover');
                            if (rc) rc.src = hrCover;
                        }
                        startNativeAudio(found.youtube_id, title);
                        if (typeof window.loadLyricsForSong === 'function' && window.location.pathname === '/lyrics') {
                            window.loadLyricsForSong(currentSongData);
                        }
                        return;
                    }
                }
                showToast('⚠️ Lagu tidak ditemukan, silakan coba lagu lain.', '⚠️');
            })
            .catch(() => {
                showToast('⚠️ Gagal menemukan video, silakan coba lagu lain.', '⚠️');
            });
        }
    };

    function startNativeAudio(videoId, title = '') {
        const nativeAudio = document.getElementById('nativeAudioPlayer');
        if (!nativeAudio || !videoId) return;

        if (ytPlayer && typeof ytPlayer.pauseVideo === 'function') {
            try { ytPlayer.pauseVideo(); } catch(err) {}
        }

        nativeAudio.volume = volumeBar ? (volumeBar.value / 100) : 0.8;
        nativeAudio.src = `http://127.0.0.1:8001/audio/${encodeURIComponent(videoId)}`;

        nativeAudio.onerror = function(err) {
            console.warn('Native audio stream failed:', err);
            if (!isFallbackAttempt && isYtReady && ytPlayer && typeof ytPlayer.loadVideoById === 'function') {
                isFallbackAttempt = true;
                try {
                    ytPlayer.loadVideoById({ videoId: videoId, startSeconds: 0 });
                    ytPlayer.playVideo();
                    startProgressTimer();
                    return;
                } catch(e) {}
            }
            playIcon.classList.remove('hidden');
            pauseIcon.classList.add('hidden');
            showToast(`⚠️ Audio "${title || currentSongData?.title || ''}" tidak dapat diputar.`, '⚠️');
        };

        nativeAudio.ontimeupdate = function() {
            if (isSeeking) return;
            currentTimeEl.textContent = formatTime(nativeAudio.currentTime);
            totalDurationEl.textContent = formatTime(nativeAudio.duration);
            if (nativeAudio.duration > 0 && isFinite(nativeAudio.duration)) {
                const pct = (nativeAudio.currentTime / nativeAudio.duration) * 100;
                seekBar.value = pct;
                updateSeekBarFill(pct);
            }
        };

        nativeAudio.onended = function() {
            playNextTrack();
        };

        nativeAudio.play().then(() => {
            playIcon.classList.add('hidden');
            pauseIcon.classList.remove('hidden');
            startProgressTimer();
        }).catch(err => {
            console.warn('Native audio play error:', err);
        });
    }




    function playNextTrack() {
        if (isLooping) {
            if (ytPlayer && typeof ytPlayer.seekTo === 'function') {
                ytPlayer.seekTo(0);
                ytPlayer.playVideo();
                return;
            }
            const nativeAudio = document.getElementById('nativeAudioPlayer');
            if (nativeAudio && nativeAudio.src) {
                nativeAudio.currentTime = 0;
                nativeAudio.play();
                return;
            }
        }

        // If user has multiple songs queued and hasn't reached the end:
        if (window.playlistQueue.length > 1 && window.currentTrackIndex < window.playlistQueue.length - 1) {
            window.currentTrackIndex++;
            const track = window.playlistQueue[window.currentTrackIndex];
            if (track) {
                window.playSong(track.title, track.artist, track.coverUrl, track.youtubeId);
                return;
            }
        }

        // When Loop is OFF -> Pick a RANDOM song by the same/similar artist (NEVER repeat the same song!)
        const currentTitle = currentSongData ? currentSongData.title : '';
        const currentArtist = currentSongData ? currentSongData.artist : 'Artis';

        showToast(`📻 Memutar musik acak berikutnya (${currentArtist})...`, '🎵');

        const songPool = [
            { title: '夜に駆ける (Racing Into The Night)', artist: 'YOASOBI', cover: 'https://yt3.googleusercontent.com/-smFMOtNB5Zu8EINwbq_FQUXbBp2mguY2-w0MLxcVU0-osix9gV6IF3IuIBkeWlhck8RBQ9shgKCfDw=w800-h800-l90-rj', id: 'by4SYYWlhEs' },
            { title: 'アイドル (Idol)', artist: 'YOASOBI', cover: 'https://yt3.googleusercontent.com/AjWNrfzz6BqjRL5diZ-bPxFqGOsNk20xS6jcqoQWpNGWdch404mDWKVBkl4s9n74aLjXJWgldqm3Dc8=w800-h800-l90-rj', id: 'ZRtdQ81jPUQ' },
            { title: '怪物 (Monster)', artist: 'YOASOBI', cover: 'https://yt3.googleusercontent.com/CS9aE9fPqjKPhj2VBlDPhTq15nZquoSIiT9W9AKBwnr_kkSKnTTYnHky1HmMLgtIfHzudKSlfqYU88wi=w800-h800-l90-rj', id: 'dy90tA3TT1c' },
            { title: '群青 (Gunjou)', artist: 'YOASOBI', cover: 'https://yt3.googleusercontent.com/sSicL8DW8R3MvJHZTJXcnpVLePKSVyHRYl-GpBCOWzULQOqRut_C3nd2hpOYkpXFWE2xPIW--qY4hym1TA=w800-h800-l90-rj', id: 'dGZqpVCJP3k' },
            { title: '廻廻奇譚 (Kaikai Kitan)', artist: 'Eve', cover: 'https://yt3.googleusercontent.com/TsbW_LVdVZIjYX2SGGu0X5OxTnj-zZLYXUC66RRUfq94GW6iSuIQU6PVO64Z_pKp-ldWJ6YXVL2xvXEQbA=w800-h800-l90-rj', id: 'isY3rtuSsK8' },
            { title: 'Kick Back', artist: 'Kenshi Yonezu', cover: 'https://yt3.googleusercontent.com/NzNwvpFBVqnTcsoC68ryZidkX9c0e6yH0g5txpIpHIRT95iyK9KfEgIDWURm0NhVCqrDskVWEtsPCLZP=w800-h800-l90-rj', id: 'NMA_isZYsYQ' },
            { title: '残響散歌 (Zankyosanka)', artist: 'Aimer', cover: 'https://yt3.googleusercontent.com/WJsfqIlLhWYLspnYKvF2FXAxHb8j8bEwt7J9tM4Mi_gRikmiupb9T5XcXSwUr59FhxX7ZsYQ-PGFAw3T=w800-h800-l90-rj', id: 'd6NPs3OQIAU' },
            { title: 'たぶん (Probably)', artist: 'YOASOBI', cover: 'https://yt3.googleusercontent.com/sSicL8DW8R3MvJHZTJXcnpVLePKSVyHRYl-GpBCOWzULQOqRut_C3nd2hpOYkpXFWE2xPIW--qY4hym1TA=w800-h800-l90-rj', id: 'rgNdeflYdYw' },
            { title: '祝福 (The Blessing)', artist: 'YOASOBI', cover: 'https://yt3.googleusercontent.com/yZS5cGvyeDKPkCI5cmlD3p_O_CCjE4N6msFalbOEhuRytLta0QgzjPbJbzlh2KGzmEiG6sLafrzEf1Vx=w800-h800-l90-rj', id: '2eNEQ0cQtkI' },
            { title: '勇者 (Yuusha)', artist: 'YOASOBI', cover: 'https://yt3.googleusercontent.com/EZ56u4kGKYrWetlA-SVcWGtOSH9BbdJ5-PSWZFnt7FsIYWO6CWOTvbtuHln-ezY-rn8GdOELKnKm3p20=w800-h800-l90-rj', id: 'M4-XU0a2hf0' },
            { title: 'ハルカ (Haruka)', artist: 'YOASOBI', cover: 'https://yt3.googleusercontent.com/1MHUMxR-99XhjSFYzgOewhG32w91DIW7RTW90EEIh1CkPcMD2R5SNoajkt-24Hq6Zs2lPcgtMHdQZMxL1A=w800-h800-l90-rj', id: 'VoozNIvzEG8' },
            { title: 'Pretender', artist: 'Official HIGE DANdism', cover: 'https://yt3.googleusercontent.com/aixVDum8bIjxh-zawNsilqtKif-lH5ogu3B5eUMGp6BPilm5_iYJs5aon8gDUa5Cd5ec67lClIkEwoE6=w800-h800-l90-rj', id: '37W7Y2RRyiM' }
        ];

        // Filter out current song so it NEVER loops when loop is OFF!
        const differentSongs = songPool.filter(s => s.title.toLowerCase() !== currentTitle.toLowerCase());
        const chosen = differentSongs[Math.floor(Math.random() * differentSongs.length)] || songPool[0];

        window.playSong(chosen.title, chosen.artist, chosen.cover, chosen.id);
    }



    function playPrevTrack() {
        if (window.playlistQueue.length === 0) return;

        if (ytPlayer && typeof ytPlayer.getCurrentTime === 'function' && ytPlayer.getCurrentTime() > 5) {
            ytPlayer.seekTo(0);
            return;
        }

        window.currentTrackIndex--;
        if (window.currentTrackIndex < 0) {
            window.currentTrackIndex = 0;
        }

        const track = window.playlistQueue[window.currentTrackIndex];
        if (track) {
            window.playSong(track.title, track.artist, track.coverUrl, track.youtubeId);
        }
    }

    // PLAY / PAUSE CONTROLLER (TOGGLE PLAY/PAUSE ICON AND VIDEO STATE)
    playPauseBtn.addEventListener('click', () => {
        const nativeAudio = document.getElementById('nativeAudioPlayer');
        if (nativeAudio && nativeAudio.src && !nativeAudio.paused) {
            nativeAudio.pause();
            playIcon.classList.remove('hidden');
            pauseIcon.classList.add('hidden');
            return;
        } else if (nativeAudio && nativeAudio.src && nativeAudio.paused) {
            nativeAudio.play();
            playIcon.classList.add('hidden');
            pauseIcon.classList.remove('hidden');
            return;
        }

        if (!ytPlayer) return;

        let isPlaying = false;
        if (typeof ytPlayer.getPlayerState === 'function') {
            const state = ytPlayer.getPlayerState();
            isPlaying = (state === YT.PlayerState.PLAYING || state === 1);
        } else {
            isPlaying = !playIcon.classList.contains('hidden');
        }

        if (isPlaying) {
            if (typeof ytPlayer.pauseVideo === 'function') ytPlayer.pauseVideo();
            playIcon.classList.remove('hidden');
            pauseIcon.classList.add('hidden');
            stopProgressTimer();
        } else {
            if (typeof ytPlayer.playVideo === 'function') ytPlayer.playVideo();
            playIcon.classList.add('hidden');
            pauseIcon.classList.remove('hidden');
            startProgressTimer();
        }
    });


    // SEEKBAR DRAG / SEEK CONTROLLER
    seekBar.addEventListener('mousedown', () => { isSeeking = true; });
    seekBar.addEventListener('touchstart', () => { isSeeking = true; }, { passive: true });

    seekBar.addEventListener('input', () => {
        isSeeking = true;
        const val = parseFloat(seekBar.value);
        updateSeekBarFill(val);

        const nativeAudio = document.getElementById('nativeAudioPlayer');
        if (nativeAudio && nativeAudio.src && nativeAudio.duration > 0) {
            const targetSec = (val / 100) * nativeAudio.duration;
            currentTimeEl.textContent = formatTime(targetSec);
            return;
        }
        if (ytPlayer && typeof ytPlayer.getDuration === 'function') {
            const dur = ytPlayer.getDuration();
            if (dur > 0) {
                const targetSec = (val / 100) * dur;
                currentTimeEl.textContent = formatTime(targetSec);
            }
        }
    });

    function commitSeek() {
        if (!isSeeking) return;
        const val = parseFloat(seekBar.value);
        updateSeekBarFill(val);

        const nativeAudio = document.getElementById('nativeAudioPlayer');
        if (nativeAudio && nativeAudio.src && nativeAudio.duration > 0) {
            nativeAudio.currentTime = (val / 100) * nativeAudio.duration;
            isSeeking = false;
            return;
        }
        if (ytPlayer && typeof ytPlayer.getDuration === 'function' && typeof ytPlayer.seekTo === 'function') {
            const dur = ytPlayer.getDuration();
            if (dur > 0) {
                const targetSec = (val / 100) * dur;
                ytPlayer.seekTo(targetSec, true);
            }
        }
        isSeeking = false;
    }

    seekBar.addEventListener('change', commitSeek);
    seekBar.addEventListener('mouseup', commitSeek);
    seekBar.addEventListener('touchend', commitSeek);

    // VOLUME CONTROLLER
    volumeBar.addEventListener('input', () => {
        updateVolumeBarFill(volumeBar.value);
        const nativeAudio = document.getElementById('nativeAudioPlayer');
        if (nativeAudio) {
            nativeAudio.volume = volumeBar.value / 100;
        }
        if (ytPlayer && typeof ytPlayer.setVolume === 'function') {
            ytPlayer.setVolume(volumeBar.value);
        }
    });

    // SKIP NEXT & PREVIOUS

    nextBtn.addEventListener('click', playNextTrack);
    prevBtn.addEventListener('click', playPrevTrack);

    // SHUFFLE TOGGLE
    shuffleBtn.addEventListener('click', () => {
        isShuffle = !isShuffle;
        if (isShuffle) {
            shuffleBtn.classList.add('text-indigo-400', 'bg-indigo-500/20');
            shuffleBtn.classList.remove('text-zinc-400');
            showToast('🔀 Putar Acak (Shuffle) Aktif');
        } else {
            shuffleBtn.classList.remove('text-indigo-400', 'bg-indigo-500/20');
            shuffleBtn.classList.add('text-zinc-400');
            showToast('Putar Acak Dimatikan');
        }
    });

    // DIRECT SINGLE-SONG LOOPING TOGGLE
    repeatBtn.addEventListener('click', () => {
        isLooping = !isLooping;
        if (isLooping) {
            repeatBtn.classList.add('text-indigo-400', 'bg-indigo-500/20');
            repeatBtn.classList.remove('text-zinc-400');
            repeatBadge.classList.remove('hidden');
            showToast('🔁 Single Song Loop Aktif', '🔁');
        } else {
            repeatBtn.classList.remove('text-indigo-400', 'bg-indigo-500/20');
            repeatBtn.classList.add('text-zinc-400');
            repeatBadge.classList.add('hidden');
            showToast('Looping Dimatikan', '⏹️');
        }
    });

    // LIKE / FAVORITE HEART BUTTON TOGGLE (REAL-TIME REACTIVE)
    playerLikeBtn.addEventListener('click', () => {
        if (!currentSongData || !currentSongData.title) {
            showToast('Pilih lagu terlebih dahulu!', '⚠️');
            return;
        }

        window.vibeLibrary.toggleLike(currentSongData);
    });

    // (seekbar and volume handlers are defined above)

    // MODAL ADD TO PLAYLIST LOGIC (REAL-TIME REACTIVE)
    function openAddToPlaylistModal() {
        if (!currentSongData || !currentSongData.title) {
            showToast('Pilih lagu terlebih dahulu!', '⚠️');
            return;
        }

        document.getElementById('modalTrackTitle').textContent = currentSongData.title;
        document.getElementById('modalTrackArtist').textContent = currentSongData.artist || 'Unknown Artist';
        if (currentSongData.coverUrl) {
            document.getElementById('modalTrackCover').src = currentSongData.coverUrl;
        }

        renderModalPlaylistList();

        const modal = document.getElementById('addToPlaylistModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function renderModalPlaylistList() {
        const list = document.getElementById('existingPlaylistsList');
        if (!list) return;

        const playlists = window.vibeLibrary.getPlaylists();
        if (playlists.length === 0) {
            list.innerHTML = `
                <div class="p-4 text-center text-zinc-500 text-xs">
                    Belum ada playlist. Buat playlist baru di bawah ini!
                </div>
            `;
            return;
        }

        list.innerHTML = '';
        playlists.forEach(pl => {
            const count = pl.songs ? pl.songs.length : 0;
            const alreadyIn = currentSongData && pl.songs && pl.songs.some(s => 
                (currentSongData.youtubeId && s.ytid === currentSongData.youtubeId) || 
                (s.title.toLowerCase() === currentSongData.title.toLowerCase())
            );

            const safeName = pl.name.replace(/'/g, "\\'");
            const item = document.createElement('div');
            item.className = 'bg-zinc-950/80 p-3 rounded-xl flex items-center justify-between border border-zinc-800/60 hover:border-indigo-500/40 transition';
            item.innerHTML = `
                <div class="flex items-center gap-3 min-w-0 pr-2">
                    <span class="text-lg shrink-0">${pl.icon || '📁'}</span>
                    <div class="min-w-0">
                        <h5 class="text-xs font-bold text-white truncate">${pl.name}</h5>
                        <p class="text-[10px] text-zinc-400">${count} lagu</p>
                    </div>
                </div>
                <button onclick="addTrackToExistingPlaylist('${safeName}')" 
                        class="px-3 py-1.5 rounded-lg text-xs font-bold transition shrink-0 ${alreadyIn ? 'bg-zinc-800 text-zinc-400 cursor-default' : 'bg-indigo-600 hover:bg-indigo-500 text-white shadow-md'}">
                    ${alreadyIn ? '✓ Tersimpan' : '+ Tambahkan'}
                </button>
            `;
            list.appendChild(item);
        });
    }

    function closeAddToPlaylistModal() {
        const modal = document.getElementById('addToPlaylistModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.getElementById('newPlaylistInlineForm').classList.add('hidden');
    }

    function addTrackToExistingPlaylist(playlistName) {
        if (!currentSongData) return;
        window.vibeLibrary.addSongToPlaylist(playlistName, currentSongData);
        closeAddToPlaylistModal();
    }

    function toggleNewPlaylistForm() {
        const form = document.getElementById('newPlaylistInlineForm');
        form.classList.toggle('hidden');
    }

    function handleCreateAndAddPlaylist(e) {
        e.preventDefault();
        const input = document.getElementById('newPlaylistNameInput');
        const newName = input.value.trim();
        if (!newName || !currentSongData) return;

        window.vibeLibrary.createPlaylist(newName, '', currentSongData);
        input.value = '';
        toggleNewPlaylistForm();
        closeAddToPlaylistModal();
    }

    // Expose playlist modal functions globally
    window.openAddToPlaylistModal = openAddToPlaylistModal;
    window.closeAddToPlaylistModal = closeAddToPlaylistModal;
    window.addTrackToExistingPlaylist = addTrackToExistingPlaylist;
    window.openAddToPlaylistModalWithSong = function(title, artist, coverUrl, youtubeId, duration) {
        currentSongData = {
            title: title,
            artist: artist,
            coverUrl: coverUrl,
            youtubeId: youtubeId,
            duration: duration || '03:30'
        };
        openAddToPlaylistModal();
    };

    // =========================================================================
    // SPA PERSISTENT PLAYBACK NAVIGATION ENGINE
    // Prevents full page reloads on internal link clicks so music never stops!
    // =========================================================================
    document.addEventListener('click', function(e) {
        const link = e.target.closest('a');
        if (!link) return;

        const href = link.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('javascript:') || link.hasAttribute('target') || link.hasAttribute('download')) {
            return;
        }

        // Check if link is an internal site URL
        const targetUrl = new URL(href, window.location.origin);
        if (targetUrl.origin === window.location.origin) {
            e.preventDefault();
            spaNavigateTo(targetUrl.href);
        }
    });

    // Handle form submissions (like search bar or room join) via SPA fetch
    document.addEventListener('submit', function(e) {
        const form = e.target;
        if (form.id === 'newPlaylistInlineForm' || form.hasAttribute('onsubmit')) return;

        const formAction = new URL(form.action || window.location.href, window.location.origin);
        if (formAction.origin === window.location.origin && form.method.toUpperCase() === 'GET') {
            e.preventDefault();
            const formData = new FormData(form);
            const params = new URLSearchParams();
            for (const [key, val] of formData.entries()) {
                if (val) params.set(key, val);
            }
            const fullUrl = formAction.pathname + '?' + params.toString();
            spaNavigateTo(fullUrl);
        }
    });

    window.addEventListener('popstate', function() {
        spaLoadContent(window.location.href, false);
    });

    function spaNavigateTo(url) {
        spaLoadContent(url, true);
    }

    function spaLoadContent(url, pushState = true) {
        const progressBar = document.getElementById('spaProgressBar');
        const targetContainer = document.getElementById('pageContentContainer');

        if (progressBar) progressBar.style.width = '60%';
        if (targetContainer) targetContainer.style.opacity = '0.5';

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.text())
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');

            const newContent = doc.getElementById('pageContentContainer');

            if (newContent && targetContainer) {
                targetContainer.innerHTML = newContent.innerHTML;
            } else {
                window.location.href = url;
                return;
            }

            if (doc.title) {
                document.title = doc.title;
            }

            if (pushState) {
                history.pushState(null, '', url);
            }

            // Sync topbar input with query string
            const topbarInput = document.querySelector('header input[name="q"]');
            const searchUrlParams = new URLSearchParams(new URL(url, window.location.origin).search);
            if (topbarInput) {
                topbarInput.value = searchUrlParams.get('q') || '';
            }

            // Update sidebar active link highlights
            spaUpdateSidebarActive(url);

            // Execute any embedded scripts in the newly loaded content
            if (targetContainer) {
                const scripts = targetContainer.querySelectorAll('script');
                scripts.forEach(oldScript => {
                    const newScript = document.createElement('script');
                    Array.from(oldScript.attributes).forEach(attr => newScript.setAttribute(attr.name, attr.value));
                    newScript.appendChild(document.createTextNode(oldScript.innerHTML));
                    oldScript.parentNode.replaceChild(newScript, oldScript);
                });
            }

            // Sync reactive library and playlist components on the loaded page
            if (typeof window.vibeSyncLibraryPageViews === 'function') {
                window.vibeSyncLibraryPageViews();
            }

            // Reset scroll position of main content container
            const mainEl = document.querySelector('main');
            if (mainEl) mainEl.scrollTop = 0;

            if (progressBar) progressBar.style.width = '100%';
            if (targetContainer) targetContainer.style.opacity = '1';
            setTimeout(() => { if (progressBar) progressBar.style.width = '0%'; }, 300);
        })
        .catch(err => {
            console.error('SPA Navigation fallback:', err);
            window.location.href = url;
        });
    }


    window.getCurrentSongData = function() {
        return currentSongData;
    };

    window.openLyricsPage = function() {
        if (window.location.pathname === '/lyrics') {
            if (window.history.length > 1) {
                window.history.back();
            } else {
                spaNavigateTo("{{ route('music.home') }}");
            }
            return;
        }
        const params = new URLSearchParams();
        if (currentSongData) {
            if (currentSongData.youtubeId) params.set('v', currentSongData.youtubeId);
            if (currentSongData.title) params.set('title', currentSongData.title);
            if (currentSongData.artist) params.set('artist', currentSongData.artist);
            if (currentSongData.coverUrl) params.set('cover', currentSongData.coverUrl);
        }
        const qs = params.toString();
        spaNavigateTo("{{ route('music.lyrics') }}" + (qs ? '?' + qs : ''));
    };

    function spaUpdateSidebarActive(url) {
        const currentPath = new URL(url, window.location.origin).pathname;
        const lyricsBtn = document.getElementById('lyricsToggleBtn');
        if (lyricsBtn) {
            if (currentPath === '/lyrics') {
                lyricsBtn.style.background = '#00ff41';
                lyricsBtn.style.color = '#000';
                lyricsBtn.style.borderColor = '#00ff41';
            } else {
                lyricsBtn.style.background = '';
                lyricsBtn.style.color = '';
                lyricsBtn.style.borderColor = '';
            }
        }
        document.querySelectorAll('aside nav a').forEach(a => {
            const href = a.getAttribute('href');
            if (!href) return;
            const linkPath = new URL(href, window.location.origin).pathname;

            if (linkPath === currentPath) {
                a.className = 'term-nav-item active';
                const arrow = a.querySelector('span:first-child');
                if (arrow) arrow.textContent = '>>';
            } else {
                a.className = 'term-nav-item';
                const arrow = a.querySelector('span:first-child');
                if (arrow) arrow.textContent = ' >';
            }
        });
    }

    // =========================================================================
    // LIVE SEARCH AUTOCOMPLETE DROPDOWN (NO ENTER REQUIRED)
    // =========================================================================
    (function initLiveSearchDropdown() {
        const searchInput = document.getElementById('topbarSearchInput');
        const dropdown = document.getElementById('topbarSearchDropdown');
        const searchForm = document.getElementById('topbarSearchForm');
        if (!searchInput || !dropdown) return;

        let debounceTimer = null;
        let abortController = null;
        let currentItems = [];
        let selectedIndex = -1;

        function hideDropdown() {
            dropdown.classList.add('hidden');
            selectedIndex = -1;
        }

        function formatDur(sec) {
            if (!sec || isNaN(sec)) return '';
            const m = Math.floor(sec / 60);
            const s = Math.floor(sec % 60);
            return `${m}:${s < 10 ? '0' : ''}${s}`;
        }

        function updateSelectionHighlight() {
            const rows = dropdown.querySelectorAll('[data-search-idx]');
            rows.forEach((row, idx) => {
                if (idx === selectedIndex) {
                    row.style.background = '#001a08';
                    row.style.borderLeft = '2px solid #00ff41';
                } else {
                    row.style.background = 'transparent';
                    row.style.borderLeft = '2px solid transparent';
                }
            });
        }

        function renderDropdown(query, results, isLoading = false) {
            if (isLoading) {
                dropdown.innerHTML = `<div class="px-3 py-3 text-[10px]" style="color:#2a6e30;">[SEARCHING] "${query}"...</div>`;
                dropdown.classList.remove('hidden');
                return;
            }

            if (!results || results.length === 0) {
                dropdown.innerHTML = `<div class="px-3 py-3 text-[10px]" style="color:#2a6e30;">Tidak ada lagu ditemukan untuk "${query}".</div>`;
                dropdown.classList.remove('hidden');
                return;
            }

            currentItems = results.slice(0, 6);
            selectedIndex = -1;
            dropdown.innerHTML = '';

            currentItems.forEach((item, idx) => {
                const title = item.title || 'Unknown Title';
                const artist = item.artist || 'Unknown Artist';
                const ytid = item.youtube_id || '';
                const ytThumb = ytid ? `https://i.ytimg.com/vi/${encodeURIComponent(ytid)}/hqdefault.jpg` : '';
                const cover = item.thumbnail || ytThumb || 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=150';
                const durText = formatDur(item.duration);

                const row = document.createElement('div');
                row.setAttribute('data-search-idx', idx);
                row.className = 'flex items-center gap-2.5 px-3 py-2 cursor-pointer transition-colors';
                row.style.borderBottom = '1px solid #1c4020';
                row.style.borderLeft = '2px solid transparent';

                row.onmouseenter = () => {
                    selectedIndex = idx;
                    updateSelectionHighlight();
                };
                row.onmouseleave = () => {
                    row.style.background = 'transparent';
                    row.style.borderLeft = '2px solid transparent';
                };
                row.onclick = (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    hideDropdown();
                    window.playSong(title, artist, cover, ytid);
                };

                const img = document.createElement('img');
                img.src = cover;
                img.alt = title;
                img.setAttribute('referrerpolicy', 'no-referrer');
                img.className = 'w-9 h-9 object-cover flex-shrink-0 term-cover';
                img.style.border = '1px solid #1c4020';
                img.onerror = function() {
                    img.onerror = null;
                    if (ytThumb) img.src = ytThumb;
                };

                const meta = document.createElement('div');
                meta.className = 'flex-1 min-w-0';

                const tEl = document.createElement('div');
                tEl.className = 'text-[11px] font-bold truncate';
                tEl.style.color = '#00ff41';
                tEl.textContent = title;

                const aEl = document.createElement('div');
                aEl.className = 'text-[9px] truncate';
                aEl.style.color = '#2a6e30';
                aEl.textContent = durText ? `${artist} • ${durText}` : artist;

                meta.appendChild(tEl);
                meta.appendChild(aEl);

                const playBadge = document.createElement('span');
                playBadge.className = 'text-[10px] px-1.5 py-0.5 flex-shrink-0';
                playBadge.style.color = '#00ff41';
                playBadge.textContent = '▶';

                row.appendChild(img);
                row.appendChild(meta);
                row.appendChild(playBadge);
                dropdown.appendChild(row);
            });

            const footer = document.createElement('div');
            footer.className = 'px-3 py-1.5 text-[9px] cursor-pointer text-center transition-colors';
            footer.style.color = '#2a6e30';
            footer.style.background = '#020402';
            footer.textContent = `Lihat semua hasil untuk "${query}" →`;
            footer.onmouseenter = () => { footer.style.color = '#00ff41'; };
            footer.onmouseleave = () => { footer.style.color = '#2a6e30'; };
            footer.onclick = (e) => {
                e.preventDefault();
                hideDropdown();
                spaNavigateTo("{{ route('music.search') }}?q=" + encodeURIComponent(query));
            };
            dropdown.appendChild(footer);

            dropdown.classList.remove('hidden');
        }

        searchInput.addEventListener('input', () => {
            const q = searchInput.value.trim();
            if (debounceTimer) clearTimeout(debounceTimer);
            if (abortController) {
                abortController.abort();
                abortController = null;
            }

            if (q.length < 2) {
                currentItems = [];
                hideDropdown();
                return;
            }

            renderDropdown(q, [], true);

            debounceTimer = setTimeout(async () => {
                abortController = new AbortController();
                try {
                    const res = await fetch(`/search?q=${encodeURIComponent(q)}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        signal: abortController.signal
                    });
                    const data = await res.json();
                    if (searchInput.value.trim() === q) {
                        renderDropdown(q, data.results || [], false);
                    }
                } catch (err) {
                    if (err.name !== 'AbortError') {
                        hideDropdown();
                    }
                }
            }, 300);
        });

        searchInput.addEventListener('keydown', (e) => {
            if (dropdown.classList.contains('hidden') || !currentItems.length) return;

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                selectedIndex = (selectedIndex + 1) % currentItems.length;
                updateSelectionHighlight();
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                selectedIndex = (selectedIndex - 1 + currentItems.length) % currentItems.length;
                updateSelectionHighlight();
            } else if (e.key === 'Escape') {
                hideDropdown();
            } else if (e.key === 'Enter' && selectedIndex >= 0 && currentItems[selectedIndex]) {
                e.preventDefault();
                const item = currentItems[selectedIndex];
                const cover = item.thumbnail || (item.youtube_id ? `https://i.ytimg.com/vi/${encodeURIComponent(item.youtube_id)}/hqdefault.jpg` : '');
                hideDropdown();
                window.playSong(item.title || '', item.artist || '', cover, item.youtube_id || '');
            }
        });

        searchInput.addEventListener('focus', () => {
            if (searchInput.value.trim().length >= 2 && currentItems.length > 0) {
                dropdown.classList.remove('hidden');
            }
        });

        if (searchForm) {
            searchForm.addEventListener('submit', () => {
                hideDropdown();
            });
        }

        document.addEventListener('click', (e) => {
            if (!e.target.closest('#topbarSearchForm')) {
                hideDropdown();
            }
        });
    })();

    // Flash session toast triggers
    document.addEventListener('DOMContentLoaded', () => {
        @if(session('success'))
            showToast("{{ addslashes(session('success')) }}", '✅');
        @elseif(session('error'))
            showToast("{{ addslashes(session('error')) }}", '⚠️');
        @elseif(session('info'))
            showToast("{{ addslashes(session('info')) }}", 'ℹ️');
        @endif
    });
</script>

@stack('scripts')
</body>
</html>