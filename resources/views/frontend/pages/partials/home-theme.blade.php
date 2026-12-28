{{-- Home page sections only. Header, footer and type live in site-theme. Visual only. --}}
<style>
    /* ===== Hero ===== */
    .wrapper .td-hero { background: radial-gradient(900px 480px at 85% 0%, #ffe9c7 0%, transparent 65%), radial-gradient(700px 420px at 0% 100%, #fbe3ea 0%, transparent 70%), #fffaf6; padding: clamp(2.5rem, 5vw, 4rem) 0 2.5rem; }
    .wrapper .td-hero__grid { display: grid; grid-template-columns: minmax(0,1.1fr) minmax(0,.9fr); gap: 2.5rem 3rem; align-items: center; }
    .wrapper .td-hero h1 { font-size: clamp(2.2rem, 4.4vw, 3.6rem); font-weight: 800; letter-spacing: -.02em; line-height: 1.1; color: var(--ui-ink); margin: 0 0 1rem; max-width: 14ch; }
    .wrapper .td-hero__intro p { font-size: 1.15rem; line-height: 1.6; max-width: 46ch; margin-bottom: 1.75rem; }
    .wrapper .td-hero__actions { display: flex; flex-wrap: wrap; gap: .7rem; }
    .wrapper .td-btn { display: inline-flex; align-items: center; justify-content: center; min-height: 48px; padding: .5rem 1.4rem; border: 1px solid #d9d1df; border-radius: 999px; background: #fff; color: var(--ui-ink); font-weight: 600; text-decoration: none; }
    .wrapper .td-btn:hover { border-color: var(--ui-ink); color: var(--ui-ink); }
    .wrapper .td-btn--primary, .wrapper .td-btn--primary:hover { background: var(--ui-red); border-color: var(--ui-red); color: #fff; }
    .wrapper .td-btn--primary:hover { background: var(--ui-red-dark); }

    /* zodiac chart */
    .wrapper .td-zodiac { width: min(440px, 100%) !important; height: auto !important; aspect-ratio: 1; margin-inline: auto; background: var(--ui-night); border-radius: 50%; box-shadow: 0 24px 50px rgba(29,21,51,.22); }
    .wrapper .td-zodiac path { fill: transparent; stroke: rgba(214,178,103,.4); stroke-width: 1; transition: fill .2s; }
    .wrapper .td-zodiac text { text-anchor: middle; dominant-baseline: central; pointer-events: none; }
    .wrapper .td-zodiac__glyph { fill: #e3c27c; font-family: 'Segoe UI Symbol', 'Apple Symbols', 'Noto Sans Symbols', serif; font-size: 27px; }
    .wrapper .td-zodiac__name { fill: #cfc8e0; font-size: 10.5px; font-weight: 500; }
    .wrapper .td-zodiac a:hover path, .wrapper .td-zodiac a:focus-visible path { fill: var(--ui-red); }
    .wrapper .td-zodiac a:hover text, .wrapper .td-zodiac a:focus-visible text { fill: #fff; }
    .wrapper .td-zodiac__ticks { fill: none; stroke: rgba(214,178,103,.55); stroke-width: 6; stroke-dasharray: .5 4.5; }
    .wrapper .td-zodiac__hub { fill: none; stroke: rgba(214,178,103,.4); }
    .wrapper .td-zodiac__title { fill: #fff; font-size: 17px; font-weight: 700; }
    .wrapper .td-zodiac__hint { fill: #a9a0c2; font-size: 12px; }

    /* panchang across the full width */
    .wrapper .td-almanac { grid-column: 1 / -1; background: #fff; border: 1px solid var(--ui-line); border-radius: var(--ui-r); box-shadow: 0 16px 40px rgba(34,26,58,.07); padding: 1.5rem 1.75rem; display: grid; grid-template-columns: 1fr auto; column-gap: 1.5rem; }
    .wrapper .td-almanac header { display: flex; flex-wrap: wrap; align-items: baseline; gap: .25rem 1rem; }
    .wrapper .td-almanac h2 { font-size: 1.35rem !important; font-weight: 700; margin: 0; }
    .wrapper .td-almanac header p { margin: 0; font-variant-numeric: tabular-nums; }
    .wrapper .td-almanac__more { grid-column: 2; grid-row: 1; color: var(--ui-red); font-weight: 600; text-decoration: underline; text-underline-offset: 4px; }
    .wrapper .td-almanac dl { grid-column: 1 / -1; margin: 1rem 0 0; }
    .wrapper .td-almanac dt { font-weight: 500; font-size: .85rem; color: #807893; }
    .wrapper .td-almanac dd { margin: 0; font-weight: 600; color: var(--ui-ink); font-variant-numeric: tabular-nums; line-height: 1.4; }
    .wrapper .td-almanac__sky { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; background: var(--ui-soft); border-radius: 12px; padding: .9rem 1.1rem; }
    .wrapper .td-almanac__limbs { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem 1.5rem; padding: 0 1.1rem; }

    /* ===== Sections: left-aligned heads, one grid, one rhythm ===== */
    .wrapper #redirecthoroscope, .wrapper .tdastrology-astrologers, .wrapper .tdastrology-live-astrologers, .wrapper #calculator, .wrapper section.py-5, .wrapper .backimage, .wrapper .bg-pink-light, .wrapper .tdastrology-about { padding-top: 4.5rem !important; padding-bottom: 4.5rem !important; margin: 0 !important; }
    .wrapper > .container.pt-5 { padding-top: 4.5rem !important; padding-bottom: 3.5rem !important; }
    .wrapper h2, .wrapper h3, .wrapper .as_heading { color: var(--ui-ink) !important; text-transform: none !important; letter-spacing: -.015em; }
    .wrapper #redirecthoroscope h2, .wrapper .tdastrology-astrologers h2, .wrapper .tdastrology-live-astrologers h2, .wrapper #calculator h2, .wrapper .container > div > h2, .wrapper .backimage > h3, .wrapper section.py-5 h2, .wrapper h2.heading { font-size: clamp(1.5rem, 2.3vw, 1.9rem) !important; font-weight: 700; line-height: 1.25; max-width: none !important; }
    .wrapper h2::after { display: none !important; }
    .wrapper .td-link { color: var(--ui-red); font-weight: 600; white-space: nowrap; text-decoration: none; }
    .wrapper .td-link:hover { color: var(--ui-red-dark); text-decoration: underline; text-underline-offset: 4px; }
    .wrapper .td-head { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: .75rem 2rem; margin-bottom: 2rem; }
    .wrapper .td-head h2 { margin: 0 0 .35rem; }
    .wrapper .td-head p { margin: 0; }

    /* Horoscope */
    .wrapper .td-signs { list-style: none; margin: 0; padding: 0; display: grid; grid-template-columns: repeat(6, 1fr); gap: 1px; background: var(--ui-line); border: 1px solid var(--ui-line); border-radius: var(--ui-r); overflow: hidden; }
    .wrapper .td-signs li { background: #fff; }
    .wrapper .td-signs a { display: flex; flex-direction: column; align-items: center; gap: .6rem; padding: 1.5rem .5rem 1.25rem; text-decoration: none; transition: background-color .2s; }
    .wrapper .td-signs a:hover, .wrapper .td-signs a:focus-visible { background: var(--ui-night); outline-offset: -3px; }
    .wrapper .td-signs__glyph { font-family: 'Segoe UI Symbol', 'Apple Symbols', 'Noto Sans Symbols', serif !important; font-size: 2.1rem; line-height: 1; color: #a9782a; }
    .wrapper .td-signs__name { font-weight: 600; color: var(--ui-ink); }
    .wrapper .td-signs a:hover .td-signs__glyph { color: #e3c27c; }
    .wrapper .td-signs a:hover .td-signs__name { color: #fff; }

    /* Astrologers */
    .wrapper .tdastrology-astrologers { background: var(--ui-soft) !important; }
    .wrapper .tdastrology-astrologers .col-sm-12:first-child { display: grid; grid-template-columns: 1fr auto; align-items: end; column-gap: 2rem; }
    .wrapper .tdastrology-astrologers .col-sm-12 > h2, .wrapper .tdastrology-astrologers .col-sm-12 > p { grid-column: 1; text-align: left !important; padding: 0 !important; margin: 0 0 .35rem; }
    .wrapper .tdastrology-astrologers .col-sm-12 > .td-link { grid-column: 2; grid-row: 1 / span 2; }
    .wrapper .tdastrology-astrologers .owl-stage { margin: 0; }
    .wrapper .psychic-card { background: #fff; border: 1px solid var(--ui-line) !important; border-radius: var(--ui-r); box-shadow: none; padding: 1.75rem 1rem 1.25rem !important; margin-right: 1rem; transition: box-shadow .2s, transform .2s; }
    .wrapper .psychic-card:hover { box-shadow: 0 14px 30px rgba(34,26,58,.09); transform: translateY(-3px); }
    .wrapper .psychic-card a { text-decoration: none; }
    .wrapper .astro-name { font-size: 1.1rem; font-weight: 700; color: var(--ui-ink) !important; margin: .75rem 0 .25rem; }
    .wrapper .filled-star { color: var(--ui-amber) !important; font-size: .85rem; }

    /* Videos: dark screening strip */
    .wrapper #calculator { background: var(--ui-night) !important; }
    .wrapper #calculator::before, .wrapper #calculator::after { display: none !important; }
    .wrapper #calculator > .container-fluid { max-width: 1180px; padding-inline: 15px; }
    .wrapper #calculator h2 { color: #fff !important; text-align: left !important; padding: 0 0 1.75rem !important; margin: 0; }
    .wrapper #calculator .video-card { width: 280px; background: transparent; border: 0; border-radius: 0; box-shadow: none; }
    .wrapper #calculator .video-thumbnail { width: 100%; height: 170px !important; object-fit: cover; border-radius: 12px; background: #fff; }
    .wrapper #calculator .video-title { background: transparent; color: #e4e0ee !important; text-align: left !important; font-weight: 500; font-size: .95rem; line-height: 1.45; height: 2.9em; padding: 0; overflow: hidden; margin-top: .75rem !important; }
    .wrapper .youtube-icon { top: 85px; }

    /* Products: image first, price and action on one line */
    .wrapper > .container.pt-5 h2.text-left { text-align: left !important; }
    .wrapper > .container.pt-5 > .d-flex { align-items: center; }
    .wrapper .vedic-card { background: #fff !important; border: 1px solid var(--ui-line); border-radius: var(--ui-r) !important; box-shadow: none !important; height: 100%; padding: 0; display: flex; flex-direction: column; overflow: hidden; transition: box-shadow .2s; }
    .wrapper .vedic-card:hover { box-shadow: 0 14px 30px rgba(34,26,58,.09) !important; }
    .wrapper .vedic-product-img { order: -1; display: block; background: var(--ui-soft); -webkit-mask-image: none !important; mask-image: none !important; }
    .wrapper .vedic-image { display: block; width: 100%; height: 230px !important; object-fit: cover !important; margin: 0 !important; }
    .wrapper .vedic-card h2 { font-size: 1.1rem !important; font-weight: 700; margin: 1.25rem 1.25rem .4rem !important; text-align: left !important; }
    .wrapper .vedic-description { font-size: .93rem !important; margin: 0 1.25rem 1rem !important; text-align: left !important; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .wrapper .vedic-description * { margin: 0; }
    .wrapper .vedic-product-footer { margin-top: auto; border-top: 1px solid var(--ui-line); padding: 1rem 1.25rem; display: flex; justify-content: space-between; align-items: center; gap: .75rem; }
    .wrapper .vedic-price { margin: 0 !important; font-size: 0; color: var(--ui-ink); }
    .wrapper .vedic-price { font-size: 1.1rem; font-weight: 700; }
    .wrapper .vedic-button { width: auto !important; margin: 0; padding: .5rem 1.25rem; }

    /* As seen on: one press panel, a row per channel */
    .wrapper .backimage { background: var(--ui-soft) !important; }
    .wrapper .backimage > h3 { max-width: 1180px !important; margin: 0 auto 1.5rem; padding: 0 15px !important; text-align: left !important; }
    .wrapper .backimage .news-sections { max-width: 1180px; padding: 0 15px !important; }
    .wrapper .backimage .owl-stage-outer { background: #fff; border: 1px solid var(--ui-line); border-radius: var(--ui-r); }
    .wrapper .backimage .owl-stage { display: flex; }
    .wrapper .backimage .owl-item + .owl-item { border-left: 1px solid var(--ui-line); }
    .wrapper .backimage .video-card { display: grid; grid-template-columns: 112px minmax(0,1fr); grid-template-rows: auto auto; align-content: center; column-gap: 1.1rem; height: 100%; padding: 1.5rem; background: transparent; border: 0; border-radius: 0; box-shadow: none; }
    .wrapper .backimage .video-thumbnail { grid-row: 1 / span 2; width: 112px; height: 76px !important; object-fit: cover; border-radius: 10px; }
    .wrapper .backimage .video-title { align-self: end; height: auto; margin: 0; padding: 0; background: transparent; text-align: left !important; color: var(--ui-ink); font-weight: 700; font-size: 1.1rem; }
    .wrapper .backimage .video-card .btn-primary { grid-column: 2; justify-self: start; align-self: start; display: inline-block !important; margin: .2rem 0 0; padding: 0; background: none !important; border: 0 !important; box-shadow: none !important; color: var(--ui-red) !important; font-weight: 600; font-size: .93rem; }
    .wrapper .backimage .video-card .btn-primary:hover { text-decoration: underline; text-underline-offset: 4px; }

    /* Blogs */
    .wrapper section.bg-white:not(#calculator) { background: #fff !important; }
    .wrapper .product-card { background: transparent !important; border: 0; border-radius: 0; box-shadow: none !important; height: 100%; overflow: visible !important; }
    .wrapper .product-card > .position-relative { height: 220px !important; border-radius: var(--ui-r); overflow: hidden; }
    .wrapper .product-card .p-3 { padding: 1rem 0 0 !important; }
    .wrapper .product-card h3 { font-size: 1.12rem; font-weight: 700; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .wrapper .product-card p { color: var(--ui-text) !important; font-size: .95rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; margin-bottom: .5rem; }
    .wrapper .read-more { color: var(--ui-red) !important; font-weight: 600; }

    /* Buttons and dots */
    .wrapper .button-blog, .wrapper .vedic-button { border-radius: 999px; font-weight: 600; }
    .wrapper .button-blog { border: 1px solid #d9d1df; color: var(--ui-ink); background: #fff; white-space: nowrap; text-transform: none; }
    .wrapper .button-blog:hover { border-color: var(--ui-ink); color: var(--ui-ink); }
    .wrapper .vedic-button { background: var(--ui-red) !important; border-color: var(--ui-red) !important; color: #fff !important; }
    .wrapper .vedic-button:hover { background: var(--ui-red-dark) !important; }
    .wrapper .owl-theme .owl-dots .owl-dot.active span, .wrapper .owl-theme .owl-dots .owl-dot:hover span { background: var(--ui-red) !important; }

    /* What is astrology: title and button on the left, reading column on the right */
    .wrapper .td-guide { background: #fff !important; border-block: 1px solid var(--ui-line); padding-block: 3rem !important; }
    .wrapper .td-guide > .container { display: grid; grid-template-columns: minmax(0,4fr) minmax(0,8fr); gap: 0 3rem; align-items: start; }
    .wrapper .td-guide > .container::before, .wrapper .td-guide > .container::after { display: none; }
    .wrapper .td-guide > .container > .row { margin: 0; }
    .wrapper .td-guide > .container > .row > .col-sm-12 { padding: 0; }
    .wrapper .td-guide > .container > .row:first-child { position: sticky; top: 1.5rem; }
    .wrapper .td-guide h2.heading { text-align: left !important; margin: 0 0 1.25rem; padding: 0; }
    .wrapper .td-toggle { display: inline-flex; align-items: center; gap: .7rem; min-height: 44px; padding: .5rem 1.25rem; border: 1px solid #d9d1df; border-radius: 999px; background: #fff; color: var(--ui-ink); font-weight: 600; }
    .wrapper .td-toggle:hover { border-color: var(--ui-ink); }
    .wrapper .td-toggle::after { content: ""; width: 8px; height: 8px; border: solid var(--ui-red); border-width: 0 2px 2px 0; transform: translateY(-2px) rotate(45deg); }
    .wrapper .td-toggle[aria-expanded="true"]::after { transform: translateY(2px) rotate(225deg); }
    .wrapper .td-toggle__less, .wrapper .td-toggle[aria-expanded="true"] .td-toggle__more { display: none; }
    .wrapper .td-toggle[aria-expanded="true"] .td-toggle__less { display: inline; }
    .wrapper #collapse-faq { max-width: 72ch; padding: 0 !important; font-size: 1rem !important; line-height: 1.75; }
    .wrapper #collapse-faq h3 { font-size: 1.3rem; font-weight: 700 !important; line-height: 1.35; margin: 2.25rem 0 .9rem; padding: 2.25rem 0 0 !important; border-top: 1px solid var(--ui-line); }
    .wrapper #collapse-faq h3:first-child { margin-top: 0; padding-top: 0 !important; border-top: 0; }
    .wrapper #collapse-faq ul { padding-left: 1.1rem !important; }
    .wrapper #collapse-faq li { margin-bottom: .5rem; }
    .wrapper #collapse-faq li::marker { color: var(--ui-red); }
    .wrapper #collapse-faq p.font-weight-bold { color: var(--ui-ink); font-weight: 700 !important; }
    .wrapper #collapse-faq ol { list-style: none; padding: 0 !important; }
    .wrapper #collapse-faq ol > li { padding: 1rem 0 0; margin: 0; border-top: 1px solid var(--ui-line); }
    .wrapper #collapse-faq a { color: var(--ui-red); text-decoration: underline; text-underline-offset: 3px; }

    /* Why: heading on the left, answers on the right */
    .wrapper .tdastrology-about { background: var(--ui-soft) !important; }
    .wrapper .tdastrology-about > .container { display: grid; grid-template-columns: minmax(0,5fr) minmax(0,7fr); gap: 1rem 3rem; align-items: start; }
    .wrapper .tdastrology-about > .container::before, .wrapper .tdastrology-about > .container::after { display: none; }
    .wrapper .tdastrology-about > .container > .row { margin: 0; }
    .wrapper .tdastrology-about h2, .wrapper .tdastrology-about .row p.text-md-center { text-align: left !important; }
    .wrapper #faq { margin: 0; }
    .wrapper #faq .card { background: #fff; border: 1px solid var(--ui-line); border-radius: 12px !important; box-shadow: none; margin-bottom: .75rem; overflow: hidden; }
    .wrapper #faq .card-header { background: #fff; border: 0; padding: .35rem .75rem; }
    .wrapper #faq .btn-header-link { color: var(--ui-ink); font-weight: 600; text-align: left; white-space: normal; }
    .wrapper .tdastrology-about-mobile { background: var(--ui-soft) !important; }
    #videoModal .bg-success { background: var(--ui-red) !important; }

    .wrapper .tdastrology-live-astrologers .item { overflow: hidden; border-radius: var(--ui-r); background-color: var(--ui-soft) !important; background-position: center 20% !important; }
    .wrapper .tdastrology-live-astrologers .bottom-part { padding-top: 32px !important; background: linear-gradient(transparent, rgba(29,21,51,.75) 45%, #1d1533); }

    @media (max-width: 991px) {
        .wrapper .td-guide > .container { grid-template-columns: minmax(0,1fr); gap: 1.75rem 0; }
        .wrapper .td-guide > .container > .row:first-child { position: static; }
        .wrapper .td-signs { grid-template-columns: repeat(4, 1fr); }
        .wrapper .tdastrology-about > .container { grid-template-columns: minmax(0,1fr); }
        .wrapper .td-hero__grid { grid-template-columns: minmax(0,1fr); }
        .wrapper .td-almanac__limbs { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 575px) {
        .wrapper .td-signs { grid-template-columns: repeat(3, 1fr); }
        .wrapper .tdastrology-astrologers .col-sm-12:first-child { grid-template-columns: minmax(0,1fr); }
        .wrapper .tdastrology-astrologers .col-sm-12 > .td-link { grid-column: 1; grid-row: auto; }
        .wrapper .td-hero__actions { flex-direction: column; }
        .wrapper .td-almanac { grid-template-columns: minmax(0,1fr); padding: 1.25rem 1rem; }
        .wrapper .td-almanac__more { grid-column: 1; grid-row: auto; margin-top: 1rem; order: 9; }
        .wrapper .td-almanac__sky { grid-template-columns: repeat(2, 1fr); }
        .wrapper .td-almanac__limbs { grid-template-columns: minmax(0,1fr); padding: 0; gap: .75rem; }
    }
    @media (prefers-reduced-motion: reduce) { .wrapper * { transition: none !important; } }
    .wrapper section.backimage > h3.text-center { margin-left: auto !important; margin-right: auto !important; padding-left: 15px !important; }
</style>
