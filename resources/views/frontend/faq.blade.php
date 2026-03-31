@extends('frontend.layouts.main')
@section('content')

<section class="faq-section py-5">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold faq-title">الأسئلة الشائعة</h2>
        </div>

        <div class="accordion glass-accordion" id="faqAccordion">

            @foreach($fqs as $fq)
            <!-- Item -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{$fq->id}}">

                        <span class="icon-wrapper me-3">
                            <i class="fa-regular fa-circle-question"></i>
                        </span>

                        {{$fq->question}}
                    </button>
                </h2>

                <div id="faq{{$fq->id}}" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        {{$fq->answer}}
                    </div>
                </div>
            </div>
            @endforeach

        </div>

    </div>
</section>
@endsection
