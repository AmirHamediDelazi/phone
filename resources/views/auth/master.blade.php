<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>پنل مدیریت |  @section('title') پیشخوان @show</title>
    @vite(['resources/css/app.css','resources/js/app.js'])

    {{-- Site Icon --}}
    <link rel="icon" type="text/css" href="{{Vite::asset('resources/img/dragon.png')}}">
</head>
<body>
<canvas class="background"></canvas>

@yield('main')

<script src="{{ asset('js/jquery-3.6.1.min.js') }}"></script>

<script src="{{ asset('js/adminlte.min.js') }}"></script>

<script src="{{ asset('js/bootstrap.min.js') }}"></script>

<script src="{{ asset('js/particles.js') }}"></script>

<script>
    window.onload = function () {
        Particles.init
        ({
            selector: '.background',
            color: '#00ffff',
            maxParticles: 200,
            connectParticles: true,
        });
    };
</script>
</body>
</html>
