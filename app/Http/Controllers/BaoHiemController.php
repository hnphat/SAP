<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\GuestBaoHiem;
use Illuminate\Support\Facades\Auth;
use App\NhatKy;
use Carbon\Carbon;
use PhpOffice\PhpWord\TemplateProcessor;
use Excel;

use App\TypeCar;
use App\BaoHiemHopDong;
use App\User;
use App\Guest;

class BaoHiemController extends Controller
{
    //
    public function getGuestBaoHiemPanel() {
        $cars = TypeCar::all();
        return view('baohiem.khachhangbaohiem', compact('cars'));
    }

    public function getListGuestBaoHiem(Request $request) {
        $phone = trim($request->get('phone', ''));

        $query = GuestBaoHiem::select('guest_baohiem.*', 'd.surname as creator')
            ->leftJoin('users as u', 'u.id', '=', 'guest_baohiem.id_user_create')
            ->leftJoin('users_detail as d', 'd.id_user', '=', 'u.id');

        if ($phone !== '') {
            $query->where('guest_baohiem.dienThoai', 'like', '%' . $phone . '%');
        } else {
            $from = Carbon::parse($request->from)->startOfDay();
            $to = Carbon::parse($request->to)->endOfDay();
            $query->whereBetween('guest_baohiem.created_at', [$from, $to]);
        }

        $data = $query->orderBy('guest_baohiem.id', 'desc')->get();
            
        return response()->json([
            'type' => 'success',
            'message' => 'Đã tải danh sách khách hàng bảo hiểm!',
            'code' => 200,
            'data' => $data
        ]);
    }

    public function addGuestBaoHiem(Request $request) {
        if (empty($request->hoTen) || empty($request->dienThoai) || empty($request->diaChi)) {
            return response()->json([
                'type' => 'error',
                'message' => 'Vui lòng điền đầy đủ các thông tin bắt buộc!',
                'code' => 400
            ]);
        }

        // Kiểm tra định dạng số điện thoại (phải gồm 10 chữ số)
        if (!preg_match('/^[0-9]{10}$/', $request->dienThoai)) {
            return response()->json([
                'type' => 'warning',
                'message' => 'Số điện thoại không hợp lệ! Phải gồm 10 chữ số (Ví dụ: 0918222333).',
                'code' => 400
            ]);
        }

        // Kiểm tra trùng số điện thoại
        $check = GuestBaoHiem::where('dienThoai', $request->dienThoai)->exists();
        if ($check) {
            return response()->json([
                'type' => 'warning',
                'message' => 'Số điện thoại này đã tồn tại trong hệ thống! Vui lòng cập nhật các thông tin khác.',
                'code' => 400
            ]);
        }

        $guest = new GuestBaoHiem();
        $guest->hoTen = $request->hoTen;
        $guest->dienThoai = $request->dienThoai;
        $guest->mst = $request->mst;
        $guest->diaChi = $request->diaChi;
        $guest->bienSo = $request->bienSo;
        $guest->soKhung = $request->soKhung;
        $guest->soMay = $request->soMay;
        $guest->thongTinXe = $request->thongTinXe;
        $guest->taiXe = $request->taiXe;
        $guest->dienThoaiTaiXe = $request->dienThoaiTaiXe;
        $guest->id_user_create = Auth::user()->id;
        $guest->save();

        if ($guest) {
            // Ghi nhật ký hoạt động
            $nhatKy = new NhatKy();
            $nhatKy->id_user = Auth::user()->id;
            $nhatKy->thoiGian = Date("H:i:s");
            $nhatKy->chucNang = "Bảo hiểm - Khách hàng bảo hiểm";
            $nhatKy->noiDung = "Thêm mới khách hàng bảo hiểm: " . $guest->hoTen . " - SĐT: " . $guest->dienThoai;
            $nhatKy->ghiChu = Carbon::now();
            $nhatKy->save();

            return response()->json([
                'type' => 'success',
                'message' => 'Đã thêm khách hàng bảo hiểm mới thành công!',
                'code' => 200,
                'data' => $guest
            ]);
        }

        return response()->json([
            'type' => 'error',
            'message' => 'Lỗi hệ thống không thể thêm khách hàng bảo hiểm!',
            'code' => 500
        ]);
    }

    public function getGuestBaoHiemEdit(Request $request) {
        $guest = GuestBaoHiem::find($request->id);
        if ($guest) {
            if (!(Auth::user()->hasRole('system') || Auth::user()->hasRole('boss') || Auth::user()->hasRole('nv_baohiem') || $guest->id_user_create == Auth::user()->id)) {
                return response()->json([
                    'type' => 'error',
                    'message' => 'Bạn không có quyền chỉnh sửa khách hàng này!',
                    'code' => 403
                ]);
            }
            return response()->json([
                'type' => 'success',
                'message' => 'Đã tải thông tin khách hàng bảo hiểm!',
                'code' => 200,
                'data' => $guest
            ]);
        }
        return response()->json([
            'type' => 'error',
            'message' => 'Không tìm thấy thông tin khách hàng bảo hiểm!',
            'code' => 404
        ]);
    }

    public function updateGuestBaoHiem(Request $request) {
        if (empty($request->id) || empty($request->ehoTen) || empty($request->edienThoai) || empty($request->ediaChi)) {
            return response()->json([
                'type' => 'error',
                'message' => 'Vui lòng điền đầy đủ các thông tin bắt buộc!',
                'code' => 400
            ]);
        }

        $guest = GuestBaoHiem::find($request->id);
        if (!$guest) {
            return response()->json([
                'type' => 'error',
                'message' => 'Không tìm thấy thông tin khách hàng bảo hiểm!',
                'code' => 404
            ]);
        }

        if (!(Auth::user()->hasRole('system') || Auth::user()->hasRole('boss') || Auth::user()->hasRole('nv_baohiem') || $guest->id_user_create == Auth::user()->id)) {
            return response()->json([
                'type' => 'error',
                'message' => 'Bạn không có quyền chỉnh sửa khách hàng này!',
                'code' => 403
            ]);
        }

        // Kiểm tra định dạng số điện thoại (phải gồm 10 chữ số)
        if (!preg_match('/^[0-9]{10}$/', $request->edienThoai)) {
            return response()->json([
                'type' => 'warning',
                'message' => 'Số điện thoại không hợp lệ! Phải gồm 10 chữ số (Ví dụ: 0918222333).',
                'code' => 400
            ]);
        }

        // Kiểm tra trùng số điện thoại (ngoại trừ bản ghi hiện tại)
        $check = GuestBaoHiem::where('dienThoai', $request->edienThoai)->where('id', '!=', $request->id)->exists();
        if ($check) {
            return response()->json([
                'type' => 'warning',
                'message' => 'Số điện thoại này đã tồn tại cho một khách hàng khác! Vui lòng kiểm tra lại.',
                'code' => 400
            ]);
        }

        $guest->hoTen = $request->ehoTen;
        $guest->dienThoai = $request->edienThoai;
        $guest->mst = $request->emst;
        $guest->diaChi = $request->ediaChi;
        $guest->bienSo = $request->ebienSo;
        $guest->soKhung = $request->esoKhung;
        $guest->soMay = $request->esoMay;
        $guest->thongTinXe = $request->ethongTinXe;
        $guest->taiXe = $request->etaiXe;
        $guest->dienThoaiTaiXe = $request->edienThoaiTaiXe;
        $guest->save();

        // Ghi nhật ký hoạt động
        $nhatKy = new NhatKy();
        $nhatKy->id_user = Auth::user()->id;
        $nhatKy->thoiGian = Date("H:i:s");
        $nhatKy->chucNang = "Bảo hiểm - Khách hàng bảo hiểm";
        $nhatKy->noiDung = "Chỉnh sửa thông tin khách hàng bảo hiểm ID " . $guest->id . ": " . $guest->hoTen . " - SĐT: " . $guest->dienThoai;
        $nhatKy->ghiChu = Carbon::now();
        $nhatKy->save();

        return response()->json([
            'type' => 'success',
            'message' => 'Đã cập nhật thông tin khách hàng bảo hiểm thành công!',
            'code' => 200
        ]);
    }

    public function deleteGuestBaoHiem(Request $request) {
        if (!(Auth::user()->hasRole('system') || Auth::user()->hasRole('boss'))) {
            return response()->json([
                'type' => 'error',
                'message' => 'Bạn không có quyền xóa khách hàng bảo hiểm!',
                'code' => 403
            ]);
        }

        $guest = GuestBaoHiem::find($request->id);
        if ($guest) {
            $name = $guest->hoTen;
            $phone = $guest->dienThoai;
            $guest->delete();

            // Ghi nhật ký hoạt động
            $nhatKy = new NhatKy();
            $nhatKy->id_user = Auth::user()->id;
            $nhatKy->thoiGian = Date("H:i:s");
            $nhatKy->chucNang = "Bảo hiểm - Khách hàng bảo hiểm";
            $nhatKy->noiDung = "Xóa khách hàng bảo hiểm: " . $name . " - SĐT: " . $phone;
            $nhatKy->ghiChu = Carbon::now();
            $nhatKy->save();

            return response()->json([
                'type' => 'success',
                'message' => 'Đã xóa khách hàng bảo hiểm thành công!',
                'code' => 200
            ]);
        }

        return response()->json([
            'type' => 'error',
            'message' => 'Lỗi hệ thống không thể xóa khách hàng bảo hiểm hoặc khách hàng không tồn tại!',
            'code' => 500
        ]);
    }

    public function getHopDongBaoHiemPanel() {
        $jsonString = file_get_contents('upload/cauhinh/app.json');
        $data = json_decode($jsonString, true); 
        $cars = TypeCar::all();
        $guests = GuestBaoHiem::all();
        $sales = User::where('active', 1)
            ->with('userDetail')
            ->get()
            ->pluck('userDetail')
            ->filter()
            ->sortBy('surname', SORT_NATURAL | SORT_FLAG_CASE);
        return view('baohiem.hopdongbaohiem', compact('cars', 'guests', 'sales', 'data'));
    }

    public function getListHopDongBaoHiem(Request $request) {
        $from = Carbon::parse($request->from)->startOfDay();
        $to = Carbon::parse($request->to)->endOfDay();
        $searchType = $request->search_type === 'ngayHieuLuc' ? 'baohiem_hopdong.ngayHieuLuc' : 'baohiem_hopdong.created_at';
        
        $data = BaoHiemHopDong::select('baohiem_hopdong.*', 'g.hoTen as guest_name', 'g.dienThoai as guest_phone', 'd.surname as creator')
            ->leftJoin('guest_baohiem as g', 'g.id', '=', 'baohiem_hopdong.id_guest_baohiem')
            ->leftJoin('users as u', 'u.id', '=', 'baohiem_hopdong.id_user_create')
            ->leftJoin('users_detail as d', 'd.id_user', '=', 'u.id')
            ->whereBetween($searchType, [$from, $to])
            ->orderBy('baohiem_hopdong.id', 'desc')
            ->get();
            
        return response()->json([
            'type' => 'success',
            'message' => 'Đã tải danh sách hợp đồng bảo hiểm!',
            'code' => 200,
            'data' => $data
        ]);
    }

    public function getHopDongBaoHiemNeedCare(Request $request) {
        $monthsAdvance = (int) $request->get('months', 0);
        $targetDate = Carbon::now()->addMonths($monthsAdvance);
        $targetMonth = $targetDate->month;
        $targetYear = $targetDate->year;

        // Lấy danh sách số điện thoại trong guest_baohiem để đối chiếu
        $guestBaoHiemPhones = GuestBaoHiem::pluck('dienThoai')
            ->map(function($phone) {
                return preg_replace('/[^0-9]/', '', $phone);
            })
            ->filter()
            ->unique()
            ->toArray();

        // 1. Lấy dữ liệu từ bảng baohiem_hopdong
        $data = BaoHiemHopDong::select(
                'baohiem_hopdong.*', 
                'g.hoTen as guest_name', 
                'g.dienThoai as guest_phone', 
                'd.surname as creator_name',
                'u.name as creator_username'
            )
            ->leftJoin('guest_baohiem as g', 'g.id', '=', 'baohiem_hopdong.id_guest_baohiem')
            ->leftJoin('users as u', 'u.id', '=', 'baohiem_hopdong.id_user_create')
            ->leftJoin('users_detail as d', 'd.id_user', '=', 'u.id')
            ->whereMonth('baohiem_hopdong.ngayKetThuc', $targetMonth)
            ->whereYear('baohiem_hopdong.ngayKetThuc', $targetYear)
            ->orderBy('baohiem_hopdong.ngayKetThuc', 'asc')
            ->get();

        $result = [];
        foreach ($data as $row) {
            $creatorName = $row->creator_name ?: ($row->creator_username ?: '');
            $nguoiBan = $row->nvKinhDoanh ?: $creatorName;

            $result[] = [
                'stt' => 0, // Sẽ đánh lại stt tự tăng ở sau
                'guest_name' => $row->guest_name,
                'guest_phone' => $row->guest_phone,
                'is_duplicate' => false, // Dòng này là từ bảng baohiem_hopdong đã là hợp đồng nên không cần hiển thị trùng
                'loaiHinhBaoHiem' => $row->loaiHinhBaoHiem,
                'donViBaoHiem' => $row->donViBaoHiem,
                'ngayCap' => $row->ngayCap ? Carbon::parse($row->ngayCap)->format('Y-m-d') : '',
                'ngayKetThuc' => $row->ngayKetThuc ? Carbon::parse($row->ngayKetThuc)->format('Y-m-d') : '',
                'nguoiBan' => $nguoiBan,
                'nguoiTao' => $creatorName,
                'created_at' => $row->created_at ? Carbon::parse($row->created_at)->format('Y-m-d H:i:s') : ''
            ];
        }

        // 2. Lấy dữ liệu từ bảng guest
        $currentYear = Carbon::now()->year;
        $minYear = $currentYear - 2;

        $guestsData = Guest::select(
                'guest.*',
                'd.surname as creator_name',
                'u.name as creator_username'
            )
            ->leftJoin('users as u', 'u.id', '=', 'guest.id_user_create')
            ->leftJoin('users_detail as d', 'd.id_user', '=', 'u.id')
            ->where('guest.lenHopDong', 1)
            ->whereMonth('guest.created_at', $targetMonth)
            ->whereYear('guest.created_at', '>=', $minYear)
            ->orderBy('guest.created_at', 'asc')
            ->get();

        foreach ($guestsData as $row) {
            $creatorName = $row->creator_name ?: ($row->creator_username ?: '');
            
            // So khớp số điện thoại của guest xem đã tồn tại trong guest_baohiem chưa
            $cleanPhone = preg_replace('/[^0-9]/', '', $row->phone);
            $isDuplicate = in_array($cleanPhone, $guestBaoHiemPhones);

            $result[] = [
                'stt' => 0,
                'guest_name' => $row->name,
                'guest_phone' => $row->phone,
                'is_duplicate' => $isDuplicate,
                'loaiHinhBaoHiem' => 'KH mua xe',
                'donViBaoHiem' => 'KH mua xe',
                'ngayCap' => 'KH mua xe',
                'ngayKetThuc' => 'KH mua xe',
                'nguoiBan' => 'Chưa xác định',
                'nguoiTao' => $creatorName,
                'created_at' => $row->created_at ? Carbon::parse($row->created_at)->format('Y-m-d H:i:s') : ''
            ];
        }

        // Đánh lại số thứ tự tự tăng
        foreach ($result as $index => &$item) {
            $item['stt'] = $index + 1;
        }

        return response()->json([
            'type' => 'success',
            'message' => 'Đã tải danh sách khách hàng cần chăm sóc!',
            'code' => 200,
            'target_month_year' => $targetDate->format('m/Y'),
            'data' => $result
        ]);
    }

    public function addHopDongBaoHiem(Request $request) {
        if (empty($request->id_guest_baohiem) || empty($request->donViBaoHiem) || empty($request->loaiHinhBaoHiem) || empty($request->ngayKetThuc)) {
            return response()->json([
                'type' => 'error',
                'message' => 'Vui lòng điền đầy đủ các thông tin bắt buộc!',
                'code' => 400
            ]);
        }

        $hd = new BaoHiemHopDong();
        $hd->id_guest_baohiem = $request->id_guest_baohiem;
        $hd->donViBaoHiem = $request->donViBaoHiem;
        $hd->loaiHinhBaoHiem = $request->loaiHinhBaoHiem;
        $hd->tongPhi = $request->tongPhi ?? 0;
        $hd->giamGia = $request->giamGia ?? 0;
        $hd->loaiXe = $request->loaiXe;
        $hd->namSanXuat = $request->namSanXuat;
        $hd->giaTriXe = $request->giaTriXe ?? 0;
        $hd->ngayCap = $request->ngayCap;
        $hd->ngayHieuLuc = $request->ngayHieuLuc;
        $hd->ngayKetThuc = $request->ngayKetThuc;
        $hd->nvKinhDoanh = $request->nvKinhDoanh;
        $hd->id_user_create = Auth::user()->id;
        $hd->save();

        if ($hd) {
            // Ghi nhật ký hoạt động
            $nhatKy = new NhatKy();
            $nhatKy->id_user = Auth::user()->id;
            $nhatKy->thoiGian = Date("H:i:s");
            $nhatKy->chucNang = "Bảo hiểm - Hợp đồng bảo hiểm";
            $nhatKy->noiDung = "Thêm mới hợp đồng bảo hiểm cho khách hàng ID: " . $hd->id_guest_baohiem . " - Tổng phí: " . $hd->tongPhi;
            $nhatKy->ghiChu = Carbon::now();
            $nhatKy->save();

            return response()->json([
                'type' => 'success',
                'message' => 'Đã thêm hợp đồng bảo hiểm mới thành công!',
                'code' => 200
            ]);
        }

        return response()->json([
            'type' => 'error',
            'message' => 'Lỗi hệ thống không thể thêm hợp đồng bảo hiểm!',
            'code' => 500
        ]);
    }

    public function getHopDongBaoHiemEdit(Request $request) {
        $hd = BaoHiemHopDong::find($request->id);
        if ($hd) {
            $isAdmin = Auth::user()->hasRole('system') || Auth::user()->hasRole('boss');
            $isOwner = ($hd->id_user_create == Auth::user()->id);
            $isSettled = ($hd->soQuyetToan !== null && $hd->soQuyetToan !== '');

            if (!$isAdmin && !$isOwner) {
                return response()->json([
                    'type' => 'error',
                    'message' => 'Bạn không có quyền chỉnh sửa hợp đồng bảo hiểm này!',
                    'code' => 403
                ]);
            }
            if (!$isAdmin && $isSettled) {
                return response()->json([
                    'type' => 'error',
                    'message' => 'Đơn hàng đã tạo Quyết toán, bạn không có quyền chỉnh sửa!',
                    'code' => 403
                ]);
            }
            $guest = GuestBaoHiem::find($hd->id_guest_baohiem);
            return response()->json([
                'type' => 'success',
                'message' => 'Đã tải thông tin hợp đồng bảo hiểm!',
                'code' => 200,
                'data' => $hd,
                'guest' => $guest ? [
                    'bienSo' => $guest->bienSo,
                    'soKhung' => $guest->soKhung,
                    'soMay' => $guest->soMay,
                ] : null
            ]);
        }
        return response()->json([
            'type' => 'error',
            'message' => 'Không tìm thấy thông tin hợp đồng bảo hiểm!',
            'code' => 404
        ]);
    }

    public function updateHopDongBaoHiem(Request $request) {
        if (empty($request->id) || empty($request->eid_guest_baohiem) || empty($request->edonViBaoHiem) || empty($request->eloaiHinhBaoHiem) || empty($request->engayKetThuc)) {
            return response()->json([
                'type' => 'error',
                'message' => 'Vui lòng điền đầy đủ các thông tin bắt buộc!',
                'code' => 400
            ]);
        }

        $hd = BaoHiemHopDong::find($request->id);
        if (!$hd) {
            return response()->json([
                'type' => 'error',
                'message' => 'Không tìm thấy hợp đồng bảo hiểm!',
                'code' => 404
            ]);
        }

        $isAdmin = Auth::user()->hasRole('system') || Auth::user()->hasRole('boss');
        $isOwner = ($hd->id_user_create == Auth::user()->id);
        $isSettled = ($hd->soQuyetToan !== null && $hd->soQuyetToan !== '');

        if (!$isAdmin && !$isOwner) {
            return response()->json([
                'type' => 'error',
                'message' => 'Bạn không có quyền chỉnh sửa hợp đồng bảo hiểm này!',
                'code' => 403
            ]);
        }
        if (!$isAdmin && $isSettled) {
            return response()->json([
                'type' => 'error',
                'message' => 'Đơn hàng đã tạo Quyết toán, bạn không có quyền chỉnh sửa!',
                'code' => 403
            ]);
        }

        $hd->id_guest_baohiem = $request->eid_guest_baohiem;
        $hd->donViBaoHiem = $request->edonViBaoHiem;
        $hd->loaiHinhBaoHiem = $request->eloaiHinhBaoHiem;
        $hd->tongPhi = $request->etongPhi ?? 0;
        $hd->giamGia = $request->egiamGia ?? 0;
        $hd->loaiXe = $request->eloaiXe;
        $hd->namSanXuat = $request->enamSanXuat;
        $hd->giaTriXe = $request->egiaTriXe ?? 0;
        $hd->ngayCap = $request->engayCap;
        $hd->ngayHieuLuc = $request->engayHieuLuc;
        $hd->ngayKetThuc = $request->engayKetThuc;
        $hd->nvKinhDoanh = $request->envKinhDoanh;
        $hd->save();

        // Cập nhật thông tin xe của khách hàng (không bắt buộc)
        $guestNote = '';
        $guest = GuestBaoHiem::find($request->eid_guest_baohiem);
        if ($guest) {
            $newBienSo = trim((string) $request->ebienSo);
            $newSoKhung = trim((string) $request->esoKhung);
            $newSoMay = trim((string) $request->esoMay);

            $changes = [];
            if ((string) $guest->bienSo !== $newBienSo) {
                $guest->bienSo = $newBienSo;
                $changes[] = 'Biển số: ' . $newBienSo;
            }
            if ((string) $guest->soKhung !== $newSoKhung) {
                $guest->soKhung = $newSoKhung;
                $changes[] = 'Số khung: ' . $newSoKhung;
            }
            if ((string) $guest->soMay !== $newSoMay) {
                $guest->soMay = $newSoMay;
                $changes[] = 'Số máy: ' . $newSoMay;
            }

            if (!empty($changes)) {
                $guest->save();
                $guestNote = ' | Cập nhật KH (' . $guest->hoTen . '): ' . implode(', ', $changes);
            }
        }

        // Ghi nhật ký hoạt động
        $nhatKy = new NhatKy();
        $nhatKy->id_user = Auth::user()->id;
        $nhatKy->thoiGian = Date("H:i:s");
        $nhatKy->chucNang = "Bảo hiểm - Hợp đồng bảo hiểm";
        $nhatKy->noiDung = "Chỉnh sửa thông tin hợp đồng bảo hiểm ID " . $hd->id . $guestNote;
        $nhatKy->ghiChu = Carbon::now();
        $nhatKy->save();

        return response()->json([
            'type' => 'success',
            'message' => 'Đã cập nhật thông tin hợp đồng bảo hiểm thành công!',
            'code' => 200,
            'guest' => $guest ? [
                'id' => $guest->id,
                'bienSo' => $guest->bienSo,
                'soKhung' => $guest->soKhung,
                'soMay' => $guest->soMay,
            ] : null
        ]);
    }

    public function deleteHopDongBaoHiem(Request $request) {
        $hd = BaoHiemHopDong::find($request->id);
        if ($hd) {
            $isAdmin = Auth::user()->hasRole('system') || Auth::user()->hasRole('boss');
            $isOwner = ($hd->id_user_create == Auth::user()->id);
            $isSettled = ($hd->soQuyetToan !== null && $hd->soQuyetToan !== '');

            if (!$isAdmin && !$isOwner) {
                return response()->json([
                    'type' => 'error',
                    'message' => 'Bạn không có quyền xóa hợp đồng bảo hiểm này!',
                    'code' => 403
                ]);
            }
            if (!$isAdmin && $isSettled) {
                return response()->json([
                    'type' => 'error',
                    'message' => 'Đơn hàng đã tạo Quyết toán, bạn không có quyền xóa!',
                    'code' => 403
                ]);
            }

            $id = $hd->id;
            $hd->delete();

            // Ghi nhật ký hoạt động
            $nhatKy = new NhatKy();
            $nhatKy->id_user = Auth::user()->id;
            $nhatKy->thoiGian = Date("H:i:s");
            $nhatKy->chucNang = "Bảo hiểm - Hợp đồng bảo hiểm";
            $nhatKy->noiDung = "Xóa hợp đồng bảo hiểm ID: " . $id;
            $nhatKy->ghiChu = Carbon::now();
            $nhatKy->save();

            return response()->json([
                'type' => 'success',
                'message' => 'Đã xóa hợp đồng bảo hiểm thành công!',
                'code' => 200
            ]);
        }

        return response()->json([
            'type' => 'error',
            'message' => 'Lỗi hệ thống không thể xóa hợp đồng bảo hiểm hoặc hợp đồng không tồn tại!',
            'code' => 500
        ]);
    }

    public function importHopDongBaoHiem(Request $request) {
        if (!(Auth::user()->hasRole('system') || Auth::user()->hasRole('boss'))) {
            return response()->json([
                'type' => 'error',
                'message' => 'Bạn không có quyền thực hiện chức năng này!',
                'code' => 403
            ]);
        }

        if (!$request->hasFile('excel')) {
            return response()->json([
                'type' => 'error',
                'message' => 'Vui lòng chọn tệp Excel!',
                'code' => 400
            ]);
        }

        try {
            $theArray = Excel::toArray([], $request->file('excel'));
            if (empty($theArray) || empty($theArray[0]) || count($theArray[0]) < 2) {
                return response()->json([
                    'type' => 'error',
                    'message' => 'Tệp Excel trống hoặc không đúng cấu trúc!',
                    'code' => 400
                ]);
            }

            $rows = $theArray[0];
            $headers = $rows[0];
            
            // Map header names to column indices case-insensitively
            $headersMap = [];
            foreach ($headers as $index => $header) {
                if ($header !== null) {
                    $cleanHeader = mb_strtolower(trim($header), 'UTF-8');
                    $headersMap[$cleanHeader] = $index;
                }
            }

            // Verify essential headers
            $requiredHeaders = ['khách hàng', 'sđt', 'địa chỉ'];
            foreach ($requiredHeaders as $req) {
                if (!isset($headersMap[$req])) {
                    return response()->json([
                        'type' => 'error',
                        'message' => 'Tệp Excel thiếu cột bắt buộc: "' . $req . '". Vui lòng kiểm tra lại tệp mẫu!',
                        'code' => 400
                    ]);
                }
            }

            // Helper function to get values dynamically
            $getVal = function($row, $key) use ($headersMap) {
                $keyLower = mb_strtolower($key, 'UTF-8');
                if (isset($headersMap[$keyLower]) && isset($row[$headersMap[$keyLower]])) {
                    $val = $row[$headersMap[$keyLower]];
                    return $val !== null ? trim($val) : null;
                }
                return null;
            };

            // Date parsing helper
            $parseDate = function($val) {
                if (empty($val)) {
                    return null;
                }
                if (is_numeric($val)) {
                    try {
                        return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($val)->format('Y-m-d');
                    } catch (\Exception $e) {
                        // ignore
                    }
                }
                $val = trim($val);
                try {
                    if (preg_match('/^\d{1,2}[\/\-]\d{1,2}[\/\-]\d{4}$/', $val)) {
                        $separator = strpos($val, '/') !== false ? '/' : '-';
                        return \Carbon\Carbon::createFromFormat("d{$separator}m{$separator}Y", $val)->format('Y-m-d');
                    }
                    return \Carbon\Carbon::parse($val)->format('Y-m-d');
                } catch (\Exception $e) {
                    return null;
                }
            };

            // DateTime parsing helper
            $parseDateTime = function($val) {
                if (empty($val)) {
                    return now()->format('Y-m-d H:i:s');
                }
                if (is_numeric($val)) {
                    try {
                        return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($val)->format('Y-m-d H:i:s');
                    } catch (\Exception $e) {
                        // ignore
                    }
                }
                $val = trim($val);
                try {
                    if (preg_match('/^\d{1,2}[\/\-]\d{1,2}[\/\-]\d{4}( \d{1,2}:\d{1,2}(:\d{1,2})?)?$/', $val)) {
                        $parts = explode(' ', $val);
                        $datePart = $parts[0];
                        $timePart = isset($parts[1]) ? $parts[1] : '00:00:00';
                        $separator = strpos($datePart, '/') !== false ? '/' : '-';
                        return \Carbon\Carbon::createFromFormat("d{$separator}m{$separator}Y " . (substr_count($timePart, ':') == 1 ? 'H:i' : 'H:i:s'), $datePart . ' ' . $timePart)->format('Y-m-d H:i:s');
                    }
                    return \Carbon\Carbon::parse($val)->format('Y-m-d H:i:s');
                } catch (\Exception $e) {
                    return now()->format('Y-m-d H:i:s');
                }
            };

            // Clean numeric values helper
            $cleanNumeric = function($val) {
                if (empty($val)) {
                    return 0;
                }
                $cleaned = preg_replace('/[^0-9]/', '', $val);
                return (int)$cleaned;
            };

            $numRows = count($rows);
            $importedGuests = 0;
            $importedContracts = 0;

            \DB::beginTransaction();

            // STEP 1: Loop and insert guests
            for ($i = 1; $i < $numRows; $i++) {
                $row = $rows[$i];
                if (empty($row) || !isset($row[0])) {
                    continue;
                }

                $hoTen = $getVal($row, 'Khách hàng');
                $dienThoai = $getVal($row, 'SĐT');
                
                if (empty($hoTen) || empty($dienThoai)) {
                    continue;
                }

                // Clean phone number (leave only digits)
                $dienThoai = preg_replace('/[^0-9]/', '', $dienThoai);

                // Check if phone already exists
                $guestExists = GuestBaoHiem::where('dienThoai', $dienThoai)->exists();
                if (!$guestExists) {
                    // Create guest
                    $guest = new GuestBaoHiem();
                    $guest->hoTen = $hoTen;
                    $guest->dienThoai = $dienThoai;
                    $guest->diaChi = $getVal($row, 'Địa chỉ');
                    $guest->bienSo = $getVal($row, 'Biển số');
                    $guest->soKhung = $getVal($row, 'Số Khung');
                    
                    // ThongTinXe column: check if present, otherwise default to "Loại xe"
                    $thongTinXe = $getVal($row, 'Thông tin xe');
                    if (empty($thongTinXe)) {
                        $thongTinXe = $getVal($row, 'Loại xe');
                    }
                    $guest->thongTinXe = $thongTinXe;

                    // Match user creator
                    $creatorVal = $getVal($row, 'Người tạo');
                    $creatorId = Auth::user()->id;
                    if (!empty($creatorVal)) {
                        $userDetail = \DB::table('users_detail')
                            ->whereRaw('LOWER(surname) = ?', [mb_strtolower($creatorVal, 'UTF-8')])
                            ->first();
                        if ($userDetail) {
                            $creatorId = $userDetail->id_user;
                        } else {
                            $userObj = User::whereRaw('LOWER(name) = ?', [mb_strtolower($creatorVal, 'UTF-8')])->first();
                            if ($userObj) {
                                $creatorId = $userObj->id;
                            }
                        }
                    }
                    $guest->id_user_create = $creatorId;
                    
                    // Date created
                    $ngayTaoVal = $getVal($row, 'Ngày tạo');
                    if (!empty($ngayTaoVal)) {
                        $guest->created_at = $parseDateTime($ngayTaoVal);
                    }
                    
                    $guest->save();
                    $importedGuests++;
                }
            }

            // STEP 2: Loop and insert insurance contracts
            for ($i = 1; $i < $numRows; $i++) {
                $row = $rows[$i];
                if (empty($row)) continue;

                $dienThoai = $getVal($row, 'SĐT');
                if (empty($dienThoai)) continue;

                $dienThoai = preg_replace('/[^0-9]/', '', $dienThoai);

                // Find guest
                $guest = GuestBaoHiem::where('dienThoai', $dienThoai)->first();
                if (!$guest) {
                    continue;
                }

                $hd = new BaoHiemHopDong();
                $hd->id_guest_baohiem = $guest->id;
                $hd->donViBaoHiem = $getVal($row, 'Đơn vị bảo hiểm');
                $hd->loaiHinhBaoHiem = $getVal($row, 'Loại hình');
                $hd->tongPhi = $cleanNumeric($getVal($row, 'Tổng phí'));
                $hd->loaiXe = $getVal($row, 'Loại xe');
                $hd->namSanXuat = $getVal($row, 'Năm sản xuất');
                $hd->giaTriXe = $cleanNumeric($getVal($row, 'Giá trị xe'));
                
                $hd->ngayCap = $parseDate($getVal($row, 'Ngày cấp'));
                $hd->ngayHieuLuc = $parseDate($getVal($row, 'Hiệu lực'));
                $hd->ngayKetThuc = $parseDate($getVal($row, 'Kết thúc'));
                $hd->nvKinhDoanh = $getVal($row, 'Nhân viên KD');

                // Match user creator
                $creatorVal = $getVal($row, 'Người tạo');
                $creatorId = Auth::user()->id;
                if (!empty($creatorVal)) {
                    $userDetail = \DB::table('users_detail')
                        ->whereRaw('LOWER(surname) = ?', [mb_strtolower($creatorVal, 'UTF-8')])
                        ->first();
                    if ($userDetail) {
                        $creatorId = $userDetail->id_user;
                    } else {
                        $userObj = User::whereRaw('LOWER(name) = ?', [mb_strtolower($creatorVal, 'UTF-8')])->first();
                        if ($userObj) {
                            $creatorId = $userObj->id;
                        }
                    }
                }
                $hd->id_user_create = $creatorId;

                $ngayTaoVal = $getVal($row, 'Ngày tạo');
                if (!empty($ngayTaoVal)) {
                    $hd->created_at = $parseDateTime($ngayTaoVal);
                }

                $hd->save();
                $importedContracts++;
            }

            \DB::commit();

            // Log activity
            $nhatKy = new NhatKy();
            $nhatKy->id_user = Auth::user()->id;
            $nhatKy->thoiGian = Date("H:i:s");
            $nhatKy->chucNang = "Bảo hiểm - Hợp đồng bảo hiểm";
            $nhatKy->noiDung = "Nhập Excel: đã thêm " . $importedGuests . " khách hàng mới và " . $importedContracts . " hợp đồng bảo hiểm.";
            $nhatKy->ghiChu = Carbon::now();
            $nhatKy->save();

            return response()->json([
                'type' => 'success',
                'message' => 'Đã nhập thành công ' . $importedGuests . ' khách hàng mới và ' . $importedContracts . ' hợp đồng bảo hiểm!',
                'code' => 200
            ]);

        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json([
                'type' => 'error',
                'message' => 'Có lỗi xảy ra trong quá trình nhập Excel: ' . $e->getMessage(),
                'code' => 500
            ]);
        }
    }

    public function createSettlement(Request $request) {
        if (empty($request->selected_ids)) {
            return response()->json([
                'type' => 'error',
                'message' => 'Vui lòng chọn ít nhất một bản ghi từ danh sách dữ liệu để thực hiện tạo Quyết toán',
                'code' => 400
            ], 200);
        }

        $ids = explode(',', $request->selected_ids);
        $contracts = BaoHiemHopDong::whereIn('id', $ids)->get();

        if ($contracts->isEmpty()) {
            return response()->json([
                'type' => 'error',
                'message' => 'Không tìm thấy các đơn hàng bảo hiểm đã chọn!',
                'code' => 404
            ], 200);
        }

        // Kiểm tra tính đồng nhất của id_guest_baohiem, nvKinhDoanh, tháng/năm created_at và số quyết toán
        $guestId = null;
        $nvKinhDoanh = null;
        $yearMonth = null;
        $settledContracts = [];
        $unsettledContracts = [];

        foreach ($contracts as $contract) {
            if ($contract->soQuyetToan !== null && $contract->soQuyetToan !== '') {
                $settledContracts[] = $contract;
            } else {
                $unsettledContracts[] = $contract;
            }

            if ($guestId === null) {
                $guestId = $contract->id_guest_baohiem;
            } elseif ($guestId != $contract->id_guest_baohiem) {
                return response()->json([
                    'type' => 'error',
                    'message' => 'Các đơn hàng được chọn phải thuộc về cùng một khách hàng!',
                    'code' => 400
                ], 200);
            }

            $currentStaff = trim($contract->nvKinhDoanh ?? '');
            if ($nvKinhDoanh === null) {
                $nvKinhDoanh = $currentStaff;
            } elseif ($nvKinhDoanh !== $currentStaff) {
                return response()->json([
                    'type' => 'error',
                    'message' => 'Nhân viên kinh doanh của dữ liệu chọn đang khác nhau không thể tạo quyết toán',
                    'code' => 400
                ], 200);
            }

            $currentYM = Carbon::parse($contract->created_at)->format('Y-m');
            if ($yearMonth === null) {
                $yearMonth = $currentYM;
            } elseif ($yearMonth !== $currentYM) {
                return response()->json([
                    'type' => 'error',
                    'message' => 'Các đơn hàng được chọn phải được tạo trong cùng tháng/năm để đảm bảo đúng số Quyết toán!',
                    'code' => 400
                ], 200);
            }
        }

        if (count($unsettledContracts) === 0) {
            return response()->json([
                'type' => 'error',
                'message' => 'Dữ liệu vừa chọn đã tạo Quyết toán rồi vui lòng chọn dữ liệu chưa tạo quyết toán',
                'code' => 400
            ], 200);
        }

        $uniqueSeqs = array_values(array_unique(array_map(function($c) {
            return strval($c->soQuyetToan);
        }, $settledContracts)));

        if (count($uniqueSeqs) > 1) {
            return response()->json([
                'type' => 'error',
                'message' => 'Các đơn hàng đã chọn đang thuộc về nhiều số Quyết toán khác nhau, không thể gộp bổ sung!',
                'code' => 400
            ], 200);
        }

        // Lấy thông tin khách hàng
        $guest = GuestBaoHiem::find($guestId);
        if (!$guest) {
            return response()->json([
                'type' => 'error',
                'message' => 'Không tìm thấy thông tin khách hàng!',
                'code' => 404
            ], 200);
        }

        // Lấy thông tin created_at của dữ liệu có id cao nhất
        $maxIdContract = $contracts->sortByDesc('id')->first();
        $createdAt = Carbon::parse($maxIdContract->created_at);
        $ngay = $createdAt->format('d');
        $thang = $createdAt->format('m');
        $nam = $createdAt->format('Y');

        $yeuCau = $request->yeuCau;

        if (count($uniqueSeqs) === 1) {
            // Tạo bổ sung vào số quyết toán đã có
            $newSeq = (int)$uniqueSeqs[0];
            $soBG = 'QT' . str_pad($newSeq, 3, '0', STR_PAD_LEFT) . '-' . $nam . $thang;

            // Gán số quyết toán cho các đơn chưa có
            foreach ($unsettledContracts as $contract) {
                $contract->soQuyetToan = $newSeq;
                $contract->yeuCau = $yeuCau;
                $contract->save();
            }

            // Đồng bộ cập nhật yeuCau cho tất cả đơn hàng thuộc số quyết toán này trong tháng/năm
            BaoHiemHopDong::where('soQuyetToan', $newSeq)
                ->whereYear('created_at', $nam)
                ->whereMonth('created_at', $thang)
                ->update(['yeuCau' => $yeuCau]);

            // Lấy toàn bộ đơn hàng thuộc số quyết toán này để xuất file Word đầy đủ
            $contracts = BaoHiemHopDong::where('soQuyetToan', $newSeq)
                ->whereYear('created_at', $nam)
                ->whereMonth('created_at', $thang)
                ->orderBy('id', 'asc')
                ->get();

            $maxIdContract = $contracts->sortByDesc('id')->first();
            $createdAt = Carbon::parse($maxIdContract->created_at);
            $ngay = $createdAt->format('d');
            $thang = $createdAt->format('m');
            $nam = $createdAt->format('Y');
        } else {
            // Tạo quyết toán mới hoàn toàn: Tìm soQuyetToan cao nhất trong tháng và năm tương ứng
            $maxSeq = BaoHiemHopDong::whereYear('created_at', $nam)
                ->whereMonth('created_at', $thang)
                ->max('soQuyetToan');

            $newSeq = $maxSeq ? ($maxSeq + 1) : 1;
            $soBG = 'QT' . str_pad($newSeq, 3, '0', STR_PAD_LEFT) . '-' . $nam . $thang;

            foreach ($contracts as $contract) {
                $contract->soQuyetToan = $newSeq;
                $contract->yeuCau = $yeuCau;
                $contract->save();
            }
        }

        // Đường dẫn tệp template
        $templatePath = public_path('template/BAOHIEM/QUYETTOAN.docx');
        if (!file_exists($templatePath)) {
            return response()->json([
                'type' => 'error',
                'message' => 'Không tìm thấy tệp mẫu QUYETTOAN.docx tại thư mục public/template/BAOHIEM/',
                'code' => 404
            ], 200);
        }

        // Xử lý tạo tệp Word
        $templateProcessor = new TemplateProcessor($templatePath);

        // Dọn dẹp XML để loại bỏ các thẻ Word tự động chèn vào giữa các ký tự của placeholder
        $cleanXmlFunc = function($xml) {
            $xml = preg_replace('/<(?:w:proofErr|w:noProof)[^>]*?>/', '', $xml);
            return preg_replace_callback('/\$[^\{]*?\{([^\}]+)\}/', function($match) {
                return '${' . strip_tags($match[1]) . '}';
            }, $xml);
        };

        // Sử dụng Reflection để cập nhật các thuộc tính protected của TemplateProcessor
        $reflection = new \ReflectionClass($templateProcessor);
        
        $mainPartProp = $reflection->getProperty('tempDocumentMainPart');
        $mainPartProp->setAccessible(true);
        $mainPartProp->setValue($templateProcessor, $cleanXmlFunc($mainPartProp->getValue($templateProcessor)));

        $headersProp = $reflection->getProperty('tempDocumentHeaders');
        $headersProp->setAccessible(true);
        $headersProp->setValue($templateProcessor, array_map($cleanXmlFunc, $headersProp->getValue($templateProcessor)));

        $footersProp = $reflection->getProperty('tempDocumentFooters');
        $footersProp->setAccessible(true);
        $footersProp->setValue($templateProcessor, array_map($cleanXmlFunc, $footersProp->getValue($templateProcessor)));

        // Lấy người tạo từ đơn hàng có ID lớn nhất
        $creator = User::find($maxIdContract->id_user_create);
        $creatorName = '';
        if ($creator) {
            $creatorName = $creator->userDetail ? $creator->userDetail->surname : $creator->name;
        }

        // Người bán: nvKinhDoanh nếu không có sẽ lấy tên id_user_create
        $nguoiBan = $maxIdContract->nvKinhDoanh ?: $creatorName;

        // Đổ dữ liệu chung vào template
        $templateProcessor->setValues([
            'ngay' => $ngay,
            'thang' => $thang,
            'nam' => $nam,
            'soBG' => $soBG,
            'khachHang' => $guest->hoTen,
            'dienThoai' => $guest->dienThoai,
            'diaChi' => $guest->diaChi,
            'bienSo' => $guest->bienSo ?: '',
            'thongTinXe' => $guest->thongTinXe ?: '',
            'soKhung' => $guest->soKhung ?: '',
            'nguoiTao' => $creatorName,
            'nguoiBan' => $nguoiBan,
            'yeuCau' => $yeuCau ?: ''
        ]);

        // Đổ dữ liệu bảng
        $tt = "";
        $noiDung = "";
        $donGia = "";
        $chietKhau = "";
        $thanhTien = "";
        $tongCong = 0;

        $index = 1;
        foreach ($contracts as $c) {
            $thanhTienVal = $c->tongPhi - $c->giamGia;
            $tongCong += $thanhTienVal;

            $tt .= $index . '<w:br/>';
            $noiDung .= $c->loaiHinhBaoHiem . '<w:br/>';
            $donGia .= number_format($c->tongPhi) . '<w:br/>';
            $chietKhau .= number_format($c->giamGia) . '<w:br/>';
            $thanhTien .= number_format($thanhTienVal) . '<w:br/>';

            $index++;
        }

        // Loại bỏ thẻ <w:br/> ở dòng cuối để tránh khoảng trống thừa
        $tt = rtrim($tt, '<w:br/>');
        $noiDung = rtrim($noiDung, '<w:br/>');
        $donGia = rtrim($donGia, '<w:br/>');
        $chietKhau = rtrim($chietKhau, '<w:br/>');
        $thanhTien = rtrim($thanhTien, '<w:br/>');

        $templateProcessor->setValue('tt', $tt);
        $templateProcessor->setValue('noiDung', $noiDung);
        $templateProcessor->setValue('donGia', $donGia);
        $templateProcessor->setValue('chietKhau', $chietKhau);
        $templateProcessor->setValue('thanhTien', $thanhTien);

        // Tổng cộng & chữ
        $templateProcessor->setValue('tongCong', number_format($tongCong));

        // Chuyển tiền thành chữ
        $tienBangChuText = \HelpFunction::convert($tongCong);
        if ($tienBangChuText) {
            $tienBangChuText = trim($tienBangChuText);
            $firstChar = mb_substr($tienBangChuText, 0, 1, 'UTF-8');
            $rest = mb_substr($tienBangChuText, 1, null, 'UTF-8');
            $tienBangChu = mb_strtoupper($firstChar, 'UTF-8') . $rest . ' đồng';
        } else {
            $tienBangChu = 'Không đồng';
        }
        $templateProcessor->setValue('tienBangChu', $tienBangChu);

        // Lưu tệp tạm thời
        $tempDir = public_path('template/BAOHIEM');
        if (!file_exists($tempDir)) {
            mkdir($tempDir, 0755, true);
        }
        $fileName = 'Quyet_toan_BH_' . \HelpFunction::changeTitle($guest->hoTen) . '_' . date('YmdHis') . '.docx';
        $pathToSave = $tempDir . '/' . $fileName;
        $templateProcessor->saveAs($pathToSave);

        // Ghi nhật ký hệ thống
        $nhatKy = new NhatKy();
        $nhatKy->id_user = Auth::user()->id;
        $nhatKy->thoiGian = Date("H:i:s");
        $nhatKy->chucNang = "Bảo hiểm - Quyết toán";
        $nhatKy->noiDung = "Tạo Quyết toán " . $soBG . " cho khách hàng: " . $guest->hoTen;
        $nhatKy->ghiChu = Carbon::now();
        $nhatKy->save();

        // Download và tự động xóa file sau khi gởi đi
        return response()->download($pathToSave, $fileName)->deleteFileAfterSend(true);
    }

    public function duplicateHopDongBaoHiem(Request $request) {
        if (empty($request->id)) {
            return response()->json([
                'type' => 'error',
                'message' => 'Không xác định được đơn hàng cần nhân bản!',
                'code' => 400
            ]);
        }

        $hd = BaoHiemHopDong::find($request->id);
        if (!$hd) {
            return response()->json([
                'type' => 'error',
                'message' => 'Không tìm thấy hợp đồng bảo hiểm cần nhân bản!',
                'code' => 404
            ]);
        }

        // Nhân bản đối tượng hợp đồng
        $newHd = $hd->replicate();
        $newHd->soQuyetToan = null;
        $newHd->yeuCau = null;
        $newHd->id_user_create = Auth::user()->id;
        $newHd->created_at = Carbon::now();
        $newHd->updated_at = Carbon::now();
        $newHd->save();

        // Ghi nhật ký hệ thống
        $nhatKy = new NhatKy();
        $nhatKy->id_user = Auth::user()->id;
        $nhatKy->thoiGian = Date("H:i:s");
        $nhatKy->chucNang = "Bảo hiểm - Hợp đồng bảo hiểm";
        $nhatKy->noiDung = "Nhân bản hợp đồng bảo hiểm ID: " . $hd->id . " thành hợp đồng mới ID: " . $newHd->id;
        $nhatKy->ghiChu = Carbon::now();
        $nhatKy->save();

        return response()->json([
            'type' => 'success',
            'message' => 'Nhân bản đơn hàng bảo hiểm thành công!',
            'code' => 200
        ]);
    }

    public function printSettlement(Request $request) {
        if (empty($request->id)) {
            return response()->json([
                'type' => 'error',
                'message' => 'Không xác định được đơn hàng cần in quyết toán!',
                'code' => 400
            ], 200);
        }

        $baseContract = BaoHiemHopDong::find($request->id);
        if (!$baseContract) {
            return response()->json([
                'type' => 'error',
                'message' => 'Không tìm thấy đơn hàng bảo hiểm!',
                'code' => 404
            ], 200);
        }

        if ($baseContract->soQuyetToan === null || $baseContract->soQuyetToan === '') {
            return response()->json([
                'type' => 'error',
                'message' => 'Đơn hàng này chưa được tạo Quyết toán, không thể thực hiện in!',
                'code' => 400
            ], 200);
        }

        // Lấy tháng và năm tạo của hợp đồng gốc
        $createdAt = Carbon::parse($baseContract->created_at);
        $month = $createdAt->month;
        $year = $createdAt->year;

        // Truy vấn tất cả các hợp đồng có cùng soQuyetToan và cùng tháng/năm tạo
        $contracts = BaoHiemHopDong::where('soQuyetToan', $baseContract->soQuyetToan)
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->orderBy('id', 'asc')
            ->get();

        if ($contracts->isEmpty()) {
            return response()->json([
                'type' => 'error',
                'message' => 'Không tìm thấy các đơn hàng bảo hiểm cùng Quyết toán!',
                'code' => 404
            ], 200);
        }

        // Lấy thông tin khách hàng từ hợp đồng đầu tiên
        $guestId = $contracts->first()->id_guest_baohiem;
        $guest = GuestBaoHiem::find($guestId);
        if (!$guest) {
            return response()->json([
                'type' => 'error',
                'message' => 'Không tìm thấy thông tin khách hàng!',
                'code' => 404
            ], 200);
        }

        // Lấy thông tin ngày tháng từ hợp đồng có ID lớn nhất trong nhóm được chọn
        $maxIdContract = $contracts->sortByDesc('id')->first();
        $maxCreatedAt = Carbon::parse($maxIdContract->created_at);
        $ngay = $maxCreatedAt->format('d');
        $thang = $maxCreatedAt->format('m');
        $nam = $maxCreatedAt->format('Y');

        // Định dạng số quyết toán hiển thị: QT<xxx>-<YYYY><mm>
        $soBG = 'QT' . str_pad($baseContract->soQuyetToan, 3, '0', STR_PAD_LEFT) . '-' . $year . str_pad($month, 2, '0', STR_PAD_LEFT);

        // Đường dẫn tệp template
        $templatePath = public_path('template/BAOHIEM/QUYETTOAN.docx');
        if (!file_exists($templatePath)) {
            return response()->json([
                'type' => 'error',
                'message' => 'Không tìm thấy tệp mẫu QUYETTOAN.docx tại thư mục public/template/BAOHIEM/',
                'code' => 404
            ], 200);
        }

        // Xử lý tạo tệp Word
        $templateProcessor = new TemplateProcessor($templatePath);

        // Dọn dẹp XML để loại bỏ các thẻ Word tự động chèn vào giữa các ký tự của placeholder
        $cleanXmlFunc = function($xml) {
            $xml = preg_replace('/<(?:w:proofErr|w:noProof)[^>]*?>/', '', $xml);
            return preg_replace_callback('/\$[^\{]*?\{([^\}]+)\}/', function($match) {
                return '${' . strip_tags($match[1]) . '}';
            }, $xml);
        };

        // Sử dụng Reflection để cập nhật các thuộc tính protected của TemplateProcessor
        $reflection = new \ReflectionClass($templateProcessor);
        
        $mainPartProp = $reflection->getProperty('tempDocumentMainPart');
        $mainPartProp->setAccessible(true);
        $mainPartProp->setValue($templateProcessor, $cleanXmlFunc($mainPartProp->getValue($templateProcessor)));

        $headersProp = $reflection->getProperty('tempDocumentHeaders');
        $headersProp->setAccessible(true);
        $headersProp->setValue($templateProcessor, array_map($cleanXmlFunc, $headersProp->getValue($templateProcessor)));

        $footersProp = $reflection->getProperty('tempDocumentFooters');
        $footersProp->setAccessible(true);
        $footersProp->setValue($templateProcessor, array_map($cleanXmlFunc, $footersProp->getValue($templateProcessor)));

        // Lấy người tạo từ đơn hàng có ID lớn nhất
        $creator = User::find($maxIdContract->id_user_create);
        $creatorName = '';
        if ($creator) {
            $creatorName = $creator->userDetail ? $creator->userDetail->surname : $creator->name;
        }

        // Người bán: nvKinhDoanh nếu không có sẽ lấy tên id_user_create
        $nguoiBan = $maxIdContract->nvKinhDoanh ?: $creatorName;

        // Đổ dữ liệu chung vào template
        $templateProcessor->setValues([
            'ngay' => $ngay,
            'thang' => $thang,
            'nam' => $nam,
            'soBG' => $soBG,
            'khachHang' => $guest->hoTen,
            'dienThoai' => $guest->dienThoai,
            'diaChi' => $guest->diaChi,
            'bienSo' => $guest->bienSo ?: '',
            'thongTinXe' => $guest->thongTinXe ?: '',
            'soKhung' => $guest->soKhung ?: '',
            'nguoiTao' => $creatorName,
            'nguoiBan' => $nguoiBan,
            'yeuCau' => $baseContract->yeuCau ?: ''
        ]);

        // Đổ dữ liệu bảng
        $tt = "";
        $noiDung = "";
        $donGia = "";
        $chietKhau = "";
        $thanhTien = "";
        $tongCong = 0;

        $index = 1;
        foreach ($contracts as $c) {
            $thanhTienVal = $c->tongPhi - $c->giamGia;
            $tongCong += $thanhTienVal;

            $tt .= $index . '<w:br/>';
            $noiDung .= $c->loaiHinhBaoHiem . '<w:br/>';
            $donGia .= number_format($c->tongPhi) . '<w:br/>';
            $chietKhau .= number_format($c->giamGia) . '<w:br/>';
            $thanhTien .= number_format($thanhTienVal) . '<w:br/>';

            $index++;
        }

        // Loại bỏ thẻ <w:br/> ở dòng cuối để tránh khoảng trống thừa
        $tt = rtrim($tt, '<w:br/>');
        $noiDung = rtrim($noiDung, '<w:br/>');
        $donGia = rtrim($donGia, '<w:br/>');
        $chietKhau = rtrim($chietKhau, '<w:br/>');
        $thanhTien = rtrim($thanhTien, '<w:br/>');

        $templateProcessor->setValue('tt', $tt);
        $templateProcessor->setValue('noiDung', $noiDung);
        $templateProcessor->setValue('donGia', $donGia);
        $templateProcessor->setValue('chietKhau', $chietKhau);
        $templateProcessor->setValue('thanhTien', $thanhTien);

        // Tổng cộng & chữ
        $templateProcessor->setValue('tongCong', number_format($tongCong));

        // Chuyển tiền thành chữ
        $tienBangChuText = \HelpFunction::convert($tongCong);
        if ($tienBangChuText) {
            $tienBangChuText = trim($tienBangChuText);
            $firstChar = mb_substr($tienBangChuText, 0, 1, 'UTF-8');
            $rest = mb_substr($tienBangChuText, 1, null, 'UTF-8');
            $tienBangChu = mb_strtoupper($firstChar, 'UTF-8') . $rest . ' đồng';
        } else {
            $tienBangChu = 'Không đồng';
        }
        $templateProcessor->setValue('tienBangChu', $tienBangChu);

        // Lưu tệp tạm thời
        $tempDir = public_path('template/BAOHIEM');
        if (!file_exists($tempDir)) {
            mkdir($tempDir, 0755, true);
        }
        $fileName = 'In_Quyet_toan_BH_' . \HelpFunction::changeTitle($guest->hoTen) . '_' . date('YmdHis') . '.docx';
        $pathToSave = $tempDir . '/' . $fileName;
        $templateProcessor->saveAs($pathToSave);

        // Ghi nhật ký hệ thống
        $nhatKy = new NhatKy();
        $nhatKy->id_user = Auth::user()->id;
        $nhatKy->thoiGian = Date("H:i:s");
        $nhatKy->chucNang = "Bảo hiểm - Quyết toán";
        $nhatKy->noiDung = "In lại Quyết toán " . $soBG . " cho khách hàng: " . $guest->hoTen;
        $nhatKy->ghiChu = Carbon::now();
        $nhatKy->save();

        // Download và tự động xóa file sau khi gởi đi
        return response()->download($pathToSave, $fileName)->deleteFileAfterSend(true);
    }

    public function createQuote(Request $request) {
        if (empty($request->selected_ids)) {
            return response()->json([
                'type' => 'error',
                'message' => 'Vui lòng chọn ít nhất một bản ghi từ danh sách dữ liệu để thực hiện tạo Báo giá',
                'code' => 400
            ], 200);
        }

        $ids = explode(',', $request->selected_ids);
        $contracts = BaoHiemHopDong::whereIn('id', $ids)->get();

        if ($contracts->isEmpty()) {
            return response()->json([
                'type' => 'error',
                'message' => 'Không tìm thấy các đơn hàng bảo hiểm đã chọn!',
                'code' => 404
            ], 200);
        }

        // Kiểm tra tính đồng nhất của id_guest_baohiem và nvKinhDoanh (cho phép chọn dòng đã có soQuyetToan)
        $guestId = null;
        $nvKinhDoanh = null;
        foreach ($contracts as $contract) {
            if ($guestId === null) {
                $guestId = $contract->id_guest_baohiem;
            } elseif ($guestId != $contract->id_guest_baohiem) {
                return response()->json([
                    'type' => 'error',
                    'message' => 'Các đơn hàng được chọn phải thuộc về cùng một khách hàng!',
                    'code' => 400
                ], 200);
            }

            $currentStaff = trim($contract->nvKinhDoanh ?? '');
            if ($nvKinhDoanh === null) {
                $nvKinhDoanh = $currentStaff;
            } elseif ($nvKinhDoanh !== $currentStaff) {
                return response()->json([
                    'type' => 'error',
                    'message' => 'Nhân viên kinh doanh của dữ liệu chọn đang khác nhau không thể tạo báo giá',
                    'code' => 400
                ], 200);
            }
        }

        // Lấy thông tin khách hàng
        $guest = GuestBaoHiem::find($guestId);
        if (!$guest) {
            return response()->json([
                'type' => 'error',
                'message' => 'Không tìm thấy thông tin khách hàng!',
                'code' => 404
            ], 200);
        }

        // Lấy thông tin created_at của dữ liệu có id cao nhất
        $maxIdContract = $contracts->sortByDesc('id')->first();
        $createdAt = Carbon::parse($maxIdContract->created_at);
        $ngay = $createdAt->format('d');
        $thang = $createdAt->format('m');
        $nam = $createdAt->format('Y');

        // Số báo giá cố định dạng BG-YYYYMM (không lưu DB)
        $soBG = 'BG-' . $nam . $thang;
        $yeuCau = $request->yeuCau;

        // Đường dẫn tệp template
        $templatePath = public_path('template/BAOHIEM/BAOPHIBAOHIEM.docx');
        if (!file_exists($templatePath)) {
            return response()->json([
                'type' => 'error',
                'message' => 'Không tìm thấy tệp mẫu BAOPHIBAOHIEM.docx tại thư mục public/template/BAOHIEM/',
                'code' => 404
            ], 200);
        }

        // Xử lý tạo tệp Word
        $templateProcessor = new TemplateProcessor($templatePath);

        // Dọn dẹp XML để loại bỏ các thẻ Word tự động chèn vào giữa các ký tự của placeholder
        $cleanXmlFunc = function($xml) {
            $xml = preg_replace('/<(?:w:proofErr|w:noProof)[^>]*?>/', '', $xml);
            return preg_replace_callback('/\$[^\{]*?\{([^\}]+)\}/', function($match) {
                return '${' . strip_tags($match[1]) . '}';
            }, $xml);
        };

        // Sử dụng Reflection để cập nhật các thuộc tính protected của TemplateProcessor
        $reflection = new \ReflectionClass($templateProcessor);

        $mainPartProp = $reflection->getProperty('tempDocumentMainPart');
        $mainPartProp->setAccessible(true);
        $mainPartProp->setValue($templateProcessor, $cleanXmlFunc($mainPartProp->getValue($templateProcessor)));

        $headersProp = $reflection->getProperty('tempDocumentHeaders');
        $headersProp->setAccessible(true);
        $headersProp->setValue($templateProcessor, array_map($cleanXmlFunc, $headersProp->getValue($templateProcessor)));

        $footersProp = $reflection->getProperty('tempDocumentFooters');
        $footersProp->setAccessible(true);
        $footersProp->setValue($templateProcessor, array_map($cleanXmlFunc, $footersProp->getValue($templateProcessor)));

        // Lấy người tạo từ đơn hàng có ID lớn nhất
        $creator = User::find($maxIdContract->id_user_create);
        $creatorName = '';
        if ($creator) {
            $creatorName = $creator->userDetail ? $creator->userDetail->surname : $creator->name;
        }

        // Người bán: nvKinhDoanh nếu không có sẽ lấy tên id_user_create
        $nguoiBan = $maxIdContract->nvKinhDoanh ?: $creatorName;

        // Đổ dữ liệu chung vào template
        $templateProcessor->setValues([
            'ngay' => $ngay,
            'thang' => $thang,
            'nam' => $nam,
            'soBG' => $soBG,
            'khachHang' => $guest->hoTen,
            'dienThoai' => $guest->dienThoai,
            'diaChi' => $guest->diaChi,
            'bienSo' => $guest->bienSo ?: '',
            'thongTinXe' => $guest->thongTinXe ?: '',
            'soKhung' => $guest->soKhung ?: '',
            'nguoiTao' => $creatorName,
            'nguoiBan' => $nguoiBan,
            'yeuCau' => $yeuCau ?: ''
        ]);

        // Đổ dữ liệu bảng
        $tt = "";
        $noiDung = "";
        $donGia = "";
        $chietKhau = "";
        $thanhTien = "";
        $tongCong = 0;

        $index = 1;
        foreach ($contracts as $c) {
            $thanhTienVal = $c->tongPhi - $c->giamGia;
            $tongCong += $thanhTienVal;

            $tt .= $index . '<w:br/>';
            $noiDung .= $c->loaiHinhBaoHiem . '<w:br/>';
            $donGia .= number_format($c->tongPhi) . '<w:br/>';
            $chietKhau .= number_format($c->giamGia) . '<w:br/>';
            $thanhTien .= number_format($thanhTienVal) . '<w:br/>';

            $index++;
        }

        // Loại bỏ thẻ <w:br/> ở dòng cuối để tránh khoảng trống thừa
        $tt = rtrim($tt, '<w:br/>');
        $noiDung = rtrim($noiDung, '<w:br/>');
        $donGia = rtrim($donGia, '<w:br/>');
        $chietKhau = rtrim($chietKhau, '<w:br/>');
        $thanhTien = rtrim($thanhTien, '<w:br/>');

        $templateProcessor->setValue('tt', $tt);
        $templateProcessor->setValue('noiDung', $noiDung);
        $templateProcessor->setValue('donGia', $donGia);
        $templateProcessor->setValue('chietKhau', $chietKhau);
        $templateProcessor->setValue('thanhTien', $thanhTien);

        // Tổng cộng & chữ
        $templateProcessor->setValue('tongCong', number_format($tongCong));

        // Chuyển tiền thành chữ
        $tienBangChuText = \HelpFunction::convert($tongCong);
        if ($tienBangChuText) {
            $tienBangChuText = trim($tienBangChuText);
            $firstChar = mb_substr($tienBangChuText, 0, 1, 'UTF-8');
            $rest = mb_substr($tienBangChuText, 1, null, 'UTF-8');
            $tienBangChu = mb_strtoupper($firstChar, 'UTF-8') . $rest . ' đồng';
        } else {
            $tienBangChu = 'Không đồng';
        }
        $templateProcessor->setValue('tienBangChu', $tienBangChu);

        // Lưu tệp tạm thời
        $tempDir = public_path('template/BAOHIEM');
        if (!file_exists($tempDir)) {
            mkdir($tempDir, 0755, true);
        }
        $fileName = 'Bao_gia_BH_' . \HelpFunction::changeTitle($guest->hoTen) . '_' . date('YmdHis') . '.docx';
        $pathToSave = $tempDir . '/' . $fileName;
        $templateProcessor->saveAs($pathToSave);

        // Ghi nhật ký hệ thống
        $nhatKy = new NhatKy();
        $nhatKy->id_user = Auth::user()->id;
        $nhatKy->thoiGian = Date("H:i:s");
        $nhatKy->chucNang = "Bảo hiểm - Báo giá";
        $nhatKy->noiDung = "Tạo Báo giá " . $soBG . " cho khách hàng: " . $guest->hoTen;
        $nhatKy->ghiChu = Carbon::now();
        $nhatKy->save();

        // Download và tự động xóa file sau khi gởi đi
        return response()->download($pathToSave, $fileName)->deleteFileAfterSend(true);
    }
}

