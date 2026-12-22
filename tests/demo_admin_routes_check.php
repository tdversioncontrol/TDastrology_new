<?php
require __DIR__.'/../vendor/autoload.php';
$app=require __DIR__.'/../bootstrap/app.php'; $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
config(['app.demo_mode'=>true]); $guard=new App\Http\Middleware\DemoMode(); $next=fn()=>new Response('allowed');
$exceptions=['login','loginApi','customers','horoscopeFeedback','products','dailyHoroscope','getDailyHoroscope','horoscope','yearlyhoroscope','astrologers','pending-requests','withdrawalRequests','walletHistory','rechargeAmount','teamRole','team-list','callHistory','chatHistory','earning-report','orderrequest','orders','customerProfile','dailyHoroscopeInsight','blockAstrologer','kundaliearning','reportrequest','astrologer-puja-list'];
$checked=0;
foreach($app['router']->getRoutes() as $route) {
 if(!str_starts_with($route->uri(),'admin/')) continue;
 foreach($route->methods() as $method) {
  if(!in_array($method,['POST','PUT','PATCH','DELETE'],true) || in_array($route->getName(),$exceptions,true)) continue;
  $uri='/'.preg_replace('/\{[^}]+\}/','1',$route->uri()); $request=Request::create($uri,$method); $request->setRouteResolver(fn()=>$route);
  if($guard->handle($request,$next)->getStatusCode()!==403) throw new RuntimeException("Write route allowed: $method $uri");
  $checked++;
 }
}
foreach(['/admin/CallChatDelete','/admin/generate-daily-horscope','/admin/send-user-notifications','/admin/admin/tds-gst/status/1/approve'] as $uri) {
 $request=Request::create($uri,'POST'); $route=$app['router']->getRoutes()->match($request); $request->setRouteResolver(fn()=>$route);
 if($guard->handle($request,$next)->getStatusCode()!==403) throw new RuntimeException("Action allowed: $uri");
}
echo "$checked admin write routes and 4 POST actions blocked.\n";
