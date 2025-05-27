<?php

namespace App\Http\Controllers\Web\Backend\CMS\ContactFormContent;

use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContactFormContentController extends Controller
{

    public function index(){
        $data= CMS::where('page_name',PageEnum::CONTACT)->where('section_name',SectionEnum::CONTACT_CONTENT)->first();

        // return $data;

        return view('backend.layouts.cms.contact_form_content.index', compact('data'));
    }

    public function content(Request $request){
        $validator=Validator::make($request->all(), [
            'title' => 'nullable|string',
            'description' => 'nullable|string',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // dd($request->all());

        CMS::updateOrCreate(
            ['page_name' => PageEnum::CONTACT, 'section_name' => SectionEnum::CONTACT_CONTENT],
            [
                'title' => $request->title,
                'description' => $request->description
            ]
        );
        return redirect()->back()->with('t-success', 'Contact Form Content updated successfully.');

    }
}
