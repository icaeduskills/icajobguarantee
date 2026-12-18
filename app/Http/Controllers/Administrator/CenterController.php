<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Center;
use App\Models\State;
use App\Models\City;
use App\Models\Course;
use App\Models\CourseType;
use App\Models\Review;
use Mail;
use Illuminate\Support\Facades\DB;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class CenterController extends Controller
{

    public $_statusOK = 200;
    public $_statusErr = 500;

    public function index()
    {
        try {
            $centers = Center::all();
            return view('administrator.centers.index', compact('centers'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function add()
    {
        try {
            $states = State::all();
            $courses = Course::all();
            return view('administrator.centers.add', compact('states', 'courses'));
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }

    }

    public function show($uuid)
    {
        try {
            $courses = Course::all();
            $center = Center::where('uuid', $uuid)->firstOrFail();
            $states = State::all();
            $cities = City::where('state_id', $center->state_id)->orderBy('name', 'asc')->get();
            $faq = DB::table('faq_meta')->select('faqs')->where('model', 'Center')->where('model_id', $center->id)->first();
            if ($faq !== null) {
                $faq = json_decode($faq->faqs, true);
            } else {
                $faq = [];
            }
            return view('administrator.centers.show', compact('center', 'states', 'cities', 'courses', 'faq'));
        } catch (\Illuminate\Database\QueryException $e) {
        }
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $validatedData = $request->validate([
                'title' => 'required',
                'slug' => 'required',
                'courses' => 'required',
                'description' => 'required',
                'state_id' => 'required',
                'lat' => 'required',
                'lng' => 'required',
            ]);
            $data['courses'] = json_encode($data['courses']);
            $center = Center::create($data);
            if (!$center) {
                return redirect()->back()->withErrors(['error' => 'Center created failed!']);
            }

            if (isset($data['faq']) && $data['faq'] != '') {
                $data['faq'] = json_encode($data['faq']);
                $faq = DB::table('faq_meta')->select('id')->where('model', 'Center')->where('model_id', $center->id)->first();
                if ($faq === null) {
                    DB::table('faq_meta')->insert(['model' => 'Center', 'model_id' => $center->id, 'faqs' => $data['faq']]);
                } else {
                    DB::table('faq_meta')->where('id', $faq->id)->update(['faqs' => $data['faq']]);
                }

            }

            return redirect()->back()->with('message', 'Center updated successfully!');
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
                'courses' => 'required',
                'description' => 'required',
                'state_id' => 'required',
                'lat' => 'required',
                'lng' => 'required',
                'uuid' => ['required', 'uuid', 'exists:centers,uuid'],
            ]);
            $data['courses'] = json_encode($data['courses']);
            $center = Center::where('uuid', $data['uuid'])->firstOrFail();
            if ($data['status'] != $center->status) {
                //$this->sendEmailTemplate($center);
            }
            if (!$center->update($data)) {
                return redirect()->back()->withErrors(['error' => 'Center updated failed!']);
            }
            if (isset($data['faq']) && $data['faq'] != '') {
                $data['faq'] = json_encode($data['faq']);
                $faq = DB::table('faq_meta')->select('id')->where('model', 'Center')->where('model_id', $center->id)->first();
                if ($faq === null) {
                    DB::table('faq_meta')->insert(['model' => 'Center', 'model_id' => $center->id, 'faqs' => $data['faq']]);
                } else {
                    DB::table('faq_meta')->where('id', $faq->id)->update(['faqs' => $data['faq']]);
                }

            }
            return redirect()->back()->with('message', 'Center updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function getCitiesByStateId(Request $request)
    {
        try {
            $data = $request->all();
            $cities = City::where('state_id', $data['state_id'])->orderBy('name', 'asc')->get();
            return response()->json($cities, $this->_statusOK);
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function gallery($id)
    {
        try {
            $gallery = DB::table('gallery')->where("center_id", $id)->get();

            return view('administrator.centers.gallery', compact('gallery', 'id'));
        } catch (\Illuminate\Database\QueryException $e) {
        }
    }

    public function saveGallery(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'file' => 'required|mimes:jpeg,png,jpg,gif,svg,doc,docx,pdf,mp4,m3u8,flv,wmv,avi,mov,3gp',
            ]);
            // Check is file exist        
            if (!$request->hasFile('file')) {
                return false;
            }

            $today = date("Y-m-d");
            $fileName = $this->rename(str_replace(" ", "-", strtolower($request->file->getClientOriginalName())));
            $path = Storage::disk('public')->putFileAs($today, $request->file('file'), $fileName);

            //File successfully upload
            if (!$path) {
                return false;
            }

            $imageType = array("jpeg", "png", "jpg", "webp");
            if (in_array($request->file->extension(), $imageType)) {
                $image = Image::make($request->file('file')->getRealPath());
                $dimension = $image->width() . 'x' . $image->height();
                if ($image->width() >= 768) {
                    $this->resizeMobile('profile', $fileName, $request);
                }
                $image->resize(120, 120)->save(public_path('upload/' . date("Y-m-d")) . '/' . "thumb_" . $fileName);
            }

            $fileArray = array(
                'name' => current(explode('.', $request->file->getClientOriginalName())),
                'type' => $request->file->getMimeType(),
                'filename' => $fileName,
                'alternative' => "",
                'caption' => "",
                'description' => "",
                'extension' => $request->file->extension(),
                'size' => number_format((float) ($request->file->getSize() / 1024), 2, '.', ''),
                'dimension' => ($dimension) ? $dimension : '',
                'path' => config('constant.relativeMediaPath') . '/' . $today,
            );

            Media::create($fileArray);
            return response()->json($fileArray, $this->_statusOK);
            //return redirect()->back()->with('message', 'Page updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            //var_dump($e->getMessage()); 
        }
    }

    public function resizeMobile($profile, $fileName, $request)
    {
        $config = config('constant.imageSize.' . $profile);
        $image = Image::make($request->file('file')->getRealPath());
        $width = (768 * $image->width() / 1920);

        $image->resize($width, $width, function ($constraint) {
            $constraint->aspectRatio();
        })->save(public_path('upload/' . date("Y-m-d")) . '/' . "mobile_" . $fileName);
    }

    public function rename($filename)
    {
        if (!Storage::disk('public')->exists(date("Y-m-d") . '/' . $filename)) {
            return $filename;
        } else {
            if ($this->counter > 1) {
                $filenameArr = explode("-", $filename);
                $filenameArr['0'] = $this->counter;
                $filename = implode("-", $filenameArr);
            } else {
                $filename = $this->counter . '-' . $filename;
            }
            $this->counter++;
            return $this->rename($filename);
        }
    }

    public function search(Request $request)
    {
        try {
            $data = $request->all();
            $media = Media::where('name', 'like', '%' . $data['keyword'] . '%')
                ->orWhere('filename', 'like', '%' . $data['keyword'] . '%')
                ->get();
            $a = '';
            foreach ($media as $value) {
                $a .= '<a href="javascript:void(0)" class="image-thumbnail">';
                $a .= '<img src="' . getSizedImage('thumb', $value->id) . '" alt="' . $value->alternative . '" style="width:100%">';
                $a .= '</a>';
            }
            return $a;
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
            return response()->json(['error' => $e->errorInfo[2]], 401);
        }
    }

    public function pincode($uuid)
    {
        try {
            $center = Center::where('uuid', $uuid)->firstOrFail();
            return view('administrator.centers.pincode', compact('center'));
        } catch (\Illuminate\Database\QueryException $e) {
        }
    }

    public function savePincode(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'pincode' => 'required|mimes:csv,txt',
            ]);

            // Check is file exist        
            if (!$request->hasFile('pincode')) {
                return false;
            }

            $csv = $request->file('pincode');
            $file = fopen($csv, "r");
            DB::table('pincodes')->where('center_id', $data['center_id'])->delete();
            while (($pincodeArray = fgetcsv($file, 10000, ",")) !== FALSE) {
                $pincodeArray['city_id'] = $data['city_id'];
                $pincodeArray['center_id'] = $data['center_id'];
                $pincodeArray['name'] = $pincodeArray[0];
                unset($pincodeArray[0]);
                DB::table('pincodes')->insert($pincodeArray);
            }

            fclose($file);
            return redirect()->back()->with('message', 'Pincode uploaded successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function delete(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|uuid|exists:centers,uuid',
            ], [
                'uuid' => 'Invalid Center identifier'
            ]);
            $center = Center::where('uuid', $request->uuid)->first();
            if (!$center->delete()) {
                return redirect()->back()->withErrors(['error' => 'Failed to delete record']);
            }
            return redirect()->back()->with('message', 'Center deleted successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function sendEmailTemplate($center)
    {
        try {
            $data['emails'] = ['akash.dutta@icagroup.in', 'chandanghosh@icagroup.in', 'dm.exe.vdocontent@icagroup.in', 'sumana.paul@icagroup.in', 'suraj.saha@icagroup.in'];
            $data['center'] = $center;
            $data['message'][1] = "temporary deactivated";
            $data['message'][0] = "activated";
            $mail = Mail::send([], [], function ($m) use ($data) {
                $m->from("connect@icajobguarantee.com", "ICA Edu Skils");
                $m->to($data['emails'])
                    ->subject($data['center']->name . " has been " . $data['message'][$data['center']->status])
                    ->html('<h1>' . $data['center']->name . '</h1><br> has been ' . $data['message'][$data['center']->status], 'text/html')
                    ->cc('backup.proloy.ghosh@icagroup.in'); // For HTML rich messages
            });
            return redirect()->back()->with('message', 'Lead Transfard successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function generatePinkForm($id)
    {
        try {
            $qr_content = env('APP_URL') . 'student/enquiry-form/' . $id;
            $code = random_strings(6);
            QrCode::merge('/assets/images/fab.png')
                ->size(256)
                ->margin(1)
                ->generate($qr_content, public_path('images/qrcode_' . $code . '.svg'));

            $qrPath = url("public/images/qrcode_") . $code . '.svg';
            return view('administrator.centers.pink-form', compact('qrPath', 'qr_content'));
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function trash()
    {
        try {
            $centers = Center::onlyTrashed()->get();
            return view('administrator.centers.trash', compact('centers'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:centers,uuid',
        ]);
        $center = Center::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if (!$center->restore()) {
            return redirect()->back()->with('error', 'Failed to restore record');
        }
        return redirect()->back()->with('message', 'Center restored successfully!');
    }

    public function restoreAll()
    {
        try {
            $trashedCenters = Center::onlyTrashed()->get();
            foreach ($trashedCenters as $center) {
                $center->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    public function syncGoogleReviews($place_id)
    {
        try {
            if (empty($place_id) || $place_id === 'null') {
                return redirect()->back()->withErrors(['error' => 'Please enter and save a valid Google Place ID for this center first.']);
            }

            // 1. Resolve Google Maps API Key
            $google_map_api_key = get_theme_setting('google_map_api_key');
            if (empty($google_map_api_key)) {
                return redirect()->back()->withErrors(['error' => 'Google Maps API Key is missing. Please configure google_map_api_key in Settings or .env file.']);
            }

            // 2. Resolve Center and relation IDs
            $center = Center::where('place_id', $place_id)->first();

            $center_id = $center ? $center->id : null;
            $centerName = $center ? $center->name : 'Center';

            // 3. Resolve Candidate Courses for relation
            $candidateCourses = collect();
            if ($center && !empty($center->courses)) {
                $cIds = is_array($center->courses) ? $center->courses : json_decode($center->courses, true);
                if (is_array($cIds) && !empty($cIds)) {
                    $candidateCourses = Course::whereIn('id', $cIds)->get();
                }
            }
            if ($candidateCourses->isEmpty()) {
                $candidateCourses = Course::all();
            }
            $defaultCourse = $candidateCourses->first() ?? Course::first();

            $url = "https://places.googleapis.com/v1/places/".$place_id;

            $curl = curl_init($url);
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

            $headers = array(
                "Content-Type: application/json",
                "X-Goog-Api-Key: AIzaSyBzpWebGa-c8n1__cavxs4bgUQzSpeUYfE",
                "X-Goog-FieldMask: userRatingCount,reviews",
            );
            curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

            $resp = curl_exec($curl);
            $result = json_decode($resp,true);

            $googleReviews = $result['reviews'] ?? [];
            dd($googleReviews);
            // 5. Extract place photos to associate with reviews if needed
            $placePhotos = [];
            if (isset($result['photos']) && is_array($result['photos'])) {
                foreach (array_slice($result['photos'], 0, 10) as $p) {
                    if (!empty($p['photo_reference'])) {
                        $placePhotos[] = "https://maps.googleapis.com/maps/api/place/photo?maxwidth=800&photoreference=" . urlencode($p['photo_reference']) . "&key=" . urlencode($google_map_api_key);
                    }
                }
            }

            // Update Center review summary if available
            if ($center && isset($result['rating'])) {
                try {
                    $center->update([
                        'review_widget' => json_encode([
                            'rating'             => (float)($result['rating'] ?? 5.0),
                            'user_ratings_total' => (int)($result['user_ratings_total'] ?? 0),
                            'last_synced_at'     => now()->toDateTimeString(),
                        ])
                    ]);
                } catch (\Exception $e) {
                    // Non-blocking
                }
            }

            if (empty($googleReviews)) {
                return redirect()->back()->with('message', "Connected to Google Places API for {$centerName}, but no public reviews were returned by Google for this Place ID.");
            }

            $syncedCount = 0;

            // 6. Loop and insert/update reviews in Review model
            foreach ($googleReviews as $index => $gRev) {
                // Determine course relation
                $course_id = null;
                $course_tag = null;

                if (request() && request()->has('course_id') && !empty(request()->input('course_id'))) {
                    $reqCourse = Course::find(request()->input('course_id'));
                    if ($reqCourse) {
                        $course_id = $reqCourse->id;
                        $course_tag = $reqCourse->name;
                    }
                }

                if (!$course_id) {
                    $textLower = strtolower($gRev['text']['text'] ?? '');
                    foreach ($candidateCourses as $course) {
                        $cName = strtolower($course->name);
                        $cSlug = strtolower($course->slug ?? '');

                        if (
                            (!empty($cName) && str_contains($textLower, $cName)) ||
                            (str_contains($cSlug, 'tally') && (str_contains($textLower, 'tally') || str_contains($textLower, 'tallyprime'))) ||
                            (str_contains($cSlug, 'sap') && (str_contains($textLower, 'sap') || str_contains($textLower, 'fico') || str_contains($textLower, 'erp'))) ||
                            (str_contains($cSlug, 'gst') && (str_contains($textLower, 'gst') || str_contains($textLower, 'taxation') || str_contains($textLower, 'tax') || str_contains($textLower, 'tds'))) ||
                            (str_contains($cSlug, 'excel') && (str_contains($textLower, 'excel') || str_contains($textLower, 'mis') || str_contains($textLower, 'vlookup') || str_contains($textLower, 'dashboard'))) ||
                            (str_contains($cSlug, 'cia') && (str_contains($textLower, 'cia') || str_contains($textLower, 'industrial accountant') || str_contains($textLower, 'accounting'))) ||
                            (str_contains($cSlug, 'banking') && (str_contains($textLower, 'bank') || str_contains($textLower, 'banking')))
                        ) {
                            $course_id = $course->id;
                            $course_tag = $course->name;
                            break;
                        }
                    }
                }

                if (!$course_id && $defaultCourse) {
                    $course_id = $defaultCourse->id;
                    $course_tag = $defaultCourse->name;
                }

                // Associate review photos if available
                $reviewPhotos = [];
                if (!empty($placePhotos) && isset($placePhotos[$index])) {
                    $reviewPhotos[] = $placePhotos[$index];
                }

                $authorName = $gRev['author_name'] ?? 'Google Reviewer';
                $reviewTime = !empty($gRev['time']) ? date('Y-m-d H:i:s', $gRev['time']) : now()->toDateTimeString();
                $googleReviewId = md5($place_id . '_' . $authorName . '_' . ($gRev['time'] ?? ''));

                $reviewData = [
                    'google_review_id'          => $googleReviewId,
                    'place_id'                  => $place_id,
                    'center_id'                 => $center_id,
                    'course_id'                 => $course_id,
                    'model'                     => 'Center',
                    'model_id'                  => $center_id,
                    'author_name'               => $authorName,
                    'author_url'                => $gRev['author_url'] ?? null,
                    'profile_photo_url'         => $gRev['profile_photo_url'] ?? null,
                    'rating'                    => isset($gRev['rating']) ? (float)$gRev['rating'] : 5.0,
                    'badge'                     => 'Google Reviewer',
                    'course_tag'                => $course_tag,
                    'review_text'               => $gRev['text']['text'] ?? '',
                    'comment'                   => $gRev['text']['text'] ?? '',
                    'images'                    => !empty($reviewPhotos) ? $reviewPhotos : null,
                    'relative_time_description' => $gRev['relative_time_description'] ?? null,
                    'review_time'               => $reviewTime,
                    'source'                    => 'google',
                    'status'                    => 1,
                ];
                Review::updateOrCreate(
                    [
                        'place_id'    => $place_id,
                        'author_name' => $authorName,
                        'review_time' => $reviewTime,
                    ],
                    $reviewData
                );

                $syncedCount++;
            }

            if (request() && (request()->ajax() || request()->wantsJson())) {
                return response()->json([
                    'status'       => 'success',
                    'message'      => "Successfully synced {$syncedCount} Google reviews for {$centerName}!",
                    'synced_count' => $syncedCount,
                    'center_id'    => $center_id,
                    'place_id'     => $place_id,
                ]);
            }

            return redirect()->back()->with('message', "Successfully synced {$syncedCount} live Google reviews for {$centerName}!");

        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'An error occurred while syncing Google reviews: ' . $e->getMessage()]);
        }
    }
    
    public function getReviews(Request $request = null, $accountId = null, $locationId = null, $accessToken = null)
    {
        $accountId = $accountId ?? ($request ? $request->input('account_id') : null) ?? '110709603325754724713';
        $locationId = $locationId ?? ($request ? $request->input('location_id') : null);
        $accessToken = $accessToken 
            ?? ($request ? $request->input('access_token') : null) 
            ?? (is_array(session('google_access_token')) ? (session('google_access_token')['access_token'] ?? null) : session('google_access_token'))
            ?? get_theme_setting('google_access_token');

        $reviews = [];
        $nextPageToken = '';
        $starMap = ['ONE' => 1, 'TWO' => 2, 'THREE' => 3, 'FOUR' => 4, 'FIVE' => 5];

        do {
            $url = "https://mybusiness.googleapis.com/v4/accounts/{$accountId}/locations/{$locationId}/reviews?pageSize=50"
                 . ($nextPageToken ? '&pageToken=' . urlencode($nextPageToken) : '');

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $accessToken,
                'Content-Type: application/json'
            ]);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $response = curl_exec($ch);
            curl_close($ch);

            $data = json_decode($response, true);
            dd($data);
            if (!empty($data['reviews'])) {
                foreach ($data['reviews'] as $rv) {
                    $reviews[] = [
                        'review_id'   => $rv['reviewId'] ?? '',
                        'reviewer'    => $rv['reviewer']['displayName'] ?? 'Google User',
                        'star'        => $starMap[$rv['starRating'] ?? ''] ?? 5,
                        'comment'     => $rv['comment'] ?? '',
                        'create_time' => $rv['createTime'] ?? '',
                        'update_time' => $rv['updateTime'] ?? '',
                        'owner_reply' => $rv['reviewReply']['comment'] ?? null,
                        'reply_time'  => $rv['reviewReply']['updateTime'] ?? null,
                    ];
                }
            }

            $nextPageToken = $data['nextPageToken'] ?? '';
            
        } while ($nextPageToken);

        if ($request && ($request->ajax() || $request->wantsJson())) {
            return response()->json([
                'status'  => 'success',
                'total'   => count($reviews),
                'reviews' => $reviews
            ]);
        }

        return $reviews;
    }
}