<?php
require __DIR__.'/../vendor/autoload.php';
$app=require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$router=$app['router'];
$actions=[
 '/admin/admin/sendnotifictionmyusers', '/admin/generate-daily-horscope',
 '/admin/generate-weekly-horscope', '/admin/generate-yearly-horscope',
 '/admin/CallChatDelete', '/admin/send-user-notifications',
 '/admin/get-session/example-token',
 '/admin/admin/tds-gst/status/1/approve',
];
foreach($actions as $uri) {
 $post=$router->getRoutes()->match(Illuminate\Http\Request::create($uri,'POST'));
 $postAction=$post->getActionName();
 try {
  $get=$router->getRoutes()->match(Illuminate\Http\Request::create($uri,'GET'));
  if($get->getActionName()===$postAction) throw new RuntimeException("GET still reaches action: $uri");
 } catch (Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException|Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e) {}
}
$view=file_get_contents(__DIR__.'/../resources/views/pages/admin-get-tds-comm.blade.php');
if(!str_contains($view,'<form method="POST" action="{{ route(\'tds-gst.status\'')) throw new RuntimeException('Approval form missing.');
if(!str_contains($view,'@csrf')) throw new RuntimeException('CSRF token missing.');
echo count($actions)." action routes require POST; approval form includes CSRF.\n";
