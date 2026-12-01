<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class DestinationRequest extends FormRequest {
    public function authorize(): bool { return backpack_auth()->check(); }
    public function rules(): array {
        $id = $this->route('id') ?? $this->route('destination');
        return [
            'category_id'=>'required|exists:categories,id','name'=>'required|string|max:150',
            'slug'=>'required|string|max:180|unique:destinations,slug,'.($id ?? 'NULL').',id',
            'location'=>'required|string|max:150','district'=>'nullable|string|max:100',
            'description'=>'required|string','estimated_cost'=>'required|numeric|min:0',
            'best_time'=>'nullable|string|max:100','image'=>'nullable|image|max:4096',
            'is_featured'=>'nullable|boolean','is_active'=>'nullable|boolean'
        ];
    }
}
