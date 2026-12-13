<?php

namespace App\Http\Controllers;

use App\Models\Appeal;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function show()
    {
        return view('contacts');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:150'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
        ]);
        $request->user()->appeals()->create($data);
        return redirect()->route('contacts')->with('success', 'Звернення надіслано кураторці');
    }
}
