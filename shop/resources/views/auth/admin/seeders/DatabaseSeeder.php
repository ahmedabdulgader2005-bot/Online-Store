<?php
namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // كلمة السر للكل: password
        User::create(['name' => 'صاحب المتجر', 'email' => 'admin@shop.test',    'password' => 'password', 'role' => 'admin']);
        User::create(['name' => 'أحمد الزبون', 'email' => 'customer@shop.test', 'password' => 'password', 'role' => 'customer']);
        User::create(['name' => 'سالم المسوّق', 'email' => 'marketer@shop.test', 'password' => 'password', 'role' => 'marketer']);

        // القسم => [اسم المنتج, سعر الزبون, سعر الجملة]
        $data = [
            'معدات صيد' => [
                ['سنارة صيد 3 متر', 120, 90],
                ['بكرة صيد معدنية', 85, 60],
                ['طقم خطاطيف 50 حبة', 25, 15],
                ['صندوق أدوات صيد', 60, 42],
            ],
            'هواتف' => [
                ['هاتف ذكي 128 جيجا', 1500, 1300],
                ['هاتف اقتصادي 64 جيجا', 800, 700],
                ['حافظة هاتف شفافة', 20, 10],
            ],
            'إلكترونيات' => [
                ['سماعات بلوتوث', 150, 110],
                ['شاحن سريع 33 واط', 45, 30],
                ['باور بانك 20000', 130, 95],
            ],
            'أدوات منزلية' => [
                ['خلاط كهربائي', 200, 160],
                ['طقم أواني طبخ', 350, 280],
                ['مصباح LED مكتبي', 40, 25],
            ],
            'ملابس' => [
                ['قميص قطني', 70, 50],
                ['حذاء رياضي', 180, 140],
            ],
        ];

        foreach ($data as $categoryName => $products) {
            $category = Category::create(['name' => $categoryName]);

            foreach ($products as [$name, $price, $wholesale]) {
                Product::create([
                    'category_id' => $category->id,
                    'name' => $name,
                    'description' => 'وصف تجريبي للمنتج: ' . $name . '. جودة ممتازة وسعر مناسب.',
                    'price' => $price,
                    'wholesale_price' => $wholesale,
                    'image' => 'https://picsum.photos/seed/' . md5($name) . '/400/300',
                ]);
            }
        }
    }
}
