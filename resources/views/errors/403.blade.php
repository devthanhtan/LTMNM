{{--
    403: đã đăng nhập nhưng không đủ quyền (khách vào /admin, xem đơn của người khác) · [TV1]
    Nếu code gọi abort(403, 'lý do') thì hiện lý do đó; thông báo mặc định tiếng Anh của Laravel thì thay bằng câu tiếng Việt.
--}}
@extends('errors.layout')

@php
    $reason = isset($exception) ? $exception->getMessage() : null;
    $isDefaultMessage = blank($reason) || $reason === 'This action is unauthorized.';
@endphp

@section('code', '403')
@section('title', 'Bạn không có quyền truy cập')
@section('message', $isDefaultMessage ? 'Trang này dành cho tài khoản có quyền khác. Nếu bạn nghĩ đây là nhầm lẫn, hãy liên hệ Bloomie để được hỗ trợ.' : $reason)
