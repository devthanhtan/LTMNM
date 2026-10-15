{{--
    429: gửi quá nhiều request trong thời gian ngắn (middleware throttle, VD form liên hệ) · [TV1]
    Header Retry-After cho biết bao nhiêu giây nữa được thử lại.
--}}
@extends('errors.layout')

@php
    $retryAfter = isset($exception) && method_exists($exception, 'getHeaders')
        ? (int) ($exception->getHeaders()['Retry-After'] ?? 60)
        : 60;
@endphp

@section('code', '429')
@section('title', 'Bạn thao tác hơi nhanh')
@section('message', "Bloomie tạm dừng một chút để bảo vệ hệ thống khỏi thư rác. Bạn thử lại sau khoảng {$retryAfter} giây nhé.")
