<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceArchive;
use App\Models\InvoiceAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InvoiceArchiveController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       $invoices = Invoice::onlyTrashed()->get();
       return view('invoices.Archive_Invoices',compact('invoices'));
    }

    
    public function update(Request $request)
    {
        $id = $request->invoice_id;
        //$invoices = Invoice::where('id',$id)->first();
        $invoices = Invoice::onlyTrashed()->where('id',$id)->first();
        //$invoices = Invoice::withTrashed()->where('id',$id)->restore();
        $invoices->update([
           'deleted_at' => NULL,
        ]); 

        return redirect()->route('invoices');
    }

    public function destroy(Request $request)
    {
        $id = $request->invoice_id;
        //$id_page =$request->id_page;

        $invoices = Invoice::onlyTrashed()->where('id',$id)->first();
        $Details = InvoiceAttachment::where('invoice_id', $id)->first();

        

        if (!empty($Details->invoice_number)) {

            Storage::disk('public_uploads')->deleteDirectory($Details->invoice_number);
        }

        $invoices->forceDelete();
        //session()->flash('delete_invoice');
        toastr()->success('تم حذف الفاتورة بنجاح !');
        return redirect('/Invoice_archive_Index');

        
    }
 
}


