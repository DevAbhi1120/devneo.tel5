<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\NotificationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
/** Manage Logs */


Route::get('neo-logs', [\Rap2hpoutre\LaravelLogViewer\LogViewerController::class, 'index']);

Route::get('/', [LoginController::class, 'index'])->name('user.index');
Route::any('/login', [LoginController::class, 'login'])->name('user.login');

//Forgot Password

Route::get('forgot-password', [ForgotPasswordController::class, 'index'])->name('user.forgot.password');
Route::post('forgot-password', [ForgotPasswordController::class, 'ForgotPassword'])->name('user.forgot.password.check');
Route::get('reset-password/{token}', [ForgotPasswordController::class, 'showResetPasswordForm'])->name('reset.password.get');
Route::post('reset-password', [ForgotPasswordController::class, 'submitResetPasswordForm'])->name('reset.password.post');

Route::get('get-notifications',[NotificationController::class,'index'])->name('get-notifications');
Route::get('mark-as-read',[NotificationController::class,'markAsRead'])->name('mark-as-read');
Route::get('clear-all-notifications',[NotificationController::class,'clearAllNotifications'])->name('clear-all-notifications');
/** Manage Admin Routes */

include_once __DIR__.'/admin.php';

/** Manage Admin Routes */

/** Manage project Manager,General Manager,Construction Manager,Project Engineer Routes */

include_once __DIR__.'/manager.php';

/** Manage Manager Routes */

include_once __DIR__.'/project_manager.php';

include_once __DIR__.'/project_engineer.php';

include_once __DIR__.'/construction_manager.php';

/** Manage Field staff Routes */

include_once __DIR__.'/field.php';

/** Manage Field staff Routes */

/** Manage account manager , account administrator Routes */
include_once __DIR__.'/account.php';

/** Manage account Routes */

/** Manage supervisor Routes */

include_once __DIR__.'/supervisor.php';

/** Manage supervisor Routes */

/** Manage leading hand Routes */

include_once __DIR__.'/leading_hand.php';

/** Manage leading hand Routes */


/** Manage Contract administrator Routes */

include_once __DIR__.'/contract.php';

/** Manage Contract administrator Routes */


/** Manage HSEQ Officer Routes */

include_once __DIR__.'/hseq.php';

/** Manage HSEQ Officer Routes */

/** Manage Human Resource Manager administrator Routes */

include_once __DIR__.'/hr.php';

/** Manage Human Resource Manager administrator Routes */

/** Manage Accounts administrator Routes */

include_once __DIR__.'/account_admin.php';

/** Manage Accounts administrator Routes */
