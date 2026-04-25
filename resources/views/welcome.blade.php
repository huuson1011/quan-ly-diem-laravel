<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý điểm sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4 text-primary fw-bold text-uppercase">Hệ thống quản lý điểm sinh viên</h2>

    {{-- Hiển thị thông báo thành công --}}
    @if(session('thong_bao'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill"></i> {{ session('thong_bao') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @foreach($danh_sach_sv as $sv)
        <div class="card shadow-sm mb-4 border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h4 class="mb-0 text-success">
                    <i class="bi bi-person-circle"></i> Sinh viên: <b>{{ $sv->ho_ten }}</b> 
                    <span class="badge bg-secondary fs-6 ms-2">{{ $sv->ma_sv }}</span>
                </h4>
                {{-- Nút gọi Modal Thêm Điểm --}}
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalThem{{ $sv->id }}">
                    <i class="bi bi-plus-lg"></i> Thêm điểm
                </button>
            </div>
            
            <div class="card-body">
                @if($sv->diems->count() > 0)
                    <table class="table table-bordered table-striped table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th width="50%">Môn học</th>
                                <th width="25%" class="text-center">Điểm số</th>
                                <th width="25%" class="text-center">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sv->diems as $diem)
                                <tr>
                                    <td>{{ $diem->ten_mon_hoc }}</td>
                                    <td class="text-center fw-bold text-primary">{{ number_format($diem->diem_so, 1) }}</td>
                                    <td class="text-center">
                                        {{-- Nút Sửa --}}
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalSua{{ $diem->id }}">
                                            <i class="bi bi-pencil-square"></i> Sửa
                                        </button>

                                        {{-- Nút Xóa (Dùng Form ẩn) --}}
                                        <form action="{{ route('diem.destroy', $diem->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa điểm môn này?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i> Xóa
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                                <div class="modal fade" id="modalSua{{ $diem->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('diem.update', $diem->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header bg-warning">
                                                    <h5 class="modal-title">Sửa điểm môn học</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label>Tên môn học:</label>
                                                        <input type="text" name="ten_mon_hoc" class="form-control" value="{{ $diem->ten_mon_hoc }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label>Điểm số:</label>
                                                        <input type="number" step="0.1" min="0" max="10" name="diem_so" class="form-control" value="{{ $diem->diem_so }}" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                                    <button type="submit" class="btn btn-warning">Cập nhật</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                        <tfoot class="table-warning fw-bold">
                            <tr>
                                <td class="text-end">ĐIỂM TRUNG BÌNH:</td>
                                <td colspan="2" class="text-center fs-5 text-danger">
                                    {{ number_format($sv->diems->avg('diem_so'), 2) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                @else
                    <div class="alert alert-warning mb-0">Sinh viên này chưa có điểm môn nào.</div>
                @endif
            </div>
        </div>

        <div class="modal fade" id="modalThem{{ $sv->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('diem.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="nguyen_huu_son_id" value="{{ $sv->id }}">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">Thêm điểm mới</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label>Tên môn học:</label>
                                <input type="text" name="ten_mon_hoc" class="form-control" placeholder="Nhập tên môn..." required>
                            </div>
                            <div class="mb-3">
                                <label>Điểm số:</label>
                                <input type="number" step="0.1" min="0" max="10" name="diem_so" class="form-control" placeholder="Nhập điểm (0-10)..." required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                            <button type="submit" class="btn btn-primary">Lưu điểm</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>