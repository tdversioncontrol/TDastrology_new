{{-- Home page colours, taken from the logo. Colours only: no layout or content. Variables are set in layout/header. --}}
<style>
    .wrapper h2,
    .wrapper h3,
    .wrapper .as_heading {
        color: var(--td-ink) !important;
    }

    .wrapper h2.heading::after {
        background: linear-gradient(90deg, var(--td-crimson), var(--td-orange)) !important;
        border-color: transparent !important;
    }

    .wrapper .owl-theme .owl-dots .owl-dot.active span,
    .wrapper .owl-theme .owl-dots .owl-dot:hover span {
        background: var(--td-crimson) !important;
    }

    /* Panchang */
    .wrapper .kundli-card {
        background-color: var(--td-cream);
    }

    .wrapper .panchang-card {
        background: linear-gradient(150deg, var(--td-crimson) 0%, var(--td-crimson-dark) 100%);
    }

    .wrapper .panchang-card h3 {
        color: #ffd9a0 !important;
    }

    .wrapper .panchang-card .detailed-link,
    .wrapper .panchang-card .detailed-link:hover {
        background: var(--td-amber);
        color: var(--td-ink) !important;
        font-weight: 600;
    }

    .wrapper .panchang-card .detailed-link:hover {
        background: #ffb431;
    }

    /* Horoscope */
    .wrapper .daily_horoscope_box {
        background: var(--td-cream);
        box-shadow: 0 0 12px rgba(232, 96, 0, .16);
    }

    .wrapper .daily_horoscope_box:hover {
        background: #ffe9cf;
    }

    .wrapper .daily_horoscope_box img {
        border-color: var(--td-orange);
    }

    /* Tinted bands */
    .wrapper .bg-astrologer-pink-light,
    .wrapper .bg-pink-light {
        background: linear-gradient(90deg, #fff3e2 0%, #fde8ed 100%) !important;
    }

    .wrapper .tdastrology-about-mobile {
        background: var(--td-cream) !important;
    }

    .wrapper .backimage {
        background-image: linear-gradient(171.5deg, #fff8ef 50%, #ffeeda 0) !important;
    }

    /* Cards */
    .wrapper .psychic-card {
        border-color: #f3c79a !important;
    }

    .wrapper .video-card .video-title {
        color: var(--td-ink);
        background: #fff;
    }

    .wrapper a:hover .video-card .video-title,
    .wrapper .read-more {
        color: var(--td-crimson) !important;
    }

    .wrapper .filled-star {
        color: var(--td-amber) !important;
    }

    /* Buttons */
    .wrapper .button-blog {
        border-color: var(--td-crimson);
        color: var(--td-crimson);
    }

    .wrapper .vedic-button,
    .wrapper .video-card .btn-primary,
    .wrapper .button-blog:hover {
        background: var(--td-crimson) !important;
        border-color: var(--td-crimson) !important;
        color: #fff !important;
    }

    .wrapper .vedic-button:hover,
    .wrapper .video-card .btn-primary:hover {
        background: var(--td-crimson-dark) !important;
        border-color: var(--td-crimson-dark) !important;
    }

    /* What is astrology / Why */
    .wrapper h2.heading .fa-chevron-down,
    .wrapper h2.heading .fa-chevron-up,
    .wrapper h2.heading span[aria-expanded="true"] .fa-chevron-up {
        border-color: var(--td-orange) !important;
        color: var(--td-crimson) !important;
        -webkit-text-stroke: 0;
    }

    .wrapper #collapse-faq a {
        color: var(--td-crimson);
    }

    .wrapper #faq .card {
        box-shadow: 0 2px 8px rgba(196, 16, 63, .12);
    }

    #videoModal .bg-success {
        background: var(--td-crimson) !important;
    }
    /* Live Sessions: keep the astrologer's photo centred, and the name readable on light photos */
    .wrapper .tdastrology-live-astrologers .item {
        overflow: hidden;
        background-color: #fff5e8 !important;
        background-position: center 20% !important;
    }

    .wrapper .tdastrology-live-astrologers .bottom-part {
        padding-top: 32px !important;
        background: linear-gradient(transparent, rgba(31, 29, 46, .75) 45%, #1f1d2e);
    }
</style>
