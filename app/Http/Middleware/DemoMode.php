<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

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
        'web-faq-list', 'getAppdesign', 'getTrainingVideo',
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

        $path = trim($request->path(), '/');
        $name = optional($request->route())->getName();
        $isGet = $request->isMethod('GET') || $request->isMethod('HEAD');

        if ($request->is('api/*')) {
            // These endpoints support existing-account login and the homepage's read-only intake lookup.
            $allowed = $request->isMethod('POST') && in_array($path, [
                'api/loginAppUser', 'api/loginAppAstrologer', 'api/logout',
                'api/chatRequest/getIntakeForm',
            ], true);
        } elseif ($request->is('admin') || $request->is('admin/*')) {
            $allowed = ($isGet && in_array($name, self::ADMIN_GET, true))
                || ($request->isMethod('POST') && in_array($path, ['admin/login', 'admin/loginApi', 'admin/customers'], true));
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
