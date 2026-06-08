<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    private array $defaultSizes = ['39', '40', '40.5', '41', '42', '42.5', '43', '44', '45'];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $runningCategory = Category::where('slug', 'running')->first();
        $basketballCategory = Category::where('slug', 'basketball')->first();
        $casualCategory = Category::where('slug', 'casual')->first();
        $sportCategory = Category::where('slug', 'sport')->first();
        $lifestyleCategory = Category::where('slug', 'lifestyle')->first();
        $trainingCategory = Category::where('slug', 'training')->first();

        $products = [
            // Nike Running
            [
                'name' => 'Nike Air Zoom Pegasus 40',
                'brand' => 'Nike',
                'description' => 'Adidași de alergare cu tehnologie Air Zoom pentru cushioning responsiv. Perfect pentru curse lungi și antrenamente zilnice.',
                'price' => 549.99,
                'color' => 'Negru/Alb',
                'image_url' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500',
                'category_id' => $runningCategory->id,
            ],
            [
                'name' => 'Nike ZoomX Vaporfly Next% 3',
                'brand' => 'Nike',
                'description' => 'Adidași de performanță pentru maratoniști cu placă de carbon și spumă ZoomX pentru eficiență maximă.',
                'price' => 1299.99,
                'color' => 'Portocaliu/Negru',
                'image_url' => 'https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?w=500',
                'category_id' => $runningCategory->id,
            ],

            // Adidas Running
            [
                'name' => 'Adidas Ultraboost 23',
                'brand' => 'Adidas',
                'description' => 'Adidași iconici cu tehnologie Boost pentru confort maxim și returnare de energie. Ideal pentru alergare urbană.',
                'price' => 799.99,
                'color' => 'Alb/Albastru',
                'image_url' => 'https://images.unsplash.com/photo-1600185365926-3a2ce3cdb9eb?w=500',
                'category_id' => $runningCategory->id,
            ],
            [
                'name' => 'Adidas Adizero Adios Pro 3',
                'brand' => 'Adidas',
                'description' => 'Adidași de curse profesionali cu 5 tije ENERGYRODS pentru propulsie explosivă și eficiență.',
                'price' => 1099.99,
                'color' => 'Roșu/Alb',
                'image_url' => 'https://images.unsplash.com/photo-1608231387042-66d1773070a5?w=500',
                'category_id' => $runningCategory->id,
            ],

            // Basketball
            [
                'name' => 'Nike LeBron 21',
                'brand' => 'Nike',
                'description' => 'Adidași de baschet signature LeBron James cu tehnologie Zoom Air și suport maxim pentru gleznă.',
                'price' => 899.99,
                'color' => 'Mov/Auriu',
                'image_url' => 'https://images.unsplash.com/photo-1579338559194-a162d19bf842?w=500',
                'category_id' => $basketballCategory->id,
            ],
            [
                'name' => 'Air Jordan 38',
                'brand' => 'Nike',
                'description' => 'Cea mai nouă generație Jordan cu technologie Flight Plate pentru reactivitate instantă pe teren.',
                'price' => 949.99,
                'color' => 'Negru/Roșu',
                'image_url' => 'https://images.unsplash.com/photo-1460353581641-37baddab0fa2?w=500',
                'category_id' => $basketballCategory->id,
            ],

            // Casual/Lifestyle
            [
                'name' => 'Nike Air Force 1 \'07',
                'brand' => 'Nike',
                'description' => 'Iconic adidași casual cu design clasic și unități Air în talpă pentru confort de durată.',
                'price' => 499.99,
                'color' => 'Alb',
                'image_url' => 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=500',
                'category_id' => $casualCategory->id,
            ],
            [
                'name' => 'Nike Dunk Low Retro',
                'brand' => 'Nike',
                'description' => 'Adidași retro cu design vintage perfect pentru streetwear și outfits casual.',
                'price' => 449.99,
                'color' => 'Panda (Alb/Negru)',
                'image_url' => 'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=500',
                'category_id' => $casualCategory->id,
            ],

            // Adidas Lifestyle
            [
                'name' => 'Adidas Superstar',
                'brand' => 'Adidas',
                'description' => 'Adidași iconici cu shell toe și cele 3 dungi clasice. Un must-have pentru orice colecție.',
                'price' => 399.99,
                'color' => 'Alb/Negru',
                'image_url' => 'https://cdn.shopify.com/s/files/1/0603/3031/1875/files/Capture-2024-11-01-115503-square.png?v=1730433335',
                'category_id' => $lifestyleCategory->id,
            ],
            [
                'name' => 'Adidas Stan Smith',
                'brand' => 'Adidas',
                'description' => 'Adidași tennis clasici cu design minimalist și versatil pentru orice outfit.',
                'price' => 379.99,
                'color' => 'Alb/Verde',
                'image_url' => 'https://m.media-amazon.com/images/I/61ugIriG6+L._AC_UY900_.jpg',
                'category_id' => $lifestyleCategory->id,
            ],

            // Puma
            [
                'name' => 'Puma Deviate Nitro 2',
                'brand' => 'Puma',
                'description' => 'Adidași de alergare cu spumă Nitro Elite pentru cushioning reactiv și aderență excelentă.',
                'price' => 699.99,
                'color' => 'Albastru/Galben',
                'image_url' => 'https://images.unsplash.com/photo-1603808033192-082d6919d3e1?w=500',
                'category_id' => $runningCategory->id,
            ],
            [
                'name' => 'Puma Suede Classic XXI',
                'brand' => 'Puma',
                'description' => 'Adidași casual din suede cu design retro și confort modern pentru purtare zilnică.',
                'price' => 349.99,
                'color' => 'Negru',
                'image_url' => 'https://images.unsplash.com/photo-1582588678413-dbf45f4823e9?w=500',
                'category_id' => $casualCategory->id,
            ],

            // New Balance
            [
                'name' => 'New Balance 990v6',
                'brand' => 'New Balance',
                'description' => 'Adidași premium Made in USA cu tehnologie ENCAP pentru stabilitate și confort suprem.',
                'price' => 849.99,
                'color' => 'Gri',
                'image_url' => 'https://images.unsplash.com/photo-1539185441755-769473a23570?w=500',
                'category_id' => $lifestyleCategory->id,
            ],
            [
                'name' => 'New Balance FuelCell SuperComp Elite v4',
                'brand' => 'New Balance',
                'description' => 'Adidași de curse cu placă Energy Arc pentru revenire de energie maximă la fiecare pas.',
                'price' => 1199.99,
                'color' => 'Portocaliu/Alb',
                'image_url' => 'https://images.unsplash.com/photo-1552346154-21d32810aba3?w=500',
                'category_id' => $runningCategory->id,
            ],

            // Training
            [
                'name' => 'Nike Metcon 9',
                'brand' => 'Nike',
                'description' => 'Adidași pentru CrossFit și antrenamente intense cu stabilitate excelentă și durabilitate.',
                'price' => 599.99,
                'color' => 'Negru/Volt',
                'image_url' => 'https://images.unsplash.com/photo-1515955656352-a1fa3ffcd111?w=500',
                'category_id' => $trainingCategory->id,
            ],
            [
                'name' => 'Reebok Nano X3',
                'brand' => 'Reebok',
                'description' => 'Adidași versatili pentru sala de sport cu suport lateral și flexibilitate pentru diverse mișcări.',
                'price' => 529.99,
                'color' => 'Alb/Negru',
                'image_url' => 'https://images.unsplash.com/photo-1491553895911-0055eca6402d?w=500',
                'category_id' => $trainingCategory->id,
            ],

            // Sport
            [
                'name' => 'Adidas Predator Edge',
                'brand' => 'Adidas',
                'description' => 'Ghete de fotbal cu tehnologie Control Frame pentru precizie și control maxim al mingii.',
                'price' => 749.99,
                'color' => 'Roșu/Negru',
                'image_url' => 'https://images.unsplash.com/photo-1511556532299-8f662fc26c06?w=500',
                'category_id' => $sportCategory->id,
            ],
            [
                'name' => 'Nike Tiempo Legend 10',
                'brand' => 'Nike',
                'description' => 'Ghete de fotbal din piele kanguru pentru atingere perfectă și confort de elită.',
                'price' => 899.99,
                'color' => 'Negru/Alb',
                'image_url' => 'https://images.unsplash.com/photo-1560769629-975ec94e6a86?w=500',
                'category_id' => $sportCategory->id,
            ],
        ];

        foreach ($products as $model) {
            $sizes = $model['sizes'] ?? $this->defaultSizes;
            unset($model['sizes']);

            foreach ($sizes as $size) {
                Product::create(array_merge($model, [
                    'size' => $size,
                    'stock' => random_int(5, 30),
                ]));
            }
        }
    }
}
