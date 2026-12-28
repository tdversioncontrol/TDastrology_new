{{-- Moves the inner pages away from the older live design: artwork, ad banners, long text, footer. Visual only. --}}
<style>
    /* zodiac symbols in place of the illustrated icons */
    .wrapper .td-glyph { display: grid; place-items: center; width: 76px; height: 76px; margin: 0 auto; border-radius: 50%; background: #1d1533; color: #f4b740; font-size: 2.2rem; line-height: 1; font-family: 'Segoe UI Symbol', 'Apple Symbols', 'Noto Sans Symbols2', serif !important; }
    .wrapper .tdastrology-menu .td-glyph, .wrapper.pg-front-dailyHoroscope .icon .td-glyph { width: 44px; height: 44px; font-size: 1.35rem; }
    .wrapper.pg-front-dailyHoroscope .tdastrology-menu .icon { background: transparent !important; }
    .wrapper.pg-front-horoScope .td-glyph { width: 56px; height: 56px; font-size: 1.7rem; margin: 0; flex: none; }

    /* daily page: lucky colour and number without the line drawings */
    .wrapper.pg-front-dailyHoroscope .my-3:has(> svg) { display: none; }

    /* birth detail forms: plain heading instead of the pink bar */
    .wrapper.pg-front-getkundali .shadow-pink > .bg-pink.py-1, .wrapper.pg-front-kundaliMatch .shadow-pink > .bg-pink.py-1 { background: transparent !important; border-bottom: 1px solid var(--ui-line); text-align: left !important; padding: 1.25rem 1.5rem 1rem !important; color: #221a3a !important; font-size: 1.25rem; font-weight: 700 !important; text-transform: lowercase; }
    .wrapper.pg-front-getkundali .shadow-pink > .bg-pink.py-1::first-letter, .wrapper.pg-front-kundaliMatch .shadow-pink > .bg-pink.py-1::first-letter { text-transform: uppercase; }

    /* photo ad banners become a plain dark call to action */
    .wrapper .looks-image, .wrapper .looks-circle { display: none !important; }
    .wrapper .looks-1 { background: #1d1533 !important; border: 0 !important; border-radius: 16px !important; padding: 2rem !important; }
    .wrapper .looks-1 > div:first-child { padding: 0 !important; text-align: left !important; }
    .wrapper .looks-1 > div:first-child > div { display: grid; grid-template-columns: 1fr auto; align-items: center; gap: .35rem 2rem; margin: 0 !important; padding: 0 !important; }
    .wrapper .looks-1 .heading-line { grid-column: 1; padding: 0 !important; margin: 0 !important; color: #fff !important; font-size: 1.5rem !important; font-weight: 700 !important; line-height: 1.3; text-transform: lowercase; }
    .wrapper .looks-1 .heading-line::first-letter { text-transform: uppercase; }
    .wrapper .looks-1 .heading-line * { color: #f4b740 !important; font-weight: inherit; }
    .wrapper .looks-1 .font-22 { grid-column: 1; margin: 0 !important; padding: 0 !important; color: #c9c3dc; font-size: 1rem !important; }
    .wrapper .looks-1 a.btn { grid-column: 2; grid-row: 1 / span 2; margin: 0 !important; background: #f4b740 !important; border-color: #f4b740 !important; color: #1d1533 !important; font-size: 1rem !important; white-space: nowrap; }
    @media (max-width: 767px) {
        .wrapper .looks-1 > div:first-child > div { grid-template-columns: 1fr; }
        .wrapper .looks-1 a.btn { grid-column: 1; grid-row: auto; justify-self: start; margin-top: .75rem !important; }
    }

    /* long explanations: heading in a side column, text beside it */
    @media (min-width: 992px) {
        .wrapper:is(.pg-front-horoScope, .pg-front-dailyHoroscope, .pg-front-getkundali, .pg-front-kundaliMatch) .col-sm-12:has(> h2.heading) { display: grid; grid-template-columns: 300px minmax(0, 1fr); column-gap: 3rem; align-content: start; }
        .wrapper:is(.pg-front-horoScope, .pg-front-dailyHoroscope, .pg-front-getkundali, .pg-front-kundaliMatch) .col-sm-12:has(> h2.heading) > * { grid-column: 2; }
        .wrapper:is(.pg-front-horoScope, .pg-front-dailyHoroscope, .pg-front-getkundali, .pg-front-kundaliMatch) .col-sm-12:has(> h2.heading) > h2.heading { grid-column: 1; grid-row: span 6; align-self: start; text-align: left !important; text-transform: none; font-size: 1.6rem; line-height: 1.25; padding-top: 0; margin: 0; }
        .wrapper:is(.pg-front-horoScope, .pg-front-dailyHoroscope, .pg-front-getkundali, .pg-front-kundaliMatch) .col-sm-12:has(> h2.heading) > h2.heading::after { display: none; }
        .wrapper:is(.pg-front-horoScope, .pg-front-dailyHoroscope, .pg-front-getkundali, .pg-front-kundaliMatch) .col-sm-12:has(> h2.heading ~ h2.heading) > h2.heading { grid-row: span 3; margin-top: 1.5rem; }
    }
    .wrapper h2.heading { text-transform: none; }

    /* kundali matching: the form comes first */
    .wrapper.pg-front-kundaliMatch .row:has(> div form) { display: flex; flex-direction: column; flex-wrap: nowrap; }
    .wrapper.pg-front-kundaliMatch .row:has(> div form) > div { order: 2; max-width: 100%; }
    .wrapper.pg-front-kundaliMatch .row:has(> div form) > div:has(form) { order: 1; margin-bottom: 2rem; }

    /* footer: apps and social as a band on top, link columns underneath */
    @media (min-width: 768px) {
        #footer section .container > .row { margin: 0; display: grid; grid-template-columns: repeat(3, 1fr); column-gap: 2rem; }
        #footer section .container > .row > div { max-width: none; width: auto; padding: 0; }
        #footer section .container > .row > div:last-child { order: -1; grid-column: 1 / -1; display: flex; flex-wrap: wrap; align-items: center; gap: 1rem; padding-bottom: 2rem; margin-bottom: 2.5rem !important; border-bottom: 1px solid rgba(255,255,255,.12); }
        #footer section .container > .row > div:last-child h5 { margin: 0 auto 0 0; font-size: 1.4rem; }
        #footer section .container > .row > div:last-child a.d-block { margin: 0 !important; }
        #footer section .container > .row > div:last-child .f-icon { margin: 0 !important; }
    }

    /* section headings: left aligned, one colour, as written, no underline bar */
    .wrapper :is(h1, h2, h3, h4).heading, .wrapper :is(h1, h2, h3).cat-heading, .wrapper h1 .cat-heading, .wrapper h2.text-center, .wrapper h3.text-center, .wrapper h4.position-relative, .wrapper h2.text-decoration-underline { text-align: left !important; text-transform: none !important; text-decoration: none !important; color: #221a3a !important; padding-left: 0 !important; margin-left: 0 !important; }
    .wrapper :is(.heading, .cat-heading) :is(.color-red, strong, span), .wrapper h3.text-center.color-red { color: #221a3a !important; }
    .wrapper :is(.heading, .cat-heading, h2.text-center, h4.position-relative)::before, .wrapper :is(.heading, .cat-heading, h2.text-center, h4.position-relative)::after { display: none !important; }
    .wrapper :is(h2, h4) > span[style*="height: 3px"] { display: none !important; }
    .wrapper .looks-1 .heading-line * { color: inherit !important; }
</style>
