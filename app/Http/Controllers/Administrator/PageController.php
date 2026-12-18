<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Page;
use Illuminate\Support\Facades\DB;
use App\Traits\CreatesTemplateBladeFile;

class PageController extends Controller
{
    //
    use CreatesTemplateBladeFile;

    public function index()
    {
        try {
            $pages = Page::all();
            return view('administrator.pages.index', compact('pages'));
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function add()
    {
        try {
            return view('administrator.pages.add');
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function show($uuid)
    {
        try {
            $page = Page::where('uuid', $uuid)->first();
            $faq = DB::table('faq_meta')->select('faqs')->where('model', 'Course')->where('model_id', $page->id)->first();
            if ($faq !== null) {
                $faq = json_decode($faq->faqs, true);
            } else {
                $faq = [];
            }
            return view('administrator.pages.show', compact('page', 'faq'));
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

            $page = Page::create($data);
            if (!$page) {
                return redirect()->back()->with('message', 'Failed to create record');
            }
            if (!$this->createTemplateBladeFile($data['template'] ?? null, 'views/page')) {
                return redirect()->back()->with('message', 'Record created, but failed to create template file!');
            }
            // Update Faq Meta
            if (isset($data['faq']) && $data['faq'] != '') {

                $data['faq'] = json_encode($data['faq']);
                $faq = DB::table('faq_meta')->select('id')->where('model', 'Page')->where('model_id', $page->id)->first();
                if ($faq === null) {
                    DB::table('faq_meta')->insert(['model' => 'Page', 'model_id' => $page->id, 'faqs' => $data['faq']]);
                } else {
                    DB::table('faq_meta')->where('id', $faq->id)->update(['faqs' => $data['faq']]);
                }
            }
            return redirect()->back()->with('message', 'Record created successfully!');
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
                'uuid' => 'required|exists:pages,uuid',
            ]);

            $page = Page::where('uuid', $data['uuid'])->first();
            if (!$page->update($data)) {
                return redirect()->back()->with('message', 'Failed to update record');
            }
            // Update Faq Meta
            if (isset($data['faq']) && $data['faq'] != '') {

                $data['faq'] = json_encode($data['faq']);
                $faq = DB::table('faq_meta')->select('id')->where('model', 'Page')->where('model_id', $page->id)->first();
                if ($faq === null) {
                    DB::table('faq_meta')->insert(['model' => 'Page', 'model_id' => $page->id, 'faqs' => $data['faq']]);
                } else {
                    DB::table('faq_meta')->where('id', $faq->id)->update(['faqs' => $data['faq']]);
                }
            }
            return redirect()->back()->with('message', 'Record updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('message', $e->getMessage());
        }
    }

    public function save(Request $request)
    {
        try {
            $data = $request->all();
            $validatedData = $request->validate([
                'title' => 'required',
                'slug' => 'required',
            ]);
            $page = [];
            if ($data['page_id'] <= 0) {
                $page = Page::create($data);
            } else {
                $page = Page::findOrFail($data['page_id']);
                $page->update($data);
            }

            // Update Faq Meta
            if (isset($data['faq']) && $data['faq'] != '') {

                $data['faq'] = json_encode($data['faq']);
                $faq = DB::table('faq_meta')->select('id')->where('model', 'Page')->where('model_id', $page->id)->first();
                if ($faq === null) {
                    DB::table('faq_meta')->insert(['model' => 'Page', 'model_id' => $page->id, 'faqs' => $data['faq']]);
                } else {
                    DB::table('faq_meta')->where('id', $faq->id)->update(['faqs' => $data['faq']]);
                }
            }
            return redirect()->back()->with('message', 'Page updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function delete(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'uuid' => 'required|exists:pages,uuid',
            ]);
            $page = Page::where('uuid', $data['uuid'])->first();
            if (!$page->delete()) {
                return redirect()->back()->with('message', 'Failed to delete record');
            }
            return redirect()->back()->with('message', 'Record deleted successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('message', $e->getMessage());
        }
    }

    public function trash()
    {
        try {
            $pages = Page::onlyTrashed()->get();
            return view('administrator.pages.trash', compact('pages'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('message', $e->getMessage());
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:pages,uuid',
        ]);
        $page = Page::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if (!$page->restore()) {
            return redirect()->back()->with('error', 'Failed to restore record');
        }
        return redirect()->back()->with('message', 'Page restored successfully!');
    }

    public function restoreAll()
    {
        try {
            $trashedPages = Page::onlyTrashed()->get();
            foreach ($trashedPages as $page) {
                $page->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }


}
