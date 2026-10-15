{{-- 404: không tìm thấy trang hoặc sản phẩm (VD gõ sai slug) · [TV1] --}}
@extends('errors.layout')

@section('code', '404')
@section('title', 'Không tìm thấy trang')
@section('message', 'Trang bạn tìm có thể đã đổi địa chỉ hoặc không còn tồn tại. Cùng quay lại khám phá những thiết kế xinh xắn khác của Bloomie nhé.')
