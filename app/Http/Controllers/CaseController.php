<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CaseController extends Controller
{
    public function index()
{
    // Yeh view 'resources/views/admin/all_cases.blade.php' hona chahiye
    return view('admin.admin_master'); 
}

    public function create()
    {
        // resources/views/admin/add_case.blade.php load hoga
        return view('admin.admin_master');
    }
}