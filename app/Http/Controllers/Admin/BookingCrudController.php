<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\BookingRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

class BookingCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    public function setup(): void {
        CRUD::setModel(\App\Models\Booking::class);
        CRUD::setRoute(config('backpack.base.route_prefix').'/booking');
        CRUD::setEntityNameStrings('booking','bookings');
    }
    protected function setupListOperation(): void {
        CRUD::column('booking_code');
        CRUD::column('user.name')->label('Customer');
        CRUD::column('itinerary.title')->label('Itinerary');
        CRUD::column('travellers');
        CRUD::column('total_amount_npr')->label('Total (NPR)');
        CRUD::column('status');
    }
    protected function setupUpdateOperation(): void {
        CRUD::field('status')->type('select_from_array')->options([
            'pending'=>'Pending','confirmed'=>'Confirmed','rejected'=>'Rejected','cancelled'=>'Cancelled'
        ]);
        CRUD::field('special_request')->type('textarea')->attributes(['readonly'=>'readonly']);
    }
}
