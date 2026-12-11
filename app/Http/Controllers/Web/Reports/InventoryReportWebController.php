<?php

namespace App\Http\Controllers\Web\Reports;

use App\Http\Controllers\Controller;

class InventoryReportWebController extends Controller
{
    public function index()
    {
        return view('reports.inventory');
    }
}
