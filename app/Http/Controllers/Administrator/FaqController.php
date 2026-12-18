<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Faq;
use App\Models\FaqCategory;

class FaqController extends Controller
{
    //
    public function index()
    {
        try {
            $faqs = Faq::all();
            
            return view('administrator.faqs.index', compact('faqs'));

        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function add()
    {
        try {
            $categories = FaqCategory::all();
            return view('administrator.faqs.add', compact('categories'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

    }

    public function show($uuid)
    {
        try {
            $faq = Faq::where('uuid', $uuid)->first();
            $categories = FaqCategory::all();
            return view('administrator.faqs.show', compact('faq', 'categories'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'question' => 'required',
                'answer' => 'required',
            ]);
            $data['category_id'] = $request->category_id ? json_encode($request->category_id) : null;
            if (!Faq::create($data)) {
                return redirect()->back()->with('message', 'Failed to create record!');
            }
            return redirect()->back()->with('message', 'Record created successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
    public function update(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'question' => 'required',
                'answer' => 'required',
                'uuid' => 'required|exists:faqs,uuid',
            ]);
            $faq = Faq::where('uuid', $data['uuid'])->first();
            $data['category_id'] = $request->category_id ? json_encode($request->category_id) : null;
            if (!$faq->update($data)) {
                return redirect()->back()->with('error', 'Failed to updated record!');
            }
            return redirect()->back()->with('message', 'Record updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function delete(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:faqs,uuid',
            ]);
            $faq = Faq::where('uuid', $request->input('uuid'))->first();
            if (!$faq->delete()) {
                return redirect()->back()->with('error', 'Failed to delete record!');
            }
            return redirect()->back()->with('message', 'Record deleted successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

    }

    public function trash()
    {
        try {
            $faqs = Faq::onlyTrashed()->get();
            return view('administrator.faqs.trash', compact('faqs'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:faqs,uuid',
        ]);
        $faq = Faq::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if ($faq) {
            $faq->restore();
        }
        return redirect()->back()->with('message', 'Record restored successfully!');
    }

    public function restoreAll()
    {
        try {
            $faqs = Faq::onlyTrashed()->get();
            foreach ($faqs as $faq) {
                $faq->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
