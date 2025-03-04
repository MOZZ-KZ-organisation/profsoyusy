<?php

namespace App\Http\Controllers;

use App\Http\Requests\SurveyRequest;
use App\Models\Survey;
use Illuminate\Http\Request;

class SurveyAdminController extends Controller
{
    public function index()
    {
        $surveys = Survey::latest()->paginate(10);
        return view('surveys.index', compact('surveys'));
    }

    public function show(Survey $survey)
    {
        return view('surveys.show', compact('survey'));
    }

    public function create()
    {
        return view('surveys.create');
    }

    public function store(SurveyRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('images')) {
            $data['images'] = array_map(function ($image) {
                return $image->store('surveys', 'public');
            }, $request->file('images'));
        } else {
            $data['images'] = [];
        }
        $survey = Survey::create([
            'title' => $data['title'],
            'questions' => json_encode($data['questions']),
            'images' => json_encode($data['images']),
        ]);
        return response()->json(['message' => 'Анкета создана!', 'survey' => $survey], 201);
    }

    public function edit(Survey $survey)
    {
        return view('surveys.edit', compact('survey'));
    }

    public function update(SurveyRequest $request, $id)
    {
        $data = $request->validated();
        if ($request->hasFile('images')) {
            $data['images'] = array_map(function ($image) {
                return $image->store('surveys', 'public');
            }, $request->file('images'));
        } else {
            $data['images'] = [];
        }
        $survey = Survey::findOrFail($id);
        $survey->update([
            'title' => $request->title,
            'questions' => json_encode($request->questions),
            'images' => json_encode($data['images']),
        ]);
        return redirect()->route('surveys.index')->with('success', 'Анкета обновлена!');
    }

    public function destroy(Survey $survey)
    {
        $survey->delete();
        return redirect()->route('surveys.index')->with('success', 'Анкета удалена!');
    }
}
