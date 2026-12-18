@extends('layouts.webinar')
    @section('content')
    <section class="webinar-section blog-item-post banner-pagelanding" style="background-image: url('/assets/frontend/images/accounting/banner-img-ai-accounting.webp');">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-lg-7 text-center">
                    <div class="my-4">
                        <h1 class="mb-4">79.23% of Accounting Tasks Are Becoming Automated Are You Ready?</h1>
                        <p class="text-white fw-light mb-1">Master AI Tools That Can Reduce Your Workload By 50–80% &amp; Make You 2–3× More Efficient</p>
                        <div class="countdown-wrapper">
                            <div class="event-info">
                                📅 22th March (Sunday) | ⏰ 10:30 AM – 12:30 PM
                            </div>
                        </div>

                        <h4 class="bg-white text-center rounded-4 mt-4 blink-text">
                            Delivered Live by Experienced CA Expert
                        </h4>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="webinar-content modal-body">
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
                            <div class="alert alert-success">
                                {{ session()->get('message') }}
                            </div>
                        @endif
                        <h2 class="mb-3">Enroll Now to Secure Your Spot in This Exclusive Webinar!</h2>
                        <p class="mb-4">Don't miss out on this opportunity to learn how AI</p>
                        <form action="{{ route('submit-webinar') }}" method="POST" id="webinarForm">
                            @csrf
                            <div class="mb-3">
                                <input type="text" name="consumer[name]" class="form-control" placeholder="Your Name" required/>
                            </div>
                            <div class="mb-3">
                                <input type="email" name="consumer[email]" class="form-control" placeholder="Your Email" required/>
                            </div>
                            <div class="mb-3">
                                <input type="text" name="consumer[phone]" class="form-control" placeholder="Your Phone Number" required/>
                            </div>
                            <div class="mb-3">
                                <input type="text" name="consumer[pincode]" class="form-control" placeholder="Your Pincode" required/>
                            </div>
                            <div class="nws-button text-center white text-capitalize">
                                <button class="submit_classroom_lead_generation_form form_step_1" type="submit">Register Now <i class="fas fa-arrow-right"> </i> </button> 
                            </div>
                        </form>
                    </div>
                </div>
                
            </div>
        </div>
    </section>
    @endsection
@section('script')
@endsection