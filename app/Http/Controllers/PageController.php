<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\Contact;

class PageController extends Controller
{
    public function index($slug, Request $request)
    {
        try {
            $center = ($request->has("center")) ? $request->input('center') : null;
            $contentMain = Page::where('slug', $slug)->where('status', 1);
            $contentMain = $contentMain->firstOrFail();
            $contentMain->model = 'Page';
            return view("page." . $contentMain->template, compact('contentMain', 'center'));

        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function saveContact(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name' => ['required', 'regex:/^[A-Za-z]+ [A-Za-z]+$/'],
                'email' => ['required', 'email:rfc,dns'],
                'mobile' => ['required', 'regex:/^[6-9]\d{9}$/'],
                'message' => ['required', 'regex:/^[A-Za-z\s]+$/'],
            ], [
                'name' => 'Enter your full name properly',
                'email' => 'Enter your valid Email.',
                'mobile' => 'Enter your valid mobile number.',
                'message' => 'Enter your message.',
            ]);


            Contact::create($data);
            return redirect()->back()->with('message', 'Request has been submitted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
