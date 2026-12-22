<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Activate TDastrology</title>
<style>body{font:16px Arial,sans-serif;background:#f3f5f9;color:#202c3b;margin:0}.card{max-width:440px;margin:10vh auto;background:white;padding:32px;border-radius:10px;box-shadow:0 5px 25px #0002}label{display:block;margin:20px 0 8px}input{box-sizing:border-box;width:100%;padding:12px;border:1px solid #bbc4d0;border-radius:4px}button{margin-top:20px;background:#1769d2;color:white;border:0;border-radius:4px;padding:12px 20px;cursor:pointer}.error{color:#b91c1c;margin-top:12px}</style></head>
<body><main class="card"><h1>Activate TDastrology</h1><p>Enter your license key to activate this installation.</p>
@if ($errors->any())<div class="error" role="alert">{{ $errors->first() }}</div>@endif
<form method="post" action="{{ route('install.license.activate') }}">@csrf<label for="purchase_code">License key</label><input id="purchase_code" name="purchase_code" type="text" maxlength="255" required autocomplete="off"><button type="submit">Activate</button></form></main></body></html>
