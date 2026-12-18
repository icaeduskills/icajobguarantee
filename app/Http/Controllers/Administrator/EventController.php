<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Center;
use App\Models\EventType;

class EventController extends Controller
{
    public function index()
    {
        try {
            $events = Event::all();
            return view('administrator.events.index', compact('events'));

        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function add()
    {
        try {
            $center = Center::all();
            $eventType = EventType::all();
            return view('administrator.events.add', compact('center', 'eventType'));
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }

    }

    public function show($uuid)
    {
        try {
            $center = Center::all();
            $event = Event::where('uuid', $uuid)->first();
            $eventType = EventType::all();
            return view('administrator.events.show', compact('event', 'center', 'eventType'));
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
            if (!Event::create($data)) {
                return redirect()->back()->withErrors(['error' => 'Something went wrong!']);
            }
            return redirect()->back()->with('message', 'Event created successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'title' => 'required',
                'slug' => 'required',
                'uuid' => 'required',
            ]);
            $event = Event::where('uuid', $data['uuid'])->first();
            if (!$event->update($data)) {
                return redirect()->back()->withErrors(['error' => 'Failed to create record!']);
            }
            return redirect()->back()->with('message', 'Event updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function delete(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:adpages,uuid',
            ]);

            $event = Event::where('uuid', $request->uuid)->first();
            if (!$event->delete()) {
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
            $events = Event::onlyTrashed()->get();
            return view('administrator.events.trash', compact('events'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:events,uuid',
        ]);
        $event = Event::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if (!$event->restore()) {
            return redirect()->back()->with('error', 'Failed to restore record');
        }
        return redirect()->back()->with('message', 'Event restored successfully!');
    }

    public function restoreAll()
    {
        try {
            $trashedEvents = Event::onlyTrashed()->get();
            foreach ($trashedEvents as $event) {
                $event->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}