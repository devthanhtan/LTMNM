{{--
    419: CSRF token hết hạn (để form mở quá lâu rồi mới gửi, hoặc session đã bị xóa) · [TV1]
--}}
@extends('errors.layout')

@section('code', '419')
@section('title', 'Phiên làm việc đã hết hạn')
@section('message', 'Để bảo vệ tài khoản của bạn, mỗi biểu mẫu chỉ có hiệu lực trong một khoảng thời gian. Bạn hãy tải lại trang rồi thử lại nhé.')

@section('actions')
    <a href="{{ url()->previous() }}" class="btn-bloom">Quay lại trang trước</a>
    <a href="{{ route('home') }}" class="btn-bloom btn-bloom--outline">Về trang chủ</a>
@endsection
