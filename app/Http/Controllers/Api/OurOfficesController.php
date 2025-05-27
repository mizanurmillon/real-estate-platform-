<?php

namespace App\Http\Controllers\Api;

use App\Models\OurOffice;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class OurOfficesController extends Controller
{
    use ApiResponse;
    
    public function ourOffices(Request $request)
    {

        $item = $request->item ?? 12;

        $query = OurOffice::with('country', 'city')->select('id', 'country_id', 'city_id','name','address', 'phone', 'email', 'description', 'image')->where('status', 'active')->latest();

        if($request->country_id) {
            $query->where('country_id', $request->country_id);
        }

        if($request->city_id) {
            $query->where('city_id', $request->city_id);
        }

        $data = $query->paginate($item);

        if($data->isEmpty()) {
            return $this->error([], 'Offices not found', 200);
        }

        return $this->success($data, 'Offices fetch Successful!', 200);
    }

    public function ourOffice($id)
    {
        $data = OurOffice::with('country', 'city')->where('id', $id)->first();

        if(!$data) {
            return $this->error([], 'Office not found', 200);
        }

        return $this->success($data, 'Office fetch Successful!', 200);
    }
}
