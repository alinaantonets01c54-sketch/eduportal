<?php

use App\Models\Appeal;
use App\Models\LabNote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Навчальний полігон OWASP для EduPortal. Підключається лише в APP_ENV=local/testing.
Route::middleware('auth')->prefix('lab')->group(function () {
    Route::get('/', function () {
        $notes = LabNote::where('user_id', Auth::id())->latest('id')->get();
        $appeals = Appeal::where('user_id', Auth::id())->latest('id')->get();
        return view('lab.index', compact('notes', 'appeals'));
    })->name('lab');

    Route::post('/notes', function (Request $request) {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'body' => ['required', 'string', 'max:2000'],
        ]);

        LabNote::create(['user_id' => Auth::id(), ...$data]);
        return redirect('/lab')->with('success', 'Нотатку збережено');
    })->middleware('throttle:10,1');

    // DELIBERATELY VULNERABLE: no object-level authorization.
    Route::get('/unsafe/notes/{id}', function (int $id) {
        $note = LabNote::findOrFail($id);
        return view('lab.show', ['note' => $note, 'unsafe' => true]);
    });

    // FIXED: an authenticated user may view only their own note.
    Route::get('/safe/notes/{id}', function (int $id) {
        $note = LabNote::whereKey($id)
            ->where('user_id', Auth::id())
            ->firstOrFail();
        return view('lab.show', ['note' => $note, 'unsafe' => false]);
    });

    // DELIBERATELY VULNERABLE: query text interpolated into raw SQL.
    Route::get('/unsafe/search', function (Request $request) {
        $q = (string) $request->query('q', '');
        $sql = "SELECT id, title, user_id FROM lab_notes "
            . "WHERE user_id = " . Auth::id()
            . " AND title LIKE '%{$q}%'";
        $rows = DB::select($sql);
        return view('lab.search', ['rows' => $rows, 'q' => $q, 'unsafe' => true]);
    });

    // FIXED: parameter binding through Query Builder.
    Route::get('/safe/search', function (Request $request) {
        $q = (string) $request->query('q', '');
        $rows = DB::table('lab_notes')
            ->select('id', 'title', 'user_id')
            ->where('user_id', Auth::id())
            ->where('title', 'like', "%{$q}%")
            ->get();
        return view('lab.search', ['rows' => $rows, 'q' => $q, 'unsafe' => false]);
    });

    // Індивідуальне доповнення. DELIBERATELY VULNERABLE: звернення за ID без перевірки автора.
    Route::get('/unsafe/appeals/{id}', function (int $id) {
        $appeal = Appeal::findOrFail($id);
        return view('appeals.show', ['appeal' => $appeal, 'unsafe' => true]);
    });
});
