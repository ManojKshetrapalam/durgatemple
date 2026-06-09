<?php

namespace App\Http\Controllers;

use App\Models\Temple;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TempleController extends Controller
{
    public function index(Request $request)
    {
        if ($request->is('admin*') && auth()->check() && auth()->user()->isStaff()) {
            if (auth()->user()->isManager()) {
                $temples = Temple::withCount('festivals')->where('id', auth()->user()->temple_id)->get();
            } else {
                $temples = Temple::withCount('festivals')->get();
            }
            if ($request->wantsJson()) {
                return response()->json(['status' => 'success', 'temples' => $temples]);
            }
            return view('admin.temples.index', compact('temples'));
        }

        $temples = Temple::withCount('festivals')->get();

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'temples' => $temples]);
        }

        return view('devotee.temples.index', compact('temples'));
    }

    public function show($id, Request $request)
    {
        $temple = Temple::with('festivals')->findOrFail($id);

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'temple' => $temple]);
        }

        return view('devotee.temples.show', compact('temple'));
    }

    public function create()
    {
        return view('admin.temples.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'opening_time' => 'required',
            'closing_time' => 'required',
            'theme_tint' => 'required|in:default,durga,shiva,vishnu,ganesha',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            if ($request->wantsJson()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        $data = $request->only('name', 'description', 'location', 'opening_time', 'closing_time', 'theme_tint');

        if ($request->hasFile('image')) {
            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('images'), $imageName);
            $data['image_path'] = $imageName;
        } else {
            // Default image based on theme if not uploaded
            $data['image_path'] = 'temple_' . $data['theme_tint'] . '.jpg';
        }

        $temple = Temple::create($data);

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Temple registered successfully',
                'temple' => $temple
            ], 201);
        }

        return redirect()->route('admin.temples.index')->with('success', 'Temple added successfully.');
    }

    public function edit($id)
    {
        $user = auth()->user();
        if ($user->isManager() && $user->temple_id != $id) {
            abort(403, 'Unauthorized action.');
        }

        $temple = Temple::findOrFail($id);
        return view('admin.temples.edit', compact('temple'));
    }

    public function update(Request $request, $id)
    {
        $user = auth()->user();
        if ($user->isManager() && $user->temple_id != $id) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Unauthorized action.'], 403);
            }
            abort(403, 'Unauthorized action.');
        }

        $temple = Temple::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'opening_time' => 'required',
            'closing_time' => 'required',
            'theme_tint' => 'required|in:default,durga,shiva,vishnu,ganesha',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            if ($request->wantsJson()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        $data = $request->only('name', 'description', 'location', 'opening_time', 'closing_time', 'theme_tint');

        if ($request->hasFile('image')) {
            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('images'), $imageName);
            $data['image_path'] = $imageName;
        }

        $temple->update($data);

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Temple updated successfully',
                'temple' => $temple
            ]);
        }

        return redirect()->route('admin.temples.index')->with('success', 'Temple updated successfully.');
    }

    public function destroy(Request $request, $id)
    {
        $user = auth()->user();
        if ($user->isManager()) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Unauthorized action.'], 403);
            }
            abort(403, 'Unauthorized action.');
        }

        $temple = Temple::findOrFail($id);
        $temple->delete();

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'message' => 'Temple deleted successfully.']);
        }

        return redirect()->route('admin.temples.index')->with('success', 'Temple deleted successfully.');
    }
}
