<?php

namespace App\Http\Controllers\Api;

use App\Models\Newsletter;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class NewsletterController extends Controller
{
    use ApiResponse;

    public function newsletter(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:newsletters,email',
        ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors()->first(), 200);
        }

        $newsletter = new Newsletter();
        $newsletter->email = $request->email;
        $newsletter->save();

        return $this->success($newsletter, 'Email added successfully', 200);
    }
}
