<?php

namespace App\Http\Controllers;

class GenerateReportController extends Controller
{
    public function index()
    {
        return view('pages.admin.generatereport.index');
    }

    public function periode()
    {
        return view('pages.admin.generatereport.generateperiode');
    }

    public function rekap()
    {
        return view('pages.admin.generatereport.generaterekap');
    }
}