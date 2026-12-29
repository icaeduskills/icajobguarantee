@php

    $faqData = getFaqsModule($contentMain->model,$contentMain->id);

@endphp

@if($faqData)

<section id="faq" class="faq-section">

    <div class="container">

        <div class="section-title mb45 headline text-center">

            <span class="subtitle text-uppercase">FAQs</span>

            <h2>Frequently<span> Asked Questions</span></h2>

        </div>

        <div class="faq-tab mb45">

            <div class="faq-tab-ques  ul-li">

                @if(count($faqData) > 1)

                <div class="tab-button text-center mb45">

                    <ul class="faq-category-tab">

                        @foreach($faqData as $id => $value)

                            <li rel="faq_category_tab{{ $id }}"> {{ explode('-',$value['name'])[1] }} </li>

                        @endforeach

                    </ul>

                </div>	

                @endif				

                <!-- <div class="tab-container">

                    @foreach($faqData as $id => $faqs)

                    <div id="faq_category_tab{{ $id }}" class="faq-category-tab-content pt35">

                        <div id="accordion" class="panel-group">

                            @foreach($faqs['value'] as $key => $faq)

                            <div class="panel">

                                <div class="panel-title" id="heading_{{ $id }}-{{$key+1}}">

                                    <h3 class="mb-0">

                                        <button class="btn btn-link" data-toggle="collapse" data-target="#collapse_{{ $id }}-{{$key+1}}" aria-controls="collapse_{{ $id }}-{{$key+1}}">

                                            {{ $faq->question }}

                                        </button>

                                    </h3>

                                </div>

                                <div id="collapse_{{ $id }}-{{$key+1}}" class="collapse" aria-labelledby="heading_{{ $id }}-{{$key+1}}" data-parent="#accordion">

                                    <div class="panel-body">

                                        {!! $faq->answer !!}

                                    </div>

                                </div>

                            </div>

                            @endforeach

                        </div>

                    </div>

                @endforeach -->
                    <div class="custom-accordion-wrapper">
                        <div class="container">
                            <div class="custom-accordion-inner">
                                @foreach($faqData as $id => $faqs)
                                    <div id="faq_category_tab{{ $id }}" class="faq-category-tab-content pt35">
                                        <div class="accordion" id="accordion-{{ $loop->index }}">
                                            @foreach($faqs['value'] as $key => $faq)
                                                <div class="accordion-item">
                                                    <h2 class="accordion-header">
                                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $loop->parent->index }}-{{ $key }}" aria-expanded="false" aria-controls="collapse-{{ $loop->parent->index }}-{{ $key }}">
                                                            {{ $faq->question }}
                                                        </button>
                                                    </h2>

                                                    <div id="collapse-{{ $loop->parent->index }}-{{ $key }}" class="accordion-collapse collapse" data-bs-parent="#accordion-{{ $loop->parent->index }}">
                                                        <div class="accordion-body">
                                                            {!! $faq->answer !!}
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>



        <div class="about-btn text-center">

            <div class="genius-btn gradient-bg text-center text-uppercase ul-li-block bold-font">

                <a href="#">Make Question <i class="fas fa-caret-right"></i></a>

            </div>

            <div class="genius-btn gradient-bg text-center text-uppercase ul-li-block bold-font">

                <a href="#">contact us <i class="fas fa-caret-right"></i></a>

            </div>

        </div>

    </div>

</section>



<!-- <div class="custom-accordion-wrapper">
    <div class="container">
        <div class="custom-accordion-inner">

            @foreach($faqData as $id => $faqs)

                <div class="accordion" id="accordion-{{ $loop->index }}">

                    @foreach($faqs['value'] as $key => $faq)

                        <div class="accordion-item">

                            <h2 class="accordion-header">
                                <button
                                    class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#collapse-{{ $loop->parent->index }}-{{ $key }}"
                                    aria-expanded="false"
                                    aria-controls="collapse-{{ $loop->parent->index }}-{{ $key }}">

                                    {{ $faq->question }}

                                </button>
                            </h2>

                            <div
                                id="collapse-{{ $loop->parent->index }}-{{ $key }}"
                                class="accordion-collapse collapse"
                                data-bs-parent="#accordion-{{ $loop->parent->index }}">

                                <div class="accordion-body">
                                    {!! $faq->answer !!}
                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            @endforeach

        </div>
    </div>
</div> -->

@endif