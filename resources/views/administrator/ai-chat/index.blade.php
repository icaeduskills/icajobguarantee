@extends('administrator.layouts.admin')

@section('title', 'Chat with AI')

@section('style')
<style>
    .ai-chat-shell {
        display: flex;
        height: calc(100vh - 150px);
        min-height: 620px;
        background: #fff;
        border: 1px solid #e7eaf0;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 18px rgba(34, 48, 62, 0.06);
    }
    .ai-history-sidebar {
        width: 280px;
        flex-shrink: 0;
        background: #f8f9fc;
        border-right: 1px solid #e7eaf0;
        display: flex;
        flex-direction: column;
    }
    .ai-history-header {
        padding: 1rem;
        border-bottom: 1px solid #e7eaf0;
    }
    .ai-history-list {
        flex: 1;
        overflow-y: auto;
        padding: 0.75rem;
    }
    .ai-history-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        padding: 0.65rem 0.75rem;
        border-radius: 8px;
        cursor: pointer;
        margin-bottom: 0.35rem;
        border: 1px solid transparent;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }
    .ai-history-item:hover {
        background: #eef1f8;
    }
    .ai-history-item.active {
        background: #e7e7ff;
        border-color: #c5c6ff;
    }
    .ai-history-meta {
        min-width: 0;
        flex: 1;
    }
    .ai-history-title {
        font-size: 0.875rem;
        font-weight: 600;
        color: #2f3349;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .ai-history-sub {
        font-size: 0.73rem;
        color: #697a8d;
    }
    .ai-history-delete {
        opacity: 0.5;
        border: none;
        background: transparent;
        color: #ff3e1d;
        padding: 2px 5px;
        border-radius: 4px;
    }
    .ai-history-item:hover .ai-history-delete {
        opacity: 1;
    }
    .ai-main-pane {
        flex: 1;
        display: flex;
        flex-direction: column;
        min-width: 0;
        background: #ffffff;
    }
    .ai-topbar {
        padding: 0.85rem 1.25rem;
        border-bottom: 1px solid #e7eaf0;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        background: #fff;
    }
    .ai-messages-area {
        flex: 1;
        overflow-y: auto;
        padding: 1.5rem;
        background: #fbfbfd;
    }
    .ai-welcome-box {
        max-width: 680px;
        margin: 2.5rem auto;
        text-align: center;
    }
    .ai-starter-chip {
        border: 1px solid #d9dee3;
        background: #fff;
        border-radius: 10px;
        padding: 0.7rem 0.9rem;
        text-align: left;
        font-size: 0.84rem;
        color: #435971;
        transition: all 0.15s ease;
        cursor: pointer;
    }
    .ai-starter-chip:hover {
        border-color: #696cff;
        background: #f5f5ff;
        color: #696cff;
    }
    .ai-msg-row {
        display: flex;
        gap: 0.75rem;
        margin-bottom: 1.25rem;
        max-width: 920px;
        margin-left: auto;
        margin-right: auto;
    }
    .ai-msg-row.user {
        justify-content: flex-end;
    }
    .ai-msg-avatar {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1.15rem;
    }
    .ai-msg-bubble {
        padding: 0.85rem 1.05rem;
        border-radius: 14px;
        max-width: 82%;
        font-size: 0.92rem;
        line-height: 1.55;
        word-break: break-word;
    }
    .ai-msg-row.user .ai-msg-bubble {
        background: #696cff;
        color: #fff;
        border-bottom-right-radius: 4px;
    }
    .ai-msg-row.assistant .ai-msg-bubble {
        background: #fff;
        color: #2f3349;
        border: 1px solid #e7eaf0;
        border-bottom-left-radius: 4px;
        box-shadow: 0 2px 6px rgba(34, 48, 62, 0.04);
    }
    .ai-msg-images {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 0.5rem;
    }
    .ai-msg-images img {
        max-width: 180px;
        max-height: 160px;
        border-radius: 8px;
        object-fit: cover;
        border: 1px solid rgba(255, 255, 255, 0.35);
    }
    .ai-msg-bubble pre {
        background: #1e2433;
        color: #eef2ff;
        padding: 0.75rem 0.9rem;
        border-radius: 8px;
        overflow-x: auto;
        font-size: 0.82rem;
        margin: 0.5rem 0;
    }
    .ai-msg-bubble code {
        background: rgba(105, 108, 255, 0.12);
        padding: 0.1rem 0.35rem;
        border-radius: 4px;
        font-size: 0.85em;
    }
    .ai-msg-bubble pre code {
        background: transparent;
        padding: 0;
        color: inherit;
    }
    .ai-composer-wrap {
        padding: 0.9rem 1.25rem 1.1rem;
        border-top: 1px solid #e7eaf0;
        background: #fff;
    }
    .ai-composer-box {
        max-width: 920px;
        margin: 0 auto;
        border: 1px solid #d9dee3;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 2px 10px rgba(34, 48, 62, 0.05);
        transition: border-color 0.15s ease;
    }
    .ai-composer-box:focus-within {
        border-color: #696cff;
        box-shadow: 0 0 0 3px rgba(105, 108, 255, 0.12);
    }
    .ai-editor-toolbar {
        padding: 0.45rem 0.75rem;
        border-bottom: 1px solid #f0f2f6;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.35rem;
        background: #fafbfd;
        border-radius: 14px 14px 0 0;
    }
    .ai-editor-btn {
        border: 1px solid transparent;
        background: transparent;
        color: #566a7f;
        border-radius: 6px;
        padding: 0.2rem 0.45rem;
        font-size: 0.82rem;
        cursor: pointer;
    }
    .ai-editor-btn:hover {
        background: #eceef6;
        color: #2f3349;
    }
    .ai-image-preview-strip {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        padding: 0.55rem 0.85rem 0;
    }
    .ai-preview-thumb {
        position: relative;
        width: 68px;
        height: 68px;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #d9dee3;
    }
    .ai-preview-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .ai-preview-remove {
        position: absolute;
        top: 2px;
        right: 2px;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: rgba(0, 0, 0, 0.7);
        color: #fff;
        border: none;
        font-size: 12px;
        line-height: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .ai-prompt-textarea {
        border: none !important;
        box-shadow: none !important;
        resize: none;
        min-height: 64px;
        max-height: 220px;
        padding: 0.65rem 0.9rem;
        font-size: 0.95rem;
    }
    .ai-composer-footer {
        padding: 0.55rem 0.85rem;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.6rem;
        border-top: 1px solid #f0f2f6;
        border-radius: 0 0 14px 14px;
    }
    .ai-msg-sources {
        margin-top: 0.7rem;
        padding-top: 0.55rem;
        border-top: 1px dashed #e2e6ee;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.38rem;
    }
    .ai-sources-label {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #697a8d;
        margin-right: 0.25rem;
    }
    .ai-source-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        max-width: 280px;
        padding: 0.2rem 0.55rem;
        border-radius: 999px;
        background: #ffffff;
        border: 1px solid #d9dee3;
        color: #4b5563;
        font-size: 0.74rem;
        text-decoration: none;
        transition: all 0.15s ease;
    }
    .ai-source-chip:hover {
        border-color: #696cff;
        color: #696cff;
        background: #f4f4ff;
    }
    .ai-source-chip span {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .ai-web-toggle {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.24rem 0.6rem;
        border-radius: 6px;
        border: 1px solid #d9dee3;
        background: #fafbfd;
        font-size: 0.78rem;
        color: #566a7f;
        cursor: pointer;
        user-select: none;
    }
    .ai-web-toggle:has(input:checked) {
        border-color: #696cff;
        background: #f4f4ff;
        color: #5f61e6;
        font-weight: 600;
    }
    @media (max-width: 991.98px) {
        .ai-chat-shell {
            position: relative;
            height: calc(100vh - 135px);
        }
        .ai-history-sidebar {
            position: absolute;
            top: 0;
            bottom: 0;
            left: -290px;
            z-index: 20;
            transition: left 0.2s ease;
            box-shadow: 4px 0 18px rgba(0, 0, 0, 0.12);
        }
        .ai-history-sidebar.open {
            left: 0;
        }
    }
</style>
@endsection

@section('content')
<div class="col-12">
    @if (!$hasConnectedModel)
        <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <i class="bx bx-error-circle me-1"></i>
                <strong>No AI API Connected Yet:</strong> Connect Claude, Google Gemini, or OpenAI to start chatting. Unconnected models are disabled in the selector.
            </div>
            <a href="{{ route('admin-settings') }}#navs-pills-ai" class="btn btn-sm btn-warning fw-semibold">
                <i class="bx bx-cog me-1"></i> Connect AI API
            </a>
        </div>
    @endif

    <div class="ai-chat-shell">
        <!-- Left Sidebar: Chat History -->
        <aside class="ai-history-sidebar" id="aiHistorySidebar">
            <div class="ai-history-header">
                <button type="button" class="btn btn-primary w-100 fw-semibold" id="newChatBtn">
                    <i class="bx bx-plus me-1"></i> New Chat
                </button>
            </div>

            <div class="px-3 pt-2 pb-1 small fw-semibold text-uppercase text-muted" style="font-size: 0.72rem; letter-spacing: 0.5px;">
                Chat History
            </div>

            <div class="ai-history-list" id="chatHistoryList">
                @forelse ($sessions as $sess)
                    <div class="ai-history-item {{ ($activeSession && $activeSession->uuid === $sess->uuid) ? 'active' : '' }}"
                         data-session-uuid="{{ $sess->uuid }}">
                        <div class="ai-history-meta">
                            <div class="ai-history-title" title="{{ $sess->title }}">{{ $sess->title }}</div>
                            <div class="ai-history-sub">
                                {{ $sess->model ?: ucfirst((string) $sess->provider) }} &middot;
                                {{ $sess->last_message_at ? $sess->last_message_at->diffForHumans() : 'Just now' }}
                            </div>
                        </div>
                        <button type="button" class="ai-history-delete delete-session-btn" data-session-uuid="{{ $sess->uuid }}" title="Delete chat">
                            <i class="bx bx-trash"></i>
                        </button>
                    </div>
                @empty
                    <div class="text-center text-muted small py-4" id="emptyHistoryNote">
                        <i class="bx bx-message-square-detail fs-3 d-block mb-1"></i>
                        No saved chats yet.<br>Start a conversation below.
                    </div>
                @endforelse
            </div>

            <div class="p-3 border-top bg-white small">
                <div class="fw-semibold text-muted mb-2" style="font-size: 0.74rem;">Connected Providers</div>
                <div class="d-flex flex-wrap gap-1 mb-2">
                    @foreach ($providerStates as $pState)
                        <span class="badge {{ $pState['connected'] ? 'bg-label-success' : 'bg-label-secondary' }}">
                            {{ ucfirst($pState['key']) }}: {{ $pState['connected'] ? 'On' : 'Off' }}
                        </span>
                    @endforeach
                </div>
                <a href="{{ route('admin-settings') }}#navs-pills-ai" class="text-primary small text-decoration-none">
                    <i class="bx bx-slider-alt me-1"></i> Manage AI API Keys
                </a>
            </div>
        </aside>

        <!-- Right Main Workspace -->
        <section class="ai-main-pane">
            <!-- Top Bar -->
            <div class="ai-topbar">
                <div class="d-flex align-items-center gap-2 min-width-0">
                    <button type="button" class="btn btn-sm btn-outline-secondary d-lg-none" id="toggleHistorySidebarBtn">
                        <i class="bx bx-menu"></i>
                    </button>
                    <div class="avatar avatar-sm bg-label-primary rounded d-flex align-items-center justify-content-center">
                        <i class="bx bx-bot fs-4"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold text-dark text-truncate" id="chatTitle" style="max-width: 340px;">
                            {{ $activeSession ? $activeSession->title : 'New AI Conversation' }}
                        </h6>
                        <small class="text-muted" id="activeModelSubtitle">
                            Generative AI Workspace &middot; Multi-turn Context &amp; Vision
                        </small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('admin-settings') }}#navs-pills-ai" class="btn btn-sm btn-outline-secondary">
                        <i class="bx bx-cog me-1"></i> AI Settings
                    </a>
                </div>
            </div>

            <!-- Messages Stream -->
            <div class="ai-messages-area" id="chatMessagesContainer">
                @if ($activeSession && $activeSession->messages->isNotEmpty())
                    @foreach ($activeSession->messages as $msg)
                        @php $isUser = $msg->role === 'user'; @endphp
                        <div class="ai-msg-row {{ $isUser ? 'user' : 'assistant' }}">
                            @if (!$isUser)
                                <div class="ai-msg-avatar bg-label-primary text-primary">
                                    <i class="bx bx-bot"></i>
                                </div>
                            @endif

                            <div class="ai-msg-bubble">
                                @if (!$isUser && !empty($msg->model))
                                    <div class="small text-muted mb-1 d-flex justify-content-between align-items-center gap-2">
                                        <span><strong>{{ ucfirst((string) $msg->provider) }}</strong> &middot; {{ $msg->model }}</span>
                                        <button type="button" class="btn btn-link btn-sm p-0 text-muted copy-msg-btn" title="Copy response">
                                            <i class="bx bx-copy"></i>
                                        </button>
                                    </div>
                                @endif

                                @if (!empty($msg->images) && is_array($msg->images))
                                    <div class="ai-msg-images">
                                        @foreach ($msg->images as $img)
                                            @php $imgUrl = !empty($img['path']) ? url($img['path']) : ($img['url'] ?? ''); @endphp
                                            @if ($imgUrl !== '')
                                                <a href="{{ $imgUrl }}" target="_blank" rel="noopener noreferrer">
                                                    <img src="{{ $imgUrl }}" alt="{{ $img['name'] ?? 'Uploaded image' }}">
                                                </a>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif

                                <div class="ai-msg-text" data-raw="{{ $msg->content }}">{{ $msg->content }}</div>

                                @if ($msg->role === 'assistant' && !empty($msg->sources) && is_array($msg->sources))
                                    <div class="ai-msg-sources">
                                        <span class="ai-sources-label"><i class="bx bx-globe me-1"></i>Sources</span>
                                        @foreach ($msg->sources as $src)
                                            @php
                                                $srcUrl = is_array($src) ? trim((string) ($src['url'] ?? '')) : '';
                                                $srcTitle = is_array($src) ? trim((string) ($src['title'] ?? ($src['source'] ?? $srcUrl))) : '';
                                                $srcName = is_array($src) ? trim((string) ($src['source'] ?? '')) : '';
                                                $isSafeUrl = preg_match('/^https?:\/\//i', $srcUrl) === 1;
                                            @endphp
                                            @if ($isSafeUrl)
                                                <a href="{{ $srcUrl }}" target="_blank" rel="noopener noreferrer" class="ai-source-chip" title="{{ $srcTitle }}{{ $srcName !== '' ? ' (' . $srcName . ')' : '' }}">
                                                    <i class="bx bx-link-external"></i>
                                                    <span>{{ $srcTitle !== '' ? $srcTitle : $srcUrl }}</span>
                                                </a>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            @if ($isUser)
                                <div class="ai-msg-avatar bg-primary text-white">
                                    <i class="bx bx-user"></i>
                                </div>
                            @endif
                        </div>
                    @endforeach
                @else
                    <div class="ai-welcome-box" id="chatWelcomeScreen">
                        <div class="avatar avatar-lg bg-label-primary rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bx bx-bot fs-1"></i>
                        </div>
                        <h4 class="fw-bold text-dark mb-2">Chat with AI</h4>
                        <p class="text-muted mb-4">
                            Ask questions, analyze uploaded images, draft course marketing copy, or audit SEO content using your connected AI models.
                        </p>

                        <div class="row g-2 text-start">
                            <div class="col-md-6">
                                <button type="button" class="ai-starter-chip w-100 starter-prompt-btn"
                                    data-prompt="Write a compelling Instagram post and 8 relevant hashtags promoting CIA+ Accounting admissions with job placement support.">
                                    <i class="bx bxl-instagram text-danger me-1"></i>
                                    Draft Instagram admissions post &amp; hashtags
                                </button>
                            </div>
                            <div class="col-md-6">
                                <button type="button" class="ai-starter-chip w-100 starter-prompt-btn"
                                    data-prompt="Create a 5-point SEO checklist to optimize a Tally Prime &amp; GST training course landing page for higher student inquiries.">
                                    <i class="bx bx-search-alt text-primary me-1"></i>
                                    Generate SEO landing page checklist
                                </button>
                            </div>
                            <div class="col-md-6">
                                <button type="button" class="ai-starter-chip w-100 starter-prompt-btn"
                                    data-prompt="Write 3 Google Business Profile update posts highlighting weekend career counseling workshops for B.Com graduates.">
                                    <i class="bx bxl-google text-info me-1"></i>
                                    Create GMB workshop announcements
                                </button>
                            </div>
                            <div class="col-md-6">
                                <button type="button" class="ai-starter-chip w-100 starter-prompt-btn"
                                    data-prompt="Please review the attached creative banner image and suggest improvements to headline clarity, contrast, and CTA visibility.">
                                    <i class="bx bx-image text-success me-1"></i>
                                    Review an uploaded creative image
                                </button>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Bottom Composer Box -->
            <div class="ai-composer-wrap">
                <div id="chatErrorAlert" class="alert alert-danger py-2 px-3 small mb-2 d-none" style="max-width: 920px; margin: 0 auto 8px;"></div>

                <form id="aiChatComposerForm" class="ai-composer-box" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="session_uuid" id="sessionUuidInput" value="{{ $activeSession ? $activeSession->uuid : '' }}">
                    <input type="file" id="chatImageInput" accept="image/jpeg,image/png,image/webp,image/gif" multiple class="d-none">

                    <!-- Text Editor Formatting Toolbar -->
                    <div class="ai-editor-toolbar">
                        <button type="button" class="ai-editor-btn" data-wrap="**" title="Bold"><i class="bx bx-bold"></i></button>
                        <button type="button" class="ai-editor-btn" data-wrap="*" title="Italic"><i class="bx bx-italic"></i></button>
                        <button type="button" class="ai-editor-btn" data-prefix="## " title="Heading"><i class="bx bx-heading"></i></button>
                        <button type="button" class="ai-editor-btn" data-prefix="- " title="Bullet List"><i class="bx bx-list-ul"></i></button>
                        <button type="button" class="ai-editor-btn" data-wrap="```" title="Code Block"><i class="bx bx-code-block"></i></button>
                        <span class="ms-auto small text-muted d-none d-sm-inline">Enter to send &middot; Shift+Enter for new line</span>
                    </div>

                    <!-- Uploaded Image Thumbnails -->
                    <div id="imagePreviewStrip" class="ai-image-preview-strip d-none"></div>

                    <!-- Text Editor Box -->
                    <textarea id="chatPromptInput" name="message" class="form-control ai-prompt-textarea" rows="3"
                        placeholder="Type your message, paste text, or upload/paste an image..."></textarea>

                    <!-- Controls Row: Upload Image, Model Selector (Unconnected Disabled), Chat CTA -->
                    <div class="ai-composer-footer">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="uploadImageBtn" title="Upload images (JPG, PNG, WEBP, GIF)">
                                <i class="bx bx-image-add me-1"></i> Upload Image
                            </button>

                            <label class="ai-web-toggle mb-0" for="webSearchToggle" title="Search the web, fetch live global news RSS, and read pasted URLs before answering">
                                <input class="form-check-input m-0" type="checkbox" id="webSearchToggle" name="web_search" value="1" checked>
                                <i class="bx bx-globe"></i>
                                <span>Live Web &amp; News</span>
                            </label>

                            <select id="aiModelSelect" name="model_key" class="form-select form-select-sm" style="width: auto; min-width: 245px;">
                                @foreach ($modelGroups as $group)
                                    <optgroup label="{{ $group['name'] }}{{ $group['connected'] ? '' : ' (Not Connected)' }}">
                                        @foreach ($group['options'] as $opt)
                                            <option value="{{ $opt['key'] }}"
                                                {{ $opt['connected'] ? '' : 'disabled' }}
                                                {{ ($defaultModelKey === $opt['key'] && $opt['connected']) ? 'selected' : '' }}>
                                                {{ $opt['label'] }}{{ $opt['connected'] ? '' : ' — Not Connected' }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" id="sendChatBtn" class="btn btn-primary px-4 fw-semibold" {{ $hasConnectedModel ? '' : 'disabled' }}>
                            <i class="bx bx-send me-1"></i> Chat
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>
</div>
@endsection

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const sendUrl = "{{ route('admin-ai-chat-send') }}";
    const sessionBaseUrl = "{{ url('/administrator/ai-chat/session') }}";
    const chatPageUrl = "{{ route('admin-ai-chat') }}";

    const sidebarEl = document.getElementById('aiHistorySidebar');
    const toggleSidebarBtn = document.getElementById('toggleHistorySidebarBtn');
    const historyListEl = document.getElementById('chatHistoryList');
    const messagesContainer = document.getElementById('chatMessagesContainer');
    const chatTitleEl = document.getElementById('chatTitle');
    const sessionUuidInput = document.getElementById('sessionUuidInput');
    const promptInput = document.getElementById('chatPromptInput');
    const modelSelect = document.getElementById('aiModelSelect');
    const webSearchToggle = document.getElementById('webSearchToggle');
    const sendBtn = document.getElementById('sendChatBtn');
    const errorAlert = document.getElementById('chatErrorAlert');
    const form = document.getElementById('aiChatComposerForm');
    const imageInput = document.getElementById('chatImageInput');
    const uploadBtn = document.getElementById('uploadImageBtn');
    const previewStrip = document.getElementById('imagePreviewStrip');

    let pendingFiles = [];
    let isSending = false;

    function escapeHtml(text) {
        return String(text || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function formatAiTextSafe(rawText) {
        let escaped = escapeHtml(rawText);
        // Fenced code blocks ```...```
        escaped = escaped.replace(/```([\s\S]*?)```/g, function (_, code) {
            return '<pre><code>' + code.trim() + '</code></pre>';
        });
        // Inline code `...`
        escaped = escaped.replace(/`([^`\n]+)`/g, '<code>$1</code>');
        // Headings ### / ## / #
        escaped = escaped.replace(/^### (.+)$/gm, '<strong class="d-block mt-2 mb-1">$1</strong>');
        escaped = escaped.replace(/^## (.+)$/gm, '<h6 class="fw-bold mt-2 mb-1">$1</h6>');
        escaped = escaped.replace(/^# (.+)$/gm, '<h5 class="fw-bold mt-2 mb-1">$1</h5>');
        // Bold **...** and italic *...*
        escaped = escaped.replace(/\*\*([^*\n]+)\*\*/g, '<strong>$1</strong>');
        escaped = escaped.replace(/(^|[^*])\*([^*\n]+)\*/g, '$1<em>$2</em>');
        // Safe HTTP(S) markdown links [label](url)
        escaped = escaped.replace(/\[([^\]]+)\]\((https?:\/\/[^)\s<]+?)\)/g, function (_, label, url) {
            const cleanUrl = url.replace(/(&quot;|&#39;|&lt;|&gt;)+$/g, '');
            return '<a href="' + cleanUrl + '" target="_blank" rel="noopener noreferrer">' + label + '</a>';
        });
        // Newlines outside pre
        return escaped.replace(/\n/g, '<br>');
    }

    function hydrateExistingMessages() {
        document.querySelectorAll('.ai-msg-text[data-raw]').forEach(function (el) {
            const raw = el.getAttribute('data-raw') || '';
            const row = el.closest('.ai-msg-row');
            if (row && row.classList.contains('assistant')) {
                el.innerHTML = formatAiTextSafe(raw);
            } else {
                el.innerHTML = escapeHtml(raw).replace(/\n/g, '<br>');
            }
        });
        scrollToBottom();
    }

    function scrollToBottom() {
        if (messagesContainer) {
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }
    }

    function showError(msg) {
        if (!errorAlert) return;
        errorAlert.textContent = msg;
        errorAlert.classList.remove('d-none');
    }

    function clearError() {
        if (!errorAlert) return;
        errorAlert.textContent = '';
        errorAlert.classList.add('d-none');
    }

    function autoGrowTextarea() {
        if (!promptInput) return;
        promptInput.style.height = 'auto';
        promptInput.style.height = Math.min(promptInput.scrollHeight, 220) + 'px';
    }

    function renderImagePreviews() {
        if (!previewStrip) return;
        previewStrip.innerHTML = '';
        if (pendingFiles.length === 0) {
            previewStrip.classList.add('d-none');
            return;
        }
        previewStrip.classList.remove('d-none');
        pendingFiles.forEach(function (file, idx) {
            const thumb = document.createElement('div');
            thumb.className = 'ai-preview-thumb';

            const img = document.createElement('img');
            img.alt = file.name;
            img.src = URL.createObjectURL(file);

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'ai-preview-remove';
            removeBtn.innerHTML = '&times;';
            removeBtn.addEventListener('click', function () {
                pendingFiles.splice(idx, 1);
                renderImagePreviews();
            });

            thumb.appendChild(img);
            thumb.appendChild(removeBtn);
            previewStrip.appendChild(thumb);
        });
    }

    function addFiles(filesList) {
        Array.from(filesList || []).forEach(function (file) {
            if (file && file.type && file.type.startsWith('image/') && pendingFiles.length < 4) {
                pendingFiles.push(file);
            }
        });
        renderImagePreviews();
    }

    function buildMessageElement(msg) {
        const isUser = msg.role === 'user';
        const row = document.createElement('div');
        row.className = 'ai-msg-row ' + (isUser ? 'user' : 'assistant');

        const avatar = document.createElement('div');
        avatar.className = isUser
            ? 'ai-msg-avatar bg-primary text-white'
            : 'ai-msg-avatar bg-label-primary text-primary';
        avatar.innerHTML = isUser ? '<i class="bx bx-user"></i>' : '<i class="bx bx-bot"></i>';

        const bubble = document.createElement('div');
        bubble.className = 'ai-msg-bubble';

        if (!isUser && msg.model) {
            const header = document.createElement('div');
            header.className = 'small text-muted mb-1 d-flex justify-content-between align-items-center gap-2';

            const modelSpan = document.createElement('span');
            modelSpan.innerHTML = '<strong>' + escapeHtml(msg.provider_name || msg.provider || '') + '</strong> &middot; ' + escapeHtml(msg.model || '');

            const copyBtn = document.createElement('button');
            copyBtn.type = 'button';
            copyBtn.className = 'btn btn-link btn-sm p-0 text-muted copy-msg-btn';
            copyBtn.title = 'Copy response';
            copyBtn.innerHTML = '<i class="bx bx-copy"></i>';
            copyBtn.addEventListener('click', function () {
                navigator.clipboard?.writeText(msg.content || '');
            });

            header.appendChild(modelSpan);
            header.appendChild(copyBtn);
            bubble.appendChild(header);
        }

        if (Array.isArray(msg.images) && msg.images.length > 0) {
            const imgWrap = document.createElement('div');
            imgWrap.className = 'ai-msg-images';
            msg.images.forEach(function (imgObj) {
                if (!imgObj.url) return;
                const a = document.createElement('a');
                a.href = imgObj.url;
                a.target = '_blank';
                a.rel = 'noopener noreferrer';
                const img = document.createElement('img');
                img.src = imgObj.url;
                img.alt = imgObj.name || 'Uploaded image';
                a.appendChild(img);
                imgWrap.appendChild(a);
            });
            bubble.appendChild(imgWrap);
        }

        const textDiv = document.createElement('div');
        textDiv.className = 'ai-msg-text';
        textDiv.setAttribute('data-raw', msg.content || '');
        textDiv.innerHTML = isUser
            ? escapeHtml(msg.content || '').replace(/\n/g, '<br>')
            : formatAiTextSafe(msg.content || '');
        bubble.appendChild(textDiv);

        if (!isUser && Array.isArray(msg.sources) && msg.sources.length > 0) {
            const safeSources = msg.sources.filter(function (src) {
                return src && typeof src.url === 'string' && /^https?:\/\//i.test(src.url.trim());
            });
            if (safeSources.length > 0) {
                const sourcesWrap = document.createElement('div');
                sourcesWrap.className = 'ai-msg-sources';

                const labelSpan = document.createElement('span');
                labelSpan.className = 'ai-sources-label';
                labelSpan.innerHTML = '<i class="bx bx-globe me-1"></i>Sources';
                sourcesWrap.appendChild(labelSpan);

                safeSources.forEach(function (src) {
                    const url = src.url.trim();
                    const title = (src.title || src.source || url).trim();
                    const sourceName = (src.source || '').trim();

                    const chip = document.createElement('a');
                    chip.href = url;
                    chip.target = '_blank';
                    chip.rel = 'noopener noreferrer';
                    chip.className = 'ai-source-chip';
                    chip.title = sourceName ? (title + ' (' + sourceName + ')') : title;

                    const icon = document.createElement('i');
                    icon.className = 'bx bx-link-external';
                    const textSpan = document.createElement('span');
                    textSpan.textContent = title || url;

                    chip.appendChild(icon);
                    chip.appendChild(textSpan);
                    sourcesWrap.appendChild(chip);
                });

                bubble.appendChild(sourcesWrap);
            }
        }

        if (isUser) {
            row.appendChild(bubble);
            row.appendChild(avatar);
        } else {
            row.appendChild(avatar);
            row.appendChild(bubble);
        }

        return row;
    }

    function upsertHistoryItem(session) {
        if (!historyListEl || !session || !session.uuid) return;
        const emptyNote = document.getElementById('emptyHistoryNote');
        if (emptyNote) emptyNote.remove();

        let item = historyListEl.querySelector('.ai-history-item[data-session-uuid="' + session.uuid + '"]');
        if (!item) {
            item = document.createElement('div');
            item.className = 'ai-history-item';
            item.setAttribute('data-session-uuid', session.uuid);
            item.innerHTML = `
                <div class="ai-history-meta">
                    <div class="ai-history-title"></div>
                    <div class="ai-history-sub"></div>
                </div>
                <button type="button" class="ai-history-delete delete-session-btn" title="Delete chat">
                    <i class="bx bx-trash"></i>
                </button>
            `;
            item.querySelector('.delete-session-btn').setAttribute('data-session-uuid', session.uuid);
        }

        item.querySelector('.ai-history-title').textContent = session.title || 'New Chat';
        item.querySelector('.ai-history-title').title = session.title || 'New Chat';
        item.querySelector('.ai-history-sub').textContent = (session.model || session.provider || '') + ' · ' + (session.last_message_at || 'Just now');

        historyListEl.querySelectorAll('.ai-history-item').forEach(el => el.classList.remove('active'));
        item.classList.add('active');
        historyListEl.prepend(item);
    }

    function resetToNewChat() {
        clearError();
        sessionUuidInput.value = '';
        chatTitleEl.textContent = 'New AI Conversation';
        historyListEl?.querySelectorAll('.ai-history-item').forEach(el => el.classList.remove('active'));
        window.history.replaceState({}, '', chatPageUrl);
        messagesContainer.innerHTML = `
            <div class="ai-welcome-box" id="chatWelcomeScreen">
                <div class="avatar avatar-lg bg-label-primary rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                    <i class="bx bx-bot fs-1"></i>
                </div>
                <h4 class="fw-bold text-dark mb-2">Chat with AI</h4>
                <p class="text-muted mb-4">Start a new conversation with your connected Claude, Gemini, or OpenAI model.</p>
            </div>
        `;
        promptInput.focus();
    }

    async function loadSession(uuid) {
        if (!uuid) return;
        clearError();
        try {
            const res = await fetch(sessionBaseUrl + '/' + encodeURIComponent(uuid), {
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            if (!data.ok) {
                showError(data.message || 'Unable to load chat history.');
                return;
            }

            sessionUuidInput.value = data.session.uuid;
            chatTitleEl.textContent = data.session.title || 'AI Chat';
            historyListEl?.querySelectorAll('.ai-history-item').forEach(function (el) {
                el.classList.toggle('active', el.getAttribute('data-session-uuid') === data.session.uuid);
            });

            if (data.session.provider && data.session.model && modelSelect) {
                const candidate = data.session.provider + '::' + data.session.model;
                const opt = modelSelect.querySelector('option[value="' + candidate + '"]');
                if (opt && !opt.disabled) {
                    modelSelect.value = candidate;
                }
            }

            messagesContainer.innerHTML = '';
            (data.messages || []).forEach(function (m) {
                messagesContainer.appendChild(buildMessageElement(m));
            });
            scrollToBottom();
            window.history.replaceState({}, '', chatPageUrl + '?session=' + encodeURIComponent(uuid));
            sidebarEl?.classList.remove('open');
        } catch (err) {
            showError('Failed to load session: ' + err.message);
        }
    }

    async function deleteSession(uuid) {
        if (!uuid || !confirm('Delete this chat conversation?')) return;
        try {
            const res = await fetch(sessionBaseUrl + '/' + encodeURIComponent(uuid), {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            });
            const data = await res.json();
            if (data.ok) {
                const el = historyListEl?.querySelector('.ai-history-item[data-session-uuid="' + uuid + '"]');
                if (el) el.remove();
                if (sessionUuidInput.value === uuid) {
                    resetToNewChat();
                }
            }
        } catch (err) {
            showError('Failed to delete session: ' + err.message);
        }
    }

    // Event bindings
    toggleSidebarBtn?.addEventListener('click', function () {
        sidebarEl?.classList.toggle('open');
    });

    document.getElementById('newChatBtn')?.addEventListener('click', resetToNewChat);

    historyListEl?.addEventListener('click', function (e) {
        const delBtn = e.target.closest('.delete-session-btn');
        if (delBtn) {
            e.stopPropagation();
            deleteSession(delBtn.getAttribute('data-session-uuid'));
            return;
        }
        const item = e.target.closest('.ai-history-item');
        if (item) {
            loadSession(item.getAttribute('data-session-uuid'));
        }
    });

    document.addEventListener('click', function (e) {
        const starter = e.target.closest('.starter-prompt-btn');
        if (starter) {
            promptInput.value = starter.getAttribute('data-prompt') || '';
            autoGrowTextarea();
            promptInput.focus();
            return;
        }
        const copyBtn = e.target.closest('.copy-msg-btn');
        if (copyBtn) {
            const textEl = copyBtn.closest('.ai-msg-bubble')?.querySelector('.ai-msg-text');
            if (textEl) {
                navigator.clipboard?.writeText(textEl.getAttribute('data-raw') || textEl.textContent || '');
            }
        }
    });

    // Formatting toolbar helpers
    document.querySelectorAll('.ai-editor-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const start = promptInput.selectionStart || 0;
            const end = promptInput.selectionEnd || 0;
            const val = promptInput.value;
            const selected = val.substring(start, end);
            const wrap = this.getAttribute('data-wrap');
            const prefix = this.getAttribute('data-prefix');

            let inserted = selected;
            if (wrap) {
                inserted = wrap === '```'
                    ? '```\n' + (selected || 'code') + '\n```'
                    : wrap + (selected || 'text') + wrap;
            } else if (prefix) {
                inserted = prefix + (selected || '');
            }

            promptInput.value = val.substring(0, start) + inserted + val.substring(end);
            promptInput.focus();
            autoGrowTextarea();
        });
    });

    uploadBtn?.addEventListener('click', function () {
        imageInput?.click();
    });

    imageInput?.addEventListener('change', function () {
        addFiles(this.files);
        this.value = '';
    });

    promptInput?.addEventListener('paste', function (e) {
        const items = e.clipboardData?.items || [];
        const imgs = [];
        for (let i = 0; i < items.length; i++) {
            if (items[i].type && items[i].type.startsWith('image/')) {
                const file = items[i].getAsFile();
                if (file) imgs.push(file);
            }
        }
        if (imgs.length > 0) {
            addFiles(imgs);
        }
    });

    form?.addEventListener('dragover', function (e) {
        e.preventDefault();
    });
    form?.addEventListener('drop', function (e) {
        e.preventDefault();
        if (e.dataTransfer?.files?.length) {
            addFiles(e.dataTransfer.files);
        }
    });

    promptInput?.addEventListener('input', autoGrowTextarea);
    promptInput?.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            form?.requestSubmit();
        }
    });

    // Submit Chat request
    form?.addEventListener('submit', async function (e) {
        e.preventDefault();
        if (isSending) return;
        clearError();

        const selectedModel = modelSelect ? modelSelect.value : '';
        const selectedOption = modelSelect?.options[modelSelect.selectedIndex];
        if (!selectedModel || (selectedOption && selectedOption.disabled)) {
            showError('Please select a connected AI model before sending. Configure API keys under Settings > AI Settings.');
            return;
        }

        const text = (promptInput.value || '').trim();
        if (!text && pendingFiles.length === 0) {
            showError('Please enter a message or upload an image.');
            return;
        }

        isSending = true;
        sendBtn.disabled = true;
        const originalBtnHtml = sendBtn.innerHTML;
        sendBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Thinking...';

        const welcome = document.getElementById('chatWelcomeScreen');
        if (welcome) welcome.remove();

        // Append optimistic typing indicator
        const useWebSearch = !webSearchToggle || webSearchToggle.checked;
        const typingRow = document.createElement('div');
        typingRow.className = 'ai-msg-row assistant';
        typingRow.id = 'aiTypingIndicator';
        typingRow.innerHTML = `
            <div class="ai-msg-avatar bg-label-primary text-primary"><i class="bx bx-bot"></i></div>
            <div class="ai-msg-bubble text-muted"><i class="bx bx-dots-horizontal-rounded bx-flashing me-1"></i> ${useWebSearch ? 'Searching live web & generating response...' : 'Generating response...'}</div>
        `;
        messagesContainer.appendChild(typingRow);
        scrollToBottom();

        try {
            const fd = new FormData();
            fd.append('session_uuid', sessionUuidInput.value || '');
            fd.append('model_key', selectedModel);
            fd.append('message', text);
            fd.append('web_search', useWebSearch ? '1' : '0');
            pendingFiles.forEach(function (file) {
                fd.append('images[]', file);
            });

            const res = await fetch(sendUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: fd
            });
            const data = await res.json();
            typingRow.remove();

            if (!res.ok || !data.ok) {
                showError(data.message || 'Unable to generate AI response.');
                return;
            }

            sessionUuidInput.value = data.session.uuid;
            chatTitleEl.textContent = data.session.title || 'AI Chat';
            window.history.replaceState({}, '', chatPageUrl + '?session=' + encodeURIComponent(data.session.uuid));
            upsertHistoryItem(data.session);

            messagesContainer.appendChild(buildMessageElement(data.user_message));
            messagesContainer.appendChild(buildMessageElement(data.assistant_message));
            scrollToBottom();

            promptInput.value = '';
            pendingFiles = [];
            renderImagePreviews();
            autoGrowTextarea();
        } catch (err) {
            typingRow.remove();
            showError('Request failed: ' + err.message);
        } finally {
            isSending = false;
            sendBtn.disabled = false;
            sendBtn.innerHTML = originalBtnHtml;
        }
    });

    hydrateExistingMessages();
});
</script>
@endsection
