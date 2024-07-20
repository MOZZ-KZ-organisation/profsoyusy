<?php

namespace App\Http\Controllers;

use App\Http\Requests\SanatoriumApplicationRequest;
use App\Http\Requests\SanatoriumRequest;
use App\Http\Resources\SanatoriumApplicationResource;
use App\Http\Resources\SanatoriumResource;
use App\Models\Sanatorium;
use App\Models\SanatoriumApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SanatoriumController extends Controller
{
    public function index()
    {
        $sanatoriums = Sanatorium::all();
        return SanatoriumResource::collection($sanatoriums);
    }

    public function show($id)
    {
        $sanatorium = Sanatorium::find($id);
        if (is_null($sanatorium)) {
            return response()->json(['message' => 'Sanatorium not found'], 404);
        }
        return new SanatoriumResource($sanatorium);
    }

    public function store(SanatoriumRequest $request)
    {
        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');
        }
        Sanatorium::create([
            'name' => $request->name,
            'description' => $request->description,
            'image_path' => $path ? Storage::url($path) : null,
        ]);
        return response()->json(['message' => 'Sanatorium created successfully'], 201);
    }

    public function update(SanatoriumRequest $request, $id)
    {
        $sanatorium = Sanatorium::find($id);
        if (is_null($sanatorium)) {
            return response()->json(['message' => 'Sanatorium not found'], 404);
        }
        $path = $sanatorium->image_path;
        if ($request->hasFile('image')) {
            if ($path) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $path));
            }
            $path = $request->file('image')->store('images', 'public');
        }
        $sanatorium->update([
            'name' => $request->name,
            'description' => $request->description,
            'image_path' => $path ? Storage::url($path) : $sanatorium->image_path,
        ]);
        return response()->json(['message' => 'Sanatorium updated successfully'], 201);
    }

    public function destroy($id)
    {
        $sanatorium = Sanatorium::find($id);
        if (is_null($sanatorium)) {
            return response()->json(['message' => 'Sanatorium not found'], 404);
        }
        if ($sanatorium->image_path) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $sanatorium->image_path));
        }
        $sanatorium->delete();
        return response()->json(null, 204);
    }

    public function apply(SanatoriumApplicationRequest $request)
    {
        SanatoriumApplication::create([
            'user_id' => Auth::id(),
            'sanatorium_id' => $request->sanatorium_id,
        ]);
        return response()->json(['message' => 'Application submitted successfully'], 201);
    }

    public function applications()
    {
        $applications = SanatoriumApplication::with('user', 'sanatorium')->get();
        return SanatoriumApplicationResource::collection($applications);
    }

    public function destroyApplication($id)
    {
        $application = SanatoriumApplication::find($id);
        if (is_null($application)) {
            return response()->json(['message' => 'Application not found'], 404);
        }
        $application->delete();
        return response()->json(['message' => 'Application deleted successfully'], 200);
    }
}
