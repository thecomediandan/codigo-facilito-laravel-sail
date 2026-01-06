<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function store(Request $request): RedirectResponse {
        $request->validate([
            'body' => 'required',
        ]);

        // $request->user()->posts()->create([
        //     'body' => $request->body,
        // ]);

        $request->user()->posts()->create($request->all());

        return back();
    }
}
