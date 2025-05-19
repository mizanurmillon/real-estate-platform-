<?php

namespace App\Http\Controllers\Api\Seller;

use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Seller;
use App\Models\User;
use App\Notifications\SellerNotification;
use Illuminate\Support\Facades\Validator;

class SellerController extends Controller
{
    use ApiResponse;
        public function store(Request $request){
        $validator=Validator::make($request->all(),[
            'full_name'=>'required|string',
            'email'=>'required|email',
            'phone'=>'required|numeric',
            'message'=>'required|string',
        ]);

        if($validator->fails()){
            return $this->error([],$validator->errors(),422);
        }

        $seller=Seller::create([
            'full_name'=>$request->full_name,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'message'=>$request->message,
        ]);

        $admin=User::where('role','admin')->first();
        // dd($admin);

        $admin->notify(new SellerNotification("{$seller->full_name}", $seller->email, $seller->phone,$seller->message ));

        return $this->success($seller,"We’ll be in touch with you soon.",200);
    }
}
