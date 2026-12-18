<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\Center;
use App\Models\City;
use App\Models\Pincode;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PincodeController extends Controller
{
    /**
     * Allowed sortable columns mapped to database fields.
     */
    private const SORTABLE_COLUMNS = [
        'id'          => 'pincodes.id',
        'name'        => 'pincodes.name',
        'city_name'   => 'cities.name',
        'state_name'  => 'states.name',
        'center_name' => 'centers.name',
        'created_at'  => 'pincodes.created_at',
    ];

    /**
     * Display the pincode master list with filtering and CSV export.
     */
    public function index(Request $request)
    {
        try {
            $query = $this->buildFilteredQuery($request);

            if ($request->input('export') === 'csv') {
                return $this->streamCsvExport(clone $query);
            }

            $perPage = (int) $request->input('per_page', 50);
            if (!in_array($perPage, [25, 50, 100, 250, 500], true)) {
                $perPage = 50;
            }

            $pincodes = $query->paginate($perPage)->withQueryString();

            $stats = [
                'total_records'   => Pincode::count(),
                'unique_pincodes' => Pincode::distinct()->count('name'),
                'mapped_cities'   => Pincode::whereNotNull('city_id')->distinct()->count('city_id'),
                'mapped_centers'  => Pincode::whereNotNull('center_id')->distinct()->count('center_id'),
            ];

            $states = State::select('id', 'name', 'region')->orderBy('name', 'asc')->get();
            $cities = City::select('id', 'name', 'state_id')->orderBy('name', 'asc')->get();
            $centers = Center::withTrashed()
                ->select('id', 'name', 'code', 'city_id', 'state_id', 'status', 'deleted_at')
                ->orderBy('name', 'asc')
                ->get();
            $regions = State::whereNotNull('region')
                ->where('region', '!=', '')
                ->distinct()
                ->orderBy('region', 'asc')
                ->pluck('region');

            return view('administrator.pincodes.index', compact(
                'pincodes',
                'stats',
                'states',
                'cities',
                'centers',
                'regions'
            ));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Store a newly created pincode mapping.
     */
    public function create(Request $request)
    {
        $validated = $request->validate([
            'name'      => ['required', 'digits:6'],
            'city_id'   => ['required', 'integer', 'exists:cities,id'],
            'center_id' => ['required', 'integer', 'exists:centers,id'],
        ], [
            'name.required'      => 'Pincode is required.',
            'name.digits'        => 'Pincode must be a valid 6-digit number.',
            'city_id.required'   => 'Please select a city.',
            'center_id.required' => 'Please select a center.',
        ]);

        try {
            $exists = Pincode::where('name', $validated['name'])
                ->where('center_id', $validated['center_id'])
                ->exists();

            if ($exists) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['error' => "Pincode {$validated['name']} is already mapped to the selected center."]);
            }

            Pincode::create([
                'name'      => (int) $validated['name'],
                'city_id'   => (int) $validated['city_id'],
                'center_id' => (int) $validated['center_id'],
            ]);

            return redirect()->back()->with('message', 'Pincode added successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Update an existing pincode mapping.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'id'        => ['required', 'integer', 'exists:pincodes,id'],
            'name'      => ['required', 'digits:6'],
            'city_id'   => ['required', 'integer', 'exists:cities,id'],
            'center_id' => ['required', 'integer', 'exists:centers,id'],
        ], [
            'name.required'      => 'Pincode is required.',
            'name.digits'        => 'Pincode must be a valid 6-digit number.',
            'city_id.required'   => 'Please select a city.',
            'center_id.required' => 'Please select a center.',
        ]);

        try {
            $duplicate = Pincode::where('name', $validated['name'])
                ->where('center_id', $validated['center_id'])
                ->where('id', '!=', $validated['id'])
                ->exists();

            if ($duplicate) {
                return redirect()->back()->withErrors([
                    'error' => "Pincode {$validated['name']} is already mapped to the selected center.",
                ]);
            }

            $pincode = Pincode::findOrFail($validated['id']);
            $pincode->update([
                'name'      => (int) $validated['name'],
                'city_id'   => (int) $validated['city_id'],
                'center_id' => (int) $validated['center_id'],
            ]);

            return redirect()->back()->with('message', 'Pincode updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Delete a pincode mapping.
     */
    public function delete(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'exists:pincodes,id'],
        ]);

        try {
            $pincode = Pincode::findOrFail($validated['id']);
            $pincode->delete();

            return redirect()->back()->with('message', 'Pincode deleted successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Bulk import pincodes from a CSV file for a center and city.
     */
    public function import(Request $request)
    {
        $validated = $request->validate([
            'center_id'    => ['required', 'integer', 'exists:centers,id'],
            'city_id'      => ['required', 'integer', 'exists:cities,id'],
            'pincode_file' => ['required', 'file', 'mimes:csv,txt'],
        ]);

        try {
            $handle = fopen($request->file('pincode_file')->getRealPath(), 'r');
            if ($handle === false) {
                return redirect()->back()->withErrors(['error' => 'Unable to read uploaded CSV file.']);
            }

            $parsedPincodes = [];
            $skipped = 0;

            while (($row = fgetcsv($handle, 10000, ',')) !== false) {
                $raw = isset($row[0]) ? trim((string) preg_replace('/^\xEF\xBB\xBF/', '', $row[0])) : '';
                if ($raw === '' || !preg_match('/^\d{6}$/', $raw)) {
                    if ($raw !== '' && !in_array(strtolower($raw), ['pincode', 'name', 'pin'], true)) {
                        $skipped++;
                    }
                    continue;
                }
                $parsedPincodes[(int) $raw] = true;
            }
            fclose($handle);

            if (empty($parsedPincodes)) {
                return redirect()->back()->withErrors(['error' => 'No valid 6-digit pincodes found in the CSV file.']);
            }

            $centerId = (int) $validated['center_id'];
            $cityId = (int) $validated['city_id'];
            $replaceExisting = $request->boolean('replace_existing');
            $now = now();
            $inserted = 0;

            DB::transaction(function () use ($parsedPincodes, $centerId, $cityId, $replaceExisting, $now, &$inserted, &$skipped) {
                if ($replaceExisting) {
                    Pincode::where('center_id', $centerId)->delete();
                    $existingMap = [];
                } else {
                    $existingMap = Pincode::where('center_id', $centerId)
                        ->pluck('name')
                        ->flip()
                        ->all();
                }

                $rowsToInsert = [];
                foreach (array_keys($parsedPincodes) as $code) {
                    if (isset($existingMap[$code])) {
                        $skipped++;
                        continue;
                    }
                    $rowsToInsert[] = [
                        'city_id'    => $cityId,
                        'center_id'  => $centerId,
                        'name'       => $code,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                foreach (array_chunk($rowsToInsert, 500) as $chunk) {
                    Pincode::insert($chunk);
                }
                $inserted = count($rowsToInsert);
            });

            return redirect()->back()->with(
                'message',
                "Imported {$inserted} pincodes successfully." . ($skipped > 0 ? " Skipped {$skipped} duplicate/invalid entries." : '')
            );
        } catch (\Throwable $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Build the base query with all active search, filter, and sort parameters applied.
     */
    protected function buildFilteredQuery(Request $request)
    {
        $query = Pincode::query()
            ->leftJoin('cities', 'pincodes.city_id', '=', 'cities.id')
            ->leftJoin('states', 'cities.state_id', '=', 'states.id')
            ->leftJoin('centers', 'pincodes.center_id', '=', 'centers.id')
            ->select(
                'pincodes.id',
                'pincodes.name',
                'pincodes.city_id',
                'pincodes.center_id',
                'pincodes.created_at',
                'pincodes.updated_at',
                'cities.name as city_name',
                'cities.state_id as state_id',
                'states.name as state_name',
                'states.region as state_region',
                'centers.name as center_name',
                'centers.code as center_code',
                'centers.status as center_status',
                'centers.uuid as center_uuid',
                'centers.deleted_at as center_deleted_at'
            );

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('pincodes.name', 'like', "%{$search}%")
                    ->orWhere('cities.name', 'like', "%{$search}%")
                    ->orWhere('states.name', 'like', "%{$search}%")
                    ->orWhere('centers.name', 'like', "%{$search}%")
                    ->orWhere('centers.code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('pincode')) {
            $pincodeInput = trim($request->input('pincode'));
            if (strpos($pincodeInput, ',') !== false) {
                $tokens = array_values(array_filter(array_map('trim', explode(',', $pincodeInput)), static fn ($v) => $v !== ''));
                if (!empty($tokens)) {
                    $query->whereIn('pincodes.name', $tokens);
                }
            } else {
                $query->where('pincodes.name', 'like', "%{$pincodeInput}%");
            }
        }

        $stateIds = $this->normalizeArrayInput($request, 'state_id');
        if (!empty($stateIds)) {
            $query->whereIn('cities.state_id', $stateIds);
        }

        $cityIds = $this->normalizeArrayInput($request, 'city_id');
        if (!empty($cityIds)) {
            $query->whereIn('pincodes.city_id', $cityIds);
        }

        $centerIds = $this->normalizeArrayInput($request, 'center_id');
        if (!empty($centerIds)) {
            $includeUnassigned = in_array('unassigned', $centerIds, true);
            $numericCenterIds = array_values(array_filter($centerIds, static fn ($v) => $v !== 'unassigned'));

            $query->where(function ($q) use ($includeUnassigned, $numericCenterIds) {
                if (!empty($numericCenterIds)) {
                    $q->whereIn('pincodes.center_id', $numericCenterIds);
                }
                if ($includeUnassigned) {
                    $method = !empty($numericCenterIds) ? 'orWhere' : 'where';
                    $q->{$method}(function ($sub) {
                        $sub->whereNull('pincodes.center_id')->orWhere('pincodes.center_id', 0);
                    });
                }
            });
        }

        if ($request->filled('center_status')) {
            $status = (string) $request->input('center_status');
            if ($status === 'deleted') {
                $query->whereNotNull('centers.deleted_at');
            } elseif (in_array($status, ['1', '0', '-1'], true)) {
                $query->where('centers.status', $status)->whereNull('centers.deleted_at');
            }
        }

        if ($request->filled('region')) {
            $query->where('states.region', $request->input('region'));
        }

        if ($request->filled('created_from')) {
            $query->whereDate('pincodes.created_at', '>=', $request->input('created_from'));
        }

        if ($request->filled('created_to')) {
            $query->whereDate('pincodes.created_at', '<=', $request->input('created_to'));
        }

        $sortKey = $request->input('sort_by', 'id');
        $sortColumn = self::SORTABLE_COLUMNS[$sortKey] ?? 'pincodes.id';
        $sortDir = strtolower((string) $request->input('sort_dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $query->orderBy($sortColumn, $sortDir);
        if ($sortColumn !== 'pincodes.id') {
            $query->orderBy('pincodes.id', 'desc');
        }

        return $query;
    }

    /**
     * Stream filtered pincode records as a CSV download.
     */
    protected function streamCsvExport($query)
    {
        $fileName = 'pincodes_master_' . date('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename={$fileName}",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $columns = [
            'ID',
            'Pincode',
            'City',
            'State',
            'Region',
            'Center Name',
            'Center Code',
            'Center Status',
            'Created At',
            'Updated At',
        ];

        $callback = function () use ($query, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $query->chunk(1000, function ($rows) use ($file) {
                foreach ($rows as $row) {
                    fputcsv($file, [
                        $row->id,
                        $row->name,
                        $row->city_name ?? '',
                        $row->state_name ?? '',
                        $row->state_region ?? '',
                        $row->center_name ?? '',
                        $row->center_code ?? '',
                        $this->formatCenterStatus($row->center_status, $row->center_deleted_at),
                        $row->created_at ?? '',
                        $row->updated_at ?? '',
                    ]);
                }
            });

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Normalize a scalar, comma-separated, or array request input into unique trimmed strings.
     */
    protected function normalizeArrayInput(Request $request, string $key): array
    {
        $raw = $request->input($key);
        if (is_null($raw) || $raw === '') {
            return [];
        }

        $items = is_array($raw) ? $raw : explode(',', (string) $raw);

        return array_values(array_unique(array_filter(
            array_map(static fn ($v) => trim((string) $v), $items),
            static fn ($v) => $v !== ''
        )));
    }

    /**
     * Format center status value for display and export.
     */
    protected function formatCenterStatus($status, $deletedAt = null): string
    {
        if (!empty($deletedAt)) {
            return 'Deleted';
        }

        return match ((string) $status) {
            '1'     => 'Active',
            '0'     => 'Private',
            '-1'    => 'Closed',
            default => 'N/A',
        };
    }
}
