<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * Trang tĩnh: giới thiệu và hướng dẫn chọn size. Nội dung bảng size và nhóm thực hiện nằm trong config/shop.php. · [TV2]
 */
class PageController extends Controller
{
    public function about(): View
    {
        return view('client.pages.about', [
            'team' => config('shop.team'),
        ]);
    }

    public function sizeGuide(): View
    {
        return view('client.pages.size-guide');
    }
}
