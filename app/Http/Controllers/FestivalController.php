<?php

namespace App\Http\Controllers;

use App\Models\Festival;
use App\Models\Temple;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FestivalController extends Controller
{
    public function index(Request $request)
    {
        if ($request->is('admin*') && auth()->check() && auth()->user()->isStaff()) {
            $user = auth()->user();
            if ($user->isManager()) {
                $festivals = Festival::with('temple')->where('temple_id', $user->temple_id)->orderBy('date', 'asc')->get();
                $temples = Temple::where('id', $user->temple_id)->get();
            } else {
                $festivals = Festival::with('temple')->orderBy('date', 'asc')->get();
                $temples = Temple::all();
            }
            if ($request->wantsJson()) {
                return response()->json(['status' => 'success', 'festivals' => $festivals]);
            }
            return view('admin.festivals.index', compact('festivals', 'temples'));
        }

        $festivals = Festival::with('temple')->orderBy('date', 'asc')->get();

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'festivals' => $festivals]);
        }

        return view('devotee.festivals.index', compact('festivals'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        if ($user->isManager()) {
            $request->merge(['temple_id' => $user->temple_id]);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'temple_id' => 'nullable|exists:temples,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            if ($request->wantsJson()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        $data = $request->only('name', 'description', 'date', 'temple_id');

        if ($request->hasFile('image')) {
            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('images'), $imageName);
            $data['image_path'] = $imageName;
        } else {
            $data['image_path'] = 'festival_default.jpg';
        }

        $festival = Festival::create($data);

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Festival created successfully',
                'festival' => $festival
            ], 201);
        }

        return redirect()->route('admin.festivals.index')->with('success', 'Festival added successfully.');
    }

    public function edit($id)
    {
        $festival = Festival::findOrFail($id);
        $user = auth()->user();
        if ($user->isManager() && $festival->temple_id != $user->temple_id) {
            abort(403, 'Unauthorized action.');
        }

        if ($user->isManager()) {
            $temples = Temple::where('id', $user->temple_id)->get();
        } else {
            $temples = Temple::all();
        }
        return view('admin.festivals.edit', compact('festival', 'temples'));
    }

    public function update(Request $request, $id)
    {
        $festival = Festival::findOrFail($id);
        $user = auth()->user();
        if ($user->isManager()) {
            if ($festival->temple_id != $user->temple_id) {
                if ($request->wantsJson()) {
                    return response()->json(['message' => 'Unauthorized action.'], 403);
                }
                abort(403, 'Unauthorized action.');
            }
            $request->merge(['temple_id' => $user->temple_id]);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'temple_id' => 'nullable|exists:temples,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            if ($request->wantsJson()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        $data = $request->only('name', 'description', 'date', 'temple_id');

        if ($request->hasFile('image')) {
            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('images'), $imageName);
            $data['image_path'] = $imageName;
        }

        $festival->update($data);

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Festival updated successfully',
                'festival' => $festival
            ]);
        }

        return redirect()->route('admin.festivals.index')->with('success', 'Festival updated successfully.');
    }

    public function destroy(Request $request, $id)
    {
        $festival = Festival::findOrFail($id);
        $user = auth()->user();
        if ($user->isManager() && $festival->temple_id != $user->temple_id) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Unauthorized action.'], 403);
            }
            abort(403, 'Unauthorized action.');
        }

        $festival->delete();

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'message' => 'Festival deleted successfully.']);
        }

        return redirect()->route('admin.festivals.index')->with('success', 'Festival deleted successfully.');
    }
}
