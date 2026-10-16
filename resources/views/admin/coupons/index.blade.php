{{--
    Danh sách mã giảm giá · [TV4]
    Cột "Tình trạng" tính ngay từ dữ liệu của mã (không truy vấn thêm): đã tắt, chưa bắt đầu, hết hạn, hết lượt, đang áp dụng.
--}}
@extends('layouts.admin')

@section('title', 'Mã giảm giá')
@section('page_title', 'Mã giảm giá')

@section('page_actions')
    <a href="{{ route('admin.coupons.create') }}" class="btn-bloom btn-bloom--sm">
        <i class="bi bi-plus-lg" aria-hidden="true"></i> Tạo mã mới
    </a>
@endsection

@section('content')
    <div class="admin-card admin-card--flush">
        <div class="table-responsive">
            <table class="table admin-table table-hover">
                <thead>
                    <tr>
                        <th scope="col">Mã</th>
                        <th scope="col">Mức giảm</th>
                        <th scope="col">Điều kiện</th>
                        <th scope="col" class="text-center">Đã dùng</th>
                        <th scope="col">Thời hạn</th>
                        <th scope="col">Tình trạng</th>
                        <th scope="col" class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($coupons as $coupon)
                        @php
                            // Tình trạng của mã: xét lần lượt, gặp điều kiện đầu tiên đúng thì dừng
                            if (! $coupon->is_active) {
                                $stateLabel = 'Đã tắt';
                                $stateTone = 'muted';
                            } elseif ($coupon->starts_at !== null && $coupon->starts_at->isFuture()) {
                                $stateLabel = 'Chưa bắt đầu';
                                $stateTone = 'warning';
                            } elseif ($coupon->expires_at !== null && $coupon->expires_at->isPast()) {
                                $stateLabel = 'Hết hạn';
                                $stateTone = 'muted';
                            } elseif (! $coupon->hasUsesLeft()) {
                                $stateLabel = 'Hết lượt';
                                $stateTone = 'muted';
                            } else {
                                $stateLabel = 'Đang áp dụng';
                                $stateTone = 'success';
                            }

                            $orderCount = (int) ($orderCounts[$coupon->id] ?? 0);
                        @endphp
                        <tr>
                            <td><code class="admin-code admin-code--coupon">{{ $coupon->code }}</code></td>
                            <td>
                                @if ($coupon->type === 'percent')
                                    {{ $coupon->value }}%
                                    @if ($coupon->max_discount)
                                        <small class="admin-muted d-block">tối đa {{ format_vnd($coupon->max_discount) }}</small>
                                    @endif
                                @else
                                    {{ format_vnd($coupon->value) }}
                                @endif
                            </td>
                            <td>{{ $coupon->min_order > 0 ? 'Đơn từ '.format_vnd($coupon->min_order) : 'Mọi đơn' }}</td>
                            <td class="text-center">{{ $coupon->used_count }}{{ $coupon->max_uses ? ' / '.$coupon->max_uses : '' }}</td>
                            <td>
                                {{ $coupon->starts_at ? $coupon->starts_at->format('d/m/Y') : 'Ngay' }} – {{ $coupon->expires_at ? $coupon->expires_at->format('d/m/Y') : 'Không hạn' }}
                            </td>
                            <td><span class="admin-badge admin-badge--{{ $stateTone }}">{{ $stateLabel }}</span></td>
                            <td class="text-end">
                                <div class="admin-actions">
                                    <a href="{{ route('admin.coupons.edit', $coupon) }}" class="admin-icon-btn" aria-label="Sửa mã {{ $coupon->code }}" title="Sửa">
                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                    </a>
                                    @include('admin.partials.delete-button', [
                                        'action' => route('admin.coupons.destroy', $coupon),
                                        'confirm' => $orderCount > 0
                                            ? "Xóa mã {$coupon->code}? {$orderCount} đơn cũ vẫn giữ nguyên số tiền đã được giảm."
                                            : "Xóa mã {$coupon->code}?",
                                        'label' => "Xóa mã {$coupon->code}",
                                    ])
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="admin-muted">Chưa có mã giảm giá nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="admin-pagination">
        {{ $coupons->links() }}
    </div>
@endsection
