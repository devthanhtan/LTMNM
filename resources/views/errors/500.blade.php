{{--
    500: lỗi phía server. Chỉ hiện khi APP_DEBUG=false; lúc phát triển (APP_DEBUG=true) Laravel hiện trang
    báo lỗi chi tiết thay vì trang này. · [TV1]
--}}
@extends('errors.layout')

@section('code', '500')
@section('title', 'Bloomie đang gặp chút trục trặc')
@section('message', 'Lỗi đã được ghi lại để nhóm kỹ thuật xử lý. Bạn thử tải lại trang sau ít phút nhé, xin lỗi vì sự bất tiện này.')
