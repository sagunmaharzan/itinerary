<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\CategoryRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

class CategoryCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation { create as traitCreate; }
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    public function setup(): void {
        CRUD::setModel(\App\Models\Category::class);
        CRUD::setRoute(config('backpack.base.route_prefix').'/category');
        CRUD::setEntityNameStrings('category','categories');
    }
    protected function setupListOperation(): void {
        CRUD::column('name'); CRUD::column('slug'); CRUD::column('description');
    }
    protected function setupCreateOperation(): void {
        CRUD::setValidation(CategoryRequest::class);
        CRUD::field('name')->type('text');
        CRUD::field('slug')->type('text');
        CRUD::field('description')->type('summernote');
    }
    protected function setupUpdateOperation(): void { $this->setupCreateOperation(); }
}
