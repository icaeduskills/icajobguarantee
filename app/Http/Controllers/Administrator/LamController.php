<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lam;

class LamController extends Controller
{
    //
    public function index()
    {
        try {
            $lams = Lam::all();
            return view('administrator.lams.index', compact('lams'));
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function add()
    {
        try {
            return view('administrator.lams.add');
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }

    }

    public function show($uuid)
    {
        try {
            $lam = Lam::where('uuid', $uuid)->first();
            return view('administrator.lams.show', compact('lam'));
        } catch (\Illuminate\Database\QueryException $e) {
        }
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'title' => 'required',
                'slug' => 'required',
            ]);

            $lam = Lam::create($data);
            if (!$lam) {
                return redirect()->back()->withErrors(['error' => 'Failed to create record!']);
            }
            return redirect()->back()->with('message', 'Lam updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request)
    {
        try {
            $data = $request->all();
            $validatedData = $request->validate([
                'title' => 'required',
                'slug' => 'required',
                'uuid' => 'required|exists:lams,uuid',
            ]);
            $lam = Lam::where('uuid', $data['uuid'])->first();
            if (!$lam->update($data)) {
                return redirect()->back()->withErrors(['error' => 'Failed to update record']);
            }
            return redirect()->back()->with('message', 'Lam updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function delete(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:lams,uuid',
            ]);

            $lam = Lam::where('uuid', $request->uuid)->first();
            if (!$lam->delete()) {
                return redirect()->back()->with('message', 'Failed to delete record');
            }
            return redirect()->back()->with('message', 'Record deleted successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function trash()
    {
        try {
            $lams = Lam::onlyTrashed()->get();
            return view('administrator.lams.trash', compact('lams'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:adpages,uuid',
        ]);
        $lam = Lam::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if (!$lam->restore()) {
            return redirect()->back()->with('error', 'Failed to restore record');
        }
        return redirect()->back()->with('message', 'Lam restored successfully!');
    }

    public function restoreAll()
    {
        try {
            $trashedLams = Lam::onlyTrashed()->get();
            foreach ($trashedLams as $lam) {
                $lam->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
