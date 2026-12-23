<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\AiChatMessage;
use App\Models\AiChatSession;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AiChatController extends Controller
{
    /**
     * Supported Generative AI providers and their selectable models.
     */
    private const AI_PROVIDERS = [
        'gemini' => [
            'name'   => 'Google Gemini',
            'badge'  => 'bg-label-primary',
            'models' => [
                'gemini-2.5-flash' => 'Gemini 2.5 Flash',
                'gemini-2.5-pro'   => 'Gemini 2.5 Pro',
                'gemini-2.0-flash' => 'Gemini 2.0 Flash',
            ],
        ],
        'claude' => [
            'name'   => 'Anthropic Claude',
            'badge'  => 'bg-label-warning',
            'models' => [
                'claude-sonnet-4-6'          => 'Claude Sonnet 4.6',
                'claude-opus-4-6'            => 'Claude Opus 4.6',
                'claude-haiku-4-5-20251001'  => 'Claude Haiku 4.5',
            ],
        ],
        'openai' => [
            'name'   => 'OpenAI',
            'badge'  => 'bg-label-success',
            'models' => [
                'gpt-4.1-mini' => 'GPT-4.1 Mini',
                'gpt-4.1'      => 'GPT-4.1',
                'gpt-4o'       => 'GPT-4o',
                'gpt-4o-mini'  => 'GPT-4o Mini',
                'o4-mini'      => 'o4 Mini',
            ],
        ],
    ];

    /**
     * Display the AI Chat workspace with conversation history and connected models.
     */
    public function index(Request $request)
    {
        $this->ensureChatTablesExist();

        $userId = (int) Auth::id();
        $providerStates = $this->getProviderStates();
        $modelGroups = $this->buildSelectableModelGroups($providerStates);
        $hasConnectedModel = collect($providerStates)->contains(fn ($p) => !empty($p['connected']));

        $sessions = AiChatSession::where('user_id', $userId)
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->limit(50)
            ->get();

        $activeSession = null;
        $requestedUuid = trim((string) $request->query('session', ''));
        if ($requestedUuid !== '') {
            $activeSession = AiChatSession::with('messages')
                ->where('user_id', $userId)
                ->where('uuid', $requestedUuid)
                ->first();
        }

        $defaultModelKey = $this->resolveDefaultModelKey($providerStates, $activeSession);

        return view('administrator.ai-chat.index', compact(
            'providerStates',
            'modelGroups',
            'hasConnectedModel',
            'sessions',
            'activeSession',
            'defaultModelKey'
        ));
    }

    /**
     * Fetch messages for a saved chat session (AJAX).
     */
    public function showSession(string $uuid)
    {
        $this->ensureChatTablesExist();

        $session = AiChatSession::with('messages')
            ->where('user_id', (int) Auth::id())
            ->where('uuid', $uuid)
            ->first();

        if (!$session) {
            return response()->json(['ok' => false, 'message' => 'Chat session not found.'], 404);
        }

        return response()->json([
            'ok'       => true,
            'session'  => $this->serializeSession($session),
            'messages' => $session->messages->map(fn ($m) => $this->serializeMessage($m))->values(),
        ]);
    }

    /**
     * Handle a multi-turn GenAI chat request with optional image uploads.
     */
    public function send(Request $request)
    {
        $this->ensureChatTablesExist();

        $validated = $request->validate([
            'session_uuid' => 'nullable|string|max:100',
            'model_key'    => 'required|string|max:180',
            'message'      => 'nullable|string|max:30000',
            'images'       => 'nullable|array|max:4',
            'images.*'     => 'image|mimes:jpeg,jpg,png,gif,webp|max:5120',
        ]);

        $messageText = trim((string) ($validated['message'] ?? ''));
        $uploadedFiles = $request->file('images', []);
        if (!is_array($uploadedFiles)) {
            $uploadedFiles = $uploadedFiles ? [$uploadedFiles] : [];
        }

        if ($messageText === '' && empty($uploadedFiles)) {
            return response()->json([
                'ok'      => false,
                'message' => 'Please enter a message or upload at least one image.',
            ], 422);
        }

        [$provider, $model] = $this->parseModelKey($validated['model_key']);
        $providerStates = $this->getProviderStates();

        if (!$provider || !isset($providerStates[$provider]) || empty($providerStates[$provider]['connected'])) {
            return response()->json([
                'ok'      => false,
                'message' => 'The selected AI model is not connected. Please configure its API key under Settings > AI Settings.',
            ], 422);
        }

        if ($model === '') {
            $model = $providerStates[$provider]['configured_model'];
        }

        $userId = (int) Auth::id();
        $session = null;
        $sessionUuid = trim((string) ($validated['session_uuid'] ?? ''));
        if ($sessionUuid !== '') {
            $session = AiChatSession::where('user_id', $userId)
                ->where('uuid', $sessionUuid)
                ->first();
        }

        $historyMessages = $session
            ? AiChatMessage::where('session_id', $session->id)->orderByDesc('id')->limit(16)->get()->reverse()->values()
            : collect();

        $savedImages = $this->storeUploadedImages($uploadedFiles);
        $promptForAi = $messageText !== '' ? $messageText : 'Please analyze the attached image(s) carefully.';

        try {
            $assistantReply = $this->dispatchAiCompletion(
                $provider,
                $model,
                $providerStates[$provider],
                $historyMessages,
                $promptForAi,
                $savedImages
            );
        } catch (\Throwable $e) {
            $this->deleteStoredImages($savedImages);
            return response()->json([
                'ok'      => false,
                'message' => ($providerStates[$provider]['name'] ?? ucfirst($provider)) . ' error: ' . $e->getMessage(),
            ], 422);
        }

        $now = now();
        if (!$session) {
            $titleSource = $messageText !== '' ? $messageText : 'Image Analysis';
            $session = AiChatSession::create([
                'uuid'            => (string) Str::uuid(),
                'user_id'         => $userId,
                'title'           => Str::limit(preg_replace('/\s+/', ' ', strip_tags($titleSource)), 65),
                'provider'        => $provider,
                'model'           => $model,
                'last_message_at' => $now,
            ]);
        } else {
            $session->update([
                'provider'        => $provider,
                'model'           => $model,
                'last_message_at' => $now,
            ]);
        }

        $userMsg = AiChatMessage::create([
            'session_id' => $session->id,
            'role'       => 'user',
            'content'    => $messageText,
            'images'     => $savedImages,
            'provider'   => $provider,
            'model'      => $model,
        ]);

        $assistantMsg = AiChatMessage::create([
            'session_id' => $session->id,
            'role'       => 'assistant',
            'content'    => $assistantReply,
            'images'     => [],
            'provider'   => $provider,
            'model'      => $model,
        ]);

        return response()->json([
            'ok'                => true,
            'session'           => $this->serializeSession($session->fresh()),
            'user_message'      => $this->serializeMessage($userMsg),
            'assistant_message' => $this->serializeMessage($assistantMsg),
        ]);
    }

    /**
     * Delete a saved chat session and its uploaded attachments.
     */
    public function deleteSession(string $uuid)
    {
        $this->ensureChatTablesExist();

        $session = AiChatSession::with('messages')
            ->where('user_id', (int) Auth::id())
            ->where('uuid', $uuid)
            ->first();

        if (!$session) {
            return response()->json(['ok' => false, 'message' => 'Chat session not found.'], 404);
        }

        foreach ($session->messages as $msg) {
            if (!empty($msg->images) && is_array($msg->images)) {
                $this->deleteStoredImages($msg->images);
            }
        }

        AiChatMessage::where('session_id', $session->id)->delete();
        $session->delete();

        return response()->json(['ok' => true]);
    }

    /**
     * Load configured API keys and default models for all supported AI providers.
     */
    protected function getProviderStates(): array
    {
        $keys = [
            'claude_api_key',
            'claude_model',
            'gemini_api_key',
            'gemini_model',
            'openai_api_key',
            'openai_model',
            'openai_organization_id',
            'ai_default_provider',
        ];

        $raw = DB::table('settings')
            ->whereIn('key', $keys)
            ->orderBy('id')
            ->pluck('value', 'key')
            ->toArray();

        $states = [];
        foreach (self::AI_PROVIDERS as $key => $meta) {
            $apiKey = trim((string) ($raw["{$key}_api_key"] ?? ''));
            $defaultModel = array_key_first($meta['models']);
            $configuredModel = trim((string) ($raw["{$key}_model"] ?? $defaultModel));
            if ($configuredModel === '') {
                $configuredModel = $defaultModel;
            }

            $states[$key] = [
                'key'              => $key,
                'name'             => $meta['name'],
                'badge'            => $meta['badge'],
                'connected'        => $apiKey !== '',
                'api_key'          => $apiKey,
                'configured_model' => $configuredModel,
                'organization_id'  => $key === 'openai' ? trim((string) ($raw['openai_organization_id'] ?? '')) : '',
                'default_provider' => ($raw['ai_default_provider'] ?? 'gemini') === $key,
                'models'           => $meta['models'],
            ];
        }

        return $states;
    }

    /**
     * Build grouped model dropdown options marking disconnected providers as disabled.
     */
    protected function buildSelectableModelGroups(array $providerStates): array
    {
        $groups = [];
        foreach ($providerStates as $provider => $state) {
            $models = $state['models'];
            if (!isset($models[$state['configured_model']]) && $state['configured_model'] !== '') {
                $models = [$state['configured_model'] => $state['configured_model']] + $models;
            }

            $items = [];
            foreach ($models as $modelId => $label) {
                $items[] = [
                    'key'       => "{$provider}::{$modelId}",
                    'provider'  => $provider,
                    'model'     => $modelId,
                    'label'     => $label,
                    'connected' => $state['connected'],
                ];
            }

            $groups[] = [
                'provider'  => $provider,
                'name'      => $state['name'],
                'connected' => $state['connected'],
                'options'   => $items,
            ];
        }

        return $groups;
    }

    /**
     * Pick initial selected model key preferring active session or connected default provider.
     */
    protected function resolveDefaultModelKey(array $providerStates, ?AiChatSession $activeSession): string
    {
        if ($activeSession && !empty($activeSession->provider) && !empty($providerStates[$activeSession->provider]['connected'])) {
            $model = $activeSession->model ?: $providerStates[$activeSession->provider]['configured_model'];
            return "{$activeSession->provider}::{$model}";
        }

        foreach ($providerStates as $provider => $state) {
            if ($state['connected'] && $state['default_provider']) {
                return "{$provider}::{$state['configured_model']}";
            }
        }

        foreach ($providerStates as $provider => $state) {
            if ($state['connected']) {
                return "{$provider}::{$state['configured_model']}";
            }
        }

        return '';
    }

    protected function parseModelKey(string $modelKey): array
    {
        if (!str_contains($modelKey, '::')) {
            return [null, ''];
        }
        [$provider, $model] = explode('::', $modelKey, 2);
        return [strtolower(trim($provider)), trim($model)];
    }

    protected function dispatchAiCompletion(
        string $provider,
        string $model,
        array $providerState,
        $historyMessages,
        string $promptText,
        array $newImages
    ): string {
        $systemPrompt = 'You are a helpful, clear, and accurate AI assistant inside an admin dashboard. Give practical, well-structured responses using concise formatting.';

        return match ($provider) {
            'claude' => $this->callClaudeChat($providerState['api_key'], $model, $systemPrompt, $historyMessages, $promptText, $newImages),
            'gemini' => $this->callGeminiChat($providerState['api_key'], $model, $systemPrompt, $historyMessages, $promptText, $newImages),
            'openai' => $this->callOpenAiChat($providerState['api_key'], $providerState['organization_id'], $model, $systemPrompt, $historyMessages, $promptText, $newImages),
            default  => throw new \RuntimeException('Unsupported AI provider selected.'),
        };
    }

    protected function callClaudeChat(string $apiKey, string $model, string $systemPrompt, $historyMessages, string $promptText, array $newImages): string
    {
        $messages = [];

        foreach ($historyMessages as $hist) {
            $parts = [];
            if ($hist->role === 'user' && is_array($hist->images)) {
                foreach ($hist->images as $img) {
                    $b64 = $this->encodeStoredImageBase64($img['path'] ?? '');
                    if ($b64 !== null) {
                        $parts[] = [
                            'type'   => 'image',
                            'source' => [
                                'type'       => 'base64',
                                'media_type' => $img['mime'] ?? 'image/jpeg',
                                'data'       => $b64,
                            ],
                        ];
                    }
                }
            }
            $text = trim((string) $hist->content);
            if ($text !== '' || empty($parts)) {
                $parts[] = ['type' => 'text', 'text' => $text !== '' ? $text : 'Image attachment'];
            }
            $messages[] = [
                'role'    => $hist->role === 'assistant' ? 'assistant' : 'user',
                'content' => count($parts) === 1 && $parts[0]['type'] === 'text' ? $parts[0]['text'] : $parts,
            ];
        }

        $currentParts = [];
        foreach ($newImages as $img) {
            $b64 = $this->encodeStoredImageBase64($img['path'] ?? '');
            if ($b64 !== null) {
                $currentParts[] = [
                    'type'   => 'image',
                    'source' => [
                        'type'       => 'base64',
                        'media_type' => $img['mime'] ?? 'image/jpeg',
                        'data'       => $b64,
                    ],
                ];
            }
        }
        $currentParts[] = ['type' => 'text', 'text' => $promptText];
        $messages[] = [
            'role'    => 'user',
            'content' => count($currentParts) === 1 ? $promptText : $currentParts,
        ];

        $res = Http::withoutVerifying()->timeout(45)->withHeaders([
            'x-api-key'         => $apiKey,
            'anthropic-version' => '2023-06-01',
            'content-type'      => 'application/json',
        ])->post('https://api.anthropic.com/v1/messages', [
            'model'      => $model,
            'max_tokens' => 4096,
            'system'     => $systemPrompt,
            'messages'   => $messages,
        ]);

        $json = $res->json() ?? [];
        if (!$res->successful()) {
            throw new \RuntimeException($json['error']['message'] ?? ('HTTP ' . $res->status()));
        }

        return trim((string) ($json['content'][0]['text'] ?? 'No response returned.'));
    }

    protected function callGeminiChat(string $apiKey, string $model, string $systemPrompt, $historyMessages, string $promptText, array $newImages): string
    {
        $contents = [];

        foreach ($historyMessages as $hist) {
            $parts = [];
            if ($hist->role === 'user' && is_array($hist->images)) {
                foreach ($hist->images as $img) {
                    $b64 = $this->encodeStoredImageBase64($img['path'] ?? '');
                    if ($b64 !== null) {
                        $parts[] = [
                            'inline_data' => [
                                'mime_type' => $img['mime'] ?? 'image/jpeg',
                                'data'      => $b64,
                            ],
                        ];
                    }
                }
            }
            $text = trim((string) $hist->content);
            if ($text !== '' || empty($parts)) {
                $parts[] = ['text' => $text !== '' ? $text : 'Image attachment'];
            }
            $contents[] = [
                'role'  => $hist->role === 'assistant' ? 'model' : 'user',
                'parts' => $parts,
            ];
        }

        $currentParts = [];
        foreach ($newImages as $img) {
            $b64 = $this->encodeStoredImageBase64($img['path'] ?? '');
            if ($b64 !== null) {
                $currentParts[] = [
                    'inline_data' => [
                        'mime_type' => $img['mime'] ?? 'image/jpeg',
                        'data'      => $b64,
                    ],
                ];
            }
        }
        $currentParts[] = ['text' => $promptText];
        $contents[] = [
            'role'  => 'user',
            'parts' => $currentParts,
        ];

        $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . rawurlencode($model) . ':generateContent';
        $res = Http::withoutVerifying()->timeout(45)->withHeaders([
            'x-goog-api-key' => $apiKey,
            'content-type'   => 'application/json',
        ])->post($url, [
            'systemInstruction' => [
                'parts' => [['text' => $systemPrompt]],
            ],
            'contents' => $contents,
        ]);

        $json = $res->json() ?? [];
        if (!$res->successful()) {
            throw new \RuntimeException($json['error']['message'] ?? ('HTTP ' . $res->status()));
        }

        return trim((string) ($json['candidates'][0]['content']['parts'][0]['text'] ?? 'No response returned.'));
    }

    protected function callOpenAiChat(string $apiKey, string $orgId, string $model, string $systemPrompt, $historyMessages, string $promptText, array $newImages): string
    {
        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
        ];

        foreach ($historyMessages as $hist) {
            $role = $hist->role === 'assistant' ? 'assistant' : 'user';
            $text = trim((string) $hist->content);
            if ($role === 'user' && !empty($hist->images) && is_array($hist->images)) {
                $parts = [['type' => 'text', 'text' => $text !== '' ? $text : 'Attached image(s)']];
                foreach ($hist->images as $img) {
                    $b64 = $this->encodeStoredImageBase64($img['path'] ?? '');
                    if ($b64 !== null) {
                        $mime = $img['mime'] ?? 'image/jpeg';
                        $parts[] = [
                            'type'      => 'image_url',
                            'image_url' => ['url' => "data:{$mime};base64,{$b64}"],
                        ];
                    }
                }
                $messages[] = ['role' => 'user', 'content' => $parts];
            } else {
                $messages[] = ['role' => $role, 'content' => $text];
            }
        }

        if (!empty($newImages)) {
            $parts = [['type' => 'text', 'text' => $promptText]];
            foreach ($newImages as $img) {
                $b64 = $this->encodeStoredImageBase64($img['path'] ?? '');
                if ($b64 !== null) {
                    $mime = $img['mime'] ?? 'image/jpeg';
                    $parts[] = [
                        'type'      => 'image_url',
                        'image_url' => ['url' => "data:{$mime};base64,{$b64}"],
                    ];
                }
            }
            $messages[] = ['role' => 'user', 'content' => $parts];
        } else {
            $messages[] = ['role' => 'user', 'content' => $promptText];
        }

        $headers = ['Authorization' => 'Bearer ' . $apiKey];
        if ($orgId !== '') {
            $headers['OpenAI-Organization'] = $orgId;
        }

        $res = Http::withoutVerifying()->timeout(45)->withHeaders($headers)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model'                 => $model,
                'max_completion_tokens' => 4096,
                'messages'              => $messages,
            ]);

        $json = $res->json() ?? [];
        if (!$res->successful()) {
            throw new \RuntimeException($json['error']['message'] ?? ('HTTP ' . $res->status()));
        }

        return trim((string) ($json['choices'][0]['message']['content'] ?? 'No response returned.'));
    }

    protected function storeUploadedImages(array $files): array
    {
        $stored = [];
        if (empty($files)) {
            return $stored;
        }

        $subDir = 'upload/ai-chat/' . date('Y-m-d');
        $targetDir = public_path($subDir);
        if (!File::exists($targetDir)) {
            File::makeDirectory($targetDir, 0775, true);
        }

        foreach ($files as $file) {
            if (!$file || !$file->isValid()) {
                continue;
            }
            $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'png');
            $mime = $file->getMimeType() ?: 'image/png';
            $origName = $file->getClientOriginalName();
            $fileName = Str::uuid() . '.' . $ext;
            $file->move($targetDir, $fileName);

            $relPath = $subDir . '/' . $fileName;
            $stored[] = [
                'path' => $relPath,
                'url'  => url($relPath),
                'mime' => $mime,
                'name' => $origName,
            ];
        }

        return $stored;
    }

    protected function deleteStoredImages(array $images): void
    {
        foreach ($images as $img) {
            $rel = $img['path'] ?? '';
            if ($rel !== '') {
                $full = public_path($rel);
                if (File::exists($full)) {
                    @unlink($full);
                }
            }
        }
    }

    protected function encodeStoredImageBase64(string $relativePath): ?string
    {
        if ($relativePath === '') {
            return null;
        }
        $full = public_path($relativePath);
        if (!File::exists($full)) {
            return null;
        }
        $raw = @file_get_contents($full);
        return $raw !== false ? base64_encode($raw) : null;
    }

    protected function serializeSession(AiChatSession $session): array
    {
        $providerMeta = self::AI_PROVIDERS[$session->provider] ?? null;
        return [
            'uuid'            => $session->uuid,
            'title'           => $session->title,
            'provider'        => $session->provider,
            'provider_name'   => $providerMeta['name'] ?? ucfirst((string) $session->provider),
            'model'           => $session->model,
            'last_message_at' => $session->last_message_at ? $session->last_message_at->diffForHumans() : 'Just now',
        ];
    }

    protected function serializeMessage(AiChatMessage $message): array
    {
        $images = collect($message->images ?? [])->map(function ($img) {
            $path = $img['path'] ?? '';
            return [
                'url'  => $path !== '' ? url($path) : ($img['url'] ?? ''),
                'name' => $img['name'] ?? 'image',
            ];
        })->values()->all();

        $providerMeta = self::AI_PROVIDERS[$message->provider] ?? null;

        return [
            'id'            => $message->id,
            'role'          => $message->role,
            'content'       => $message->content ?? '',
            'images'        => $images,
            'provider'      => $message->provider,
            'provider_name' => $providerMeta['name'] ?? ucfirst((string) $message->provider),
            'model'         => $message->model,
            'time'          => $message->created_at ? $message->created_at->format('h:i A') : '',
        ];
    }

    protected function ensureChatTablesExist(): void
    {
        if (!Schema::hasTable('ai_chat_sessions')) {
            Schema::create('ai_chat_sessions', function (Blueprint $table) {
                $table->id();
                $table->uuid('uuid')->unique();
                $table->unsignedBigInteger('user_id')->index();
                $table->string('title', 255)->default('New Chat');
                $table->string('provider', 50)->nullable();
                $table->string('model', 120)->nullable();
                $table->timestamp('last_message_at')->nullable()->index();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('ai_chat_messages')) {
            Schema::create('ai_chat_messages', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('session_id')->index();
                $table->string('role', 20);
                $table->longText('content')->nullable();
                $table->text('images')->nullable();
                $table->string('provider', 50)->nullable();
                $table->string('model', 120)->nullable();
                $table->timestamps();
            });
        }
    }
}
