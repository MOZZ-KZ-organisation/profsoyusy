<?php

namespace App\Http\Controllers;

use App\Models\BayananulTourApplication;
use App\Models\ChildVacationApplication;
use App\Models\SanatoriumApplication;
use App\Models\SportApplication;
use App\Models\TouristSpotApplication;

class UserApplicationController extends Controller
{
    protected $types = [
        'sport' => SportApplication::class,
        'sanatorium' => SanatoriumApplication::class,
        'tourist_spot' => TouristSpotApplication::class,
        'bayananul_tour' => BayananulTourApplication::class,
        'child_vacation' => ChildVacationApplication::class,
    ];

    protected $typeLabels = [
        'sport' => 'спорт',
        'sanatorium' => 'санаторно-курортное лечение',
        'tourist_spot' => 'отдых',
        'bayananul_tour' => 'тур. базы Баянаул',
        'child_vacation' => 'отдых для детей',
    ];

    public function index()
    {
        $user = auth()->user();
        $allApplications = [];
        foreach ($this->types as $key => $modelClass) {
            $apps = $modelClass::where('user_id', $user->id)
                ->latest()->get();
            foreach ($apps as $app) {
                $allApplications[] = [
                    'id' => $app->id,
                    'type' => $key,
                    'title' => "Заявка на {$this->typeLabels[$key]} ID:{$app->id}>",
                    'created_at' => $app->created_at->toDateString(),
                    'status' => $app->status_label,
                ];
            }
        }
        usort($allApplications, fn($a, $b) => strtotime($b['created_at']) <=> strtotime($a['created_at']));
        return response()->json($allApplications);
    }

    public function show($type, $id)
    {
        if (!isset($this->types[$type])) {
            return response()->json(['message' => 'Тип заявки не найден'], 404);
        }
        $modelClass = $this->types[$type];
        $application = $modelClass::where('id', $id)
            ->where('user_id', auth()->id())->first();
        if (!$application) {
            return response()->json(['message' => 'Заявка не найдена'], 404);
        }
        $resourceClass = $modelClass . 'Resource';
        if (!class_exists($resourceClass)) {
            return response()->json(['message' => 'Resource не найден'], 500);
        }
        return new $resourceClass($application);
    }
}
