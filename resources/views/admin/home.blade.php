@extends('admin.index')
@section('title')
    Quản lý hồ sơ
@endsection
@section('script_head')
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="plugins/toastr/toastr.min.css">
    <style>
      #phaohoa {
        position: absolute;
        top: 10%;
        left: 20%;
      }
      @if(session('show_splash_screen'))
      /* Splash Screen 3D Hyundai An Giang */
      #hyundai-splash-overlay {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        background: radial-gradient(circle at 50% 45%, #0e3460 0%, #06172d 48%, #020812 100%);
        overflow: hidden;
        perspective: 1000px;
        transition: opacity 0.4s ease, transform 0.4s ease;
      }
      #hyundai-splash-overlay.splash-hide {
        opacity: 0;
        transform: scale(1.05);
        pointer-events: none;
      }
      .splash-aura {
        position: absolute;
        width: min(520px, 90vw);
        height: min(520px, 90vw);
        border-radius: 50%;
        background: radial-gradient(circle, rgba(245, 196, 81, 0.22) 0%, rgba(0, 168, 232, 0.14) 40%, transparent 70%);
        filter: blur(18px);
        animation: splashAuraPulse 1.8s ease-out forwards;
      }
      .splash-stage {
        position: relative;
        z-index: 2;
        text-align: center;
        padding: 20px;
        transform-style: preserve-3d;
        animation: splashStageEnter 0.75s cubic-bezier(0.16, 1, 0.3, 1) forwards;
      }
      .splash-emblem-wrap {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 146px;
        height: 146px;
        margin-bottom: 24px;
        border-radius: 50%;
        padding: 4px;
        background: conic-gradient(from 0deg, #f5c451, #00b4d8, #fff3b0, #0077b6, #f5c451);
        box-shadow: 0 0 35px rgba(245, 196, 81, 0.45), 0 0 70px rgba(0, 180, 216, 0.35), inset 0 0 20px rgba(255, 255, 255, 0.25);
        animation: splashRingSpin 2.5s linear infinite;
      }
      .splash-emblem-inner {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: radial-gradient(circle at 35% 30%, #163e6c 0%, #071930 75%);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: inset 0 6px 14px rgba(255, 255, 255, 0.18), inset 0 -8px 16px rgba(0, 0, 0, 0.7);
        animation: splashRingCounterSpin 2.5s linear infinite;
      }
      .splash-emblem-inner img {
        max-width: 74%;
        max-height: 74%;
        object-fit: contain;
        filter: drop-shadow(0 6px 10px rgba(0, 0, 0, 0.65)) drop-shadow(0 0 12px rgba(255, 230, 150, 0.35));
      }
      .splash-title-3d {
        position: relative;
        font-family: 'Source Sans Pro', sans-serif;
        font-weight: 900;
        font-size: clamp(2rem, 5.2vw, 3.8rem);
        letter-spacing: 0.12em;
        text-transform: uppercase;
        margin: 0;
        line-height: 1.15;
        color: transparent;
        user-select: none;
      }
      .splash-title-3d::before {
        content: attr(data-text);
        position: absolute;
        inset: 0;
        color: #102a43;
        text-shadow:
          0 1px 0 #8a6d1b,
          0 2px 0 #755b14,
          0 3px 0 #5e480e,
          0 4px 0 #473608,
          0 5px 0 #2e2204,
          0 12px 24px rgba(0, 0, 0, 0.85),
          0 0 32px rgba(245, 196, 81, 0.35);
      }
      .splash-title-3d::after {
        content: attr(data-text);
        position: absolute;
        inset: 0;
        background: linear-gradient(115deg, #d4af37 0%, #fff6cc 28%, #f5c451 45%, #ffffff 52%, #f5c451 60%, #00b4d8 85%, #d4af37 100%);
        background-size: 220% auto;
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: splashShimmer 1.4s ease-in-out forwards;
      }
      .splash-subtitle {
        margin-top: 12px;
        font-size: clamp(0.85rem, 1.8vw, 1.1rem);
        font-weight: 600;
        letter-spacing: 0.35em;
        text-transform: uppercase;
        color: #bae6fd;
        text-shadow: 0 2px 10px rgba(0, 180, 216, 0.5);
        opacity: 0;
        animation: splashFadeUp 0.55s ease 0.25s forwards;
      }
      .splash-bar-track {
        width: min(260px, 65vw);
        height: 3px;
        margin: 22px auto 0;
        background: rgba(255, 255, 255, 0.12);
        border-radius: 999px;
        overflow: hidden;
      }
      .splash-bar-fill {
        width: 0%;
        height: 100%;
        background: linear-gradient(90deg, #00b4d8, #f5c451, #fff3b0);
        box-shadow: 0 0 12px rgba(245, 196, 81, 0.8);
        animation: splashProgress 1.5s cubic-bezier(0.22, 1, 0.36, 1) forwards;
      }
      @keyframes splashStageEnter {
        0% { opacity: 0; transform: translateZ(-220px) rotateX(22deg) scale(0.75); }
        100% { opacity: 1; transform: translateZ(0) rotateX(0deg) scale(1); }
      }
      @keyframes splashAuraPulse {
        0% { opacity: 0; transform: scale(0.4); }
        50% { opacity: 1; transform: scale(1.05); }
        100% { opacity: 0.85; transform: scale(1); }
      }
      @keyframes splashRingSpin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
      }
      @keyframes splashRingCounterSpin {
        from { transform: rotate(0deg); }
        to { transform: rotate(-360deg); }
      }
      @keyframes splashShimmer {
        0% { background-position: 180% center; }
        100% { background-position: -30% center; }
      }
      @keyframes splashFadeUp {
        0% { opacity: 0; transform: translateY(10px); }
        100% { opacity: 1; transform: translateY(0); }
      }
      @keyframes splashProgress {
        0% { width: 0%; }
        100% { width: 100%; }
      }
      @endif
    </style>
@endsection
@section('content')
    @if(session('show_splash_screen'))
    <div id="hyundai-splash-overlay" aria-label="Hyundai An Giang">
        <div class="splash-aura"></div>
        <div class="splash-stage">
            <div class="splash-emblem-wrap">
                <div class="splash-emblem-inner">
                    <img src="{{asset('images/logo/hyundaiag.png')}}" alt="Hyundai An Giang" onerror="this.style.display='none'">
                </div>
            </div>
            <h1 class="splash-title-3d" data-text="HYUNDAI AN GIANG">HYUNDAI AN GIANG</h1>
            <div class="splash-subtitle">Vững bước thành công</div>
            <div class="splash-bar-track">
                <div class="splash-bar-fill"></div>
            </div>
        </div>
    </div>
    @endif
    <div class="content-wrapper">
        <!-- Main content -->
        <div class="content">           
            <img src="{{$data['hinhNen']}}" alt="background" style="width: 100%; height:auto;">
        </div>
        <!-- <span id="isIndexPage"></span> -->
        <!-- /.content -->
    </div>
    <!-- /.modal -->
    <div class="modal fade" id="modal-lg">
        <div class="modal-dialog modal-lg">
          <div class="modal-content {{$data['mauThongBao']}}">
            <div class="modal-header">
              <h4 class="modal-title">THÔNG BÁO</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
             <!-- <img id="phaohoa" src="{{asset('images/temp/phaohoa.gif')}}" alt="GIF"> -->
              <p>{{$data['thongBao']}}</p>
            </div>
            <div class="modal-footer justify-content-right">
              <button type="button" class="btn btn-danger" data-dismiss="modal">Đóng</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->
@endsection
@section('script')
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="plugins/sweetalert2/sweetalert2.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="dist/js/adminlte.min.js"></script>
    <script src="plugins/toastr/toastr.min.js"></script>
    <script>
        var Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000
        });

        $(document).ready(function(){     
            function showHomeNotification() {
                @if($data['loaiThongBao'])     
                    $(document).Toasts('create', {
                        class: "{{$data['mauThongBao']}}",
                        body: "{{$data['thongBao']}}",
                        title: 'THÔNG BÁO',
                        subtitle: 'Quan trọng',
                        icon: 'fas fa-envelope fa-lg',
                    })         
                @else
                    $("#modal-lg").modal('show');
                @endif  
            }

            @if(session('show_splash_screen'))
                setTimeout(function() {
                    var splash = document.getElementById('hyundai-splash-overlay');
                    if (splash) {
                        splash.classList.add('splash-hide');
                        setTimeout(function() {
                            if (splash && splash.parentNode) {
                                splash.parentNode.removeChild(splash);
                            }
                            showHomeNotification();
                        }, 400);
                    } else {
                        showHomeNotification();
                    }
                }, 1500);
            @else
                showHomeNotification();
            @endif
        });        
    </script>
@endsection
