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
use App\Http\Controllers\Admin\AdminResultPosterController;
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
use App\Http\Controllers\StudentIdCardController;
use App\Http\Controllers\StagePassController;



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
Route::get('/leaderboard/live', [HomeController::class, 'liveLeaderboard'])->name('leaderboard.live');
Route::get('/api/leaderboard', [HomeController::class, 'leaderboardData'])->name('api.leaderboard');
Route::post('/contact', [ContactMessageController::class, 'store'])->name('contact.store');
Route::get('/events', [HomeController::class, 'allEvents'])->name('events.all');
Route::get('/stage-pass/{token}', [StagePassController::class, 'show'])->name('stage-pass.show');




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
        Route::get('/id-card', [StudentIdCardController::class, 'downloadForStudent'])->name('idCard.download');

        // ðŸ‘‡ Student Profile Routes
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

        // Institutionâ€™s own student management (CRUD)
        Route::get('students/id-cards/download-all', [StudentIdCardController::class, 'downloadAllForInstitution'])->name('students.idCards.downloadAll');
        Route::get('students/{student}/id-card', [StudentIdCardController::class, 'downloadForInstitution'])->name('students.idCard.download');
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
        Route::get('/scan', [CoordinatorEventController::class, 'scanSelector'])->name('scan.index');
        Route::get('/events', [CoordinatorEventController::class, 'index'])->name('events.index');
        Route::get('/events/{event}/scan', [CoordinatorEventController::class, 'scan'])->name('events.scan');
        Route::post('/events/{event}/scan-assign', [CoordinatorEventController::class, 'scanAssign'])->name('events.scanAssign');
        Route::get('/events/{event}', [CoordinatorEventController::class, 'show'])->name('events.show');
        Route::get('/events/{event}/view', [CoordinatorEventController::class, 'view'])->name('events.view');
        Route::patch('/participants/{participant}/update-status', [CoordinatorEventController::class, 'updateStatus'])->name('participants.updateStatus');
        Route::patch('/participants/{participant}/update-slot', [CoordinatorEventController::class, 'updateSlot'])
            ->name('participants.updateSlot');
        Route::delete('/participants/{participant}/clear-slot', [CoordinatorEventController::class, 'clearSlot'])
            ->name('participants.clearSlot');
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
    Route::get('/institutions/{institution}/attendance-sheet', [InstitutionController::class, 'downloadAttendanceSheet'])->name('institutions.attendanceSheet');
    Route::resource('institutions', InstitutionController::class);
    Route::patch('/institutions/{institution}/approve', [InstitutionController::class, 'approve'])
        ->name('institutions.approve');
    Route::patch('/institutions/{institution}/reject', [InstitutionController::class, 'reject'])
        ->name('institutions.reject');
    // Student management (CRUD)
    Route::get('students/id-cards/download-all', [StudentIdCardController::class, 'downloadAllForAdmin'])->name('students.idCards.downloadAll');
    Route::get('students/stage-id-cards/download-all', [StudentIdCardController::class, 'downloadAllStageForAdmin'])->name('students.stageIdCards.downloadAll');
    Route::get('students/{student}/id-card', [StudentIdCardController::class, 'downloadForAdmin'])->name('students.idCard.download');
    Route::get('students/{student}/stage-id-card', [StudentIdCardController::class, 'downloadStageForAdmin'])->name('students.stageIdCard.download');
    Route::resource('students', StudentController::class);
    Route::get('/events/print-all', [EventController::class, 'printAll'])->name('events.printAll');
    Route::resource('events', EventController::class);
    Route::patch('events/{event}/toggle-status', [EventController::class,'toggleStatus'])->name('events.toggleStatus');
    Route::post('/events/toggle-registration', [SettingController::class, 'toggleRegistration'])->name('events.toggleRegistration');
    Route::post('/students/toggle-id-card-download', [SettingController::class, 'toggleIdCardDownload'])->name('students.toggleIdCardDownload');
    Route::resource('categories', CategoryController::class);
    Route::resource('points', PointsMasterController::class);
    Route::resource('judges', JudgeController::class);
    // Event Participants Management
    Route::get('participants/pdf', [EventParticipantController::class, 'downloadPdf'])->name('participants.pdf');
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
    Route::get('/results/posters', [AdminResultPosterController::class, 'index'])->name('results.posters.index');
    Route::get('/results/posters/{event}/preview', [AdminResultPosterController::class, 'preview'])->name('results.posters.preview');
    Route::get('/results/posters/{event}/download', [AdminResultPosterController::class, 'download'])->name('results.posters.download');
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

});

/*
|--------------------------------------------------------------------------
| Authentication Routes (Breeze / Fortify)
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';
