<?php

namespace App\Http\Controllers\Web\Backend\CMS\MoreGives;

use App\Models\CMS;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class MoreGivesContactController extends Controller
{

    public function index(){
        $data= CMS::where('page_name',PageEnum::MORE_GIVES)->where('section_name',SectionEnum::MORE_GIVES_CONTACT)->first();

        // return $data;

        return view('backend.layouts.cms.more_gives_contact.index', compact('data'));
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
            ['page_name' => PageEnum::MORE_GIVES, 'section_name' => SectionEnum::MORE_GIVES_CONTACT],
            [
                'title' => $request->title,
                'description' => $request->description
            ]
        );
        return redirect()->back()->with('t-success', 'updated successfully.');

    }
}
