<?php

namespace App\Http\Controllers;

use App\Http\Resources\BayanulTourApplicationHistoryResource;
use App\Http\Resources\ChildVacationApplicationHistoryResource;
use App\Http\Resources\SanatoriumApplicationHistoryResource;
use App\Http\Resources\SportApplicationHistoryResource;
use App\Http\Resources\TouristSpotApplicationHistoryResource;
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
                    'title' => "Заявка на {$this->typeLabels[$key]} ID:{$app->id}",
                    'created_at' => $app->created_at->toDateString(),
                    'status' => $app->status_label,
                ];
            }
        }
        usort($allApplications, fn($a, $b) => strtotime($b['created_at']) <=> strtotime($a['created_at']));
        return response()->json($allApplications);
    }

    protected array $historyResources = [
        'sport' => SportApplicationHistoryResource::class,
        'sanatorium' => SanatoriumApplicationHistoryResource::class,
        'tourist_spot' => TouristSpotApplicationHistoryResource::class,
        'bayananul_tour' => BayanulTourApplicationHistoryResource::class,
        'child_vacation' => ChildVacationApplicationHistoryResource::class,
    ];

    public function show(string $type, int $id)
    {
        if (!isset($this->types[$type], $this->historyResources[$type])) {
            return response()->json(['message' => 'Тип заявки не найден'], 404);
        }
        $modelClass = $this->types[$type];
        $resourceClass = $this->historyResources[$type];
        $application = $modelClass::query()
            ->where('id', $id)
            ->where('user_id', auth()->id())->first();
        if (!$application) {
            return response()->json(['message' => 'Заявка не найдена'], 404);
        }
        return new $resourceClass($application);
    }
}
