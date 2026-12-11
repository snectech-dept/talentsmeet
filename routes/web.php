<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\InstitutionController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Institution\InstitutionStudentController;
use App\Http\Controllers\Institution\InstitutionDashboardController;
use App\Http\Controllers\Institution\InstitutionProfileController;
use App\Http\Controllers\Student\StudentProfileController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PointsMasterController;
use App\Http\Controllers\Judge\JudgeDashboardController;
use App\Http\Controllers\Judge\JudgeProfileController;
use App\Http\Controllers\Admin\JudgeController;
use App\Http\Controllers\Student\EventParticipationController;
use App\Http\Controllers\Admin\EventParticipantController;
use App\Http\Controllers\Institution\InstitutionEventController;
use App\Http\Controllers\Judge\JudgeEventController;
use App\Http\Controllers\Common\ResultController;
use App\Http\Controllers\Institution\InstitutionResultController;
use App\Http\Controllers\Student\StudentResultController;
use App\Http\Controllers\Admin\AdminResultController;
use App\Http\Controllers\Admin\CoordinatorController;
use App\Http\Controllers\Coordinator\CoordinatorDashboardController;
use App\Http\Controllers\Coordinator\CoordinatorProfileController;
use App\Http\Controllers\Coordinator\CoordinatorEventController;
use App\Http\Controllers\Admin\StreamController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Student\StudentDashboardController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\RevaluationController as AdminRevaluationController;
use App\Http\Controllers\Institution\RevaluationController as InstitutionRevaluationController;



/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/events/download', [App\Http\Controllers\EventController::class, 'downloadAllEvents'])->name('events.download');
Route::get('/gallery', [HomeController::class, 'gallery'])->name('gallery');
Route::get('/videos', [HomeController::class, 'videos'])->name('videos');
Route::get('/leaderboard/download', [HomeController::class, 'downloadLeaderboard'])->name('leaderboard.download');
Route::get('/leaderboard/full', [HomeController::class, 'fullLeaderboard'])->name('leaderboard.full');
Route::post('/contact', [ContactMessageController::class, 'store'])->name('contact.store');
Route::get('/events', [HomeController::class, 'allEvents'])->name('events.all');




/*
|--------------------------------------------------------------------------
| Dashboard Redirection (Auto by Role)
|--------------------------------------------------------------------------
|
| When a logged-in user visits /dashboard, automatically redirect them
| to their respective dashboard page based on their role.
|
*/

Route::get('/dashboard', function () {
    $user = Auth::user();

    if (!$user) {
        return redirect()->route('login');
    }

    switch ($user->role) {
        case 'admin':
            return redirect()->route('admin.dashboard');
        case 'institution':
            return redirect()->route('institution.dashboard');
        case 'student':
            return redirect()->route('student.dashboard');
        case 'judge':
            return redirect()->route('judge.dashboard');
        case 'coordinator':
            return redirect()->route('coordinator.dashboard');
        default:
            return redirect()->route('home');
    }
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile Routes (for all authenticated users)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Student Dashboard
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');

        // 👇 Student Profile Routes
        Route::get('/profile', [StudentProfileController::class, 'edit'])
            ->name('profile.edit');
        Route::patch('/profile', [StudentProfileController::class, 'update'])
            ->name('profile.update');
        Route::get('/events/print-all', [EventParticipationController::class, 'printAll'])->name('events.printAll');
        Route::get('/events', [EventParticipationController::class, 'index'])->name('events.index');
        Route::get('/events/{event}', [EventParticipationController::class, 'show'])->name('events.show');
        Route::post('/events/{event}/register', [EventParticipationController::class, 'register'])->name('events.register');
        Route::delete('/events/{event}/unregister', [EventParticipationController::class, 'unregister'])->name('events.unregister');
        Route::get('/my-events', [EventParticipationController::class, 'myEvents'])->name('events.my');
        Route::get('events/{event}/result', [EventParticipationController::class, 'viewResult'])
            ->name('events.result');
        Route::get('/results', [ResultController::class, 'index'])->name('results.index');
        Route::get('/results/print', [ResultController::class, 'print'])->name('results.print');
        Route::get('/results/my-results', [StudentResultController::class, 'my'])->name('results.my-results');
        Route::get('/leaderboard', [ResultController::class, 'leaderboard'])
            ->name('leaderboard');
    });

/*
|--------------------------------------------------------------------------
| Institution Dashboard
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])
    ->prefix('institution')
    ->name('institution.')
    ->group(function () {
        // Institution Dashboard
        Route::get('/dashboard', [InstitutionDashboardController::class, 'index'])
            ->name('dashboard');

        // Institution’s own student management (CRUD)
        Route::resource('students', InstitutionStudentController::class);

        // Institution Profile Routes
        Route::get('/profile', [InstitutionProfileController::class, 'edit'])
            ->name('profile.edit');
        Route::patch('/profile', [InstitutionProfileController::class, 'update'])
            ->name('profile.update');
        Route::get('/events/print-all', [InstitutionEventController::class, 'printAll'])->name('events.printAll');
        // Institution Event Routes
        Route::get('/events', [InstitutionEventController::class, 'index'])->name('events.index');
        Route::get('/events/{event}', [InstitutionEventController::class, 'show'])->name('events.show');
        Route::get('/events/{event}/register', [InstitutionEventController::class, 'registerForm'])->name('events.registerForm');
        Route::post('/events/{event}/register', [InstitutionEventController::class, 'register'])->name('events.register');
        Route::delete('/participants/{participant}/unregister', [InstitutionEventController::class, 'unregister'])->name('participants.unregister');
        Route::get('/participations', [InstitutionEventController::class, 'participations'])->name('events.participations');
        Route::get('/events/{event}/result', [InstitutionEventController::class, 'viewResult'])
            ->name('events.result');
        Route::get('/results', [ResultController::class, 'index'])->name('results.index');
        Route::get('/results/print', [ResultController::class, 'print'])->name('results.print');
        Route::get('/results/institution', [InstitutionResultController::class, 'index'])->name('results.institution');
        Route::get('/leaderboard', [ResultController::class, 'leaderboard'])
            ->name('leaderboard');

        Route::get('/revaluation', [InstitutionRevaluationController::class, 'index'])->name('revaluation.index');
        Route::post('/revaluation/register', [InstitutionRevaluationController::class, 'register'])->name('revaluation.register');
        Route::post('/revaluation/{application}/pay', [InstitutionRevaluationController::class, 'pay'])->name('revaluation.pay');
        Route::get('/revaluation/marks', [InstitutionRevaluationController::class, 'marks'])->name('revaluation.marks');
        Route::post('/revaluation/{application}/marks', [InstitutionRevaluationController::class, 'storeMark'])->name('revaluation.marks.store');
        Route::get('/revaluation/print', [InstitutionRevaluationController::class, 'print'])->name('revaluation.print');
        Route::get('/revaluation/results', [InstitutionRevaluationController::class, 'results'])->name('revaluation.results');
    });


/*
|--------------------------------------------------------------------------
| Judge Dashboard
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])
    ->prefix('judge')
    ->name('judge.')
    ->group(function () {
        Route::get('/dashboard', [JudgeDashboardController::class, 'index'])->name('dashboard');
        Route::get('/events', [JudgeEventController::class, 'index'])->name('events.index');
        Route::get('/events/{event}', [JudgeEventController::class, 'show'])->name('events.show');
        // Route::patch('/participants/{participant}/update-status', [JudgeEventController::class, 'updateStatus'])
        //     ->name('participants.updateStatus');
        Route::get('/profile', [JudgeProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [JudgeProfileController::class, 'update'])->name('profile.update');
        Route::get('/events/{event}/view', [JudgeEventController::class, 'view'])
            ->name('events.view');
        Route::patch('/events/{event}/store-result', [JudgeEventController::class, 'storeResult'])
            ->name('events.storeResult');
    });

/*
|--------------------------------------------------------------------------
| Coordinator Dashboard
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','verified'])
    ->prefix('coordinator')
    ->name('coordinator.')
    ->group(function () {
        Route::get('/dashboard', [CoordinatorDashboardController::class,'index'])->name('dashboard');
        Route::get('/events', [CoordinatorEventController::class, 'index'])->name('events.index');
        Route::get('/events/{event}', [CoordinatorEventController::class, 'show'])->name('events.show');
        Route::get('/events/{event}/view', [CoordinatorEventController::class, 'view'])->name('events.view');
        Route::patch('/participants/{participant}/update-status', [CoordinatorEventController::class, 'updateStatus'])->name('participants.updateStatus');
        Route::patch('/participants/{participant}/update-slot', [CoordinatorEventController::class, 'updateSlot'])
            ->name('participants.updateSlot');
        Route::get('/profile', [CoordinatorProfileController::class,'edit'])->name('profile.edit');
        Route::patch('/profile', [CoordinatorProfileController::class,'update'])->name('profile.update');
});



/*
|--------------------------------------------------------------------------
| Admin Dashboard & Institution Management
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Admin main dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Institution management (CRUD + approve/reject)
    Route::resource('institutions', InstitutionController::class);
    Route::patch('/institutions/{institution}/approve', [InstitutionController::class, 'approve'])
        ->name('institutions.approve');
    Route::patch('/institutions/{institution}/reject', [InstitutionController::class, 'reject'])
        ->name('institutions.reject');
    // Student management (CRUD)
    Route::resource('students', StudentController::class);
    Route::get('/events/print-all', [EventController::class, 'printAll'])->name('events.printAll');
    Route::resource('events', EventController::class);
    Route::patch('events/{event}/toggle-status', [EventController::class,'toggleStatus'])->name('events.toggleStatus');
    Route::resource('categories', CategoryController::class);
    Route::resource('points', PointsMasterController::class);
    Route::resource('judges', JudgeController::class);
    // Event Participants Management
    Route::get('participants', [EventParticipantController::class, 'index'])->name('participants.index');
    Route::patch('participants/{participant}/update-status', [EventParticipantController::class, 'updateStatus'])
    ->name('admin.participants.updateStatus');
    Route::delete('participants/{participant}', [EventParticipantController::class, 'destroy'])->name('participants.destroy');
    Route::get('events/{event}/register', [EventController::class, 'registerForm'])->name('events.registerForm');
    Route::post('events/{event}/register', [EventController::class, 'register'])->name('events.register');
    Route::get('events/{event}/result', [EventController::class, 'showResultForm'])->name('events.result.form');
    Route::post('events/{event}/result', [EventController::class, 'storeResult'])->name('events.result.store');
    Route::get('/results', [ResultController::class, 'index'])->name('results.index');
    Route::get('/results/print', [ResultController::class, 'print'])->name('results.print');
    Route::get('/results/overall', [AdminResultController::class, 'view'])->name('results.view');
    Route::get('/leaderboard', [ResultController::class, 'leaderboard'])
            ->name('leaderboard');
    Route::resource('coordinators', CoordinatorController::class);
    Route::resource('streams', StreamController::class);
    Route::resource('galleries', GalleryController::class);
    Route::resource('videos', VideoController::class)->except(['show', 'edit', 'update']);
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
    Route::resource('faqs', FaqController::class);
    Route::get('/contact-messages', [ContactMessageController::class, 'index'])->name('contact_messages.index');
    Route::get('/contact-messages/{message}', [ContactMessageController::class, 'show'])->name('contact_messages.show');
    Route::delete('/contact-messages/{message}', [ContactMessageController::class, 'destroy'])->name('contact_messages.destroy');

    Route::get('/revaluation', [AdminRevaluationController::class, 'index'])->name('revaluation.index');
    Route::post('/revaluation/exams/{exam}/publish', [AdminRevaluationController::class, 'publish'])->name('revaluation.publish');
    Route::get('/revaluation/refunds', [AdminRevaluationController::class, 'refunds'])->name('revaluation.refunds');
    Route::post('/revaluation/refunds/{refund}/process', [AdminRevaluationController::class, 'processRefund'])->name('revaluation.refunds.process');
    Route::get('/revaluation/print', [AdminRevaluationController::class, 'print'])->name('revaluation.print');

});

/*
|--------------------------------------------------------------------------
| Authentication Routes (Breeze / Fortify)
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';
