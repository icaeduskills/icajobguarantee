<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiWebSearchService
{
    /**
     * Gather live web articles (from pasted public URLs and Google News RSS) for query grounding.
     *
     * @return array{context: string, sources: array<int, array<string, string>>}
     */
    public function gatherLiveWebContext(string $userQuery, string $newsTopicOverride = '', bool $alwaysFetchNews = false): array
    {
        $sources = [];
        $sections = [];

        // 1. Extract & read any public URLs explicitly included in the prompt
        $urls = $this->extractUrls($userQuery);
        if (!empty($urls)) {
            $urlSnippets = [];
            foreach (array_slice($urls, 0, 3) as $url) {
                $snapshot = $this->fetchPublicPageSnapshot($url);
                if ($snapshot) {
                    $sources[] = [
                        'title'        => $snapshot['title'] ?: ($this->hostLabel($url) ?: 'Web Page'),
                        'url'          => $url,
                        'published_at' => $snapshot['published_at'],
                    ];
                    $urlSnippets[] = "Source URL: {$url}\nTitle: {$snapshot['title']}\nPublished: " . ($snapshot['published_at'] ?: 'Unknown') . "\nExcerpt: {$snapshot['excerpt']}";
                }
            }
            if (!empty($urlSnippets)) {
                $sections[] = "FETCHED WEBPAGE CONTENT:\n" . implode("\n---\n", $urlSnippets);
            }
        }

        // 2. Fetch live global news via Google News RSS when relevant or requested
        $searchQuery = trim($newsTopicOverride !== '' ? $newsTopicOverride : $this->buildNewsSearchQuery($userQuery));
        if ($searchQuery !== '' && ($alwaysFetchNews || $this->looksLikeCurrentOrNewsQuery($userQuery))) {
            $articles = $this->fetchGoogleNewsRss($searchQuery, 6);
            if (!empty($articles)) {
                $newsLines = [];
                foreach ($articles as $idx => $art) {
                    $sources[] = [
                        'title'        => $art['title'],
                        'url'          => $art['url'],
                        'source'       => $art['source'],
                        'published_at' => $art['published_at'],
                    ];
                    $srcLabel = $art['source'] !== '' ? " ({$art['source']})" : '';
                    $pubLabel = $art['published_at'] !== '' ? " | Published: {$art['published_at']}" : '';
                    $newsLines[] = ($idx + 1) . ". {$art['title']}{$srcLabel}{$pubLabel}\n   Link: {$art['url']}";
                }
                $sections[] = "LIVE GLOBAL NEWS FEED RESULTS:\n" . implode("\n", $newsLines);
            }
        }

        return [
            'context' => implode("\n\n", $sections),
            'sources' => $this->dedupeSources($sources),
        ];
    }

    /**
     * Fetch live global news headlines from Google News RSS safely.
     *
     * @return array<int, array{title: string, url: string, source: string, published_at: string}>
     */
    public function fetchGoogleNewsRss(string $query, int $limit = 6): array
    {
        $cleanQuery = trim(preg_replace('/\s+/', ' ', strip_tags($query)));
        if ($cleanQuery === '') {
            return [];
        }

        try {
            $res = Http::withoutVerifying()->timeout(8)->get('https://news.google.com/rss/search', [
                'q'    => Str::limit($cleanQuery, 140, ''),
                'hl'   => 'en',
                'gl'   => 'US',
                'ceid' => 'US:en',
            ]);

            if (!$res->successful()) {
                return [];
            }

            $body = (string) $res->body();
            if ($body === '') {
                return [];
            }

            $prev = libxml_use_internal_errors(true);
            $xml = @simplexml_load_string($body, 'SimpleXMLElement', LIBXML_NOCDATA);
            libxml_clear_errors();
            libxml_use_internal_errors($prev);

            if (!$xml || !isset($xml->channel->item)) {
                return [];
            }

            $items = [];
            foreach ($xml->channel->item as $item) {
                $title = trim((string) ($item->title ?? ''));
                $link = trim((string) ($item->link ?? ''));
                $pubDate = trim((string) ($item->pubDate ?? ''));
                $sourceName = trim((string) ($item->source ?? ''));

                if ($title === '' || !$this->isSafePublicHttpUrl($link)) {
                    continue;
                }

                $items[] = [
                    'title'        => $title,
                    'url'          => $link,
                    'source'       => $sourceName,
                    'published_at' => $pubDate,
                ];

                if (count($items) >= $limit) {
                    break;
                }
            }

            return $items;
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Call Anthropic Claude Messages API with optional native web search tool and automatic fallback.
     *
     * @return array{text: string, sources: array<int, array<string, string>>}
     */
    public function callClaude(string $apiKey, string $model, string $systemPrompt, array $messages, bool $enableWebSearch = true, int $maxTokens = 4096): array
    {
        $payload = [
            'model'      => $model,
            'max_tokens' => $maxTokens,
            'messages'   => $messages,
        ];
        if (trim($systemPrompt) !== '') {
            $payload['system'] = $systemPrompt;
        }

        if ($enableWebSearch) {
            $withToolPayload = $payload;
            $withToolPayload['tools'] = [[
                'type'     => 'web_search_20250305',
                'name'     => 'web_search',
                'max_uses' => 5,
            ]];

            $res = Http::withoutVerifying()->timeout(50)->withHeaders([
                'x-api-key'         => $apiKey,
                'anthropic-version' => '2023-06-01',
                'content-type'      => 'application/json',
            ])->post('https://api.anthropic.com/v1/messages', $withToolPayload);

            if ($res->successful()) {
                return $this->parseClaudeResponse($res->json() ?? []);
            }

            // Retry without native web_search tool if account/org tier disables or rejects the tool
            $errMsg = strtolower((string) ($res->json()['error']['message'] ?? ''));
            if (!in_array($res->status(), [400, 403, 404, 422], true) && !str_contains($errMsg, 'tool') && !str_contains($errMsg, 'web_search')) {
                throw new \RuntimeException($res->json()['error']['message'] ?? ('HTTP ' . $res->status()));
            }
        }

        $res = Http::withoutVerifying()->timeout(45)->withHeaders([
            'x-api-key'         => $apiKey,
            'anthropic-version' => '2023-06-01',
            'content-type'      => 'application/json',
        ])->post('https://api.anthropic.com/v1/messages', $payload);

        $json = $res->json() ?? [];
        if (!$res->successful()) {
            throw new \RuntimeException($json['error']['message'] ?? ('HTTP ' . $res->status()));
        }

        return $this->parseClaudeResponse($json);
    }

    /**
     * Call Google Gemini generateContent API with optional Google Search grounding and automatic fallback.
     *
     * @return array{text: string, sources: array<int, array<string, string>>}
     */
    public function callGemini(
        string $apiKey,
        string $model,
        string $systemPrompt,
        array $contents,
        bool $enableWebSearch = true,
        ?string $responseMimeType = null,
        int $maxTokens = 8192
    ): array {
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . rawurlencode($model) . ':generateContent';
        $basePayload = [
            'contents' => $contents,
        ];
        if ($maxTokens > 0) {
            $basePayload['generationConfig'] = ['maxOutputTokens' => $maxTokens];
        }
        if (trim($systemPrompt) !== '') {
            $basePayload['systemInstruction'] = [
                'parts' => [['text' => $systemPrompt]],
            ];
        }

        if ($enableWebSearch) {
            $searchPayload = $basePayload;
            $searchPayload['tools'] = [
                ['google_search' => new \stdClass()],
            ];

            $res = Http::withoutVerifying()->timeout(50)->withHeaders([
                'x-goog-api-key' => $apiKey,
                'content-type'   => 'application/json',
            ])->post($url, $searchPayload);

            if ($res->successful()) {
                return $this->parseGeminiResponse($res->json() ?? []);
            }

            // Fallback to plain generateContent if search tool isn't supported for this model
            if (!in_array($res->status(), [400, 403, 404], true)) {
                throw new \RuntimeException($res->json()['error']['message'] ?? ('HTTP ' . $res->status()));
            }
        }

        if ($responseMimeType !== null && $responseMimeType !== '') {
            $basePayload['generationConfig'] = array_merge($basePayload['generationConfig'] ?? [], [
                'responseMimeType' => $responseMimeType,
            ]);
        }

        $res = Http::withoutVerifying()->timeout(45)->withHeaders([
            'x-goog-api-key' => $apiKey,
            'content-type'   => 'application/json',
        ])->post($url, $basePayload);

        $json = $res->json() ?? [];
        if (!$res->successful()) {
            throw new \RuntimeException($json['error']['message'] ?? ('HTTP ' . $res->status()));
        }

        return $this->parseGeminiResponse($json);
    }

    /**
     * Call OpenAI Responses API with native web_search_preview when enabled, falling back cleanly to Chat Completions.
     *
     * @param array<int, array<string, mixed>> $chatMessages
     * @return array{text: string, sources: array<int, array<string, string>>}
     */
    public function callOpenAi(
        string $apiKey,
        string $orgId,
        string $model,
        string $systemPrompt,
        array $chatMessages,
        bool $enableWebSearch = true,
        int $maxTokens = 4096
    ): array {
        $headers = ['Authorization' => 'Bearer ' . $apiKey];
        if ($orgId !== '') {
            $headers['OpenAI-Organization'] = $orgId;
        }

        if ($enableWebSearch) {
            $responsesInput = $this->convertChatMessagesToResponsesInput($chatMessages);
            $responsesPayload = [
                'model'             => $model,
                'input'             => $responsesInput,
                'tools'             => [['type' => 'web_search_preview']],
                'max_output_tokens' => $maxTokens,
            ];
            if (trim($systemPrompt) !== '') {
                $responsesPayload['instructions'] = $systemPrompt;
            }

            $res = Http::withoutVerifying()->timeout(50)->withHeaders($headers)
                ->post('https://api.openai.com/v1/responses', $responsesPayload);

            if ($res->successful()) {
                return $this->parseOpenAiResponsesPayload($res->json() ?? []);
            }

            // Fallback to Chat Completions if Responses / web_search_preview isn't enabled for model/tier
            if (!in_array($res->status(), [400, 403, 404, 422], true)) {
                throw new \RuntimeException($res->json()['error']['message'] ?? ('HTTP ' . $res->status()));
            }
        }

        $messages = [];
        if (trim($systemPrompt) !== '') {
            $messages[] = ['role' => 'system', 'content' => $systemPrompt];
        }
        foreach ($chatMessages as $msg) {
            $messages[] = $msg;
        }

        $res = Http::withoutVerifying()->timeout(45)->withHeaders($headers)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model'                 => $model,
                'max_completion_tokens' => $maxTokens,
                'messages'              => $messages,
            ]);

        $json = $res->json() ?? [];
        if (!$res->successful()) {
            throw new \RuntimeException($json['error']['message'] ?? ('HTTP ' . $res->status()));
        }

        return [
            'text'    => trim((string) ($json['choices'][0]['message']['content'] ?? '')),
            'sources' => [],
        ];
    }

    /**
     * Merge native AI citations with any pre-fetched web/news sources without duplicates.
     *
     * @param array<int, array<string, string>> $primary
     * @param array<int, array<string, string>> $secondary
     * @return array<int, array<string, string>>
     */
    public function dedupeSources(array $primary, array $secondary = []): array
    {
        $seen = [];
        $merged = [];
        foreach (array_merge($primary, $secondary) as $src) {
            $url = trim((string) ($src['url'] ?? ''));
            if (!$this->isSafePublicHttpUrl($url) || isset($seen[$url])) {
                continue;
            }
            $seen[$url] = true;
            $merged[] = [
                'title'        => trim((string) ($src['title'] ?? '')) ?: ($this->hostLabel($url) ?: 'Source'),
                'url'          => $url,
                'source'       => trim((string) ($src['source'] ?? '')),
                'published_at' => trim((string) ($src['published_at'] ?? '')),
            ];
        }

        return array_slice($merged, 0, 10);
    }

    protected function parseClaudeResponse(array $json): array
    {
        $textParts = [];
        $sources = [];

        foreach ($json['content'] ?? [] as $block) {
            $type = $block['type'] ?? '';
            if (($type === 'text' || $type === '') && !empty($block['text'])) {
                $textParts[] = $block['text'];
                foreach ($block['citations'] ?? [] as $cit) {
                    if (!empty($cit['url'])) {
                        $sources[] = [
                            'title' => (string) ($cit['title'] ?? ''),
                            'url'   => (string) $cit['url'],
                        ];
                    }
                }
            } elseif ($type === 'web_search_tool_result' && is_array($block['content'] ?? null)) {
                foreach ($block['content'] as $resItem) {
                    if (!empty($resItem['url'])) {
                        $sources[] = [
                            'title' => (string) ($resItem['title'] ?? ''),
                            'url'   => (string) $resItem['url'],
                        ];
                    }
                }
            }
        }

        return [
            'text'    => trim(implode("\n\n", $textParts)),
            'sources' => $this->dedupeSources($sources),
        ];
    }

    protected function parseGeminiResponse(array $json): array
    {
        $candidate = $json['candidates'][0] ?? [];
        $parts = $candidate['content']['parts'] ?? [];
        $textParts = [];
        foreach ($parts as $part) {
            if (!empty($part['text'])) {
                $textParts[] = $part['text'];
            }
        }

        $sources = [];
        $chunks = $candidate['groundingMetadata']['groundingChunks'] ?? [];
        foreach ($chunks as $chunk) {
            if (!empty($chunk['web']['uri'])) {
                $sources[] = [
                    'title' => (string) ($chunk['web']['title'] ?? ''),
                    'url'   => (string) $chunk['web']['uri'],
                ];
            }
        }

        return [
            'text'    => trim(implode("\n", $textParts)),
            'sources' => $this->dedupeSources($sources),
        ];
    }

    protected function parseOpenAiResponsesPayload(array $json): array
    {
        $textParts = [];
        $sources = [];

        foreach ($json['output'] ?? [] as $item) {
            if (($item['type'] ?? '') === 'message') {
                foreach ($item['content'] ?? [] as $contentPart) {
                    if (($contentPart['type'] ?? '') === 'output_text') {
                        if (!empty($contentPart['text'])) {
                            $textParts[] = $contentPart['text'];
                        }
                        foreach ($contentPart['annotations'] ?? [] as $ann) {
                            if (($ann['type'] ?? '') === 'url_citation' && !empty($ann['url'])) {
                                $sources[] = [
                                    'title' => (string) ($ann['title'] ?? ''),
                                    'url'   => (string) $ann['url'],
                                ];
                            }
                        }
                    }
                }
            }
        }

        $text = trim(implode("\n\n", $textParts));
        if ($text === '' && !empty($json['output_text'])) {
            $text = trim((string) $json['output_text']);
        }

        return [
            'text'    => $text,
            'sources' => $this->dedupeSources($sources),
        ];
    }

    protected function convertChatMessagesToResponsesInput(array $chatMessages): array
    {
        $input = [];
        foreach ($chatMessages as $msg) {
            $role = ($msg['role'] ?? 'user') === 'assistant' ? 'assistant' : 'user';
            $rawContent = $msg['content'] ?? '';

            if (is_string($rawContent)) {
                $input[] = [
                    'role'    => $role,
                    'content' => [[
                        'type' => $role === 'assistant' ? 'output_text' : 'input_text',
                        'text' => $rawContent,
                    ]],
                ];
                continue;
            }

            if (is_array($rawContent)) {
                $parts = [];
                foreach ($rawContent as $item) {
                    $type = $item['type'] ?? '';
                    if ($type === 'text') {
                        $parts[] = [
                            'type' => $role === 'assistant' ? 'output_text' : 'input_text',
                            'text' => (string) ($item['text'] ?? ''),
                        ];
                    } elseif ($type === 'image_url' && !empty($item['image_url']['url'])) {
                        $parts[] = [
                            'type'      => 'input_image',
                            'image_url' => (string) $item['image_url']['url'],
                        ];
                    }
                }
                if (!empty($parts)) {
                    $input[] = ['role' => $role, 'content' => $parts];
                }
            }
        }

        return $input;
    }

    protected function looksLikeCurrentOrNewsQuery(string $text): bool
    {
        return (bool) preg_match(
            '/\b(news|latest|today|recent|current|trending|headline|global|world|update|updates|2025|2026|now|this week|yesterday|happening|competitor)\b/i',
            $text
        );
    }

    protected function buildNewsSearchQuery(string $text): string
    {
        $withoutUrls = preg_replace('#https?://[^\s<>"\')]+#i', ' ', $text);
        $cleaned = preg_replace('/\b(please|can you|tell me|search|find|analyze|analyse|summarize|summarise|what is|what are|give me|about|the|latest|global|news)\b/i', ' ', (string) $withoutUrls);
        $cleaned = trim(preg_replace('/\s+/', ' ', (string) $cleaned));
        return $cleaned !== '' ? Str::limit($cleaned, 100, '') : 'world breaking news';
    }

    protected function extractUrls(string $text): array
    {
        if (!preg_match_all('#https?://[^\s<>"\')]+#i', $text, $matches)) {
            return [];
        }
        return array_values(array_filter(array_unique($matches[0]), fn ($u) => $this->isSafePublicHttpUrl($u)));
    }

    protected function fetchPublicPageSnapshot(string $url): ?array
    {
        if (!$this->isSafePublicHttpUrl($url)) {
            return null;
        }

        try {
            $res = Http::withoutVerifying()->timeout(8)->get($url);
            if (!$res->successful()) {
                return null;
            }
            $html = (string) $res->body();
            $title = '';
            if (preg_match('/<title[^>]*>(.*?)<\/title>/is', $html, $m)) {
                $title = trim(html_entity_decode(strip_tags($m[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            }
            $publishedAt = '';
            if (preg_match('/<meta[^>]+(?:property|name)=["\'](?:article:published_time|og:updated_time|publishdate|date)["\'][^>]+content=["\'](.*?)["\']/is', $html, $m)) {
                $publishedAt = trim(html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            }
            $cleaned = preg_replace('/<(script|style|noscript|svg)[^>]*>.*?<\/\1>/is', ' ', $html);
            $plain = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $cleaned), ENT_QUOTES | ENT_HTML5, 'UTF-8')));

            return [
                'title'        => $title,
                'published_at' => $publishedAt,
                'excerpt'      => Str::limit($plain, 2500, ''),
            ];
        } catch (\Throwable $e) {
            return null;
        }
    }

    protected function isSafePublicHttpUrl(string $url): bool
    {
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        if (!in_array($scheme, ['http', 'https'], true) || $host === '') {
            return false;
        }
        if (in_array($host, ['localhost', '127.0.0.1', '::1', '0.0.0.0'], true)) {
            return false;
        }
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            return filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false;
        }
        return true;
    }

    protected function hostLabel(string $url): string
    {
        return (string) preg_replace('/^www\./i', '', (string) parse_url($url, PHP_URL_HOST));
    }
}
