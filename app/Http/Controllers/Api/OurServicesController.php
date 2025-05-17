<?php

namespace App\Http\Controllers\Api;

use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\OurService;

class OurServicesController extends Controller
{
    use ApiResponse;
    
    public function ourServices(){
       
        $data = OurService::where('status', 'active')->latest()->limit(5)->get();

        if ($data->isEmpty()) {
            return $this->error([], 'Services not found', 200);
        }

        return $this->success($data, 'Services fetch Successful!', 200);
    }
}
