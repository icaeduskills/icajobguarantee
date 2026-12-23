@extends('administrator.layouts.admin')
@section('content')
	<div class="row">
		<div class="col-md-12">
			@if ($errors->any())
				<div class="alert alert-danger">
					<ul>
						@foreach ($errors->all() as $error)
							<li>{{ $error }}</li>
						@endforeach
					</ul>
				</div>
			@endif
			@if(session()->has('message'))
				<div class="alert alert-success" role="alert">{{ session()->get('message') }}</div>
			@endif
			<form id="formAccountSettings" method="POST" action="{{ route('admin-save-settings') }}"
				enctype="multipart/form-data">
				@csrf
				<div class="nav-align-top mb-4">
					<ul class="nav nav-pills flex-column flex-md-row mb-3" role="tablist">
						<li class="nav-item">
							<button type="button" class="nav-link active" role="tab" data-bs-toggle="tab"
								data-bs-target="#navs-pills-general" aria-controls="navs-pills-general"
								aria-selected="true">
								<i class="tf-icons bx bx-home"></i> General Settings
							</button>
						</li>
						<li class="nav-item">
							<button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
								data-bs-target="#navs-pills-contact" aria-controls="navs-pills-contact"
								aria-selected="false">
								<i class="tf-icons bx bx-user"></i> Contact Settings
							</button>
						</li>
						<li class="nav-item">
							<button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
								data-bs-target="#navs-pills-social" aria-controls="navs-pills-social" aria-selected="false">
								<i class="tf-icons bx bx-message-square"></i> Social Settings
							</button>
						</li>
						<li class="nav-item">
							<button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
								data-bs-target="#navs-pills-seo" aria-controls="navs-pills-seo" aria-selected="false">
								<i class="tf-icons bx bx-message"></i> SEO Settings
							</button>
						</li>
						<li class="nav-item">
							<button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
								data-bs-target="#navs-pills-auth" aria-controls="navs-pills-auth"
								aria-selected="false">
								<i class="tf-icons bx bx-home"></i> Auth Settings
							</button>
						</li>
						<li class="nav-item">
							<button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
								data-bs-target="#navs-pills-ai" aria-controls="navs-pills-ai"
								aria-selected="false">
								<i class="tf-icons bx bx-bot"></i> AI Settings
							</button>
						</li>
					</ul>
					<div class="tab-content">
						<div class="tab-pane fade show active" id="navs-pills-general" role="tabpanel">
							<!-- Account -->
							<div class="card-body">
								<div class="d-flex align-items-start align-items-sm-center gap-4">
									<img src="../assets/img/avatars/1.png" alt="user-avatar" class="d-block rounded"
										height="100" width="100" id="uploadedAvatar" />
									<div class="button-wrapper">
										<label for="header_logo" class="btn btn-primary me-2 mb-4" tabindex="0">
											<span class="d-none d-sm-block">Upload Header Logo</span>
											<i class="bx bx-upload d-block d-sm-none"></i>
											<input type="file" id="header_logo" name="header_logo"
												class="account-file-input" hidden accept="image/png, image/jpeg" />
										</label>
										<p class="text-muted mb-0">Allowed JPG, GIF or PNG. Max size of 800K</p>
									</div>
								</div>
								<div class="d-flex align-items-start align-items-sm-center gap-4">
									<img src="../assets/img/avatars/1.png" alt="user-avatar" class="d-block rounded"
										height="100" width="100" id="uploadedAvatar" />
									<div class="button-wrapper">
										<label for="footer_logo" class="btn btn-primary me-2 mb-4" tabindex="0">
											<span class="d-none d-sm-block">Upload Footer Logo</span>
											<i class="bx bx-upload d-block d-sm-none"></i>
											<input type="file" id="footer_logo" name="footer_logo"
												class="account-file-input" hidden accept="image/png, image/jpeg" />
										</label>
										<p class="text-muted mb-0">Allowed JPG, GIF or PNG. Max size of 800K</p>
									</div>
								</div>
							</div>
							<hr class="my-0" />
							<div class="card-body">
								<div class="row">
									<div class="mb-3 col-12">
										<label for="firstName" class="form-label">Website Title</label>
										<input class="form-control" type="text" name="web_title" id="web_title"
											value="{{ (isset($settings['web_title'])) ? $settings['web_title'] : 'Admin Panel | Laravel' }}"
											autofocus />
									</div>
									<div class="mb-3 col-12">
										<label for="timezone" class="form-label">Timezone</label>
										<select class="form-control" name="timezone" id="timezone">
											@foreach($timezones as $timezone)
												<option value="{{$timezone->value}}" {{ (isset($settings["timezone"]) && $settings["timezone"] == $timezone->value) ? "selected" : "" }}>
													{{$timezone->name}}
												</option>
											@endforeach
										</select>
									</div>
									<div class="mb-3 col-12">
										<label for="enable_otp" class="form-label">Enable Otp</label>
										<select id="enable_otp" name="enable_otp" class="select2 form-select">
											<option value="">Enable Otp</option>
											<option value="1" {{ (isset($settings["enable_otp"]) && $settings["enable_otp"] == "1") ? "selected" : "" }}> Yes</option>
											<option value="0" {{ (isset($settings["enable_otp"]) && $settings["enable_otp"] == "0") ? "selected" : "" }}> No </option>
										</select>
									</div>
									<div class="mb-3 col-12">
										<label for="firstName" class="form-label">Pegination Count</label>
										<input class="form-control" type="number" name="pagination" id="pagination"
											value="{{ (isset($settings['pagination'])) ? $settings['pagination'] : '10' }}"
											autofocus />
									</div>
									<div class="mb-3 col-12">
										<label for="firstName" class="form-label">Foundation Year</label>
										<input class="form-control" type="text" name="foundation_year" id="foundation_year"
											value="{{ (isset($settings['foundation_year'])) ? $settings['foundation_year'] : '' }}"
											autofocus />
									</div>
									<div class="mb-3 col-12">
										<label for="footer_about" class="form-label">Footer About</label>
										<textarea class="form-control" name="footer_about" id="footer_about"
											autofocus>{{ (isset($settings['footer_description'])) ? $settings['footer_about'] : '' }}</textarea>
									</div>
									<div class="mb-3 col-12">
										<label for="footer_description" class="form-label">Footer Description</label>
										<textarea class="form-control editor" name="footer_description"
											id="footer_description"
											autofocus>{{ (isset($settings['footer_description'])) ? $settings['footer_description'] : '' }}</textarea>
									</div>
								</div>
							</div>
							<!-- /Account -->
						</div>
						<div class="tab-pane fade" id="navs-pills-contact" role="tabpanel">
							<h5 class="card-header">Contact Information</h5>
							<div class="card-body">
								<div class="row">
									<div class="mb-3 col-md-6">
										<label for="firstName" class="form-label">Mobile Number</label>
										<input class="form-control" type="text" name="mobile" id="mobile"
											value="{{ (isset($settings['mobile'])) ? $settings['mobile'] : '' }}"
											autofocus />
									</div>
									<div class="mb-3 col-md-6">
										<label for="firstName" class="form-label">Alternative Mobile Number</label>
										<input class="form-control" type="text" name="alternative_mobile"
											id="alternative_mobile"
											value="{{ (isset($settings['alternative_mobile'])) ? $settings['alternative_mobile'] : '' }}"
											autofocus />
									</div>
									<div class="mb-3 col-md-6">
										<label for="firstName" class="form-label">Email Address</label>
										<input class="form-control" type="text" name="email" id="email"
											value="{{ (isset($settings['email'])) ? $settings['email'] : '' }}" autofocus />
									</div>
									<div class="mb-3 col-md-6">
										<label for="firstName" class="form-label">Whatsapp Number</label>
										<input class="form-control" type="text" name="whatsapp" id="whatsapp"
											value="{{ (isset($settings['whatsapp'])) ? $settings['whatsapp'] : '' }}"
											autofocus />
									</div>
									<div class="mb-3 col-md-6">
										<label for="address" class="form-label">Office Address</label>
										<textarea class="form-control" name="address" id="address"
											autofocus>{{ (isset($settings['address'])) ? $settings['address'] : '' }}</textarea>
									</div>
									<div class="mb-3 col-md-6">
										<label for="gmap" class="form-label">Office Google Map</label>
										<textarea class="form-control" name="gmap" id="gmap"
											autofocus>{{ (isset($settings['gmap'])) ? $settings['gmap'] : '' }}</textarea>
									</div>
								</div>
							</div>
						</div>
						<div class="tab-pane fade" id="navs-pills-social" role="tabpanel">
							<div class="card-body">
								<div class="row">
									<div class="mb-3 col-md-6">
										<label for="facebook" class="form-label">Facebook</label>
										<input class="form-control" type="text" name="facebook" id="facebook"
											placeholder="Enter Facebook Link Here"
											value="{{ (isset($settings['facebook'])) ? $settings['facebook'] : '' }}"
											autofocus />
									</div>
									<div class="mb-3 col-md-6">
										<label for="twitter" class="form-label">Twitter</label>
										<input class="form-control" type="text" name="twitter" id="twitter"
											placeholder="Enter Twitter Link Here"
											value="{{ (isset($settings['twitter'])) ? $settings['twitter'] : '' }}"
											autofocus />
									</div>
									<div class="mb-3 col-md-6">
										<label for="linkedin" class="form-label">LinkedIn</label>
										<input class="form-control" type="text" name="linkedin" id="linkedin"
											placeholder="Enter Linkedin Link Here"
											value="{{ (isset($settings['linkedin'])) ? $settings['linkedin'] : '' }}"
											autofocus />
									</div>
									<div class="mb-3 col-md-6">
										<label for="youtube" class="form-label">Youtube</label>
										<input class="form-control" type="text" name="youtube" id="youtube"
											placeholder="Enter YouTube Link Here"
											value="{{ (isset($settings['youtube'])) ? $settings['youtube'] : '' }}"
											autofocus />
									</div>
									<div class="mb-3 col-md-6">
										<label for="instagram" class="form-label">Instagram</label>
										<input class="form-control" type="text" name="instagram" id="instagram"
											placeholder="Enter instagram Link Here"
											value="{{ (isset($settings['instagram'])) ? $settings['instagram'] : '' }}"
											autofocus />
									</div>
								</div>
							</div>
						</div>
						<div class="tab-pane fade" id="navs-pills-seo" role="tabpanel">
							<div class="card-body">
								<div class="row">
									<div class="mb-3 col-md-6">
										<label for="firstName" class="form-label">UTM Campaign</label>
										<input class="form-control" type="text" name="utm_campaign" id="utm_campaign"
											placeholder="Enter UTM Campaign Here"
											value="{{ (isset($settings['utm_campaign'])) ? $settings['utm_campaign'] : '' }}"
											autofocus />
									</div>
									<div class="mb-3 col-md-6">
										<label for="firstName" class="form-label">UTM Source</label>
										<input class="form-control" type="text" name="utm_source" id="utm_source"
											placeholder="Enter UTM Source Here"
											value="{{ (isset($settings['utm_source'])) ? $settings['utm_source'] : '' }}"
											autofocus />
									</div>
									<div class="mb-3 col-md-6">
										<label for="firstName" class="form-label">Communication Medium</label>
										<input class="form-control" type="text" name="lead_type" id="lead_type"
											placeholder="Enter Communication Medium Here"
											value="{{ (isset($settings['lead_type'])) ? $settings['lead_type'] : '' }}"
											autofocus />
									</div>
									<div class="mb-3 col-md-6">
										<label for="firstName" class="form-label">Schema</label>
										<textarea class="form-control" name="schema" id="schema"
											placeholder="Enter Schema Here"
											autofocus>{{ (isset($settings['schema'])) ? $settings['schema'] : '' }}</textarea>
									</div>
								</div>
							</div>
						</div>
						<div class="tab-pane fade" id="navs-pills-auth" role="tabpanel">
							<div class="card-body">
								<div class="mb-3 col-12">
									<label for="brevo_key" class="form-label">Brevo Api Key</label>
									<input class="form-control" type="text" name="brevo-api-key" id="brevo-api-key"
										value="{{ (isset($settings['brevo-api-key'])) ? $settings['brevo-api-key'] : '' }}"
										autofocus />
								</div>
								<div class="mb-3 col-12">
									<label for="brevo_key" class="form-label">Google Map Api Key</label>
									<input class="form-control" type="text" name="google_map_api_key" id="google_map_api_key"
										value="{{ (isset($settings['google_map_api_key'])) ? $settings['google_map_api_key'] : '' }}"
										autofocus />
								</div>
								<div class="mb-3 col-12">
									<label for="brevo_key" class="form-label">Google Client Id</label>
									<input class="form-control" type="text" name="google_client_id" id="google_client_id"
										value="{{ (isset($settings['google_client_id'])) ? $settings['google_client_id'] : '' }}"
										autofocus />
								</div>
								<div class="mb-3 col-12">
									<label for="brevo_key" class="form-label">Google Client Secret</label>
									<input class="form-control" type="text" name="google_client_secret" id="google_client_secret"
										value="{{ (isset($settings['google_client_secret'])) ? $settings['google_client_secret'] : '' }}"
										autofocus />
								</div>
								<div class="mb-3 col-12">
									<label for="brevo_key" class="form-label">Google Review Client Id</label>
									<input class="form-control" type="text" name="google_review_client_id" id="google_review_client_id"
										value="{{ (isset($settings['google_review_client_id'])) ? $settings['google_review_client_id'] : '' }}"
										autofocus />
								</div>
								<div class="mb-3 col-12">
									<label for="brevo_key" class="form-label">Google Review Client Secret</label>
									<input class="form-control" type="text" name="google_review_client_secret" id="google_review_client_secret"
										value="{{ (isset($settings['google_review_client_secret'])) ? $settings['google_review_client_secret'] : '' }}"
										autofocus />
								</div>
							</div>
						</div>
						<div class="tab-pane fade" id="navs-pills-ai" role="tabpanel">
							@php
								$claudeConnected = !empty($settings['claude_api_key']);
								$geminiConnected = !empty($settings['gemini_api_key']);
								$openaiConnected = !empty($settings['openai_api_key']);
								$selectedProvider = old('ai_default_provider', $settings['ai_default_provider'] ?? 'gemini');
								$aiEnabled = old('ai_content_analysis_enabled', $settings['ai_content_analysis_enabled'] ?? '1');
							@endphp
							<div class="card-body">
								<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 pb-3 border-bottom">
									<div>
										<h5 class="mb-1 fw-bold">
											<i class="bx bx-bot text-primary me-1"></i> AI API Integrations (Website Content Analysis)
										</h5>
										<small class="text-muted">Configure Anthropic Claude, Google Gemini, and OpenAI API credentials for website content analysis.</small>
									</div>
									<div class="d-flex flex-wrap gap-2">
										<span class="badge {{ $claudeConnected ? 'bg-label-success' : 'bg-label-secondary' }}">
											Claude: {{ $claudeConnected ? 'Configured' : 'Not Set' }}
										</span>
										<span class="badge {{ $geminiConnected ? 'bg-label-success' : 'bg-label-secondary' }}">
											Gemini: {{ $geminiConnected ? 'Configured' : 'Not Set' }}
										</span>
										<span class="badge {{ $openaiConnected ? 'bg-label-success' : 'bg-label-secondary' }}">
											OpenAI: {{ $openaiConnected ? 'Configured' : 'Not Set' }}
										</span>
									</div>
								</div>

								<!-- Default AI Provider Settings -->
								<div class="row g-3 mb-4 p-3 bg-light rounded border">
									<div class="col-md-6">
										<label for="ai_default_provider" class="form-label fw-semibold">Default AI Provider</label>
										<select name="ai_default_provider" id="ai_default_provider" class="form-select">
											<option value="gemini" {{ $selectedProvider === 'gemini' ? 'selected' : '' }}>Google Gemini</option>
											<option value="claude" {{ $selectedProvider === 'claude' ? 'selected' : '' }}>Anthropic Claude</option>
											<option value="openai" {{ $selectedProvider === 'openai' ? 'selected' : '' }}>OpenAI (GPT)</option>
										</select>
									</div>
									<div class="col-md-6">
										<label for="ai_content_analysis_enabled" class="form-label fw-semibold">Website Content Analysis API</label>
										<select name="ai_content_analysis_enabled" id="ai_content_analysis_enabled" class="form-select">
											<option value="1" {{ (string) $aiEnabled === '1' ? 'selected' : '' }}>Enabled</option>
											<option value="0" {{ (string) $aiEnabled === '0' ? 'selected' : '' }}>Disabled</option>
										</select>
									</div>
								</div>

								<!-- Provider Cards -->
								<div class="row g-4">
									<!-- Claude (Anthropic) -->
									<div class="col-lg-4">
										<div class="card h-100 border shadow-none">
											<div class="card-header d-flex justify-content-between align-items-center py-3 border-bottom">
												<span class="fw-bold text-dark"><i class="bx bx-brain text-warning me-1"></i> Anthropic Claude</span>
												<span class="badge {{ $claudeConnected ? 'bg-label-success' : 'bg-label-secondary' }}" id="ai_badge_claude">
													{{ $claudeConnected ? 'Key Saved' : 'Not Connected' }}
												</span>
											</div>
											<div class="card-body pt-3">
												<div class="mb-3">
													<label for="claude_api_key" class="form-label">Claude API Key</label>
													<div class="input-group">
														<input type="password" class="form-control font-monospace" name="claude_api_key" id="claude_api_key"
															value="{{ old('claude_api_key', $settings['claude_api_key'] ?? '') }}"
															placeholder="sk-ant-api03-..." autocomplete="off">
														<button type="button" class="btn btn-outline-secondary toggle-ai-secret" data-target="claude_api_key" title="Show / Hide Key">
															<i class="bx bx-show"></i>
														</button>
													</div>
												</div>
												<div class="mb-3">
													<label for="claude_model" class="form-label">Claude Model</label>
													@php $claudeModel = old('claude_model', $settings['claude_model'] ?? 'claude-sonnet-4-6'); @endphp
													<select name="claude_model" id="claude_model" class="form-select">
														@foreach (['claude-sonnet-4-6' => 'Claude Sonnet 4.6', 'claude-opus-4-6' => 'Claude Opus 4.6', 'claude-haiku-4-5-20251001' => 'Claude Haiku 4.5'] as $mVal => $mLabel)
															<option value="{{ $mVal }}" {{ $claudeModel === $mVal ? 'selected' : '' }}>{{ $mLabel }}</option>
														@endforeach
														@if (!in_array($claudeModel, ['claude-sonnet-4-6', 'claude-opus-4-6', 'claude-haiku-4-5-20251001'], true))
															<option value="{{ $claudeModel }}" selected>{{ $claudeModel }}</option>
														@endif
													</select>
												</div>
												<button type="button" class="btn btn-outline-primary btn-sm w-100 btn-test-ai" data-provider="claude">
													<i class="bx bx-plug me-1"></i> Test Claude Connection
												</button>
												<div class="small mt-2" id="ai_status_claude"></div>
											</div>
										</div>
									</div>

									<!-- Google Gemini -->
									<div class="col-lg-4">
										<div class="card h-100 border shadow-none">
											<div class="card-header d-flex justify-content-between align-items-center py-3 border-bottom">
												<span class="fw-bold text-dark"><i class="bx bxl-google text-primary me-1"></i> Google Gemini</span>
												<span class="badge {{ $geminiConnected ? 'bg-label-success' : 'bg-label-secondary' }}" id="ai_badge_gemini">
													{{ $geminiConnected ? 'Key Saved' : 'Not Connected' }}
												</span>
											</div>
											<div class="card-body pt-3">
												<div class="mb-3">
													<label for="gemini_api_key" class="form-label">Gemini API Key</label>
													<div class="input-group">
														<input type="password" class="form-control font-monospace" name="gemini_api_key" id="gemini_api_key"
															value="{{ old('gemini_api_key', $settings['gemini_api_key'] ?? '') }}"
															placeholder="AIzaSy..." autocomplete="off">
														<button type="button" class="btn btn-outline-secondary toggle-ai-secret" data-target="gemini_api_key" title="Show / Hide Key">
															<i class="bx bx-show"></i>
														</button>
													</div>
												</div>
												<div class="mb-3">
													<label for="gemini_model" class="form-label">Gemini Model</label>
													@php $geminiModel = old('gemini_model', $settings['gemini_model'] ?? 'gemini-2.5-flash'); @endphp
													<select name="gemini_model" id="gemini_model" class="form-select">
														@foreach (['gemini-2.5-flash' => 'Gemini 2.5 Flash', 'gemini-2.5-pro' => 'Gemini 2.5 Pro', 'gemini-2.0-flash' => 'Gemini 2.0 Flash'] as $mVal => $mLabel)
															<option value="{{ $mVal }}" {{ $geminiModel === $mVal ? 'selected' : '' }}>{{ $mLabel }}</option>
														@endforeach
														@if (!in_array($geminiModel, ['gemini-2.5-flash', 'gemini-2.5-pro', 'gemini-2.0-flash'], true))
															<option value="{{ $geminiModel }}" selected>{{ $geminiModel }}</option>
														@endif
													</select>
												</div>
												<button type="button" class="btn btn-outline-primary btn-sm w-100 btn-test-ai" data-provider="gemini">
													<i class="bx bx-plug me-1"></i> Test Gemini Connection
												</button>
												<div class="small mt-2" id="ai_status_gemini"></div>
											</div>
										</div>
									</div>

									<!-- OpenAI -->
									<div class="col-lg-4">
										<div class="card h-100 border shadow-none">
											<div class="card-header d-flex justify-content-between align-items-center py-3 border-bottom">
												<span class="fw-bold text-dark"><i class="bx bx-chip text-success me-1"></i> OpenAI</span>
												<span class="badge {{ $openaiConnected ? 'bg-label-success' : 'bg-label-secondary' }}" id="ai_badge_openai">
													{{ $openaiConnected ? 'Key Saved' : 'Not Connected' }}
												</span>
											</div>
											<div class="card-body pt-3">
												<div class="mb-3">
													<label for="openai_api_key" class="form-label">OpenAI API Key</label>
													<div class="input-group">
														<input type="password" class="form-control font-monospace" name="openai_api_key" id="openai_api_key"
															value="{{ old('openai_api_key', $settings['openai_api_key'] ?? '') }}"
															placeholder="sk-proj-..." autocomplete="off">
														<button type="button" class="btn btn-outline-secondary toggle-ai-secret" data-target="openai_api_key" title="Show / Hide Key">
															<i class="bx bx-show"></i>
														</button>
													</div>
												</div>
												<div class="mb-3">
													<label for="openai_model" class="form-label">OpenAI Model</label>
													@php $openaiModel = old('openai_model', $settings['openai_model'] ?? 'gpt-4.1-mini'); @endphp
													<select name="openai_model" id="openai_model" class="form-select">
														@foreach (['gpt-4.1-mini' => 'GPT-4.1 Mini', 'gpt-4.1' => 'GPT-4.1', 'gpt-4o' => 'GPT-4o', 'gpt-4o-mini' => 'GPT-4o Mini', 'o4-mini' => 'o4 Mini'] as $mVal => $mLabel)
															<option value="{{ $mVal }}" {{ $openaiModel === $mVal ? 'selected' : '' }}>{{ $mLabel }}</option>
														@endforeach
														@if (!in_array($openaiModel, ['gpt-4.1-mini', 'gpt-4.1', 'gpt-4o', 'gpt-4o-mini', 'o4-mini'], true))
															<option value="{{ $openaiModel }}" selected>{{ $openaiModel }}</option>
														@endif
													</select>
												</div>
												<div class="mb-3">
													<label for="openai_organization_id" class="form-label">Organization ID (Optional)</label>
													<input type="text" class="form-control" name="openai_organization_id" id="openai_organization_id"
														value="{{ old('openai_organization_id', $settings['openai_organization_id'] ?? '') }}"
														placeholder="org-...">
												</div>
												<button type="button" class="btn btn-outline-primary btn-sm w-100 btn-test-ai" data-provider="openai">
													<i class="bx bx-plug me-1"></i> Test OpenAI Connection
												</button>
												<div class="small mt-2" id="ai_status_openai"></div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="mt-2">
						<button type="submit" class="btn btn-primary me-2">Save changes</button>
					</div>

				</div>
			</form>
		</div>
	</div>
@endsection
@section('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
	const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
	const testEndpoint = "{{ route('admin-settings-ai-test') }}";

	// Preserve active tab across saves & refreshes
	const tabStorageKey = 'admin_settings_active_tab';
	const targetHash = window.location.hash || sessionStorage.getItem(tabStorageKey);
	if (targetHash) {
		const trigger = document.querySelector('[data-bs-toggle="tab"][data-bs-target="' + targetHash + '"]');
		if (trigger && typeof bootstrap !== 'undefined') {
			new bootstrap.Tab(trigger).show();
		}
	}
	document.querySelectorAll('[data-bs-toggle="tab"]').forEach(function (tabBtn) {
		tabBtn.addEventListener('shown.bs.tab', function (e) {
			const target = e.target.getAttribute('data-bs-target');
			if (target) {
				sessionStorage.setItem(tabStorageKey, target);
			}
		});
	});

	// Toggle API key visibility
	document.querySelectorAll('.toggle-ai-secret').forEach(function (btn) {
		btn.addEventListener('click', function () {
			const input = document.getElementById(this.getAttribute('data-target'));
			if (!input) return;
			const isPwd = input.type === 'password';
			input.type = isPwd ? 'text' : 'password';
			const icon = this.querySelector('i');
			if (icon) icon.className = isPwd ? 'bx bx-hide' : 'bx bx-show';
		});
	});

	// Test individual AI API connection
	document.querySelectorAll('.btn-test-ai').forEach(function (btn) {
		btn.addEventListener('click', async function () {
			const provider = this.getAttribute('data-provider');
			const statusEl = document.getElementById('ai_status_' + provider);
			const badgeEl = document.getElementById('ai_badge_' + provider);
			const keyInput = document.getElementById(provider + '_api_key');
			const modelInput = document.getElementById(provider + '_model');
			const orgInput = document.getElementById('openai_organization_id');

			this.disabled = true;
			if (statusEl) statusEl.innerHTML = '<span class="text-info">Testing connection...</span>';

			try {
				const res = await fetch(testEndpoint, {
					method: 'POST',
					headers: {
						'Content-Type': 'application/json',
						'Accept': 'application/json',
						'X-CSRF-TOKEN': csrfToken
					},
					body: JSON.stringify({
						provider: provider,
						api_key: keyInput ? keyInput.value : '',
						model: modelInput ? modelInput.value : '',
						organization_id: provider === 'openai' && orgInput ? orgInput.value : ''
					})
				});
				const data = await res.json();
				if (statusEl) {
					statusEl.textContent = '';
					const span = document.createElement('span');
					span.className = data.ok ? 'text-success' : 'text-danger';
					const icon = document.createElement('i');
					icon.className = data.ok ? 'bx bx-check-circle me-1' : 'bx bx-error-circle me-1';
					span.appendChild(icon);
					span.appendChild(document.createTextNode(data.message || (data.ok ? 'Connected.' : 'Connection failed.')));
					statusEl.appendChild(span);
				}
				if (badgeEl && data.ok) {
					badgeEl.className = 'badge bg-label-success';
					badgeEl.textContent = 'Connected';
				}
			} catch (err) {
				if (statusEl) {
					statusEl.textContent = '';
					const span = document.createElement('span');
					span.className = 'text-danger';
					span.textContent = 'Request failed: ' + err.message;
					statusEl.appendChild(span);
				}
			} finally {
				this.disabled = false;
			}
		});
	});
});
</script>
@endsection