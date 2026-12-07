from fastapi import FastAPI, HTTPException, Request
from fastapi.responses import StreamingResponse
from fastapi.middleware.cors import CORSMiddleware
from ytmusicapi import YTMusic
import time
import re
import requests
import urllib3
import yt_dlp
import pykakasi

urllib3.disable_warnings(urllib3.exceptions.InsecureRequestWarning)
kks = pykakasi.kakasi()


def to_romaji(text: str) -> str:
    if not text:
        return ""
    out_lines = []
    for line in text.splitlines():
        if not line.strip():
            out_lines.append("")
            continue
        parts = [item["hepburn"] for item in kks.convert(line) if item.get("hepburn")]
        joined = re.sub(r"\s+", " ", " ".join(parts)).strip()
        out_lines.append(joined)
    return "\n".join(out_lines)

app = FastAPI(
    title="Music YouTube Music Service",
    version="1.0.0"
)

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# Global YTMusic instance (Fixes /songs/{youtube_id} NameError)
yt = YTMusic()

search_cache = {}
CACHE_TTL = 300  # 5 minutes fresh cache

stream_cache = {}
STREAM_CACHE_TTL = 1800  # 30 minutes stream URL cache

lyrics_cache = {}
LYRICS_CACHE_TTL = 3600  # 1 hour lyrics cache


@app.get("/")
def home():
    return {
        "message": "YouTube Music Service berjalan."
    }


@app.get("/clear")
def clear_all_cache():
    global search_cache
    search_cache = {}
    return {"status": "Cache Python berhasil dibersihkan."}


def get_yt_results(q: str):
    try:
        yt_client = YTMusic()
        # Always prioritize 'songs' filter to return genuine songs instead of interviews or playlists
        res = yt_client.search(q, filter="songs")
        if res and len(res) > 0:
            return res
        return yt_client.search(q)
    except Exception:
        try:
            yt_client = YTMusic()
            return yt_client.search(q)
        except Exception:
            return []


@app.get("/search")
def search(q: str):
    q_clean = q.strip().lower()
    if not q_clean:
        raise HTTPException(
            status_code=400,
            detail="Query pencarian tidak boleh kosong."
        )

    now = time.time()
    if q_clean in search_cache:
        cached_data, timestamp = search_cache[q_clean]
        if now - timestamp < CACHE_TTL:
            return {
                "query": q,
                "results": cached_data,
                "cached": True
            }

    try:
        results = get_yt_results(q)

        songs = []

        for item in results:
            # Skip items without a videoId (artist cards, album cards, playlist cards)
            video_id = item.get("videoId")
            if not video_id:
                continue

            # Extract artist name cleanly
            artist_name = None
            if item.get("artists"):
                artist_names = [a.get("name") for a in item.get("artists") if isinstance(a, dict) and a.get("name")]
                if artist_names:
                    artist_name = ", ".join(artist_names)
                elif isinstance(item.get("artists"), list) and len(item.get("artists")) > 0 and isinstance(item.get("artists")[0], str):
                    artist_name = item.get("artists")[0]

            album_name = None
            if isinstance(item.get("album"), dict):
                album_name = item.get("album", {}).get("name")
            elif isinstance(item.get("album"), str):
                album_name = item.get("album")

            thumbnail_url = None
            if item.get("thumbnails"):
                thumbnail_url = item.get("thumbnails")[-1].get("url")

            songs.append({
                "youtube_id": video_id,
                "title": item.get("title"),
                "artist": artist_name,
                "album": album_name,
                "thumbnail": thumbnail_url,
                "duration": item.get("duration_seconds"),
            })

        search_cache[q_clean] = (songs, now)

        return {
            "query": q,
            "results": songs,
            "cached": False
        }

    except Exception as e:
        if q_clean in search_cache:
            return {
                "query": q,
                "results": search_cache[q_clean][0],
                "stale": True
            }
        raise HTTPException(
            status_code=500,
            detail=str(e)
        )


@app.get("/songs/{youtube_id}")
def song_detail(youtube_id: str):
    try:
        result = yt.get_song(youtube_id)

        video_details = result.get("videoDetails", {})

        return {
            "youtube_id": youtube_id,

            "title": video_details.get("title"),

            "artist": video_details.get("author"),

            "duration": (
                int(video_details["lengthSeconds"])
                if video_details.get("lengthSeconds")
                else None
            ),
        }

    except Exception as e:
        raise HTTPException(
            status_code=500,
            detail=str(e)
        )


LRC_LINE_RE = re.compile(r"\[(\d{1,3}):(\d{2})(?:\.(\d{1,3}))?\]")


def parse_lrc_lyrics(lrc_text: str):
    parsed = []
    for raw_line in lrc_text.splitlines():
        matches = list(LRC_LINE_RE.finditer(raw_line))
        if not matches:
            continue
        lyric_part = raw_line[matches[-1].end():].strip()
        for m in matches:
            mins = int(m.group(1))
            secs = int(m.group(2))
            frac_str = m.group(3) or "0"
            if len(frac_str) == 1:
                ms = int(frac_str) * 100
            elif len(frac_str) == 2:
                ms = int(frac_str) * 10
            else:
                ms = int(frac_str[:3])
            start_ms = (mins * 60 + secs) * 1000 + ms
            text = lyric_part if lyric_part else "♪"
            parsed.append({
                "text": text,
                "romaji": to_romaji(text) if lyric_part else "♪",
                "start_time": start_ms,
                "end_time": start_ms + 3000,
            })
    parsed.sort(key=lambda x: x["start_time"])
    for i in range(len(parsed) - 1):
        parsed[i]["end_time"] = parsed[i + 1]["start_time"]
    return parsed


def fetch_lrclib_synced(title: str, artist: str, duration: int = 0):
    clean_title = re.sub(r"\([^)]*\)|\[[^\]]*\]", "", title or "").replace("！", "!").replace("？", "?").strip()
    clean_artist = re.sub(r"\s*-\s*Topic$", "", artist or "", flags=re.IGNORECASE).strip()

    title_variants = [clean_title]
    if " - " in clean_title:
        parts = [p.strip() for p in clean_title.split(" - ") if p.strip()]
        title_variants.extend(parts)
    # Deduplicate while preserving order
    title_variants = list(dict.fromkeys([t for t in title_variants if t]))

    try:
        # 1. Exact match via /api/get for each title variant
        if clean_artist:
            for t_var in title_variants:
                params = {"track_name": t_var, "artist_name": clean_artist}
                if duration > 0:
                    params["duration"] = duration
                r = requests.get("https://lrclib.net/api/get", params=params, timeout=6, verify=False)
                if r.status_code == 200:
                    item = r.json()
                    if item.get("syncedLyrics"):
                        return item

        # 2. Search fallback via /api/search
        for t_var in title_variants:
            query = f"{t_var} {clean_artist}".strip()
            if not query:
                continue
            r = requests.get("https://lrclib.net/api/search", params={"q": query}, timeout=6, verify=False)
            if r.status_code == 200:
                items = r.json()
                if isinstance(items, list):
                    synced_items = [it for it in items if it.get("syncedLyrics")]
                    if synced_items:
                        if duration > 0:
                            synced_items.sort(key=lambda it: abs((it.get("duration") or duration) - duration))
                        return synced_items[0]
                    plain_items = [it for it in items if it.get("plainLyrics")]
                    if plain_items:
                        return plain_items[0]
    except Exception as e:
        print("LRCLIB lookup error:", e)
    return None


@app.get("/lyrics/{youtube_id}")
def get_song_lyrics(youtube_id: str, title: str = "", artist: str = "", duration: int = 0):
    now = time.time()
    if youtube_id in lyrics_cache:
        cached_data, ts = lyrics_cache[youtube_id]
        if now - ts < LYRICS_CACHE_TTL:
            return cached_data

    try:
        yt_client = YTMusic()

        # Resolve metadata if not provided (needed for LRCLIB lookup)
        if not title or not artist:
            try:
                song_info = yt_client.get_song(youtube_id)
                vd = song_info.get("videoDetails", {}) if isinstance(song_info, dict) else {}
                title = title or vd.get("title", "")
                artist = artist or vd.get("author", "")
                if not duration and vd.get("lengthSeconds"):
                    duration = int(vd["lengthSeconds"])
            except Exception:
                pass

        # Step 1: Check ytmusicapi lyrics
        yt_plain_lyrics = None
        yt_source = None
        try:
            watch_playlist = yt_client.get_watch_playlist(youtube_id)
            lyrics_browse_id = watch_playlist.get("lyrics") if isinstance(watch_playlist, dict) else None
            if lyrics_browse_id:
                lyrics_data = yt_client.get_lyrics(lyrics_browse_id)
                if lyrics_data and lyrics_data.get("lyrics"):
                    has_timestamps = bool(lyrics_data.get("hasTimestamps", False))
                    raw_lyrics = lyrics_data.get("lyrics")
                    if has_timestamps and isinstance(raw_lyrics, list):
                        normalized_lines = []
                        for line in raw_lyrics:
                            if isinstance(line, dict):
                                line_text = line.get("text", "")
                                normalized_lines.append({
                                    "text": line_text,
                                    "romaji": to_romaji(line_text),
                                    "start_time": line.get("start_time", 0),
                                    "end_time": line.get("end_time", 0),
                                })
                            else:
                                line_text = getattr(line, "text", "")
                                normalized_lines.append({
                                    "text": line_text,
                                    "romaji": to_romaji(line_text),
                                    "start_time": getattr(line, "start_time", 0),
                                    "end_time": getattr(line, "end_time", 0),
                                })
                        payload = {
                            "youtube_id": youtube_id,
                            "available": True,
                            "lyrics": normalized_lines,
                            "romaji": None,
                            "hasTimestamps": True,
                            "source": lyrics_data.get("source") or "YouTube Music (Synced)",
                        }
                        lyrics_cache[youtube_id] = (payload, now)
                        return payload
                    else:
                        yt_plain_lyrics = str(raw_lyrics)
                        yt_source = lyrics_data.get("source")
        except Exception as e:
            print("YTMusic lyrics error:", e)

        # Step 2: Try LRCLIB for real millisecond-synced timestamps
        lrc_item = fetch_lrclib_synced(title, artist, duration)
        if lrc_item and lrc_item.get("syncedLyrics"):
            parsed_lines = parse_lrc_lyrics(lrc_item["syncedLyrics"])
            if parsed_lines:
                payload = {
                    "youtube_id": youtube_id,
                    "available": True,
                    "lyrics": parsed_lines,
                    "romaji": None,
                    "hasTimestamps": True,
                    "source": "LRCLIB (Synced)",
                }
                lyrics_cache[youtube_id] = (payload, now)
                return payload

        # Step 3: Fallback to plain lyrics (ytmusicapi or LRCLIB plainLyrics)
        plain_text = yt_plain_lyrics or (lrc_item.get("plainLyrics") if lrc_item else None)
        if plain_text:
            payload = {
                "youtube_id": youtube_id,
                "available": True,
                "lyrics": plain_text,
                "romaji": to_romaji(plain_text),
                "hasTimestamps": False,
                "source": yt_source or "LRCLIB (Unsynced)",
            }
            lyrics_cache[youtube_id] = (payload, now)
            return payload

        payload = {
            "youtube_id": youtube_id,
            "available": False,
            "lyrics": None,
            "romaji": None,
            "hasTimestamps": False,
            "source": None,
        }
        lyrics_cache[youtube_id] = (payload, now)
        return payload

    except Exception as e:
        raise HTTPException(
            status_code=500,
            detail=str(e)
        )


def extract_audio_stream(youtube_id: str, force_refresh: bool = False):
    now = time.time()
    if not force_refresh and youtube_id in stream_cache:
        cached = stream_cache[youtube_id]
        if now - cached["timestamp"] < STREAM_CACHE_TTL:
            return cached

    ydl_opts = {
        'format': 'bestaudio[ext=m4a]/bestaudio/best',
        'quiet': True,
        'no_warnings': True,
        'extract_flat': False,
        'noplaylist': True,
        'socket_timeout': 10,
        'nocheckcertificate': True,
    }
    url = f"https://www.youtube.com/watch?v={youtube_id}"
    with yt_dlp.YoutubeDL(ydl_opts) as ydl:
        info = ydl.extract_info(url, download=False)
        stream_url = info.get('url')
        if not stream_url:
            raise HTTPException(status_code=404, detail="Audio stream not found")

        data = {
            "youtube_id": youtube_id,
            "stream_url": stream_url,
            "title": info.get("title"),
            "uploader": info.get("uploader"),
            "ext": info.get("ext", "m4a"),
            "http_headers": info.get("http_headers") or {},
            "timestamp": now,
        }
        stream_cache[youtube_id] = data
        return data


@app.get("/stream/{youtube_id}")
def get_stream(youtube_id: str):
    try:
        data = extract_audio_stream(youtube_id)
        return {
            "youtube_id": data["youtube_id"],
            "stream_url": data["stream_url"],
            "title": data["title"],
            "uploader": data["uploader"],
        }
    except HTTPException:
        raise
    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))


@app.get("/audio/{youtube_id}")
def stream_audio(youtube_id: str, request: Request):
    try:
        data = extract_audio_stream(youtube_id)
        stream_url = data["stream_url"]

        req_headers = {
            'User-Agent': data["http_headers"].get(
                'User-Agent',
                'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
            )
        }
        range_header = request.headers.get("range")
        if range_header:
            req_headers["Range"] = range_header

        req = requests.get(stream_url, stream=True, headers=req_headers, timeout=15, verify=False)

        # If cached URL expired (403/410), refresh once
        if req.status_code in (403, 410):
            req.close()
            data = extract_audio_stream(youtube_id, force_refresh=True)
            stream_url = data["stream_url"]
            req = requests.get(stream_url, stream=True, headers=req_headers, timeout=15, verify=False)

        if req.status_code >= 400:
            req.close()
            raise HTTPException(status_code=req.status_code, detail="Upstream audio stream error")

        def iterfile():
            try:
                for chunk in req.iter_content(chunk_size=64 * 1024):
                    if chunk:
                        yield chunk
            finally:
                req.close()

        default_mime = "audio/mp4" if data.get("ext") == "m4a" else "audio/webm"
        content_type = req.headers.get("Content-Type", default_mime)

        response_headers = {
            "Accept-Ranges": "bytes",
            "Content-Type": content_type,
        }
        if req.headers.get("Content-Length"):
            response_headers["Content-Length"] = req.headers["Content-Length"]
        if req.headers.get("Content-Range"):
            response_headers["Content-Range"] = req.headers["Content-Range"]

        return StreamingResponse(
            iterfile(),
            status_code=req.status_code,
            media_type=content_type,
            headers=response_headers,
        )
    except HTTPException:
        raise
    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))