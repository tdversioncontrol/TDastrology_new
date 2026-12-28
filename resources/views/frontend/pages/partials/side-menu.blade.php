{{-- Links between the account pages, or between the company pages. --}}
@php
    $pro = ucfirst($professionTitle);
    $route = \Illuminate\Support\Facades\Route::currentRouteName();
    $company = ['front.aboutus' => 'About us', 'front.contact' => 'Contact us', 'front.privacyPolicy' => 'Privacy policy', 'front.termscondition' => 'Terms and conditions', 'front.refundPolicy' => 'Refund policy', 'front.astrologerPrivacyPolicy' => $pro . ' privacy policy', 'front.astrologerTermsCondition' => $pro . ' terms'];
    $account = ['front.getMyAccount' => 'My account', 'front.getMyWallet' => 'Wallet', 'front.getMyChat' => 'My chats', 'front.getMyAiChat' => 'My AI chats', 'front.getMyCall' => 'My calls', 'front.getMyReport' => 'My reports', 'front.myOrders' => 'My orders', 'front.getMypujalist' => 'My puja', 'my-appointment' => 'My appointments', 'front.getMyFollowing' => 'Following', 'front.getblockAstrologer' => 'Blocked ' . $pro . 's'];
    $menu = isset($company[$route]) ? $company : $account;
@endphp
<nav class="td-side" aria-label="Section menu">
    <ul>
        @foreach ($menu as $name => $label)
            @if (\Illuminate\Support\Facades\Route::has($name))
                <li><a href="{{ route($name) }}" @if ($name === $route) aria-current="page" @endif>{{ $label }}</a></li>
            @endif
        @endforeach
    </ul>
</nav>
