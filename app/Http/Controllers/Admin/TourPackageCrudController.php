<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\TourPackageRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

class TourPackageCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;

    public function setup(): void {
        CRUD::setModel(\App\Models\TourPackage::class);
        CRUD::setRoute(config('backpack.base.route_prefix').'/tour-package');
        CRUD::setEntityNameStrings('tour package','tour packages');
    }
    protected function setupListOperation(): void {
        CRUD::column('title'); CRUD::column('duration_days'); CRUD::column('price_npr')->label('Price (NPR)'); CRUD::column('is_active')->type('boolean');
    }
    protected function setupCreateOperation(): void {
        CRUD::setValidation(TourPackageRequest::class);
        CRUD::field('title')->type('text');
        CRUD::field('slug')->type('text');
        CRUD::field('description')->type('textarea');
        CRUD::field('duration_days')->type('number');
        CRUD::field('price_npr')->type('number')->label('Price (NPR)');
        CRUD::field('image')->type('upload')->withFiles(['disk'=>'public','path'=>'packages']);
        CRUD::field('is_active')->type('checkbox')->default(true);
    }
    protected function setupUpdateOperation(): void { $this->setupCreateOperation(); }
}
