{{-- Page layouts, one block per page type. CSS only, so forms and scripts behave as before. --}}
<style>
    /* ---------- title band ---------- */
    .wrapper .td-pagehead { position: relative; overflow: hidden; background: var(--ui-night); border-top: 1px solid rgba(255,255,255,.1); padding: 2.25rem 0 2.5rem; }
    .wrapper .td-pagehead::after { content: ""; position: absolute; right: max(-90px, calc((100% - 1150px) / 2 - 60px)); top: 50%; width: 340px; height: 340px; transform: translateY(-50%); border-radius: 50%; background: repeating-conic-gradient(rgba(227,194,124,.55) 0 .6deg, transparent .6deg 30deg); -webkit-mask: radial-gradient(circle, transparent 0 96px, #000 97px 150px, transparent 151px); mask: radial-gradient(circle, transparent 0 96px, #000 97px 150px, transparent 151px); }
    .wrapper .td-pagehead .container { position: relative; z-index: 1; }
    .wrapper .td-pagehead nav, .wrapper .td-pagehead nav a { color: #b9b2d0; font-size: .85rem; }
    .wrapper .td-pagehead h1 { color: #fff !important; font-size: clamp(1.75rem, 3.4vw, 2.5rem); font-weight: 800; margin: .6rem 0 .25rem; }
    .wrapper .td-pagehead p { color: #cfc9e0; margin: 0; max-width: 60ch; }
    /* the old breadcrumb strip and banner titles repeat the band */
    .wrapper:has(.td-pagehead) .tdastrology-breadcrumb, .wrapper:has(.td-pagehead) .tdastrology-menu:not(:has(a)) { display: none !important; }

    /* ---------- side menu (account and company pages) ---------- */
    .wrapper .td-shell { max-width: 1180px; margin: 0 auto; padding: 2.5rem 15px 4rem; display: grid; grid-template-columns: 240px minmax(0,1fr); gap: 2.5rem; align-items: start; }
    .wrapper .td-shell__main { min-width: 0; }
    .wrapper .td-side { position: sticky; top: 1rem; }
    .wrapper .td-side ul { list-style: none; margin: 0; padding: .5rem; border: 1px solid var(--ui-line); border-radius: var(--ui-r); }
    .wrapper .td-side a { display: block; padding: .65rem .85rem; border-radius: 10px; color: var(--ui-ink); font-weight: 600; text-decoration: none; }
    .wrapper .td-side a:hover { background: var(--ui-soft); }
    .wrapper .td-side a[aria-current] { background: var(--ui-night); color: #fff; }
    .wrapper .td-shell__main .container, .wrapper .td-shell__main .container-fluid { max-width: none; padding-inline: 0; }
    .wrapper .td-shell__main .ds-head-body .col-md-12, .wrapper .td-shell__main .inpage { margin-top: 0 !important; }
    .wrapper .td-shell__main .ds-head-body > .container > .row { margin-inline: 0; }
    .wrapper .td-shell__main .ds-head-body .col-md-12 { padding: 0; max-width: 75ch; line-height: 1.75; }
    .wrapper .td-shell__main .ds-head-body h2.cat-heading, .wrapper .td-shell__main h1.h2 { display: none; }
    .wrapper .td-shell__main .table-responsive { border: 1px solid var(--ui-line); border-radius: var(--ui-r); }
    .wrapper .td-shell__main .table-responsive table { margin: 0; }

    /* contact: dark details panel beside the form */
    .wrapper.pg-front-contact .contactbox { background: transparent !important; border: 0 !important; box-shadow: none !important; padding: 0 !important; margin: 0 !important; max-width: none; flex: 0 0 100%; }
    .wrapper.pg-front-contact .contactbox > h2 { display: none; }
    .wrapper.pg-front-contact .contactbox > .row { border: 0 !important; box-shadow: none !important; background: transparent !important; display: grid; grid-template-columns: minmax(0,2fr) minmax(0,3fr); gap: 1.25rem; margin: 0; padding: 0 !important; }
    .wrapper.pg-front-contact .contactbox > .row > div { max-width: none; padding: 2rem !important; border: 1px solid var(--ui-line); border-radius: var(--ui-r); }
    .wrapper.pg-front-contact .contactbox > .row > div:first-child { background: var(--ui-night); }
    .wrapper.pg-front-contact .contactbox > .row > div:first-child * { color: #e9e6f3 !important; }

    /* ---------- astrologer lists: filters in a side column ---------- */
    .wrapper #expert-list { display: grid !important; grid-template-columns: repeat(auto-fill, minmax(min(100%, 380px), 1fr)); gap: 1rem; }
    .wrapper #expert-list > * { width: 100% !important; max-width: none !important; margin: 0 !important; }
    @media (min-width: 992px) {
        .wrapper:has(> .expert-search-section) { display: grid; grid-template-columns: minmax(0,1fr) 260px minmax(0,870px) minmax(0,1fr); column-gap: 20px; align-content: start; }
        .wrapper:has(> .expert-search-section) > * { grid-column: 1 / -1; }
        .wrapper > .expert-search-section { grid-column: 2 !important; align-self: start; position: sticky; top: 1rem; margin: 1.75rem 0; padding: 1.25rem !important; border: 1px solid var(--ui-line) !important; border-radius: var(--ui-r); }
        .wrapper > .expert-search-section + .container { grid-column: 3 !important; width: 100%; max-width: none; padding: 0; margin: .25rem 0 3rem; min-height: 420px; }
        .wrapper > .expert-search-section .container, .wrapper > .expert-search-section #experts { padding: 0; margin: 0; max-width: none; flex: 0 0 100%; }
        .wrapper > .expert-search-section .row { margin: 0 !important; flex-direction: column !important; flex-wrap: nowrap !important; align-items: stretch !important; padding: 0 !important; }
        .wrapper > .expert-search-section .expert-search-form .row > div { max-width: none !important; width: 100%; flex: 0 0 auto !important; padding: 0 0 .75rem !important; }
        .wrapper > .expert-search-section .expert-search-form h1 { font-size: 0 !important; margin: 0; }
        .wrapper > .expert-search-section .expert-search-form h1::before { content: "Find and filter"; font-size: 1.05rem; }
        .wrapper > .expert-search-section #clear { padding-bottom: 0 !important; }
        .wrapper > .expert-search-section #clearButton { width: 100%; }
    }

    /* ---------- astrologer profile: sticky booking card beside the details ---------- */
    .wrapper.pg-front-astrologerDetails .profile-image { flex: 0 0 auto; }
    @media (min-width: 992px) {
        .wrapper.pg-front-astrologerDetails { display: grid; grid-template-columns: minmax(0,1fr) 340px minmax(0,790px) minmax(0,1fr); column-gap: 20px; align-content: start; }
        .wrapper.pg-front-astrologerDetails > * { grid-column: 1 / -1; }
        .wrapper.pg-front-astrologerDetails > .expert-profile-page-new { grid-column: 2; align-self: start; position: sticky; top: 1rem; margin: 1.5rem 0; padding: 1.5rem 1.25rem !important; border: 1px solid var(--ui-line); border-radius: var(--ui-r); background: var(--ui-soft) !important; }
        .wrapper.pg-front-astrologerDetails > .profile-page { grid-column: 3; padding: 0; margin: 0 0 3rem; width: 100%; max-width: none; }
        .wrapper.pg-front-astrologerDetails .expert-profile-page-new .container { padding: 0; }
        .wrapper.pg-front-astrologerDetails .expert-profile-page-new .row { margin: 0; }
        .wrapper.pg-front-astrologerDetails .expert-profile-page-new .row > div { flex: 0 0 100%; max-width: 100%; padding: 0; }
        .wrapper.pg-front-astrologerDetails .expert-profile-page-new .d-md-flex { display: flex !important; flex-direction: column; align-items: center; text-align: center; }
        .wrapper.pg-front-astrologerDetails .expert-profile-page-new .d-md-flex > div { margin-left: 0 !important; }
        .wrapper.pg-front-astrologerDetails .expert-profile-page-new .d-md-flex * { justify-content: center !important; text-align: center !important; }
        .wrapper.pg-front-astrologerDetails .psychic-badge { text-align: center !important; margin-top: 1.25rem !important; }
        .wrapper.pg-front-astrologerDetails .psychic-badge li { display: block; margin: 0 0 .6rem !important; }
        .wrapper.pg-front-astrologerDetails .psychic-badge button, .wrapper.pg-front-astrologerDetails .psychic-badge a { width: 100%; }
    }
    .wrapper.pg-front-astrologerDetails .profile-page .div_Shadow { box-shadow: none !important; }
    .wrapper.pg-front-astrologerDetails .psychic-specialization > h3, .wrapper.pg-front-astrologerDetails .schedule-list-containter > h3 { padding-top: 1.5rem !important; border-top: 1px solid var(--ui-line); margin-top: 1.5rem !important; }
    .wrapper.pg-front-astrologerDetails .psychic-specialization > h3:first-child { border-top: 0; margin-top: 0 !important; padding-top: .5rem !important; }

    /* ---------- kundali and matching: the form comes first ---------- */
    .wrapper.pg-front-getkundali .cat-pages .col-sm-12 > .row, .wrapper.pg-front-kundaliMatch .cat-pages .col-sm-12 > .row { display: flex; flex-wrap: wrap; }
    .wrapper.pg-front-getkundali .cat-pages .col-sm-12 > .row > .col-12.mb-5 { order: 3; margin: 2.5rem 0 0 !important; }
    .wrapper.pg-front-kundaliMatch .cat-pages .col-sm-12 > .row > div:first-child { order: 3; margin: 2.5rem 0 0 !important; }
    .wrapper.pg-front-getkundali .col-lg-8 > .shadow-pink, .wrapper.pg-front-getkundali .col-lg-4 > .shadow-pink, .wrapper.pg-front-kundaliMatch .show-shadow-rounded-main { border: 1px solid var(--ui-line); border-radius: var(--ui-r); box-shadow: 0 18px 44px rgba(34,26,58,.08) !important; overflow: hidden; }
    .wrapper.pg-front-getkundali .col-12.mb-5 *, .wrapper.pg-front-kundaliMatch .col-12.mb-4:first-child * { text-align: left !important; }
    .wrapper.pg-front-getkundali .col-12.mb-5, .wrapper.pg-front-kundaliMatch .col-12.mb-4:first-child { columns: 2 22rem; column-gap: 3rem; border-top: 1px solid var(--ui-line); padding-top: 2rem; }
    .wrapper.pg-front-getkundali .col-12.mb-5 > h2, .wrapper.pg-front-kundaliMatch .col-12.mb-4:first-child > h2 { column-span: all; font-size: 1.4rem !important; }
    .wrapper .panel-group .panel { border: 1px solid var(--ui-line); border-radius: 12px; overflow: hidden; }
    .wrapper .astrology-services h2.heading { text-align: left !important; font-size: 1.5rem; }

    /* ---------- panchang ---------- */
    .wrapper.pg-front-getPanchang .cat-pages h2.cat-heading { display: none; }
    .wrapper.pg-front-getPanchang #cardholder { display: inline-flex; flex-wrap: wrap; gap: .25rem; padding: .35rem; border: 1px solid var(--ui-line); border-radius: 999px; }
    .wrapper.pg-front-getPanchang .Choghadiya_section > .shadow-pink, .wrapper.pg-front-getPanchang .shadow-pink.rounded-10 { padding: 1.25rem !important; }

    /* ---------- horoscope ---------- */
    .wrapper.pg-front-horoScope .cat-pages-hide > h2 { display: none; }
    .wrapper.pg-front-horoScope .cat-pages-hide > .row { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1rem; margin: 0; }
    .wrapper.pg-front-horoScope .cat-pages-hide > .row > div { max-width: none; width: auto; padding: 0; margin: 0 !important; }
    .wrapper.pg-front-horoScope .hover-border-red { display: flex; align-items: center; gap: 1rem; text-align: left !important; padding: 1rem 1.25rem !important; height: 100%; }
    .wrapper.pg-front-horoScope .hover-border-red a { display: flex; align-items: center; gap: 1rem; width: 100%; text-decoration: none; }
    .wrapper.pg-front-horoScope .hover-border-red img { width: 64px !important; height: 64px !important; }
    .wrapper.pg-front-horoScope .hover-border-red:hover { background: var(--ui-soft); }
    .wrapper.pg-front-dailyHoroscope .tdastrology-menu { position: sticky; top: 0; z-index: 10; background: #fff !important; box-shadow: 0 6px 18px rgba(34,26,58,.07); }
    .wrapper.pg-front-dailyHoroscope .tdastrology-menu ul { justify-content: safe center; }
    .wrapper.pg-front-dailyHoroscope .cat-pages .container, .wrapper.pg-front-dailyHoroscope .looks-1 { max-width: 860px; margin-inline: auto; }
    .wrapper.pg-front-dailyHoroscope .tab-pane { border: 1px solid var(--ui-line); border-radius: var(--ui-r); padding: 1.75rem !important; line-height: 1.75; }

    /* ---------- shop: category column beside the grid ---------- */
    .wrapper.pg-front-getproducts .container > .text-center { display: none; }
    .wrapper.pg-front-getproducts #filterproductCategory { max-width: none; padding: 0; margin-bottom: 1.25rem; }
    .wrapper.pg-front-getproducts #filterproductCategory select { border: 1px solid var(--ui-line) !important; }
    @media (min-width: 992px) {
        .wrapper.pg-front-getproducts .max-w-7xl > .container { display: grid; grid-template-columns: 230px minmax(0,1fr); gap: 2rem; align-items: start; }
        .wrapper.pg-front-getproducts .max-w-7xl > .container::before, .wrapper.pg-front-getproducts .max-w-7xl > .container::after { display: none; }
        .wrapper.pg-front-getproducts #filterproductCategory { position: sticky; top: 1rem; flex-direction: column; align-items: stretch !important; margin: 0; }
        .wrapper.pg-front-getproducts #filterproductCategory::before { content: "Category"; display: block; font-weight: 700; color: var(--ui-ink); margin-bottom: .5rem; }
        .wrapper.pg-front-getproducts .row.row-cols-2 { margin-top: 0; }
        .wrapper.pg-front-getproducts .row.row-cols-2 > .col { flex: 0 0 33.333%; max-width: 33.333%; }
    }
    .wrapper.pg-front-getproducts .product-card, .wrapper.pg-front-getproductDetails .row-cols-1 .col > div { border: 1px solid var(--ui-line) !important; border-radius: var(--ui-r) !important; overflow: hidden !important; box-shadow: none !important; }
    .wrapper.pg-front-getproducts .product-card h5 { text-align: left; font-size: 1rem; }

    /* product page: large photo, sticky buy panel */
    .wrapper.pg-front-getproductDetails > .container > .row:first-child { align-items: flex-start !important; }
    .wrapper.pg-front-getproductDetails .product-details-img img { width: 100%; max-height: 560px; object-fit: cover; border-radius: var(--ui-r); }
    @media (min-width: 768px) {
        .wrapper.pg-front-getproductDetails > .container > .row:first-child > .col-md-6 { flex: 0 0 58%; max-width: 58%; }
        .wrapper.pg-front-getproductDetails > .container > .row:first-child > .col-md-5 { flex: 0 0 42%; max-width: 42%; position: sticky; top: 1rem; padding: 0 0 0 1.5rem !important; }
        .wrapper.pg-front-getproductDetails > .container > .row:first-child > .col-md-5 > .w-100 { border: 1px solid var(--ui-line); border-radius: var(--ui-r); padding: 1.75rem; }
    }

    /* ---------- blog: lead story, then the grid ---------- */
    .wrapper.pg-front-getBlog h2.border-bottom { display: none; }
    .wrapper.pg-front-getBlog > .py-5 { background: #fff !important; }
    @media (min-width: 768px) {
        .wrapper.pg-front-getBlog .row > div:first-child { flex: 0 0 100%; max-width: 100%; margin-top: 0 !important; }
        .wrapper.pg-front-getBlog .row > div:first-child .product-card { flex-direction: row !important; display: flex; align-items: center; background: var(--ui-soft) !important; border-radius: var(--ui-r); overflow: hidden !important; }
        .wrapper.pg-front-getBlog .row > div:first-child .product-card > .position-relative { flex: 0 0 58%; height: 360px !important; border-radius: 0; }
        .wrapper.pg-front-getBlog .row > div:first-child .product-card > .p-3 { padding: 2rem !important; }
        .wrapper.pg-front-getBlog .row > div:first-child h3 { font-size: 1.7rem; -webkit-line-clamp: 4; }
    }
    .wrapper .product-card > .position-relative img { width: 100%; height: 100%; object-fit: cover; }
    .wrapper.pg-front-getBlogDetails h1 { font-size: clamp(1.8rem, 3.5vw, 2.6rem); line-height: 1.2; }
    .wrapper.pg-front-getBlogDetails .blog-content { max-width: 72ch; line-height: 1.8; font-size: 1.05rem !important; }
    /* article: one centred column, related posts as a row underneath */
    .wrapper.pg-front-getBlogDetails > .container > .row > .col-lg-8 { flex: 0 0 100%; max-width: 860px; margin-inline: auto; }
    .wrapper.pg-front-getBlogDetails .blog-main-content { padding-right: 0 !important; }
    .wrapper.pg-front-getBlogDetails > .container > .row > .col-lg-4 { flex: 0 0 100%; max-width: 100%; margin-top: 3rem !important; padding-top: 2rem; border-top: 1px solid var(--ui-line); }
    .wrapper.pg-front-getBlogDetails .col-lg-4 .sticky-top { position: static; }
    .wrapper.pg-front-getBlogDetails .col-lg-4 .sticky-top > div { border: 0 !important; box-shadow: none !important; padding-inline: 0 !important; }
    .wrapper.pg-front-getBlogDetails .col-lg-4 .sticky-top > div { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 0 1.5rem; }
    .wrapper.pg-front-getBlogDetails .col-lg-4 .sticky-top > div > h4 { grid-column: 1 / -1; }
    .wrapper.pg-news-show > .container-fluid { max-width: 1180px; margin: 2rem auto 3rem !important; }
    .wrapper.pg-news-show > .container-fluid img { border-radius: var(--ui-r); }
    .wrapper.pg-news-show .list-group-item { border: 1px solid var(--ui-line); border-radius: 12px !important; margin-bottom: .75rem; }

    /* ---------- puja: picture beside text ---------- */
    .wrapper .pujalist-show { display: grid !important; grid-template-columns: repeat(auto-fill, minmax(min(100%, 520px), 1fr)); gap: 1.25rem; max-width: 1150px; padding-inline: 15px; }
    .wrapper .pujalist-show::before, .wrapper .pujalist-show::after { display: none; }
    .wrapper .pujalist-show .scard { width: auto !important; max-width: none !important; margin: 0 !important; }
    @media (min-width: 576px) {
        .wrapper .pujalist-show .scard { position: relative; display: flex; flex-direction: column; justify-content: center; min-height: 250px; padding: 1.25rem 1.5rem 1.25rem 244px; }
        .wrapper .pujalist-show .scard > img { position: absolute; left: 0; top: 0; width: 220px; height: 100% !important; }
        .wrapper .pujalist-show .scard > :not(img) { text-align: left !important; }
        .wrapper .pujalist-show .scard .descrb, .wrapper .pujalist-show .scard h3 { padding: 0; margin-inline: 0; border: 0; }
        .wrapper .pujalist-show .scard .puja-footer { margin-top: .75rem; }
    }
    .wrapper.pg-front-pujaDetails .product-detail .shadow { border: 1px solid var(--ui-line); border-radius: var(--ui-r) !important; box-shadow: none !important; }
    .wrapper.pg-front-pujaDetails #pujaTabs { position: sticky; top: 0; z-index: 10; background: #fff; border-bottom: 1px solid var(--ui-line); width: 100%; }
    .wrapper.pg-front-pujaDetails .tab-content { max-width: 860px; margin-inline: auto; }

    /* ---------- live list ---------- */
    .wrapper.pg-front-getLiveAstro .bg-pink { display: none; }
    .wrapper.pg-front-getLiveAstro .d-flex.flex-wrap { display: grid !important; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 1rem; }
    .wrapper.pg-front-getLiveAstro .live-astrologer { margin: 0 !important; width: auto; border-radius: var(--ui-r); overflow: hidden; }

    @media (max-width: 991px) {
        .wrapper .td-shell { grid-template-columns: minmax(0,1fr); gap: 1.25rem; padding-top: 1.25rem; }
        .wrapper .td-side { position: static; min-width: 0; }
        .wrapper .td-side ul { display: flex; overflow-x: auto; white-space: nowrap; }
        .wrapper.pg-front-contact .contactbox > .row { grid-template-columns: minmax(0,1fr); }
    }
    @media (max-width: 575px) { .wrapper .td-pagehead { padding: 1.5rem 0; } .wrapper .td-pagehead::after { opacity: .35; } }
</style>
