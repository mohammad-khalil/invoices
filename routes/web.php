<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerReportController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoiceArchiveController;
use App\Http\Controllers\InvoiceAttachmentController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\InvoiceDetailController;
use App\Http\Controllers\InvoiceReportController;
use App\Http\Controllers\InvoicesController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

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
require __DIR__.'/auth.php';

Route::get('/', function () {
    return view('auth.login');
}); 

/* Route::get('/dashboard', function () {
    
    return view('index');
})->middleware(['auth'])->name('dashboard'); */

Route::get('/dashboard',[HomeController::class,'index'])->name('dashboard')->middleware('auth');

Route::group(['middleware' => ['auth']], function() {
    Route::delete('/roles/destroy',[RoleController::class,'destroy'])->name('roles.destroy');
    Route::resource('/roles',RoleController::class);
    Route::post('/roles/store',[RoleController::class,'store'])->name('roles.store');


    Route::resource('/users',UserController::class);
    
    });

Route::get('/users/destroy',[UserController::class,'destroy'])->name('users.destroy');
    
Route::get('/invoices',[InvoiceController::class,'index'])->name('invoices');
Route::get('/sections',[SectionController::class,'index'])->name('sections')->middleware('auth');
Route::post('/sections/store',[SectionController::class,'store'])->name('sections.store');
Route::put('/sections/update',[SectionController::class,'update'])->name('sections.update');
Route::delete('/sections/destroy',[SectionController::class,'destroy'])->name('sections.destroy');

Route::get('/products',[ProductController::class,'index'])->name('products');
Route::post('/products/store',[ProductController::class,'store'])->name('products.store');
Route::put('/products/update',[ProductController::class,'update'])->name('products.update');
Route::delete('/products/destroy',[ProductController::class,'destroy'])->name('products.destroy');


Route::get('/invoices/create',[InvoiceController::class,'create'])->name('invoices.create');
Route::post('/invoices/store',[InvoiceController::class,'store'])->name('invoices.store');
Route::get('/section/{id}',[InvoiceController::class,'getproducts']);
Route::get('/edit_invoice/{id}',[InvoiceController::class,'edit'])->name('invoices.edit');
Route::put('/update_invoice',[InvoiceController::class,'update'])->name('invoices.update');
Route::delete('/delete_invoice',[InvoiceController::class,'destroy'])->name('invoices.delete');
Route::get('/Status_show/{id}',[InvoiceController::class,'show'])->name('Status_show');
Route::post('/Status_Update/{id}', [InvoiceController::class,'Status_Update'])->name('Status_Update');

Route::get('Print_invoice/{id}',[InvoiceController::class,'Print_invoice'])->name('invoice.print');
Route::get('/export_invoices', [InvoiceController::class,'export'])->name('export_invoices');


Route::get('/Invoice_Paid',[InvoiceController::class,'Invoice_Paid'])->name('Invoice_Paid');
Route::get('/Invoice_UnPaid',[InvoiceController::class,'Invoice_UnPaid'])->name('Invoice_UnPaid');
Route::get('/Invoice_Partial',[InvoiceController::class,'Invoice_Partial'])->name('Invoice_Partial');


Route::get('/Invoice_archive_Index',[InvoiceArchiveController::class,'index'])->name('Invoice_archive_Index');
Route::delete('/ArchiveDelete',[InvoiceArchiveController::class,'destroy'])->name('invoices.ArchiveDelete');
Route::put('/Archive_restore',[InvoiceArchiveController::class,'update'])->name('Archive.restore');

Route::get('/InvoicesDetails/{id}', [InvoiceDetailController::class,'edit']);

Route::get('/InvoiceAttachments', [InvoiceAttachmentController::class,'index']);

Route::get('/download/{invoice_number}/{file_name}', [InvoiceDetailController::class,'get_file']);

Route::get('/View_file/{invoice_number}/{file_name}', [InvoiceDetailController::class,'open_file']);

Route::post('/delete_file', [InvoiceDetailController::class,'destroy'])->name('delete_file');

Route::post('/InsertInvoiceAttachment', [InvoiceAttachmentController::class,'store'])->name('InsertInvoiceAttachment');




Route::get('/invoices_report',[InvoiceReportController::class,'index'])->name('invoices_report');

Route::post('/Search_invoices', [InvoiceReportController::class,'Search_invoices'])->name('Search_invoices');

Route::get('/customers_report', [CustomerReportController::class,'index'])->name("customers_report");

Route::post('/Search_customers', [CustomerReportController::class,'Search_customers'])->name('Search_customers');

Route::get('MarkAsRead_all','InvoicesController@MarkAsRead_all')->name('MarkAsRead_all');

Route::get('unreadNotifications_count', 'InvoicesController@unreadNotifications_count')->name('unreadNotifications_count');

Route::get('unreadNotifications', 'InvoicesController@unreadNotifications')->name('unreadNotifications');
