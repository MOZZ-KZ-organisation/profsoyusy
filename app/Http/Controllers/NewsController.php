<?php

namespace App\Http\Controllers;

use App\Http\Requests\NewsRequest;
use App\Http\Resources\NewsResource;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::all();
        return NewsResource::collection($news);
    }

    public function show($id)
    {
        $news = News::find($id);
        if (is_null($news)) {
            return response()->json(['message' => 'News not found'], 404);
        }
        return new NewsResource($news);
    }

    public function store(NewsRequest $request)
    {
        News::create($request->validated());
        return response()->json(['message' => 'News created successfully'], 201);
    }

    public function update(NewsRequest $request, $id)
    {
        $news = News::find($id);
        if (is_null($news)) {
            return response()->json(['message' => 'News not found'], 404);
        }
        $news->update($request->validated());
        return response()->json(['message' => 'News updated successfully'], 201);
    }

    public function destroy($id)
    {
        $news = News::find($id);
        if (is_null($news)) {
            return response()->json(['message' => 'News not found'], 404);
        }
        $news->delete();
        return response()->json(null, 204);
    }
}
