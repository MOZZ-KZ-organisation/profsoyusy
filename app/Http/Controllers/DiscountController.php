<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDiscountRequest;
use App\Http\Resources\DiscountResource;
use App\Models\Discount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DiscountController extends Controller
{
    public function store(StoreDiscountRequest $request)
    {
        $file = $request->file('file');
        $path = $file->store('discounts', 'public');
        $discount = Discount::create([
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
        ]);
        return new DiscountResource($discount);
    }

    public function destroy(Discount $discount)
    {
        Storage::disk('public')->delete($discount->file_path);
        $discount->delete();
        return response()->json(['message' => 'DELETED'], 200);
    }

    public function index()
    {
        $discounts = Discount::all()
            ->groupBy(fn($doc) => $doc->created_at->format('Y-m'))
            ->map(fn($group) => [
                'month_year' => $group->first()->getFormattedDateAttribute(),
                'documents' => DiscountResource::collection($group),
            ])->values();;
        return response()->json($discounts);
    }

    public function download(Discount $discount)
    {
        return response()->download(storage_path('app/public/' . $discount->file_path), $discount->original_name);
    }
}
