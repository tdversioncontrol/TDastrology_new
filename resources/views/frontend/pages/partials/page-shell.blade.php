{{-- Shared title band, plus a side menu for account and policy pages. Layout only. --}}
@php
    $pro = ucfirst($professionTitle);
    $route = \Illuminate\Support\Facades\Route::currentRouteName();
    $account = [
        'front.getMyAccount' => 'My account', 'front.getMyWallet' => 'Wallet', 'front.getMyChat' => 'My chats',
        'front.getMyAiChat' => 'My AI chats', 'front.getMyCall' => 'My calls', 'front.getMyReport' => 'My reports',
        'front.myOrders' => 'My orders', 'front.getMypujalist' => 'My puja', 'my-appointment' => 'My appointments',
        'front.getMyFollowing' => 'Following', 'front.getblockAstrologer' => 'Blocked ' . $pro . 's',
    ];
    $company = [
        'front.aboutus' => 'About us', 'front.contact' => 'Contact us', 'front.privacyPolicy' => 'Privacy policy',
        'front.termscondition' => 'Terms and conditions', 'front.refundPolicy' => 'Refund policy',
        'front.astrologerPrivacyPolicy' => $pro . ' privacy policy', 'front.astrologerTermsCondition' => $pro . ' terms',
    ];
    $titles = array_merge($account, $company, [
        'front.chatList' => ['Chat with ' . $pro, 'Pick an ' . $pro . ' and start a chat.'],
        'front.talkList' => ['Talk to ' . $pro, 'Pick an ' . $pro . ' and start a call.'],
        'front.reportList' => ['Get a detailed report', 'Choose who should prepare your report.'],
        'front.pujaAstrologerList' => ['Choose your ' . $pro, 'Select who will perform the puja.'],
        'front.getkundali' => ['Janam Kundali', 'Enter your birth details to create your chart.'],
        'front.kundaliMatch' => ['Kundali matching', 'Compare two birth charts for marriage.'],
        'front.getPanchang' => ["Today's Panchang", 'Tithi, nakshatra, yoga and timings for the day.'],
        'front.horoScope' => ['Horoscope', 'Choose your sign to read today’s forecast.'],
        'front.dailyHoroscope' => ['Daily horoscope', 'Switch signs to compare forecasts.'],
        'front.getproducts' => ['Shop', 'Gemstones, rudraksha and idols.'],
        'front.getBlog' => ['Blog', 'Articles on astrology, rituals and remedies.'],
        'front.pujaCategory' => ['Puja', 'Choose a category to see the pujas offered.'],
        'front.pujaList' => ['Puja packages', 'Choose a puja to see its details.'],
        'front.getLiveAstro' => ['Live ' . $pro . 's', 'Join a session that is on now.'],
        'front.walletRecharge' => 'Add money to wallet',
        'front.myAstrologerPuja' => 'Recommended puja',
    ]);
    $head = $titles[$route] ?? null;
    $menu = isset($account[$route]) || $route === 'front.walletRecharge' || $route === 'front.myAstrologerPuja' ? $account
        : (isset($company[$route]) ? $company : null);
@endphp
@if ($head)
    <header class="td-pagehead">
        <div class="container">
            <nav aria-label="Breadcrumb"><a href="{{ route('front.home') }}">Home</a> <span aria-hidden="true">/</span> {{ is_array($head) ? $head[0] : $head }}</nav>
            <h1>{{ is_array($head) ? $head[0] : $head }}</h1>
            @if (is_array($head))
                <p>{{ $head[1] }}</p>
            @endif
        </div>
    </header>
@endif
