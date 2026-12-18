<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;


class IndexController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('administrator.dashboard');
    }

    public function duplicator(Request $request)
    {
        $allowedTables = [
            'courses', 'course_types', 'pages', 'ad_pages', 'lam_pages',
            'locations', 'centers', 'tags', 'blogs', 'events',
            'testimonials', 'faqs', 'faq_categories', 'recruiters','lams'
        ];

        $request->validate([
            'model' => ['required', 'string', 'in:' . implode(',', $allowedTables)],
            'id' => ['required', 'integer'],
        ]);

        try {
            $data = $request->only(['model', 'id']);
            $model = DB::table($data['model'])->where('id', $data['id'])->first();
            if (!$model) {
                return redirect()->back()->withErrors(['message' => 'Record not found to duplicate.']);
            }

            if (isset($model->slug)) {
                $model->slug = $model->slug . '-' . 'duplicated-' . time();
            }
            unset($model->id);
            if (isset($model->uuid)) {
                $model->uuid = (string) \Illuminate\Support\Str::uuid();
            }
            DB::table($data['model'])->insert((array) $model);
            return redirect()->back()->with('message', 'Duplicate created successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function autoLogout()
    {

        if (Auth::check()) {
            Auth::logout();
            Session::flush();
            return redirect()->route('admin-login');
        }
    }

}
