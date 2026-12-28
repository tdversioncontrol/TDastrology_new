{{-- Site-wide design: header, footer, type and the components inner pages share. Visual only. --}}
<link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    :root { --ui-ink: #221a3a; --ui-text: #5b5570; --ui-line: #ebe5ee; --ui-soft: #f8f5fa; --ui-red: #c4103f; --ui-red-dark: #980b32; --ui-amber: #f59a00; --ui-night: #1d1533; --ui-r: 16px; }
    body, .header, #footer, .wrapper, .wrapper :where(p, a, li, dt, dd, label, div, span, button, input, select, h1, h2, h3, h4, h5),
    .header :where(a, span, li, button), #footer :where(a, h5, li, small, span) { font-family: 'Figtree', system-ui, sans-serif !important; }
    html, body { overflow-x: clip; }
    .wrapper { background: #fff; color: var(--ui-text); }
    .wrapper .container, .header .container, #footer .container { max-width: 1180px; }
    .wrapper a:focus-visible, .wrapper button:focus-visible, .header a:focus-visible, #footer a:focus-visible { outline: 3px solid var(--ui-amber); outline-offset: 3px; }

    /* ===== Header ===== */
    .header nav.navbar.navbar-light.top-navbar { background: #fff; border-bottom: 1px solid var(--ui-line); padding: .7rem 0; }
    .header .tdastrology-logo-text { font-weight: 800; font-size: 1.35rem; color: var(--ui-ink); line-height: 1.15; display: block; }
    .header .tdastrology-logo-subtext { display: block; font-size: .75rem; color: var(--ui-text); white-space: nowrap; }
    .header .btn-chat-astro { border-radius: 999px !important; font-size: .92rem; padding: .55rem 1.1rem; display: inline-flex; align-items: center; gap: .4rem; }
    .header a#callPg { border: 1px solid var(--ui-line) !important; color: var(--ui-ink) !important; }
    .header a#callPg:hover { border-color: var(--ui-red) !important; background: #fff !important; }
    .header a#chatPg { background: var(--ui-red) !important; border: 1px solid var(--ui-red) !important; }
    .header #google_translate_button .goog-te-combo, .header .td-signin { border: 1px solid var(--ui-line); box-shadow: none; }
    .header nav.navbar:not(.top-navbar) { background: #fff; border-bottom: 1px solid var(--ui-line); padding: .25rem 0; box-shadow: none; }
    .header nav.navbar:not(.top-navbar) .navbar-nav { width: 100%; justify-content: center; gap: .35rem; }
    .header .navbar .nav-link-mobile { font-size: .95rem; font-weight: 600; border-radius: 999px; padding: .45rem .9rem !important; }
    .header .navbar .nav-link-mobile:hover { background: var(--ui-soft); }
    .header .navbar .nav-link-mobile > img, .header .navbar .nav-link-mobile:hover > img { width: 20px; height: 20px; padding: 0; border: 0; background: none; border-radius: 0; transform: none; }
    .header .dropdown-menu { border: 1px solid var(--ui-line); border-radius: 12px; box-shadow: 0 14px 34px rgba(34,26,58,.12); }

    /* Desktop layout: logo and account on top; menu and consult buttons on a dark bar below */
    @media (min-width: 992px) {
        .header { display: grid; grid-template-columns: minmax(0,1fr) auto; grid-template-rows: 76px 60px; grid-template-areas: "logo account" "menu consult"; align-items: center; column-gap: 1rem; padding-inline: max(15px, calc((100% - 1150px) / 2)); background: linear-gradient(#fff 0 76px, var(--ui-night) 76px); }
        .header nav.navbar.top-navbar, .header nav.top-navbar > .container { display: contents !important; }
        .header .navbar-collapse { background: transparent !important; }
        .header nav.top-navbar > .container > div:first-child { grid-area: logo; justify-self: start; }
        .header nav.top-navbar > .container > div:last-child { grid-area: account; justify-self: end; }
        .header nav.top-navbar > .container > .btn-groups { grid-area: consult; justify-self: end; margin: 0 !important; gap: .6rem; }
        .header nav.navbar:not(.top-navbar) { grid-area: menu; min-width: 0; background: transparent; border: 0; padding: 0; z-index: 20 !important; }
        .header nav.navbar:not(.top-navbar) > .container { max-width: none; width: 100%; padding: 0; margin: 0; }
        .header nav.navbar:not(.top-navbar) .navbar-nav { justify-content: flex-start; gap: .1rem; }
        .header .navbar .nav-link-mobile { color: #e4e0ee !important; padding: .45rem .75rem !important; }
        .header .navbar .nav-link-mobile:hover, .header .navbar .show > .nav-link-mobile { background: rgba(255,255,255,.1); color: #fff !important; }
        .header .btn-groups .btn-chat-astro { margin: 0; padding: .45rem 1rem; font-size: .9rem; }
        .header .btn-groups a#callPg { background: transparent !important; border-color: rgba(255,255,255,.35) !important; color: #fff !important; }
        .header .btn-groups a#callPg:hover { border-color: #fff !important; background: transparent !important; }
        .header .btn-groups a#callPg img { filter: brightness(0) invert(1); }
    }
    /* menu icons are muddy on the dark bar and crowd the buttons */
    @media (min-width: 992px) {
        .header .navbar .nav-link-mobile > img { display: none; }
    }
    @media (min-width: 992px) and (max-width: 1199px) {
        .header .navbar .nav-link-mobile { padding: .4rem .45rem !important; font-size: .88rem; }
        .header .btn-groups img { display: none; }
        .header .btn-groups .btn-chat-astro { padding: .4rem .7rem; font-size: .82rem; }
    }

    /* ===== Inner pages: the shared classes they are built from ===== */
    .wrapper h1, .wrapper h2, .wrapper h3, .wrapper h4, .wrapper .cat-heading { color: var(--ui-ink); letter-spacing: -.01em; }
    .wrapper .color-red, .wrapper .colorred { color: var(--ui-red) !important; }

    /* breadcrumb strip: the same dark bar language as the header */
    .wrapper .tdastrology-breadcrumb, .wrapper .tdastrology-breadcrumb.bg-red { background: var(--ui-soft) !important; border-bottom: 1px solid var(--ui-line); padding: .65rem 0 !important; }
    .wrapper .tdastrology-breadcrumb, .wrapper .tdastrology-breadcrumb a, .wrapper .tdastrology-breadcrumb span, .wrapper .tdastrology-breadcrumb li, .wrapper .tdastrology-breadcrumb i, .wrapper .breadcrumbs, .wrapper .breadcrumbtext { color: var(--ui-text) !important; font-size: .88rem; }
    .wrapper .tdastrology-breadcrumb a:hover { color: var(--ui-red) !important; }

    /* buttons */
    .wrapper .btn { border-radius: 999px; font-weight: 600; box-shadow: none; }
    .wrapper .btn-chat, .wrapper .btn-primary, .wrapper .btn-danger { background: var(--ui-red) !important; border: 1px solid var(--ui-red) !important; color: #fff !important; }
    .wrapper .btn-chat:hover, .wrapper .btn-primary:hover, .wrapper .btn-danger:hover { background: var(--ui-red-dark) !important; border-color: var(--ui-red-dark) !important; }
    .wrapper .input-group > .btn, .wrapper .input-group-append .btn, .wrapper .input-group-prepend .btn { border-radius: 0 10px 10px 0; }

    /* form fields */
    .wrapper .form-control, .wrapper .select2-container--default .select2-selection--single { border-color: #ddd5e3 !important; border-radius: 10px !important; box-shadow: none !important; color: var(--ui-ink); }
    .wrapper input.form-control, .wrapper select.form-control { min-height: 44px; }
    .wrapper .form-control:focus { border-color: var(--ui-red) !important; box-shadow: 0 0 0 3px rgba(196,16,63,.14) !important; }
    .wrapper .select2-container--default .select2-selection--single { min-height: 44px; }

    /* surfaces: one hairline card instead of pink glows */
    .wrapper .border-pink { border-color: var(--ui-line) !important; }
    .wrapper .shadow-pink, .wrapper .shadow-pink-down { box-shadow: 0 0 0 1px var(--ui-line) !important; }
    .wrapper .bg-pink { background-color: var(--ui-soft) !important; }
    .wrapper .rounded-10, .wrapper .card, .wrapper .shadow-pink.rounded { border-radius: var(--ui-r) !important; }
    .wrapper .card { border-color: var(--ui-line); }

    /* tables */
    .wrapper .table th, .wrapper .table td { border-color: var(--ui-line) !important; }
    .wrapper .table thead th, .wrapper .table-theme th { background: var(--ui-soft) !important; color: var(--ui-ink) !important; font-weight: 700; }

    /* tabs */
    .wrapper .nav-tabs { border-bottom: 1px solid var(--ui-line); }
    .wrapper .nav-pills .nav-link { border-radius: 999px; font-weight: 600; }
    .wrapper .nav-pills .nav-link.active, .wrapper .nav-pills .show > .nav-link { background: var(--ui-night) !important; color: #fff !important; }
    .wrapper .page-item.active .page-link { background: var(--ui-red); border-color: var(--ui-red); }
    .wrapper .page-link { color: var(--ui-ink); border-color: var(--ui-line); }

    /* page titles and the banner some tool pages use */
    .wrapper .tdastrology-menu { background: #fff !important; border-color: var(--ui-line) !important; }
    .wrapper .cat-pages h1 { font-size: clamp(1.5rem, 2.6vw, 2rem); font-weight: 800; line-height: 1.25; }
    .wrapper h2.border-bottom { font-weight: 800; border-color: var(--ui-line) !important; }
    .wrapper h2.border-bottom > span.bg-warning { display: none !important; }

    /* astrologer lists */
    .wrapper .expert-search-section * { --bs-body-bg: transparent; }
    .wrapper .expert-search-section h1, .wrapper .expert-search-section h2, .wrapper .expert-search-section .row > div { background: transparent !important; }
    .wrapper .expert-search-section { background: var(--ui-soft) !important; border: 0 !important; border-bottom: 1px solid var(--ui-line) !important; }
    .wrapper #expert-list .psychic-card { background: #fff; border: 1px solid var(--ui-line) !important; border-radius: var(--ui-r); box-shadow: none; transition: box-shadow .2s; }
    .wrapper #expert-list .psychic-card:hover { box-shadow: 0 14px 30px rgba(34,26,58,.09) !important; }
    .wrapper #expert-list .btn-chat-profile, .wrapper #expert-list .btn-chat { border-radius: 999px !important; }

    /* puja cards: equal height, cropped photos */
    .wrapper .pujalist-show .scard { background: #fff; border: 1px solid var(--ui-line); border-radius: var(--ui-r); box-shadow: none; overflow: hidden; padding: 0 0 1rem; align-self: stretch; }
    .wrapper .pujalist-show .scard > img { width: 100%; height: 260px; object-fit: cover; border-radius: 0; }
    .wrapper .pujalist-show .scard h3 { font-size: 1.15rem; padding-inline: 1rem; }
    .wrapper .pujalist-show .scard hr { display: none; }

    /* ===== Footer ===== */
    #footer { background: #140e26 !important; border-top: 0 !important; }
    #footer section { padding: 4rem 0 2rem !important; }
    #footer h5 { display: block; border: 0 !important; padding: 0 !important; margin-bottom: 1.1rem; font-size: 1rem; font-weight: 700; letter-spacing: 0; text-transform: lowercase; }
    #footer h5::first-letter { text-transform: uppercase; }
    #footer li.p-1 { padding: .3rem 0 !important; }
    #footer .footer-link { color: #aaa3c0; font-size: .93rem; text-decoration: none; }
    #footer .footer-link:hover { color: #fff; transform: none; text-decoration: underline; text-underline-offset: 4px; }
    #footer a.d-block img { width: 160px; height: auto; }
    #footer .f-icon { gap: .6rem; flex-wrap: wrap; margin-top: 1.5rem !important; }
    #footer .social-icon { margin: 0; width: 40px; height: 40px; border: 1px solid rgba(255,255,255,.16); border-radius: 50%; display: grid; place-items: center; }
    #footer .social-icon:hover { border-color: #fff; transform: none; opacity: 1; }
    #footer .social-icon img { width: 20px; height: 20px; }
    #footer > .text-center { background: transparent !important; border-top: 1px solid rgba(255,255,255,.1); padding: 1.25rem max(15px, calc((100% - 1150px) / 2)) 5rem !important; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: .75rem; }
    #footer .footer-links ul { margin: 0; padding: 0; }
    #footer .footer-links span { display: none !important; }
    #footer .footer-item { margin-inline: .6rem !important; }

    @media (max-width: 991px) {
        .header nav.navbar:not(.top-navbar) .navbar-nav { justify-content: flex-start; gap: 0; }
        .header .navbar .nav-link-mobile { border-radius: 0; }
    }
    @media (max-width: 575px) {
        .header .tdastrology-logo-text { font-size: 1.1rem; }
        .header .tdastrology-logo-subtext { display: none; }
    }
</style>
