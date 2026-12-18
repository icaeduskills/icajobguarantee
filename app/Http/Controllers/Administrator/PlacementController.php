<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Placement;
use App\Models\Course;
use App\Models\Recruiter;
use App\Models\Center;
use Illuminate\Support\Facades\Storage;

class PlacementController extends Controller
{
    //
    //
    public function index()
    {
        try {
            $placements = Placement::all();
            return view('administrator.placements.index', compact('placements'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function add()
    {
        try {
            $courses = Course::all();
            $recruiters = Recruiter::all();
            $centers = Center::all();
            return view('administrator.placements.add', compact('courses', 'recruiters', 'centers'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function show($uuid)
    {
        try {
            $placement = Placement::where('uuid', $uuid)->first();
            $courses = Course::all();
            $recruiters = Recruiter::all();
            $centers = Center::all();
            return view('administrator.placements.show', compact('placement', 'courses', 'recruiters', 'centers'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name' => 'required',
                'placed_at' => 'required',
            ]);
            if (!Placement::create($data)) {
                return redirect()->back()->with('error', 'Failed to update record!');
            }
            return redirect()->back()->with('message', 'Record updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function update(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name' => 'required',
                'placed_at' => 'required',
                'uuid' => 'required|exists:placements,uuid',

            ]);
            $placement = Placement::where('uuid', $data['uuid'])->first();
            if (!$placement->update($data)) {
                return redirect()->back()->with('error', 'Failed to update record!');
            }
            return redirect()->back()->with('message', 'record updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function delete(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:placements,uuid',
        ]);
        $placement = Placement::where('uuid', $request->input('uuid'))->first();
        if (!$placement->delete()) {
            return redirect()->back()->with('error', 'Failed to delete record!');
        }
        return redirect()->back()->with('message', 'Record deleted successfully!');
    }

    public function import()
    {
        return view('administrator.placements.import');
    }

    public function upload(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'placement' => 'required|file|mimes:csv,txt',
            ]);
            echo "<pre>";
            $file = $_FILES["placement"]["tmp_name"];
            if (($handle = fopen($file, "r")) !== false) {
                // Loop through the file line by line
                while (($data = fgetcsv($handle, 1000, ",")) !== false) {
                    $student = [
                        'name' => $data['0'],
                        'course_id' => $data['1'],
                        'dasignation' => $data['2'],
                        'placed_at' => $data['3'],
                        'joining_salary' => $data['4'],
                        'center_id' => $data['5'],
                        'status' => '1',
                    ];
                    Placement::create($student);
                    //print_r($student);
                }

                fclose($handle);
            }
            //exit;
            return redirect()->back()->with('message', 'Imported updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function trash()
    {
        try {
            $placements = Placement::onlyTrashed()->get();
            return view('administrator.placements.trash', compact('placements'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:placements,uuid',
        ]);
        $placement = Placement::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if ($placement) {
            $placement->restore();
        }
        return redirect()->back()->with('message', 'Record restored successfully!');
    }

    public function restoreAll()
    {
        try {
            $placements = Placement::onlyTrashed()->get();
            foreach ($placements as $placement) {
                $placement->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

}
