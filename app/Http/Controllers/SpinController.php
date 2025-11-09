<?php

namespace App\Http\Controllers;

use App\Models\Spin;
use Illuminate\Http\Request;

class SpinController extends Controller
{
    public function index()
    {
        $recent = Spin::latest()->take(6)->get();
        return view('spin', compact('recent'));
    }

    public function play()
    {
        return view('spin-play');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'reward' => 'required|string',
            'value' => 'nullable|integer',
        ]);

        $spin = Spin::create([
            'user_id' => auth()->id(),
            'reward' => $data['reward'],
            'value' => $data['value'] ?? 0,
            'ip' => $request->ip(),
        ]);

        return response()->json(['status' => 'ok', 'spin' => $spin]);
    }
}
