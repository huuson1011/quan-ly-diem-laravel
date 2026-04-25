<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\NguyenHuuSon;
use App\Models\Diem;

// 1. Hiển thị danh sách (Read)
Route::get('/', function () {
    $danh_sach_sv = NguyenHuuSon::with('diems')->get();
    return view('welcome', compact('danh_sach_sv'));
});

// 2. Thêm điểm mới (Create)
Route::post('/thêm-diem', function (Request $request) {
    Diem::create([
        'nguyen_huu_son_id' => $request->nguyen_huu_son_id,
        'ten_mon_hoc' => $request->ten_mon_hoc,
        'diem_so' => $request->diem_so
    ]);
    return back()->with('thong_bao', 'Đã thêm điểm thành công!');
})->name('diem.store');

// 3. Cập nhật điểm (Update)
Route::put('/sua-diem/{id}', function (Request $request, $id) {
    $diem = Diem::findOrFail($id);
    $diem->update([
        'ten_mon_hoc' => $request->ten_mon_hoc,
        'diem_so' => $request->diem_so
    ]);
    return back()->with('thong_bao', 'Đã cập nhật điểm thành công!');
})->name('diem.update');

// 4. Xóa điểm (Delete)
Route::delete('/xoa-diem/{id}', function ($id) {
    Diem::findOrFail($id)->delete();
    return back()->with('thong_bao', 'Đã xóa điểm thành công!');
})->name('diem.destroy');