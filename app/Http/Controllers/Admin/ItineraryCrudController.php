<?php

namespace App\Http\Controllers\Admin;

use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

class ItineraryCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    public function setup(): void {
        CRUD::setModel(\App\Models\Itinerary::class);
        CRUD::setRoute(config('backpack.base.route_prefix').'/itinerary');
        CRUD::setEntityNameStrings('itinerary','itineraries');
    }
    protected function setupListOperation(): void {
        CRUD::column('id');
        CRUD::column('user.name')->label('Customer');
        CRUD::column('title');
        CRUD::column('start_date');
        CRUD::column('end_date');
        CRUD::column('estimated_total_npr')->label('Estimate (NPR)');
        CRUD::column('status');
    }
}
