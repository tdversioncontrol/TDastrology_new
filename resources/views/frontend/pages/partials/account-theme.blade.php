{{-- Signed-in profile menu, notification menu and My Account page. Visual only; markup, ids and scripts are unchanged. --}}
<style>
    /* header: round avatar and bell */
    .header #dropdownMenuLink > img { width: 44px !important; height: 44px !important; border-radius: 50% !important; object-fit: cover; border: 2px solid #f4b740; padding: 2px; }
    .header #dropdownMenuLink:has(.fa-bell) { position: relative; width: 44px !important; height: 44px; border: 1px solid #e6e0ea; border-radius: 50%; display: grid; place-items: center; }
    .header #notificationCount { position: absolute; top: -6px; right: -8px; border-radius: 20px; background: #c4103f; border: 2px solid #fff; }

    /* both menus */
    .header .dropdown-menu.user-options { border: 0 !important; border-radius: 18px !important; box-shadow: 0 24px 60px rgba(29,21,51,.22) !important; padding: 0 !important; margin-top: .75rem; overflow-x: hidden; max-height: calc(100vh - 110px) !important; }
    .header .dropdown-menu.user-options ul { list-style: none; margin: 0; padding: 0; }
    .header .dropdown-menu.user-options li { border: 0 !important; margin: 0; padding: 0; }

    /* profile menu: name band, then tiles */
    .header .dropdown-menu.user-options:has(.namedisplay) { width: 330px !important; max-width: calc(100vw - 24px); left: auto !important; right: 0 !important; }
    .header .user-options:has(.namedisplay) > ul { display: grid; grid-template-columns: 1fr 1fr; gap: .5rem; padding: 0 .75rem .75rem; }
    .header .user-options li.namedisplay { grid-column: 1 / -1; display: flex !important; align-items: center; gap: .9rem; text-align: left !important; background: #1d1533; margin: 0 -.75rem .25rem; padding: 1.1rem 1.25rem; }
    .header .user-options li.namedisplay img { width: 56px !important; height: 56px !important; border-radius: 50% !important; object-fit: cover; margin: 0; flex: none; }
    .header .user-options li.namedisplay h2 { padding: 0 !important; margin: 0; font-size: 1.1rem; font-weight: 700; color: #fff !important; }
    .header .user-options li.namedisplay h3 { display: none; }
    .header .user-options:has(.namedisplay) li > div { height: 100%; }
    .header .user-options:has(.namedisplay) .dropdown-item { height: 100%; display: flex !important; flex-direction: column; align-items: flex-start; justify-content: center; gap: .45rem; padding: .8rem .9rem !important; border: 1px solid #ece7f0 !important; border-radius: 14px; white-space: normal; font-size: .9rem; font-weight: 600; color: #221a3a; line-height: 1.25; }
    .header .user-options:has(.namedisplay) .dropdown-item:hover, .header .user-options:has(.namedisplay) .dropdown-item:focus-visible { background: #fbf4f6; border-color: #c4103f !important; }
    .header .user-options:has(.namedisplay) .accSet { display: grid; place-items: center; width: 34px; height: 34px; margin: 0 !important; border-radius: 10px; background: #f6eef8; color: #c4103f; }
    .header .user-options li:has(a[href$="my-account"]), .header .user-options li:has(a[href$="my-wallet"]), .header .user-options li:has(a[href*="logout"]) { grid-column: 1 / -1; }
    .header .user-options li:has(a[href$="my-wallet"]) .dropdown-item, .header .user-options li:has(a[href$="my-account"]) .dropdown-item { flex-direction: row; align-items: center; justify-content: flex-start; gap: .75rem; }
    .header .user-options li:has(a[href$="my-wallet"]) .dropdown-item > :last-child { margin-left: auto; }
    .header .user-options li:has(a[href*="logout"]) .dropdown-item { flex-direction: row; justify-content: center; align-items: center; background: #f6f3f8; }

    /* notification menu */
    .header #notificationDropdown { width: 340px !important; max-width: calc(100vw - 24px); }
    .header #notificationDropdown .dropdown-item { display: flex; align-items: center; gap: .6rem; white-space: normal; padding: .85rem 1rem; border-bottom: 1px solid #eee9f1; font-size: .9rem; }

    /* ===== My Account ===== */
    .wrapper.pg-front-getMyAccount .email-prefrences { margin-top: 0 !important; padding-inline: 0; }
    .wrapper.pg-front-getMyAccount .tab-content { padding-top: 0 !important; }
    .wrapper.pg-front-getMyAccount :is(.email-prefrences, .inpage, .tab-content) { border: 0 !important; background: transparent !important; box-shadow: none !important; padding-inline: 0 !important; }
    .wrapper.pg-front-getMyAccount .text-left:has(> h1), .wrapper.pg-front-getMyAccount .form-group > .d-flex.flex-nowrap { display: none !important; }
    .wrapper.pg-front-getMyAccount .form-group:has(> form) { margin: 0 0 1.5rem !important; }
    .wrapper.pg-front-getMyAccount #frmUpdateProfile > .container { display: flex; flex-direction: column; max-width: none; padding: 1.5rem; background: #fff; border: 1px solid #e6e0ea; border-radius: 18px; }
    .wrapper.pg-front-getMyAccount #frmUpdateProfile > .container > .row { margin-inline: -.6rem; }
    .wrapper.pg-front-getMyAccount #frmUpdateProfile > .container > .row > div { padding-inline: .6rem; margin-bottom: .35rem; }
    .wrapper.pg-front-getMyAccount #frmUpdateProfile .form-label { font-size: .85rem; font-weight: 600; color: #5b5473; }

    /* photo moves to the top of the card */
    .wrapper.pg-front-getMyAccount #frmUpdateProfile .row:has(#profilepic) { order: -1; margin-bottom: 1.25rem !important; padding-bottom: 1.25rem; border-bottom: 1px solid #eee9f1; }
    .wrapper.pg-front-getMyAccount #frmUpdateProfile .row:has(#profilepic) > div { flex: 0 0 100%; max-width: 100%; }
    .wrapper.pg-front-getMyAccount #frmUpdateProfile .form-group:has(> #profilepic) { display: grid; grid-template-columns: auto minmax(0, 1fr); align-items: center; column-gap: 1.25rem; margin: 0; }
    .wrapper.pg-front-getMyAccount #frmUpdateProfile .form-group:has(> #profilepic) > img { grid-column: 1; grid-row: 1 / span 3; width: 104px !important; height: 104px !important; border-radius: 50% !important; object-fit: cover; border: 3px solid #f4b740; padding: 3px; margin: 0; }
    .wrapper.pg-front-getMyAccount #frmUpdateProfile .form-group:has(> #profilepic) > :not(img) { grid-column: 2; }
    .wrapper.pg-front-getMyAccount #profilepic { height: auto !important; padding: .55rem .75rem; max-width: 420px; }
    .wrapper.pg-front-getMyAccount #frmUpdateProfile .row:has(#btnSave) .form-group { margin: .75rem 0 0; padding-top: 1.25rem; border-top: 1px solid #eee9f1; }
    .wrapper.pg-front-getMyAccount #btnSave { min-width: 200px; }

    /* referral: share link beside how it works */
    .wrapper.pg-front-getMyAccount .card { height: 100%; border: 1px solid #e6e0ea; border-radius: 18px; }
    .wrapper.pg-front-getMyAccount .col-md-6:has(#referralLink) .card { background: #1d1533; border-color: #1d1533; }
    .wrapper.pg-front-getMyAccount .col-md-6:has(#referralLink) :is(.card-title, b, p) { color: #fff; }
    .wrapper.pg-front-getMyAccount #referralLink { height: auto; }
    .wrapper.pg-front-getMyAccount .input-group-text { background: #f4b740; border-color: #f4b740 !important; cursor: pointer; }
    @media (max-width: 575px) {
        .wrapper.pg-front-getMyAccount #frmUpdateProfile .form-group:has(> #profilepic) { grid-template-columns: minmax(0, 1fr); row-gap: .75rem; }
        .wrapper.pg-front-getMyAccount #frmUpdateProfile .form-group:has(> #profilepic) > * { grid-column: 1 !important; grid-row: auto !important; }
        .wrapper.pg-front-getMyAccount #btnSave { width: 100%; }
    }
    @media (max-width: 575px) {
        .header .dropdown-menu.user-options, .header #notificationDropdown, .header .dropdown-menu.user-options:has(.namedisplay) { position: fixed !important; top: 78px !important; left: 12px !important; right: 12px !important; width: auto !important; max-width: none; transform: none !important; margin: 0; max-height: calc(100vh - 96px) !important; overflow-y: auto; }
    }

    /* ===== account history pages ===== */
    .wrapper:is(.pg-front-getMyWallet, .pg-front-getMyChat, .pg-front-getMyAiChat, .pg-front-getMyCall, .pg-front-getMyReport, .pg-front-myOrders, .pg-front-getMypujalist, .pg-my-appointment) .td-shell__main .container { max-width: none; padding-inline: 0; margin-block: 0 !important; }
    .wrapper:is(.pg-front-getMyWallet, .pg-front-getMyChat, .pg-front-getMyAiChat, .pg-front-getMyCall, .pg-front-getMyReport, .pg-front-myOrders, .pg-front-getMypujalist, .pg-my-appointment) .td-shell__main .row { margin-inline: 0; }
    .wrapper:is(.pg-front-getMyWallet, .pg-front-getMyChat, .pg-front-getMyAiChat, .pg-front-getMyCall, .pg-front-getMyReport, .pg-front-myOrders, .pg-front-getMypujalist, .pg-my-appointment) .td-shell__main .row > [class*="col-"] { padding-inline: 0; }
    .wrapper:is(.pg-front-getMyWallet, .pg-front-getMyChat, .pg-front-getMyAiChat, .pg-front-getMyCall, .pg-front-getMyReport, .pg-front-myOrders, .pg-front-getMypujalist, .pg-my-appointment) .inpage { border: 0 !important; background: transparent !important; box-shadow: none !important; padding: 0 !important; margin: 0 !important; }
    .wrapper:is(.pg-front-getMyWallet, .pg-front-getMyChat, .pg-front-getMyAiChat, .pg-front-getMyCall, .pg-front-getMyReport, .pg-front-myOrders, .pg-front-getMypujalist, .pg-my-appointment) .inpage h1, .wrapper.pg-my-appointment .td-shell__main h2 { display: none; }
    .wrapper:is(.pg-front-getMyWallet, .pg-front-getMyChat, .pg-front-getMyAiChat, .pg-front-getMyCall, .pg-front-getMyReport, .pg-front-myOrders, .pg-front-getMypujalist, .pg-my-appointment) .inpage > .text-left { padding: 0 0 1rem !important; }
    .wrapper:is(.pg-front-getMyWallet, .pg-front-getMyChat, .pg-front-getMyAiChat, .pg-front-getMyCall, .pg-front-getMyReport, .pg-front-myOrders, .pg-front-getMypujalist, .pg-my-appointment) .inpage > .text-left p { margin: 0; color: #6b6480; }

    /* lists that were tables: one card per entry */
    .wrapper:is(.pg-front-getMyChat, .pg-front-getMyAiChat, .pg-front-getMyCall, .pg-front-getMyReport, .pg-front-getMypujalist, .pg-front-myOrders, .pg-my-appointment) .td-shell__main .table-responsive { border: 0 !important; box-shadow: none !important; background: transparent; overflow: visible !important; }
    .wrapper:is(.pg-front-getMyChat, .pg-front-getMyAiChat, .pg-front-getMyCall, .pg-front-getMyReport, .pg-front-getMypujalist, .pg-front-myOrders, .pg-my-appointment) .table-container { max-height: 70vh; overflow-y: auto; overflow-x: hidden; }
    .wrapper:is(.pg-front-getMyChat, .pg-front-getMyAiChat, .pg-front-getMyCall, .pg-front-getMyReport, .pg-front-getMypujalist, .pg-front-myOrders, .pg-my-appointment) .td-shell__main :is(table.table, table.table > tbody) { display: block; width: 100% !important; background: transparent; }
    .wrapper:is(.pg-front-getMyChat, .pg-front-getMyAiChat, .pg-front-getMyCall, .pg-front-getMyReport, .pg-front-getMypujalist, .pg-front-myOrders, .pg-my-appointment) .td-shell__main table.table > thead { display: none; }
    .wrapper:is(.pg-front-getMyChat, .pg-front-getMyAiChat, .pg-front-getMyCall, .pg-front-getMyReport, .pg-front-getMypujalist, .pg-front-myOrders, .pg-my-appointment) .td-shell__main table.table > tbody > tr { display: grid; gap: .75rem 1.25rem; align-items: center; margin-bottom: .75rem; padding: 1rem 1.25rem; background: #fff; border: 1px solid #e6e0ea; border-radius: 16px; }
    .wrapper:is(.pg-front-getMyChat, .pg-front-getMyAiChat, .pg-front-getMyCall, .pg-front-getMyReport, .pg-front-getMypujalist, .pg-front-myOrders, .pg-my-appointment) .td-shell__main table.table > tbody > tr > td { display: block; width: auto !important; border: 0 !important; padding: 0 !important; background: transparent !important; text-align: left !important; min-width: 0; }
    .wrapper:is(.pg-front-getMyChat, .pg-front-getMyAiChat, .pg-front-getMyCall, .pg-front-getMyReport, .pg-front-getMypujalist, .pg-front-myOrders, .pg-my-appointment) .td-shell__main table.table td p { margin: 0; }

    /* chats, calls, reports: details, amount, action */
    .wrapper:is(.pg-front-getMyChat, .pg-front-getMyAiChat, .pg-front-getMyCall, .pg-front-getMyReport) table.table > tbody > tr { grid-template-columns: minmax(0, 1fr) auto auto; }
    .wrapper:is(.pg-front-getMyChat, .pg-front-getMyAiChat, .pg-front-getMyCall, .pg-front-getMyReport) table.table > tbody > tr > td h5 { font-size: 1rem; font-weight: 700; margin-bottom: .25rem; }
    .wrapper:is(.pg-front-getMyChat, .pg-front-getMyAiChat, .pg-front-getMyCall, .pg-front-getMyReport) table.table > tbody > tr > td.text-danger { font-weight: 700; }

    /* puja, orders, appointments: labelled fields */
    .wrapper:is(.pg-front-getMypujalist, .pg-front-myOrders, .pg-my-appointment) table.table > tbody > tr { grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); align-items: start; }
    .wrapper:is(.pg-front-getMypujalist, .pg-front-myOrders, .pg-my-appointment) table.table td::before { display: block; margin-bottom: .2rem; font-size: .75rem; font-weight: 600; color: #8a839e; }
    .wrapper.pg-front-getMypujalist table.table td:nth-child(1):not([colspan])::before { content: "Astrologer"; }
    .wrapper.pg-front-getMypujalist table.table td:nth-child(2):not([colspan])::before { content: "Puja"; }
    .wrapper.pg-front-getMypujalist table.table td:nth-child(3):not([colspan])::before { content: "Price"; }
    .wrapper.pg-front-getMypujalist table.table td:nth-child(4):not([colspan])::before { content: "Package"; }
    .wrapper.pg-front-getMypujalist table.table td:nth-child(5):not([colspan])::before { content: "Broadcast link"; }
    .wrapper.pg-front-getMypujalist table.table td:nth-child(6):not([colspan])::before { content: "Date"; }
    .wrapper.pg-front-getMypujalist table.table td:nth-child(7):not([colspan])::before { content: "Duration"; }
    .wrapper.pg-front-getMypujalist table.table td:nth-child(8):not([colspan])::before { content: "Action"; }
    .wrapper.pg-front-myOrders table.table td:nth-child(1):not([colspan])::before { content: "Invoice"; }
    .wrapper.pg-front-myOrders table.table td:nth-child(2):not([colspan])::before { content: "Product"; }
    .wrapper.pg-front-myOrders table.table td:nth-child(3):not([colspan])::before { content: "Image"; }
    .wrapper.pg-front-myOrders table.table td:nth-child(4):not([colspan])::before { content: "Price"; }
    .wrapper.pg-front-myOrders table.table td:nth-child(5):not([colspan])::before { content: "Total"; }
    .wrapper.pg-front-myOrders table.table td:nth-child(6):not([colspan])::before { content: "Status"; }
    .wrapper.pg-front-myOrders table.table td:nth-child(7):not([colspan])::before { content: "Date"; }
    .wrapper.pg-front-myOrders table.table td:nth-child(8):not([colspan])::before { content: "Action"; }
    .wrapper.pg-my-appointment table.table td:nth-child(2):not([colspan])::before { content: "Astrologer"; }
    .wrapper.pg-my-appointment table.table td:nth-child(3):not([colspan])::before { content: "Status"; }
    .wrapper.pg-my-appointment table.table td:nth-child(4):not([colspan])::before { content: "Call type"; }
    .wrapper.pg-my-appointment table.table td:nth-child(5):not([colspan])::before { content: "Date"; }
    .wrapper.pg-my-appointment table.table td:nth-child(6):not([colspan])::before { content: "Time"; }
    .wrapper.pg-my-appointment table.table td:nth-child(7):not([colspan])::before { content: "Call status"; }
    .wrapper.pg-my-appointment table.table td:nth-child(8):not([colspan])::before { content: "Action"; }
    .wrapper.pg-my-appointment table.table td:first-child:not([colspan]) { display: none !important; }
    .wrapper.pg-my-appointment table.table td img { display: block; width: 72px !important; height: 72px !important; object-fit: cover; border-radius: 50% !important; margin-bottom: .35rem; }
    .wrapper.pg-front-myOrders table.table td img { width: 72px; height: 72px; object-fit: cover; }
    .wrapper table.table td[colspan] { grid-column: 1 / -1; text-align: center !important; }
    .wrapper.pg-my-appointment .td-shell__main .text-center.mb-3 { text-align: left !important; }

    /* nothing to list yet */
    .wrapper:is(.pg-front-getMyChat, .pg-front-getMyAiChat, .pg-front-getMyCall, .pg-front-getMyReport, .pg-front-myOrders, .pg-front-getMypujalist) table.table:not(:has(tbody td))::after { content: "Nothing here yet. Your history will appear on this page."; display: block; padding: 3rem 1.25rem; text-align: center; color: #6b6480; border: 1px dashed #d5cedd; border-radius: 16px; }

    /* wallet: balance band and pill tabs */
    .wrapper.pg-front-getMyWallet .inpage > .d-flex.border-bottom { background: #1d1533; border: 0 !important; border-radius: 18px; padding: 1.5rem !important; margin-bottom: 1rem; gap: 1rem; flex-wrap: wrap; }
    .wrapper.pg-front-getMyWallet #wallbalance, .wrapper.pg-front-getMyWallet #wallbalance + * { color: #f4b740 !important; }
    .wrapper.pg-front-getMyWallet #wallbalance { font-size: 2rem; font-weight: 700; }
    .wrapper.pg-front-getMyWallet .inpage > .d-flex.border-bottom span.colorblack { color: #c9c3dc !important; font-size: .9rem; }
    .wrapper.pg-front-getMyWallet .inpage > .d-flex.border-bottom img[alt="Wallet"] { display: none; }
    .wrapper.pg-front-getMyWallet .nav-tabs { border: 0; gap: .5rem; }
    .wrapper.pg-front-getMyWallet .nav-tabs > a { border: 1px solid #e6e0ea !important; border-radius: 30px; padding: .5rem 1.1rem !important; }
    .wrapper.pg-front-getMyWallet .nav-tabs > a.borderbrown { background: #1d1533; border-color: #1d1533 !important; color: #fff !important; }

    /* following and blocked: portrait cards */
    .wrapper:is(.pg-front-getMyFollowing, .pg-front-getblockAstrologer) .td-shell__main .container { max-width: none; padding: 0; }
    .wrapper:is(.pg-front-getMyFollowing, .pg-front-getblockAstrologer) .td-shell__main h1 { display: none; }
    .wrapper.pg-front-getMyFollowing #expert-list { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1rem; padding: 0 !important; }
    .wrapper.pg-front-getMyFollowing #expert-list > * { width: auto !important; max-width: none; margin: 0 !important; }
    .wrapper.pg-front-getblockAstrologer .td-shell__main .text-center.mt-5 { margin-top: 0 !important; padding: 3rem 1.25rem; border: 1px dashed #d5cedd; border-radius: 16px; }
    .wrapper.pg-front-getblockAstrologer .td-shell__main .text-center.mt-5 h3 { font-size: 1rem; color: #6b6480 !important; text-align: center !important; margin: 0; }

    @media (max-width: 575px) {
        .wrapper:is(.pg-front-getMyChat, .pg-front-getMyAiChat, .pg-front-getMyCall, .pg-front-getMyReport) table.table > tbody > tr { grid-template-columns: minmax(0, 1fr) auto; }
        .wrapper:is(.pg-front-getMyChat, .pg-front-getMyAiChat, .pg-front-getMyCall, .pg-front-getMyReport) table.table > tbody > tr > td:first-child { grid-column: 1 / -1; }
        .wrapper:is(.pg-front-getMypujalist, .pg-front-myOrders, .pg-my-appointment) table.table > tbody > tr { grid-template-columns: 1fr 1fr; }
        .wrapper.pg-front-getMyFollowing #expert-list { grid-template-columns: minmax(0, 1fr); }
    }
    .wrapper.pg-front-getMyFollowing #expert-list .psychic-card { height: auto !important; min-height: 0; overflow: visible !important; padding: 1rem; }
    .wrapper.pg-front-getMyFollowing #expert-list .psyich-img img { width: 96px !important; height: 96px !important; object-fit: cover; border-radius: 50% !important; }
    .wrapper.pg-front-getMyFollowing #expert-list .psychic-presence { text-align: center; }
    .wrapper.pg-front-getMyFollowing #expert-list .status-badge-txt { position: static !important; transform: none; }
    /* real menu markup: icons are not all wrapped alike */
    .header .user-options:has(.namedisplay) .dropdown-item i { display: grid; place-items: center; width: 34px; height: 34px; border-radius: 10px; background: #f6eef8; color: #c4103f; }
    .header .user-options:has(.namedisplay) .dropdown-item i::before { width: 17px !important; height: 17px !important; }
    .header .user-options:has(.namedisplay) .dropdown-item span:has(> i) { margin: 0 !important; }
    .header .user-options li:has(a[href$="my-wallet"]) .dropdown-item > span:first-child { display: flex; align-items: center; gap: .75rem; }
    .header .user-options li:has(> div > #logout) { grid-column: 1 / -1; }
    .header .user-options li #logout { flex-direction: row; align-items: center; justify-content: center; background: #f6f3f8; }

    /* no underline bar on any tab */
    .wrapper :is(.nav-tabs, .nav-pills) a::after, .wrapper :is(.nav-tabs, .nav-pills) a::before, .wrapper a.borderbrown::after, .wrapper a.borderbrown::before, .wrapper a[data-toggle="tab"]::after, .wrapper a[data-toggle="pill"]::after, .wrapper a[data-toggle="tab"]::before { display: none !important; }
    .wrapper a.borderbrown { border-bottom-color: transparent !important; }

    /* titled tables: the frame goes round the table only, never the title */
    .wrapper .table-responsive:has(> .table-container), .wrapper .table-responsive:has(> #historydate) { border: 0 !important; box-shadow: none !important; background: transparent !important; border-radius: 0 !important; overflow: visible !important; }
    .wrapper #historydate { margin: 0; padding: 0 !important; }
    .wrapper #historydate > div { padding: 0; }
    .wrapper #historydate h3 { padding: .75rem 0 !important; margin: 0; }

    /* wallet: the active tab already names the table */
    .wrapper.pg-front-getMyWallet #historydate { display: none; }
    .wrapper.pg-front-getMyWallet .table-container { border: 1px solid #e6e0ea; border-radius: 14px; box-shadow: 0 8px 24px rgba(34,26,58,.06); overflow: auto; max-height: 70vh; background: #fff; }
    .wrapper.pg-front-getMyWallet .table-container thead th { position: sticky; top: 0; z-index: 1; }
    .wrapper.pg-front-getMyWallet table.table td:empty::after { content: "\2014"; color: #aaa4bb; }

    /* ===== remaining old pages ===== */
    /* pink panels and frames */
    .wrapper :is(.bg-pink, .bg-pink-light, .bg-astrologer-pink-light):not(span):not(a):not(button):not(.review-profile-pic) { background: #f6f3f8 !important; }
    .wrapper :is(.bg-pink.color-red, .bg-pink .color-red):not(span) { color: #1d1533 !important; }
    .wrapper .shadow-pink { box-shadow: none !important; border: 1px solid #e6e0ea; border-radius: 16px; overflow: hidden; }
    .wrapper .border-pink { border-color: #e6e0ea !important; }
    .wrapper table.table.border-pink :is(thead tr, thead th, tr:first-child th) { background: #1d1533 !important; color: #fff !important; }
    .wrapper table.table.border-pink td:before { content: none; }

    /* wallet recharge */
    .wrapper.pg-front-walletRecharge .pprice { border: 1px solid #e6e0ea !important; border-radius: 16px !important; overflow: hidden; background: #fff !important; box-shadow: none !important; }
    .wrapper.pg-front-walletRecharge .pprice .add-plan { border: 0 !important; background: transparent !important; color: #1d1533 !important; font-size: 1.25rem; font-weight: 700; }
    .wrapper.pg-front-walletRecharge .pprice:hover { border-color: #1d1533 !important; }
    .wrapper.pg-front-walletRecharge .pdiscount, .wrapper.pg-front-walletRecharge .pdiscount span { position: static !important; transform: none !important; display: block; width: auto !important; background: #f6f3f8 !important; color: #c4103f !important; box-shadow: none !important; text-align: center; font-weight: 600; }
    .wrapper.pg-front-walletRecharge .pdiscount::before, .wrapper.pg-front-walletRecharge .pdiscount::after { display: none !important; }
    .wrapper.pg-front-walletRecharge .payment-icons-section { border: 1px dashed #d5cedd; border-radius: 16px; background: transparent !important; padding-block: 1.25rem !important; }
    .wrapper.pg-front-walletRecharge .payment-icons-section h2 { font-size: 1.05rem !important; }

    /* puja category and packages */
    .wrapper .puja-footer a.read { background: #c4103f !important; border: 0 !important; border-radius: 30px !important; color: #fff !important; }
    .wrapper .puja-footer a.read :is(span, i) { color: #fff !important; }

    /* duration chips in the chat and call pop-ups */
    .wrapper .btn-group-toggle .btn-info { background: #fff !important; border: 1px solid #d5cedd !important; border-radius: 30px !important; color: #1d1533 !important; }
    .wrapper .btn-group-toggle .btn-info.active { background: #1d1533 !important; border-color: #1d1533 !important; color: #fff !important; }

    /* astrologer profile: gifts, availability, reviews */
    .wrapper.pg-front-astrologerDetails .schedule-progressbar { border: 1px solid #e6e0ea; border-radius: 16px; background: #fff !important; overflow-x: auto; }
    .wrapper.pg-front-astrologerDetails .send-gift { background: #c4103f !important; border: 0 !important; border-radius: 30px !important; color: #fff !important; }
    .wrapper.pg-front-astrologerDetails .profile-desc .bg-white.div_Shadow { box-shadow: none !important; }

    /* chat history */
    .wrapper.pg-front-getChatHistory .chat-review img { width: 64px !important; height: 64px !important; object-fit: cover; border-radius: 50% !important; }
    .wrapper.pg-front-getChatHistory .card { border: 1px solid #e6e0ea; border-radius: 18px; overflow: hidden; box-shadow: none; }
    .wrapper.pg-front-getChatHistory .chat-messages:empty::after { content: "No messages to show for this chat."; margin: auto; color: #6b6480; }

    /* recommended puja, same frame as the other history pages */
    .wrapper.pg-front-myAstrologerPuja .td-shell__main .container { max-width: none; padding-inline: 0; }
    .wrapper.pg-front-myAstrologerPuja .inpage { border: 0 !important; background: transparent !important; padding: 0 !important; margin: 0 !important; box-shadow: none !important; }
    .wrapper.pg-front-myAstrologerPuja .inpage h1 { display: none; }

    /* ===== astrologer profile ===== */
    .wrapper.pg-front-astrologerDetails .profile-desc .bg-white.div_Shadow { background: #fff; border: 1px solid #e6e0ea; border-radius: 18px; padding: .75rem 1.5rem 1.5rem !important; }
    .wrapper.pg-front-astrologerDetails .psychic-specialization ul { display: flex; flex-wrap: wrap; gap: .5rem; list-style: none; padding: 0; margin: 0; }
    .wrapper.pg-front-astrologerDetails .psychic-specialization li { background: #f6f3f8; border-radius: 30px; padding: .35rem .9rem; margin: 0; }
    .wrapper.pg-front-astrologerDetails .profile-desc .rounded.border { border: 0 !important; border-top: 1px solid #e6e0ea !important; border-radius: 0 !important; padding-top: 1rem; }
    .wrapper.pg-front-astrologerDetails .profile-desc .rounded.border > .bg-pink-light { background: transparent !important; padding: 0 !important; }
    .wrapper.pg-front-astrologerDetails .loadGiftItems { display: grid !important; grid-template-columns: repeat(auto-fill, minmax(104px, 1fr)); gap: .75rem; height: auto !important; overflow: visible; padding: 1rem 0 !important; }
    .wrapper.pg-front-astrologerDetails .loadGiftItems a.loadGiftItem { width: auto !important; height: auto !important; margin: 0; padding: .85rem .4rem; border: 1px solid #e6e0ea; border-radius: 14px; box-shadow: none; }
    .wrapper.pg-front-astrologerDetails .loadGiftItems a.loadGiftItem:hover { border-color: #1d1533; }
    .wrapper.pg-front-astrologerDetails .loadGiftItems a.loadGiftItem.active { border: 2px solid #c4103f !important; background: #fdf1f4 !important; }
    .wrapper.pg-front-astrologerDetails .loadGiftItems img { width: 44px !important; height: 44px !important; object-fit: contain; }
    .wrapper.pg-front-astrologerDetails .loadGiftItems .gift-name { padding: .4rem 0 0 !important; font-size: .85rem; }
    .wrapper.pg-front-astrologerDetails .loadGiftItems span { color: #6b6480; font-size: .85rem; }
    .wrapper.pg-front-astrologerDetails #giftForm .send-gift { min-width: 160px; }

    .wrapper.pg-front-astrologerDetails .schedule-progressbar { display: grid !important; grid-template-columns: repeat(7, minmax(84px, 1fr)); gap: .5rem; border: 0 !important; background: transparent !important; padding: 0 !important; }
    .wrapper.pg-front-astrologerDetails .schedule-progressbar > li { border: 1px solid #e6e0ea; border-radius: 14px; padding: .75rem .35rem; text-align: center; min-width: 0; }
    .wrapper.pg-front-astrologerDetails .schedule-progressbar > li div.schedule-range::before, .wrapper.pg-front-astrologerDetails .schedule-progressbar > li div.schedule-range::after { display: none !important; }
    .wrapper.pg-front-astrologerDetails .schedule-progressbar > li .schedule-range { padding: 0 !important; }
    .wrapper.pg-front-astrologerDetails .schedule-progressbar > li .schedule-range p { text-align: center !important; margin: 0 !important; font-size: .85rem !important; }
    .wrapper.pg-front-astrologerDetails .schedule-progressbar > li .schedule-range p + p { color: #8a839e !important; font-size: .72rem !important; font-weight: 500; }
    .wrapper.pg-front-astrologerDetails .schedule-progressbar > li ul { list-style: none; padding: 0; margin: .5rem 0 0; }
    .wrapper.pg-front-astrologerDetails .schedule-progressbar > li ul li { border: 0 !important; background: #f6f3f8; border-radius: 8px; margin: .3rem 0 0; padding: .25rem; font-size: .75rem; width: auto !important; }

    .wrapper.pg-front-astrologerDetails .reviewrapper { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: .75rem; margin: 0; }
    .wrapper.pg-front-astrologerDetails .reviewrapper .reviewslist { max-width: none; padding: 1rem 1.25rem !important; border: 1px solid #e6e0ea; border-radius: 16px; background: #fff; }
    .wrapper.pg-front-astrologerDetails .reviewrapper .reviewslist > .border-bottom { border: 0 !important; }
    @media (max-width: 767px) { .wrapper.pg-front-astrologerDetails .schedule-progressbar { grid-template-columns: repeat(7, 92px); } }

    .wrapper.pg-front-astrologerDetails .profile-desc ul.schedule-progressbar#scheduleContainer { background: transparent !important; border: 0 !important; }
    .wrapper.pg-front-astrologerDetails .expert-profile-page-new { background: #fff !important; border: 1px solid #e6e0ea; border-radius: 18px; }
    .wrapper.pg-front-astrologerDetails .expert-profile-page-new .d-md-flex p.font-24 + div { width: 100%; }
    .wrapper.pg-front-astrologerDetails .expert-profile-page-new .d-md-flex div:has(> p.font-24) { flex-direction: column; gap: .6rem; }
    .wrapper.pg-front-astrologerDetails #unfollowfollowastro, .wrapper.pg-front-astrologerDetails .expert-profile-page-new form.ml-5 { margin: 0 !important; }
    .wrapper.pg-front-astrologerDetails .expert-profile-page-new .buttonshowmoreprofile { width: auto !important; border: 1px solid #d5cedd !important; border-radius: 30px !important; font-size: .9rem; padding: .35rem 1.4rem; }
    .wrapper.pg-front-astrologerDetails .expert-profile-page-new .dropdown { position: absolute; top: .9rem; right: .9rem; }

    @media (min-width: 992px) {
        .wrapper.pg-front-astrologerDetails > .expert-profile-page-new { grid-row: 2 / span 2; }
        .wrapper.pg-front-astrologerDetails > .container:has(.reviewrapper) { grid-column: 3; width: 100%; max-width: none; padding: 0 0 2rem !important; margin-top: -2rem; }
    }
    .wrapper.pg-front-astrologerDetails .review-profile-pic img, .wrapper.pg-front-astrologerDetails img.review-profile-pic { object-fit: cover; font-size: 0; background: #e6e0ea; }

    /* ===== puja categories and packages: even card grid ===== */
    .wrapper:is(.pg-front-pujaCategory, .pg-front-pujaList) .pujalist-show { display: grid !important; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1.25rem; align-items: stretch; }
    .wrapper:is(.pg-front-pujaCategory, .pg-front-pujaList) .pujalist-show > .scard { display: flex !important; flex-direction: column; width: auto !important; max-width: none; height: auto !important; margin: 0 !important; padding: 0 0 1rem !important; border: 1px solid #e6e0ea; border-radius: 18px; overflow: hidden; background: #fff; box-shadow: none; }
    .wrapper:is(.pg-front-pujaCategory, .pg-front-pujaList) .pujalist-show > .scard > img { width: 100% !important; height: auto !important; aspect-ratio: 4 / 3; object-fit: cover; border-radius: 0 !important; margin: 0; }
    .wrapper:is(.pg-front-pujaCategory, .pg-front-pujaList) .pujalist-show > .scard > :not(img):not(.puja-footer) { margin-inline: 1rem; width: auto; }
    .wrapper:is(.pg-front-pujaCategory, .pg-front-pujaList) .pujalist-show > .scard .descrb { text-align: left; }
    .wrapper:is(.pg-front-pujaCategory, .pg-front-pujaList) .pujalist-show > .scard h3 { font-size: 1.1rem; }
    .wrapper.pg-front-pujaCategory .pujalist-show > .scard > div:has(> hr), .wrapper.pg-front-pujaCategory .pujalist-show > .scard > .text-center { display: none; }
    .wrapper:is(.pg-front-pujaCategory, .pg-front-pujaList) .pujalist-show > .scard .puja-footer { margin: auto 1rem 0; padding-top: .75rem; }
    .wrapper:is(.pg-front-pujaCategory, .pg-front-pujaList) .pujalist-show > .mt-8 { grid-column: 1 / -1; }

    /* ===== add money ===== */
    .wrapper.pg-front-walletRecharge #dashaspeaksplanpoup .modal-content { border: 0; box-shadow: none; background: transparent; }
    .wrapper.pg-front-walletRecharge #dashaspeaksplanpoup .modal-body { padding: 0; }
    .wrapper.pg-front-walletRecharge #planTitle { display: none; }
    .wrapper.pg-front-walletRecharge .normal-offer-ribbon-outer { background: #1d1533 !important; border-radius: 16px; padding: 1.1rem 1rem !important; color: #c9c3dc !important; }
    .wrapper.pg-front-walletRecharge .normal-offer-ribbon-outer .gWalletbalance { color: #f4b740 !important; font-size: 1.4rem; margin-left: .35rem; }
    .wrapper.pg-front-walletRecharge #plan-item { display: grid !important; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: .75rem; }
    .wrapper.pg-front-walletRecharge #plan-item .pprice { display: flex; flex-direction: column; width: auto !important; max-width: none; height: auto !important; margin: 0 !important; padding: 0 !important; }
    .wrapper.pg-front-walletRecharge #plan-item .pprice .add-plan { order: 1; padding: 1rem .5rem .6rem; }
    .wrapper.pg-front-walletRecharge #plan-item .pprice .pdiscount { order: 2; position: static !important; width: 100% !important; height: auto !important; top: auto; left: auto; font-size: .8rem; }
    .wrapper.pg-front-walletRecharge #plan-item .pprice .pdiscount span { font-size: .8rem; padding: .3rem; line-height: 1.4; }
    .wrapper.pg-front-walletRecharge #dashaspeaksplanpoup hr { display: none; }
    .wrapper.pg-front-walletRecharge #dashaspeaksplanpoup .row > .col-lg-6 { flex: 0 0 100%; max-width: 100%; margin-top: 1.25rem; }
    .wrapper.pg-front-walletRecharge .tdastrology-astro-plan-calc { border: 1px solid #e6e0ea; border-radius: 16px; box-shadow: none !important; padding: 1.25rem; margin: 0; }

    .wrapper:is(.pg-front-pujaCategory, .pg-front-pujaList) .pujalist-show > .scard > * { position: static !important; transform: none !important; opacity: 1 !important; visibility: visible !important; inset: auto !important; }
    .wrapper:is(.pg-front-pujaCategory, .pg-front-pujaList) .pujalist-show > .scard > img { flex: 0 0 auto; }
    .wrapper:is(.pg-front-pujaCategory, .pg-front-pujaList) .pujalist-show > .scard :is(.descrb, .descrb h3, .scard span, small) { color: #1d1533; }
    .wrapper:is(.pg-front-pujaCategory, .pg-front-pujaList) .pujalist-show > .scard::before, .wrapper:is(.pg-front-pujaCategory, .pg-front-pujaList) .pujalist-show > .scard::after { display: none !important; }
    .wrapper.pg-front-walletRecharge #dashaspeaksplanpoup p.bg-pink.normal-offer-ribbon-outer { background: #1d1533 !important; color: #c9c3dc !important; }
    .wrapper.pg-front-walletRecharge #dashaspeaksplanpoup div.bg-pink { background: transparent !important; }
    .wrapper.pg-front-walletRecharge .payment-icons-section .container { padding-inline: 1rem; }

    /* ===== kundali matching ===== */
    .wrapper.pg-front-kundaliMatch .cat-pages .col-sm-12 > .row > div.col-12.mb-4:first-child { columns: auto; }
    .wrapper.pg-front-kundaliMatch .col-12 > p.text-center, .wrapper.pg-front-kundaliMatch .col-12 p.pt-3.text-center, .wrapper.pg-front-kundaliMatch .col-12 > div > p.text-center, .wrapper.pg-front-kundaliMatch h2.text-center, .wrapper.pg-front-kundaliMatch h2.heading.text-center { text-align: left !important; }
    .wrapper.pg-front-kundaliMatch .show-shadow-rounded-main form .show-shadow-rounded { border: 1px solid #e6e0ea; border-radius: 14px; box-shadow: none !important; flex: 0 0 calc(50% - .5rem); max-width: calc(50% - .5rem); margin: .75rem 0 0; }
    .wrapper.pg-front-kundaliMatch .show-shadow-rounded-main form > .row { margin: 0; justify-content: space-between; }
    .wrapper.pg-front-kundaliMatch .astrology-services .mb-3 .col-12 { padding-inline: 0; }
    .wrapper.pg-front-kundaliMatch .astrology-services .looks-1 { width: 100%; max-width: none; border-radius: 18px; justify-content: space-between; }
    @media (max-width: 767px) { .wrapper.pg-front-kundaliMatch .show-shadow-rounded-main form .show-shadow-rounded { flex-basis: 100%; max-width: 100%; } }

    /* form: titled panels, one button under both */
    .wrapper.pg-front-kundaliMatch .show-shadow-rounded-main { box-shadow: none !important; }
    .wrapper.pg-front-kundaliMatch .show-shadow-rounded-main > h3 { display: none !important; }
    .wrapper.pg-front-kundaliMatch #kundalimatchForm { position: relative; padding: .5rem 1.25rem 5rem !important; font-size: .9rem !important; }
    .wrapper.pg-front-kundaliMatch #kundalimatchForm > .row, .wrapper.pg-front-kundaliMatch #kundalimatchForm .show-shadow-rounded, .wrapper.pg-front-kundaliMatch #kundalimatchForm .show-shadow-rounded .row { position: static !important; }
    .wrapper.pg-front-kundaliMatch #kundalimatchForm .show-shadow-rounded { padding-inline: 1.25rem; }
    .wrapper.pg-front-kundaliMatch #kundalimatchForm .col-12:has(> div > #showKundalimatchbtn) { position: absolute; left: 0; right: 0; bottom: .75rem; text-align: center !important; padding-top: 0 !important; }
    .wrapper.pg-front-kundaliMatch #showKundalimatchbtn, .wrapper.pg-front-kundaliMatch #kundalimatchloaderbtn { min-width: 240px; }
    @media (min-width: 768px) {
        .wrapper.pg-front-kundaliMatch #kundalimatchForm .show-shadow-rounded::before { display: block; font-size: 1.15rem; font-weight: 700; color: #1d1533; margin-bottom: 1rem; padding-bottom: .75rem; border-bottom: 1px solid #e6e0ea; }
        .wrapper.pg-front-kundaliMatch #kundalimatchForm .col-md-6:nth-of-type(2)::before { content: "Boy's details"; }
        .wrapper.pg-front-kundaliMatch #kundalimatchForm .col-md-6:nth-of-type(4)::before { content: "Girl's details"; }
    }

    /* article: comfortable reading width */
    .wrapper.pg-front-kundaliMatch .cat-pages ~ .cat-pages > .container, .wrapper.pg-front-kundaliMatch .astrology-services > .container, .wrapper.pg-front-kundaliMatch .cat-pages .col-12.mb-4:first-child, .wrapper.pg-front-kundaliMatch .cat-pages .col-12.mb-4 ~ .col-12.mb-4 { max-width: 860px !important; margin-inline: auto !important; }
    .wrapper.pg-front-kundaliMatch .cat-pages .col-sm-12 > .row > div.col-12.mb-4:first-child { border-top: 1px solid #e6e0ea; margin-inline: auto !important; }
    .wrapper.pg-front-kundaliMatch :is(.cat-pages, .astrology-services) h2 { font-size: 1.45rem !important; line-height: 1.3; margin: 1.5rem 0 .75rem !important; }
    .wrapper.pg-front-kundaliMatch :is(.cat-pages, .astrology-services) :is(p, li) { font-size: 1rem; line-height: 1.75; color: #4a4460; }

    /* how it works: numbered steps as a list of cards */
    .wrapper.pg-front-kundaliMatch .astrology-services p:has(> b) { border: 1px solid #e6e0ea; border-left: 4px solid #c4103f; border-radius: 12px; padding: .8rem 1.1rem; margin-bottom: .6rem; }
    .wrapper.pg-front-kundaliMatch .astrology-services p > b { color: #1d1533; margin-right: .25rem; }
    /* benefits and reasons: ticked list */
    .wrapper.pg-front-kundaliMatch .astrology-services ul { list-style: none; padding: 0; }
    .wrapper.pg-front-kundaliMatch .astrology-services ul li { position: relative; padding: .6rem 0 .6rem 2rem; border-bottom: 1px solid #efeaf3; }
    .wrapper.pg-front-kundaliMatch .astrology-services ul li::before { content: "\2713"; position: absolute; left: .25rem; color: #c4103f; font-weight: 700; }
    .wrapper.pg-front-kundaliMatch .astrology-services .looks-1 { margin-block: 1rem; }
</style>
