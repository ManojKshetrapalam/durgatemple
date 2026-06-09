<?php

namespace App\Http\Controllers;

use App\Models\StaticPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PagesController extends Controller
{
    public function show($key, Request $request)
    {
        $page = StaticPage::where('key', $key)->firstOrFail();

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'page' => $page]);
        }

        return view('pages.show', compact('page'));
    }

    public function editIndex()
    {
        $pages = StaticPage::all();
        return view('admin.pages.index', compact('pages'));
    }

    public function edit($key)
    {
        $page = StaticPage::where('key', $key)->firstOrFail();
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, $key)
    {
        $page = StaticPage::where('key', $key)->firstOrFail();

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        if ($validator->fails()) {
            if ($request->wantsJson()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        $page->update($request->only('title', 'content'));

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Page updated successfully',
                'page' => $page
            ]);
        }

        return redirect()->route('admin.pages.index')->with('success', 'Page updated successfully.');
    }
}
