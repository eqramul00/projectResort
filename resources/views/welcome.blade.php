<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#3b2418">
    <title>A beach stay in Cox’s Bazar | McLovin Hotel</title>
    <link rel="icon" href="{{ asset('mclovin/monogram.webp') }}">
    <style>
@font-face { font-family: Instrument; src: url("{{ asset('mclovin/fonts/regular.ttf') }}") format("truetype"); font-display: swap; }
@font-face { font-family: Instrument; src: url("{{ asset('mclovin/fonts/italic.ttf') }}") format("truetype"); font-style: italic; font-display: swap; }
:root {
    --brown: #3b2418; --dark: #24160f; --cream: #f2e8da; --paper: #faf5ee;
    --blue: #8ec5ff; --mute: #6b5749; --line: #cbbbaa;
    --display: Instrument, Georgia, serif;
}
* { box-sizing: border-box; }
[hidden] { display: none !important; }
body { margin: 0; background: var(--cream); color: var(--brown); font: 1rem/1.55 system-ui, sans-serif; }
img { display: block; max-width: 100%; }
a { color: inherit; text-underline-offset: .25em; }
button, input, select { font: inherit; }
button, summary, select { cursor: pointer; }
:focus-visible { outline: 3px solid #276ca4; outline-offset: 3px; }
.mast :focus-visible, .arrival :focus-visible, .foot :focus-visible { outline-color: var(--blue); }
.wrap { width: min(90%, 85rem); margin-inline: auto; }
.section { padding-block: clamp(3.5rem, 7vw, 7rem); }
.skip, .sr { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); }
.skip:focus { z-index: 20; width: auto; height: auto; clip-path: none; padding: .8rem; background: white; }
h1, h2, h3, .brand { font-family: var(--display); font-weight: 400; line-height: .98; margin: 0; }
h1 { font-size: clamp(3.9rem, 7.8vw, 7.4rem); }
h2 { font-size: clamp(2.8rem, 5.3vw, 5rem); }
h3 { font-size: clamp(1.85rem, 2.8vw, 2.6rem); }
p { margin: 0; }
.kicker { font-size: .72rem; font-weight: 650; text-transform: uppercase; letter-spacing: .16em; margin: 0 0 .9rem; }
.mast, .foot { background: var(--dark); color: var(--cream); }
.bar, .nav, .foot-row, .section-head { display: flex; align-items: center; gap: 1.2rem; }
.bar { min-height: 5.2rem; border-bottom: 1px solid #ffffff29; position: relative; z-index: 5; }
.brand { display: inline-flex; align-items: center; gap: .55rem; font-size: 2.05rem; text-decoration: none; white-space: nowrap; }
.nav { margin-inline: auto; gap: clamp(1rem, 2.3vw, 2.8rem); font-size: .9rem; }
.nav a, .menu a { text-decoration: none; }
.nav a:hover, .menu a:hover, .foot a:hover { text-decoration: underline; }
.menu { position: relative; margin-left: auto; font-size: .9rem; }
.menu summary { padding: .7rem .25rem; list-style: none; white-space: nowrap; }
.menu summary::-webkit-details-marker { display: none; }
.menu summary::after { content: "+"; margin-left: .28rem; }
.menu[open] summary::after { content: "−"; }
.menu nav { position: absolute; right: 0; top: 100%; width: 13.5rem; padding: .7rem; background: var(--paper); color: var(--brown); box-shadow: 0 1rem 2.5rem #20140f33; }
.menu nav a, .menu nav button { display: block; width: 100%; text-align: left; padding: .5rem .7rem; }
.menu nav button { background: none; color: inherit; border: 0; }
.btn { display: inline-flex; align-items: center; justify-content: center; gap: .8rem; min-height: 2.9rem; padding: .75rem 1.2rem; border: 0; border-radius: .2rem; text-decoration: none; font-weight: 650; }
.blue { background: var(--blue); color: var(--dark); }
.btn:hover { filter: brightness(.93); }
.text-link, .light-link { display: inline-block; width: fit-content; font-weight: 600; text-decoration: none; border-bottom: 1px solid currentColor; }
.light-link { color: var(--blue); }
.arrival { background: linear-gradient(115deg, var(--dark), var(--brown)); color: var(--cream); }
.hero-grid { display: grid; grid-template-columns: minmax(0,.86fr) minmax(0,1.38fr); gap: clamp(1rem, 3vw, 4rem); align-items: center; padding-block: clamp(2.8rem, 6vw, 6rem); }
.hero-copy .kicker, .resort .kicker { color: var(--blue); }
.hero-copy h1 { font-size: clamp(3.5rem, 7vw, 7.6rem); }
.hero-copy h1 em { white-space: nowrap; }
.hero-copy h1 em, .resort em { color: var(--blue); }
.hero-copy > p:not(.kicker), .resort p:not(.kicker) { margin: 1.55rem 0; max-width: 34ch; }
.gallery { margin: 0; min-width: 0; position: relative; }
.frames { aspect-ratio: 1.8; background: #715a48; }
.frames { display: flex; overflow-x: auto; scroll-snap-type: x mandatory; }
.frame { width: 100%; height: 100%; flex: 0 0 100%; object-fit: cover; scroll-snap-align: start; }
.hero-grid .frames { aspect-ratio: 1.53; border-radius: 42% 42% .2rem .2rem / 14% 14% .2rem .2rem; }
.frames.ready { display: block; position: relative; overflow: hidden; perspective: 900px; touch-action: pan-y pinch-zoom; cursor: grab; }
.frames.ready:active { cursor: grabbing; }
.ready .frame { position: absolute; inset: 0; transition: transform .65s cubic-bezier(.22,.7,.2,1), opacity .6s; backface-visibility: hidden; }
.ready .frame[data-side="left"] { transform: translate3d(-92%, 4%, -210px) rotateY(38deg); opacity: .25; }
.ready .frame[data-side="right"] { transform: translate3d(92%, 4%, -210px) rotateY(-38deg); opacity: .25; }
.ready .frame[data-side="front"] { z-index: 1; transform: translateZ(0); }
.rail { display: grid; grid-template-columns: 2.75rem 1fr 2.75rem; align-items: center; gap: .35rem; padding: .25rem 0; border-bottom: 1px solid var(--line); text-align: center; font-size: .75rem; }
.rail button { border: 0; background: transparent; color: inherit; font-size: 1.25rem; min-height: 2.75rem; }
.arrival .rail { border-color: #ffffff47; }
.quick { display: grid; grid-template-columns: 1.25fr 1fr 1fr auto; gap: 1.25rem; align-items: end; padding: 1.4rem 0 2.2rem; border-top: 1px solid #ffffff47; }
label { display: grid; gap: .45rem; min-width: 0; font-size: .85rem; font-weight: 600; }
input, select { min-width: 0; width: 100%; min-height: 2.95rem; border: 1px solid #ad9987; border-radius: .2rem; padding: .65rem .75rem; color: var(--brown); background: var(--paper); }
.section-head { justify-content: space-between; align-items: end; flex-wrap: wrap; margin-bottom: 2.2rem; }
.resort { display: grid; grid-template-columns: 1.12fr 1fr; background: var(--brown); color: var(--cream); }
.resort img { width: 100%; height: 100%; min-height: 22rem; max-height: 34rem; object-fit: cover; }
.resort > div { padding: clamp(2rem, 6vw, 6.5rem); align-self: center; }
.steps { counter-reset: stay; list-style: none; display: grid; grid-template-columns: repeat(3,1fr); gap: 2.2rem; margin: 2.2rem 0 0; padding: 0; }
.steps li { counter-increment: stay; border-top: 1px solid var(--line); padding-top: 1rem; }
.steps li::before { content: counter(stay, decimal-leading-zero); display: block; margin-bottom: .9rem; font-size: .8rem; color: var(--mute); }
.steps p { margin-top: .7rem; max-width: 35ch; }
.contact { background: #c9e3fb; padding-block: 3.5rem; }
.contact .section-head { margin-bottom: 0; }
address { display: grid; gap: .35rem; font-style: normal; overflow-wrap: anywhere; }
.foot-row { justify-content: space-between; flex-wrap: wrap; padding-block: 2rem; font-size: .85rem; }
.notice { margin-block: 1rem; padding: 1rem; border-left: .25rem solid var(--brown); background: #ffedd4; }
@media (max-width: 58rem) {
    .nav { display: none; }
    .quick { grid-template-columns: 1fr 1fr; }
}
@media (max-width: 44rem) {
    .bar { min-height: 4.2rem; gap: .6rem; }
    .brand { font-size: 1.45rem; gap: .25rem; }
    .brand img { width: 2rem; height: 2rem; }
    .bar .btn { gap: .3rem; padding: .6rem .7rem; font-size: .8rem; white-space: nowrap; }
    .hero-grid, .resort, .steps { grid-template-columns: 1fr; }
    .hero-grid { padding-block: 2.2rem 1.1rem; gap: 1.7rem; }
    .hero-copy h1 { font-size: clamp(4.4rem, 15vw, 6rem); }
    .hero-copy > p:not(.kicker) { margin: .9rem 0; }
    .hero-grid .frames { aspect-ratio: 1.65; }
    .quick { gap: .75rem; }
    .quick > :first-child, .quick > button { grid-column: 1 / -1; }
    .resort img { min-height: 0; height: 17rem; }
    .foot-row { align-items: start; flex-direction: column; }
}
@media (max-width: 23rem) {
    .bar { gap: .4rem; }
    .bar .brand { font-size: 1.25rem; }
    .bar .btn span { display: none; }
}
@media (prefers-reduced-motion: reduce) {
    .ready .frame { transition: none; }
}

/* Rooms and rates */
.turn-home .mast { position: sticky; top: 0; z-index: 10; }
.room-showcase {
    --espresso: #291b15; --rim: #ead9c228;
    scroll-margin-top: 5.15rem;
    padding: clamp(1.8rem, 3.7vw, 3.8rem) 0 clamp(2rem, 4vw, 4.4rem);
    background: #f2e8da;
    background: linear-gradient(125deg,#fbf4ea 2%,#f2e8da 54%,#e7d9c6);
}
.turn-head { display: flex; align-items: center; justify-content: space-between; gap: .8rem; margin-bottom: clamp(1.15rem, 2.2vw, 2.2rem); }
.turn-head h2 { font-size: clamp(3.3rem, 6vw, 6rem); line-height: .95; }
.turn-head h2 em { color: #764c36; }
.turn-head p { margin: .72rem 0 0; color: var(--mute); font-size: .95rem; }
.compare-open {
    display: inline-flex; align-items: center; gap: .65rem; flex: 0 0 auto; min-height: 2.9rem;
    padding: .55rem 1rem; color: var(--brown); background: #fffaf254; border: 1px solid #a98f76; border-radius: 2rem;
    font-size: .9rem; font-weight: 600;
}
.compare-open:hover { background: #fffaf2; border-color: #755c45; }
.list-mark { width: 1rem; height: .65rem; border-block: 1.5px solid currentColor; position: relative; }
.list-mark::before { content: ""; position: absolute; left: 0; right: .2rem; top: calc(50% - .75px); border-top: 1.5px solid currentColor; }
.turn-theatre {
    position: relative; isolation: isolate; overflow: hidden;
    width: min(94%, 88rem); margin-inline: auto; background: var(--espresso); color: var(--cream);
    border: 1px solid #4d382b; border-radius: clamp(.65rem, 1.2vw, 1.2rem);
    box-shadow: 0 1.5rem 3rem -2rem #3624169c;
}
.turn-theatre::before { content: ""; position: absolute; inset: 0; pointer-events: none; z-index: -1; background: radial-gradient(ellipse at 25% 20%, #654631, transparent 65%), linear-gradient(115deg,#35251b,#192832); }
.turn-stage { position: relative; isolation: isolate; display: flex; overflow-x: auto; height: clamp(17.5rem, 31.5vw, 28rem); scroll-snap-type: x mandatory; user-select: none; }
.turn-stage.ready { display: block; overflow: hidden; perspective: 1220px; scroll-snap-type: none; touch-action: pan-y pinch-zoom; cursor: grab; }
.turn-stage.dragging { cursor: grabbing; }
.turn-card { position: relative; flex: 0 0 66%; scroll-snap-align: center; overflow: hidden; color: #fffbf6; background: #4b3629; border-radius: .6rem; }
.turn-stage.ready .turn-card { position: absolute; top: 51%; left: 50%; width: min(65%,54rem); height: 88%; box-shadow: 0 .7rem 1.7rem #140d09a6; backface-visibility: hidden; }
.turn-stage.ready .turn-card[data-side] { cursor: pointer; }
.turn-card::before { content: ""; position: absolute; inset: 0; z-index: 3; border: 1px solid #fff5db4a; border-radius: inherit; pointer-events: none; }
.turn-card::after { content: ""; position: absolute; inset: 0; background: #1b100b; opacity: var(--shade,0); pointer-events: none; }
.turn-photo { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0; transition: opacity .32s ease; pointer-events: none; }
.turn-photo.is-visible { opacity: 1; }
.missing-photo { position: absolute; inset: 0; display: grid; place-items: center; color: var(--cream); }
.missing-thumb { width: 100%; height: 2.65rem; border-radius: .25rem; background: #ded0bd; }
.turn-caption {
    position: absolute; z-index: 1; inset: auto 0 0;
    padding: clamp(3rem,6vw,5.4rem) clamp(1.2rem,2.8vw,2.55rem) clamp(1.1rem,2vw,1.7rem);
    background: linear-gradient(transparent,#21160f99 49%,#1b120eeb); opacity: var(--caption,1); pointer-events: none;
}
.turn-caption p { display: flex; align-items: center; gap: .6rem; margin: 0 0 .45rem; color: #fff4e3; font-size: .72rem; font-weight: 650; letter-spacing: .16em; text-transform: uppercase; }
.turn-caption p::before { content: ""; width: 1.6rem; border-top: 2px solid var(--blue); }
.turn-caption h3 { font-size: clamp(2.2rem, 4.5vw, 4.8rem); line-height: .93; }
.fallback-action { display: inline-block; margin-top: .55rem; pointer-events: auto; }
.enlarge-photo {
    position: absolute; z-index: 4; top: .8rem; right: .8rem; display: grid; place-items: center;
    width: 2.8rem; height: 2.8rem; color: #fff; background: #24160f9e; border: 1px solid #fff6df69; border-radius: 50%;
}
.enlarge-photo:hover { background: #261911; }
.expand-mark { width: .92rem; height: .92rem; position: relative; }
.expand-mark::before, .expand-mark::after { content: ""; position: absolute; width: .43rem; height: .43rem; }
.expand-mark::before { left: 0; top: 0; border-top: 1.5px solid; border-left: 1.5px solid; }
.expand-mark::after { right: 0; bottom: 0; border-right: 1.5px solid; border-bottom: 1.5px solid; }
.turn-dock {
    position: relative; display: grid; grid-template-columns: 1fr auto 1fr; gap: 1rem; align-items: center;
    padding: .95rem clamp(1rem,4vw,3.8rem) 1.15rem;
    border-top: 1px solid var(--rim); background: linear-gradient(105deg,#2a1c16ef,#34251df5 60%,#291c16);
}
.dock-label { display: block; margin: 0 0 .25rem; color: #ddcdbb; font-size: .68rem; text-transform: uppercase; letter-spacing: .13em; font-weight: 650; }
.turn-price strong { display: block; font: 400 clamp(1.65rem,2.4vw,2.55rem)/1 var(--display); color: #fff8ee; }
.turn-price .on-request { font-size: clamp(1.45rem,2vw,2.05rem); }
.photo-picker { text-align: center; }
.photo-choices { display: flex; align-items: center; justify-content: center; gap: .4rem; }
.photo-choices button { width: 3.5rem; height: 2.75rem; padding: .16rem; border: 1.5px solid transparent; border-radius: .33rem; overflow: hidden; background: transparent; }
.photo-choices button[aria-pressed="true"] { border-color: var(--blue); }
.photo-choices img { width: 100%; height: 100%; object-fit: cover; border-radius: .15rem; }
.turn-book { grid-column: 3; justify-self: end; gap: 1rem; padding-inline: 1.35rem; border-radius: .38rem; background: var(--blue); color: #20160f; }
.turn-theatre :focus-visible, .photo-dialog :focus-visible { outline-color: var(--blue); }
.turn-navigator { display: flex; justify-content: center; align-items: center; gap: .9rem; width: min(94%,88rem); margin: 1rem auto 0; }
.turn-navigator > button, .compare-close, .photo-close, .angle-arrow {
    display: grid; place-items: center; flex-shrink: 0; width: 2.75rem; height: 2.75rem;
    border: 1px solid #ad957e; border-radius: 50%; color: var(--brown); background: transparent; line-height: 1; font-size: 1.05rem;
}
.turn-navigator > button:hover, .compare-close:hover { color: var(--cream); background: var(--brown); border-color: var(--brown); }
.turn-count { white-space: nowrap; letter-spacing: .13em; font-size: .77rem; font-variant-numeric: tabular-nums; }
.turn-index { display: flex; align-items: center; }
.turn-index button { width: clamp(1.35rem, 1.85vw, 1.85rem); height: 2.75rem; padding: 0 .13rem; border: 0; background: transparent; }
.turn-index button::before { content: ""; display: block; height: 3px; border-radius: 3px; background: #bdab98; }
.turn-index button[aria-current="true"]::before { background: #4f3527; box-shadow: 0 2px var(--blue); height: 4px; }
.room-sheet, .photo-dialog { padding: 0; box-shadow: 0 1.6rem 5rem #1b0e0b70; }
.room-sheet::backdrop, .photo-dialog::backdrop { background: #170e0bb5;  }
.room-sheet {
    width: min(92vw,34rem); max-width: calc(100% - 1rem); max-height: min(84vh,48rem); max-height: min(84dvh,48rem);
    color: var(--brown); background: var(--paper); border: 1px solid #c3aa90; border-radius: 1rem;
}
.room-sheet[open], .photo-dialog[open] { display: flex; flex-direction: column; }
.sheet-head, .sheet-sort, .sheet-foot { padding-inline: clamp(1rem, 2.6vw, 1.75rem); flex-shrink: 0; }
.sheet-head, .sheet-sort { display: flex; align-items: center; justify-content: space-between; gap: .8rem; }
.sheet-head { padding-top: 1.3rem; }
.sheet-head h2 { font-size: clamp(2.4rem,4vw,3.3rem); }
.sheet-sort { margin-block: 1rem .55rem; }
.sheet-sort p { color: var(--mute); font-size: .82rem; }
.sheet-sort select { width: auto; max-width: 56%; min-height: 2.55rem; font-size: .83rem; }
.room-list { list-style: none; margin: 0; padding: 0 clamp(.7rem,2vw,1.3rem); overflow-y: auto; overscroll-behavior: contain; min-height: 0; }
.room-list li + li { border-top: 1px solid #dccdbd; }
.room-list button { width: 100%; display: grid; grid-template-columns: 3.65rem 1fr auto; align-items: center; gap: .75rem; padding: .5rem .46rem; color: inherit; border: 0; background: transparent; text-align: left; }
.room-list button:hover { background: #efe5d9; }
.room-list button[aria-current="true"] { background: #dcebf5; border-radius: .3rem; }
.room-list img { width: 3.65rem; height: 2.65rem; object-fit: cover; border-radius: .25rem; }
.room-list strong, .room-list small { display: block; }
.room-list strong { font-weight: 650; font-size: .91rem; }
.room-list small { color: var(--mute); font-size: .74rem; }
.list-price { text-align: right; font-weight: 600; font-size: .82rem; }
.sheet-foot { padding-block: .85rem 1.1rem; border-top: 1px solid var(--line); font-size: .88rem; }
.photo-dialog { width: min(96vw,75rem); max-width: 98vw; max-height: 95vh; max-height: 95dvh; color: var(--cream); background: #201711; border: 1px solid #76624e; border-radius: .75rem; }
.photo-toolbar, .photo-nav { display: flex; align-items: center; gap: .8rem; padding: .65rem 1.1rem; }
.photo-toolbar { justify-content: space-between; }
.photo-toolbar h2 { font-size: clamp(1.7rem,3vw,2.65rem); }
.photo-close, .angle-arrow { border-color: #a68e76; color: var(--cream); }
.photo-close:hover, .angle-arrow:hover { background: #554236; }
.photo-view { min-height: 0; overflow: hidden; touch-action: pan-y pinch-zoom; }
.photo-view img { width: 100%; max-height: 68vh; max-height: 68dvh; object-fit: contain; }
.photo-nav { justify-content: center; font-size: .85rem; letter-spacing: .04em; }
html:has(.room-sheet[open]), html:has(.photo-dialog[open]) { overflow: hidden; }
.turn-home #about, .turn-home #how-it-works, .turn-home #contact { scroll-margin-top: 5.15rem; }
@media (max-width:44rem) {
    .room-showcase { scroll-margin-top: 4.2rem; padding-block: 1.55rem 2.2rem; }
    .turn-home #about, .turn-home #how-it-works, .turn-home #contact { scroll-margin-top: 4.2rem; }
    .turn-head { display: grid; grid-template-columns: minmax(0,1fr) auto; gap: .25rem .45rem; margin-bottom: .8rem; }
    .turn-head > div { display: contents; }
    .turn-head h2 { grid-column: 1/-1; font-size: clamp(2.85rem,11vw,4.2rem); }
    .turn-head p { grid-column: 1; font-size: .82rem; margin: 0; }
    .drag-hint { display: none; }
    .compare-open { font-size: .78rem; gap: .4rem; padding: .45rem .7rem; min-height: 2.75rem; }
    .compare-open .long-word { display: none; }
    .turn-theatre { width: 96%; border-radius: .7rem; }
    .turn-stage { height: clamp(16.6rem,70vw,25rem); }
    .turn-stage.ready .turn-card { width: 79%; height: 87%; }
    .turn-caption { padding: 2.7rem 1rem 1.05rem; }
    .turn-caption p { font-size: .62rem; gap: .4rem; margin-bottom: .3rem; }
    .turn-caption p::before { width: .9rem; }
    .turn-caption h3 { font-size: clamp(2.3rem,8.8vw,3.7rem); }
    .enlarge-photo { top: .4rem; right: .4rem; }
    .turn-dock { grid-template-columns: 1fr auto; row-gap: .8rem; padding: .8rem 1rem .85rem; }
    .turn-book { grid-column: 2; grid-row: 1; padding-inline: 1rem; font-size: .86rem; }
    .photo-picker { grid-column: 1/-1; grid-row: 2; display: flex; align-items: center; justify-content: space-between; gap: .5rem; padding-top: .6rem; border-top: 1px solid var(--rim); }
    .photo-picker .dock-label { margin: 0; }
    .photo-choices button { width: 3.1rem; }
    .turn-navigator { gap: .52rem; margin-top: .58rem; }
    .turn-index { flex: 1; max-width: 17rem; }
    .turn-index button { width: auto; flex: 1; padding-inline: .1rem; }
    .turn-count { font-size: .72rem; letter-spacing: .065em; }
    .room-sheet { inset: auto 0 0; width: 100%; max-width: 100%; margin: 0 auto; max-height: 86vh; max-height: 86dvh; border-radius: 1.1rem 1.1rem 0 0; }
    .room-list button { grid-template-columns: 2.85rem 1fr auto; gap: .55rem; }
    .room-list img { width: 2.85rem; height: 2.4rem; }
    .photo-toolbar, .photo-nav { padding: .55rem .8rem; }
}
@media (max-height: 28rem) {
    .room-sheet { max-height: 96vh; max-height: 96dvh; }
    .photo-view img { max-height: 56vh; max-height: 56dvh; }
}
@media (prefers-reduced-motion:reduce) { .turn-photo { transition: none; } }
    </style>
</head>
<body class="turn-home">
@php
    $home = route('welcome');
    $links = [
        'rooms' => 'Rooms & rates',
        'about' => 'The resort',
        'how-it-works' => 'Your stay',
        'contact' => 'Contact',
    ];
    $user = auth()->user();
    $count = $rooms->count();
    $first = $rooms->first();
    $quickRooms = $rooms->where('bookable', true);
    $heroPhotos = [
        'coastal-lobby.webp' => 'The lobby · McLovin Hotel on the walnut back wall',
        'terrace.webp' => 'The terrace · Looking out to sea',
        'shore.webp' => 'The shoreline · The Bay of Bengal at dusk',
    ];
@endphp

<a class="skip" href="#content">Skip to content</a>

<header class="mast">
    <div class="wrap bar">
        <a class="brand" href="{{ $home }}">
            <img src="{{ asset('mclovin/monogram.webp') }}" width="44" height="44" alt="">
            McLovin Hotel
        </a>
        <nav class="nav" aria-label="Main navigation">
            @foreach($links as $id => $label)
                <a href="{{ $home }}#{{ $id }}">{{ $label }}</a>
            @endforeach
        </nav>
        <details class="menu">
            <summary>Menu</summary>
            <nav aria-label="Hotel menu">
                @foreach($links as $id => $label)
                    <a href="{{ $home }}#{{ $id }}">{{ $label }}</a>
                @endforeach
                @guest
                    <a href="{{ route('guest.login') }}">Guest login</a>
                    <a href="{{ route('guest.register') }}">Create guest account</a>
                    <a href="{{ route('login') }}">Staff login</a>
                @else
                    @if($user->isGuest() || $user->canViewBookings())
                        <a href="{{ route($user->isGuest() ? 'guest.dashboard' : 'dashboard') }}">My dashboard</a>
                    @endif
                    <form method="post" action="{{ route($user->isGuest() ? 'guest.logout' : 'logout') }}">
                        @csrf
                        <button>Sign out</button>
                    </form>
                @endguest
            </nav>
        </details>
        <a class="btn blue" href="{{ route('public.book') }}">Book a stay <span aria-hidden="true">→</span></a>
    </div>
</header>

<main id="content" tabindex="-1">
    @foreach(['success', 'warning', 'error'] as $flash)
        @if(session($flash))
            <div class="wrap notice" role="{{ $flash === 'error' ? 'alert' : 'status' }}">{{ session($flash) }}</div>
        @endif
    @endforeach
    @if($errors->any())
        <div class="wrap notice" role="alert">
            <strong>Please check these details.</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

<section class="arrival">
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <p class="kicker">Cox’s Bazar · Bangladesh</p>
            <h1>Check in.<br><em>Switch off.</em></h1>
            <p>A quiet stay on the Bay of Bengal, from the warm light of the lobby to the last blue hour on the shore.</p>
            <a class="light-link" href="#rooms">Explore rooms & rates <span aria-hidden="true">↓</span></a>
        </div>
        <figure class="gallery" aria-label="Around McLovin Hotel">
            <div class="frames" role="group" aria-label="Around McLovin Hotel" tabindex="0">
                @foreach($heroPhotos as $file => $caption)
                    <img class="frame" src="{{ asset('mclovin/'.$file) }}" alt="{{ $caption }}" draggable="false"
                         loading="{{ $loop->first ? 'eager' : 'lazy' }}" @if($loop->first) fetchpriority="high" @endif>
                @endforeach
            </div>
            <figcaption class="rail" hidden>
                <button type="button" data-prev aria-label="Previous photograph of Around McLovin Hotel">←</button>
                <span data-caption aria-live="polite"></span>
                <button type="button" data-next aria-label="Next photograph of Around McLovin Hotel">→</button>
            </figcaption>
        </figure>
    </div>

    @if($quickRooms->isNotEmpty())
        <form class="wrap quick" method="get" action="{{ route('public.book') }}" data-dates>
            <label>Room
                <select name="room" required>
                    <option value="">Select a room</option>
                    @foreach($quickRooms as $room)
                        <option value="{{ $room['id'] }}">{{ $room['name'] }}</option>
                    @endforeach
                </select>
            </label>
            @foreach(['check_in' => 'Check-in', 'check_out' => 'Check-out'] as $field => $text)
                @php
                    $date = old($field, request()->query()[$field] ?? '');
                    $minimum = $field === 'check_in' ? today() : today()->addDay();
                @endphp
                <label>{{ $text }}
                    <input type="date" name="{{ $field }}" min="{{ $minimum->toDateString() }}"
                           value="{{ is_string($date) ? $date : '' }}" required>
                </label>
            @endforeach
            <button class="btn blue">Review my stay →</button>
        </form>
    @endif
</section>

<section id="rooms" class="room-showcase" aria-labelledby="rooms-heading"
         @if($first) data-room-turn aria-roledescription="carousel" @endif>
    <div class="wrap turn-head">
        <div>
            <h2 id="rooms-heading">Rooms <em>&amp; rates.</em></h2>
            @if($count > 1)
                <p id="turn-help">Swipe <span class="drag-hint">or drag </span>to explore all {{ $count }} rooms.</p>
            @endif
        </div>
        @if($first)
            <button type="button" class="compare-open" aria-label="Compare rooms" aria-haspopup="dialog" hidden>
                <span class="list-mark" aria-hidden="true"></span>
                <span>Compare<span class="long-word"> rooms</span></span>
            </button>
            <noscript><a class="text-link" href="{{ route('public.book') }}">View all rooms →</a></noscript>
        @endif
    </div>

    @if(!$first)
        <p class="wrap">Room listings are being updated. <a href="#contact">Contact reception.</a></p>
    @else
        <div class="turn-theatre">
            <div class="turn-stage" role="group" aria-label="Room photographs" tabindex="0"
                 @if($count > 1) aria-describedby="turn-help" @endif>
                @foreach($rooms as $room)
                    <article class="turn-card" role="group" aria-roledescription="slide"
                             aria-label="{{ $loop->iteration }} of {{ $count }}. {{ $room['name'] }}"
                             data-id="{{ $room['id'] }}" data-name="{{ $room['name'] }}" data-number="{{ $room['number'] }}"
                             data-rate="{{ $room['rate'] }}" data-price="{{ $room['price'] }}"
                             data-url="{{ $room['url'] }}" data-action="{{ $room['action'] }}">
                        @forelse($room['photos'] as $photo)
                            <img class="turn-photo {{ $loop->first ? 'is-visible' : '' }}" data-src="{{ $photo }}"
                                 @if($loop->first) src="{{ $photo }}" @endif
                                 alt="{{ $room['name'] }} · View {{ $loop->iteration }}" draggable="false" loading="{{ $loop->parent->first && $loop->first ? 'eager' : 'lazy' }}" decoding="async">
                        @empty
                            <span class="missing-photo">Room photographs coming soon</span>
                        @endforelse
                        <div class="turn-caption">
                            <p>@if($room['name'] !== 'Room '.$room['number'])Room {{ $room['number'] }} · @endif{{ $room['type'] }}</p>
                            <h3>{{ $room['name'] }}</h3>
                            <noscript><a class="fallback-action" href="{{ $room['url'] }}">{{ $room['price'] }} · {{ $room['action'] }} →</a></noscript>
                        </div>
                        <button type="button" class="enlarge-photo" aria-label="Enlarge photo of {{ $room['name'] }}"
                                aria-haspopup="dialog" hidden><span class="expand-mark" aria-hidden="true"></span></button>
                    </article>
                @endforeach
            </div>

            <div class="turn-dock" hidden>
                <div class="turn-price">
                    <small class="dock-label">Nightly rate</small>
                    <strong>{{ $first['price'] }}</strong>
                </div>
                <div class="photo-picker" hidden>
                    <span class="dock-label" id="angle-label">Room photos</span>
                    <div class="photo-choices" role="group" aria-labelledby="angle-label">
                        @for($i = 0; $i < 3; $i++)
                            <button type="button" hidden><img alt="" draggable="false"></button>
                        @endfor
                    </div>
                </div>
                <a class="btn turn-book" href="{{ $first['url'] }}">
                    <span data-link-text>{{ $first['action'] }}</span> <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>

        <div class="turn-navigator" role="group" aria-label="Choose a room" hidden>
            <button type="button" data-prev-room aria-label="Previous room">←</button>
            <span class="turn-count" aria-hidden="true">01 / {{ $count }}</span>
            <div class="turn-index" role="group" aria-label="Jump to a room">
                @foreach($rooms as $room)
                    <button type="button" data-jump="{{ $loop->index }}"
                            aria-label="Go to room {{ $room['number'] }}, {{ $room['name'] }}"></button>
                @endforeach
            </div>
            <button type="button" data-next-room aria-label="Next room">→</button>
        </div>
        <span class="sr" data-room-status role="status" aria-atomic="true"></span>

        <dialog class="room-sheet" aria-labelledby="compare-title">
            <div class="sheet-head">
                <h2 id="compare-title">Compare rooms</h2>
                <button type="button" class="compare-close" aria-label="Close room comparison">×</button>
            </div>
            <div class="sheet-sort">
                <p>{{ $count }} {{ $count === 1 ? 'room' : 'rooms' }} · Nightly rate</p>
                <select aria-label="Sort rooms">
                    <option value="number">Room number</option>
                    <option value="low">Lowest rate first</option>
                    <option value="high">Highest rate first</option>
                </select>
            </div>
            <ul class="room-list">
                @foreach($rooms as $room)
                    <li data-index="{{ $loop->index }}">
                        <button type="button">
                            @if(isset($room['photos'][0]))
                                <img src="{{ $room['photos'][0] }}" alt="" loading="lazy">
                            @else
                                <span class="missing-thumb" aria-hidden="true"></span>
                            @endif
                            <span>
                                <small>{{ $room['name'] === 'Room '.$room['number'] ? $room['type'] : 'Room '.$room['number'] }}</small>
                                <strong>{{ $room['name'] }}</strong>
                            </span>
                            <span class="list-price">{{ $room['price'] }}</span>
                        </button>
                    </li>
                @endforeach
            </ul>
            <div class="sheet-foot">
                <a class="text-link" href="{{ route('public.book', $dates) }}">View full room catalogue →</a>
            </div>
        </dialog>

        <dialog class="photo-dialog" aria-labelledby="photo-room">
            <div class="photo-toolbar">
                <h2 id="photo-room">{{ $first['name'] }}</h2>
                <button type="button" class="photo-close" aria-label="Close enlarged photo">×</button>
            </div>
            <div class="photo-view"><img alt="" draggable="false"></div>
            <div class="photo-nav">
                <button type="button" class="angle-arrow" data-photo-prev aria-label="Previous photo">←</button>
                <span data-photo-count role="status" aria-atomic="true"></span>
                <button type="button" class="angle-arrow" data-photo-next aria-label="Next photo">→</button>
            </div>
        </dialog>
    @endif
</section>

<section class="resort" id="about">
    <img src="{{ asset('mclovin/reception.png') }}" loading="lazy" alt="A sheltered terrace looking over the coast at Cox’s Bazar">
    <div>
        <p class="kicker">The resort</p>
        <h2>At the edge<br>of the <em>bay.</em></h2>
        <p>The coast sets the pace here. Step out into the light of Cox’s Bazar, then come back to timber, soft linen and a room of your own.</p>
        <a class="light-link" href="#contact">Talk to reception →</a>
    </div>
</section>

<section class="wrap section" id="how-it-works">
    <p class="kicker">Your stay</p>
    <h2>From dates <em>to arrival.</em></h2>
    <ol class="steps">
        <li><h3>Choose your room</h3><p>Compare the photos and nightly rates, then enter your dates and guest details.</p></li>
        <li><h3>Send your receipt</h3><p>After requesting your stay, submit your payment details for reception to review.</p></li>
        <li><h3>Look for confirmation</h3><p>Once the team confirms your reservation, you’ll receive your confirmation by email.</p></li>
    </ol>
</section>

<section class="contact" id="contact">
    <div class="wrap section-head">
        <div>
            <p class="kicker">Contact · Cox’s Bazar</p>
            <h2>Ask <em>reception.</em></h2>
        </div>
        <address>
            <a href="mailto:hello@mclovinresort.com">hello@mclovinresort.com</a>
            <a href="tel:+8801700000000">+880 1700 000000</a>
            <span><a href="https://wa.me/8801700000000">WhatsApp →</a> ·
                <a href="https://www.facebook.com/profile.php?id=100078951246241">Facebook →</a></span>
        </address>
    </div>
</section>
</main>

<footer class="foot">
    <div class="wrap foot-row">
        <a class="brand" href="{{ $home }}">McLovin Hotel</a>
        <span>Cox’s Bazar, Bangladesh</span>
        <a href="{{ $home }}#contact">Contact reception →</a>
    </div>
</footer>

<script>
document.querySelectorAll(".gallery").forEach(gallery => {
    const rail = gallery.querySelector(".rail");
    if (!rail) return;
    const strip = gallery.querySelector(".frames");
    const slides = [...strip.querySelectorAll(".frame")];
    const caption = rail.querySelector("[data-caption]");
    let active = 0;
    let start = null;
    let lastWheel = 0;

    function show(index) {
        active = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => {
            const offset = (i - active + slides.length) % slides.length;
            let side = "front";
            if (offset) side = offset <= slides.length / 2 ? "right" : "left";
            slide.dataset.side = side;
            slide.setAttribute("aria-hidden", String(i !== active));
        });
        const name = slides[active].alt.split(" · ")[0];
        caption.textContent = (active + 1) + " / " + slides.length + "　·　" + name;
    }

    show(0);
    strip.classList.add("ready");
    rail.hidden = false;
    rail.querySelector("[data-prev]").onclick = () => show(active - 1);
    rail.querySelector("[data-next]").onclick = () => show(active + 1);

    gallery.addEventListener("keydown", event => {
        if (!["ArrowLeft", "ArrowRight"].includes(event.key)) return;
        event.preventDefault();
        show(active + (event.key === "ArrowRight" ? 1 : -1));
    });
    strip.addEventListener("pointerdown", event => {
        if (!event.isPrimary || event.button !== 0) return;
        start = { x: event.clientX, y: event.clientY, id: event.pointerId };
        strip.setPointerCapture(event.pointerId);
    });
    strip.addEventListener("pointerup", event => {
        if (!start || start.id !== event.pointerId) return;
        const dx = event.clientX - start.x;
        const dy = event.clientY - start.y;
        start = null;
        if (Math.abs(dx) > 35 && Math.abs(dx) > Math.abs(dy)) show(active + (dx < 0 ? 1 : -1));
    });
    strip.addEventListener("pointercancel", () => { start = null; });
    strip.addEventListener("wheel", event => {
        if (event.ctrlKey || !event.deltaX || Math.abs(event.deltaX) <= Math.abs(event.deltaY)) return;
        event.preventDefault();
        const now = performance.now();
        if (!lastWheel || now - lastWheel > 180) show(active + Math.sign(event.deltaX));
        lastWheel = now;
    }, { passive: false });
});

const quick = document.querySelector("form[data-dates]");
if (quick) {
    const arrival = quick.elements.check_in;
    const departure = quick.elements.check_out;
    const earliest = departure.min;

    function syncDates() {
        departure.min = arrival.value && arrival.validity.valid
            ? new Date(arrival.valueAsNumber + 86400000).toISOString().slice(0, 10)
            : earliest;
    }

    quick.addEventListener("input", syncDates);
    window.addEventListener("pageshow", syncDates);
    syncDates();
}

const menu = document.querySelector(".menu");
if (menu) {
    document.addEventListener("click", event => {
        if (!menu.contains(event.target) || event.target.closest("a")) menu.open = false;
    });
    document.addEventListener("keydown", event => {
        if (event.key === "Escape" && menu.open) {
            menu.open = false;
            menu.querySelector("summary").focus();
        }
    });
}

document.querySelectorAll('[data-room-turn]').forEach(section => {
    const find = selector => section.querySelector(selector);
    const stage = find('.turn-stage');
    const cards = [...stage.children];
    const count = cards.length;
    const photos = cards.map(card => [...card.querySelectorAll('.turn-photo')]);
    const angles = cards.map(() => 0);
    const expand = cards.map(card => card.querySelector('.enlarge-photo'));
    const dots = [...section.querySelectorAll('[data-jump]')];
    const thumbs = [...section.querySelectorAll('.photo-choices button')];
    const compare = find('.room-sheet');
    const compareButton = find('.compare-open');
    const list = find('.room-list');
    const rows = [...list.children];
    const viewer = find('.photo-dialog');
    const photoView = find('.photo-view');
    const link = find('.turn-book');
    const status = find('[data-room-status]');
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
    const wrap = (value, size) => ((value % size) + size) % size;
    const distance = value => value - Math.round(value / count) * count;
    const storageKey = 'mclovin-room:' + location.pathname;

    let target = 0;
    let position = 0;
    let frame = 0;

    function showPhoto(value, announce = false) {
        const active = wrap(target, count);
        const card = cards[active];
        const pictures = photos[active];
        const angle = pictures.length ? wrap(value, pictures.length) : 0;
        const chosen = pictures[angle];
        angles[active] = angle;

        pictures.forEach((img, i) => {
            img.classList.toggle('is-visible', i === angle);
            img.setAttribute('aria-hidden', String(i !== angle));
            if (i === angle && !img.hasAttribute('src')) img.src = img.dataset.src;
        });

        thumbs.forEach((button, i) => {
            button.hidden = !pictures[i];
            if (button.hidden) return;
            const thumb = button.querySelector('img');
            if (thumb.src !== pictures[i].dataset.src) thumb.src = pictures[i].dataset.src;
            button.setAttribute('aria-label', 'Show photo ' + (i + 1) + ' of ' + card.dataset.name);
            button.setAttribute('aria-pressed', String(i === angle));
            button.tabIndex = i === angle ? 0 : -1;
        });

        find('.photo-picker').hidden = !chosen;

        const url = new URL(card.dataset.url, location.href);
        if (card.dataset.url !== '#contact') {
            if (angle > 0) url.searchParams.set('photo', angle + 1);
            if (quick) {
                for (const date of [quick.elements.check_in, quick.elements.check_out]) {
                    if (date.value && date.validity.valid) url.searchParams.set(date.name, date.value);
                    else url.searchParams.delete(date.name);
                }
            }
        }
        link.href = url.href;

        if (!chosen) return;
        const label = 'Photo ' + (angle + 1) + ' of ' + pictures.length;
        if (viewer.open) {
            const image = photoView.querySelector('img');
            image.src = chosen.dataset.src;
            image.alt = chosen.alt;
            viewer.querySelector('h2').textContent = card.dataset.name;
            find('[data-photo-count]').textContent = label;
            viewer.querySelectorAll('.angle-arrow').forEach(button => {
                button.hidden = pictures.length < 2;
            });
        } else if (announce) {
            status.textContent = card.dataset.name + '. ' + label + '.';
        }
    }

    quick?.addEventListener('input', () => showPhoto(angles[wrap(target, count)]));

    function selectRoom() {
        const active = wrap(target, count);
        const card = cards[active];
        const price = find('.turn-price strong');
        const focusWasOnPhoto = expand.includes(document.activeElement);

        cards.forEach((item, i) => {
            const current = i === active;
            item.setAttribute('aria-hidden', String(!current));
            expand[i].hidden = !current || !photos[i].length;
            dots[i].setAttribute('aria-current', String(current));
            dots[i].tabIndex = current ? 0 : -1;
            rows[i].querySelector('button').setAttribute('aria-current', String(current));
        });

        find('.turn-count').textContent = String(active + 1).padStart(2, '0') + ' / ' + count;
        price.textContent = card.dataset.price;
        price.classList.toggle('on-request', card.dataset.rate === '');
        find('[data-link-text]').textContent = card.dataset.action;
        link.setAttribute('aria-label', card.dataset.action + ' — ' + card.dataset.name);
        status.textContent = card.dataset.name + ', ' + (active + 1) + ' of ' + count + '. ' + card.dataset.price + '.';
        showPhoto(angles[active]);

        if (focusWasOnPhoto) {
            (expand[active].hidden ? stage : expand[active]).focus({preventScroll: true});
        }
    }

    const visibleCards = new Set();

    function paint(value) {
        position = value;
        cards.forEach((card, i) => {
            const delta = distance(i - value);
            const d = Math.abs(delta);
            if (d >= 2.32) {
                if (visibleCards.delete(card) || !card.style.visibility) card.style.visibility = 'hidden';
                return;
            }
            if (!visibleCards.has(card)) {
                visibleCards.add(card);
                card.style.visibility = 'visible';
            }
            const near = Math.min(d, 1);
            const far = Math.max(0, d - 1);
            const sign = Math.sign(delta);
            const x = sign * (73 * near + 57 * far);
            const z = -102 * near - 77 * far;
            const tilt = reduced.matches ? 0 : -sign * (22 * near + 9 * Math.min(far, 1));
            const scale = 1 - .11 * near - .08 * Math.min(far, 1);

            card.style.transform = `translate(-50%,-50%) translate3d(${x}%,${2 * near}%,${z}px) rotateY(${tilt}deg) scale(${scale})`;
            card.style.zIndex = String(Math.round(100 - 10 * d));
            card.style.opacity = String(Math.max(0, Math.min(1, 2.32 - d)));
            card.style.setProperty('--shade', String(Math.min(.55, .32 * d)));
            card.style.setProperty('--caption', String(Math.max(0, 1 - d)));
            card.style.pointerEvents = d <= 1.6 ? 'auto' : 'none';
            card.toggleAttribute('data-side', d > .55 && d < 1.6);
        });
    }

    function moveTo(index) {
        cancelAnimationFrame(frame);
        target = index;
        selectRoom();

        const from = position;
        const travel = target - from;
        if (reduced.matches || Math.abs(travel) < .001) {
            paint(target);
            return;
        }

        const start = performance.now();
        const duration = Math.min(740, 390 + 90 * Math.abs(travel));
        function animate(now) {
            const t = Math.min(1, (now - start) / duration);
            paint(from + travel * (1 - (1 - t) ** 3));
            if (t < 1) frame = requestAnimationFrame(animate);
        }
        frame = requestAnimationFrame(animate);
    }

    const jump = index => moveTo(target + distance(index - wrap(target, count)));
    const stepPhoto = step => showPhoto(angles[wrap(target, count)] + step, true);

    find('[data-prev-room]').onclick = () => moveTo(target - 1);
    find('[data-next-room]').onclick = () => moveTo(target + 1);
    dots.forEach((button, i) => { button.onclick = () => jump(i); });
    thumbs.forEach((button, i) => { button.onclick = () => showPhoto(i, true); });

    expand.forEach((button, i) => {
        button.onclick = () => {
            viewer.showModal();
            showPhoto(angles[i]);
        };
    });
    find('.photo-close').onclick = () => viewer.close();
    find('[data-photo-prev]').onclick = () => stepPhoto(-1);
    find('[data-photo-next]').onclick = () => stepPhoto(1);

    compareButton.onclick = () => {
        compare.showModal();
        list.querySelector('[aria-current="true"]')?.scrollIntoView({block: 'nearest'});
    };
    find('.compare-close').onclick = () => compare.close();
    rows.forEach((row, i) => {
        row.querySelector('button').onclick = () => {
            compare.close();
            jump(i);
        };
    });

    const sort = compare.querySelector('select');
    sort.onchange = () => {
        const sorted = [...rows].sort((left, right) => {
            const a = cards[Number(left.dataset.index)].dataset;
            const b = cards[Number(right.dataset.index)].dataset;
            const byNumber = a.number.localeCompare(b.number, 'en', {numeric: true});
            if (sort.value === 'number') return byNumber;
            if (a.rate === '' || b.rate === '') {
                return Number(a.rate === '') - Number(b.rate === '') || byNumber;
            }
            return (Number(a.rate) - Number(b.rate)) * (sort.value === 'low' ? 1 : -1) || byNumber;
        });
        list.append(...sorted);
        list.scrollTop = 0;
    };

    [compare, viewer].forEach(dialog => {
        dialog.addEventListener('click', event => {
            if (event.target !== dialog) return;
            const r = dialog.getBoundingClientRect();
            if (event.clientX < r.left || event.clientX > r.right ||
                event.clientY < r.top || event.clientY > r.bottom) {
                dialog.close();
            }
        });
    });

    section.addEventListener('keydown', event => {
        if (compare.open || event.altKey || event.ctrlKey || event.metaKey) return;
        if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
        event.preventDefault();

        const step = event.key === 'ArrowRight' ? 1 : -1;
        const active = wrap(target, count);
        if (viewer.open || event.target.closest('.photo-choices')) {
            if (event.key === 'Home') showPhoto(0, true);
            else if (event.key === 'End') showPhoto(photos[active].length - 1, true);
            else stepPhoto(step);

            if (!viewer.open) thumbs[angles[active]].focus({preventScroll: true});
        } else {
            if (event.key === 'Home') jump(0);
            else if (event.key === 'End') jump(count - 1);
            else if (count > 1) moveTo(target + step);

            if (event.target.matches('[data-jump]')) {
                dots[wrap(target, count)].focus({preventScroll: true});
            }
        }
    });

    // Dragging the stage changes rooms. Dragging an enlarged photo changes angles.
    function enableDrag(surface, isStage) {
        let drag = null;
        let dragFrame = 0;
        let nextPosition = 0;
        surface.addEventListener('pointerdown', event => {
            if (!event.isPrimary || event.button !== 0 || event.target.closest('button,a')) return;
            drag = {
                id: event.pointerId, x: event.clientX, y: event.clientY,
                moved: false, card: event.target.closest('.turn-card'), base: position,
                width: Math.min(440, surface.clientWidth * .55)
            };
            surface.setPointerCapture(event.pointerId);
        });

        surface.addEventListener('pointermove', event => {
            if (!drag || event.pointerId !== drag.id) return;
            const dx = event.clientX - drag.x;
            const dy = event.clientY - drag.y;

            if (!drag.moved) {
                if (Math.max(Math.abs(dx), Math.abs(dy)) < 7) return;
                if (Math.abs(dy) > Math.abs(dx)) {
                    drag = null;
                    return;
                }
                drag.moved = true;
                if (isStage) {
                    cancelAnimationFrame(frame);
                    drag.base = position;
                    stage.classList.add('dragging');
                }
            }

            if (isStage && !reduced.matches) {
                nextPosition = drag.base - Math.max(-1.15, Math.min(1.15, dx / drag.width));
                if (!dragFrame) {
                    dragFrame = requestAnimationFrame(() => {
                        dragFrame = 0;
                        paint(nextPosition);
                    });
                }
            }
        });

        function finish(event) {
            if (!drag || event.pointerId !== drag.id) return;
            const last = drag;
            drag = null;
            cancelAnimationFrame(dragFrame);
            dragFrame = 0;
            surface.classList.remove('dragging');

            const dx = event.clientX - last.x;
            const dy = event.clientY - last.y;
            const threshold = Math.min(52, surface.clientWidth * .09);
            if (event.type === 'pointerup' && Math.abs(dx) > threshold && Math.abs(dx) > Math.abs(dy)) {
                if (isStage) moveTo((last.moved ? Math.round(last.base) : target) - Math.sign(dx));
                else stepPhoto(-Math.sign(dx));
            } else if (isStage && last.moved) {
                moveTo(Math.round(last.base));
            } else if (isStage && event.type === 'pointerup' && last.card) {
                jump(cards.indexOf(last.card));
            }
        }

        surface.addEventListener('pointerup', finish);
        surface.addEventListener('pointercancel', finish);
        surface.addEventListener('lostpointercapture', finish);
    }

    if (count > 1) enableDrag(stage, true);
    enableDrag(photoView, false);

    let lastWheel = -Infinity;
    stage.addEventListener('wheel', event => {
        const dx = event.shiftKey ? event.deltaY || event.deltaX : event.deltaX;
        if (count < 2 || event.ctrlKey || !dx ||
            (!event.shiftKey && Math.abs(dx) <= Math.abs(event.deltaY))) return;
        event.preventDefault();
        const now = performance.now();
        if (now - lastWheel > 180) moveTo(target + Math.sign(dx));
        lastWheel = now;
    }, {passive: false});

    // Keep the chosen room when returning from its booking page.
    const navigation = performance.getEntriesByType('navigation')[0];
    if (location.hash === '#rooms' || navigation?.type === 'back_forward' || navigation?.type === 'reload') {
        try {
            const saved = JSON.parse(sessionStorage.getItem(storageKey));
            const index = cards.findIndex(card => card.dataset.id === saved?.id);
            if (index >= 0) {
                target = index;
                if (Number.isInteger(saved.angle) && saved.angle >= 0 && saved.angle < photos[index].length) {
                    angles[index] = saved.angle;
                }
            }
        } catch { /* Browsing with storage disabled still supports swiping. */ }
    }

    window.addEventListener('pagehide', () => {
        const i = wrap(target, count);
        try {
            sessionStorage.setItem(storageKey, JSON.stringify({id: cards[i].dataset.id, angle: angles[i]}));
        } catch { /* Storage is optional. */ }
    });

    reduced.addEventListener('change', () => moveTo(target));
    stage.classList.add('ready');
    find('.turn-dock').hidden = false;
    compareButton.hidden = false;
    find('.turn-navigator').hidden = count < 2;
    selectRoom();
    paint(target);
});
</script>
</body>
</html>
