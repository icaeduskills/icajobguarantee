<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Recruiter;
use App\Models\Center;

class RecruiterController extends Controller
{
    public function index()
    {
        try {
            $recruiters = Recruiter::all();
            return view('administrator.recruiters.index',compact('recruiters'));

        } catch(\Illuminate\Database\QueryException $e){
            //throw $th;
        }
    }

    public function add() {        
        $centers = Center::all();
        return view('administrator.recruiters.add', compact('centers'));
    }

    public function show($uuid)
    {
        try {
            $centers = Center::all();
            $recruiter = Recruiter::where('uuid', $uuid)->firstOrFail();
            return view('administrator.recruiters.show',compact('recruiter', 'centers'));
        } catch(\Illuminate\Database\QueryException $e){
        }        
    }

    public function create(Request $request) {
        try {
            $data = $request->all();
            $validatedData = $request->validate([
                'name' => 'required',
                'status' => 'required',
            ]);
            $data['center_id'] = json_encode($request->input('center_id'));
            if(!Recruiter::create($data)){
                return redirect()->back()->withErrors(['error' => 'Failed to create record!']);
            }
            return redirect()->back()->with('message', 'Record created successfully!');
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request) {
        try {
            $data = $request->all();
            $validatedData = $request->validate([
                'name' => 'required',
                'status' => 'required',
                'uuid' => 'required|uuid|exists:recruiters,uuid',
            ]);
            $recruiter = Recruiter::where('uuid', $data['uuid'])->firstOrFail();
            if(!$recruiter->update($data)){
                return redirect()->back()->withErrors(['error' => 'Failed to update record!']);
            }
            return redirect()->back()->with('message', 'Recruiter updated successfully!');
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]); 
        }
    }

    public function delete(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:recruiters,uuid',
        ]);
        $recruiter = Recruiter::where('uuid', $request->input('uuid'))->first();
        if (!$recruiter->delete()) {
            return redirect()->back()->with('error', 'Failed to delete record!');
        }
        return redirect()->back()->with('message', 'Record deleted successfully!');
    }

    public function trash()
    {
        try {
            $recruiters = Recruiter::onlyTrashed()->get();
            return view('administrator.recruiters.trash', compact('recruiters'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:recruiters,uuid',
        ]);
        $recruiter = Recruiter::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if ($recruiter) {
            $recruiter->restore();
        }
        return redirect()->back()->with('message', 'Record restored successfully!');
    }

    public function restoreAll()
    {
        try {
            $recruiters = Recruiter::onlyTrashed()->get();
            foreach ($recruiters as $recruiter) {
                $recruiter->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
