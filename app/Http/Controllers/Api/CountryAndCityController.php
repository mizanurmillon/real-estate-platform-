<?php

namespace App\Http\Controllers\Api;

use App\Models\City;
use App\Models\Country;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CountryAndCityController extends Controller
{
    use ApiResponse;
    
    public function getCountry()
    {
        $data = Country::with('cities')->where('status', 'active')->latest()->get();

        if ($data->isEmpty()) {
            return $this->error([], 'Country not found', 200);
        }

        return $this->success($data, 'Country fetch Successful!', 200);
    }

    public function getState()
    {
        $data = Country::where('status', 'active')->latest()->get();

        if ($data->isEmpty()) {
            return $this->error([], 'State not found', 200);
        }

        return $this->success($data, 'State fetch Successful!', 200);
    }

    public function getCity()
    {
        $data = City::where('status', 'active')->latest()->get();

        if ($data->isEmpty()) {
            return $this->error([], 'City not found', 200);
        }

        return $this->success($data, 'City fetch Successful!', 200);
    }
}
