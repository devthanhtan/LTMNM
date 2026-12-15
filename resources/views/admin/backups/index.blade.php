{{--
    Sao lưu và phục hồi dữ liệu /admin/sao-luu · [TV4]
    Phía trên: tạo bản sao lưu, tải file .sql từ máy lên. Phía dưới: danh sách file trong storage/app/private/backups
    với nút Tải về, Phục hồi, Xóa. Nút Phục hồi và Xóa đều hỏi lại bằng confirm() trước khi gửi form.
--}}
@extends('layouts.admin')

@section('title', 'Sao lưu dữ liệu')
@section('page_title', 'Sao lưu dữ liệu')

@section('content')
    <div class="backup-actions">
        <section class="admin-card" aria-labelledby="createBackupTitle">
            <h2 class="admin-card__title" id="createBackupTitle">Tạo bản sao lưu</h2>
            <p class="admin-muted">Ghi toàn bộ dữ liệu hiện tại (sản phẩm, đơn hàng, tài khoản...) ra một file .sql. Nên tải file về máy để cất giữ.</p>
            <form method="POST" action="{{ route('admin.backups.store') }}">
                @csrf
                <button type="submit" class="btn-bloom btn-bloom--sm">
                    <i class="bi bi-database-down" aria-hidden="true"></i> Tạo bản sao lưu ngay
                </button>
            </form>
        </section>

        <section class="admin-card" aria-labelledby="uploadBackupTitle">
            <h2 class="admin-card__title" id="uploadBackupTitle">Tải file .sql lên</h2>
            <p class="admin-muted">VD file database/bloomie.sql của nhóm hoặc bản đã tải về trước đó. File chỉ được thêm vào danh sách, chưa thay dữ liệu.</p>
            {{-- enctype multipart/form-data: bắt buộc để trình duyệt gửi được file --}}
            <form method="POST" action="{{ route('admin.backups.upload') }}" enctype="multipart/form-data" class="backup-upload">
                @csrf
                <label for="backupFile" class="visually-hidden">Chọn file .sql</label>
                <input type="file" id="backupFile" name="backup_file" accept=".sql" @class(['form-control', 'is-invalid' => $errors->has('backup_file')]) required>
                <button type="submit" class="btn-bloom btn-bloom--outline btn-bloom--sm">Tải lên</button>
            </form>
            @error('backup_file')
                <p class="field__error">{{ $message }}</p>
            @enderror
        </section>
    </div>

    <x-alert type="warning" class="backup-warning">
        <strong>Phục hồi sẽ thay toàn bộ dữ liệu hiện tại bằng dữ liệu trong file.</strong>
        Trước khi phục hồi, Bloomie tự tạo một bản tên bắt đầu bằng “truoc-phuc-hoi” để bạn quay lại được.
        Nếu file không có tài khoản quản trị bạn đang dùng, bạn sẽ bị đăng xuất ở lần tải trang kế tiếp.
    </x-alert>

    <div class="admin-card admin-card--flush">
        <div class="table-responsive">
            <table class="table admin-table table-hover">
                <thead>
                    <tr>
                        <th scope="col">File</th>
                        <th scope="col" class="text-end">Dung lượng</th>
                        <th scope="col">Tạo lúc</th>
                        <th scope="col" class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($backups as $backup)
                        <tr>
                            <td><code class="admin-code">{{ $backup['name'] }}</code></td>
                            <td class="text-end">{{ number_format(max(1, round($backup['size'] / 1024)), 0, ',', '.') }} KB</td>
                            <td>{{ date('H:i d/m/Y', $backup['time']) }}</td>
                            <td class="text-end">
                                <div class="admin-actions">
                                    <a href="{{ route('admin.backups.download', $backup['name']) }}" class="admin-icon-btn" aria-label="Tải về {{ $backup['name'] }}" title="Tải về máy">
                                        <i class="bi bi-download" aria-hidden="true"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.backups.restore', $backup['name']) }}" class="admin-inline-form"
                                        data-confirm="Phục hồi cơ sở dữ liệu từ file {{ $backup['name'] }}?"
                                        data-confirm-title="Phục hồi sao lưu"
                                        data-confirm-note="Toàn bộ dữ liệu hiện tại sẽ bị thay thế bằng nội dung của file sao lưu này."
                                        data-confirm-ok="Phục hồi ngay"
                                        data-confirm-danger="1">
                                        @csrf
                                        <button type="submit" class="btn-bloom btn-bloom--outline btn-bloom--sm">Phục hồi</button>
                                    </form>
                                    @include('admin.partials.delete-button', [
                                        'action' => route('admin.backups.destroy', $backup['name']),
                                        'confirm' => "Xóa file {$backup['name']}? Xóa rồi thì không phục hồi từ file này được nữa.",
                                        'label' => "Xóa {$backup['name']}",
                                    ])
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="admin-muted">Chưa có bản sao lưu nào. Bấm “Tạo bản sao lưu ngay” để tạo bản đầu tiên.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
