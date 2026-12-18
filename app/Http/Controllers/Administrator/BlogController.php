<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Author;
use App\Models\Tag;
use App\Models\Category;

class BlogController extends Controller
{
    //
    public function index()
    {
        try {
            $blogs = Blog::all();
            return view('administrator.blogs.index',compact('blogs'));

        } catch(\Illuminate\Database\QueryException $e){
            //throw $th;
        }        
    }

    public function sync() {
        try {
            Blog::truncate();
            $blogs = getBlogs(null, 100);

            if (!empty($blogs) && is_array($blogs)) {
                foreach ($blogs as $key => $value) {
                    $wpCategoryIds = is_array($value->categories ?? null) ? $value->categories : [];
                    $categoryIds = Category::whereIn('id', $wpCategoryIds)->pluck('id')->toArray();

                    if (empty($categoryIds) && !empty($wpCategoryIds)) {
                        $categoryIds = $wpCategoryIds;
                    }

                    $blog = [
                        'title'          => $value->title->rendered ?? '',
                        'excerpt'        => $value->excerpt->rendered ?? '',
                        'featured_image' => $value->source_url ?? '',
                        'date'           => $value->date ?? null,
                        'link'           => $value->link ?? '',
                        'author'         => (string) ($value->author ?? ''),
                        'categories'     => json_encode($categoryIds),
                    ];
                    if (!Blog::create($blog)) {
                        return redirect()->back()->withErrors(['error' => 'Failed to update record!']);
                    }
                }
            }
            return redirect()->back()->with('message', 'Blog updated successfully!');
        } catch(\Illuminate\Database\QueryException $e){
             return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        } catch(\Exception $e){
             return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function syncCategories(){
        try {
            Category::truncate();
            $categories = getBlogCategories(null, 100);
            
            if (!empty($categories) && is_array($categories)) { 
                foreach ($categories as $key => $value) {
                    $category = [
                        'id'          => $value->id,
                        'name'        => $value->name,
                        'title'       => $value->name,
                        'slug'        => $value->slug,
                        'description' => $value->description ?? '',
                        'parent_id'   => $value->parent ?? 0,
                    ];
                    if (!Category::create($category)) {
                        return redirect()->back()->withErrors(['error' => 'Failed to update record!']);
                    }
                }
            }
            return redirect()->back()->with('message', 'Blog Category updated successfully!');

        } catch(\Illuminate\Database\QueryException $e){
             return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}

