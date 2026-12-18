<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tag;
use Illuminate\Support\Facades\DB;

class TagController extends Controller
{
    public $_statusOK = 200;
    public $_statusErr = 500;

    public function index()
    {
        try {
            $tags = Tag::all();
            return view('administrator.tags.index', compact('tags'));
        } catch (\Illuminate\Database\QueryException $e) {
            throw $e;
        }

    }

    public function getTags(Request $request)
    {
        try {
            $data = $request->all();
            $tags = Tag::where('name', 'Like', '%' . $data['keyword'] . '%')->get();
            $tagContent = "<ul>";
            foreach ($tags as $key => $value) {
                $tagContent .= '<li data-id="' . $value->id . '" ><span class="mdi mdi-tag-plus"></span>' . $value->name . '</li>';
            }
            $tagContent .= "</ul>";
            return $tagContent;
        } catch (\Illuminate\Database\QueryException $e) {
            throw $e;
        }
    }



    public function show($uuid)
    {
        try {
            $tag = Tag::where('uuid', $uuid)->first();
            $tags = Tag::all();
            $faq = DB::table('faq_meta')->select('faqs')->where('model', 'Tag')->where('model_id', $tag->id)->first();
            if ($faq !== null) {
                $faq = json_decode($faq->faqs, true);
            } else {
                $faq = [];
            }
            return view('administrator.tags.show', compact('tag', 'tags', 'faq'));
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
                'status' => 'required',
                'utm_campaign' => 'required',
                'utm_source' => 'required',
            ]);

            $tag = Tag::create($data);
            if (!$tag) {
                return redirect()->back()->withErrors(['error' => 'Failed to create tag!']);
            }

            if (isset($data['faq']) && $data['faq'] != '') {
                $data['faq'] = json_encode($data['faq']);
                $faq = DB::table('faq_meta')->select('id')->where('model', 'Tag')->where('model_id', $tag->id)->first();
                if ($faq === null) {
                    DB::table('faq_meta')->insert(['model' => 'Tag', 'model_id' => $tag->id, 'faqs' => $data['faq']]);
                } else {
                    DB::table('faq_meta')->where('id', $faq->id)->update(['faqs' => $data['faq']]);
                }

            }
            return redirect()->back()->with('message', 'Page updated successfully!');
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
                'uuid' => 'required|exists:tags,uuid',
                'status' => 'required',
                'utm_campaign' => 'required',
                'utm_source' => 'required',
            ]);

            $tag = Tag::where('uuid', $data['uuid'])->first();
            $tag->update($data);
            if (!$tag) {
                return redirect()->back()->withErrors(['error' => 'Failed to update tag!']);
            }
            if (isset($data['faq']) && $data['faq'] != '') {
                $data['faq'] = json_encode($data['faq']);
                $faq = DB::table('faq_meta')->select('id')->where('model', 'Tag')->where('model_id', $tag->id)->first();
                if ($faq === null) {
                    DB::table('faq_meta')->insert(['model' => 'Tag', 'model_id' => $tag->id, 'faqs' => $data['faq']]);
                } else {
                    DB::table('faq_meta')->where('id', $faq->id)->update(['faqs' => $data['faq']]);
                }

            }
            return redirect()->back()->with('message', 'Page updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }


    public function delete(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:tags,uuid',
            ]);

            $tag = Tag::where('uuid', $request->uuid)->first();
            if (!$tag->delete()) {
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
            $trashedTags = Tag::onlyTrashed()->get();
            return view('administrator.tags.trash', compact('trashedTags'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:tags,uuid',
        ]);
        $tag = Tag::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if (!$tag->restore()) {
            return redirect()->back()->with('error', 'Failed to restore record');
        }
        return redirect()->back()->with('message', 'Ad Page restored successfully!');
    }

    public function restoreAll()
    {
        try {
            $tags = Tag::onlyTrashed()->get();
            foreach ($tags as $tag) {
                $tag->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }


}
