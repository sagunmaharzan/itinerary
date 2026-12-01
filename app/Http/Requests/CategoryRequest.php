<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class CategoryRequest extends FormRequest {
    public function authorize(): bool { return backpack_auth()->check(); }
    public function rules(): array {
        $id = $this->route('id') ?? $this->route('category');
        return ['name'=>'required|string|max:100','slug'=>'required|string|max:120|unique:categories,slug,'.($id ?? 'NULL').',id','description'=>'nullable|string'];
    }
}
