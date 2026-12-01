<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Destination;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@nepalexplore.test'],
            ['name' => 'System Administrator', 'password' => 'password', 'is_admin' => true]
        );

        $places = [
            ['category'=>'Mountains','name'=>'Everest Region','location'=>'Solukhumbu, Koshi Province','district'=>'Solukhumbu','cost'=>25000,'best'=>'March–May, September–November','description'=>'A spectacular Himalayan region known for mountain scenery, trekking routes and Sherpa culture.'],
            ['category'=>'Lakes','name'=>'Phewa Lake','location'=>'Pokhara, Gandaki Province','district'=>'Kaski','cost'=>1500,'best'=>'October–April','description'=>'Enjoy peaceful lake views, boating and reflections of the Annapurna range.'],
            ['category'=>'Heritage','name'=>'Patan Durbar Square','location'=>'Lalitpur, Bagmati Province','district'=>'Lalitpur','cost'=>1000,'best'=>'October–March','description'=>'Explore historic Newari architecture, temples, courtyards and traditional crafts.'],
            ['category'=>'Wildlife','name'=>'Chitwan National Park','location'=>'Chitwan, Bagmati Province','district'=>'Chitwan','cost'=>5000,'best'=>'October–March','description'=>'Discover Nepal’s wildlife, forests, rivers and guided jungle activities.'],
            ['category'=>'Mountains','name'=>'Sarangkot','location'=>'Pokhara, Gandaki Province','district'=>'Kaski','cost'=>1200,'best'=>'October–April','description'=>'A popular viewpoint for sunrise and panoramic Himalayan views.'],
            ['category'=>'Heritage','name'=>'Swayambhunath','location'=>'Kathmandu, Bagmati Province','district'=>'Kathmandu','cost'=>500,'best'=>'All year','description'=>'Visit the hilltop heritage complex with city views, stupas and Buddhist shrines.'],
        ];

        foreach ($places as $place) {
            $category = Category::firstOrCreate(
                ['slug'=>Str::slug($place['category'])],
                ['name'=>$place['category']]
            );
            Destination::updateOrCreate(
                ['slug'=>Str::slug($place['name'])],
                [
                    'category_id'=>$category->id,'name'=>$place['name'],
                    'location'=>$place['location'],'district'=>$place['district'],
                    'description'=>$place['description'],'estimated_cost'=>$place['cost'],
                    'best_time'=>$place['best'],'is_featured'=>true,'is_active'=>true,
                ]
            );
        }
    }
}
