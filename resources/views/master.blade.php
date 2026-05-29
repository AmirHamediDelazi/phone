<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>پنل مدیریت | @section('title') پیشخوان @show</title>
    {{-- Tell the browser to be responsive to screen width --}}
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css','resources/js/app.js'])

    {{-- site icon --}}
    <link rel="icon" type="text/css" href="{{Vite::asset('resources/img/dragon.png')}}">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

    {{-- navbar --}}
    @include('partials.header')
    {{-- end navbar --}}

    {{-- Main Sidebar Container --}}
    @include('partials.sidebarMenu')

{{-- Content Wrapper. Contains page content --}}
    <div class="content-wrapper">
        @yield('main')
    </div>
    {{-- /.content-wrapper --}}

    {{-- footer --}}
    @include('partials.footer')
    {{-- end footer --}}

    {{-- Control Sidebar --}}
    <aside class="control-sidebar control-sidebar-dark">
        {{-- Control sidebar content goes here --}}
    </aside>
    {{-- /.control-sidebar --}}
</div>
{{-- ./wrapper --}}

<script src="{{asset('js/jquery-3.6.1.min.js')}}"></script>

<script src="{{asset('js/adminlte.min.js')}}"></script>

<script src="{{asset('js/bootstrap.min.js')}}"></script>

<script src="{{asset('js/datatables.min.js')}}"></script>

<script>
    $(document).ready(function (){
        $('.table').DataTable({
            "language":{
                "url" : "{{asset('js/language.json')}}"
            }
        })
    })
</script>

@include('sweetalert::alert')

@yield('script')
</body>
</html>
