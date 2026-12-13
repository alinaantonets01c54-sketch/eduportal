<?php

namespace App\Http\Controllers;

use App\Models\Appeal;
use Illuminate\Support\Facades\Gate;

class AppealController extends Controller
{
    // ПР 3-17: доступ до звернення перевіряє AppealPolicy (метод view).
    public function show(Appeal $appeal)
    {
        Gate::authorize('view', $appeal);
        return view('appeals.show', compact('appeal'));
    }
}
