<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LamCenter;
use App\Models\Center;
use App\Models\City;

class LamCenterController extends Controller
{
    //
    public function index()
    {
        try {
            $lamCenters = LamCenter::all();
            return view('administrator.lam_centers.index', compact('lamCenters'));

        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }

    }

    public function add()
    {
        $centers = Center::where('status', 1)->orderBy('name', 'asc')->get();
        $cities = City::where('status', 1)->orderBy('name', 'asc')->get();
        return view('administrator.lam_centers.add', compact('centers', 'cities'));
    }

    public function show($id)
    {
        try {
            $centers = Center::where('status', 1)->orderBy('name', 'asc')->get();
            $cities = City::where('status', 1)->orderBy('name', 'asc')->get();
            $lamCenter = LamCenter::findOrFail($id);
            return view('administrator.lam_centers.show', compact('lamCenter', 'centers', 'cities'));
        } catch (\Illuminate\Database\QueryException $e) {
        }
    }

    public function save(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'center_id' => 'required',
                'code' => 'required',
                'status' => 'required',
            ]);

            if (!LamCenter::create($data)) {
                return redirect()->back()->withErrors(['error' => 'Failed to create Record!']);
            }
            return redirect()->back()->with('message', 'Record added successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            dd($e->getMessage());
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'center_id' => 'required',
                'code' => 'required',
                'status' => 'required',
                'uuid' => 'required|exists:lam_centers,uuid',
            ]);
            $lamCenter = LamCenter::where('uuid', $data['uuid'])->first();
            if (!$lamCenter->update($data)) {
                return redirect()->back()->withErrors(['error' => 'Failed to update Record!']);
            }
            return redirect()->back()->with('message', 'Lam Center updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function delete($id)
    {
        $lamCenter = LamCenter::findOrFail($id);
        $lamCenter->delete();
        return redirect('/administrator/lam_centers');
    }
}
