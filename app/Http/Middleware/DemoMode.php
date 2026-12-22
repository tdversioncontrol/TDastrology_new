<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** A deliberately restricted, read-only demonstration of selected pages. */
class DemoMode
{
    private const ADMIN_GET = [
        'loginAdmin', 'login.index', 'logout', 'dashboard', 'skills', 'gifts',
        'astrologerCategories', 'report', 'horoscopeSigns', 'astroMall',
        'coupon-list', 'notifications', 'blogs', 'adsVideos', 'tnc',
        'privacyPolicy', 'commissions', 'no.permission', 'customers', 'banners', 'puja-list',
        'add-customer', 'edit-customer', 'edit-product', 'editBlog',
        'viewCourseChapter', 'edit-CourseChapter', 'teamRole/add', 'teamRole/edit/{id}',
        'create.ai.astrologer', 'edit.ai.astrologer', 'create.ai.chat.bot', 'edit.ai.chat.bot',
        'tickets', 'astrologerTickets', 'pages', 'puja-categories-list',
        'puja-subcategories-list', 'package-list', 'puja-faq-list', 'CourseList-list',
        'course-chapter-list', 'courseOrderList', 'kundali-prices', 'referral-settings',
        'web-faq-list', 'getAppdesign', 'getTrainingVideo', 'horoscopeFeedback', 'feedback', 'contactlist',
        'contact.details', 'products', 'dailyHoroscope', 'horoscope', 'yearlyhoroscope',
        'astrologers', 'pending-requests', 'astrologer-detail', 'edit-astrologer',
        'withdrawalRequests', 'withdrawalMethods', 'walletHistory', 'rechargeAmount',
        'teamRole', 'team-list', 'callHistory', 'chatHistory', 'earning-report',
        'orderrequest', 'orders', 'customerProfile', 'dailyHoroscopeInsight',
        'blockAstrologer', 'astrologerReview', 'story-list', 'addAstrologer',
        'course-categories-list', 'setting', 'helpSupport', 'astroguruNews',
        'kundaliearning', 'reportrequest', 'astrologer-puja-list', 'puja-order-list',
    ];

    // These handlers serve list pages for both GET and POST-based filtering.
    private const ADMIN_POST_READ_ACTIONS = [
        'App\\Http\\Controllers\\Admin\\AstrologerController@getAstrologer',
        'App\\Http\\Controllers\\Admin\\AstrologerController@getAstrologerPendingRequest',
        'App\\Http\\Controllers\\Admin\\WithdrawlController@getWithDrawlRequest',
        'App\\Http\\Controllers\\Admin\\WithdrawlController@getWalletHistory',
        'App\\Http\\Controllers\\Admin\\RechargeController@getRechargeAmount',
        'App\\Http\\Controllers\\Admin\\TeamRoleController@getTeamRole',
        'App\\Http\\Controllers\\Admin\\TeamRoleController@getTeamMember',
        'App\\Http\\Controllers\\Admin\\CallHistoryReportController@getCallHistory',
        'App\\Http\\Controllers\\Admin\\ChatHistoryReportController@getChatHistory',
        'App\\Http\\Controllers\\Admin\\EarningController@getEarning',
        'App\\Http\\Controllers\\Admin\\OrderRequestController@getOrderRequest',
        'App\\Http\\Controllers\\Admin\\OrderController@getOrders',
        'App\\Http\\Controllers\\Admin\\DefaultImageController@getDefaultImage',
        'App\\Http\\Controllers\\Admin\\DailyHoroscopeInsightController@getDailyHoroscopeInsight',
        'App\\Http\\Controllers\\Admin\\BlockAstrologerController@getBlockAstrologer',
        'App\\Http\\Controllers\\Admin\\KundaliReportController@getKundaliEarnings',
        'App\\Http\\Controllers\\Admin\\ReportRequestController@getReportRequest',
        'App\\Http\\Controllers\\Admin\\PujaController@getAstrologerPuja',
    ];

    private const WEBSITE_GET = [
        'front.home', 'front.getDateTime', 'front.reportList', 'front.pujaAstrologerList',
        'front.talkList', 'front.chatList', 'front.astrologerDetails', 'front.getPanchang',
        'front.dailyHoroscope', 'front.horoScope', 'front.getBlog', 'front.getBlogDetails',
        'front.getproducts', 'front.getproductDetails', 'front.getkundali',
        'front.kundaliMatch', 'front.kundaliMatchReport', 'front.getLiveAstro',
        'front.LiveAstroDetails', 'front.getMyAccount', 'front.getMyWallet',
        'front.getMyFollowing', 'front.privacyPolicy', 'front.refundPolicy',
        'front.termscondition', 'front.aboutus', 'front.contact', 'front.getStates',
        'front.getCities', 'front.logout', 'front.astrologerlogout',
        'front.astrologerlogin', 'front.verifyOtp', 'news.show', 'pages.show',
    ];

    public function handle(Request $request, Closure $next)
    {
        if (!config('app.demo_mode')) {
            return $next($request);
        }

        // Trust only the authenticated web account configured on the server.
        $ownerId = config('app.demo_owner_user_id');
        $demoAdminId = config('app.demo_admin_user_id');
        if (($request->is('admin') || $request->is('admin/*'))
            && is_scalar($ownerId) && preg_match('/^[1-9][0-9]*$/D', (string) $ownerId)
            && Auth::guard('web')->check()
            && (string) Auth::guard('web')->id() === (string) $ownerId
            && (string) $ownerId !== (string) $demoAdminId) {
            return $next($request);
        }

        // When a demo account is explicitly configured, other signed-in admins
        // retain their normal access. Without one, keep the existing fail-closed
        // behavior for all admins except the configured owner.
        if (($request->is('admin') || $request->is('admin/*'))
            && is_scalar($demoAdminId) && preg_match('/^[1-9][0-9]*$/D', (string) $demoAdminId)
            && Auth::guard('web')->check()
            && (string) Auth::guard('web')->id() !== (string) $demoAdminId) {
            return $next($request);
        }
        $path = trim($request->path(), '/');
        $name = optional($request->route())->getName();
        $isGet = $request->isMethod('GET') || $request->isMethod('HEAD');

        if ($request->is('api/*')) {
            // These endpoints support existing-account login and the homepage's read-only intake lookup.
            $allowed = $request->isMethod('POST') && in_array($path, [
                'api/loginAppUser', 'api/loginAppAstrologer', 'api/logout',
                'api/chatRequest/getIntakeForm', 'api/getSystemFlag',
                'api/validateSession', 'api/validateSessionForAstrologer', 'api/getProfile',
                'api/checkContactNoExistForUser',
            ], true);
        } elseif ($request->is('admin') || $request->is('admin/*')) {
            $allowed = ($isGet && in_array($name, self::ADMIN_GET, true))
                || ($request->isMethod('POST') && in_array($path, ['admin/login', 'admin/loginApi', 'admin/customers', 'admin/horoscopeFeedback', 'admin/products',
                    'admin/dailyHoroscope', 'admin/horoscope', 'admin/yearlyhoroscope'], true))
                || ($request->isMethod('POST') && in_array(optional($request->route())->getActionName(), self::ADMIN_POST_READ_ACTIONS, true));
        } else {
            $allowed = ($isGet && in_array($name, self::WEBSITE_GET, true))
                || ($request->isMethod('POST') && in_array($path, ['verifyOTL', 'verifyOTLAstro'], true));
        }

        if ($allowed) {
            return $next($request);
        }

        $message = 'This is not allowed in the Demo Version.';
        if ($request->is('api/*') || $request->expectsJson() || $request->ajax()) {
            return response()->json(['error' => true, 'message' => $message, 'demo_mode' => true], 403);
        }

        if (!$isGet && $request->is('admin/*') && $request->hasSession()) {
            return redirect()->back()->with('demo_mode_error', $message);
        }

        return response($message, 403);
    }
}
