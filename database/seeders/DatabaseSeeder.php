<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Category;
use App\Models\CategoryKeyword;
use App\Models\Product;
use App\Models\ProductTemplate;
use App\Models\ShoppingList;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            ['name' => 'Ous', 'category_name' => 'Frescos'],
            ['name' => 'Llet', 'category_name' => 'Làctics'],
            ['name' => 'Pa', 'category_name' => 'Forn'],
            ['name' => 'Aigua', 'category_name' => 'Begudes'],
            ['name' => 'Avellanes', 'category_name' => 'Fruits secs'],
            ['name' => 'Poma', 'category_name' => 'Fruita'],
            ['name' => 'Pollastre', 'category_name' => 'Carnisseria'],
            ['name' => 'Formatge', 'category_name' => 'Làctics'],
        ];

        foreach ($templates as $tpl) {
            ProductTemplate::firstOrCreate(['name' => $tpl['name']], $tpl);
        }

        $keywords = [
            'llet' => 'Làctics',
            'leche' => 'Làctics',
            'formatge' => 'Làctics',
            'queso' => 'Làctics',
            'pa' => 'Forn',
            'pan' => 'Forn',
            'poma' => 'Fruita',
            'manzana' => 'Fruita',
            'platano' => 'Fruita',
            'platan' => 'Fruita',
            'pollastre' => 'Carnisseria',
            'pollo' => 'Carnisseria',
            'ternera' => 'Carnisseria',
            'aigua' => 'Begudes',
            'agua' => 'Begudes',
            'refresc' => 'Begudes',
            'refresco' => 'Begudes',
            'avellanes' => 'Fruits secs',
            'nueces' => 'Fruits secs',
            'nous' => 'Fruits secs',
            'ous' => 'Frescos',
            'huevos' => 'Frescos',
        ];

        foreach ($keywords as $kw => $cat) {
            CategoryKeyword::firstOrCreate(['keyword' => $kw], ['category_name' => $cat]);
        }

        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Demo Alumno',
                'password' => Hash::make('password'),
            ]
        );

        $profesor = User::firstOrCreate(
            ['email' => 'oscar@ejemplo.com'],
            [
                'name' => 'Profesor Óscar',
                'password' => Hash::make('password'),
            ]
        );

        $list = ShoppingList::firstOrCreate(
            ['name' => 'Demo Evaluación', 'owner_id' => $user->id],
            [ 'color' => '#4f46e5']
        );

        $list->members()->syncWithoutDetaching([
            $user->id => ['role' => 'owner'],
            $profesor->id => ['role' => 'member'],
        ]);

        $tags = [
            'Mercadona' => '#10b981',
            'Bonpreu-Esclat' => '#f97316',
            'Urgente' => '#ef4444',
        ];

        $createdTags = [];
        foreach ($tags as $tagName => $color) {
            $createdTags[$tagName] = Tag::firstOrCreate([
                'list_id' => $list->id,
                'name' => $tagName,
            ], ['color' => $color]);
        }

        $categories = [
            ['name' => 'Làctics', 'position' => 1],
            ['name' => 'Forn', 'position' => 2],
            ['name' => 'Frescos', 'position' => 3],
            ['name' => 'Begudes', 'position' => 4],
            ['name' => 'Fruits secs', 'position' => 5],
            ['name' => 'Carnisseria', 'position' => 6],
            ['name' => 'Fruita', 'position' => 7],
        ];

        $createdCats = [];
        foreach ($categories as $cat) {
            $createdCats[$cat['name']] = Category::firstOrCreate([
                'list_id' => $list->id,
                'name' => $cat['name'],
            ], [
                'position' => $cat['position'],
            ]);
        }

        $sampleProduct = Product::firstOrCreate([
            'list_id' => $list->id,
            'name' => 'Llet sencera',
        ], [
            'category_id' => $createdCats['Làctics']->id,
            'quantity' => '2L',
            'is_completed' => false,
            'created_by' => $user->id,
        ]);
        $sampleProduct->tags()->syncWithoutDetaching([$createdTags['Mercadona']->id]);

        $sampleProduct2 = Product::firstOrCreate([
            'list_id' => $list->id,
            'name' => 'Pa de pagès',
        ], [
            'category_id' => $createdCats['Forn']->id,
            'quantity' => '1 barra',
            'is_completed' => true,
            'completed_by' => $user->id,
            'completed_at' => now(),
            'created_by' => $user->id,
        ]);
        $sampleProduct2->tags()->syncWithoutDetaching([$createdTags['Bonpreu-Esclat']->id]);

        Activity::create([
            'list_id' => $list->id,
            'user_id' => $user->id,
            'action' => 'creó la lista',
            'subject_name' => $list->name,
            'created_at' => now(),
        ]);
    }
}
