<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Payment;
use DateTime;

class ReportController extends Controller
{
    //
    public function ReportView(){
        return view('admin.Backend.report.all_report');
    }

    public function SearchByDate(Request $request){
        $date = new DateTime($request->date);
        $dateFormat = $date->format('d, F, Y');

        $resultsByDate = Payment::where('order_date', $dateFormat)->orderBy('id', 'DESC')->get();
        return view('admin.Backend.report.reportsByDate', compact('resultsByDate', 'dateFormat'));
    }

    public function SearchByMonth(Request $request){
        $month = $request->month;
        $year = $request->year;

        $date = $month. ', '. $year;

        $resultsByMonth = Payment::where('order_month', $month)->where('order_year', $year)->latest()->get();
        return view('admin.Backend.report.reportsByMonth', compact('resultsByMonth', 'date'));
    }

    public function SearchByYear(Request $request){
        $year = $request->year;

        $resultsByYear = Payment::where('order_year', $year)->latest()->get();
        return view('admin.Backend.report.reportsByYear', compact('resultsByYear', 'year'));
    }
}
