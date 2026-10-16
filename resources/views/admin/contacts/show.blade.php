{{--
    Xem một tin nhắn liên hệ · [TV4]
    Trả lời bằng link mailto: mở ứng dụng email của máy với sẵn địa chỉ và tiêu đề.
--}}
@extends('layouts.admin')

@section('title', "Tin nhắn của {$contact->name}")
@section('page_title', "Tin nhắn của {$contact->name}")

@section('page_actions')
    @include('admin.partials.delete-button', [
        'action' => route('admin.contacts.destroy', $contact),
        'confirm' => "Xóa tin nhắn của {$contact->name}?",
        'label' => "Xóa tin của {$contact->name}",
    ])
@endsection

@section('content')
    <div class="order-admin">
        <div class="order-admin__main">
            <article class="admin-card contact-message">
                <div class="admin-card__head">
                    <h2 class="admin-card__title">Nội dung</h2>
                    <span @class(['admin-badge', 'admin-badge--warning' => ! $contact->is_read, 'admin-badge--muted' => $contact->is_read])>
                        {{ $contact->is_read ? 'Đã đọc' : 'Chưa đọc' }}
                    </span>
                </div>
                {{-- nl2br(e(...)): escape trước rồi mới đổi xuống dòng thành <br>, nội dung khách gửi không thể chèn mã HTML --}}
                <p class="contact-message__body">{!! nl2br(e($contact->message)) !!}</p>
            </article>
        </div>

        <aside class="order-admin__side">
            <section class="admin-card">
                <h2 class="admin-card__title">Người gửi</h2>
                <dl class="order-info">
                    <div><dt>Họ tên</dt><dd>{{ $contact->name }}</dd></div>
                    <div><dt>Email</dt><dd>{{ $contact->email }}</dd></div>
                    <div><dt>Số điện thoại</dt><dd>{{ $contact->phone ?? 'Không để lại' }}</dd></div>
                    <div><dt>Gửi lúc</dt><dd>{{ $contact->created_at->format('H:i d/m/Y') }}</dd></div>
                </dl>

                <div class="status-actions">
                    <a href="mailto:{{ $contact->email }}?subject={{ rawurlencode('Bloomie phản hồi tin nhắn của bạn') }}" class="btn-bloom btn-bloom--block btn-bloom--sm">
                        <i class="bi bi-reply" aria-hidden="true"></i> Trả lời qua email
                    </a>
                    @unless ($contact->is_read)
                        <form method="POST" action="{{ route('admin.contacts.read', $contact) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-bloom btn-bloom--outline btn-bloom--block btn-bloom--sm">Đánh dấu đã đọc</button>
                        </form>
                    @endunless
                    <a href="{{ route('admin.contacts.index') }}" class="link-underline">Quay lại danh sách</a>
                </div>
            </section>
        </aside>
    </div>
@endsection
