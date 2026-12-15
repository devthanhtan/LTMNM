{{--
    Chi tiết đơn phía quản trị · [TV4]
    Chỉ hiện nút cho các trạng thái kế tiếp HỢP LỆ (mảng Order::NEXT_STATUSES), nhưng server vẫn kiểm tra lại luồng
    trong OrderService::changeStatus(), nên sửa HTML để gửi trạng thái sai cũng bị chặn.
    Timeline và bảng tiền dùng lại partial phía khách của TV3 cho thống nhất.
--}}
@extends('layouts.admin')

@section('title', "Đơn {$order->code}")
@section('page_title', "Đơn {$order->code}")

@section('page_actions')
    <a href="{{ route('admin.orders.print', $order) }}" class="btn-bloom btn-bloom--outline btn-bloom--sm" target="_blank" rel="noopener">
        <i class="bi bi-printer" aria-hidden="true"></i> In hóa đơn
    </a>
@endsection

@section('content')
    @php
        // Trạng thái được chuyển tới từ trạng thái hiện tại; nút hủy tách riêng vì cần ô nhập lý do
        $nextStatuses = \App\Models\Order::NEXT_STATUSES[$order->status];
        $canCancel = in_array('cancelled', $nextStatuses, true);
        $forwardStatuses = array_diff($nextStatuses, ['cancelled']);
    @endphp

    @if ($errors->any())
        <x-alert type="error" class="mb-3">{{ $errors->first() }}</x-alert>
    @endif

    <div class="order-admin">
        <div class="order-admin__main">
            <section class="admin-card" aria-labelledby="orderItemsTitle">
                <div class="admin-card__head">
                    <h2 class="admin-card__title" id="orderItemsTitle">Sản phẩm trong đơn</h2>
                    <span class="admin-card__hint">Đặt lúc {{ $order->created_at->format('H:i d/m/Y') }}</span>
                </div>
                <div class="table-responsive">
                    <table class="table admin-table">
                        <thead>
                            <tr>
                                <th scope="col">Sản phẩm</th>
                                <th scope="col">Phân loại</th>
                                <th scope="col" class="text-end">Đơn giá</th>
                                <th scope="col" class="text-center">SL</th>
                                <th scope="col" class="text-end">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                {{-- variant là null nếu biến thể đã bị xóa, khi đó không còn link tới sản phẩm --}}
                                @php($product = $item->variant ? $item->variant->product : null)
                                <tr>
                                    <td>
                                        <span class="admin-entity">
                                            <img src="{{ $item->thumbnailUrl() }}" alt="" class="admin-thumb" width="40" height="53" loading="lazy">
                                            @if ($product)
                                                <a href="{{ route('admin.products.edit', $product) }}">{{ $item->product_name }}</a>
                                            @else
                                                <span>{{ $item->product_name }} <small class="admin-muted d-block">Sản phẩm đã bị xóa</small></span>
                                            @endif
                                        </span>
                                    </td>
                                    <td>{{ $item->color }} · {{ $item->size }}</td>
                                    <td class="text-end">{{ format_vnd($item->price) }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end">{{ format_vnd($item->lineTotal()) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="order-admin__totals">
                    @include('client.account.orders._totals', ['order' => $order])
                </div>
            </section>

            <section class="admin-card" aria-labelledby="orderCustomerTitle">
                <h2 class="admin-card__title" id="orderCustomerTitle">Người nhận</h2>
                <dl class="order-info">
                    <div><dt>Họ tên</dt><dd>{{ $order->receiver_name }} · {{ $order->phone }}</dd></div>
                    <div><dt>Địa chỉ</dt><dd>{{ $order->address }}</dd></div>
                    @if ($order->note)
                        <div><dt>Ghi chú của khách</dt><dd>{{ $order->note }}</dd></div>
                    @endif
                    <div>
                        <dt>Tài khoản đặt hàng</dt>
                        <dd><a href="{{ route('admin.users.show', $order->user) }}">{{ $order->user->name }}</a> · {{ $order->user->email }}</dd>
                    </div>
                </dl>
            </section>
        </div>

        <aside class="order-admin__side">
            <section class="admin-card" aria-labelledby="orderStatusTitle">
                <div class="admin-card__head">
                    <h2 class="admin-card__title" id="orderStatusTitle">Trạng thái</h2>
                    <x-status-badge :status="$order->status" />
                </div>

                @include('client.account.orders._timeline', ['order' => $order])

                @if (count($forwardStatuses) > 0 && $order->waitingForTransfer())
                    {{-- Server cũng chặn trong OrderService::changeStatus(), ẩn nút ở đây chỉ để admin không bấm nhầm --}}
                    <p class="admin-muted status-actions__done">Đơn chuyển khoản chưa nhận được tiền. Đối chiếu sao kê rồi bấm “Đánh dấu đã thanh toán” ở khung Thanh toán thì mới xác nhận đơn được.</p>
                @elseif (count($forwardStatuses) > 0)
                    <div class="status-actions">
                        @foreach ($forwardStatuses as $next)
                            <form method="POST" action="{{ route('admin.orders.status', $order) }}"
                                data-confirm="Chuyển đơn {{ $order->code }} sang “{{ \App\Models\Order::STATUSES[$next]['label'] }}”?"
                                data-confirm-title="Chuyển trạng thái đơn hàng"
                                data-confirm-ok="Xác nhận">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="{{ $next }}">
                                <button type="submit" class="btn-bloom btn-bloom--block btn-bloom--sm">
                                    <i class="bi {{ \App\Models\Order::STATUSES[$next]['icon'] }}" aria-hidden="true"></i> Chuyển sang “{{ \App\Models\Order::STATUSES[$next]['label'] }}”
                                </button>
                            </form>
                        @endforeach
                    </div>
                @elseif (! $canCancel)
                    <p class="admin-muted status-actions__done">Đơn đã ở trạng thái cuối, không chuyển tiếp được nữa.</p>
                @endif

                @if ($canCancel)
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="status-cancel"
                        data-confirm="Bạn có chắc muốn hủy đơn {{ $order->code }}?"
                        data-confirm-title="Hủy đơn hàng & hoàn kho"
                        data-confirm-note="Hàng sẽ được hoàn lại kho.{{ $order->is_paid ? ' Khách đã thanh toán '.format_vnd($order->total).', nhớ hoàn tiền cho khách.' : '' }}"
                        data-confirm-ok="Hủy đơn này"
                        data-confirm-danger="1">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="cancelled">
                        <x-input name="cancelled_reason" type="textarea" label="Lý do hủy (khách sẽ thấy)" rows="2" maxlength="255" placeholder="VD Hết hàng màu khách chọn, đã gọi báo khách" />
                        <button type="submit" class="btn-bloom btn-bloom--outline btn-bloom--block btn-bloom--sm">Hủy đơn và hoàn kho</button>
                    </form>
                @endif
            </section>

            <section class="admin-card" aria-labelledby="orderPaymentTitle">
                <h2 class="admin-card__title" id="orderPaymentTitle">Thanh toán</h2>
                <p class="order-admin__payment">
                    <i class="bi {{ \App\Models\Order::PAYMENT_METHODS[$order->payment_method]['icon'] }}" aria-hidden="true"></i>
                    {{ $order->paymentLabel() }}
                </p>
                <span @class(['admin-badge', 'admin-badge--success' => $order->is_paid, 'admin-badge--muted' => ! $order->is_paid])>
                    {{ $order->is_paid ? 'Đã thanh toán' : 'Chưa thanh toán' }}
                </span>

                @if ($order->needsRefund())
                    <x-alert type="warning" class="mt-3">Đơn đã hủy nhưng khách đã thanh toán {{ format_vnd($order->total) }}: cần hoàn tiền cho khách.</x-alert>
                @endif

                @if (! $order->is_paid && $order->status !== 'cancelled')
                    @if ($order->payment_method === 'bank_transfer')
                        <form method="POST" action="{{ route('admin.orders.paid', $order) }}" class="mt-3"
                            data-confirm="Xác nhận đã nhận đủ {{ format_vnd($order->total) }} cho đơn {{ $order->code }}?"
                            data-confirm-title="Đánh dấu đã nhận tiền"
                            data-confirm-note="Vui lòng đối chiếu đúng nội dung chuyển khoản {{ $order->code }} trước khi xác nhận."
                            data-confirm-ok="Đã nhận tiền">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-bloom btn-bloom--block btn-bloom--sm">Đánh dấu đã thanh toán</button>
                        </form>
                        <p class="field__help mt-2">Đối chiếu sao kê ngân hàng: nội dung chuyển khoản phải là <strong>{{ $order->code }}</strong>.</p>
                    @else
                        <p class="field__help mt-2">Đơn thanh toán khi nhận hàng (COD) sẽ tự đánh dấu đã thanh toán khi chuyển sang trạng thái Hoàn thành.</p>
                    @endif
                @endif
            </section>
        </aside>
    </div>
@endsection
