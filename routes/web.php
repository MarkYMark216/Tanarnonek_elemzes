<?php

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Inspection;
use Illuminate\Support\Facades\Auth;



Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard', [
        'talalat_nev' => null,
        'user' => null,
        'inspections' => collect(),
        'hiba' => null,
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::post('/dashboard', function (Request $request) {
    $nev = $request->input('nev');

    $user = User::where('name', $nev)->first();

    $inspections = $user 
        ? Inspection::with('recorder')->where('recordedid', $user->id)->get()
        : collect();

    return view('dashboard', [
        'talalat_nev' => $user?->name,
        'hiba' => $user ? null : 'Nincs ilyen nevű felhasználó!',
        'inspections' => $inspections,
        'user' => $user, 
    ]);
})->middleware(['auth', 'verified'])->name('dashboard.search');



Route::post('/inspection/store', function(Request $request) {
    $user = Auth::user();

    // Felhasználó role-jainak lekérdezése a user_role táblából
    $roles = DB::table('user_role')->where('userid', $user->id)->pluck('roleid')->toArray();

    // Ellenőrzés: csak 1, 2 vagy 4 engedélyezett
    if (!array_intersect($roles, [1, 2, 4])) {
        return redirect()->route('dashboard')->with('hiba', 'Nincs jogosultságod beírást rögzíteni!');
    }

    // Validáció
    $request->validate([
        'record' => 'required|string',
        'recordedid' => 'required|integer|exists:users,id',
        'roomid' => 'required|integer|exists:rooms,roomid',
    ]);

    // Mentés
    Inspection::create([
        'record' => $request->record,
        'recordedid' => $request->recordedid,
        'recorderid' => $user->id,
        'roomid' => $request->roomid,
        'date' => now(),
        'user_presence' => '1',
    ]);

    return redirect()->route('dashboard')->with('success', 'Beírás mentve!');
})->middleware(['auth', 'verified'])->name('inspection.store');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
