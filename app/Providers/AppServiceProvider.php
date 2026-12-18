<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use App\Models\Media;
use App\Models\CourseType;
use App\Models\University;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {

        Paginator::useBootstrap();

        View::composer('*', function ($view) {
            // Header Menu
            $primaryMenu = array(
                '/centers' => "Centers",
                '/bba-in-finance-and-accounting' => "Degree Course",
                '/placements' => "Placements",
                '/education' => "Education",
                'https://franchise.icajobguarantee.com' => "Franchise",
                'https://www.skillvarsity.in' => "University",
            );
            $view->with('primaryMenu', $primaryMenu);

            //info Menu
            $footerMenu = array(
                '/events' => 'Events',
                '/blog' => 'Blogs',
                '/awards-recognitions' => "Awards & Recognitions",
                '/about-us' => 'About Us',
                '/contact-us' => "Contact Us",
                '/help-center' => "Help Center",
            );
            $view->with('footerMenu', $footerMenu);

            //student Menu
            $termsMenu = array(
                '/job-guarantee-courses' => 'Job Guarantee Courses',
                '/centers' => 'Centers',
                'https://www.skillvarsity.in/' => "University",
                '/online-courses' => "Online Courses",
            );
            $view->with('termsMenu', $termsMenu);

            // Category Menu
            $media = Media::orderBy('created_at', 'desc')->get();
            $view->with('media', $media);

            $courseMenu = array(
                '#tab3' => array('rel' => "tab3", 'value' => "Highlights"),
                '#tab4' => array('rel' => "tab4", 'value' => "Syllabus"),
                '#career' => array('rel' => "", 'value' => "Careers"),
                '#alumni' => array('rel' => "", 'value' => "Alumni"),
                '#courses' => array('rel' => "", 'value' => "Related Courses"),
                '#review' => array('rel' => "", 'value' => "Reviews"),
                '#faq' => array('rel' => "", 'value' => "FAQs"),
            );
            $view->with('courseMenu', $courseMenu);

            $centerMenu = array(
                '#course' => array('rel' => "tab3", 'value' => "Course"),
                '#gallery' => array('rel' => "tab4", 'value' => "Gallery"),
                '#placement' => array('rel' => "", 'value' => "Placement"),
                '#alumni' => array('rel' => "", 'value' => "Testimonials"),
                '#contact' => array('rel' => "", 'value' => "Contacts"),
                // '#review' => array('rel'=>"",'value'=>"Reviews"),
                // '#faq' => array('rel'=>"",'value'=>"FAQs"),
            );
            $view->with('centerMenu', $centerMenu);

            $courseTypes = CourseType::where('status', 1)->get();
            foreach ($courseTypes as $key => $value) {
                $courses = DB::table('courses')->where("type_id", $value->id)->where("status", 1)->get();
                $courseTypes[$key]->courses = $courses;
            }

            $view->with('courseTypes', $courseTypes);

            //Models
            $models = array("Blog", "Center", "Course", "CourseType", "University");
            $view->with('models', $models);

            //Ad Menu
            $adHeaderMenu = array(
                '#about' => "About Us",
                '#recruiters' => "Recruiters",
                '#course' => "Courses",
                '#certificate' => 'Certificates',
                '#galleries' => "Gallery",
                '#alumni' => "Testimonial",
                '#faq' => "FAQs",
            );
            $view->with('adHeaderMenu', $adHeaderMenu);

            $user = Auth::user();
            $view->with('user', $user);

            $loggedInUser = Auth::user();
            $view->with('loggedInUser', $loggedInUser);

            $foundationAge = date('Y') - get_theme_setting('foundation_year');
            $view->with('foundationAge', $foundationAge);
        });
    }
}
