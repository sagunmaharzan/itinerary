<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\DestinationRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

class DestinationCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    public function setup(): void {
        CRUD::setModel(\App\Models\Destination::class);
        CRUD::setRoute(config('backpack.base.route_prefix').'/destination');
        CRUD::setEntityNameStrings('destination','destinations');
    }
    protected function setupListOperation(): void {
        CRUD::column('name');
        CRUD::column('category.name')->label('Category');
        CRUD::column('location');
        CRUD::column('estimated_cost')->label('Cost (NPR)');
        CRUD::column('is_featured')->type('boolean');
        CRUD::column('is_active')->type('boolean');
    }
    
protected function setupCreateOperation(): void
{
    CRUD::setValidation(DestinationRequest::class);

    // Destination Information
    CRUD::field('category_id')
        ->type('select')
        ->label('Destination Category')
        ->model(\App\Models\Category::class)
        ->attribute('name')
        ->entity('category')
        ->wrapper(['class' => 'form-group col-md-6']);

    CRUD::field('name')
        ->type('text')
        ->label('Destination Name')
        ->attributes([
            'placeholder' => 'Enter destination name',
             'rows' => 8,
        ])
        ->wrapper(['class' => 'form-group col-md-6']);

    CRUD::field('slug')
        ->type('text')
        ->label('URL Slug')
        ->attributes([
            'placeholder' => 'e.g. pokhara-lakeside',
        ])
        ->wrapper(['class' => 'form-group col-md-6']);

    CRUD::field('location')
        ->type('text')
        ->label('Location')
        ->attributes([
            'placeholder' => 'Enter location',
        ])
        ->wrapper(['class' => 'form-group col-md-6']);

    CRUD::field('district')
        ->type('text')
        ->label('District')
        ->attributes([
            'placeholder' => 'Enter district',
        ])
        ->wrapper(['class' => 'form-group col-md-6']);

    CRUD::field('best_time')
        ->type('text')
        ->label('Best Time to Visit')
        ->attributes([
            'placeholder' => 'e.g. September - November',
        ])
        ->wrapper(['class' => 'form-group col-md-6']);

    // Description with Rich Text Editor
    CRUD::field('description')
        ->type('summernote')
        ->label('Destination Description')
        ->hint('Write detailed information about the destination.')
        ->wrapper(['class' => 'form-group col-12']);

         // Description with Rich Text Editor
    CRUD::field('plans')
        ->type('summernote')
        ->label('Destination Plans')
        // ->hint('Write detailed information about the destination.')
        ->wrapper(['class' => 'form-group col-12']);

    // Estimated Cost
    CRUD::field('estimated_cost')
        ->type('number')
        ->label('Estimated Cost (NPR)')
        ->attributes([
            'step' => '0.01',
            'min' => '0',
            'placeholder' => 'Enter estimated cost',
        ])
        ->wrapper(['class' => 'form-group col-md-6']);

    // Destination Image
    CRUD::field('image')
        ->type('upload')
        ->label('Destination Cover Image')
        ->withFiles([
            'disk' => 'public',
            'path' => 'destinations',
        ])
        ->hint('Upload a high-quality destination image.')
        ->wrapper(['class' => 'form-group col-md-6']);

    // Status
    CRUD::field('is_featured')
        ->type('checkbox')
        ->label('Featured Destination')
        ->hint('Display this destination on the homepage.');

    CRUD::field('is_active')
        ->type('checkbox')
        ->label('Active Status')
        ->default(true);
}

    protected function setupUpdateOperation(): void { $this->setupCreateOperation(); }
}
