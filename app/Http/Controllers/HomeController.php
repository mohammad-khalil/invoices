<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $notpaied = round(Invoice::where('Value_Status','2')->count()/Invoice::count()*100);
        $paied = round(Invoice::where('Value_Status','1')->count()/Invoice::count()*100);
        $partialpaied = round(Invoice::where('Value_Status','3')->count()/Invoice::count()*100);

        $chartjs = app()->chartjs
        ->name('barChartTest')
        ->type('bar')
        ->size(['width' => 300, 'height' => 200])
        ->labels(['إجمالي الفواتير','غير مدفوعة', 'مدفوعة جزئياً','مدفوعة'])
        ->datasets([
            [
                "label" => "إجمالي الفواتير",
                'backgroundColor' => ['rgba(86, 66, 194)'],
                'data' => [100],
               
            ],
            [
                "label" => "غير مدفوعة",
                'backgroundColor' => ['rgba(255, 71, 157)'],
                'data' => [$notpaied],
            ],
            [
                "label" => "مدفوعة جزئياً",
                'backgroundColor' => ['rgba(250, 127, 5)'],
                'data' => [$partialpaied],
            
            ],
            [
                "label" => "مدفوعة",
                'backgroundColor' => ['rgba(78, 237, 89)'],
                'data' => [$paied],
            
            ]
        ])
        ->options([]);

        $chartjs2 = app()->chartjs
        ->name('pieChartTest')
        ->type('pie')
        ->size(['width' => 300, 'height' => 200])
        ->labels(['الغير مدفوعة', 'المدفوعة جزئياً','المدفوعة'])
        ->datasets([
            [
                'backgroundColor' => ['#fc1919', '#fca919','#32a852'],
                'hoverBackgroundColor' => ['#FF6384', '#36A2EB'],
                'data' => [$notpaied,$partialpaied,$paied]
            ]
        ])
        ->options([]);


        return view('index', compact('chartjs','chartjs2'));
    }


    

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
