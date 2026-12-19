<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
@php
    $isDemoMode = (bool) ($demoMode ?? false);
    $personalization = $personalization ?? [
        'greeting' => 'Tamu Undangan',
        'cta' => 'Submit confirmation',
        'rsvp_hint' => 'Please confirm your attendance.',
    ];

    $groomName = $invitation->groom_name ?: 'John Doe';
    $brideName = $invitation->bride_name ?: 'Adinda Mawarni';
    $coupleName = trim($brideName . ' & ' . $groomName);
    $brideFirst = \Illuminate\Support\Str::before(trim($brideName), ' ') ?: $brideName;
    $groomFirst = \Illuminate\Support\Str::before(trim($groomName), ' ') ?: $groomName;
    $brideInitial = strtoupper(substr(trim($brideName), 0, 1) ?: 'A');
    $groomInitial = strtoupper(substr(trim($groomName), 0, 1) ?: 'J');

    $guestName = $guest->name ?? (request('to') ?: '');

    $storageUrl = static fn (?string $path): ?string => $path ? asset('storage/' . ltrim($path, '/')) : null;

    $coverPhoto = $storageUrl($invitation->cover_photo);
    $groomPhoto = $storageUrl($invitation->groom_photo) ?: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=700&q=80';
    $bridePhoto = $storageUrl($invitation->bride_photo) ?: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=700&q=80';
    $igStoryPhoto = $storageUrl($invitation->ig_story_photo);
    $musicUrl = $invitation->music_signed_url ?? $storageUrl($invitation->music_url);

    $fallbackStories = collect([
        (object) [
            'year' => '2023',
            'title' => 'The First Meet',
            'description' => 'Pertemuan sederhana yang menjadi awal cerita indah kami, tumbuh dari saling mengenal hingga saling memahami.',
            'photo_url' => 'https://images.unsplash.com/photo-1522673607200-164d1b6ce486?auto=format&fit=crop&w=700&q=80',
        ],
        (object) [
            'year' => '2025',
            'title' => 'The Proposal',
            'description' => 'Dengan niat tulus dan restu kedua keluarga, kami berjanji untuk melangkah bersama menuju babak baru.',
            'photo_url' => 'https://images.unsplash.com/photo-1515934751635-c81c6bc9a2d8?auto=format&fit=crop&w=700&q=80',
        ],
        (object) [
            'year' => '2027',
            'title' => 'Forever Begins',
            'description' => 'Hari yang dinanti telah tiba, menyatukan dua hati dalam ikatan suci pernikahan yang penuh berkah.',
            'photo_url' => 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=700&q=80',
        ],
    ]);
    $storyItems = ($invitation->loveStories && $invitation->loveStories->count() > 0)
        ? $invitation->loveStories->values()->map(function ($story, $idx) use ($storageUrl, $fallbackStories) {
            $fallbackImg = $fallbackStories->get($idx % $fallbackStories->count())->photo_url;
            return (object) [
                'year' => $story->year,
                'title' => $story->title,
                'description' => $story->description,
                'photo_url' => $storageUrl($story->photo_path) ?: $fallbackImg,
            ];
        })
        : $fallbackStories;

    $galleryPhotos = $invitation->photos ? $invitation->photos->values() : collect();
    $galleryUrlAt = static function (int $index) use ($galleryPhotos, $storageUrl): ?string {
        $photo = $galleryPhotos->get($index);
        return $photo ? $storageUrl($photo->file_path) : null;
    };

    $heroPhoto = $coverPhoto ?: ($galleryUrlAt(0) ?: null);
    $videoPosterPhoto = $galleryUrlAt(0) ?: $coverPhoto;
    $eventPhoto1 = $galleryUrlAt(1) ?: ($bridePhoto ?: $coverPhoto);
    $eventPhoto2 = $galleryUrlAt(2) ?: ($groomPhoto ?: $galleryUrlAt(0));
    $livePhoto = $galleryUrlAt(3) ?: ($coverPhoto ?: $bridePhoto);
    $closingPhoto = $galleryUrlAt(4) ?: ($coverPhoto ?: $galleryUrlAt(0));

    $eventDate = $invitation->event_date ? \Carbon\Carbon::parse($invitation->event_date) : null;
    $eventDateDots = $eventDate ? $eventDate->format('d . m . Y') : '28 . 01 . 2027';
    $eventDateIso = $eventDate ? $eventDate->format('Y-m-d') : '2027-01-28';
    $eventTimeIso = $invitation->event_time ? \Carbon\Carbon::parse($invitation->event_time)->format('H:i:s') : '09:00:00';
    $eventEndIso = $invitation->event_end_time
        ? \Carbon\Carbon::parse($invitation->event_end_time)->format('H:i:s')
        : \Carbon\Carbon::parse($eventTimeIso)->addHours(3)->format('H:i:s');
    $targetIso = $eventDateIso . 'T' . $eventTimeIso . '+07:00';
    $endIso = $eventDateIso . 'T' . $eventEndIso . '+07:00';

    $eventDateFormatted = $eventDate ? $eventDate->translatedFormat('l, d F Y') : 'Thursday, 28 January 2027';
    $eventTimeFormatted = $invitation->event_time
        ? \Carbon\Carbon::parse($invitation->event_time)->format('H:i') . ' WIB - ' . ($invitation->event_end_time ? \Carbon\Carbon::parse($invitation->event_end_time)->format('H:i') . ' WIB' : 'Selesai')
        : '09:00 WIB - Selesai';

    $openingText = $invitation->opening_text
        ?: 'And among the signs of His power is that He created for you mates of your own kind, so that you would be inclined and feel at ease with them, and He made among you a feeling of love and affection. Indeed, in that there are truly signs for a person who thinks.';
    $closingText = $invitation->closing_text
        ?: 'It is an honor and happiness for us if you are willing to attend and give your blessing.';
    $footerText = $invitation->footer_text
        ?: ('Made with love by ' . config('app.name', 'GNVisual'));

    $mapQuery = ($invitation->venue_lat && $invitation->venue_lng)
        ? $invitation->venue_lat . ',' . $invitation->venue_lng
        : (trim((string) ($invitation->venue_name . ' ' . $invitation->venue_address)) ?: 'Jakarta, Indonesia');

    $mapsUrl = $invitation->google_maps_url
        ?: 'https://www.google.com/maps/search/?api=1&query=' . urlencode($mapQuery);
    $mapsTrackedUrl = $isDemoMode
        ? $mapsUrl
        : route('invitation.map.click', ['slug' => $invitation->slug, 'token' => $guest->token ?? null]);
    $calendarUrl = $invitation->google_calendar_url;

    $youtubeId = '';
    if (!empty($invitation->livestream_url)) {
        if (preg_match('~(?:youtube\.com/(?:watch\?v=|embed/|live/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $invitation->livestream_url, $m)) {
            $youtubeId = $m[1];
        }
    }

    $venueLat = is_numeric($invitation->venue_lat) ? (float) $invitation->venue_lat : null;
    $venueLng = is_numeric($invitation->venue_lng) ? (float) $invitation->venue_lng : null;

    $hasEvents = $invitation->events && $invitation->events->count() > 0;
    $hasLoveStories = $storyItems->count() > 0;
    $hasBankAccounts = $invitation->bankAccounts && $invitation->bankAccounts->count() > 0;
    $hasLegacyBank = !empty($invitation->bank_name) && !empty($invitation->bank_account_number);
    $hasGiftSection = $hasBankAccounts || $hasLegacyBank || !empty($invitation->gift_address);
    $hasLivestream = (bool) $invitation->livestream_enabled && !empty($invitation->livestream_url);

    $igHandle = static function (?string $value): ?string {
        if (empty($value)) return null;
        $trimmed = trim($value);
        if (preg_match('~instagram\.com/([^/?#]+)~i', $trimmed, $m)) {
            return '@' . ltrim($m[1], '@');
        }
        return '@' . ltrim($trimmed, '@');
    };
    $igHref = static function (?string $value): ?string {
        if (empty($value)) return null;
        $trimmed = trim($value);
        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) {
            return $trimmed;
        }
        return 'https://instagram.com/' . ltrim($trimmed, '@');
    };
    $brideIgHandle = $igHandle($invitation->bride_instagram);
    $brideIgHref = $igHref($invitation->bride_instagram);
    $groomIgHandle = $igHandle($invitation->groom_instagram);
    $groomIgHref = $igHref($invitation->groom_instagram);

    $gallerySlotLabels = ['GALERI 1', 'GALERI 2', 'GALERI 3', 'GALERI 4', 'GALERI 5', 'GALERI 6'];
    $galleryExtraPhotos = $galleryPhotos->slice(6)->values();
@endphp
<title>{{ $invitation->title ?: ('The Wedding of ' . $coupleName) }}</title>
<meta name="theme-color" content="#1c1c1c">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;1,400&family=Cormorant+Garamond:ital,wght@0,300;0,400;1,300;1,400;1,500&family=Gilda+Display&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

<style>
:root{
  --ink:#1c1c1c;
  --ink-2:#262626;
  --gold:#85693b;
  --gold-line:#a98a52;
  --gold-text:#c9a96a;
  --tan:#cbb99f;
  --cream:#ece1cc;
  --cream-dim:rgba(236,225,204,.62);
  --pink:#d4144b;
  --f-display:'Gilda Display',Georgia,serif;
  --f-italic:'Cormorant Garamond',Georgia,serif;
  --f-sans:'Montserrat',system-ui,sans-serif;
  --ease:cubic-bezier(.2,.7,.2,1);
  --pad-y:clamp(72px,11vw,150px);
}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth;-webkit-text-size-adjust:100%}
body{background:var(--ink);color:var(--cream);font-family:var(--f-sans);font-weight:300;
     -webkit-font-smoothing:antialiased;overflow-x:hidden;line-height:1.6}
body.locked{overflow:hidden;height:100svh}
img{display:block;max-width:100%}
a{color:inherit;text-decoration:none}
button{font:inherit;color:inherit;cursor:pointer;background:none;border:0}
:focus-visible{outline:1px dashed var(--gold-text);outline-offset:4px}
em{font-family:var(--f-italic);font-style:italic;font-weight:300}

.ph{position:relative;overflow:hidden;background:
    repeating-linear-gradient(135deg,#343434 0 12px,#3a3a3a 12px 24px)}
.tan .ph,.ph.on-tan{background:repeating-linear-gradient(135deg,#b9a98c 0 12px,#bfae92 12px 24px)}
.ph>img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.ph::after{content:attr(data-label);position:absolute;inset:0;display:grid;place-items:center;text-align:center;
    padding:1rem;font:500 10px/1.6 var(--f-sans);letter-spacing:.2em;text-transform:uppercase;
    color:rgba(255,255,255,.4);pointer-events:none}
.on-tan::after,.tan .ph::after{color:rgba(40,30,15,.45)}
.ph.has-img::after{display:none}
.bw>img{filter:grayscale(1) contrast(1.06)}

.rv{opacity:0;transform:translateY(30px);
    transition:opacity 1.1s var(--ease) var(--d,0s),transform 1.2s var(--ease) var(--d,0s)}
.rv-l{transform:translateX(-36px)} .rv-r{transform:translateX(36px)}
.rv-clip{opacity:1;transform:none;clip-path:inset(0 0 100% 0);
    transition:clip-path 1.5s cubic-bezier(.7,0,.2,1) var(--d,0s)}
.rv.in{opacity:1;transform:none}
.rv-clip.in{clip-path:inset(0 0 0 0)}

.spark{width:var(--s,34px);height:var(--s,34px);fill:var(--cream);flex:none;
       animation:twinkle 4.2s ease-in-out infinite;transform-origin:center}
@keyframes twinkle{0%,100%{transform:scale(1) rotate(0);opacity:.95}50%{transform:scale(.78) rotate(18deg);opacity:.6}}

.loader{position:fixed;inset:0;z-index:300;background:#fff;display:grid;place-items:center;
        transition:opacity .9s ease,visibility .9s}
.loader svg{width:64px;overflow:visible}
.loader path{fill:none;stroke:#e0457b;stroke-width:3;stroke-linecap:round;stroke-dasharray:140;
             stroke-dashoffset:140;animation:draw 1.5s ease-in-out infinite}
@keyframes draw{0%{stroke-dashoffset:140}60%{stroke-dashoffset:0}100%{stroke-dashoffset:-140}}
body.ready .loader{opacity:0;visibility:hidden}

.cover{position:fixed;inset:0;z-index:200;background:#0f1411;color:#fff;overflow:hidden;
       transition:transform 1.5s cubic-bezier(.77,0,.18,1)}
.cover.open{transform:translateY(-100%)}
.cover .bg{position:absolute;inset:0;animation:kenburns 22s ease-out both}
@keyframes kenburns{from{transform:scale(1.14)}to{transform:scale(1)}}
.cover-shade{position:absolute;inset:0;background:
    linear-gradient(to bottom,rgba(0,0,0,.45),rgba(0,0,0,0) 30%,rgba(0,0,0,0) 55%,rgba(0,0,0,.55))}
.cover-top{position:absolute;top:clamp(48px,9svh,90px);left:0;right:0;text-align:center;
           font:400 clamp(10px,1.1vw,13px) var(--f-sans);letter-spacing:.5em;padding-left:.5em}
.cover-bottom{position:absolute;left:0;right:0;bottom:clamp(40px,8svh,80px);text-align:center;
              display:flex;flex-direction:column;align-items:center;padding:0 20px}
.cover-names{font:400 clamp(26px,3.2vw,34px)/1.15 var(--f-display);letter-spacing:.01em}
.cover-line{display:block;width:clamp(200px,22vw,260px);height:1px;background:rgba(255,255,255,.7);margin:14px 0 12px}
.cover-date{font:400 clamp(12px,1.2vw,14px) var(--f-sans);letter-spacing:.42em;padding-left:.42em}
.cover-guest{margin-top:14px;font:400 11px/1.6 var(--f-sans);letter-spacing:.12em;color:rgba(255,255,255,.88)}
.cover-guest b{display:block;font-size:13px;font-weight:500;letter-spacing:.06em;color:#fff}
.btn-open{margin-top:18px;padding:9px 30px;background:rgba(118,126,133,.78);backdrop-filter:blur(4px);
          font:400 11px var(--f-sans);letter-spacing:.32em;padding-left:calc(30px + .32em);
          transition:background .4s,letter-spacing .5s var(--ease)}
.btn-open:hover{background:rgba(150,158,165,.9);letter-spacing:.4em}
.cover-top,.cover-names,.cover-line,.cover-date,.cover-guest,.btn-open{opacity:0;transform:translateY(16px);
    transition:opacity 1.2s var(--ease),transform 1.2s var(--ease)}
body.ready .cover-top,body.ready .cover-names,body.ready .cover-line,body.ready .cover-date,body.ready .cover-guest,body.ready .btn-open{opacity:1;transform:none}
body.ready .cover-names{transition-delay:.3s} body.ready .cover-line{transition-delay:.5s}
body.ready .cover-date{transition-delay:.65s} body.ready .cover-guest{transition-delay:.75s} body.ready .btn-open{transition-delay:.85s}
.cover-line{transform:scaleX(0)!important}
body.ready .cover-line{transform:scaleX(1)!important}

.hero{position:relative;min-height:100svh;display:flex;align-items:flex-end;justify-content:center;overflow:hidden}
.hero .ph{position:absolute;inset:0}
.hero-shade{position:absolute;inset:0;background:linear-gradient(to bottom,rgba(0,0,0,.1),rgba(0,0,0,0) 40%,rgba(0,0,0,.55))}
.hero-in{position:relative;text-align:center;padding:0 20px clamp(36px,7svh,70px);width:100%}
.hero-title{font:400 clamp(42px,5.2vw,66px)/1.05 var(--f-display);color:#fff;letter-spacing:.005em;margin-bottom:26px}
.cd{display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:0 22px;margin:0 auto;
    width:min(300px,86vw);border-top:1px solid rgba(255,255,255,.7);border-bottom:1px solid rgba(255,255,255,.7);padding:10px 0}
.cd-grid{display:grid;grid-template-columns:1fr 1fr;gap:6px 18px;text-align:center}
.cd-grid b{display:block;font:600 15px/1.1 var(--f-sans);color:#fff}
.cd-grid small{display:block;font:400 9px var(--f-sans);color:#fff;opacity:.9}
.cd-v{width:1px;align-self:stretch;background:rgba(255,255,255,.7)}
.cd-save{font:400 12px/1.7 var(--f-sans);color:#fff;text-align:center}
.cd-save span{display:block}.cd-save span+span{letter-spacing:.14em}

.gold{background:var(--gold)}
.mono{padding:var(--pad-y) 24px;text-align:center;display:flex;flex-direction:column;align-items:center}
.mono-arch{width:76px;position:relative}
.mono-arch svg{width:100%;overflow:visible}
.mono-arch path.arch{fill:none;stroke:var(--cream);stroke-width:1;stroke-dasharray:420;stroke-dashoffset:420;
                     transition:stroke-dashoffset 2.4s var(--ease)}
.mono-arch.in path.arch{stroke-dashoffset:0}
.mono-arch text{font:400 28px var(--f-display);fill:var(--cream)}
.verse{max-width:470px;margin-top:clamp(36px,6vw,64px);color:#e1d2b3;font-size:12.5px;line-height:2}
.verse h5{font:300 13px var(--f-sans);margin-bottom:14px;color:#e8dcc2}
.verse .ar{font:400 22px/2 'Amiri','Scheherazade New',serif;direction:rtl;margin-bottom:12px;color:#f1e6cf}
.verse cite{display:block;font-style:normal;margin-top:6px}

.couple{position:relative;padding:clamp(60px,9vw,120px) 20px}
.couple-in{display:grid;grid-template-columns:1fr auto auto;align-items:center;gap:0 clamp(20px,3.4vw,44px);
           max-width:860px;margin:0 auto}
.groom .couple-in{grid-template-columns:1fr auto auto}
.bride .couple-in{grid-template-columns:auto auto 1fr}
.couple-photo{width:clamp(180px,22vw,260px);aspect-ratio:4/5.6}
.vtitle{font:400 clamp(44px,6.4vw,84px)/1 var(--f-display);letter-spacing:.02em;color:#f4ead6;
        writing-mode:vertical-rl;white-space:nowrap}
.bride .vtitle{transform:rotate(180deg)}
.couple-text{font-size:11.5px;color:var(--cream-dim);line-height:1.8}
.groom .couple-text{text-align:right}
.couple-text h4{font:400 clamp(19px,2vw,23px) var(--f-display);color:#d8c9aa;margin-bottom:6px;letter-spacing:.01em}
.couple-text .son{display:block;font:400 10.5px var(--f-sans);letter-spacing:.08em;text-transform:uppercase;margin-bottom:6px}
.couple-text .rule{display:block;height:1px;background:rgba(236,225,204,.35);margin:14px 0 14px;width:100%}
.ig{display:inline-flex;align-items:center;gap:7px;margin-top:6px;font-size:11px;opacity:.9;transition:opacity .3s}
.ig:hover{opacity:1;color:var(--gold-text)}
.ig svg{width:12px;height:12px;stroke:currentColor;fill:none;stroke-width:1.6}
.burst{position:absolute;left:max(8px,calc(50% - 480px));top:30px;width:90px;opacity:.9}
.burst line{stroke:#d9c7a3;stroke-width:1;stroke-dasharray:60;stroke-dashoffset:60;transition:stroke-dashoffset 1.6s var(--ease)}
.burst.in line{stroke-dashoffset:0}

@media(max-width:767px){
  .couple-in{gap:0 14px}
  .groom .couple-in{grid-template-columns:1fr auto;grid-template-areas:"photo title" "text text"}
  .groom .couple-photo{grid-area:photo;justify-self:end;width:min(52vw,220px)}
  .groom .vtitle{grid-area:title}
  .groom .couple-text{grid-area:text;margin-top:18px}
  .bride .couple-in{grid-template-columns:auto 1fr;grid-template-areas:"title photo" "text text"}
  .bride .couple-photo{grid-area:photo;justify-self:start;width:min(52vw,220px)}
  .bride .vtitle{grid-area:title}
  .bride .couple-text{grid-area:text;margin-top:18px;padding-left:calc(44px + 14px)}
  .vtitle{font-size:clamp(40px,12vw,56px)}
}

.story{padding:clamp(40px,7vw,90px) 0 0;overflow:hidden}
.story-head{display:flex;align-items:center;justify-content:center;gap:16px;max-width:900px;margin:0 auto clamp(32px,5vw,60px);padding:0 20px}
.story-head h3{font:400 clamp(30px,4vw,44px) var(--f-display)}
.story-head h3 em{color:var(--gold-text);font-size:1.05em}
.story-controls{display:flex;align-items:center;justify-content:center;gap:12px;margin:0 auto 24px;padding:0 20px}
.story-nav{width:36px;height:36px;border-radius:50%;border:1px solid rgba(201,169,106,.55);color:var(--cream);display:grid;place-items:center;font-size:16px;transition:background .3s,color .3s}
.story-nav:hover{background:var(--gold);color:#fff;border-color:var(--gold)}
.story-hint{font:400 10px var(--f-sans);letter-spacing:.18em;text-transform:uppercase;color:var(--cream-dim)}
.story-track{display:flex;gap:clamp(20px,3vw,36px);overflow-x:auto;scroll-snap-type:x mandatory;-webkit-overflow-scrolling:touch;
  padding:8px clamp(20px,5vw,60px) clamp(56px,7vw,84px);cursor:grab;scrollbar-width:thin;scrollbar-color:var(--gold-line) rgba(255,255,255,.06)}
.story-track:active{cursor:grabbing}
.story-track::-webkit-scrollbar{height:5px}
.story-track::-webkit-scrollbar-track{background:rgba(255,255,255,.06);border-radius:999px}
.story-track::-webkit-scrollbar-thumb{background:var(--gold-line);border-radius:999px}
.chapter{flex:0 0 min(82vw,340px);scroll-snap-align:center;display:flex;flex-direction:column;position:relative;margin:0}
.arch{position:relative;width:100%;aspect-ratio:3/4;margin:0}
.arch .ph{position:absolute;inset:0;border-radius:999px 999px 0 0;z-index:2}
.arch::before{content:"";position:absolute;inset:0;border:1px solid var(--gold-line);
              border-radius:999px 999px 0 0;transform:translate(12px,12px);z-index:1;opacity:.8}
.chapter .txt{position:relative;z-index:3;margin-top:24px;padding-right:10px}
.chapter .year{display:block;font:500 10px var(--f-sans);letter-spacing:.22em;text-transform:uppercase;color:var(--gold-text);margin-bottom:6px}
.chapter h4{position:relative;font:italic 300 clamp(28px,3.2vw,38px)/1.08 var(--f-italic);color:#e9dec8;margin:0 0 10px}
.chapter p{font-size:12px;line-height:1.8;color:var(--cream-dim)}
.chapter .spark{position:absolute;right:4px;bottom:0;--s:28px;z-index:3}
@media(min-width:768px){
  .chapter{flex:0 0 320px}
}

.tan{background:var(--tan);color:#3a2f1e}
.tan-top{padding:clamp(60px,8vw,110px) 20px 0}
.video{max-width:930px;margin:0 auto;position:relative;aspect-ratio:16/9;background:#222;overflow:hidden}
.video .ph{position:absolute;inset:0}
.video .play{position:absolute;inset:0;display:grid;place-items:center;z-index:2}
.video .play i{width:64px;height:64px;border-radius:50%;background:rgba(0,0,0,.45);display:grid;place-items:center;
               backdrop-filter:blur(4px);transition:transform .5s var(--ease),background .4s}
.video .play:hover i{transform:scale(1.1);background:rgba(0,0,0,.65)}
.video .play svg{width:22px;fill:#fff;margin-left:3px}
.video iframe{position:absolute;inset:0;width:100%;height:100%;border:0;z-index:3}

.gallery{padding:clamp(60px,9vw,120px) 0 clamp(70px,10vw,140px)}
.gal{display:grid;grid-template-columns:repeat(12,1fr);column-gap:clamp(8px,2vw,28px);row-gap:clamp(24px,4vw,56px);
     max-width:1080px;margin:0 auto;padding:0 20px}
.gal figure{aspect-ratio:3/4;will-change:translate}
.gal figure.has-img{cursor:zoom-in}
.g-title{grid-column:1/6;grid-row:2;align-self:center;font:400 clamp(30px,4.6vw,56px)/1.05 var(--f-display);
         color:#5a4a30;text-transform:lowercase}
.g-title em{display:block;color:#6f5c3b}
.g1{grid-column:1/6;grid-row:1} .g2{grid-column:6/10;grid-row:1;margin-top:clamp(0px,5vw,70px)}
.g3{grid-column:10/13;grid-row:1;aspect-ratio:4/3!important;margin-top:clamp(0px,1vw,10px)}
.g4{grid-column:8/12;grid-row:2;aspect-ratio:3/4}
.g-quote{grid-column:3/11;grid-row:3;text-align:center;font:italic 400 clamp(13px,1.4vw,15px)/1.9 var(--f-italic);
         padding:clamp(20px,5vw,70px) 0;color:#4a3d26}
.g5{grid-column:1/5;grid-row:4} .g6{grid-column:8/12;grid-row:4;margin-top:clamp(0px,8vw,110px)}
.gal-extra{display:grid;grid-template-columns:repeat(2,1fr);gap:14px;max-width:1080px;margin:34px auto 0;padding:0 20px}
.gal-extra figure{aspect-ratio:3/4;cursor:zoom-in}
@media(min-width:768px){.gal-extra{grid-template-columns:repeat(3,1fr);gap:24px}}
@media(max-width:767px){
  .g-title{grid-column:1/7;grid-row:1}
  .g1{grid-column:7/13;grid-row:1}
  .g2{grid-column:1/8;grid-row:2;margin:0}
  .g3{grid-column:8/13;grid-row:2;margin-top:40px;aspect-ratio:3/4!important}
  .g4{grid-column:6/12;grid-row:3}
  .g-quote{grid-column:1/13;grid-row:4}
  .g5{grid-column:2/8;grid-row:5} .g6{grid-column:7/13;grid-row:6;margin:0}
}

.events{padding:var(--pad-y) 20px clamp(40px,6vw,80px)}
.ev-grid{display:grid;grid-template-columns:1fr;gap:36px;max-width:820px;margin:0 auto}
.collage{position:relative;width:min(100%,380px);aspect-ratio:1/1.12}
.collage .c1{position:absolute;left:0;top:0;width:66%;aspect-ratio:3/4}
.collage .c2{position:absolute;right:0;bottom:0;width:54%;aspect-ratio:3/4}
.ev h5{font:400 clamp(15px,1.5vw,18px) var(--f-display);letter-spacing:.03em;text-transform:uppercase;color:#f4ead6;margin-bottom:10px}
.ev .when{font:400 12.5px/1.8 var(--f-sans);letter-spacing:.04em;text-transform:uppercase;color:var(--cream-dim);margin-bottom:10px}
.ev .where{font-size:11px;line-height:1.8;color:rgba(236,225,204,.5);max-width:330px}
.ev .ev-desc{font-size:11px;line-height:1.7;color:rgba(236,225,204,.45);max-width:330px;margin-top:6px;font-style:italic}
.ev .ev-map{display:inline-block;margin-top:8px;font:400 10px var(--f-sans);letter-spacing:.18em;text-transform:uppercase;color:var(--gold-text);border-bottom:1px solid rgba(201,169,106,.45);padding-bottom:2px}
.ev+.ev{margin-top:34px}
.ev-actions{display:flex;flex-wrap:wrap;gap:12px;margin-top:42px}
.btn-line{display:inline-block;padding:9px 20px;border:1px solid rgba(236,225,204,.7);
          font:400 11px var(--f-sans);letter-spacing:.3em;padding-left:calc(20px + .3em);text-transform:uppercase;
          transition:background .4s,color .4s}
.btn-line:hover{background:var(--cream);color:var(--ink)}
.map{position:relative;max-width:420px;aspect-ratio:16/10;margin:46px auto 0;background:#2d3a30;overflow:hidden;border:1px solid rgba(169,138,82,.4)}
.map #leafletMap{width:100%;height:100%;z-index:1}
.map .leaflet-tile-pane{filter:grayscale(.45) contrast(.95) brightness(.95)}
.map .leaflet-popup-content-wrapper{background:#1c1c1c;color:#ece1cc;border:1px solid #a98a52;border-radius:4px;font-family:var(--f-sans);font-size:11px}
.map .leaflet-popup-tip{background:#1c1c1c}
.map a.map-open{position:absolute;left:10px;top:10px;background:rgba(28,28,28,.9);color:#ece1cc;border:1px solid rgba(169,138,82,.7);font:500 10.5px var(--f-sans);letter-spacing:.08em;padding:7px 11px;box-shadow:0 2px 8px rgba(0,0,0,.4);z-index:500;transition:background .3s,color .3s}
.map a.map-open:hover{background:var(--gold);color:#fff}
@media(min-width:768px){
  .ev-grid{grid-template-columns:1fr 1fr;align-items:start;gap:0 70px}
  .map{max-width:560px;margin-top:70px}
}

.rsvp{padding:clamp(40px,6vw,90px) 20px var(--pad-y)}
.rsvp-in{max-width:820px;margin:0 auto;display:grid;grid-template-columns:1fr}
.rsvp h3{font:400 clamp(17px,1.8vw,20px) var(--f-display);letter-spacing:.04em;text-transform:uppercase;color:#d8c9aa;margin-bottom:8px}
.rsvp .rsvp-hint{font-size:11px;color:var(--cream-dim);margin-bottom:18px}
.fld{width:100%;background:transparent;border:0;border-bottom:1px solid rgba(236,225,204,.55);color:var(--cream);
     padding:13px 0;font:300 13px var(--f-sans);margin-bottom:12px;border-radius:0}
.fld::placeholder{color:rgba(236,225,204,.42)}
.fld:focus{outline:0;border-bottom-color:var(--gold-text)}
select.fld option{background:var(--ink);color:var(--cream)}
.opt-title{font:400 12px var(--f-sans);margin:22px 0 10px;color:var(--cream)}
.opt{display:flex;align-items:center;gap:10px;font-size:11px;margin-bottom:9px;cursor:pointer;color:var(--cream-dim)}
.opt input{appearance:none;width:13px;height:13px;border-radius:50%;background:#f2ece0;margin:0;cursor:pointer;
           transition:box-shadow .3s,background .3s}
.opt input:checked{background:var(--gold-text);box-shadow:0 0 0 3px var(--ink),0 0 0 4px var(--gold-text)}
.btn-gold{margin-top:20px;padding:11px 22px;background:var(--gold);color:#f1e6cf;
          font:500 10.5px var(--f-sans);letter-spacing:.28em;text-transform:uppercase;transition:background .4s,transform .4s var(--ease)}
.btn-gold:hover{background:#98793f;transform:translateY(-2px)}
.btn-gold:disabled{opacity:.6;cursor:not-allowed;transform:none}
.rsvp .ok,.wish-form .ok{display:block;margin-top:12px;font-size:11px;color:var(--gold-text);min-height:1.4em}
.rsvp .ok.err,.wish-form .ok.err{color:#f28b82}
@media(min-width:768px){
  .rsvp-in{justify-items:start}
  .rsvp form{width:min(100%,330px);text-align:right;margin-left:calc(50% - 360px)}
  .rsvp h3,.rsvp .rsvp-hint{text-align:right}
  .rsvp .fld{text-align:right}
  .rsvp .opt,.rsvp .opt-title{justify-content:flex-end}
  .rsvp .opt input{order:2}
}

.live{padding:var(--pad-y) 20px;display:grid;gap:44px;justify-items:center;align-items:center;text-align:center}
.pill{width:min(56vw,250px);aspect-ratio:5/8.4;border-radius:999px;overflow:hidden}
.pill.ph{background:repeating-linear-gradient(135deg,#6f5830 0 12px,#755d34 12px 24px)}
.live h3{font:400 clamp(26px,3.2vw,36px) var(--f-display);letter-spacing:.01em;text-transform:uppercase;color:#f6ecd6;margin-bottom:18px}
.live h3 em{font-size:1.08em;text-transform:uppercase;color:#d9c7a3}
.live p{font-size:12.5px;line-height:1.9;color:#e4d5b6;max-width:330px;margin:0 auto 8px}
.live p b{font-weight:600}
.btn-line.light{margin-top:22px;border-color:rgba(236,225,204,.5);color:#e4d5b6;font-size:10.5px}
@media(min-width:768px){
  .live{grid-template-columns:auto auto;gap:clamp(60px,9vw,130px);justify-content:center}
  .live .txt{text-align:left}.live p{margin-left:0}
}

.gift{background:var(--tan);padding:var(--pad-y) 20px 0;color:#3a2f1e;position:relative;z-index:2}
.gift-title{max-width:780px;margin:0 auto clamp(40px,6vw,70px);font:400 clamp(34px,5vw,54px)/1 var(--f-italic);font-style:italic;font-weight:300;color:#4a3b22}
.gift-title em{display:block;padding-left:clamp(40px,7vw,110px);color:#6f5c3b}
.gift-card{max-width:780px;margin:0 auto -150px;background:var(--gold);color:#efe3c8;display:grid;grid-template-columns:1fr;
           padding:36px 28px 52px;position:relative;z-index:3}
.gift-card .note{font-size:12px;line-height:1.8;margin-bottom:22px}
.gopt{display:flex;gap:10px;margin-bottom:14px;cursor:pointer;align-items:flex-start;font-size:11px;line-height:1.6}
.gopt input{appearance:none;width:12px;height:12px;border-radius:50%;background:#efe3c8;margin:3px 0 0;flex:none;transition:all .3s}
.gopt input:checked{background:var(--pink);box-shadow:0 0 0 2px var(--gold),0 0 0 3px var(--pink)}
.gopt strong{display:block;font:400 8.5px var(--f-sans);letter-spacing:.1em;text-transform:uppercase;color:#f6ecd6}
.gpanel{display:none;font-size:12px}
.gpanel.on{display:block;animation:fadeIn .7s var(--ease)}
@keyframes fadeIn{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:none}}
.gpanel>p{margin-bottom:14px}
.acct{padding-bottom:7px;margin-bottom:14px;border-bottom:1px solid rgba(239,227,200,.5)}
.acct .bank-row{display:flex;align-items:center;gap:8px;margin-bottom:2px}
.acct .bank-logo{height:16px;width:auto;background:#fff;padding:1px 4px;border-radius:2px;object-fit:contain}
.acct .bank{display:block;font-size:12px}
.acct .no{display:flex;align-items:center;gap:8px;font-weight:600;font-size:12.5px}
.copy{width:14px;height:14px;opacity:.85;transition:opacity .3s,transform .3s;display:inline-flex;align-items:center}
.copy:hover{opacity:1;transform:scale(1.15)} .copy svg{width:100%;height:100%;stroke:currentColor;fill:none;stroke-width:1.6}
@media(min-width:768px){
  .gift-card{grid-template-columns:1fr 1fr;padding:60px 0 70px}
  .gift-card .col{padding:0 28px;align-self:end}
  .gift-card .col+.col{border-left:1px solid rgba(239,227,200,.45);align-self:stretch;display:flex;flex-direction:column;justify-content:flex-end}
}

.wishes{padding:calc(var(--pad-y) + 150px) 20px var(--pad-y);position:relative}
.wishes.no-gift{padding-top:var(--pad-y)}
.wish-grid{max-width:820px;margin:0 auto;display:grid;gap:48px}
.wish-form h3{font:300 clamp(36px,5vw,54px) var(--f-italic);margin-bottom:20px;letter-spacing:.01em;font-style:normal}
.wf{width:100%;display:block;background:#474747;border:0;color:var(--cream);padding:10px 12px;font:300 12px var(--f-sans);margin-bottom:8px;border-radius:0}
.wf::placeholder{color:rgba(236,225,204,.45)} textarea.wf{height:120px;resize:vertical}
.wf:focus{outline:1px solid var(--gold-text)}
.wl{max-height:420px;overflow-y:auto;padding-right:6px}
.wl h5{font:400 11px var(--f-sans);letter-spacing:.12em;text-transform:uppercase;padding-bottom:6px;border-bottom:1px solid rgba(236,225,204,.3);margin-bottom:6px}
.wl small{display:block;font-size:10px;color:var(--cream-dim)}
.wl blockquote{font-size:11.5px;margin:4px 0 26px;color:var(--cream-dim);line-height:1.7}
.wl .item{animation:fadeIn .8s var(--ease)}
@media(min-width:768px){.wish-grid{grid-template-columns:1fr 1fr;gap:70px;align-items:start}}

.closing{position:relative;min-height:100svh;overflow:hidden}
.closing>.ph{position:absolute;inset:0}
.closing>.ph::after{align-items:end;padding-bottom:14%}
.closing-fade{position:absolute;inset:0;background:linear-gradient(to bottom,var(--ink) 0,rgba(28,28,28,.9) 16%,rgba(28,28,28,.35) 46%,rgba(28,28,28,0) 70%)}
.closing-in{position:relative;z-index:2;padding:clamp(70px,11vw,140px) 20px 0;text-align:center}
.thanks{max-width:340px;margin:0 auto;font:400 15px/1.9 var(--f-italic);color:#efe5d0}
.invite{margin-top:26px;font:400 14px/1.9 var(--f-italic);color:#e5d9c2}
.invite b{display:block;font:500 9.5px var(--f-sans);letter-spacing:.18em;text-transform:uppercase;margin-bottom:6px}
.footer-copy{margin-top:18px;font:300 10px/1.6 var(--f-sans);letter-spacing:.14em;color:rgba(236,225,204,.65)}
.sig{position:absolute;z-index:2;right:8%;bottom:12%;text-align:right;font:italic 300 clamp(44px,6.4vw,92px)/.95 var(--f-italic);color:#f5ecda;text-shadow:0 2px 24px rgba(0,0,0,.25)}
.sig small{font:italic 300 .32em var(--f-italic);text-transform:uppercase;letter-spacing:.2em;margin-right:.6em}
.story-dl{display:inline-block;margin-top:16px;padding:8px 18px;border:1px solid rgba(236,225,204,.6);font:400 10px var(--f-sans);letter-spacing:.2em;text-transform:uppercase;color:#f5ecda;transition:background .3s,color .3s}
.story-dl:hover{background:var(--cream);color:var(--ink)}
@media(min-width:768px){
  .closing-in{text-align:right;padding-right:8%}
  .thanks,.invite,.footer-copy{margin-left:auto}
  .thanks{max-width:420px}
}
@media(max-width:767px){.sig{right:6%;bottom:22%;font-size:clamp(40px,12vw,60px)}}

.music{position:fixed;right:clamp(14px,2vw,26px);bottom:clamp(16px,3vw,30px);z-index:150;width:44px;height:44px;border-radius:50%;
       background:radial-gradient(circle at 35% 30%,#b0925a,#7d6235);box-shadow:0 0 0 0 rgba(176,146,90,.5),0 6px 20px rgba(0,0,0,.35);
       display:grid;place-items:center;opacity:0;pointer-events:none;transition:opacity .8s;animation:glow 2.8s ease-out infinite}
body.opened .music{opacity:1;pointer-events:auto}
@keyframes glow{0%{box-shadow:0 0 0 0 rgba(176,146,90,.55),0 6px 20px rgba(0,0,0,.35)}100%{box-shadow:0 0 0 16px rgba(176,146,90,0),0 6px 20px rgba(0,0,0,.35)}}
.music svg{width:24px;height:24px;stroke:#f3e8d0;fill:none;stroke-width:1.4}
.music .disc{transform-origin:12px 13px;animation:spin 5s linear infinite;animation-play-state:paused}
.music.playing .disc{animation-play-state:running}
.music .note{position:absolute;right:-2px;top:-12px;font-size:13px;color:#d9c7a3;opacity:0}
.music.playing .note{animation:floatNote 2.4s ease-out infinite}
@keyframes spin{to{transform:rotate(360deg)}}
@keyframes floatNote{0%{opacity:0;transform:translateY(8px) rotate(-10deg)}30%{opacity:1}100%{opacity:0;transform:translateY(-10px) rotate(14deg)}}

/* Lightbox & Toast */
.lightbox{position:fixed;inset:0;z-index:400;background:rgba(12,12,12,.92);display:none;align-items:center;justify-content:center;padding:24px;cursor:zoom-out}
.lightbox.open{display:flex}
.lightbox img{max-width:100%;max-height:90vh;object-fit:contain;box-shadow:0 12px 48px rgba(0,0,0,.6)}
.toast{position:fixed;left:50%;top:24px;transform:translate(-50%,-150%);opacity:0;visibility:hidden;background:rgba(28,28,28,.95);color:var(--cream);
       border:1px solid var(--gold-line);padding:10px 20px;font:400 11px var(--f-sans);letter-spacing:.08em;z-index:500;
       transition:transform .35s var(--ease),opacity .3s ease,visibility .3s ease;pointer-events:none}
.toast.show{transform:translate(-50%,0);opacity:1;visibility:visible}

@media(prefers-reduced-motion:reduce){
  *,*::before,*::after{animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important}
  .rv{opacity:1;transform:none}.rv-clip{clip-path:none}
  html{scroll-behavior:auto}
}
</style>
</head>

<body class="locked">

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <symbol id="sparkle" viewBox="0 0 24 24"><path d="M12 0C12 7 17 12 24 12C17 12 12 17 12 24C12 17 7 12 0 12C7 12 12 7 12 0Z"/></symbol>
</svg>

<div class="toast" id="toast" role="status" aria-live="polite"></div>

<!-- ===================== LOADER ===================== -->
<div class="loader" aria-hidden="true">
  <svg viewBox="0 0 64 40"><path d="M4 30C14 4 24 4 28 20S40 36 60 10"/></svg>
</div>

<!-- ===================== COVER ===================== -->
<section class="cover" id="cover" aria-label="Sampul undangan">
  <div class="bg">
    <div class="ph {{ $coverPhoto ? 'has-img' : '' }}" data-label="FOTO COVER (berwarna)" style="position:absolute;inset:0">
      @if($coverPhoto)
        <img src="{{ $coverPhoto }}" alt="{{ $coupleName }}" decoding="async">
      @endif
    </div>
  </div>
  <div class="cover-shade"></div>
  <p class="cover-top">THE WEDDING OF</p>
  <div class="cover-bottom">
    <h1 class="cover-names">{{ $coupleName }}</h1>
    <span class="cover-line"></span>
    <p class="cover-date">{{ $eventDateDots }}</p>
    <p class="cover-guest">
      Kepada Yth.
      <b id="coverGuestName">{{ $guestName ?: 'Tamu Undangan' }}</b>
    </p>
    <button class="btn-open" id="openBtn" type="button">OPEN INVITATION</button>
  </div>
</section>

<main id="main">

<!-- ===================== HERO + COUNTDOWN ===================== -->
<section class="hero bw" id="home">
  <div class="ph bw {{ $heroPhoto ? 'has-img' : '' }}" data-label="FOTO HERO (otomatis hitam-putih)">
    @if($heroPhoto)
      <img src="{{ $heroPhoto }}" alt="{{ $coupleName }}" decoding="async">
    @endif
  </div>
  <div class="hero-shade"></div>
  <div class="hero-in">
    <h2 class="hero-title rv">{{ $brideFirst }} &amp;<br>{{ $groomFirst }}</h2>
    <div class="cd rv" style="--d:.2s" aria-label="Hitung mundur">
      <div class="cd-grid">
        <div><b id="cdD">00</b><small>days</small></div>
        <div><b id="cdH">00</b><small>hours</small></div>
        <div><b id="cdM">00</b><small>minutes</small></div>
        <div><b id="cdS">00</b><small>seconds</small></div>
      </div>
      <i class="cd-v"></i>
      <div class="cd-save"><span>Save The Date</span><span>{{ $eventDateDots }}</span></div>
    </div>
  </div>
</section>

<!-- ===================== MONOGRAM + AYAT ===================== -->
<section class="gold mono" id="verse">
  <div class="mono-arch rv-arch" data-reveal-self>
    <svg viewBox="0 0 76 100" aria-label="Monogram {{ $brideInitial }} dan {{ $groomInitial }}">
      <path class="arch" d="M2 99V38C2 17 18 2 38 2s36 15 36 36v61"/>
      <text x="18" y="62">{{ $brideInitial }}</text>
      <use href="#sparkle" x="44" y="36" width="14" height="14" fill="#ece1cc"/>
      <text x="40" y="74">{{ $groomInitial }}</text>
      <use href="#sparkle" x="14" y="72" width="7" height="7" fill="#ece1cc"/>
      <path d="M2 99H74" stroke="#ece1cc" stroke-width="1" fill="none"/>
    </svg>
  </div>
  <div class="verse rv" style="--d:.2s">
    <h5>Allah's Blessings message</h5>
    <p class="ar" lang="ar">وَمِنْ آيَاتِهِ أَنْ خَلَقَ لَكُم مِّنْ أَنفُسِكُمْ أَزْوَاجًا لِّتَسْكُنُوا إِلَيْهَا وَجَعَلَ بَيْنَكُم مَّوَدَّةً وَرَحْمَةً ۚ إِنَّ فِي ذَٰلِكَ لَآيَاتٍ لِّقَوْمٍ يَتَفَكَّرُونَ</p>
    <p>{{ $openingText }}</p>
    <cite>(QS. Ar-Rum: 21)</cite>
  </div>
</section>

<!-- ===================== THE BRIDE ===================== -->
<section class="couple bride" id="bride">
  <div class="couple-in">
    <h3 class="vtitle rv rv-l">THE BRIDE</h3>
    <div class="ph bw couple-photo {{ $bridePhoto ? 'has-img' : '' }}" data-label="FOTO MEMPELAI WANITA">
      @if($bridePhoto)
        <img src="{{ $bridePhoto }}" alt="{{ $brideName }}" loading="lazy" decoding="async">
      @endif
    </div>
    <div class="couple-text rv" style="--d:.25s">
      <h4>{{ $brideName }}</h4>
      <span class="son">DAUGHTER OF:</span>
      <p>{{ $invitation->bride_parent_name ?: 'Bapak & Ibu Mempelai Wanita' }}</p>
      @if($brideIgHref && $brideIgHandle)
        <a class="ig" href="{{ $brideIgHref }}" target="_blank" rel="noopener">
          <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.3" cy="6.7" r=".6"/></svg>{{ $brideIgHandle }}
        </a>
      @endif
    </div>
  </div>
</section>

<!-- ===================== THE GROOM ===================== -->
<section class="couple groom" id="groom">
  <svg class="burst rv" viewBox="0 0 100 100" aria-hidden="true">
    <g><line x1="50" y1="50" x2="50" y2="2"/><line x1="50" y1="50" x2="84" y2="16"/><line x1="50" y1="50" x2="98" y2="50"/>
       <line x1="50" y1="50" x2="16" y2="16"/><line x1="50" y1="50" x2="2" y2="50"/><line x1="50" y1="50" x2="30" y2="98"/><line x1="50" y1="50" x2="68" y2="92"/></g>
  </svg>
  <div class="couple-in">
    <div class="couple-text rv rv-l">
      <h4>{{ $groomName }}</h4>
      <span class="son">SON OF:</span>
      <span class="rule"></span>
      <p>{{ $invitation->groom_parent_name ?: 'Bapak & Ibu Mempelai Pria' }}</p>
      @if($groomIgHref && $groomIgHandle)
        <a class="ig" href="{{ $groomIgHref }}" target="_blank" rel="noopener">
          <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.3" cy="6.7" r=".6"/></svg>{{ $groomIgHandle }}
        </a>
      @endif
    </div>
    <div class="ph bw couple-photo {{ $groomPhoto ? 'has-img' : '' }}" style="--d:.15s" data-label="FOTO MEMPELAI PRIA">
      @if($groomPhoto)
        <img src="{{ $groomPhoto }}" alt="{{ $groomName }}" loading="lazy" decoding="async">
      @endif
    </div>
    <h3 class="vtitle rv" style="--d:.3s">THE GROOM</h3>
  </div>
</section>

<!-- ===================== OUR LOVE STORY ===================== -->
@if($hasLoveStories)
<section class="story" id="story">
  <div class="story-head rv">
    <svg class="spark" viewBox="0 0 24 24" style="--s:42px"><use href="#sparkle"/></svg>
    <h3>Our <em>Love Story</em></h3>
  </div>

  <div class="story-controls rv" style="--d:.1s">
    <button type="button" class="story-nav" id="storyPrev" aria-label="Geser kiri">‹</button>
    <span class="story-hint">Auto scroll · Geser untuk melihat</span>
    <button type="button" class="story-nav" id="storyNext" aria-label="Geser kanan">›</button>
  </div>

  <div class="story-track" id="storyTrack" role="region" aria-label="Our Love Story">
    @foreach($storyItems as $index => $story)
      <article class="chapter">
        <div class="arch">
          <div class="ph has-img" data-label="FOTO CERITA {{ $index + 1 }}">
            <img src="{{ $story->photo_url }}" alt="{{ $story->title }}" loading="lazy" decoding="async" draggable="false">
          </div>
        </div>
        <div class="txt">
          @if(!empty($story->year))
            <span class="year">{{ $story->year }}</span>
          @endif
          <h4>{{ $story->title }}</h4>
          <p>{{ $story->description }}</p>
        </div>
        <svg class="spark" viewBox="0 0 24 24"><use href="#sparkle"/></svg>
      </article>
    @endforeach
  </div>
</section>
@endif

<!-- ===================== VIDEO + GALERI (latar krem) ===================== -->
<div class="tan" id="gallery">
  @if($youtubeId !== '' || $videoPosterPhoto)
  <div class="tan-top">
    <div class="video rv" id="video">
      <div class="ph on-tan {{ $videoPosterPhoto ? 'has-img' : '' }}" data-label="POSTER VIDEO 16:9">
        @if($videoPosterPhoto)
          <img src="{{ $videoPosterPhoto }}" alt="Video {{ $coupleName }}" loading="lazy" decoding="async">
        @endif
      </div>
      @if($youtubeId !== '')
        <button class="play" type="button" id="playBtn" aria-label="Putar video">
          <i><svg viewBox="0 0 24 24"><path d="M6 3l15 9-15 9z"/></svg></i>
        </button>
      @endif
    </div>
  </div>
  @endif

  <div class="gallery">
    <div class="gal">
      <h3 class="g-title rv">precious<em>moment</em></h3>
      @foreach([
          ['cls' => 'g1', 'idx' => 0, 'speed' => '.05',  'delay' => ''],
          ['cls' => 'g2', 'idx' => 1, 'speed' => '-.04', 'delay' => '--d:.12s'],
          ['cls' => 'g3', 'idx' => 2, 'speed' => '.08',  'delay' => '--d:.2s'],
          ['cls' => 'g4', 'idx' => 3, 'speed' => '-.06', 'delay' => ''],
      ] as $slot)
        @php $slotUrl = $galleryUrlAt($slot['idx']); @endphp
        <figure class="ph bw {{ $slot['cls'] }} rv rv-clip {{ $slotUrl ? 'has-img' : '' }}" data-speed="{{ $slot['speed'] }}" data-label="{{ $gallerySlotLabels[$slot['idx']] }}" @if($slot['delay']) style="{{ $slot['delay'] }}" @endif @if($slotUrl) data-lightbox="{{ $slotUrl }}" @endif>
          @if($slotUrl)
            <img src="{{ $slotUrl }}" alt="{{ $galleryPhotos->get($slot['idx'])->caption ?? ('Galeri ' . ($slot['idx'] + 1)) }}" loading="lazy" decoding="async">
          @endif
        </figure>
      @endforeach
      <p class="g-quote rv">"Creating memories is a priceless gift. Memories last a lifetime; objects last only a short time."</p>
      @foreach([
          ['cls' => 'g5', 'idx' => 4, 'speed' => '.06',  'delay' => ''],
          ['cls' => 'g6', 'idx' => 5, 'speed' => '-.07', 'delay' => '--d:.15s'],
      ] as $slot)
        @php $slotUrl = $galleryUrlAt($slot['idx']); @endphp
        <figure class="ph bw {{ $slot['cls'] }} rv rv-clip {{ $slotUrl ? 'has-img' : '' }}" data-speed="{{ $slot['speed'] }}" data-label="{{ $gallerySlotLabels[$slot['idx']] }}" @if($slot['delay']) style="{{ $slot['delay'] }}" @endif @if($slotUrl) data-lightbox="{{ $slotUrl }}" @endif>
          @if($slotUrl)
            <img src="{{ $slotUrl }}" alt="{{ $galleryPhotos->get($slot['idx'])->caption ?? ('Galeri ' . ($slot['idx'] + 1)) }}" loading="lazy" decoding="async">
          @endif
        </figure>
      @endforeach
    </div>

    @if($galleryExtraPhotos->count() > 0)
      <div class="gal-extra">
        @foreach($galleryExtraPhotos as $extra)
          @php $extraUrl = $storageUrl($extra->file_path); @endphp
          <figure class="ph bw rv has-img" data-lightbox="{{ $extraUrl }}">
            <img src="{{ $extraUrl }}" alt="{{ $extra->caption ?? 'Galeri' }}" loading="lazy" decoding="async">
          </figure>
        @endforeach
      </div>
    @endif
  </div>
</div>

<!-- ===================== ACARA + PETA ===================== -->
<section class="events" id="events">
  <div class="ev-grid">
    <div class="collage rv">
      <div class="ph bw c1 {{ $eventPhoto1 ? 'has-img' : '' }}" data-label="FOTO ACARA 1">
        @if($eventPhoto1)
          <img src="{{ $eventPhoto1 }}" alt="{{ $coupleName }}" loading="lazy" decoding="async">
        @endif
      </div>
      <div class="ph bw c2 {{ $eventPhoto2 ? 'has-img' : '' }}" data-label="FOTO ACARA 2">
        @if($eventPhoto2)
          <img src="{{ $eventPhoto2 }}" alt="{{ $coupleName }}" loading="lazy" decoding="async">
        @endif
      </div>
    </div>
    <div class="ev-text rv" style="--d:.2s">
      @if($hasEvents)
        @foreach($invitation->events as $event)
          <div class="ev">
            <h5>{{ $event->event_name }}</h5>
            <p class="when">
              {{ $event->event_date ? \Carbon\Carbon::parse($event->event_date)->translatedFormat('l, d F Y') : $eventDateFormatted }}<br>
              @if($event->event_time)
                at {{ \Carbon\Carbon::parse($event->event_time)->format('H:i') }} WIB - {{ $event->event_end_time ? \Carbon\Carbon::parse($event->event_end_time)->format('H:i') . ' WIB' : 'Finish' }}
              @else
                {{ $eventTimeFormatted }}
              @endif
            </p>
            @if(!empty($event->venue_name) || !empty($event->venue_address))
              <p class="where">
                @if(!empty($event->venue_name))<strong>{{ $event->venue_name }}</strong>@if(!empty($event->venue_address)), @endif @endif
                {{ $event->venue_address }}
              </p>
            @endif
            @if(!empty($event->event_description))
              <p class="ev-desc">{{ $event->event_description }}</p>
            @endif
            @if(!empty($event->venue_maps_url))
              <a class="ev-map" href="{{ $event->venue_maps_url }}" target="_blank" rel="noopener">Open Location ↗</a>
            @endif
          </div>
        @endforeach
      @else
        <div class="ev">
          <h5>{{ $invitation->title ?: 'Wedding Ceremony' }}</h5>
          <p class="when">{{ $eventDateFormatted }}<br>at {{ $eventTimeFormatted }}</p>
          <p class="where">
            @if(!empty($invitation->venue_name))<strong>{{ $invitation->venue_name }}</strong>@if(!empty($invitation->venue_address)), @endif @endif
            {{ $invitation->venue_address ?: 'Lokasi acara akan segera diinformasikan.' }}
          </p>
        </div>
      @endif

      <div class="ev-actions">
        <a href="{{ $calendarUrl ?: '#' }}" class="btn-line" id="saveDate" @if($calendarUrl) target="_blank" rel="noopener" @endif>Save the date</a>
        <a href="{{ $mapsTrackedUrl }}" class="btn-line" target="_blank" rel="noopener">Google Maps</a>
      </div>
    </div>
  </div>
  <div class="map rv" id="mapBox">
    <div id="leafletMap" aria-label="Peta lokasi acara"></div>
    <a class="map-open" href="{{ $mapsTrackedUrl }}" id="mapLink" target="_blank" rel="noopener">Buka di Maps ↗</a>
  </div>
</section>

<!-- ===================== RSVP ===================== -->
<section class="rsvp" id="rsvp">
  <div class="rsvp-in">
    <form id="rsvpForm" action="{{ $isDemoMode ? '#' : route('invitation.rsvp', $invitation->slug) }}" method="POST" class="rv" novalidate>
      @csrf
      @if(!empty($guest?->id))
        <input type="hidden" name="guest_id" value="{{ $guest->id }}">
      @endif
      <h3>Reservation (RSVP)</h3>
      <p class="rsvp-hint">{{ $personalization['rsvp_hint'] }}</p>
      <input class="fld" name="name" type="text" placeholder="Your full name" autocomplete="name" value="{{ $guestName }}" required>
      <input class="fld" name="phone" type="tel" placeholder="Whatsapp number ex: 6289666613131" autocomplete="tel" value="{{ $guest->phone ?? '' }}">
      <select class="fld" name="pax" aria-label="Number of guests">
        @for($p = 1; $p <= 10; $p++)
          <option value="{{ $p }}">{{ $p }} {{ $p === 1 ? 'Guest' : 'Guests' }}</option>
        @endfor
      </select>
      <textarea class="fld" name="message" rows="2" placeholder="Optional note for the couple" style="resize:vertical"></textarea>
      <p class="opt-title">Confirmation</p>
      <label class="opt"><input type="radio" name="status" value="attending" checked> Yes, I'll be there</label>
      <label class="opt"><input type="radio" name="status" value="maybe"> Maybe / Still confirming</label>
      <label class="opt"><input type="radio" name="status" value="not_attending"> Sorry, I can't</label>
      <button class="btn-gold" type="submit" id="rsvpSubmit">{{ $personalization['cta'] ?: 'Submit confirmation' }}</button>
      <span class="ok" id="rsvpStatus" role="status"></span>
    </form>
  </div>
</section>

<!-- ===================== LIVE STREAMING ===================== -->
@if($hasLivestream)
<section class="gold live" id="live">
  <div class="pill ph rv rv-clip {{ $livePhoto ? 'has-img' : '' }}" data-label="FOTO KAPSUL">
    @if($livePhoto)
      <img src="{{ $livePhoto }}" alt="Live Streaming {{ $coupleName }}" loading="lazy" decoding="async">
    @endif
  </div>
  <div class="txt rv" style="--d:.2s">
    <h3><em>Live</em> Streaming</h3>
    <p>Meet us <b>virtually</b> to witness our wedding</p>
    <p>Please join the live streaming session using the link below.</p>
    <a class="btn-line light" id="liveLink" href="{{ $invitation->livestream_url }}" target="_blank" rel="noopener">{{ $invitation->livestream_label ?: 'Go to streaming' }}</a>
  </div>
</section>
@endif

<!-- ===================== SEND YOUR GIFT ===================== -->
@if($hasGiftSection)
<section class="gift" id="gift">
  <h3 class="gift-title rv">Send <em>your gift</em></h3>
  <div class="gift-card rv" style="--d:.15s">
    <div class="col">
      <p class="note">Doa restu Anda merupakan karunia yang sangat berarti bagi kami. Namun jika memberi adalah ungkapan tanda kasih, Anda dapat menggunakan fitur berikut.</p>
      @if($hasBankAccounts || $hasLegacyBank)
        <label class="gopt"><input type="radio" name="gift" value="transfer" checked><span><strong>Direct transfer</strong>Transfer directly to the account listed</span></label>
      @endif
      @if(!empty($invitation->gift_address))
        <label class="gopt"><input type="radio" name="gift" value="send" {{ (!$hasBankAccounts && !$hasLegacyBank) ? 'checked' : '' }}><span><strong>Send gift</strong>Send gifts to the address listed</span></label>
      @endif
    </div>
    <div class="col">
      @if($hasBankAccounts || $hasLegacyBank)
        <div class="gpanel on" data-panel="transfer">
          <p>Transfer directly to the account below:</p>
          @if($hasBankAccounts)
            @foreach($invitation->bankAccounts as $acc)
              <div class="acct">
                <div class="bank-row">
                  <img class="bank-logo" src="{{ \App\Support\BankLogo::assetUrl($acc->bank_name) }}" alt="{{ $acc->bank_name }}">
                  <span class="bank">{{ $acc->bank_name }}</span>
                </div>
                <span class="no">
                  {{ $acc->account_number }}
                  <button class="copy" type="button" data-copy="{{ $acc->account_number }}" aria-label="Salin nomor rekening {{ $acc->bank_name }}">
                    <svg viewBox="0 0 24 24"><rect x="8" y="8" width="12" height="12" rx="2"/><path d="M16 8V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h2"/></svg>
                  </button>
                </span>
                <span class="bank">a/n {{ $acc->account_name }}</span>
              </div>
            @endforeach
          @else
            <div class="acct">
              <div class="bank-row">
                <img class="bank-logo" src="{{ \App\Support\BankLogo::assetUrl($invitation->bank_name) }}" alt="{{ $invitation->bank_name }}">
                <span class="bank">{{ $invitation->bank_name }}</span>
              </div>
              <span class="no">
                {{ $invitation->bank_account_number }}
                <button class="copy" type="button" data-copy="{{ $invitation->bank_account_number }}" aria-label="Salin nomor rekening">
                  <svg viewBox="0 0 24 24"><rect x="8" y="8" width="12" height="12" rx="2"/><path d="M16 8V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h2"/></svg>
                </button>
              </span>
              <span class="bank">a/n {{ $invitation->bank_account_name ?: $coupleName }}</span>
            </div>
          @endif
        </div>
      @endif

      @if(!empty($invitation->gift_address))
        <div class="gpanel {{ (!$hasBankAccounts && !$hasLegacyBank) ? 'on' : '' }}" data-panel="send">
          <p>Send gifts to the address below:</p>
          <div class="acct">
            <span class="bank">{{ $invitation->gift_address }}</span>
            <button class="copy" type="button" style="margin-top:8px;width:auto;font-size:10px;letter-spacing:.14em;text-transform:uppercase;gap:6px" data-copy="{{ $invitation->gift_address }}">
              <svg viewBox="0 0 24 24" style="width:13px;height:13px"><rect x="8" y="8" width="12" height="12" rx="2"/><path d="M16 8V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h2"/></svg>
              Copy Address
            </button>
          </div>
        </div>
      @endif
    </div>
  </div>
</section>
@endif

<!-- ===================== WISHES ===================== -->
<section class="wishes {{ $hasGiftSection ? '' : 'no-gift' }}" id="wishes">
  <div class="wish-grid">
    <form class="wish-form rv" id="wishForm" action="{{ $isDemoMode ? '#' : route('invitation.wish', $invitation->slug) }}" method="POST" novalidate>
      @csrf
      <h3>Wishes</h3>
      <input class="wf" name="name" type="text" placeholder="Your full name" value="{{ $guestName }}" required>
      <textarea class="wf" name="message" placeholder="ex: congrats for this event" required></textarea>
      <button class="btn-gold" type="submit" id="wishSubmit">Submit now</button>
      <span class="ok" id="wishStatus" role="status"></span>
    </form>
    <div class="wl rv" id="wishList" style="--d:.15s">
      @if($invitation->wishes && $invitation->wishes->count() > 0)
        @foreach($invitation->wishes as $wish)
          <div class="item">
            <h5>{{ $wish->name }}</h5>
            <small>{{ $wish->created_at ? $wish->created_at->diffForHumans() : 'Baru saja' }}</small>
            <blockquote>"{{ $wish->message }}"</blockquote>
          </div>
        @endforeach
      @else
        <p id="emptyWishMsg" style="font-size:11.5px;color:var(--cream-dim)">Belum ada ucapan. Jadilah yang pertama memberikan doa restu!</p>
      @endif
    </div>
  </div>
</section>

<!-- ===================== PENUTUP ===================== -->
<section class="closing" id="closing">
  <div class="ph {{ $closingPhoto ? 'has-img' : '' }}" data-label="FOTO PENUTUP (berwarna)">
    @if($closingPhoto)
      <img src="{{ $closingPhoto }}" alt="{{ $coupleName }}" loading="lazy" decoding="async">
    @endif
  </div>
  <div class="closing-fade"></div>
  <div class="closing-in">
    <p class="thanks rv">{{ $closingText }}</p>
    @if(!empty($invitation->host_name))
      <div class="invite rv" style="--d:.15s">
        <b>HOST / FAMILY:</b>
        {{ $invitation->host_name }}
      </div>
    @endif
    @if($igStoryPhoto && !$isDemoMode)
      <a class="story-dl rv" style="--d:.2s" href="{{ route('invitation.ig-story.download', $invitation->slug) }}">Download IG Story</a>
    @endif
    <p class="footer-copy rv" style="--d:.25s">{{ $footerText }}</p>
  </div>
  <p class="sig rv" style="--d:.3s">{{ $brideFirst }}<br><small>and</small>{{ $groomFirst }}</p>
</section>

</main>

<!-- ===================== LIGHTBOX ===================== -->
<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Pratinjau foto">
  <img id="lightboxImg" src="" alt="">
</div>

<!-- ===================== TOMBOL MUSIK ===================== -->
@if($musicUrl)
  <button class="music" id="musicBtn" type="button" aria-label="Putar / jeda musik">
    <span class="note">♪</span>
    <svg viewBox="0 0 24 24" aria-hidden="true">
      <g class="disc"><circle cx="12" cy="13" r="8"/><circle cx="12" cy="13" r="2.4"/><path d="M7 9.5a6.5 6.5 0 0 1 4-2" opacity=".6"/></g>
      <path d="M18 3.5l-3.2 7.2"/><circle cx="18.3" cy="3.3" r="1"/>
    </svg>
  </button>
  <audio id="bgm" src="{{ $musicUrl }}" loop preload="none"></audio>
@endif

<script>
const TEMPLATE_CONFIG = {
  isDemoMode: @json($isDemoMode),
  coupleNames: @json($coupleName),
  weddingDate: @json($targetIso),
  weddingEnd: @json($endIso),
  youtubeId: @json($youtubeId),
  mapQuery: @json($mapQuery),
  venueName: @json($invitation->venue_name ?: 'Lokasi Acara'),
  venueAddress: @json($invitation->venue_address ?: ''),
  venueLat: @json($venueLat),
  venueLng: @json($venueLng),
  calendarUrl: @json($calendarUrl),
  hasMusic: @json(!empty($musicUrl)),
  eventTitle: @json('The Wedding of ' . $coupleName),
  eventLocation: @json(trim((string) ($invitation->venue_name . ($invitation->venue_address ? ', ' . $invitation->venue_address : '')))),
};

const $  = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => [...r.querySelectorAll(s)];
const pad = n => String(n).padStart(2, '0');
const csrfToken = $('meta[name="csrf-token"]')?.getAttribute('content') || '';

function showToast(msg) {
  const t = $('#toast');
  if (!t) return;
  t.textContent = msg;
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 2800);
}

/* URL ?to= fallback for guest name */
const urlGuest = new URLSearchParams(location.search).get('to');
if (urlGuest) {
  const coverGuestEl = $('#coverGuestName');
  if (coverGuestEl && coverGuestEl.textContent.trim() === 'Tamu Undangan') {
    coverGuestEl.textContent = urlGuest;
  }
  $$('input[name="name"]').forEach(inp => { if (!inp.value) inp.value = urlGuest; });
}

/* LOADER -> COVER */
window.addEventListener('load', () => setTimeout(() => document.body.classList.add('ready'), 900));
setTimeout(() => document.body.classList.add('ready'), 3000);

/* MUSIK */
const bgm = $('#bgm'), musicBtn = $('#musicBtn');
let playing = false;
function setMusic(on) {
  if (!bgm || !musicBtn || !TEMPLATE_CONFIG.hasMusic) return;
  playing = on;
  musicBtn.classList.toggle('playing', on);
  if (on) {
    bgm.play().catch(() => { playing = false; musicBtn.classList.remove('playing'); });
  } else {
    bgm.pause();
  }
}
if (musicBtn) musicBtn.addEventListener('click', () => setMusic(!playing));

/* BUKA UNDANGAN */
const cover = $('#cover');
$('#openBtn').addEventListener('click', () => {
  cover.classList.add('open');
  document.body.classList.remove('locked');
  document.body.classList.add('opened');
  window.scrollTo(0, 0);
  setMusic(true);
  startReveal();
  setTimeout(() => { cover.style.display = 'none'; }, 1700);
});

/* SCROLL REVEAL */
function revealInView() {
  const vh = innerHeight || document.documentElement.clientHeight;
  $$('.rv:not(.in), [data-reveal-self]:not(.in), .burst:not(.in)').forEach(el => {
    const r = el.getBoundingClientRect();
    if (r.top < vh * 0.96 && r.bottom > 0) {
      el.classList.add('in');
    }
  });
}

function startReveal() {
  const io = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('in');
        io.unobserve(e.target);
      }
    });
  }, { threshold: 0.02, rootMargin: '0px 0px 80px 0px' });
  $$('.rv, [data-reveal-self], .burst').forEach(el => io.observe(el));

  const storySection = $('#story');
  if (storySection) {
    const storyIo = new IntersectionObserver(entries => {
      if (entries.some(e => e.isIntersecting)) {
        $$('#story .rv, #story .rv-clip').forEach(el => el.classList.add('in'));
        storyIo.disconnect();
      }
    }, { threshold: 0.01, rootMargin: '0px 0px 100px 0px' });
    storyIo.observe(storySection);
  }

  addEventListener('scroll', revealInView, { passive: true });
  setTimeout(revealInView, 120);
}

/* PARALLAX GALERI */
const parallaxEls = $$('[data-speed]');
let ticking = false;
function parallax() {
  const vh = innerHeight;
  parallaxEls.forEach(el => {
    const r = el.getBoundingClientRect();
    if (r.bottom < -200 || r.top > vh + 200) return;
    const y = (r.top + r.height / 2 - vh / 2) * parseFloat(el.dataset.speed) * -1;
    el.style.translate = `0 ${y.toFixed(1)}px`;
  });
  ticking = false;
}
addEventListener('scroll', () => { if (!ticking) { requestAnimationFrame(parallax); ticking = true; } }, { passive: true });
if (!matchMedia('(prefers-reduced-motion: reduce)').matches) parallax();

/* COUNTDOWN */
const target = new Date(TEMPLATE_CONFIG.weddingDate).getTime();
function tick() {
  let d = Math.max(0, target - Date.now());
  const days = Math.floor(d / 864e5); d %= 864e5;
  const h = Math.floor(d / 36e5);     d %= 36e5;
  const m = Math.floor(d / 6e4);      d %= 6e4;
  const s = Math.floor(d / 1e3);
  $('#cdD').textContent = pad(days);
  $('#cdH').textContent = pad(h);
  $('#cdM').textContent = pad(m);
  $('#cdS').textContent = pad(s);
}
tick(); setInterval(tick, 1000);

/* VIDEO YOUTUBE */
const playBtn = $('#playBtn');
if (playBtn) {
  playBtn.addEventListener('click', () => {
    if (!TEMPLATE_CONFIG.youtubeId) return;
    const f = document.createElement('iframe');
    f.src = `https://www.youtube-nocookie.com/embed/${encodeURIComponent(TEMPLATE_CONFIG.youtubeId)}?autoplay=1&rel=0`;
    f.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
    f.allowFullscreen = true;
    $('#video').appendChild(f);
    playBtn.remove();
    setMusic(false);
  });
}

/* LOVE STORY HORIZONTAL AUTO-SCROLL + MANUAL DRAG/SWIPE */
(() => {
  const track = $('#storyTrack');
  if (!track) return;
  const prevBtn = $('#storyPrev');
  const nextBtn = $('#storyNext');
  let isPaused = false;
  let resumeTimer = null;
  let isDown = false;
  let startX = 0;
  let scrollStart = 0;

  const pauseTemporarily = (ms = 3500) => {
    isPaused = true;
    clearTimeout(resumeTimer);
    resumeTimer = setTimeout(() => { isPaused = false; }, ms);
  };

  const stepAmount = () => {
    const card = track.querySelector('.chapter');
    return card ? card.offsetWidth + 28 : 340;
  };

  if (prevBtn) {
    prevBtn.addEventListener('click', () => {
      pauseTemporarily();
      track.scrollBy({ left: -stepAmount(), behavior: 'smooth' });
    });
  }
  if (nextBtn) {
    nextBtn.addEventListener('click', () => {
      pauseTemporarily();
      if (track.scrollLeft + track.clientWidth >= track.scrollWidth - 8) {
        track.scrollTo({ left: 0, behavior: 'smooth' });
      } else {
        track.scrollBy({ left: stepAmount(), behavior: 'smooth' });
      }
    });
  }

  track.addEventListener('mouseenter', () => { isPaused = true; });
  track.addEventListener('mouseleave', () => { isDown = false; isPaused = false; });
  track.addEventListener('touchstart', () => pauseTemporarily(5000), { passive: true });
  track.addEventListener('wheel', () => pauseTemporarily(4000), { passive: true });

  track.addEventListener('mousedown', e => {
    isDown = true;
    isPaused = true;
    startX = e.pageX - track.offsetLeft;
    scrollStart = track.scrollLeft;
  });
  track.addEventListener('mousemove', e => {
    if (!isDown) return;
    e.preventDefault();
    const x = e.pageX - track.offsetLeft;
    track.scrollLeft = scrollStart - (x - startX) * 1.2;
  });
  addEventListener('mouseup', () => {
    if (!isDown) return;
    isDown = false;
    pauseTemporarily(3000);
  });

  if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
    setInterval(() => {
      if (isPaused || document.hidden || track.scrollWidth <= track.clientWidth + 4) return;
      if (track.scrollLeft + track.clientWidth >= track.scrollWidth - 8) {
        track.scrollTo({ left: 0, behavior: 'smooth' });
      } else {
        track.scrollBy({ left: stepAmount(), behavior: 'smooth' });
      }
    }, 3600);
  }
})();

/* PETA LEAFLET */
(() => {
  const mapEl = $('#leafletMap');
  if (!mapEl || typeof L === 'undefined') return;

  const fallbackLat = -6.2088;
  const fallbackLng = 106.8456;
  const initialLat = TEMPLATE_CONFIG.venueLat !== null ? TEMPLATE_CONFIG.venueLat : fallbackLat;
  const initialLng = TEMPLATE_CONFIG.venueLng !== null ? TEMPLATE_CONFIG.venueLng : fallbackLng;

  const map = L.map(mapEl, {
    scrollWheelZoom: false,
    zoomControl: true,
  }).setView([initialLat, initialLng], 15);

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap',
  }).addTo(map);

  const goldPin = L.divIcon({
    className: '',
    html: '<div style="width:18px;height:18px;border-radius:50% 50% 50% 0;background:#c9a96a;border:2px solid #1c1c1c;transform:rotate(-45deg);box-shadow:0 2px 10px rgba(0,0,0,.55)"></div>',
    iconSize: [18, 18],
    iconAnchor: [9, 18],
    popupAnchor: [0, -18],
  });

  const escapeHtml = str => String(str || '').replace(/[&<>"']/g, ch => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
  }[ch]));

  const popupHtml = `<strong>${escapeHtml(TEMPLATE_CONFIG.venueName)}</strong>` +
    (TEMPLATE_CONFIG.venueAddress ? `<br><span style="opacity:.8">${escapeHtml(TEMPLATE_CONFIG.venueAddress)}</span>` : '');

  const marker = L.marker([initialLat, initialLng], { icon: goldPin }).addTo(map).bindPopup(popupHtml);

  const openBtn = $('#openBtn');
  if (openBtn) {
    openBtn.addEventListener('click', () => setTimeout(() => map.invalidateSize(), 600));
  }

  if (TEMPLATE_CONFIG.venueLat === null || TEMPLATE_CONFIG.venueLng === null) {
    const query = (TEMPLATE_CONFIG.mapQuery || '').trim();
    if (query) {
      fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(query)}`)
        .then(res => res.json())
        .then(results => {
          if (Array.isArray(results) && results.length > 0) {
            const lat = parseFloat(results[0].lat);
            const lon = parseFloat(results[0].lon);
            if (!Number.isNaN(lat) && !Number.isNaN(lon)) {
              map.setView([lat, lon], 15);
              marker.setLatLng([lat, lon]).openPopup();
            }
          }
        })
        .catch(() => {});
    }
  } else {
    marker.openPopup();
  }
})();

/* SAVE THE DATE (.ics fallback when no Google Calendar URL) */
const saveDateBtn = $('#saveDate');
if (saveDateBtn && !TEMPLATE_CONFIG.calendarUrl) {
  saveDateBtn.addEventListener('click', e => {
    e.preventDefault();
    const fmt = iso => new Date(iso).toISOString().replace(/[-:]|\.\d{3}/g, '');
    const ics = [
      'BEGIN:VCALENDAR', 'VERSION:2.0', 'BEGIN:VEVENT',
      `DTSTART:${fmt(TEMPLATE_CONFIG.weddingDate)}`,
      `DTEND:${fmt(TEMPLATE_CONFIG.weddingEnd)}`,
      `SUMMARY:${TEMPLATE_CONFIG.eventTitle}`,
      `LOCATION:${TEMPLATE_CONFIG.eventLocation}`,
      'END:VEVENT', 'END:VCALENDAR'
    ].join('\r\n');
    const a = document.createElement('a');
    a.href = URL.createObjectURL(new Blob([ics], { type: 'text/calendar' }));
    a.download = 'save-the-date.ics';
    a.click();
    URL.revokeObjectURL(a.href);
  });
}

/* GIFT TABS & COPY */
$$('input[name="gift"]').forEach(r => r.addEventListener('change', () => {
  $$('.gpanel').forEach(p => p.classList.toggle('on', p.dataset.panel === r.value));
}));

$$('[data-copy]').forEach(btn => {
  btn.addEventListener('click', async () => {
    const val = btn.dataset.copy || '';
    try {
      await navigator.clipboard.writeText(val);
    } catch (_) {
      const t = document.createElement('textarea');
      t.value = val;
      document.body.appendChild(t);
      t.select();
      document.execCommand('copy');
      t.remove();
    }
    showToast('Berhasil disalin ke clipboard');
  });
});

/* LIGHTBOX GALERI */
const lb = $('#lightbox'), lbImg = $('#lightboxImg');
$$('[data-lightbox]').forEach(el => {
  el.addEventListener('click', () => {
    lbImg.src = el.dataset.lightbox;
    lb.classList.add('open');
  });
});
lb.addEventListener('click', () => lb.classList.remove('open'));

/* RSVP (AJAX ke route invitation.rsvp) */
$('#rsvpForm').addEventListener('submit', async e => {
  e.preventDefault();
  const form = e.target, out = $('#rsvpStatus'), btn = $('#rsvpSubmit');
  out.classList.remove('err');
  if (!form.name.value.trim()) {
    out.classList.add('err');
    out.textContent = 'Please fill in your full name.';
    form.name.focus();
    return;
  }
  if (TEMPLATE_CONFIG.isDemoMode) {
    out.textContent = 'Demo mode: RSVP diterima secara lokal.';
    showToast('Demo mode: RSVP tersimpan');
    return;
  }
  const orig = btn.textContent;
  btn.disabled = true;
  btn.textContent = 'Sending...';
  try {
    const res = await fetch(form.action, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': csrfToken,
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json',
      },
      body: new FormData(form),
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
      out.classList.add('err');
      out.textContent = data.message || 'Gagal menyimpan RSVP. Mohon periksa kembali data Anda.';
      return;
    }
    out.textContent = data.message || 'Thank you! Your confirmation has been saved.';
    showToast(out.textContent);
  } catch (_) {
    out.classList.add('err');
    out.textContent = 'Terjadi kesalahan jaringan. Silakan coba lagi.';
  } finally {
    btn.disabled = false;
    btn.textContent = orig;
  }
});

/* WISHES (AJAX ke route invitation.wish, textContent aman dari XSS) */
function prependWish(name, msg) {
  const empty = $('#emptyWishMsg');
  if (empty) empty.remove();
  const it = document.createElement('div');
  it.className = 'item';
  const h = document.createElement('h5'); h.textContent = name;
  const s = document.createElement('small'); s.textContent = 'Baru saja';
  const q = document.createElement('blockquote'); q.textContent = '"' + msg + '"';
  it.append(h, s, q);
  $('#wishList').prepend(it);
}

$('#wishForm').addEventListener('submit', async e => {
  e.preventDefault();
  const form = e.target, out = $('#wishStatus'), btn = $('#wishSubmit');
  out.classList.remove('err');
  const name = form.name.value.trim();
  const message = form.message.value.trim();
  if (!name || !message) {
    out.classList.add('err');
    out.textContent = 'Please fill in your name and message.';
    return;
  }
  if (TEMPLATE_CONFIG.isDemoMode) {
    prependWish(name, message);
    out.textContent = 'Demo mode: ucapan ditambahkan secara lokal.';
    form.message.value = '';
    return;
  }
  const orig = btn.textContent;
  btn.disabled = true;
  btn.textContent = 'Sending...';
  try {
    const res = await fetch(form.action, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': csrfToken,
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json',
      },
      body: new FormData(form),
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
      out.classList.add('err');
      out.textContent = data.message || 'Gagal mengirim ucapan. Silakan coba lagi.';
      return;
    }
    prependWish(name, message);
    out.textContent = data.message || 'Thank you for your wishes!';
    showToast(out.textContent);
    form.message.value = '';
  } catch (_) {
    out.classList.add('err');
    out.textContent = 'Terjadi kesalahan jaringan. Silakan coba lagi.';
  } finally {
    btn.disabled = false;
    btn.textContent = orig;
  }
});
</script>
</body>
</html>
