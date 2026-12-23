{{-- Isi <head> bersama untuk seluruh halaman (aplikasi, publik, dan galat). --}}
@props(['title', 'js' => true])

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<meta name="theme-color" content="#ffffff">
<title>{{ $title }}</title>
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
<link rel="apple-touch-icon" href="{{ asset('images/logo-180.png') }}">
@vite($js ? ['resources/css/app.css', 'resources/js/app.js'] : ['resources/css/app.css'])
