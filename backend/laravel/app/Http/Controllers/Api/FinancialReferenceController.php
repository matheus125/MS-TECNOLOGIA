<?php

namespace App\Http\Controllers\Api;

use App\Models\CostCenter;
use App\Models\FinancialCategory;
use App\Models\PaymentMethod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FinancialReferenceController extends ApiController
{
    public function categories(Request $request)
    {
        return $this->ok(FinancialCategory::latest()->paginate($request->integer('per_page', 20)));
    }

    public function storeCategory(Request $request)
    {
        return $this->created(FinancialCategory::create($this->validated($request)));
    }

    public function costCenters(Request $request)
    {
        return $this->ok(CostCenter::latest()->paginate($request->integer('per_page', 20)));
    }

    public function storeCostCenter(Request $request)
    {
        return $this->created(CostCenter::create($this->validated($request)));
    }

    public function paymentMethods(Request $request)
    {
        return $this->ok(PaymentMethod::latest()->paginate($request->integer('per_page', 20)));
    }

    public function storePaymentMethod(Request $request)
    {
        return $this->created(PaymentMethod::create($this->validated($request)));
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
        ]);
    }
}
