{{--
    Thanh thông báo trên cùng, nội dung lấy từ config('shop.announcements'). · [TV2]
    Chữ đứng yên. Điện thoại chỉ hiện câu đầu tiên để không tràn dòng, các câu sau có class d-none d-md-inline.
--}}
<div class="announcement-bar" role="region" aria-label="Ưu đãi của Bloomie">
    @foreach (config('shop.announcements') as $announcement)
        @if ($loop->first)
            <span>{{ $announcement }}</span>
        @else
            <span class="announcement-bar__star d-none d-md-inline" aria-hidden="true">✦</span>
            <span class="d-none d-md-inline">{{ $announcement }}</span>
        @endif
    @endforeach
</div>
