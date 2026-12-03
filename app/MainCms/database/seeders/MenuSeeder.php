<?php

namespace App\MainCms\database\seeders;

use App\Models\Menu\MenuCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->createCategory();
        $this->createMenu();
    }

    /**
     * create category
     * 
     * @return void
     */
    private function createCategory(): void
    {
        $categories = [
            [
                'code' => 'header',
                'name' => 'Header',
                'config' => [
                    'show_description' => 0,
                    'show_image' => 0,
                    'show_icon' => 0,
                ],
                'active' => true,
                'locked' => true
            ]
        ];

        foreach ($categories as $item) {
            MenuCategory::create([
                'code' => $item['code'],
                'name' => $item['name'],
                'config' => $item['config'],
                'active' => $item['active'],
                'locked' => $item['locked'],
            ]);
        }
    }

    /**
     * create menu
     * 
     * @return void
     */
    private function createMenu(): void
    {
        
    }
}