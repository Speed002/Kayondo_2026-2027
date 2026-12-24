<?php

use App\Http\Controllers\Account\AccountIndexController;
use App\Http\Controllers\Account\SecurityIndexController;
use App\Http\Controllers\Auth\LoginIndexController;
use App\Http\Controllers\Auth\RecoverIndexController;
use App\Http\Controllers\Auth\RegisterIndexController;
use App\Http\Controllers\Auth\ResetIndexController;
use App\Http\Controllers\Auth\TwoFactorIndexController;
use App\Http\Controllers\ClientCloneIndexController;
use App\Http\Controllers\ClientCloneStoreController;
use App\Http\Controllers\ClientCreateController;
use App\Http\Controllers\ClientIndexController;
use App\Http\Controllers\ClientMotorcycleController;
use App\Http\Controllers\ClientShowController;
use App\Http\Controllers\ClientStoreController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeleteClientController;
use App\Http\Controllers\DeleteClientDocumentController;
use App\Http\Controllers\DeleteClientDocumentIndexController;
use App\Http\Controllers\DeleteClientIndexController;
use App\Http\Controllers\FileDownloadController;
use App\Http\Controllers\FileStoreController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MessageIndexController;
use App\Http\Controllers\PDFDownloadController;
use App\Http\Controllers\SearchClientIndexController;
use App\Http\Controllers\UpdateClientLoanInfoController;
use App\Http\Controllers\UpdateClientMotorInfoController;
use App\Http\Controllers\UpdateClientPersonalInfoController;
use App\Http\Controllers\UpdateClientPhotoController;
use App\Http\Controllers\UpdateClientRefereeInfoController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', HomeController::class)->name('home');
Route::get('/dashboard', DashboardController::class)->name('dashboard')->middleware('verified');
// ->middleware(RequirePassword::using(null, 1));

if (Features::enabled(Features::registration())) {
    Route::get('/auth/register', RegisterIndexController::class)->name('auth.register');
}

Route::get('/auth/login', LoginIndexController::class)->name('auth.login');

if (Features::enabled(Features::updateProfileInformation())) {
    Route::get('/account', AccountIndexController::class)->name('account.index');
}

if (Features::hasSecurityFeatures()) {
    Route::get('/account/security', SecurityIndexController::class)->name('account.security.index');
}

if (Features::enabled(Features::twoFactorAuthentication())) {
    Route::get('/auth/two-factor', TwoFactorIndexController::class)->name('auth.two-factor');
}

if (Features::enabled(Features::resetPasswords())) {
    Route::get('/auth/recover', RecoverIndexController::class)->name('auth.recover');
    Route::get('/auth/reset', ResetIndexController::class)->name('password.reset');
}

/*
|--------------------------------------------------------------------------
| Signed-in staff only
|--------------------------------------------------------------------------
| Every client, motor, loan, file and document route needs a logged-in,
| verified user. Previously several of these (store, update, delete, PDF
| downloads, file uploads) were reachable without logging in.
*/
Route::middleware(['auth', 'verified'])->group(function () {
    // Clients
    Route::get('/clients', ClientIndexController::class)->name('clients');
    Route::get('/client-create', [ClientCreateController::class, 'index'])->name('client.create');
    Route::post('/client/store', ClientStoreController::class)->name('store.client');
    // Clients are looked up by id (names are not unique: several clients share a name)
    Route::get('/client/{client}', ClientShowController::class)->name('client.show');
    Route::get('/client/{client}/motor/{motor}', ClientMotorcycleController::class)->name('client-motor');
    Route::get('/messages', MessageIndexController::class)->name('messages');

    // Clone a client's agreement onto a new motor
    Route::get('/client/{client}/clone', ClientCloneIndexController::class)->name('client.clone');
    Route::post('/client/clone/store', ClientCloneStoreController::class)->name('client.clone.store');

    // Inline field updates
    Route::patch('/client/update/personal/info/client/{client}/field/{field}', [UpdateClientPersonalInfoController::class, 'personal'])->name('update.client.personal-info');
    Route::patch('/client/update/motor/info/{motor}/{field}', UpdateClientMotorInfoController::class)->name('update.client.motor-info');
    Route::patch('/client/update/referee/info/{referee}/{field}', UpdateClientRefereeInfoController::class)->name('update.client.referee-info');
    Route::patch('/client/update/loan/info/{loan}/{field}', UpdateClientLoanInfoController::class)->name('update.client.loan-info');

    // Files and photo
    Route::post('/files/store/{client}', FileStoreController::class)->name('files.store');
    Route::get('/files/download/{file}', FileDownloadController::class)->name('files.download');
    Route::post('/clients/{client}/photo', UpdateClientPhotoController::class)->name('client.photo.update');

    // Documents (PDF)
    Route::get('/generate-english-agreement/{motor}', [PDFDownloadController::class, 'generateEnglishPDF'])->name('english.document');
    Route::get('/generate-luganda-agreement/{motor}', [PDFDownloadController::class, 'generateLugandaPDF'])->name('luganda.document');
    Route::get('/generate-take-over-form/{motor}', [PDFDownloadController::class, 'generateTakeOverForm'])->name('take-over.document');
    Route::get('/generate-online-hirer-form/{motor}', [PDFDownloadController::class, 'generateOnlineHirerForm'])->name('online-hirer-form.document');

    // Archive / delete
    Route::get('/delete/motor/clone/{motor}', DeleteClientDocumentIndexController::class)->name('delete.clone.index');
    Route::delete('/delete/motor/{motor}', DeleteClientDocumentController::class)->name('delete.cloned.document');
    Route::get('/delete/client/{client}', DeleteClientIndexController::class)->name('delete.client.index');
    Route::delete('/delete/client/{client}', DeleteClientController::class)->name('delete.client');

    Route::get('search/client/index/{search?}', SearchClientIndexController::class)->name('search.client');
});

require __DIR__ . '/fortify.php';
