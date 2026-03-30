@extends('frontend.layouts.main')
@section('content')
<!------about------>
<section class="h-about">
    <div class="container">
        <div class="row">
            <div class="col-md-5">
                <div class="h-about-pic">
                    <div class="h-about-pic1">
                        <img src="{{$setting->home_about_pic_1->first('url') ?? asset('frontend/assets/images/about-main-pic4.png')}}">
                    </div>

                    <div class="h-about-pic2">
                        <img src="{{$setting->home_about_pic_1->first('url') ?? asset('frontend/assets/images/about-main-pic3.png')}}">
                    </div>


                </div>



            </div>
            <div class="col-md-7">
                {!! $setting->about_description !!}
            </div>
        </div>
    </div>
</section>

<!------about------>
<section class="inside-about">
    <div class="container">
        <div class="row align-items-stretch">
            <div class="col-md-4  d-flex">
                <div class="vision about-card vision text-center w-100">
                    <div class="icon"><img src="{{asset('frontend/assets/images/vision.png')}}"></div>
                    <p>{{$setting->vision}}</p>
                </div>
            </div>
            <div class="col-md-4 d-flex">
                <div class="mission about-card vision text-center w-100">
                    <div class="icon"><img src="{{asset('frontend/assets/images/mission.png')}}"></div>
                    <p>{{$setting->mission}}</p>
                </div>
            </div>

            <div class="col-md-4 d-flex">
                <div class="target about-card vision text-center w-100">
                    <div class="icon"><img src="{{asset('frontend/assets/images/targets.png')}}"></div>

                    <p>
                        {{$setting->message}}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>



<!------number------>
<section class="stats-elegant ">
    <div class="container">
        <div class="section-title color-white mb-0 text-center">
            <h2>ICAN في ارقام</h2>
            <p>{{$setting->number_text}}</p>
        </div>

        <div class="row text-center">
            @for($i = 1; $i <= 4; $i++)
             <div class="col-md-3 col-6 stat-col">
                <div class="stat-box">
                    <div class="stat-icon">
                        <i class="{{$setting->{'counter_'.$i.'_icon'} }}"></i>
                    </div>
                    <div class="counter-bg">
                        <h2 class="counter" data-target="{{ $setting->{'counter_'.$i.'_value'} }}">0</h2>
                    </div>
                    <span>{{ $setting->{'counter_'.$i.'_text'} }}</span>
                </div>
                </div>
                @endfor
        </div>
</section>
@include('frontend.partials.adv')
@endsection
