Build a full landing page for Cliff House, a fictional six-room guesthouse cut into a cliff on the Greek island of Kea. The page is a limewashed wall. On load, the words "CLIFF" and "HOUSE" stand huge on it in Aegean blue, and an arched window cut through the middle of them shows the guesthouse at golden hour; inside the window the same letters turn white over the photo. Scrolling opens the window until the photo fills the screen, and a strip of the same wall rises under it with the pitch. Below follow a room list that swaps the photo in a tall arch, a dinner photo with a paper menu card laid on it, a deep blue "Getting Here" section with a ferry ticket, and a closing screen that repeats the hero's trick with "SEE YOU / ON KEA". Reference frame: 1440×900.

## Output
- One self-contained `index.html` starting with `<!doctype html>`: one inline `<style>` in `<head>` after the font link, and one inline `<script>` at the end of `<body>`. No frameworks or libraries. The only external requests are Google Fonts and the photos in Assets.
- `<html lang="en">`, `<meta charset="utf-8">`, viewport `width=device-width, initial-scale=1, viewport-fit=cover`, `<meta name="theme-color" content="#EFE9DF">`, `<title>Cliff House — Six rooms above the Aegean</title>`.
- Because this file is the whole page, set `body { margin: 0; background: #EFE9DF; }`. It is the only rule outside the root; skip it inside an existing project.
- The root is `<div class="ch">`. Scope every selector to `.ch` (write `.ch .rooms`, `.ch .cliff .type`, and so on). Keyframe names start with `ch-`.

## Design tokens
Declare on `.ch`:
- Colors: `--wall: #EFE9DF`, `--paper: #F7F2E9`, `--blue: #18324C`, `--terra: #B4532F`, `--terra-text: #A54C2B` (terracotta for text), `--peach: #E9A07F`, `--white: #FBF8F2`, `--mute: rgba(24,50,76,.7)`, `--line: rgba(24,50,76,.16)`.
- `--grain`, a limewash texture, copied verbatim:
  `url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='180' height='180'><filter id='n'><feTurbulence type='fractalNoise' baseFrequency='.85' numOctaves='2' stitchTiles='stitch'/><feColorMatrix values='0 0 0 0 .35 0 0 0 0 .28 0 0 0 0 .2 0 0 0 .07 0'/></filter><rect width='100%' height='100%' filter='url(%23n)'/></svg>")`
- `--pad: clamp(20px,4vw,56px)`, `--gap: clamp(40px,6vw,96px)`, `--ease: cubic-bezier(.22,1,.36,1)`, `--mono: "Geist Mono", ui-monospace, Menlo, Consolas, monospace`.
- `.ch` itself: `background: var(--grain), var(--wall)`, `color: var(--blue)`, `font-family: "Archivo", "Helvetica Neue", Arial, sans-serif`, `-webkit-font-smoothing: antialiased`.

Fonts, one `<link>` after preconnecting to fonts.googleapis.com and to fonts.gstatic.com (the second with `crossorigin`):
`https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,400..800&family=Geist+Mono:wght@400&display=swap`
Archivo is variable: widths are set with `font-variation-settings: "wdth" N`.

Base rules:
- `.ch, .ch *, .ch *::before, .ch *::after { box-sizing: border-box }`.
- Every transition below uses `var(--ease)`.
- `.ch a { color: inherit; text-decoration: none }`; `.ch a:focus-visible { outline: 2px solid var(--terra); outline-offset: 3px }`.
- The reset has zero specificity so every class rule below wins over it: `:where(.ch) :where(p,h1,h2,h3,ol,ul,dl,dd,figure) { margin: 0; padding: 0 }`. `.ch img { display: block }`.
- `.sr` (visually hidden): `position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap`.
- `.eyebrow`: `font: 400 11px/1.2 var(--mono)`, uppercase, `letter-spacing: .12em`, `--terra-text`.
- `.h2`: weight 650, `"wdth" 104`, `font-size: clamp(36px,4.4vw,68px)`, `line-height: .98`, `letter-spacing: -.03em`.
- `.body`: 16px, line-height 1.55, `--mute`, `max-width: 44ch`.
- `.btn` (solid pill): `display: inline-flex; align-items: center; gap: 10px`, background `--blue`, color `--white`, 14px, weight 600, `line-height: 1`, padding 15px 22px, radius 999px, `white-space: nowrap`, background transition 200ms `var(--ease)`; hover background `#0F2234`.
- `.btn-line` (outline pill): same flex, 14px, weight 600, `line-height: 1`, padding 14px 20px, radius 999px, `border: 1px solid var(--line)`, nowrap, border-color transition 200ms; hover `border-color: currentColor`.
- `.arrow` (the SVG arrow icon): 14×14px, `flex: none`, `fill: none`, `stroke: currentColor`, `stroke-width: 1.6`.

## Assets
Ten photos on the Foldline CDN, each in two or three widths, all `https://cdn.foldline.co/assets/open-window/…`, exactly as in the markup below:
- `hero-{900,1280,1672}.webp` (1672×941): the guesthouse, its infinity pool and the sea at golden hour.
- `room-{sea,olive,pool,terrace,lookout,cave}-{640,1024}.webp` (1024×1536): the six rooms.
- `table-{900,1536}.webp` (1536×1024): dinner on the terrace. `harbour-{900,1672}.webp` (1672×941): Korissia harbour. `bluehour-{1280,1672}.webp` (1672×941): the hero view at blue hour.

Do not download, crop, recolor, or replace them. Every element without a photo gets the background color named below, so the layout holds while photos load.

## Layout and content
Use this markup exactly (text, classes, attributes, and order). The CSS follows it, section by section.

```html
<div class="ch">
<svg width="0" height="0" style="position:absolute" aria-hidden="true"><symbol id="ch-arrow" viewBox="0 0 16 16"><path d="M2 8h11M9 4l4 4-4 4"/></symbol></svg>
<main id="main">

<section class="cliff" aria-label="Cliff House guesthouse, Kea">
  <div class="stage">
    <p class="type type-out" aria-hidden="true"><span>CLIFF</span><span>HOUSE</span></p>
    <div class="media">
      <div class="pan">
        <img class="photo"
          src="https://cdn.foldline.co/assets/open-window/hero-1672.webp"
          srcset="https://cdn.foldline.co/assets/open-window/hero-900.webp 900w,
                  https://cdn.foldline.co/assets/open-window/hero-1280.webp 1280w,
                  https://cdn.foldline.co/assets/open-window/hero-1672.webp 1672w"
          sizes="100vw" width="1672" height="941" fetchpriority="high"
          alt="A white guesthouse on a cliff above the Aegean, its long infinity pool on a stone terrace at golden hour">
      </div>
      <div class="scrim" aria-hidden="true"></div>
      <p class="type type-in" aria-hidden="true"><span>CLIFF</span><span>HOUSE</span></p>
      <div class="reveal" aria-hidden="true"></div>
    </div>
    <p class="caption"><span>Kea, Cyclades · 37.62°N 24.33°E</span></p>
    <p class="hint"><span>Scroll to open ↓</span></p>
    <nav class="nav" aria-label="Main">
      <a class="mark" href="#">Cliff House</a>
      <div class="links"><a href="#rooms">Rooms</a><a href="#table">Food</a><a href="#getting">Getting Here</a></div>
      <a class="stay" href="#book">Book a Room</a>
    </nav>
    <div class="ledge">
      <div class="pitch">
        <h1>Cut into the cliff.<br>Open to the sea.</h1>
        <p class="lede">Six rooms and one long pool on Kea, an hour by ferry from Athens.</p>
      </div>
      <dl class="facts">
        <div><dt>Island</dt><dd>Kea, Cyclades</dd></div>
        <div><dt>Ferry</dt><dd>1 h from Lavrio</dd></div>
        <div><dt>Season</dt><dd>April to October</dd></div>
      </dl>
      <div class="book"><p class="price"><b>€280</b> / night</p><a class="btn" href="#book">Book a Room</a></div>
    </div>
  </div>
</section>

<section class="rooms" id="rooms" aria-labelledby="rooms-title">
  <div class="rooms-in">
    <div class="rooms-pin">
    <figure class="rooms-arch rv">
      <img class="is-on" src="https://cdn.foldline.co/assets/open-window/room-sea-1024.webp" srcset="https://cdn.foldline.co/assets/open-window/room-sea-640.webp 640w, https://cdn.foldline.co/assets/open-window/room-sea-1024.webp 1024w" sizes="(max-width: 719px) 100vw, 40vw" alt="The Sea Room: a limewashed bedroom with an arched window over the sea" loading="lazy">
      <img src="https://cdn.foldline.co/assets/open-window/room-olive-1024.webp" srcset="https://cdn.foldline.co/assets/open-window/room-olive-640.webp 640w, https://cdn.foldline.co/assets/open-window/room-olive-1024.webp 1024w" sizes="(max-width: 719px) 100vw, 40vw" alt="The Olive Room: a white bedroom whose wooden door opens onto an old olive tree" loading="lazy">
      <img src="https://cdn.foldline.co/assets/open-window/room-pool-1024.webp" srcset="https://cdn.foldline.co/assets/open-window/room-pool-640.webp 640w, https://cdn.foldline.co/assets/open-window/room-pool-1024.webp 1024w" sizes="(max-width: 719px) 100vw, 40vw" alt="The Pool Room: glass doors open from the bed onto steps down to the infinity pool" loading="lazy">
      <img src="https://cdn.foldline.co/assets/open-window/room-terrace-1024.webp" srcset="https://cdn.foldline.co/assets/open-window/room-terrace-640.webp 640w, https://cdn.foldline.co/assets/open-window/room-terrace-1024.webp 1024w" sizes="(max-width: 719px) 100vw, 40vw" alt="The Terrace Suite: a daybed under a reed pergola beside a plunge pool at sunset" loading="lazy">
      <img src="https://cdn.foldline.co/assets/open-window/room-lookout-1024.webp" srcset="https://cdn.foldline.co/assets/open-window/room-lookout-640.webp 640w, https://cdn.foldline.co/assets/open-window/room-lookout-1024.webp 1024w" sizes="(max-width: 719px) 100vw, 40vw" alt="The Lookout: a window seat under a wide window high above the sea at sunset" loading="lazy">
      <img src="https://cdn.foldline.co/assets/open-window/room-cave-1024.webp" srcset="https://cdn.foldline.co/assets/open-window/room-cave-640.webp 640w, https://cdn.foldline.co/assets/open-window/room-cave-1024.webp 1024w" sizes="(max-width: 719px) 100vw, 40vw" alt="The Cave Room: a vaulted bedroom with a stone wall and a round window to the sea" loading="lazy">
      <figcaption><span class="rooms-cap">01 · Sea Room</span><span>Faces west</span></figcaption>
    </figure>
    </div>
    <div>
      <div class="rooms-text rv"><p class="eyebrow">Rooms</p><h2 class="h2" id="rooms-title">Six rooms.<br>No two alike.</h2><p class="body">Each one faces west, over the water. Pick one to see it.</p></div>
      <ol class="rooms-list">
        <li><a class="room is-on" href="#"><span class="no">01</span><span class="nm">Sea Room<span class="ds">An arched window over the water</span></span><span class="pr">from<b>€280</b></span><svg class="arrow" aria-hidden="true"><use href="#ch-arrow"/></svg></a></li>
        <li><a class="room" href="#"><span class="no">02</span><span class="nm">Olive Room<span class="ds">Under the old olive tree</span></span><span class="pr">from<b>€260</b></span><svg class="arrow" aria-hidden="true"><use href="#ch-arrow"/></svg></a></li>
        <li><a class="room" href="#"><span class="no">03</span><span class="nm">Pool Room<span class="ds">Three steps from the long pool</span></span><span class="pr">from<b>€320</b></span><svg class="arrow" aria-hidden="true"><use href="#ch-arrow"/></svg></a></li>
        <li><a class="room is-out" href="#"><span class="no">04</span><span class="nm">Terrace Suite<span class="ds">Its own plunge pool and pergola</span></span><span class="pr"><b>Booked to June</b></span><svg class="arrow" aria-hidden="true"><use href="#ch-arrow"/></svg></a></li>
        <li><a class="room" href="#"><span class="no">05</span><span class="nm">Lookout<span class="ds">The highest room on the cliff</span></span><span class="pr">from<b>€340</b></span><svg class="arrow" aria-hidden="true"><use href="#ch-arrow"/></svg></a></li>
        <li><a class="room" href="#"><span class="no">06</span><span class="nm">Cave Room<span class="ds">Cut into the rock, cool all summer</span></span><span class="pr">from<b>€300</b></span><svg class="arrow" aria-hidden="true"><use href="#ch-arrow"/></svg></a></li>
      </ol>
    </div>
  </div>
</section>

<section class="table" id="table" aria-labelledby="table-title">
  <div class="table-head rv"><div><p class="eyebrow">The Table</p><h2 class="h2" id="table-title">Dinner at eight.<br>One long table.</h2></div><p class="body">Whatever the boats brought in that morning, cooked over vine wood and eaten together while the sun goes down.</p></div>
  <div class="table-stage">
    <div class="table-photo rv"><img src="https://cdn.foldline.co/assets/open-window/table-1536.webp" srcset="https://cdn.foldline.co/assets/open-window/table-900.webp 900w, https://cdn.foldline.co/assets/open-window/table-1536.webp 1536w" sizes="100vw" alt="A long dinner table under a reed pergola on the terrace at dusk, candles lit, the sea behind" loading="lazy" style="object-position:50% 62%"></div>
    <div class="menu rv">
      <div class="menu-top"><p class="menu-title">Tonight</p><p class="stamp">20:00<br>KEA</p></div>
      <ol>
        <li>Tomatoes and capers<span>Kea sea salt, our own oil</span></li>
        <li>Red mullet from Korissia<span>Lemon, wild greens</span></li>
        <li>Figs with thyme honey<span>From the hill behind the house</span></li>
        <li>Assyrtiko by the carafe<span>Or ask for the list</span></li>
      </ol>
      <p class="menu-foot"><span>€48 a guest</span><span>Fridays: open table</span></p>
    </div>
  </div>
</section>

<section class="getting" id="getting" aria-labelledby="getting-title">
  <div class="getting-in">
    <div class="getting-photo rv"><img src="https://cdn.foldline.co/assets/open-window/harbour-1672.webp" srcset="https://cdn.foldline.co/assets/open-window/harbour-900.webp 900w, https://cdn.foldline.co/assets/open-window/harbour-1672.webp 1672w" sizes="(max-width: 719px) 100vw, 50vw" alt="Korissia harbour in the morning, fishing boats at the quay and a ferry coming into the bay" loading="lazy" style="object-position:86% 50%"></div>
    <div class="getting-text">
      <div class="rv" style="display:grid;gap:18px"><p class="eyebrow">Getting Here</p><h2 class="h2" id="getting-title">Two hours from Athens.<br>A world away.</h2></div>
      <div class="ticket rv">
        <div class="ticket-main">
          <div class="fromto"><p class="port"><span class="code">LAV</span><span class="city">Lavrio</span></p><span class="dash" aria-hidden="true"></span><p class="port"><span class="code">KEA</span><span class="city">Korissia</span></p></div>
          <dl><dt>Departs</dt><dt>Takes</dt><dt>Runs</dt><dd>07:30 · 17:30</dd><dd>1 hour</dd><dd>Apr – Oct</dd></dl>
        </div>
        <p class="stub"><b>1&nbsp;h</b><small>We meet <br>every boat</small></p>
      </div>
      <ol class="steps rv">
        <li>Athens Airport to Lavrio<span>40 min by taxi</span></li>
        <li>Lavrio to Korissia<span>1 h by ferry</span></li>
        <li>Korissia to Cliff House<span>15 min, we drive</span></li>
      </ol>
    </div>
  </div>
</section>

<section class="closing" id="book" aria-labelledby="book-title">
  <p class="see see-out" aria-hidden="true"><span>SEE YOU</span><span>ON KEA</span></p>
  <div class="see-win">
    <img src="https://cdn.foldline.co/assets/open-window/bluehour-1672.webp" srcset="https://cdn.foldline.co/assets/open-window/bluehour-1280.webp 1280w, https://cdn.foldline.co/assets/open-window/bluehour-1672.webp 1672w" sizes="100vw" alt="" loading="lazy">
    <p class="see see-in" aria-hidden="true"><span>SEE YOU</span><span>ON KEA</span></p>
  </div>
  <span class="see-shade" aria-hidden="true"></span>
  <div class="closing-foot rv">
    <h2 class="sr" id="book-title">See you on Kea</h2>
    <p class="note">Open April to October · From €280 a night</p>
    <div class="row"><a class="btn" href="#">Book a Room</a><a class="btn-line" href="#">Ask Us Anything</a></div>
  </div>
</section>

</main>

<footer class="foot">
  <div><p class="mark">Cliff House</p><p class="addr">Korissia, Kea<br>Cyclades 840 02, Greece</p></div>
  <div><h3>Stay</h3><ul><li><a href="#rooms">Rooms</a></li><li><a href="#table">Food</a></li><li><a href="#getting">Getting Here</a></li></ul></div>
  <div><h3>Ask</h3><ul><li><a href="#">Write to Us</a></li><li><a href="#">Gift a Stay</a></li><li><a href="#">Press</a></li></ul></div>
  <div><h3>Follow</h3><ul><li><a href="#">Instagram</a></li><li><a href="#">Journal</a></li><li><a href="#">Newsletter</a></li></ul></div>
  <p class="legal"><span>© 2027 Cliff House</span><span>Open April to October</span></p>
</footer>

</div>
```

**Hero `.cliff`.** Write every hero rule as `.ch .cliff …` (for example `.ch .cliff .ledge`, `.ch .cliff h1`), so the hero's names cannot collide with the footer's. The section holds the scroll variables `--e: 1; --b: 1; --side: 0px; --top: 0px; --bottom: 0px; --rt: 0px; --rb: 0px` (the finished state, also used without the script) and `--over: calc(clamp(0, (var(--e) - .78) * 6, 1) * 100%)`, the share of photo colors in the nav. `position: relative; height: 100svh` (fallback `100vh`); with the class `is-scrolly` (added by the script) `height: 260vh`.
- `.stage`: `position: sticky; top: 0; height: 100svh` (fallback `100vh`); `overflow: hidden`; background `radial-gradient(110% 80% at 18% 0%, rgba(255,251,243,.75), rgba(255,251,243,0) 60%), var(--grain), var(--wall)`.
- `.type` (both copies): `position: absolute; left: 0; right: 0; top: 53%; transform: translateY(-50%); display: grid; justify-items: center; pointer-events: none`; weight 800, `"wdth" 112`, `font-size: min(19vw, 34vh, 320px)`, `line-height: .86`, `letter-spacing: -.035em`, `white-space: nowrap`. Its spans are `display: block`. `.type-out` (blue, on the wall): `opacity: calc(1 - var(--e) * 2)`. `.type-in` (inside `.media`, so it only shows through the window): `color: var(--white); opacity: calc(1 - var(--e) * 1.4)`. Both copies use the same rules so their letters line up exactly.
- `.media` and `.pan`: `position: absolute; inset: 0`; `.pan` also `background: #D8CFC2` (shows in the window while the photo loads). The script sets the window's `clip-path` on `.media` (see Motion).
- `.photo`: `width: 100%; height: 100%; object-fit: cover; object-position: 50% 50%; transform: scale(calc(1.18 - .18 * var(--e)))`.
- `.scrim` (darkens the top so the nav reads over the photo): absolute inset 0, `pointer-events: none`, `opacity: var(--e)`, `linear-gradient(180deg, rgba(12,24,36,.5) 0%, rgba(12,24,36,0) 24%)`.
- `.reveal` (the wall's thickness, a soft shadow inside the opening): `position: absolute; left: var(--side); right: var(--side); top: var(--top); bottom: var(--bottom); border-radius: var(--rt) var(--rt) var(--rb) var(--rb); pointer-events: none`; `box-shadow: inset 12px 16px 26px rgba(74,46,24,.42), inset 0 0 0 1px rgba(24,50,76,.1)`; `opacity: calc(1 - var(--e) * 1.4)`.
- `.caption` and `.hint`: `position: absolute; left: 0; right: 0; text-align: center`; `font: 400 11px/1.2 var(--mono)`, uppercase, `letter-spacing: .12em`, `--mute`, `opacity: calc(1 - var(--e) * 3)`; their spans are `display: inline-block`. `.caption { bottom: calc(var(--bottom) - 34px) }` (just under the window); `.hint { bottom: 22px }`.
- `.nav`: `position: absolute; top: 0; left: 0; right: 0; z-index: 2; padding: var(--pad); display: flex; align-items: center; gap: 32px`; `color: color-mix(in srgb, var(--white) var(--over), var(--blue))`. `.cliff .mark` (the footer has its own `.foot .mark`): `margin-right: auto`, weight 700, 20px, `"wdth" 112`, `letter-spacing: .02em`. `.links`: flex, gap 32px; its links 14px, weight 500, `opacity: .72`, opacity transition 200ms, hover `opacity: 1`. `.stay`: 14px, weight 600, `line-height: 1`, padding 12px 18px, radius 999px, `background: color-mix(in srgb, var(--white) var(--over), var(--blue)); color: color-mix(in srgb, var(--blue) var(--over), var(--white))`.
- `.ledge` (a strip of the same wall that rises under the open photo): `position: absolute; left: 0; right: 0; bottom: 0; z-index: 1; display: grid; grid-template-columns: minmax(0,1.3fr) minmax(0,1fr) auto; align-items: end; gap: 28px 56px; padding: 34px var(--pad) var(--pad)`; background `radial-gradient(80% 140% at 10% 0%, rgba(255,251,243,.7), rgba(255,251,243,0) 60%), var(--grain), var(--wall)`; `box-shadow: 0 -18px 40px rgba(12,24,36,.18)`; `transform: translateY(calc((1 - var(--b)) * (100% + 80px)))`. While the hero has `is-scrolly` but not `is-open`, `.ledge` gets `pointer-events: none`.
- In the ledge: `h1` weight 650, `"wdth" 104`, `font-size: clamp(30px,3.4vw,52px)`, `line-height: 1`, `letter-spacing: -.025em`. `.lede` `margin-top: 14px; max-width: 42ch`, 15px, line-height 1.5, `--mute`. Each `.facts div`: flex, `justify-content: space-between; align-items: baseline; gap: 16px; padding: 10px 0; border-top: 1px solid var(--line)`, the last one also `border-bottom`. `dt`: `font: 400 11px/1.4 var(--mono)`, uppercase, `letter-spacing: .12em`, `--terra-text`. `dd`: 14px, weight 500. `.book`: `display: grid; gap: 14px; justify-items: end`. `.price`: 14px, `--mute`, nowrap; its `b`: `margin-right: 4px`, 32px, weight 700, `"wdth" 104`, `letter-spacing: -.02em`, `--blue`.

**Rooms `.rooms`.** `padding: clamp(96px,11vw,160px) var(--pad)`. `.rooms-in`: `display: grid; grid-template-columns: minmax(0,.9fr) minmax(0,1.1fr); gap: var(--gap); align-items: start`.
- `.rooms-pin` (the arch's wrapper): `position: sticky; top: 40px`.
- `.rooms-arch`: `position: relative; aspect-ratio: 4 / 5.2; border-radius: 999px 999px 16px 16px / 300px 300px 16px 16px; overflow: hidden; background: #D8CFC2; box-shadow: inset 0 0 0 1px var(--line)`. The browser scales these oversized radii down together, so the top is a shallow dome, not a half circle; that is intended, keep the values (the same holds for `.getting-photo`). Its `img`s: `position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0; transform: scale(1.04); transition: opacity 500ms var(--ease), transform 1200ms var(--ease)`; `img.is-on { opacity: 1; transform: none }`. `::after`: absolute inset 0, `linear-gradient(0deg, rgba(12,24,36,.5), rgba(12,24,36,0) 30%)`, `pointer-events: none`. `figcaption`: `position: absolute; z-index: 1; left: 24px; right: 24px; bottom: 22px; display: flex; justify-content: space-between; gap: 16px`, `--white`, `font: 400 11px/1 var(--mono)`, `letter-spacing: .12em`, uppercase.
- `.rooms-text`: `display: grid; gap: 22px; margin-bottom: 48px`. `.rooms-list`: `list-style: none; border-top: 1px solid var(--line)`.
- `.room` (each row is a link): `display: grid; grid-template-columns: 44px minmax(0,1fr) auto 24px; align-items: center; gap: 20px; padding: 22px 0; border-bottom: 1px solid var(--line); color: rgba(24,50,76,.55); transition: color 200ms var(--ease)`. `.no`: `font: 400 11px/1 var(--mono)`, `letter-spacing: .12em`, `--mute`. `.nm`: `font-size: clamp(22px,2.2vw,32px)`, weight 600, `letter-spacing: -.02em`, `"wdth" 104`. `.ds`: `display: block; margin-top: 6px`, 14px, weight 400, `letter-spacing: 0`, `--mute`. `.pr`: 14px, `--mute`, right-aligned, nowrap; its `b`: `display: block`, 18px, `--blue`. `.arrow`: `opacity: 0; transform: translateX(-6px)`, both transitions 200ms `var(--ease)`.
- `.room.is-on`: `color: var(--blue)`; its `.no` `--terra-text`; its `.arrow` `opacity: 1; transform: none`. `.room.is-out .pr b`: 14px, `--terra-text`.

**The Table `.table`.** `padding: clamp(48px,6vw,80px) var(--pad) clamp(140px,14vw,200px)` (the deep bottom leaves room for the card).
- `.table-head`: flex, `justify-content: space-between; align-items: flex-end; gap: 48px; margin-bottom: 48px`; its `.h2` `margin-top: 18px`.
- `.table-stage`: `position: relative`. `.table-photo`: `height: min(70vh, 640px); border-radius: 20px; overflow: hidden; background: #D8CFC2`; its `img` `width: 100%; height: 100%; object-fit: cover` (the inline `object-position` stays).
- `.menu` (a paper card set down on the photo's corner): `position: absolute; right: 56px; bottom: -56px; z-index: 1; width: 380px; padding: 30px 30px 26px; border-radius: 6px; transform: rotate(-2deg); background: var(--grain), var(--paper); box-shadow: 0 30px 60px rgba(12,24,36,.25), 0 2px 6px rgba(12,24,36,.12)`.
- `.menu-top`: flex, `justify-content: space-between; align-items: center; padding-bottom: 16px; border-bottom: 1px solid var(--line)`. `.menu-title`: weight 800, `"wdth" 112`, 26px, `letter-spacing: -.02em`. `.stamp`: `display: grid; place-items: center; width: 62px; height: 62px; border-radius: 50%; border: 1.5px solid var(--terra)`, `--terra`, `font: 400 10px/1.25 var(--mono)`, centered, `letter-spacing: .06em`, `transform: rotate(8deg)`.
- `.menu ol`: `list-style: none; display: grid; gap: 14px; margin: 18px 0`. `.menu li`: `display: grid; gap: 3px`, 15px, weight 600; its `span` 13px, weight 400, `--mute`. `.menu-foot`: flex, `justify-content: space-between; gap: 16px; padding-top: 14px; border-top: 1px dashed var(--line)`, `font: 400 11px/1.2 var(--mono)`, `letter-spacing: .08em`, uppercase, `--mute`.

**Getting Here `.getting`.** A deep blue section: `padding: clamp(96px,11vw,160px) var(--pad); background: var(--blue); color: var(--white)`. Inside it, `.eyebrow` is `--peach`.
- `.getting-in`: `display: grid; grid-template-columns: minmax(0,1fr) minmax(0,1fr); gap: var(--gap); align-items: center`.
- `.getting-photo`: `aspect-ratio: 4 / 4.6; border-radius: 999px 999px 18px 18px / 280px 280px 18px 18px; overflow: hidden; background: #2A4058`; its `img` `width: 100%; height: 100%; object-fit: cover` (inline `object-position: 86% 50%` keeps the ferry in the arch).
- `.getting-text`: `display: grid; gap: 28px`.
- `.ticket`: `display: grid; grid-template-columns: minmax(0,1fr) 120px; border-radius: 12px; overflow: hidden; background: var(--paper); color: var(--blue); box-shadow: 0 24px 60px rgba(0,0,0,.28)`. `.ticket-main`: `display: grid; gap: 18px; padding: 26px 28px`. `.fromto`: flex, `align-items: center; gap: 18px`. `.port`: `display: grid; gap: 4px`. `.code`: weight 800, `"wdth" 112`, 44px, `line-height: .9`, `letter-spacing: -.02em`. `.city`: `font: 400 11px/1 var(--mono)`, `letter-spacing: .1em`, uppercase, `--mute`. `.dash`: `flex: 1; height: 1px; background: repeating-linear-gradient(90deg, var(--blue) 0 6px, transparent 6px 12px)`. `.ticket dl`: `display: grid; grid-template-columns: repeat(3, auto); gap: 6px 28px; justify-content: start` (three `dt`s fill the first row, three `dd`s the second). `.ticket dt`: `font: 400 10px/1 var(--mono)`, `letter-spacing: .1em`, uppercase, `--mute`. `.ticket dd`: 15px, weight 600.
- `.stub` (torn along a row of punched holes): `display: grid; align-content: space-between; gap: 16px; padding: 26px 18px; background: var(--terra); color: var(--white)`, and this mask (also as `-webkit-mask`): `radial-gradient(circle 5px at 0 10px, transparent 98%, #000) 0 0 / 100% 20px repeat-y`. Its `b`: weight 800, `"wdth" 112`, 34px, `line-height: .9`. Its `small`: `font: 400 10px/1.3 var(--mono)`, `letter-spacing: .1em`, uppercase, full opacity.
- `.steps`: `list-style: none; border-top: 1px solid rgba(251,248,242,.2)`. `.steps li`: flex, `justify-content: space-between; gap: 16px; padding: 13px 0; border-bottom: 1px solid rgba(251,248,242,.2)`, 15px; its `span` `font: 400 11px/1.6 var(--mono)`, `letter-spacing: .1em`, uppercase, `--peach`, nowrap.

**Closing `.closing`.** The hero's trick again, as a still screen that scrolls normally (no sticky, no scroll-driven values). `--aw: clamp(220px,24vw,380px); --ah: calc(var(--aw) * 1.45); --cy: 44%`; `position: relative; height: max(720px, min(100svh, 1000px))` (fallback first: the same with `100vh`); `overflow: hidden`.
- `.see` (both copies): `position: absolute; left: 0; right: 0; top: var(--cy); transform: translateY(-50%); display: grid; justify-items: center; pointer-events: none`; weight 800, `"wdth" 112`, `font-size: min(17vw, 30vh, 300px)`, `line-height: .86`, `letter-spacing: -.035em`, nowrap; spans `display: block`. `.see-in`: `--white`.
- `.see-win` (the window): `position: absolute; inset: 0; background: #2A4058; clip-path: inset(calc(var(--cy) - var(--ah) / 2) calc(50% - var(--aw) / 2) calc(100% - var(--cy) - var(--ah) / 2) calc(50% - var(--aw) / 2) round calc(var(--aw) / 2) calc(var(--aw) / 2) 14px 14px)`. Its `img`: `position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: 50% 40%`.
- `.see-shade`: `position: absolute; left: calc(50% - var(--aw) / 2); width: var(--aw); top: calc(var(--cy) - var(--ah) / 2); height: var(--ah); border-radius: calc(var(--aw) / 2) calc(var(--aw) / 2) 14px 14px; box-shadow: inset 12px 16px 26px rgba(74,46,24,.42), inset 0 0 0 1px rgba(24,50,76,.1); pointer-events: none`.
- `.closing-foot`: `position: absolute; left: var(--pad); right: var(--pad); bottom: clamp(48px,8vh,96px); display: grid; justify-items: center; gap: 18px; text-align: center`. `.note`: `font: 400 11px/1.4 var(--mono)`, `letter-spacing: .1em`, uppercase, `--mute`. `.row`: flex, wrap, centered, gap 12px.

**Footer `.foot`.** `display: grid; grid-template-columns: minmax(0,1.4fr) repeat(3, minmax(0,1fr)); gap: 48px; padding: 80px var(--pad) 40px; border-top: 1px solid var(--line)`. `.foot .mark`: weight 700, 24px, `"wdth" 112`, `letter-spacing: .02em`. `.addr`: `margin-top: 16px`, 15px, line-height 1.6, `--mute`. `h3`: `margin-bottom: 16px; font: 400 11px/1.2 var(--mono)`, `letter-spacing: .12em`, uppercase, `--terra-text`. `ul`: `list-style: none; display: grid; gap: 10px`, 15px; its links `opacity: .8`, opacity transition 200ms, hover `opacity: 1`. `.legal`: `grid-column: 1 / -1; display: flex; justify-content: space-between; gap: 16px; padding-top: 28px; margin-top: 24px; border-top: 1px solid var(--line); font: 400 11px/1.2 var(--mono)`, `letter-spacing: .1em`, uppercase, `--mute`.

## Motion
Copy this script verbatim as the page's only `<script>`, at the end of `<body>`. The first part swaps the room photo (on hover, focus and tap; a tap on a placeholder `#` link does not jump to the top) and reveals the blocks below the hero. The second part drives the hero: it adds `is-scrolly` only when motion is allowed, then on every scroll and resize schedules one frame that computes progress `p`, the opening `e`, and the ledge `b`, sets the window's `clip-path` on `.media`, and writes `--e`, `--b`, `--side`, `--top`, `--bottom`, `--rt` and `--rb` on `.cliff`.

```js
(function () {
  var page = document.querySelector('.ch');
  page.classList.add('is-js');

  // Rooms: the arch shows the room under the pointer or in focus
  var rooms = [].slice.call(page.querySelectorAll('.room'));
  var shots = [].slice.call(page.querySelectorAll('.rooms-arch img'));
  var cap = page.querySelector('.rooms-cap');
  function show(i) {
    rooms.forEach(function (r, j) { r.classList.toggle('is-on', i === j); });
    shots.forEach(function (m, j) { m.classList.toggle('is-on', i === j); });
    cap.textContent = rooms[i].querySelector('.no').textContent + ' · ' + rooms[i].querySelector('.nm').firstChild.textContent.trim();
  }
  rooms.forEach(function (r, i) {
    r.addEventListener('pointerenter', function () { show(i); });
    r.addEventListener('focus', function () { show(i); });
    r.addEventListener('click', function (e) {
      // placeholder rows: a tap shows the room instead of jumping to the top of the page
      if (r.getAttribute('href') === '#') e.preventDefault();
      show(i);
    });
  });

  // blocks below the hero rise in once
  var blocks = [].slice.call(page.querySelectorAll('.rv'));
  if (!('IntersectionObserver' in window) || !window.matchMedia('(prefers-reduced-motion: no-preference)').matches) {
    blocks.forEach(function (b) { b.classList.add('is-in'); });
  } else {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); } });
    }, { rootMargin: '0px 0px -12% 0px' });
    blocks.forEach(function (b) { io.observe(b); });
  }
})();

(function () {
  var root = document.querySelector('.cliff');
  root.classList.add('is-pending');
  if (!window.matchMedia('(prefers-reduced-motion: no-preference)').matches) {
    root.classList.remove('is-pending');
    return;
  }
  root.classList.add('is-scrolly');
  var stage = root.querySelector('.stage');
  var media = root.querySelector('.media');

  var clamp = function (v, a, b) { return Math.min(b, Math.max(a, v)); };
  var easeInOutCubic = function (x) { return x < 0.5 ? 4 * x * x * x : 1 - Math.pow(-2 * x + 2, 3) / 2; };

  function update() {
    pending = 0;
    var sectionTop = root.getBoundingClientRect().top + window.scrollY;
    var W = stage.clientWidth, H = stage.clientHeight;
    var travel = root.offsetHeight - H;
    var p = travel > 0 ? clamp((window.scrollY - sectionTop) / travel, 0, 1) : 1;
    var e = easeInOutCubic(clamp(p / 0.7, 0, 1));
    var b = 1 - Math.pow(1 - clamp((p - 0.72) / 0.28, 0, 1), 3);
    var phone = window.matchMedia('(max-width: 719px)').matches;
    var w0 = phone ? 0.56 * W : clamp(0.22 * W, 200, 420);
    var h0 = Math.min((phone ? 0.48 : 0.6) * H, w0 * 1.45);
    var cy = 0.53 * H;
    var w = w0 + (W - w0) * e;
    var side = (W - w) / 2;
    var top = (cy - h0 / 2) * (1 - e);
    var bottom = (H - cy - h0 / 2) * (1 - e);
    var rTop = (w0 / 2) * (1 - e);
    var rBottom = 14 * (1 - e);
    media.style.clipPath = 'inset(' + top + 'px ' + side + 'px ' + bottom + 'px ' + side + 'px round ' +
      rTop + 'px ' + rTop + 'px ' + rBottom + 'px ' + rBottom + 'px)';
    root.style.setProperty('--e', e);
    root.style.setProperty('--b', b);
    root.style.setProperty('--side', side + 'px');
    root.style.setProperty('--top', top + 'px');
    root.style.setProperty('--bottom', bottom + 'px');
    root.style.setProperty('--rt', rTop + 'px');
    root.style.setProperty('--rb', rBottom + 'px');
    root.classList.toggle('is-open', b >= 0.5);
  }
  var pending = 0;
  function schedule() { if (!pending) pending = requestAnimationFrame(update); }
  window.addEventListener('scroll', schedule, { passive: true });
  window.addEventListener('resize', schedule, { passive: true });
  update();

  var started = false;
  function ready() { if (started) return; started = true; root.classList.remove('is-pending'); root.classList.add('is-ready'); }
  setTimeout(ready, 800);
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(ready, ready);
})();
```

CSS for the motion, all inside one `@media (prefers-reduced-motion: no-preference)` block placed after the section rules and before the Responsive queries; keyframes use `animation-fill-mode: both`:
- `@keyframes ch-drift` from `translate3d(0,0,0) scale(1)` to `translate3d(-1.6%,1.2%,0) scale(1.05)`. The other three have only a `from` step, so each ends at the element's own value (the nav links settle at their `.72`): `ch-fade { from { opacity: 0 } }`, `ch-down { from { opacity: 0; transform: translateY(-8px) } }`, `ch-rise { from { opacity: 0; transform: translateY(24px) } }`.
- The view behind each window drifts so no screen is a still: `.cliff.is-scrolly .pan` and `.ch.is-js .see-win img` run `ch-drift 16s ease-in-out infinite alternate`.
- Hero entrance: while `.cliff` has `is-scrolly` and `is-pending`, `.media`, all five nav links (`.nav a`), the `.type` spans, and the `.caption` and `.hint` spans have `opacity: 0`. With `is-ready`: `.media` `ch-fade 900ms var(--ease)`; `.mark`, the three `.links a` and `.stay` `ch-down 600ms var(--ease)` with delays 150, 200, 250, 300, 350ms; the first span of each `.type` `ch-rise 1000ms cubic-bezier(.16,1,.3,1)` with delay 250ms, the second with delay 330ms (both copies, so they stay aligned); `.caption` span `ch-fade 800ms ease-out` delay 700ms; `.hint` span the same with delay 900ms. Animate the spans, never the `.type` or `.caption` elements themselves, whose transforms and opacities are set by the scroll.
- Blocks below the hero: `.ch.is-js .rv { opacity: 0; transform: translateY(28px); transition: opacity 900ms var(--ease), transform 900ms var(--ease) }` and `.ch.is-js .rv.is-in { opacity: 1; transform: none }`. The menu card keeps its tilt: `.ch.is-js .menu.rv { transform: translateY(28px) rotate(-2deg) }`, `.ch.is-js .menu.rv.is-in { transform: rotate(-2deg) }`.

## Responsive
Write the media queries in this order, after all the rules above, so later ones win. Each override uses exactly the selector of the rule it overrides (`.ch .cliff .ledge`, never a shorter `.ch .ledge`); a shorter selector loses to the base rule and to the tablet rule even on a phone.
- **Desktop (≥ 1100px):** as described.
- **Tablet (`max-width: 1099px`):** `.cliff .ledge` gets `grid-template-columns: minmax(0,1fr) auto; gap: 22px 40px`, and `.cliff .facts` is hidden. `.rooms-in` `grid-template-columns: minmax(0,1fr) minmax(0,1.2fr)`. `.room` `grid-template-columns: 36px minmax(0,1fr) auto`, and its `.arrow` is hidden. `.getting-in` `grid-template-columns: minmax(0,.8fr) minmax(0,1fr)`. The ticket gets too narrow for the stub beside it, so the stub becomes a strip under it: `.ticket { grid-template-columns: 1fr }`; `.stub { grid-auto-flow: column; align-items: center; justify-content: space-between; padding: 16px 22px }` with the holes moved to its top edge, mask (and `-webkit-mask`) `radial-gradient(circle 5px at 10px 0, transparent 98%, #000) 0 0 / 20px 100% repeat-x`; `.stub br { display: none }` puts "We meet every boat" on one line. `.foot` `grid-template-columns: repeat(3, minmax(0,1fr))`, and its first child spans `1 / -1`.
- **Phone (`max-width: 719px`):** the hero's `.links` and `.caption` are hidden; `.cliff .type` `font-size: 22vw`; `.cliff .photo` `object-position: 64% 50%` (a tall screen shows a narrow slice, this keeps the house in it); `.cliff .ledge` `grid-template-columns: 1fr; gap: 18px; padding: 24px var(--pad) var(--pad)`; `.cliff h1` `font-size: clamp(28px,8vw,36px)`; `.cliff .book` `grid-auto-flow: column; justify-content: space-between; align-items: center`. `.rooms-in` and `.getting-in` become one column; the arch stays pinned at the top while the list scrolls under it, so a tap on any row shows its room: `.rooms-pin` `top: 0; z-index: 1; padding: 12px 0 18px; background: var(--grain), var(--wall)`, `.rooms-arch` `aspect-ratio: auto; height: 44vh`; `.room` `gap: 14px; padding: 18px 0`, `.ds` 13px. `.table-head` `display: grid; gap: 16px`; `.table-photo` `height: 56vh`; `.menu` `position: relative; right: auto; bottom: auto; width: auto; margin: -64px 12px 0; transform: rotate(-1deg)`, and inside the phone query a nested `@media (prefers-reduced-motion: no-preference)` repeats the two `.ch.is-js .menu.rv` rules with `rotate(-1deg)` instead of `-2deg`; `.table` `padding-bottom: 96px`. `.getting-photo` `aspect-ratio: 4 / 3.6; border-radius: 999px 999px 16px 16px / 200px 200px 16px 16px`; `.ticket-main` `padding: 22px 20px`; `.code` 34px; `.ticket dl` `gap: 6px 18px`; `.steps li` `display: grid; gap: 4px`. `.closing` `--aw: 46vw; height: 640px`; `.see` `font-size: 17vw`. `.foot` `grid-template-columns: repeat(2, minmax(0,1fr)); gap: 36px 24px` (the tablet rule keeps the brand block full width); `.legal` `display: grid; gap: 8px`.
- **Short landscape (`max-height: 539px` and `orientation: landscape`):** `.cliff .type` `font-size: min(19vw, 28vh); top: 56%` (a little below the window's centre on purpose, to clear the nav); `.cliff .lede`, `.cliff .caption` and `.cliff .facts` hidden; `.cliff h1` `font-size: clamp(24px,3.6vw,36px)`; `.cliff .ledge` `padding-top: 20px`; `.rooms-pin` `top: 16px`; `.rooms-arch` `max-height: calc(100vh - 32px)`.
- No horizontal scroll from 320px up.

## Accessibility and performance
- Without the script, or with reduced motion: no `is-scrolly`, the hero is one screen tall with the photo full-bleed, the giant words, caption and hint invisible (their opacity formulas give 0 at `--e: 1`), and the ledge in place. Every `.rv` block is visible, and nothing drifts.
- The giant words are decorative (`aria-hidden`); the `h1`, the section `h2`s (the closing one visually hidden) carry the meaning. The hero section has `aria-label`, the others `aria-labelledby`.
- Room rows react to keyboard focus and to a tap exactly as to hover. Focus rings: `outline: 2px solid var(--terra); outline-offset: 3px` via `:focus-visible`.
- Listen to `scroll` and `resize` with `{ passive: true }` and read layout only in the scheduled frame. Only the hero photo is eager (`fetchpriority="high"`); every other image is `loading="lazy"`.

## Do not
- Do not animate `width`, `height`, or `border-radius` of the hero window; use the `clip-path` from the script.
- Do not use scroll-driven CSS (`animation-timeline`), IntersectionObserver for the hero, or any scroll library.
- Do not put the `.type-in` or `.see-in` letters outside their clipped parent, and do not give them their own position; they must sit exactly on the blue letters.
- Do not darken, blur, or tint the photos (only the scrims named above).
- Do not replace the room list's links with buttons, or open a modal; hover and focus only swap the photo.
- Do not add sections, a cookie bar, a chat widget, or a sticky header.

## Integration
- If there is no project yet, create the output exactly as described in Output.
- If a project already exists, add this design as a new, self-contained file or component with a unique name. Do not edit or overwrite existing files, except to import and render the new one.
- Scope every style, font, and CSS variable to this design's root element. Never set global styles on html, body, or *.
- Do not change the existing build setup, framework version, or Tailwind config. Install only the libraries named in Output.
- Keep all text, colors, sizes, and timings exactly as written here unless the user explicitly asks to change them.
- The brand, people, quotes, prices and figures are sample content. Keep them as written, and when you finish, tell the user which ones to replace with their own before the page goes live.

## Final check
Confirm each statement before you finish:
1. At 1440×900 before scrolling, "CLIFF" and "HOUSE" are centered, fully inside the viewport, and inside the arched window the same letters show in white exactly on top of the blue ones (no offset), with the photo behind them.
2. Scrolled to the end of the hero, the photo fills the screen with square corners, the giant words are invisible, the nav is white with a white "Book a Room" pill, and the wall-colored ledge with the h1, facts and price sits at the bottom, clickable.
3. Hovering or focusing "Lookout" in the room list turns that row blue with a terracotta "05", shows the Lookout photo in the arch, and the caption reads "05 · Lookout". At 390×844 a tap on that row does the same while the arch stays pinned at the top of the screen, and the page does not jump.
4. The "Tonight" card overlaps the bottom-right corner of the dinner photo, tilted; at 390×844 it sits under the photo, overlapping it by 64px. Nothing on the page scrolls sideways at 320px or wider, and at 720px and 320px the ticket shows "LAV", "KEA" and "Apr – Oct" in full, with the stub as a strip below.
5. In the closing screen, "SEE YOU" and "ON KEA" are blue on the wall and white inside the blue-hour window, and the two buttons sit below.
6. All photos load from `https://cdn.foldline.co/assets/open-window/`, and the console shows no errors.