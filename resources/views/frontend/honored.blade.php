@extends('frontend.layouts.main')
@section('content')

<!------about------>
<section class="top-section text-center text-md-start">

    <div class="container top-content py-5">
        <div class="row">
            <div class="col-md-7">
                <h3 class="display-5 fw-bold">ما هو <span class="highlight">التكريم</span> في ICan؟</h3>
                <p class="lead mt-3">
                    {{$setting->honor_text}}
                </p>
 <button class="btn btn-main mt-3">اكتشف أكثر</button>
            </div>
            <div class="col-md-5">
                <div class="adv-pic">
                    <img src="{{$setting->honor_img->first('url') ?? asset('frontend/assets/images/home-Honoring.png')}}">
                    <div class="decor"></div>
                </div>
            </div>
        </div>

    </div>
</section>



<!-- Goals Section -->
<section class="pb-5">
    <div class="container">

        <div class="section-title text-center">
            <h2>ثانيًا: لماذا نُكرّم؟ (الهدف الحقيقي)</h2>
            <p>التكريم في ICan له 3 أهداف أساسية </p>
        </div>

        <div class="row g-4">
            @foreach($honorObjectives as $honorObjective)
            <div class="col-md-4">
                <div class="goal-card">
                    <img src="{{$honorObjective->image->first('url') ?? asset('frontend/assets/images/home-Honoring.png')}}" alt="{{$honorObjective->title}}">
                    <div class="goal-number">{{$loop->index+1}}</div>
                    <h5 class="mt-3 fw-bold">{{$honorObjective->title}}</h5>
                    <ul>
                        @foreach(explode('|', $honorObjective->description) as $description)
                        <li>{{$description}}</li>
                        @endforeach
                    </ul>
                </div>
            </div>

            @endforeach
        </div>
    </div>
</section>

<!-- CTA -->
<section class="text-center py-5 mb-0 bg-white">
    <div class="container">
        <h4 class="fw-bold mb-3">التكريم ليس نهاية… بل بداية تأثير</h4>
        <button class="btn btn-main">انضم إلى التجربة</button>
    </div>
</section>


<!------number------>

<section class="honor-section mt-0 mb-0">

    <div class="overlay"></div>

    <div class="container content-wrapper">

        <div class="text-center mb-5">
            <h2 class="section-title">نظام التكريم في ICan</h2>
            <p class="section-subtitle">
                التكريم ليس احتفالًا… بل مسار إنساني بثلاث مراحل متدرجة
            </p>
        </div>

        <div class="row g-4">

            @foreach($honorSystems as $honorSystem)
            <div class="col-lg-4">
                <div class="honor-card">
                    <span class="level-number">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <h5>{{ $honorSystem->title }}</h5>
                    <ul>
                        @if($honorSystem->description)
                            @foreach(explode('|', $honorSystem->description) as $line)
                                <li>{{ trim($line) }}</li>
                            @endforeach
                        @endif
                    </ul>
                </div>
            </div>
            @endforeach
        </div>


</section>


<!-- What we don't do -->
<div class="no-do-section mt-5">

    <div class="no-do-header text-center mb-4">
        <h4>ما الذي لا نفعله في ICan</h4>
        <p class="subtitle">لأن التجربة الإنسانية ليست منافسة</p>
    </div>

    <div class="row g-3 text-center">

        @foreach($dontWeDos as $dontWeDo)
        <div class="col-md-3">
            <div class="no-do-item">
                <div class="no-icon">
                    <i class="fa-solid fa-trophy"></i>
                </div>
                <span>{{$dontWeDo->title}}</span>
            </div>
        </div>
        @endforeach




    </div>

    <div class="closing-line mt-4 text-center">
        نحن نحمي التجربة… ولا نحولها إلى منافسة.
    </div>

</div>
@endsection