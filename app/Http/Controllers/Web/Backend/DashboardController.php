<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Newsletter;
use App\Models\OurOffice;
use App\Models\OurService;
use App\Models\OurTeam;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() {

        $totalMembers=OurTeam::count();
        $totalBlogs=Blog::count();
        $totalServices=OurService::count();
        $totalOffices=OurOffice::count();
        $totalSubscriber=Newsletter::count();
        return view('backend.layouts.index',compact('totalMembers','totalBlogs','totalServices','totalOffices','totalSubscriber'));
    }
}
