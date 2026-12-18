<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lead;
use App\Models\FranchiseLead;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        try {
            $leads = Lead::select();
            // Global search
            if ($request->filled('search')) {
                $search = $request->input('search');
                $leads = $leads->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('mobile', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%")
                        ->orWhere('pincode', 'like', "%{$search}%")
                        ->orWhere('utm_source', 'like', "%{$search}%")
                        ->orWhere('utm_campaign', 'like', "%{$search}%")
                        ->orWhere('source_url', 'like', "%{$search}%");
                });
            }

            // Column-specific filters
            if ($request->filled('name')) {
                $leads = $leads->where('name', 'like', "%" . $request->input('name') . "%");
            }
            if ($request->filled('email')) {
                $leads = $leads->where('email', 'like', "%" . $request->input('email') . "%");
            }
            if ($request->filled('mobile')) {
                $leads = $leads->where('mobile', 'like', "%" . $request->input('mobile') . "%");
            }
            if ($request->filled('city')) {
                $leads = $leads->where('city', 'like', "%" . $request->input('city') . "%");
            }
            if ($request->filled('pincode')) {
                $leads = $leads->where('pincode', 'like', "%" . $request->input('pincode') . "%");
            }
            if ($request->filled('utm_source')) {
                $leads = $leads->where('utm_source', 'like', "%" . $request->input('utm_source') . "%");
            }
            if ($request->filled('utm_campaign')) {
                $leads = $leads->where('utm_campaign', 'like', "%" . $request->input('utm_campaign') . "%");
            }
            if ($request->filled('source_url')) {
                $leads = $leads->where('source_url', 'like', "%" . $request->input('source_url') . "%");
            }
            if ($request->filled('otp_status') && $request->input('otp_status') !== '') {
                $leads = $leads->where('otp_status', $request->input('otp_status'));
            }
            if ($request->filled('crm_status') && $request->input('crm_status') !== '') {
                $leads = $leads->where('crm_status', $request->input('crm_status'));
            }
            if ($request->filled('whatsapp_status') && $request->input('whatsapp_status') !== '') {
                $leads = $leads->where('whatsapp_status', $request->input('whatsapp_status'));
            }
            if ($request->filled('store_area') && $request->input('store_area') !== '') {
                $leads = $leads->where('store_area', $request->input('store_area'));
            }
            if ($request->filled('created_from')) {
                $leads = $leads->whereDate('created_at', '>=', $request->input('created_from'));
            }
            if ($request->filled('created_to')) {
                $leads = $leads->whereDate('created_at', '<=', $request->input('created_to'));
            }

            // CSV Export
            if ($request->input('export') === 'csv') {
                $fileName = 'leads_all' . '_' . date('Y-m-d_H-i-s') . '.csv';
                $headers = array(
                    "Content-type" => "text/csv",
                    "Content-Disposition" => "attachment; filename=$fileName",
                    "Pragma" => "no-cache",
                    "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
                    "Expires" => "0"
                );

                $columns = array(
                    'ID',
                    'Name',
                    'Email',
                    'Mobile',
                    'City',
                    'Pincode',
                    'UTM Source',
                    'UTM Campaign',
                    'Source URL',
                    'OTP Status',
                    'CRM Status',
                    'Whatsapp Status',
                    'Store Area',
                    'Gclid',
                    'Fbclid',
                    'Created At'
                );

                $leadsQuery = clone $leads;

                $callback = function () use ($leadsQuery, $columns) {
                    $file = fopen('php://output', 'w');
                    fputcsv($file, $columns);

                    $leadsQuery->orderBy("id", "desc")->chunk(500, function ($leadsChunk) use ($file) {
                        foreach ($leadsChunk as $lead) {
                            $row = [
                                $lead->id,
                                $lead->name,
                                $lead->email,
                                $lead->mobile,
                                $lead->city,
                                $lead->pincode,
                                $lead->utm_source,
                                $lead->utm_campaign,
                                $lead->source_url,
                                $lead->otp_status,
                                $lead->crm_status,
                                $lead->whatsapp_status,
                                $lead->store_area,
                                $lead->gclid,
                                $lead->fbclid,
                                $lead->created_at
                            ];
                            fputcsv($file, $row);
                        }
                    });
                    fclose($file);
                };
                return response()->stream($callback, 200, $headers);
            }

            $leads = $leads->orderBy("id", "desc")->paginate(100)->withQueryString();

            return view('administrator.leads.index', compact('leads'));

        } catch (\Illuminate\Database\QueryException $e) {
        }
    }

    public function exportLeads($type)
    {
        try {
            $user = Auth::user();
            switch ($type) {
                case 'local':
                    $leads = DB::table('leads')
                        ->where('otp_status', '1')
                        ->where('crm_status', '0')
                        ->orderBy('id', 'DESC')->get();
                    break;
                case 'all':
                    $leads = DB::table('leads')
                        ->where('otp_status', '1')
                        ->where('crm_status', '1')
                        ->limit(1000)
                        ->orderBy('id', 'DESC')->get();
                    break;
                case 'backlog':
                    $leads = DB::table('leads')
                        ->where('otp_status', '0')
                        ->limit(2000)
                        ->orderBy('id', 'DESC')->get();
                    break;
                case 'job-fair':
                    $leads = DB::table('leads')
                        ->where('lead_type', 'Job Fair External')->where('utm_source', 'Job Fair')
                        ->orderBy('id', 'DESC')->get();
                    break;
                case 'center-wise':
                    $leads = DB::table('leads')
                        ->where('center', $user->name)
                        ->where('lead_type', 'Job Fair External')->where('utm_source', 'Job Fair')
                        ->orderBy('id', 'DESC')->get();
                    break;
            }

            $report_header = ['Name', 'Email', 'Mobile', 'Center', 'City', 'Pincode', 'Source', 'Campaign', 'Term', 'Device', 'Creative', 'Url', 'Created Date'];
            $leadReport = [];
            foreach ($leads as $key => $lead) {
                $leadReport[$key]['Name'] = $lead->name;
                $leadReport[$key]['Email'] = $lead->email;
                $leadReport[$key]['Mobile'] = $lead->mobile;
                $leadReport[$key]['Center'] = $lead->center;
                $leadReport[$key]['City'] = $lead->city;
                $leadReport[$key]['Pincode'] = $lead->pincode;
                $leadReport[$key]['Source'] = $lead->utm_source;
                $leadReport[$key]['Campaign'] = $lead->utm_campaign;
                $leadReport[$key]['Term'] = $lead->utm_term;
                $leadReport[$key]['Device'] = $lead->utm_device;
                $leadReport[$key]['Creative'] = $lead->utm_creative;
                $leadReport[$key]['Url'] = $lead->source_url;
                $leadReport[$key]['Created Date'] = $lead->created_at;
            }


            $fileName = 'ica-classroom-leads-' . date("y-m-d-h-i-s") . '.csv';
            $headers = [
                "Content-type" => "text/csv",
                "Content-Disposition" => "attachment; filename=$fileName",
                "Pragma" => "no-cache",
                "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
                "Expires" => "0"
            ];


            $callback = function () use ($leadReport, $report_header) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $report_header);

                foreach ($leadReport as $record) {
                    fputcsv($file, $record);
                }

                fclose($file);
            };

            return Response::stream($callback, 200, $headers);

        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function jobFairLeads()
    {
        try {
            $user = Auth::user();
            $leads = Lead::where('center', $user->name)->where('lead_type', 'Job Fair External')->where('utm_source', 'Job Fair')->orderBy('id', 'desc')->get();

            return view('administrator.leads.center-wise-leads', compact('leads'));
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function allJobFairLeads()
    {
        try {
            $leads = Lead::where('lead_type', 'Job Fair External')->where('utm_source', 'Job Fair')->orderBy('id', 'desc')->get();
            return view('administrator.leads.job-fair-leads', compact('leads'));
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function franchiseLeads(Request $request)
    {
        try {
            $user = Auth::user();
            $leads = FranchiseLead::select();

            // Global search
            if ($request->filled('search')) {
                $search = $request->input('search');
                $leads = $leads->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('mobile', 'like', "%{$search}%")
                        ->orWhere('state', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%")
                        ->orWhere('pincode', 'like', "%{$search}%")
                        ->orWhere('occupation', 'like', "%{$search}%")
                        ->orWhere('invest', 'like', "%{$search}%")
                        ->orWhere('utm_source', 'like', "%{$search}%")
                        ->orWhere('utm_campaign', 'like', "%{$search}%")
                        ->orWhere('source_url', 'like', "%{$search}%");
                });
            }

            // Column-specific filters
            if ($request->filled('name')) {
                $leads = $leads->where('name', 'like', "%" . $request->input('name') . "%");
            }
            if ($request->filled('email')) {
                $leads = $leads->where('email', 'like', "%" . $request->input('email') . "%");
            }
            if ($request->filled('mobile')) {
                $leads = $leads->where('mobile', 'like', "%" . $request->input('mobile') . "%");
            }
            if ($request->filled('state')) {
                $leads = $leads->where('state', 'like', "%" . $request->input('state') . "%");
            }
            if ($request->filled('city')) {
                $leads = $leads->where('city', 'like', "%" . $request->input('city') . "%");
            }
            if ($request->filled('pincode')) {
                $leads = $leads->where('pincode', 'like', "%" . $request->input('pincode') . "%");
            }
            if ($request->filled('occupation')) {
                $leads = $leads->where('occupation', 'like', "%" . $request->input('occupation') . "%");
            }
            if ($request->filled('invest')) {
                $leads = $leads->where('invest', $request->input('invest'));
            }
            if ($request->filled('utm_source')) {
                $leads = $leads->where('utm_source', 'like', "%" . $request->input('utm_source') . "%");
            }
            if ($request->filled('utm_campaign')) {
                $leads = $leads->where('utm_campaign', 'like', "%" . $request->input('utm_campaign') . "%");
            }
            if ($request->filled('source_url')) {
                $leads = $leads->where('source_url', 'like', "%" . $request->input('source_url') . "%");
            }
            if ($request->filled('otp_status') && $request->input('otp_status') !== '') {
                $leads = $leads->where('otp_status', $request->input('otp_status'));
            }
            if ($request->filled('crm_status') && $request->input('crm_status') !== '') {
                $leads = $leads->where('crm_status', $request->input('crm_status'));
            }
            if ($request->filled('store_area') && $request->input('store_area') !== '') {
                $leads = $leads->where('store_area', $request->input('store_area'));
            }
            if ($request->filled('created_from')) {
                $leads = $leads->whereDate('created_at', '>=', $request->input('created_from'));
            }
            if ($request->filled('created_to')) {
                $leads = $leads->whereDate('created_at', '<=', $request->input('created_to'));
            }

            // CSV Export
            if ($request->input('export') === 'csv') {
                $fileName = 'franchise_leads_' . date('Y-m-d_H-i-s') . '.csv';
                $headers = array(
                    "Content-type" => "text/csv",
                    "Content-Disposition" => "attachment; filename=$fileName",
                    "Pragma" => "no-cache",
                    "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
                    "Expires" => "0"
                );

                $columns = array(
                    'ID',
                    'Name',
                    'Email',
                    'Mobile',
                    'State',
                    'City',
                    'Pincode',
                    'Occupation',
                    'Invest',
                    'UTM Source',
                    'UTM Campaign',
                    'Source URL',
                    'OTP Status',
                    'CRM Status',
                    'Store Area',
                    'Created At'
                );

                $leadsQuery = clone $leads;

                $callback = function () use ($leadsQuery, $columns) {
                    $file = fopen('php://output', 'w');
                    fputcsv($file, $columns);

                    $leadsQuery->orderBy("id", "desc")->chunk(500, function ($leadsChunk) use ($file) {
                        foreach ($leadsChunk as $lead) {
                            $row = [
                                $lead->id,
                                $lead->name,
                                $lead->email,
                                $lead->mobile,
                                $lead->state,
                                $lead->city,
                                $lead->pincode,
                                $lead->occupation,
                                $lead->invest,
                                $lead->utm_source,
                                $lead->utm_campaign,
                                $lead->source_url,
                                $lead->otp_status,
                                $lead->crm_status,
                                $lead->store_area,
                                $lead->created_at
                            ];
                            fputcsv($file, $row);
                        }
                    });
                    fclose($file);
                };
                return response()->stream($callback, 200, $headers);
            }

            $perPage = $request->input('per_page', 20);
            $leads = $leads->orderBy("id", "desc")->paginate($perPage)->withQueryString();

            return view('administrator.leads.franchise-leads', compact('leads'));
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }
}
