<?php

namespace App\Http\Controllers\Api\Contact;

use App\Models\User;
use App\Models\Contact;
use App\Notifications\ContactNotification;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    use ApiResponse;


    public function store(Request $request){
        $validator=Validator::make($request->all(),[
            'first_name'=>'required|string',
            'last_name'=>'required|string',
            'email'=>'required|email',
            'address'=>'required|string',
            'message'=>'required|string',
        ]);

        if($validator->fails()){
            return $this->error([],$validator->errors(),422);
        }

        $contact=Contact::create([
            'first_name'=>$request->first_name,
            'last_name'=>$request->last_name,
            'email'=>$request->email,
            'address'=>$request->address,
            'message'=>$request->message,
        ]);

        $admin=User::where('role','admin')->first();
        // dd($admin);

        $admin->notify(new ContactNotification("{$contact->first_name} {$contact->last_name}", $contact->email, $contact->address,$contact->message ));

        return $this->success($contact,"We’ll be in touch with you soon.",200);
    }

}
