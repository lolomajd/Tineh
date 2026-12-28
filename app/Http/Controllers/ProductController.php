<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('products.index', [
            'products' => $this->products(),
            'category' => null,
        ]);
    }

    public function show(string $product): View
    {
        $item = collect($this->products())->firstWhere('id', '===', (int) $product);

        if (!$item) {
            abort(404);
        }

        return view('products.show', ['product' => $item]);
    }

    public function category(string $name): View
    {
        $products = collect($this->products())->where('category', $name);

        return view('products.index', [
            'products' => $products,
            'category' => $name,
        ]);
    }

    private function products(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'كوب السمّاق',
                'category' => 'cups',
                'price' => 38,
                'size' => '٢٢٠ مل',
                'color' => 'أبيض طيني ونحاسي',
                'description' => 'كوب قهوة بلا يد، قاعدته بلون الطين المحروق. نغمس حافته في طلاء أبيض ينساب على الجوانب، فتختلف حدود اللون من كوب لآخر.',
                'image' => 'coffee.jpg',
            ],
            [
                'id' => 2,
                'name' => 'مزهرية قمر',
                'category' => 'vases',
                'price' => 95,
                'size' => 'الارتفاع ٢٤ سم',
                'color' => 'رملي مطفي',
                'description' => 'مزهرية مستديرة يتوسّطها فراغ يمرّ منه الضوء. فتحتها الضيقة تناسب غصن زيتون أو عودًا واحدًا من السنابل المجفّفة.',
                'image' => 'moon.jpg',
            ],
            [
                'id' => 3,
                'name' => 'صحن الموج',
                'category' => 'plates',
                'price' => 45,
                'size' => 'القطر ١٦ سم',
                'color' => 'فيروزي فاتح',
                'description' => 'صحن صغير بحافة رفيعة، تتخلّل طلاءه الفيروزي نقط رملية تشبه حصى الشاطئ. حجمه مناسب لزيتون الفطور أو قطعة حلوى.',
                'image' => 'sea.jpg',
            ],
            [
                'id' => 4,
                'name' => 'كوب الميرميّة',
                'category' => 'cups',
                'price' => 52,
                'size' => '٣٢٠ مل',
                'color' => 'أخضر منقّط',
                'description' => 'كوب طويل للشاي بالنعناع أو الميرميّة. تركنا شريطًا رفيعًا من الفخّار المكشوف عند القاعدة ليظهر لون الطين تحت الطلاء الأخضر.',
                'image' => 'sage.jpg',
            ],
            [
                'id' => 5,
                'name' => 'مزهريات التلال',
                'category' => 'vases',
                'price' => 135,
                'size' => '٣ قطع بارتفاع ١٢ و١٥ و١٨ سم',
                'color' => 'حجري فاتح',
                'description' => 'ثلاث مزهريات صغيرة بأعناق متفاوتة وحواف غير منتظمة. رتّبها معًا على رفّ واحد أو وزّعها على زوايا البيت.',
                'image' => 'sand.jpg',
            ],
            [
                'id' => 6,
                'name' => 'طبق الكتّان',
                'category' => 'plates',
                'price' => 68,
                'size' => 'القطر ٢٦ سم',
                'color' => 'عاجي دافئ',
                'description' => 'طبق مسطّح بحافة مرفوعة قليلًا. شكّلناه باليد ليبقى أثر الأصابع على طرفه، ويتّسع لرغيف طابون صغير ومقبلات الفطور.',
                'image' => 'linen.jpg',
            ],
        ];
    }
}
