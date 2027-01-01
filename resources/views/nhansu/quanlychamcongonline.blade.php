@extends('admin.index')
@section('title')
    Chi tiết Chấm công Online
@endsection
@section('script_head')
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.dataTables.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection
@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0"><strong>Chi tiết Chấm công Online</strong></h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Trang chủ</a></li>
                            <li class="breadcrumb-item active">Nhân sự</li>
                            <li class="breadcrumb-item active">Chi tiết Chấm công Online</li>
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <div class="content">
            <div class="container-fluid">
                    <div>
                        <div class="card card-primary card-tabs">
                            <div class="card-header p-0 pt-1">
                                <ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#custom-tabs-one-home" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">
                                            Chi tiết Chấm công Online
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body">
                                <div class="tab-content" id="custom-tabs-one-tabContent">
                                    <div class="tab-pane fade show active" id="custom-tabs-one-home" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                        <div class="row">
                                             <div class="col-sm-2">
                                                <div class="form-group">
                                                    <label>Từ</label>
                                                    <input type="date" name="chonNgayOne" value="<?php echo Date('Y-m-d');?>" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-sm-2">
                                                <div class="form-group">
                                                    <label>Đến</label>
                                                    <input type="date" name="chonNgayTwo" value="<?php echo Date('Y-m-d');?>" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="form-group">
                                                    <label>Nhân viên</label>
                                                    <select name="nhanVien" id="nhanVien" class="form-control">
                                                        <option value="0">Tất cả</option>
                                                        @if(isset($users))
                                                            @foreach($users as $u)
                                                                <option value="{{$u->id}}">{{$u->name}} - {{$u->userDetail ? $u->userDetail->surname : ''}}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-1">
                                                <div class="form-group">
                                                    <label>&nbsp;</label><br/>
                                                    <button id="xemReport" type="button" class="btn btn-info btn-xs">XEM</button>
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="form-group">
                                                    <label>&nbsp;</label><br/>
                                                    <button id="xoaAnh" type="button" class="btn btn-warning btn-xs">GIẢI PHÓNG ẢNH ĐỆM</button>
                                                </div>
                                            </div>
                                        </div> 
                                        <hr>
                                        <button id="approveAll" class="btn btn-primary">PHÊ DUYỆT TẤT CẢ</button>&nbsp;&nbsp;<button id="testCode" style="display: none;">Test code</button><br>
                                        <i><strong class="text-danger">(Những lượt chấm công đã duyệt, từ chối duyệt sẽ được bỏ qua)</strong></i>
                                        <hr>                                                                                                               
                                        <h5>Tổng ảnh đệm: <span id="tongAnhDem" class="text-danger"></span></h5>
                                        <table id="dataTable" class="display" style="width:100%">
                                            <thead>
                                            <tr class="bg-cyan">
                                                <th>TT</th>
                                                <th>Mã NV</th>
                                                <th>Họ tên</th>    
                                                <th>Ngày chấm công</th>                                                
                                                <th>Buổi chấm công</th>
                                                <th>Loại chấm công</th>
                                                <th>Thời gian</th>
                                                <th>Hình ảnh</th>
                                                <th>Ghi chú</th>
                                                <th>Trạng thái</th>
                                                <th>Tác vụ</th>                                               
                                            </tr>
                                            </thead>
                                        </table>
                                    </div>                                    
                                </div>
                            </div>
                            <!-- /.card -->
                        </div>
                    </div>
            </div>
        </div>
        <!-- /.content -->
    </div>      

    @if(\Illuminate\Support\Facades\Auth::user()->hasRole('system') || \Illuminate\Support\Facades\Auth::user()->hasRole('hcns'))
    <!-- Modal Cập nhật Buổi / Loại Chấm công Online -->
    <div class="modal fade" id="editChamCongModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-secondary text-white">
                    <h5 class="modal-title font-weight-bold">Cập nhật Chấm công Online</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="editChamCongForm" autocomplete="off">
                    {{ csrf_field() }}
                    <input type="hidden" name="id" id="edit_cc_id">
                    <div class="modal-body">
                        <div class="form-group mb-2">
                            <label class="mb-1">Nhân viên</label>
                            <input type="text" id="edit_cc_nhanvien" class="form-control" readonly>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group mb-2">
                                    <label class="mb-1">Ngày chấm công</label>
                                    <input type="text" id="edit_cc_ngay" class="form-control" readonly>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group mb-2">
                                    <label class="mb-1">Thời gian</label>
                                    <input type="text" id="edit_cc_thoigian" class="form-control" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Buổi chấm công <span class="text-danger">*</span></label>
                                    <select name="buoichamcong" id="edit_cc_buoi" class="form-control" required>
                                        <option value="1">Sáng</option>
                                        <option value="2">Chiều</option>
                                        <option value="3">Tối</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Loại chấm công <span class="text-danger">*</span></label>
                                    <select name="loaichamcong" id="edit_cc_loai" class="form-control" required>
                                        <option value="1">Vào</option>
                                        <option value="2">Ra</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                        <button type="submit" id="btnSaveEditChamCong" class="btn btn-primary">Lưu cập nhật</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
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
    <!-- Below is plugin for datatables -->
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script>
        var Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2000,           // tăng lên 5000 ms = 5s
            timerProgressBar: true // (tùy chọn) hiển thị thanh tiến trình
        });

        // show data
        const canUpdateChamCong = {{ (\Illuminate\Support\Facades\Auth::user()->hasRole('system') || \Illuminate\Support\Facades\Auth::user()->hasRole('hcns')) ? 'true' : 'false' }};
        $(document).ready(function() {
            let from = $("input[name=chonNgayOne]").val();
            let to = $("input[name=chonNgayTwo]").val(); 
            let idUser = $("#nhanVien").val() || 0;
            var table = $('#dataTable').DataTable({
                // paging: false,    use to show all data
                responsive: true,
                deferRender: true, // chỉ tạo dòng (và tải ảnh) khi cần hiển thị
                dom: 'Blfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                ajax: "{{ url('management/nhansu/chamcongonline/getlist') }}" + '?from=' + from + "&to=" + to + "&idUser=" + idUser,
                "order": [
                    [ 1, 'desc' ]
                ],
                lengthMenu:  [5, 10, 25, 50, 75, 100 ],
                columns: [
                    {
                        "data": null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return row.stt || '';
                        }
                    },
                    { "data": "manv" },
                    { "data": "hoten" },
                    { "data": "ngaychamcong" },
                    {
                        "data": null,
                        render: function(data, type, row) {  
                            let buoichamcong = parseInt(row.buoichamcong);                          
                            switch(buoichamcong) {
                                case 1:
                                    return "<strong>Sáng</strong>";
                                case 2:
                                    return "<strong>Chiều</strong>";
                                case 3:
                                    return "<strong>Tối</strong>";
                                default:
                                    return "Khác";
                            }
                        }
                    },
                    {
                        "data": null,
                        render: function(data, type, row) { 
                            let loaichamcong = parseInt(row.loaichamcong);                             
                            switch(loaichamcong) {
                                case 1:
                                    return "<strong class='text-success'>Vào</strong>";
                                case 2:
                                    return "<strong class='text-pink'>Ra</strong>";
                                default:
                                    return "<strong>Khác</strong>";
                            }
                        }
                    },
                    { "data": "thoigianchamcong" },
                    {
                        "data": null,
                        render: function(data, type, row) {   
                        //   if (row.hinhAnh)                         
                        //     return "<img src='{{asset('upload/chamcongonline/')}}/"+row.hinhanh+"' alt='Ảnh đã xóa' style='width: 120px; max-width:120px;'/>";
                        //   else
                        //     return "<strong>None data</strong>";
                            return "<img loading='lazy' src='{{asset('upload/chamcongonline/')}}/"+row.hinhanh+"' alt='Ảnh đã xóa' style='width: 120px; max-width:120px;'/>";
                        }
                    },
                    {
                        "data": null,
                        render: function(data, type, row) {                          
                            if (row.isXoa == 1) {
                                return "<strong class='text-danger'>Đã xóa ảnh đệm</strong>";
                            } else {
                                return "<strong class='text-secondary'>Chưa xóa ảnh đệm</strong>";
                            }
                        }
                    },
                    {
                        "data": null,
                        render: function(data, type, row) { 
                            if (row.typeApprove == 0) {
                                return "<strong class='text-warning'>Chưa kiểm duyệt</strong>";
                            } else if (row.typeApprove == 1) {
                                return "<strong class='text-success'>Đã kiểm duyệt</strong>";
                            } else {
                                return "<strong class='text-danger'>Từ chối duyệt</strong>";
                            }
                        }
                    },
                    {
                        "data": null,
                        render: function(data, type, row) { 
                            if (row.typeApprove == 0) {
                                let btns = "<button id='approve' data-id='"+row.id+"' class='btn btn-info btn-sm'>Duyệt</button>&nbsp;&nbsp;"+
                                "&nbsp;<button id='notApprove' data-id='"+row.id+"' class='btn btn-warning btn-sm'>Không Duyệt</button>&nbsp;" +
                                "&nbsp;<button id='delete' data-id='"+row.id+"' class='btn btn-danger btn-sm'><span class='fas fa-times-circle'></span></button>";
                                if (canUpdateChamCong) {
                                    btns += "&nbsp;&nbsp;<button id='editChamCong' data-id='"+row.id+"' class='btn btn-secondary btn-sm'>Cập nhật</button>";
                                }
                                return btns;
                            } else {
                                return "<button id='revert' data-id='"+row.id+"' class='btn btn-primary btn-sm'>Hoàn trạng</button>";
                            }                         
                        }
                    }
                ]
            });
            table.on( 'order.dt search.dt', function () {
                // deferRender: dòng ở trang khác chưa có node nên lưu số thứ tự vào dữ liệu dòng
                table.rows({search:'applied', order:'applied'}).indexes().each( function (rowIdx, i) {
                    table.row(rowIdx).data().stt = i+1;
                    let cell = table.cell(rowIdx, 0).node();
                    if (cell) cell.innerHTML = i+1;
                } );
            } ).draw();
          
            $("#xemReport").click(function(){
                let from = $("input[name=chonNgayOne]").val();
                let to = $("input[name=chonNgayTwo]").val();               
                let idUser = $("#nhanVien").val() || 0;
                let urlpathcurrent = "{{ url('management/nhansu/chamcongonline/getlist') }}";
                table.ajax.url( urlpathcurrent + '?from=' + from + "&to=" + to + "&idUser=" + idUser).load();
            });

            $("#nhanVien").change(function(){
                $("#xemReport").click();
            });

            function autoLoadCounter() {
                // Gọi AJAX load lịch sử chấm công hôm nay
                $.ajax({
                    url: "{{url('management/nhansu/chamcongonline/loadsoluonganhdem/')}}",
                    type: "get",
                    dataType: "json",
                    success: function(response) {
                        if (response.code === 200) {
                            $("#tongAnhDem").text(response.counterAnhDem);
                        } else {
                            Toast.fire({ icon: 'error', title: "Lỗi tải!" });
                        }
                    },
                    error: function() {
                        Toast.fire({ icon: 'error', title: "Không thể tải!" });
                    }
                });
            }
            autoLoadCounter();

            // Mở Modal cập nhật Buổi / Loại chấm công
            if (canUpdateChamCong) {
                $(document).on('click', '#editChamCong', function() {
                    let rowData = table.row($(this).closest('tr')).data();
                    if (!rowData) {
                        let tr = $(this).closest('tr');
                        if (tr.hasClass('child')) {
                            rowData = table.row(tr.prev()).data();
                        }
                    }
                    if (!rowData) return;

                    $('#edit_cc_id').val(rowData.id);
                    $('#edit_cc_nhanvien').val((rowData.manv || '') + ' - ' + (rowData.hoten || ''));
                    $('#edit_cc_ngay').val(rowData.ngaychamcong || '');
                    $('#edit_cc_thoigian').val(rowData.thoigianchamcong || '');
                    $('#edit_cc_buoi').val(parseInt(rowData.buoichamcong));
                    $('#edit_cc_loai').val(parseInt(rowData.loaichamcong));
                    $('#editChamCongModal').modal('show');
                });

                $('#editChamCongForm').submit(function(e) {
                    e.preventDefault();
                    $.ajax({
                        url: "{{url('management/nhansu/chamcongonline/update')}}",
                        type: "post",
                        dataType: "json",
                        data: $(this).serialize(),
                        success: function(response) {
                            Toast.fire({
                                icon: response.type || 'info',
                                title: response.message
                            });
                            if (response.code == 200) {
                                $('#editChamCongModal').modal('hide');
                                table.ajax.reload(null, false);
                            }
                        },
                        error: function(xhr) {
                            let msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : "Không thể cập nhật lúc này!";
                            Toast.fire({
                                icon: 'error',
                                title: msg
                            });
                        }
                    });
                });
            }

            //Delete data
            $(document).on('click','#delete', function(){
                if(confirm('Bạn có chắc muốn xóa?')) {
                    $.ajax({
                        url: "{{url('management/nhansu/chamcongonline/delete/')}}",
                        type: "post",
                        dataType: "json",
                        data: {
                            "_token": "{{csrf_token()}}",
                            "id": $(this).data('id')
                        },
                        success: function(response) {
                            Toast.fire({
                                icon: response.type,
                                title: response.message
                            })
                            autoLoadCounter();
                            table.ajax.reload();
                        },
                        error: function() {
                            Toast.fire({
                                icon: 'warning',
                                title: "Không thể xóa lúc này!"
                            })
                        }
                    });
                }
            });
            // Xóa ảnh đệm
            $(document).one('click','#xoaAnh',function(e){
                if (confirm('Bạn có chắc muốn giải phóng ảnh đệm không?')) {
                    let from = $("input[name=chonNgayOne]").val();
                    let to = $("input[name=chonNgayTwo]").val();    
                    $.ajax({
                        url: "{{url('management/nhansu/chamcongonline/giaiphonganhdem/')}}" + '?from=' + from + "&to=" + to,
                        type: "post",
                        dataType: "json",
                        data: {
                            "_token": "{{csrf_token()}}"
                        },
                        success: function(response) {
                            Toast.fire({
                                icon: response.type,
                                title: response.message
                            })
                            autoLoadCounter();
                            table.ajax.reload();
                        },
                        error: function() {
                            Toast.fire({
                                icon: 'warning',
                                title: "Không thể xóa lúc này!"
                            })
                        }
                    });
                }                     
            });

            // Duyệt chấm công
            $(document).on('click','#approve',function(e){
                let idData = $(this).data('id');
                if (confirm('Xác nhận duyệt chấm công này?')) {  
                    $.ajax({
                        url: "{{url('management/nhansu/chamcongonline/approve/')}}",
                        type: "post",
                        dataType: "json",
                        data: {
                            "_token": "{{csrf_token()}}",
                            "id": idData
                        },
                        success: function(response) {
                            if (response.code == 200) {
                                Toast.fire({
                                    icon: response.type,
                                    title: response.message
                                })
                                $("#xemReport").click();
                            } else {
                                Toast.fire({
                                    icon: response.type,
                                    title: response.message
                                })
                            }
                        },
                        error: function() {
                            Toast.fire({
                                icon: 'warning',
                                title: "Không thể duyệt lúc này!"
                            })
                        }
                    });
                }                     
            });

            // Hoàn trạng
            $(document).on('click','#revert',function(e){
                let idData = $(this).data('id');
                if (confirm('Xác nhận hoàn trạng chấm công?')) {  
                    $.ajax({
                        url: "{{url('management/nhansu/chamcongonline/revert/')}}",
                        type: "post",
                        dataType: "json",
                        data: {
                            "_token": "{{csrf_token()}}",
                            "id": idData
                        },
                        success: function(response) {
                            if (response.code == 200) {
                                Toast.fire({
                                    icon: response.type,
                                    title: response.message
                                })
                                $("#xemReport").click();
                            } else {
                                Toast.fire({
                                    icon: response.type,
                                    title: response.message
                                })
                            }
                        },
                        error: function() {
                            Toast.fire({
                                icon: 'warning',
                                title: "Không thể duyệt lúc này!"
                            })
                        }
                    });
                }                     
            });

            // Không duyệt
            $(document).on('click','#notApprove',function(e){
                let idData = $(this).data('id');
                if (confirm('Xác nhận không duyệt chấm công này?')) {  
                    $.ajax({
                        url: "{{url('management/nhansu/chamcongonline/notapprove/')}}",
                        type: "post",
                        dataType: "json",
                        data: {
                            "_token": "{{csrf_token()}}",
                            "id": idData
                        },
                        success: function(response) {
                            if (response.code == 200) {
                                Toast.fire({
                                    icon: response.type,
                                    title: response.message
                                })
                                $("#xemReport").click();
                            } else {
                                Toast.fire({
                                    icon: response.type,
                                    title: response.message
                                })
                            }
                        },
                        error: function() {
                            Toast.fire({
                                icon: 'warning',
                                title: "Không thể duyệt lúc này!"
                            })
                        }
                    });
                }                     
            });

            // Không duyệt
            $(document).on('click','#approveAll',function(e){
                let from = $("input[name=chonNgayOne]").val();
                let to = $("input[name=chonNgayTwo]").val();   
                if (confirm('Xác nhận phê duyệt tất cả?\nLưu ý: Vui lòng kiểm tra thật kỹ trước khi thực hiện thao tác này!')) {  
                    $.ajax({
                        url: "{{url('management/nhansu/chamcongonline/approveall/')}}"+ '?from=' + from + "&to=" + to,
                        type: "post",
                        dataType: "json",
                        data: {
                            "_token": "{{csrf_token()}}"
                        },
                        success: function(response) {
                            if (response.code == 200) {
                                Toast.fire({
                                    icon: response.type,
                                    title: response.message
                                })
                                $("#xemReport").click();
                            } else {
                                Toast.fire({
                                    icon: response.type,
                                    title: response.message
                                })
                            }
                        },
                        error: function() {
                            Toast.fire({
                                icon: 'warning',
                                title: "Không thể duyệt lúc này!"
                            })
                        }
                    });
                }                     
            });

            // Test code
            $(document).on('click','#testCode',function(e){
                $.ajax({
                    url: "{{url('management/nhansu/chamcongonline/testcode/')}}",
                    type: "post",
                    dataType: "json",
                    data: {
                        "_token": "{{csrf_token()}}"
                    },
                    success: function(response) {
                        console.log(response);
                    },
                    error: function() {
                        Toast.fire({
                            icon: 'warning',
                            title: "Lỗi!"
                        })
                    }
                });                   
            });
        });
        
    </script>
@endsection
