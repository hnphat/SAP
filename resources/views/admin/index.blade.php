@php
    $__giaoDien = "1";
    try {
        $__cfgPath = public_path('upload/cauhinh/app.json');
        if (file_exists($__cfgPath)) {
            $__cfg = json_decode(file_get_contents($__cfgPath), true);
            if (isset($__cfg['giaoDien']) && in_array(strval($__cfg['giaoDien']), ['1', '2', '3'])) {
                $__giaoDien = strval($__cfg['giaoDien']);
            }
        }
    } catch (\Throwable $e) {
        $__giaoDien = "1";
    }
    $__themeClass = $__giaoDien === "2" ? "theme-modern" : ($__giaoDien === "3" ? "theme-spring" : "");
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        @yield('title')
    </title>
    <base href="{{asset('')}}" />
    <link rel="shortcut icon" href="images/logo/hyundai-fav.png"/>
    <link >
    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="dist/css/adminlte.min.css">
    <style>
        .notification {
            color: white;
            text-decoration: none;
            padding: 15px 26px;
            position: relative;
            display: inline-block;
            border-radius: 2px;
        }

        .notification:hover {
            background: gray;
        }

        .notification .badge {
            position: absolute;
            top: 0;
            right: -5px;
            padding: 2px 5px;
            border-radius: 50%;
            background: red;
            color: white;
        }       
        /* Bông tuyết */
        .snowflake {
            color: #fff;
            font-size: 1em;
            font-family: Arial, sans-serif;
            text-shadow: 0 0 5px #000;
        }

        .snowflake,
        .snowflake .inner {
        animation-iteration-count: infinite;
        animation-play-state: running;
        }
        @keyframes snowflakes-fall {
        0% {
            transform: translateY(0);
        }
        100% {
            transform: translateY(110vh);
        }
        }
        @keyframes snowflakes-shake {
        0%,
        100% {
            transform: translateX(0);
        }
        50% {
            transform: translateX(80px);
        }
        }
        .snowflake {
        position: fixed;
        top: -10%;
        z-index: 9999;
        -webkit-user-select: none;
        user-select: none;
        cursor: default;
        animation-name: snowflakes-shake;
        animation-duration: 3s;
        animation-timing-function: ease-in-out;
        }
        .snowflake .inner {
        animation-duration: 10s;
        animation-name: snowflakes-fall;
        animation-timing-function: linear;
        }
        .snowflake:nth-of-type(0) {
        left: 1%;
        animation-delay: 0s;
        }
        .snowflake:nth-of-type(0) .inner {
        animation-delay: 0s;
        }
        .snowflake:first-of-type {
        left: 10%;
        animation-delay: 1s;
        }
        .snowflake:first-of-type .inner,
        .snowflake:nth-of-type(8) .inner {
        animation-delay: 1s;
        }
        .snowflake:nth-of-type(2) {
        left: 20%;
        animation-delay: 0.5s;
        }
        .snowflake:nth-of-type(2) .inner,
        .snowflake:nth-of-type(6) .inner {
        animation-delay: 6s;
        }
        .snowflake:nth-of-type(3) {
        left: 30%;
        animation-delay: 2s;
        }
        .snowflake:nth-of-type(11) .inner,
        .snowflake:nth-of-type(3) .inner {
        animation-delay: 4s;
        }
        .snowflake:nth-of-type(4) {
        left: 40%;
        animation-delay: 2s;
        }
        .snowflake:nth-of-type(10) .inner,
        .snowflake:nth-of-type(4) .inner {
        animation-delay: 2s;
        }
        .snowflake:nth-of-type(5) {
        left: 50%;
        animation-delay: 3s;
        }
        .snowflake:nth-of-type(5) .inner {
        animation-delay: 8s;
        }
        .snowflake:nth-of-type(6) {
        left: 60%;
        animation-delay: 2s;
        }
        .snowflake:nth-of-type(7) {
        left: 70%;
        animation-delay: 1s;
        }
        .snowflake:nth-of-type(7) .inner {
        animation-delay: 2.5s;
        }
        .snowflake:nth-of-type(8) {
        left: 80%;
        animation-delay: 0s;
        }
        .snowflake:nth-of-type(9) {
        left: 90%;
        animation-delay: 1.5s;
        }
        .snowflake:nth-of-type(9) .inner {
        animation-delay: 3s;
        }
        .snowflake:nth-of-type(10) {
        left: 25%;
        animation-delay: 0s;
        }
        .snowflake:nth-of-type(11) {
        left: 65%;
        animation-delay: 2.5s;
        }

        /* Noel chạy ngang */
        .santa {
            position: fixed;
            bottom: -50px;
            right: -500px;
        }
        .santa img {
            width: 500px;
            height: auto;
        }
    </style>
    @yield('script_head')
    @if($__giaoDien === "2" || $__giaoDien === "3")
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap">
    @endif
    @if($__giaoDien === "2")
        <link rel="stylesheet" href="css/themes/theme-modern.css?v=3">
    @elseif($__giaoDien === "3")
        <link rel="stylesheet" href="css/themes/theme-spring.css?v=4">
    @endif
</head>
<body class="hold-transition sidebar-mini {{ $__themeClass }}">
@if($__giaoDien === "3")
    <div class="spring-petals" aria-hidden="true">
        @for($__p = 0; $__p < 8; $__p++)
            <div class="spring-petal">
                @if($__p % 2 === 0)
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2.5C13.6 2.5 14.5 4.8 13.8 7.5C16.2 6.2 18.8 6.8 19.3 8.4C19.8 10 17.8 11.8 15.1 12.1C17.2 13.8 17.5 16.5 16.1 17.5C14.7 18.5 12.7 17.1 12 14.6C11.3 17.1 9.3 18.5 7.9 17.5C6.5 16.5 6.8 13.8 8.9 12.1C6.2 11.8 4.2 10 4.7 8.4C5.2 6.8 7.8 6.2 10.2 7.5C9.5 4.8 10.4 2.5 12 2.5Z" fill="#f5d061" fill-opacity="0.85"/>
                    <circle cx="12" cy="11.5" r="1.6" fill="#d97706" fill-opacity="0.85"/>
                </svg>
                @else
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2.5C13.6 2.5 14.5 4.8 13.8 7.5C16.2 6.2 18.8 6.8 19.3 8.4C19.8 10 17.8 11.8 15.1 12.1C17.2 13.8 17.5 16.5 16.1 17.5C14.7 18.5 12.7 17.1 12 14.6C11.3 17.1 9.3 18.5 7.9 17.5C6.5 16.5 6.8 13.8 8.9 12.1C6.2 11.8 4.2 10 4.7 8.4C5.2 6.8 7.8 6.2 10.2 7.5C9.5 4.8 10.4 2.5 12 2.5Z" fill="#fda4af" fill-opacity="0.85"/>
                    <circle cx="12" cy="11.5" r="1.6" fill="#e11d48" fill-opacity="0.7"/>
                </svg>
                @endif
            </div>
        @endfor
    </div>
@endif
<div class="wrapper">

    <!-- Navbar -->
    @include('admin.navbar')
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    @include('admin.leftmenu')

    <!-- Content Wrapper. Contains page content -->
    @yield('content')
    <!-- End Content Wrapper -->

    <!-- Control Sidebar -->
    @include('admin.sidebar')
    <!-- /.control-sidebar -->

    <!-- Main Footer -->
    @include('admin.footer')
</div>
@yield('script')
@if($__giaoDien === "2" || $__giaoDien === "3")
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    <script src="js/themes/theme-sidebar.js?v=1"></script>
@endif
<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script> -->
<!-- <script src="script/tet.js"></script> -->
<script type="text/javascript">
$(document).ready(function() {
        var windowWidth = $(document).width();
        var santa = $(".santa");
        santa_right_pos = windowWidth + santa.width();
        santa.right = santa_right_pos;
        function movesanta(){
            santa.animate({right : windowWidth +  santa.width()},12000, function(){
                santa.css("right","-500px");
                setTimeout(function(){
                    movesanta();
                },3000);
            });
        }
        // setTimeout(() => {      
        //     movesanta();
        // }, 30000);
        let isIndexPage = document.getElementById('isIndexPage');
       
        // Xử lý âm thanh
        const ALLSound = {
            jinglebell: "{{asset('upload/song/jinglebell.mp3')}}",               
        };   
        const sounds = {};
        function initSounds(){
            for (const [k,url] of Object.entries(ALLSound)){
                if (url){
                    const a = new Audio(url);
                    a.preload = "auto";
                    sounds[k] = a;
                }
            }
        }
        initSounds();
        function playSound(name){
            const s = sounds[name];
            if (s){ 
                try{
                    s.currentTime = 0;
                    s.play();
                }catch(e){}
            }
        }

        if(isIndexPage){
            playSound('jinglebell');
            movesanta();
        }
});
</script>
</body>
</html>
