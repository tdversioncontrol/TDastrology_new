{{-- One line-icon set in place of the icons shared with the older design. Visual only; class names and markup are unchanged, so scripts that toggle them still work. --}}
@php
    $p = [
        'home' => '<path d="M3 11l9-8 9 8M5 9.5V21h5v-6h4v6h5V9.5"/>',
        'right' => '<path d="M9 5l7 7-7 7"/>', 'up' => '<path d="M5 15l7-7 7 7"/>', 'down' => '<path d="M5 9l7 7 7-7"/>',
        'next' => '<path d="M4 12h16M14 6l6 6-6 6"/>', 'back' => '<path d="M20 12H4M10 6l-6 6 6 6"/>',
        'star' => '<path d="M12 2.5l2.9 6 6.600000 .9-4.800000 4.600000 1.2 6.500000L12 17.400000 6.100000 20.500000l1.2-6.500000L2.500000 9.400000l6.600000-.9z"/>',
        'video' => '<rect x="2" y="6" width="13" height="12" rx="3"/><path d="M15 11l7-4v10l-7-4"/>',
        'videooff' => '<rect x="2" y="6" width="13" height="12" rx="3"/><path d="M15 11l7-4v10l-7-4M3 3l18 18"/>',
        'phone' => '<path d="M5 3h4l2 5-2.500000 1.500000a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2z"/>',
        'mic' => '<rect x="9" y="2" width="6" height="12" rx="3"/><path d="M5 11a7 7 0 0 0 14 0M12 18v4"/>',
        'micoff' => '<rect x="9" y="2" width="6" height="12" rx="3"/><path d="M5 11a7 7 0 0 0 14 0M12 18v4M3 3l18 18"/>',
        'chat' => '<path d="M21 12a8.500000 8.500000 0 0 1-12.500000 7.500000L3 21l1.500000-5.500000A8.500000 8.500000 0 1 1 21 12z"/><path d="M8.500000 12h.01M12 12h.01M15.500000 12h.01"/>',
        'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
        'wallet' => '<rect x="3" y="6" width="18" height="14" rx="3"/><path d="M16 13h.01M6 6l10-3 1 3"/>',
        'cart' => '<path d="M5 8h14l-1 12a2 2 0 0 1-2 1H8a2 2 0 0 1-2-1zM9 8V6a3 3 0 0 1 6 0v2"/>',
        'list' => '<path d="M9 6h11M9 12h11M9 18h11M4 6h.01M4 12h.01M4 18h.01"/>',
        'file' => '<path d="M6 2h8l5 5v13a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2zM14 2v5h5M8 13h8M8 17h5"/>',
        'logout' => '<path d="M14 4h4a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-4M10 8l-4 4 4 4M6 12h10"/>',
        'bell' => '<path d="M6 16V10a6 6 0 0 1 12 0v6l2 2H4zM10 21h4"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="3"/><path d="M4 7l8 6 8-6"/>',
        'support' => '<path d="M4 14v-2a8 8 0 0 1 16 0v2M4 14h3v6H6a2 2 0 0 1-2-2zM20 14h-3v6h1a2 2 0 0 0 2-2z"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>',
        'filter' => '<path d="M4 6h10M18 6h2M4 12h4M12 12h8M4 18h12M20 18h0"/><circle cx="16" cy="6" r="2"/><circle cx="10" cy="12" r="2"/><circle cx="18" cy="18" r="2"/>',
        'close' => '<path d="M6 6l12 12M18 6L6 18"/>',
        'alert' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v6M12 17h.01"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 10h18"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l4 2"/>',
        'trash' => '<path d="M4 7h16M9 7V4h6v3M6 7l1 14h10l1-14"/>',
        'eye' => '<path d="M2 12s3.500000-7 10-7 10 7 10 7-3.500000 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/>',
        'globe' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/>',
        'sun' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M5 5l2 2M17 17l2 2M19 5l-2 2M7 17l-2 2"/>',
        'chart' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3.500000"/><path d="M12 3v5.500000M12 15.500000V21M3 12h5.500000M15.500000 12H21"/>',
        'flame' => '<path d="M12 3c3 4 6 6 6 11a6 6 0 0 1-12 0c0-3 2-4 2-7 2 1 3 2 3 4 1-2 1-5 1-8z"/>',
        'shield' => '<path d="M12 3l8 3v6c0 5-3.500000 8-8 9-4.500000-1-8-4-8-9V6zM8.500000 12l2.500000 2.500000 4.500000-5"/>',
        'book' => '<path d="M12 6c-2-2-5-2-9-1v14c4-1 7-1 9 1 2-2 5-2 9-1V5c-4-1-7-1-9 1zM12 6v14"/>',
        'medal' => '<circle cx="12" cy="9" r="6"/><path d="M9 14l-2 8 5-3 5 3-2-8"/>',
    ];
    $svg = fn ($name, $colour = '#000') => 'url("data:image/svg+xml,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="' . $colour . '" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' . $p[$name] . '</svg>') . '")';

    $fa = [
        'home' => ['home'], 'right' => ['chevron-right'], 'up' => ['chevron-up', 'caret-up'], 'down' => ['caret-down'],
        'next' => ['arrow-right', 'hand-point-right'], 'back' => ['arrow-left'], 'video' => ['video', 'video-camera'], 'videooff' => ['video-slash'],
        'phone' => ['phone'], 'mic' => ['microphone'], 'micoff' => ['microphone-slash'], 'chat' => ['comment-dots'], 'user' => ['user', 'circle-user'],
        'wallet' => ['wallet'], 'cart' => ['shopping-cart', 'cart-shopping'], 'list' => ['list', 'list-ul'], 'file' => ['file', 'file-alt', 'file-lines'],
        'logout' => ['right-from-bracket'], 'bell' => ['bell'], 'mail' => ['envelope'], 'support' => ['headphones'], 'search' => ['search'],
        'filter' => ['filter'], 'close' => ['xmark'], 'alert' => ['circle-exclamation', 'circle-info'], 'calendar' => ['calendar', 'calendar-alt'],
        'clock' => ['clock'], 'trash' => ['trash', 'trash-alt'], 'eye' => ['eye'], 'sun' => ['sun'], 'flame' => ['place-of-worship', 'hands-praying'],
    ];
    // images matched by the end of their address, or by where they sit; [icon, colour]
    $images = [
        'img[src$="language-icon.svg"]' => ['globe', '#7a7391'],
        'img[src$="experience-expert-icon.svg"]' => ['medal', '#7a7391'],
        'img[src$="horoscope2.svg"]' => ['chart', '#7a7391'],
        'img[src$="/call.svg"]' => ['phone', '#ffffff'],
        'img[src$="/chat.svg"]' => ['chat', '#ffffff'],
        'img[src$="about1.svg"]' => ['shield', '#c4103f'],
        'img[src$="about2.svg"]' => ['book', '#c4103f'],
        'img[src$="about3.svg"]' => ['support', '#c4103f'],
        'img[src*="FreeKundali"]' => ['chart', '#c4103f'],
        'img[src*="TodayPanchang"]' => ['calendar', '#c4103f'],
        'img[src*="PujaBooking"]' => ['flame', '#c4103f'],
        'img[src*="menu-icons/reports"]' => ['file', '#c4103f'],
        'img[src*="DailyHoroscope"]' => ['sun', '#c4103f'],
        'img[src*="Astromall"]' => ['cart', '#c4103f'],
        'img[src*="BlogIcon"]' => ['book', '#c4103f'],
    ];
@endphp
<style>
@foreach ($fa as $icon => $names)
    {{ implode(', ', array_map(fn ($n) => "body i.fa-$n::before", $names)) }} { content: "" !important; display: inline-block; width: 1em; height: 1em; vertical-align: -.125em; background: currentColor; -webkit-mask: {!! $svg($icon) !!} center / contain no-repeat; mask: {!! $svg($icon) !!} center / contain no-repeat; }
@endforeach
@foreach ($images as $selector => [$icon, $colour])
    body {!! $selector !!} { content: {!! $svg($icon, $colour) !!}; }
@endforeach
    body a.btn-chat:not(.btn-chat-astro) img[src$="/call.svg"] { content: {!! $svg('phone', '#1d1533') !!}; }
    body img[src$="about1.svg"], body img[src$="about2.svg"], body img[src$="about3.svg"] { width: 44px; height: 44px; }
    /* stars stay solid */
    body i.fa-star::before { content: "" !important; display: inline-block; width: 1em; height: 1em; vertical-align: -.125em; background: currentColor; -webkit-mask: {!! str_replace('fill%3D%22none%22', 'fill%3D%22%23000%22', $svg('star')) !!} center / contain no-repeat; mask: {!! str_replace('fill%3D%22none%22', 'fill%3D%22%23000%22', $svg('star')) !!} center / contain no-repeat; }
    body .td-signin svg { display: none; }
    body .td-signin::before { content: ""; display: inline-block; width: 22px; height: 22px; margin-right: .4rem; vertical-align: middle; background: currentColor; -webkit-mask: {!! $svg('user') !!} center / contain no-repeat; mask: {!! $svg('user') !!} center / contain no-repeat; }



    /* footer: line icons for social links; app links use the official store badges */
    #footer .social-icon { position: relative; width: 42px; height: 42px; border: 0; background: rgba(255,255,255,.08); transition: background .15s; }
    #footer .social-icon img { opacity: 0; filter: none; position: absolute; }
    #footer .social-icon::after { content: ""; width: 20px; height: 20px; background: #fff; -webkit-mask: var(--i) center / contain no-repeat; mask: var(--i) center / contain no-repeat; }
    #footer .social-icon:hover, #footer .social-icon:focus-visible { background: #c4103f; }
    #footer .social-icon:has(img[alt="facebook"]) { --i: url("data:image/svg+xml,%3Csvg%20xmlns%3D%27http%3A//www.w3.org/2000/svg%27%20viewBox%3D%270%200%2024%2024%27%20fill%3D%27none%27%20stroke%3D%27black%27%20stroke-width%3D%271.8%27%20stroke-linecap%3D%27round%27%20stroke-linejoin%3D%27round%27%3E%3Cpath%20d%3D%27M15%203h-2.2A3.8%203.8%200%200%200%209%206.8V10H6.5v3.6H9V21h3.8v-7.4h2.6l.6-3.6h-3.2V7.2c0-.8.5-1.2%201.2-1.2h2z%27%20fill%3D%27black%27%20stroke%3D%27none%27/%3E%3C/svg%3E"); }
    #footer .social-icon:has(img[alt="linkedin"]) { --i: url("data:image/svg+xml,%3Csvg%20xmlns%3D%27http%3A//www.w3.org/2000/svg%27%20viewBox%3D%270%200%2024%2024%27%20fill%3D%27none%27%20stroke%3D%27black%27%20stroke-width%3D%271.8%27%20stroke-linecap%3D%27round%27%20stroke-linejoin%3D%27round%27%3E%3Cpath%20d%3D%27M6%2010v9M6%206v.01M11%2019v-9M11%2013.5c0-2%201.4-3.5%203.5-3.5S18%2011.400%2018%2013.500V19%27%20stroke-width%3D%272.4%27/%3E%3C/svg%3E"); }
    #footer .social-icon:has(img[alt="instagram"]) { --i: url("data:image/svg+xml,%3Csvg%20xmlns%3D%27http%3A//www.w3.org/2000/svg%27%20viewBox%3D%270%200%2024%2024%27%20fill%3D%27none%27%20stroke%3D%27black%27%20stroke-width%3D%271.8%27%20stroke-linecap%3D%27round%27%20stroke-linejoin%3D%27round%27%3E%3Crect%20x%3D%273%27%20y%3D%273%27%20width%3D%2718%27%20height%3D%2718%27%20rx%3D%275%27/%3E%3Ccircle%20cx%3D%2712%27%20cy%3D%2712%27%20r%3D%274%27/%3E%3Cpath%20d%3D%27M17%207v.01%27%20stroke-width%3D%272.6%27/%3E%3C/svg%3E"); }
    #footer .social-icon:has(img[alt="youtube"]) { --i: url("data:image/svg+xml,%3Csvg%20xmlns%3D%27http%3A//www.w3.org/2000/svg%27%20viewBox%3D%270%200%2024%2024%27%20fill%3D%27none%27%20stroke%3D%27black%27%20stroke-width%3D%271.8%27%20stroke-linecap%3D%27round%27%20stroke-linejoin%3D%27round%27%3E%3Crect%20x%3D%272.5%27%20y%3D%275.5%27%20width%3D%2719%27%20height%3D%2713%27%20rx%3D%274%27/%3E%3Cpath%20d%3D%27M10%209.2v5.6l5-2.8z%27%20fill%3D%27black%27/%3E%3C/svg%3E"); }
    #footer .social-icon:has(img[alt="whatsapp"]) { --i: url("data:image/svg+xml,%3Csvg%20xmlns%3D%27http%3A//www.w3.org/2000/svg%27%20viewBox%3D%270%200%2024%2024%27%20fill%3D%27none%27%20stroke%3D%27black%27%20stroke-width%3D%271.8%27%20stroke-linecap%3D%27round%27%20stroke-linejoin%3D%27round%27%3E%3Cpath%20d%3D%27M3.5%2020.5l1.3-4.4a8.5%208.5%200%201%201%203.1%203.1z%27/%3E%3Cpath%20d%3D%27M9%208.5c-.5%203%203.5%207%206.500%206.500l.8-1.6-2.2-1-1%201c-1.2-.5-2-1.300-2.500-2.500l1-1-1-2.200z%27%20fill%3D%27black%27%20stroke%3D%27none%27/%3E%3C/svg%3E"); }
</style>
