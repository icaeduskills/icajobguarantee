<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Brochure;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class SettingController extends Controller
{

    public function show()
    {
        $fieldData = Setting::all();
        $timezones = DB::table('timezone')->get();
        $settings = array();
        $brochures = Brochure::all();
        foreach ($fieldData as $key => $value) {
            $settings[$value->key] = $value->value;
        }
        return view('administrator.settings.show', compact('settings', 'brochures', 'timezones'));
    }

    public function save(Request $request)
    {
        try {
            $data = $request->except(['_token']);
            $hasCreatedAt = Schema::hasColumn('settings', 'created_at');
            $hasUpdatedAt = Schema::hasColumn('settings', 'updated_at');

            foreach ($data as $key => $value) {
                if (is_object($value) || is_array($value)) {
                    continue;
                }

                $stringValue = $value === null ? '' : (string) $value;
                $existing = DB::table('settings')->where('key', $key)->orderByDesc('id')->first();

                if ($existing) {
                    $updateData = ['key' => $key, 'value' => $stringValue];
                    if ($hasUpdatedAt) {
                        $updateData['updated_at'] = now();
                    }
                    DB::table('settings')->where('key', $key)->update($updateData);
                } else {
                    $insertData = ['key' => $key, 'value' => $stringValue];
                    if ($hasCreatedAt) {
                        $insertData['created_at'] = now();
                    }
                    if ($hasUpdatedAt) {
                        $insertData['updated_at'] = now();
                    }
                    DB::table('settings')->insert($insertData);
                }
            }

            return redirect()->back()->with('message', 'Page updated successfully!');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Test API connectivity for Claude, Gemini, or OpenAI.
     */
    public function testAiConnection(Request $request)
    {
        $validated = $request->validate([
            'provider'        => 'required|in:claude,gemini,openai',
            'api_key'         => 'nullable|string|max:500',
            'model'           => 'nullable|string|max:150',
            'organization_id' => 'nullable|string|max:150',
        ]);

        $provider = $validated['provider'];
        $apiKey = trim((string) ($validated['api_key'] ?? ''));
        if ($apiKey === '') {
            $stored = $this->getSettingValue("{$provider}_api_key");
            $apiKey = trim((string) $stored);
        }

        if ($apiKey === '') {
            return response()->json([
                'ok'      => false,
                'message' => ucfirst($provider) . ' API key is empty. Please enter a valid API key.',
            ], 422);
        }

        $orgId = trim((string) ($validated['organization_id'] ?? $this->getSettingValue('openai_organization_id')));

        try {
            if ($provider === 'claude') {
                $response = Http::withoutVerifying()->timeout(15)->withHeaders([
                    'x-api-key'         => $apiKey,
                    'anthropic-version' => '2023-06-01',
                ])->get('https://api.anthropic.com/v1/models');

                $json = $response->json() ?? [];
                if ($response->successful()) {
                    $count = count($json['data'] ?? []);
                    return response()->json([
                        'ok'      => true,
                        'message' => "Claude API connected successfully ({$count} models available).",
                    ]);
                }

                $err = $json['error']['message'] ?? ('HTTP ' . $response->status());
                return response()->json(['ok' => false, 'message' => "Claude connection failed: {$err}"], 422);
            }

            if ($provider === 'gemini') {
                $response = Http::withoutVerifying()->timeout(15)->withHeaders([
                    'x-goog-api-key' => $apiKey,
                ])->get('https://generativelanguage.googleapis.com/v1beta/models');

                $json = $response->json() ?? [];
                if ($response->successful()) {
                    $count = count($json['models'] ?? []);
                    return response()->json([
                        'ok'      => true,
                        'message' => "Google Gemini API connected successfully ({$count} models available).",
                    ]);
                }

                $err = $json['error']['message'] ?? ('HTTP ' . $response->status());
                return response()->json(['ok' => false, 'message' => "Gemini connection failed: {$err}"], 422);
            }

            // OpenAI
            $headers = ['Authorization' => 'Bearer ' . $apiKey];
            if ($orgId !== '') {
                $headers['OpenAI-Organization'] = $orgId;
            }

            $response = Http::withoutVerifying()->timeout(15)->withHeaders($headers)
                ->get('https://api.openai.com/v1/models');

            $json = $response->json() ?? [];
            if ($response->successful()) {
                $count = count($json['data'] ?? []);
                return response()->json([
                    'ok'      => true,
                    'message' => "OpenAI API connected successfully ({$count} models available).",
                ]);
            }

            $err = $json['error']['message'] ?? ('HTTP ' . $response->status());
            return response()->json(['ok' => false, 'message' => "OpenAI connection failed: {$err}"], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'ok'      => false,
                'message' => ucfirst($provider) . ' request error: ' . $e->getMessage(),
            ], 500);
        }
    }

    protected function getSettingValue(string $key, string $default = ''): string
    {
        $val = DB::table('settings')->where('key', $key)->orderByDesc('id')->value('value');
        return $val !== null ? (string) $val : $default;
    }

    public function qrcode()
    {
        // $data = QrCode::size(512)
        //     ->generate(
        //         'https://twitter.com/HarryKir',
        //     );

        QrCode::generate('Welcome to Makitweb', public_path('images/qrcode.svg'));
        return view('administrator.qrcode.qrcode');
    }

    public function generateQrcode(Request $request)
    {
        try {
            $data = $request->all();
            $validatedData = $request->validate([
                'qr_content' => 'required',
            ]);

            $qr_content = $data['qr_content'];
            $code = random_strings(6);
            if (isset($data['code'])) {
                $code = $data['code'];
                $qr_content = $qr_content . '?utm_campaign=' . $code . '&center=' . $data['center'];
            }

            QrCode::merge('/assets/images/fab.png')
                ->size(256)
                ->margin(1)
                ->generate($qr_content, public_path('images/qrcode_' . $code . '.svg'));

            $qrPath = url("public/images/qrcode_") . $code . '.svg';
            return view('administrator.qrcode.generate-qrcode', compact('qrPath'));
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }
}
