{{--
    Bảng số đo theo size, dữ liệu trong config/shop.php (size_chart) · [TV2]
    Dùng ở trang "Hướng dẫn chọn size" và tab "Bảng size" của trang chi tiết.
--}}
<div class="table-responsive">
    <table class="size-table">
        <caption class="visually-hidden">Bảng số đo theo size của Bloomie</caption>
        <thead>
            <tr>
                <th scope="col">Size</th>
                <th scope="col">Vòng ngực</th>
                <th scope="col">Vòng eo</th>
                <th scope="col">Vòng mông</th>
                <th scope="col">Chiều cao</th>
                <th scope="col">Cân nặng</th>
            </tr>
        </thead>
        <tbody>
            @foreach (config('shop.size_chart') as $row)
                <tr>
                    <th scope="row">{{ $row['size'] }}</th>
                    <td>{{ $row['bust'] }}</td>
                    <td>{{ $row['waist'] }}</td>
                    <td>{{ $row['hips'] }}</td>
                    <td>{{ $row['height'] }}</td>
                    <td>{{ $row['weight'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<p class="field__help">Số đo tính bằng cm, cân nặng tính bằng kg. Phụ kiện và đồ dáng suông dùng size Free, vừa từ S đến L.</p>
