<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Confirm Email Change</title>
</head>
<body>
  <p>Salut {{ $user->name }},</p>
  <p>Ai solicitat schimbarea adresei de e-mail pentru contul tău. Pentru a confirma, dă click pe linkul de mai jos:</p>
  <p><a href="{{ $url }}">Confirmă schimbarea adresei de e-mail</a></p>
  <p>Dacă nu ai cerut această schimbare, ignoră acest e-mail.</p>
  <p>Mulțumim,<br/>Echipa Sneakers</p>
</body>
</html>
