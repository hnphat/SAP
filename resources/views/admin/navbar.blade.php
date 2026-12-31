<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        {{--            <li class="nav-item d-none d-sm-inline-block">--}}
        {{--                <a href="#" class="nav-link">Trang chủ</a>--}}
        {{--            </li>--}}
        {{--            <li class="nav-item d-none d-sm-inline-block">--}}
        {{--                <a href="#" class="nav-link">Liên hệ</a>--}}
        {{--            </li>--}}
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <!-- Navbar Search -->
        <li class="nav-item">
            <a class="nav-link" data-widget="navbar-search" href="#" role="button">
                <i class="fas fa-search"></i>
            </a>
            <div class="navbar-search-block">
                <form class="form-inline">
                    <div class="input-group input-group-sm">
                        <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
                        <div class="input-group-append">
                            <button class="btn btn-navbar" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                            <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </li>

        <!-- Notifications Dropdown Menu -->
        <li class="nav-item dropdown">
    {{--            <a class="nav-link" data-toggle="dropdown" href="#">--}}
    {{--                <i class="far fa-bell"></i>--}}
    {{--                <span class="badge badge-warning navbar-badge">15</span>--}}
    {{--            </a>--}}
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <span class="dropdown-header">THÔNG BÁO</span>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item">
                    <i class="fas fa-envelope mr-2"></i> 04 thông báo mới
                </a>
                <a href="#" class="dropdown-item dropdown-footer">Xem tất cả thông báo</a>
            </div>
        </li>
        @if(isset($__giaoDien) && $__giaoDien === "3")
        <li class="nav-item">
            <a class="nav-link" id="btnSpringFxToggle" href="#" role="button" title="Bật/tắt hiệu ứng hoa xuân">
                <i data-lucide="sparkles" style="width:17px;height:17px;"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="btnSpringModeToggle" href="#" role="button" title="Chuyển chế độ Sáng/Tối">
                <i data-lucide="moon" style="width:17px;height:17px;"></i>
            </a>
        </li>
        @endif
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link notification" data-widget="control-sidebar" data-slide="true" href="#" role="button">
                    <i class="fas fa-bell"></i>
                    <span class="badge" id="r_total_full"></span>
            </a>
        </li>
    </ul>
</nav>
