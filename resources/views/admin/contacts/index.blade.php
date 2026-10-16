{{--
    Tin nhắn liên hệ: tin chưa đọc lên đầu, lọc đã đọc / chưa đọc, tìm theo tên, email, nội dung. · [TV4]
--}}
@extends('layouts.admin')

@section('title', 'Liên hệ')
@section('page_title', 'Liên hệ')

@section('content')
    <form method="GET" action="{{ route('admin.contacts.index') }}" class="admin-toolbar" role="search">
        <div class="admin-toolbar__field admin-toolbar__field--grow">
            <label for="filter-q" class="visually-hidden">Tìm tin nhắn</label>
            <input type="search" id="filter-q" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control" placeholder="Tìm theo tên, email hoặc nội dung">
        </div>
        <div class="admin-toolbar__field">
            <label for="filter-status" class="visually-hidden">Trạng thái</label>
            <select id="filter-status" name="status" class="form-select" onchange="this.form.submit()">
                <option value="">Tất cả</option>
                <option value="unread" @selected(($filters['status'] ?? '') === 'unread')>Chưa đọc</option>
                <option value="read" @selected(($filters['status'] ?? '') === 'read')>Đã đọc</option>
            </select>
        </div>
        <button type="submit" class="btn-bloom btn-bloom--sm">Lọc</button>
        @if ($filters !== [])
            <a href="{{ route('admin.contacts.index') }}" class="link-underline">Xóa bộ lọc</a>
        @endif
    </form>

    <div class="admin-card admin-card--flush">
        <div class="table-responsive">
            <table class="table admin-table table-hover">
                <thead>
                    <tr>
                        <th scope="col">Người gửi</th>
                        <th scope="col">Nội dung</th>
                        <th scope="col">Gửi lúc</th>
                        <th scope="col">Trạng thái</th>
                        <th scope="col" class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($contacts as $contact)
                        <tr @class(['is-unread-row' => ! $contact->is_read])>
                            <td>
                                <a href="{{ route('admin.contacts.show', $contact) }}" class="admin-entity__name">{{ $contact->name }}</a>
                                <small class="admin-muted d-block">{{ $contact->email }}{{ $contact->phone ? ' · '.$contact->phone : '' }}</small>
                            </td>
                            <td>{{ \Illuminate\Support\Str::limit($contact->message, 90) }}</td>
                            <td>{{ $contact->created_at->format('H:i d/m/Y') }}</td>
                            <td>
                                <span @class(['admin-badge', 'admin-badge--warning' => ! $contact->is_read, 'admin-badge--muted' => $contact->is_read])>
                                    {{ $contact->is_read ? 'Đã đọc' : 'Chưa đọc' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="admin-actions">
                                    <a href="{{ route('admin.contacts.show', $contact) }}" class="admin-icon-btn" aria-label="Xem tin của {{ $contact->name }}" title="Xem">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                    </a>
                                    @unless ($contact->is_read)
                                        <form method="POST" action="{{ route('admin.contacts.read', $contact) }}" class="admin-inline-form">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="admin-icon-btn" aria-label="Đánh dấu đã đọc tin của {{ $contact->name }}" title="Đánh dấu đã đọc">
                                                <i class="bi bi-check2-all" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    @endunless
                                    @include('admin.partials.delete-button', [
                                        'action' => route('admin.contacts.destroy', $contact),
                                        'confirm' => "Xóa tin nhắn của {$contact->name}?",
                                        'label' => "Xóa tin của {$contact->name}",
                                    ])
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="admin-muted">Không có tin nhắn nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="admin-pagination">
        {{ $contacts->links() }}
    </div>
@endsection
