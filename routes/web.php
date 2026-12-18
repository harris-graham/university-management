<?php

declare(strict_types=1);

use App\Http\Controllers\LogoutController;
use App\Livewire\Academic\ClassList;
use App\Livewire\Academic\OpenYearForm;
use App\Livewire\Academic\SubjectIndex;
use App\Livewire\Assessment\ExamIndex;
use App\Livewire\Assessment\GradeSheet;
use App\Livewire\Auth\Login;
use App\Livewire\Dashboard;
use App\Livewire\Enrollment\EditStudentForm;
use App\Livewire\Enrollment\EnrollStudentForm;
use App\Livewire\Enrollment\ReEnrollStudentForm;
use App\Livewire\Enrollment\StudentIndex;
use App\Livewire\Profile\EditProfile;
use App\Livewire\Results\ClassResults;
use App\Livewire\Results\StudentTranscript;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::livewire('/login', Login::class)->name('login');
});

Route::middleware('auth')->group(function (): void {
    Route::redirect('/', '/tableau-de-bord');
    Route::livewire('/tableau-de-bord', Dashboard::class)->name('dashboard');
    Route::livewire('/profil', EditProfile::class)->name('profile');
    Route::post('/deconnexion', LogoutController::class)->name('logout');

    Route::livewire('/classes', ClassList::class)->name('classes.index');
    Route::livewire('/classes/{niveau}/{mention}/matieres', SubjectIndex::class)->name('subjects.index');
    Route::livewire('/annees/nouvelle', OpenYearForm::class)->name('years.create');

    Route::livewire('/classes/{niveau}/{mention}/etudiants', StudentIndex::class)->name('students.index');
    Route::livewire('/classes/{niveau}/{mention}/examens', ExamIndex::class)->name('exams.index');
    Route::livewire('/examens/{exam}/notes', GradeSheet::class)->name('grades.index');
    Route::livewire('/classes/{niveau}/{mention}/resultats', ClassResults::class)->name('results.index');
    Route::livewire('/etudiants/{student}/releve', StudentTranscript::class)->name('students.transcript');
    Route::livewire('/etudiants/inscription', EnrollStudentForm::class)->name('students.enroll');
    Route::livewire('/etudiants/{student}/modifier', EditStudentForm::class)->name('students.edit');
    Route::livewire('/etudiants/{student}/reinscription', ReEnrollStudentForm::class)->name('students.reenroll');
});
