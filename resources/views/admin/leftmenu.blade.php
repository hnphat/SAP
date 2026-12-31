<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{route('trangchu')}}" class="brand-link">
        <img src="images/logo/logo.jpg" alt="Hyundai An Giang Logo" class="brand-image img-circle">
        <span class="brand-text font-weight-light">Hyundai An Giang</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img class="img-circle elevation-2" src="upload/hoso/<?php 
                    try {
                        if (\Illuminate\Support\Facades\Auth::user()->userDetail->anh != null)
                            echo \Illuminate\Support\Facades\Auth::user()->userDetail->anh;
                        else 
                            echo "noavatar.jpg";
                    } catch (Throwable $ex) {
                        echo "noavatar.jpg";
                    }
                ?>" alt="Hình ảnh">
            </div>           
            <div class="info">
                <a href="{{route('changepass.list')}}" class="d-block">
                    <?php
                        try {
                            echo 'Tài khoản: '.\Illuminate\Support\Facades\Auth::user()->name . "<br/>(" . \Illuminate\Support\Facades\Auth::user()->userDetail->surname . ")";
                        } catch (Throwable $ex) {
                            echo \Illuminate\Support\Facades\Auth::user()->name;
                        }
                    ?>
                </a>
                <a href="{{route('out')}}" class="text-danger">Đăng xuất</a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
                     with font-awesome or any other icon font library -->
                <li class="nav-item">
                    @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                        \Illuminate\Support\Facades\Auth::user()->hasRole('quantri') ||
                        \Illuminate\Support\Facades\Auth::user()->hasRole('tpkd'))
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-cog"></i>
                            <p>
                                <strong>QUẢN TRỊ</strong>
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                    @endif
                    <ul class="nav nav-treeview">
                        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                            \Illuminate\Support\Facades\Auth::user()->hasRole('quantri'))
                        <li class="nav-item">
                            <a href="{{route('phong.panel')}}" class="nav-link">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Quản lý phòng</p>
                            </a>
                        </li>
                        @endif
                        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                            \Illuminate\Support\Facades\Auth::user()->hasRole('tpkd'))
                        <li class="nav-item">
                            <a href="{{route('group.panel')}}" class="nav-link">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Quản lý Nhóm/Sale</p>
                            </a>
                        </li>
                        @endif
                        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                            \Illuminate\Support\Facades\Auth::user()->hasRole('quantri'))
                        <li class="nav-item">
                            <a href="{{route('user.list')}}" class="nav-link">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Người dùng</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('roles.list')}}" class="nav-link">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Phân quyền</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('hoso.list')}}" class="nav-link">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Hồ sơ</p>
                            </a>
                        </li>
                        @endif
                        @if(\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                            \Illuminate\Support\Facades\Auth::user()->hasRole('tpkd'))
                                <li class="nav-item">
                                    <a href="{{route('typecar.list')}}" class="nav-link">
                                        <i class="fas fa-caret-right nav-icon"></i>
                                        <p>Model Xe</p>
                                    </a>
                                </li>
                        @endif
                        @if(\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                            \Illuminate\Support\Facades\Auth::user()->hasRole('quantri'))
                        <li class="nav-item">
                            <a href="{{route('cauhinh.panel')}}" class="nav-link">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Cấu hình hệ thống</p>
                            </a>
                        </li>
                        @endif
                    </ul>
                </li>
                <li class="nav-item">
                    @if (\Illuminate\Support\Facades\Auth::user()->hasRole('tpkd') ||
                        \Illuminate\Support\Facades\Auth::user()->hasRole('adminsale') ||
                        \Illuminate\Support\Facades\Auth::user()->hasRole('sale') ||
                        \Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                        \Illuminate\Support\Facades\Auth::user()->hasRole('baocaohopdong') ||
                        \Illuminate\Support\Facades\Auth::user()->hasRole('boss') ||
                        \Illuminate\Support\Facades\Auth::user()->hasRole('mkt') ||
                        \Illuminate\Support\Facades\Auth::user()->hasRole('cskh') ||
                        \Illuminate\Support\Facades\Auth::user()->hasRole('quanlyhcare') ||
                        \Illuminate\Support\Facades\Auth::user()->hasRole('nv_phukien'))
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-dollar-sign"></i>
                            <p>
                                <strong>KINH DOANH</strong>
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                    @endif
                    <ul class="nav nav-treeview">     
                            <li class="nav-item">
                                <a href="{{route('tracuu.phukien')}}" class="nav-link">
                                    <i class="fas fa-caret-right nav-icon"></i>
                                    <p>Tra cứu phụ kiện</p>
                                </a>
                            </li>   
                            @if(\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                            \Illuminate\Support\Facades\Auth::user()->hasRole('mkt') ||
                            \Illuminate\Support\Facades\Auth::user()->hasRole('tpkd') ||
                            \Illuminate\Support\Facades\Auth::user()->hasRole('cskh') ||
                            \Illuminate\Support\Facades\Auth::user()->hasRole('boss') ||
                            \Illuminate\Support\Facades\Auth::user()->hasRole('truongnhomsale'))
                                    <li class="nav-item">
                                        <a href="{{route('mkt.index')}}" class="nav-link">
                                            <i class="fas fa-caret-right nav-icon"></i>
                                            <p>Khách hàng MKT</p>
                                        </a>
                                    </li>
                            @endif                    
                            @if(\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                            \Illuminate\Support\Facades\Auth::user()->hasRole('quanlyhcare'))
                                    <li class="nav-item">
                                        <a href="{{route('cong.list')}}" class="nav-link">
                                            <i class="fas fa-caret-right nav-icon"></i>
                                            <p>Khách hàng HCare</p>
                                        </a>
                                    </li>
                            @endif
                            @if (\Illuminate\Support\Facades\Auth::user()->hasRole('baocaohopdong') || 
                                 \Illuminate\Support\Facades\Auth::user()->hasRole('system'))
                                <li class="nav-item">
                                    <a href="{{route('get.khohd.v2.reporthopdong')}}" class="nav-link">
                                        <i class="fas fa-caret-right nav-icon"></i>
                                        <p>Báo cáo hợp đồng</p>
                                    </a>
                                </li>
                                @endif
                            @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                                 \Illuminate\Support\Facades\Auth::user()->hasRole('sale') ||
                                 \Illuminate\Support\Facades\Auth::user()->hasRole('tpkd') ||
                                 \Illuminate\Support\Facades\Auth::user()->hasRole('boss') ||
                                 \Illuminate\Support\Facades\Auth::user()->hasRole('cskh') ||
                                 \Illuminate\Support\Facades\Auth::user()->hasRole('adminsale')||
                                 \Illuminate\Support\Facades\Auth::user()->hasRole('mkt'))
                                 @if (\Illuminate\Support\Facades\Auth::user()->hasRole('tpkd') ||
                                 \Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                                 \Illuminate\Support\Facades\Auth::user()->hasRole('boss') ||
                                 \Illuminate\Support\Facades\Auth::user()->hasRole('sale') ||
                                 \Illuminate\Support\Facades\Auth::user()->hasRole('mkt') ||
                                 \Illuminate\Support\Facades\Auth::user()->hasRole('cskh') ||
                                 \Illuminate\Support\Facades\Auth::user()->hasRole('adminsale') ||
                                 \Illuminate\Support\Facades\Auth::user()->hasRole('truongnhomsale'))
                                <li class="nav-item">
                                    <!-- <a href="{{route('guest.list.baocao')}}" class="nav-link">
                                        <i class="fas fa-caret-right nav-icon"></i>
                                        <p>Báo cáo khách hàng</p>
                                    </a> -->
                                    <a href="{{route('khachhang.sale.hd')}}" class="nav-link">
                                        <i class="fas fa-caret-right nav-icon"></i>
                                        <p>Quản lý saler</p>
                                    </a>
                                </li>
                                <li class="nav-item"><a href="{{route('khachhang.drp')}}" class="nav-link">
                                        <i class="fas fa-caret-right nav-icon"></i>
                                        <p>Khách hàng DRP</p>
                                    </a>
                                </li>
                                @endif
                                 @if (\Illuminate\Support\Facades\Auth::user()->hasRole('sale') ||
                                 \Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                                 \Illuminate\Support\Facades\Auth::user()->hasRole('tpkd') ||
                                 \Illuminate\Support\Facades\Auth::user()->hasRole('adminsale'))
                                <li class="nav-item">
                                    <a href="{{route('guest.list')}}" class="nav-link">
                                        <i class="fas fa-caret-right nav-icon"></i>
                                        <p>Quản lý khách hàng</p>
                                    </a>
                                </li>                                
                                @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                                 \Illuminate\Support\Facades\Auth::user()->hasRole('tpkd') ||
                                 \Illuminate\Support\Facades\Auth::user()->hasRole('boss'))
                                <li class="nav-item">
                                    <a href="{{route('guest.thuhoi.list')}}" class="nav-link">
                                        <i class="fas fa-caret-right nav-icon"></i>
                                        <p>Khách hàng Thu hồi</p>
                                    </a>
                                </li>
                                @endif
                                @if (\Illuminate\Support\Facades\Auth::user()->hasRole('sale') ||
                                 \Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                                 \Illuminate\Support\Facades\Auth::user()->hasRole('adminsale'))
                                <li class="nav-item">
                                    <a href="{{route('hd.denghi')}}" class="nav-link">
                                        <i class="fas fa-caret-right nav-icon"></i>
                                        <p>Đề nghị t/h hợp đồng</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{route('hd.quanly.denghi')}}" class="nav-link">
                                        <i class="fas fa-caret-right nav-icon"></i>
                                        <p>Quản lý đề nghị</p>
                                    </a>
                                </li>
                                <!-- <li class="nav-item">
                                    <a href="{{route('sale.kho')}}" class="nav-link">
                                        <i class="fas fa-caret-right nav-icon"></i>
                                        <p>Tồn kho</p>
                                    </a>
                                </li> -->
                                <li class="nav-item">
                                    <a href="{{route('sale.kho.v2')}}" class="nav-link">
                                        <i class="fas fa-caret-right nav-icon"></i>
                                        <p>Tồn kho</p>
                                    </a>
                                </li>         
                                <!-- <li class="nav-item">
                                    <a href="{{route('sale.xembanggiaxe')}}" class="nav-link">
                                        <i class="fas fa-caret-right nav-icon"></i>
                                        <p>Bảng giá xe</p>
                                    </a>
                                </li>
                                    <li class="nav-item">
                                    <a href="{{route('sale.xemthongbao')}}" class="nav-link">
                                        <i class="fas fa-caret-right nav-icon"></i>
                                        <p>Thông báo nội bộ</p>
                                    </a>
                                </li> -->
                                @endif                                
                                @endif
                                @endif
                                @if (\Illuminate\Support\Facades\Auth::user()->hasRole('tpkd') ||
                                    \Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                                    \Illuminate\Support\Facades\Auth::user()->hasRole('adminsale'))
                                    <!-- <li class="nav-item">
                                        <a href="{{route('sale.banggiaxe')}}" class="nav-link">
                                            <i class="fas fa-caret-right nav-icon"></i>
                                            <p>QL Bảng giá xe</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{route('sale.thongbao')}}" class="nav-link">
                                            <i class="fas fa-caret-right nav-icon"></i>
                                            <p>QL Thông báo nội bộ</p>
                                        </a>
                                    </li> -->
                                @endif                            
                            @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                                 \Illuminate\Support\Facades\Auth::user()->hasRole('adminsale'))
                                <li class="nav-item">
                                    <a href="{{route('hd.quanly.pheduyet')}}" class="nav-link">
                                        <i class="fas fa-caret-right nav-icon"></i>
                                        <p>Phê duyệt đề nghị</p>
                                    </a>
                                </li>
                            @endif
                            @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                                 \Illuminate\Support\Facades\Auth::user()->hasRole('tpkd'))
                                <li class="nav-item">
                                    <a href="{{route('hd.quanly.pheduyet.hopdong')}}" class="nav-link">
                                        <i class="fas fa-caret-right nav-icon"></i>
                                        <p>Phê duyệt hợp đồng</p>
                                    </a>
                                </li>
                            @endif         
                    </ul>
                </li>
                <li class="nav-item">
                    @if (\Illuminate\Support\Facades\Auth::user()->hasRole('nv_phukien') ||
                    \Illuminate\Support\Facades\Auth::user()->hasRole('nv_baohiem') ||
                    \Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                    \Illuminate\Support\Facades\Auth::user()->hasRole('to_phu_kien') ||
                    \Illuminate\Support\Facades\Auth::user()->hasRole('covan') ||
                    \Illuminate\Support\Facades\Auth::user()->hasRole('qlcovan') ||
                    \Illuminate\Support\Facades\Auth::user()->hasRole('ketoan') ||
                    \Illuminate\Support\Facades\Auth::user()->hasRole('baocaophukienbaohiem') ||
                    \Illuminate\Support\Facades\Auth::user()->hasRole('dm_phukien'))
                    <a href="#" class="nav-link">
                        <i class="nav-icon fab fa-servicestack"></i>
                        <p>
                            <strong>DỊCH VỤ</strong>
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    @endif
                    <ul class="nav nav-treeview">
                        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('nv_baohiem') ||
                            \Illuminate\Support\Facades\Auth::user()->hasRole('system') || 
                            \Illuminate\Support\Facades\Auth::user()->hasRole('nv_phukien'))
                        <li class="nav-item">
                            <a href="{{route('phukien.khachhang')}}" class="nav-link">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Quản lý khách hàng</p>
                            </a>
                        </li>   
                        @endif
                        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('nv_baohiem') ||
                            \Illuminate\Support\Facades\Auth::user()->hasRole('system'))
                        <!-- <li class="nav-item">
                            <a href="{{route('baohiem.panel')}}" class="nav-link">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Quản lý bảo hiểm</p>
                            </a>
                        </li>      -->
                        @endif
                        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('nv_phukien') ||
                            \Illuminate\Support\Facades\Auth::user()->hasRole('system'))
                        <li class="nav-item">
                            <a href="{{route('phukien.panel')}}" class="nav-link">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Quản lý phụ kiện</p>
                            </a>
                        </li>      
                        @endif
                        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') || 
                            \Illuminate\Support\Facades\Auth::user()->hasRole('ketoan') || 
                            \Illuminate\Support\Facades\Auth::user()->hasRole('dm_phukien'))
                        <li class="nav-item">
                            <a href="{{route('dichvu.hangmuc')}}" class="nav-link">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Danh mục phụ kiện</p>
                            </a>
                        </li> 
                        @endif  
                        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('nv_baohiem') ||
                            \Illuminate\Support\Facades\Auth::user()->hasRole('system') || 
                            \Illuminate\Support\Facades\Auth::user()->hasRole('nv_phukien') || 
                            \Illuminate\Support\Facades\Auth::user()->hasRole('to_phu_kien') || 
                            \Illuminate\Support\Facades\Auth::user()->hasRole('baocaophukienbaohiem'))
                        <li class="nav-item">
                            <a href="{{route('dichvu.baocaodoanhthu.panel')}}" class="nav-link">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Báo cáo doanh thu</p>
                            </a>
                        </li>   
                        @endif   
                        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('to_phu_kien') ||
                            \Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                            \Illuminate\Support\Facades\Auth::user()->hasRole('baocaophukienbaohiem'))
                        <li class="nav-item">
                            <a href="{{route('dichvu.baocaotiendo.panel')}}" class="nav-link">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Báo cáo tiến độ</p>
                            </a>
                        </li>          
                        @endif   
                        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('covan') ||
                            \Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                            \Illuminate\Support\Facades\Auth::user()->hasRole('qlcovan'))
                        <li class="nav-item">
                            <a href="{{route('danhgia.panel')}}" class="nav-link">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Quản lý đánh giá</p>
                            </a>
                        </li>        
                        @endif                                                
                    </ul>
                </li>
                <li class="nav-item">
                    @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                     \Illuminate\Support\Facades\Auth::user()->hasRole('tpdv') ||
                     \Illuminate\Support\Facades\Auth::user()->hasRole('nv_baohiem') ||
                     \Illuminate\Support\Facades\Auth::user()->hasRole('boss'))
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-shield-alt"></i>
                        <p>
                            <strong>BẢO HIỂM</strong>
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    @endif
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{route('dichvu.khachhangbaohiem')}}" class="nav-link">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Khách hàng bảo hiểm</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('dichvu.hopdongbaohiem')}}" class="nav-link">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Đơn hàng bảo hiểm</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('dichvu.chamsockhachhang')}}" class="nav-link">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Chăm sóc khách hàng</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @if (\Illuminate\Support\Facades\Auth::user()->hasRole('adminsale') ||
                                 \Illuminate\Support\Facades\Auth::user()->hasRole('boss') ||
                                 \Illuminate\Support\Facades\Auth::user()->hasRole('system'))
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-car"></i>
                        <p>
                            <strong>KHO XE</strong>
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('adminsale') ||
                                 \Illuminate\Support\Facades\Auth::user()->hasRole('system'))
                        <li class="nav-item">
                            <a href="{{route('get.kho.v2')}}" class="nav-link">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Quản lý kho</p>
                            </a>
                        </li>                       
                        @endif
                        <li class="nav-item">
                            <a href="{{route('get.khohd.v2.report')}}" class="nav-link">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Báo cáo kho v2</p>
                            </a>
                        </li>                        
                    </ul>
                </li>
                @endif
                <li class="nav-item">
                    @if (\Illuminate\Support\Facades\Auth::user()->hasRole('normal') ||
                    \Illuminate\Support\Facades\Auth::user()->hasRole('system'))
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-car-side"></i>
                        <p>
                            <strong>QUẢN LÝ XE</strong>
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    @endif
                    <ul class="nav nav-treeview">
                        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') 
                        || \Illuminate\Support\Facades\Auth::user()->hasRole('hcns')
                        || \Illuminate\Support\Facades\Auth::user()->hasRole('xecuuho'))
                        <li class="nav-item">
                            <a href="{{route('quanlyxecuuho')}}" class="nav-link">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Quản lý xe cứu hộ</p>
                            </a>
                        </li>
                        @endif
                        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                             \Illuminate\Support\Facades\Auth::user()->hasRole('hcns'))
                        <li class="nav-item">
                            <a href="{{route('laithu.list')}}" class="nav-link">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Quản lý xe demo</p>
                            </a>
                        </li>
                        @endif
                        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                             \Illuminate\Support\Facades\Auth::user()->hasRole('car'))
                        <li class="nav-item">
                            <a href="{{route('laithu.duyet')}}" class="nav-link">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Duyệt đăng ký</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('laithu.duyet.pay')}}" class="nav-link">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Duyệt trả</p>
                            </a>
                        </li>
                        @endif
                        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') || 
                        \Illuminate\Support\Facades\Auth::user()->hasRole('lead'))
                        <li class="nav-item">
                            <a href="{{route('laithu.tbp.duyet')}}" class="nav-link">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Duyệt đăng ký (TBP)</p>
                            </a>
                        </li>
                        @endif
                        <li class="nav-item">
                            <a href="{{route('laithu.reg')}}" class="nav-link">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Đăng ký xe</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('laithu.pay')}}" class="nav-link">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Trả xe</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('status.list')}}" class="nav-link">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Tình trạng xe</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                             \Illuminate\Support\Facades\Auth::user()->hasRole('ketoan') ||
                             \Illuminate\Support\Facades\Auth::user()->hasRole('boss'))
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-money-check-alt"></i>
                        <p>
                            <strong>KẾ TOÁN</strong>
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">                       
                        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                             \Illuminate\Support\Facades\Auth::user()->hasRole('ketoan'))     
                        <li class="nav-item">
                            <a href="{{route('ketoan.xenhanno')}}" class="nav-link">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Xe nhận nợ/HH xe</p>
                            </a>
                        </li>                   
                        <li class="nav-item">
                            <a href="{{route('get.khohd.v2')}}" class="nav-link">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Biên bản bàn giao</p>
                            </a>
                        </li>                         
                        <li class="nav-item">
                            <a href="{{route('dichvu.doanhthuphukien')}}" class="nav-link">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Doanh thu phụ kiện</p>
                            </a>
                        </li> 
                            @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                                \Illuminate\Support\Facades\Auth::user()->hasRole('donhang_baolanh'))     
                            <li class="nav-item">
                                <a href="{{route('ketoan.khoanvay')}}" class="nav-link">
                                    <i class="fas fa-caret-right nav-icon"></i>
                                    <p>Đơn hàng/Bảo lãnh</p>
                                </a>
                            </li>         
                            @endif
                        @endif
                        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                               \Illuminate\Support\Facades\Auth::user()->hasRole('boss'))
                            <!-- <li class="nav-item">
                                <a href="{{route('xemchungtu.panel')}}" class="nav-link">
                                    <i class="fas fa-caret-right nav-icon"></i>
                                    <p>Xem Chứng từ/mộc</p>
                                </a>
                            </li> -->
                        @endif
                    </ul>
                </li>
                @endif
                <li class="nav-item">
                    @if (\Illuminate\Support\Facades\Auth::user()->hasRole('normal') ||
                    \Illuminate\Support\Facades\Auth::user()->hasRole('system'))
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-person-booth"></i>
                        <p>
                            <strong>NHÂN SỰ</strong>
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    @endif
                    <ul class="nav nav-treeview">
                            @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') 
                            || ((data_get($data, 'disableChamCongOnline', 1) == 1) && \Illuminate\Support\Facades\Auth::user()->hasRole('chamcong')))
                                <li class="nav-item">
                                    <a href="{{ route('chamcong.online') }}" class="nav-link">
                                        <i class="fas fa-caret-right nav-icon"></i>
                                        <p>Chấm công Online</p>
                                    </a>
                                </li> 
                            @endif
                            <li class="nav-item">
                                <a href="{{route('hanhchinh.hoso')}}" class="nav-link">
                                    <i class="fas fa-caret-right nav-icon"></i>
                                    <p>Thông tin nhân viên</p>
                                </a>
                            </li> 
                            <!-- <li class="nav-item">
                                <a href="{{route('noiquy.xem')}}" class="nav-link">
                                    <i class="fas fa-caret-right nav-icon"></i>
                                    <p>Nội quy - quy chế</p>
                                </a>
                            </li>  -->
                        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('boss') ||
                             \Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                             \Illuminate\Support\Facades\Auth::user()->hasRole('lead_chamcong') ||
                             \Illuminate\Support\Facades\Auth::user()->hasRole('upcong'))
                            @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                             \Illuminate\Support\Facades\Auth::user()->hasRole('lead_chamcong') ||
                             \Illuminate\Support\Facades\Auth::user()->hasRole('upcong'))
                                <li class="nav-item">
                                    <a href="{{route('nhansu.panel')}}" class="nav-link">
                                        <i class="fas fa-caret-right nav-icon"></i>
                                        <p>Quản lý chấm công</p>
                                    </a>
                                </li>
                                @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                                \Illuminate\Support\Facades\Auth::user()->hasRole('lead_chamcong'))
                                <li class="nav-item">
                                    <a href="{{route('chotcong.panel')}}" class="nav-link">
                                        <i class="fas fa-caret-right nav-icon"></i>
                                        <p>Quản lý chốt công</p>
                                    </a>
                                </li>
                                @endif
                                @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                                \Illuminate\Support\Facades\Auth::user()->hasRole('lead_chamcong') ||
                                \Illuminate\Support\Facades\Auth::user()->hasRole('hcns'))
                                <li class="nav-item">
                                    <a href="{{route('calam.panel')}}" class="nav-link">
                                        <i class="fas fa-caret-right nav-icon"></i>
                                        <p>Quản lý ca làm</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{route('ghepca.panel')}}" class="nav-link">
                                        <i class="fas fa-caret-right nav-icon"></i>
                                        <p>Ghép ca chấm công</p>
                                    </a>
                                </li>
                                @endif
                            @endif
                            <li class="nav-item">
                                <a href="{{route('tonghop.panel')}}" class="nav-link">
                                    <i class="fas fa-caret-right nav-icon"></i>
                                    <p>Tổng hợp công</p>
                                </a>
                            </li>
                            @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system'))
                            <li class="nav-item">
                                <a href="{{route('quanlyphep.panel')}}" class="nav-link">
                                    <i class="fas fa-caret-right nav-icon"></i>
                                    <p>Quản lý loại phép</p>
                                </a>
                            </li>
                            @endif
                        @endif
                        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('chamcong') ||
                             \Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                             \Illuminate\Support\Facades\Auth::user()->hasRole('boss'))
                            <li class="nav-item">
                                <a href="{{route('xinphep.panel')}}" class="nav-link">
                                    <i class="fas fa-caret-right nav-icon"></i>
                                    <p>Quản lý xin phép</p>
                                </a>
                            </li>
                            @if (\Illuminate\Support\Facades\Auth::user()->hasRole('chamcong') ||
                             \Illuminate\Support\Facades\Auth::user()->hasRole('system'))
                            <li class="nav-item">
                                <a href="{{route('chitiet.panel')}}" class="nav-link">
                                    <i class="fas fa-caret-right nav-icon"></i>
                                    <p>Chấm công chi tiết</p>
                                </a>
                            </li>
                            @endif
                            @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                             \Illuminate\Support\Facades\Auth::user()->hasRole('lead_chamcong'))
                            <!-- <li class="nav-item">
                                <a href="{{route('khenthuong.panel')}}" class="nav-link">
                                    <i class="fas fa-caret-right nav-icon"></i>
                                    <p>Quản lý khen thưởng</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{route('bienban.panel')}}" class="nav-link">
                                    <i class="fas fa-caret-right nav-icon"></i>
                                    <p>Quản lý biên bản</p>
                                </a>
                            </li> -->
                            @endif
                        @endif
                    </ul>
                </li>
                <li class="nav-item">
                    @if (\Illuminate\Support\Facades\Auth::user()->hasRole('normal') ||
                    \Illuminate\Support\Facades\Auth::user()->hasRole('system'))
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-address-book"></i>
                        <p>
                            <strong>HÀNH CHÍNH</strong>
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    @endif
                    <ul class="nav nav-treeview">
                               <li class="nav-item">
                                    <a href="{{route('capxang.denghi')}}" class="nav-link">
                                        <i class="fas fa-caret-right nav-icon"></i>
                                        <p>Đề nghị nhiên liệu</p>
                                    </a>
                                </li>                                
                                <li class="nav-item">
                                    <a href="{{route('vpp.denghicongcu.panel')}}" class="nav-link">
                                        <i class="fas fa-caret-right nav-icon"></i>
                                        <p>Đề nghị công cụ</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{route('denghidongdau.panel')}}" class="nav-link">
                                        <i class="fas fa-caret-right nav-icon"></i>
                                        <p>Đề nghị dấu/mộc</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{route('hanhchinh.xemthongbao')}}" class="nav-link">
                                        <i class="fas fa-caret-right nav-icon"></i>
                                        <p>Thông báo/Biểu mẫu</p>
                                    </a>
                                </li>
                                @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                                    \Illuminate\Support\Facades\Auth::user()->hasRole('hcns'))    
                                    <li class="nav-item">
                                        <a href="{{route('chungtu.panel')}}" class="nav-link">
                                            <i class="fas fa-caret-right nav-icon"></i>
                                            <p>Quản lý dấu/mộc</p>
                                        </a>
                                    </li>
                                <!-- <li class="nav-item">
                                    <a href="{{route('caphoa.panel')}}" class="nav-link">
                                        <i class="fas fa-caret-right nav-icon"></i>
                                        <p>Quản lý cấp hoa</p>
                                    </a>
                                </li> -->
                                @endif
                                @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                                \Illuminate\Support\Facades\Auth::user()->hasRole('hcns') ||
                                \Illuminate\Support\Facades\Auth::user()->hasRole('lead'))  
                                <!-- <li class="nav-item">
                                    <a href="{{route('hanhchinh.xemthongbao')}}" class="nav-link">
                                        <i class="fas fa-caret-right nav-icon"></i>
                                        <p>Thông báo TBP</p>
                                    </a>
                                </li> -->
                                @endif
                                <!-- <li class="nav-item">
                                    <a href="{{route('hanhchinh.xembieumau')}}" class="nav-link">
                                        <i class="fas fa-caret-right nav-icon"></i>
                                        <p>Biểu mẫu</p>
                                    </a>
                                </li>                                                           -->
                        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                               \Illuminate\Support\Facades\Auth::user()->hasRole('hcns') ||
                               \Illuminate\Support\Facades\Auth::user()->hasRole('lead'))                    
                            <li class="nav-item">
                                <a href="{{route('capxang.duyet')}}" class="nav-link">
                                    <i class="fas fa-caret-right nav-icon"></i>
                                    <p>Duyệt nhiên liệu</p>
                                </a>
                            </li>
                        @endif
                        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                               \Illuminate\Support\Facades\Auth::user()->hasRole('hcns'))
                            <li class="nav-item">
                                    <a href="{{route('hanhchinh.bieumau.quanly')}}" class="nav-link">
                                        <i class="fas fa-caret-right nav-icon"></i>
                                        <p>Quản lý biểu mẫu</p>
                                    </a>
                            </li>
                        @endif
                        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                               \Illuminate\Support\Facades\Auth::user()->hasRole('hcns'))  
                            <li class="nav-item">
                                <a href="{{route('vpp.nhapkho.panel')}}" class="nav-link">
                                    <i class="fas fa-caret-right nav-icon"></i>
                                    <p>Quản lý nhập kho</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{route('vpp.quanlyxuatkho.panel')}}" class="nav-link">
                                    <i class="fas fa-caret-right nav-icon"></i>
                                    <p>Quản lý xuất kho</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{route('vpp.baocaokho.panel')}}" class="nav-link">
                                    <i class="fas fa-caret-right nav-icon"></i>
                                    <p>Báo cáo kho</p>
                                </a>
                            </li>
                        @endif
                        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                            \Illuminate\Support\Facades\Auth::user()->hasRole('lead') ||
                            \Illuminate\Support\Facades\Auth::user()->hasRole('quanlyhop'))   
                            <!-- <li class="nav-item">
                                <a href="{{route('cuochop.panel')}}" class="nav-link">
                                    <i class="fas fa-caret-right nav-icon"></i>
                                    <p>Quản lý cuộc họp</p>
                                </a>
                            </li> -->
                        @endif
                        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                            \Illuminate\Support\Facades\Auth::user()->hasRole('hop') ||
                            \Illuminate\Support\Facades\Auth::user()->hasRole('quanlyhop')) 
                            <!-- <li class="nav-item">
                                <a href="{{route('cuochop.tracuu.panel')}}" class="nav-link">
                                    <i class="fas fa-caret-right nav-icon"></i>
                                    <p>Tra cứu cuộc họp</p>
                                </a>
                            </li> -->
                        @endif
                        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                        \Illuminate\Support\Facades\Auth::user()->hasRole('boss')) 
                            <!-- <li class="nav-item">
                                <a href="{{route('cuochop.tracuuad.panel')}}" class="nav-link">
                                    <i class="fas fa-caret-right nav-icon"></i>
                                    <p>Các vấn đề họp</p>
                                </a>
                            </li> -->
                        @endif
                    </ul>
                </li>
                <li class="nav-item">
                    @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                     \Illuminate\Support\Facades\Auth::user()->hasRole('report') ||
                     \Illuminate\Support\Facades\Auth::user()->hasRole('boss') ||
                     \Illuminate\Support\Facades\Auth::user()->hasRole('watch'))
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-binoculars"></i>
                        <p>
                            <strong>BÁO CÁO</strong>
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    @endif
                    <ul class="nav nav-treeview">
                        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                        ((\Illuminate\Support\Facades\Auth::user()->hasRole('report') 
                        && \Illuminate\Support\Facades\Auth::user()->hasRole('lead'))
                        && (\Illuminate\Support\Facades\Auth::user()->hasRole('tpkd') 
                            || \Illuminate\Support\Facades\Auth::user()->hasRole('tpdv') 
                            || \Illuminate\Support\Facades\Auth::user()->hasRole('mkt') 
                            || \Illuminate\Support\Facades\Auth::user()->hasRole('cskh'))))
                            <li class="nav-item">
                                <a href="{{route("report")}}" class="nav-link">
                                    <i class="fas fa-caret-right nav-icon"></i>
                                    <p>Báo cáo ngày</p>
                                </a>
                            </li>
                        @endif
                        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                            \Illuminate\Support\Facades\Auth::user()->hasRole('boss') || 
                            \Illuminate\Support\Facades\Auth::user()->hasRole('watch') ||
                            ((\Illuminate\Support\Facades\Auth::user()->hasRole('report') && \Illuminate\Support\Facades\Auth::user()->hasRole('lead'))) 
                            && (\Illuminate\Support\Facades\Auth::user()->hasRole('tpkd') 
                            || \Illuminate\Support\Facades\Auth::user()->hasRole('tpdv') 
                            || \Illuminate\Support\Facades\Auth::user()->hasRole('mkt') 
                            || \Illuminate\Support\Facades\Auth::user()->hasRole('cskh')))
                            <li class="nav-item">
                                <a href="{{route("overview.list")}}" class="nav-link">
                                    <i class="fas fa-caret-right nav-icon"></i>
                                    <p>Báo cáo số liệu</p>
                                </a>
                            </li>
                        @endif
                        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                            \Illuminate\Support\Facades\Auth::user()->hasRole('boss') ||
                            \Illuminate\Support\Facades\Auth::user()->hasRole('report'))
                            <li class="nav-item">
                                <a href="{{route("overview.worklist")}}" class="nav-link">
                                    <i class="fas fa-caret-right nav-icon"></i>
                                    <p>Báo cáo công việc</p>
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
                <li class="nav-item">
                    @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                     \Illuminate\Support\Facades\Auth::user()->hasRole('work') ||
                     \Illuminate\Support\Facades\Auth::user()->hasRole('boss'))
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-cannabis"></i>
                        <p>
                            <strong>CÔNG VIỆC</strong>
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    @endif
                    <ul class="nav nav-treeview">
                        @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system') ||
                     \Illuminate\Support\Facades\Auth::user()->hasRole('work') ||
                     \Illuminate\Support\Facades\Auth::user()->hasRole('boss'))
                            <li class="nav-item">
                                <a href="{{route("worktohard")}}" class="nav-link">
                                    <i class="fas fa-caret-right nav-icon"></i>
                                    <p>Công việc tổng</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{route("complete.list")}}" class="nav-link">
                                    <i class="fas fa-caret-right nav-icon"></i>
                                    <p>Đã hoàn thành</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{route("working.list")}}" class="nav-link">
                                    <i class="fas fa-caret-right nav-icon"></i>
                                    <p>Đang thực hiện</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{route("work.get")}}" class="nav-link">
                                    <i class="fas fa-caret-right nav-icon"></i>
                                    <p>Nhận việc</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{route("work.push")}}" class="nav-link">
                                    <i class="fas fa-caret-right nav-icon"></i>
                                    <p>Giao việc</p>
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
                @if (\Illuminate\Support\Facades\Auth::user()->name == "admin" ||
                    \Illuminate\Support\Facades\Auth::user()->hasRole('boss'))
                <!-- <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-mail-bulk"></i>
                        <p>
                            <strong>QUẢN LÝ MAIL</strong>
                        </p>
                    </a>
                </li> -->
                <li class="nav-item">
                    <a href="{{route('nhatky.list')}}" class="nav-link">
                        <i class="nav-icon fas fa-history"></i>
                        <p>
                            <strong>NHẬT KÝ</strong>
                        </p>
                    </a>
                </li>                
                @endif
                @if (\Illuminate\Support\Facades\Auth::user()->hasRole('system'))
                <li class="nav-item">
                    <a href="{{route('test.chamcong.online')}}" class="nav-link">
                        <i class="nav-icon fas fa-th"></i>
                        <p>
                            <strong>NHẬN DẠNG</strong>
                        </p>
                    </a>
                </li>  
                @endif              
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
    @if(isset($__giaoDien) && $__giaoDien === "2")
    <svg class="modern-sb-geo" viewBox="0 0 260 190" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M-20 190C35 125 110 105 185 130C225 143 255 120 280 95V190H-20Z" fill="url(#sbGeoGrad1)" fill-opacity="0.14"/>
        <path d="M-10 190C55 148 135 142 210 165C240 174 260 160 275 148" stroke="url(#sbGeoStroke)" stroke-width="1" stroke-opacity="0.25"/>
        <circle cx="215" cy="145" r="52" stroke="url(#sbGeoStroke)" stroke-width="0.75" stroke-opacity="0.18"/>
        <defs>
            <linearGradient id="sbGeoGrad1" x1="0" y1="95" x2="260" y2="190" gradientUnits="userSpaceOnUse">
                <stop stop-color="#38bdf8"/>
                <stop offset="1" stop-color="#1d4ed8" stop-opacity="0"/>
            </linearGradient>
            <linearGradient id="sbGeoStroke" x1="0" y1="120" x2="260" y2="190" gradientUnits="userSpaceOnUse">
                <stop stop-color="#7dd3fc"/>
                <stop offset="1" stop-color="#3b82f6" stop-opacity="0"/>
            </linearGradient>
        </defs>
    </svg>
    @elseif(isset($__giaoDien) && $__giaoDien === "3")
    <!-- Contemporary Oriental Art: Cành hoa mai & mây Á Đông cách điệu (độ mờ 8-12%) -->
    <svg class="spring-sb-art" viewBox="0 0 260 210" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <!-- Mây Á Đông cách điệu -->
        <path d="M-10 210C35 162 95 152 150 172C195 188 232 168 270 142V210H-10Z" fill="url(#spCloudGrad)" fill-opacity="0.10"/>
        <path d="M120 192C142 178 168 178 186 188C204 198 228 190 248 176" stroke="#e6c785" stroke-width="0.9" stroke-opacity="0.18"/>
        <!-- Cành mai thanh mảnh -->
        <path d="M265 118C228 134 192 146 154 176M198 148C186 130 172 122 158 118M218 138C222 118 230 105 242 96" stroke="#e6c785" stroke-width="1.2" stroke-linecap="round" stroke-opacity="0.22"/>
        <!-- Hoa mai cách điệu tối giản -->
        <g fill="#f6e7c1" fill-opacity="0.22">
            <circle cx="156" cy="117" r="3.2"/>
            <circle cx="151" cy="120" r="2.2"/>
            <circle cx="161" cy="120" r="2.2"/>
            <circle cx="154" cy="112" r="2.2"/>
            <circle cx="242" cy="95" r="3.5"/>
            <circle cx="237" cy="98" r="2.4"/>
            <circle cx="247" cy="98" r="2.4"/>
            <circle cx="195" cy="148" r="2.6"/>
        </g>
        <!-- Hạt ánh sáng vàng nhỏ -->
        <circle cx="180" cy="108" r="1.4" fill="#f6e7c1" fill-opacity="0.35"/>
        <circle cx="226" cy="162" r="1.6" fill="#e6c785" fill-opacity="0.3"/>
        <circle cx="136" cy="144" r="1.2" fill="#f6e7c1" fill-opacity="0.25"/>
        <defs>
            <linearGradient id="spCloudGrad" x1="0" y1="142" x2="260" y2="210" gradientUnits="userSpaceOnUse">
                <stop stop-color="#e6c785"/>
                <stop offset="1" stop-color="#9f1239" stop-opacity="0"/>
            </linearGradient>
        </defs>
    </svg>
    @endif
</aside>
