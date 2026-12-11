<?php

namespace App\Http\Controllers\Web\Reports;

use App\Http\Controllers\Controller;

class MachineReportWebController extends Controller
{
    public function index()
    {
        return view('reports.machines');
    }
}
