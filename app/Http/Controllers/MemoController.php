<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Memo;

class MemoController extends Controller
{
    public function index()
    {
        $memos = Memo::latest()->get();

        return view('dashboard', compact('memos'));
    }

    public function create()
    {
        return view('memos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        Memo::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'user_id' => auth()->id(),
        ]);
        
        return redirect()->route('dashboard');
    }

    public function edit(Memo $memo)
    {
        return view('memos.edit', compact('memo'));
    }

    public function update(Request $request, Memo $memo)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $memo->update($validated);

        return redirect()->route('dashboard');
    }

    public function destroy(Memo $memo)
    {
        if ($memo->user_id !== auth()->id()) {
            abort(403);
        }
        $memo->delete();

        return redirect()
        ->route('memos.index')
        ->with('success', 'メモを削除しました');
    }
}
