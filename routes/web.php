<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\EleveController as AdminEleve;
use App\Http\Controllers\Admin\ClasseController;
use App\Http\Controllers\Admin\MatiereController;
use App\Http\Controllers\Admin\AnnonceController;
use App\Http\Controllers\Admin\EmploiDuTempsController;
use App\Http\Controllers\Admin\RapportController;
use App\Http\Controllers\Professeur\NoteController as ProfNote;
use App\Http\Controllers\Professeur\AbsenceController as ProfAbsence;
use App\Http\Controllers\Eleve\NoteController as EleveNote;
use App\Http\Controllers\Eleve\BulletinController as EleveBulletin;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'professeur') {
        return redirect()->route('professeur.notes.index');
    } elseif ($user->role === 'eleve' || $user->role === 'parent') {
        return redirect()->route('eleve.dashboard');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    Route::resource('users', UserController::class);
    Route::resource('eleves', AdminEleve::class);
    Route::resource('classes', ClasseController::class);
    Route::resource('matieres', MatiereController::class);
    Route::resource('annonces', AnnonceController::class);
    Route::resource('emplois-du-temps', EmploiDuTempsController::class);
    Route::get('/rapports', [RapportController::class, 'index'])->name('rapports');
});

Route::middleware(['auth', 'role:professeur'])->prefix('professeur')->name('professeur.')->group(function () {
    Route::get('/notes', [ProfNote::class, 'index'])->name('notes.index');
    Route::post('/notes', [ProfNote::class, 'store'])->name('notes.store');
    Route::resource('absences', ProfAbsence::class);
});

Route::middleware(['auth', 'role:eleve,parent'])->prefix('eleve')->group(function () {
    Route::get('/dashboard', [EleveNote::class, 'dashboard'])->name('eleve.dashboard');
    Route::get('/notes', [EleveNote::class, 'index'])->name('eleve.notes.index');
    Route::get('/bulletin', [EleveBulletin::class, 'index'])->name('eleve.bulletin.index');
    Route::get('/bulletin/telecharger', [EleveBulletin::class, 'telecharger'])->name('eleve.bulletin.telecharger');

    Route::get('/parent/dashboard', [EleveNote::class, 'dashboard'])->name('parent.dashboard');
    Route::get('/parent/notes', [EleveNote::class, 'index'])->name('parent.notes.index');
    Route::get('/parent/bulletin', [EleveBulletin::class, 'index'])->name('parent.bulletin.index');
    Route::get('/parent/bulletin/telecharger', [EleveBulletin::class, 'telecharger'])->name('parent.bulletin.telecharger');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
