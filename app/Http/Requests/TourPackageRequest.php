<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class TourPackageRequest extends FormRequest {
    public function authorize(): bool { return backpack_auth()->check(); }
    public function rules(): array {
        $id = $this->route('id') ?? $this->route('tour_package');
        return [
            'title'=>'required|string|max:150','slug'=>'required|string|max:180|unique:tour_packages,slug,'.($id ?? 'NULL').',id',
            'description'=>'required|string','duration_days'=>'required|integer|min:1',
            'price_npr'=>'required|numeric|min:0','image'=>'nullable|image|max:4096','is_active'=>'nullable|boolean'
        ];
    }
}
