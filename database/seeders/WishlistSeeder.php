<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WishlistSeeder extends Seeder
{
    public function run(): void
    {
        $productIds = Product::pluck('id')->all();
        $customers = User::where('role', 'customer')->get();

        foreach ($customers as $customer) {
            // Khách demo có 5 sản phẩm yêu thích để trang /yeu-thich không trống khi trình diễn,
            // khách khác có từ 0 đến 4 sản phẩm
            if ($customer->email === 'khach@bloomie.test') {
                $count = 5;
            } else {
                $count = rand(0, 4);
            }

            // Xáo trộn danh sách id rồi lấy $count phần tử đầu, nên một khách không thích trùng sản phẩm
            shuffle($productIds);

            foreach (array_slice($productIds, 0, $count) as $productId) {
                DB::table('wishlists')->insert([
                    'user_id' => $customer->id,
                    'product_id' => $productId,
                    'created_at' => now(),
                ]);
            }
        }
    }
}
