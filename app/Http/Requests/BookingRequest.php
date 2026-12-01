<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class BookingRequest extends FormRequest {
    public function authorize(): bool { return backpack_auth()->check(); }
    public function rules(): array {
        return ['status'=>'required|in:pending,confirmed,rejected,cancelled','special_request'=>'nullable|string'];
    }
}
