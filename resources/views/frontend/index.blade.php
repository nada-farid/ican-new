@extends('frontend.layouts.main')
@section('content')
<!---slider--->
<div class="swiper hero-slider">

    <div class="swiper-wrapper">

        @foreach($sliders as $slider)

        <!-- Slide 1 -->
        <div class="swiper-slide">
            <img src="{{ $slider->image->first()['url'] ?? '' }}" alt="{{ $slider->image->first()['name'] ?? '' }}">
            <div class="slide-overlay"></div>

            <div class="slide-content">
                <h1> {{$slider->title}}</h1>
                <P>{{$slider->description}} </p>

                <a href="{{$slider->button_1_link}}" class="btn btn-main text-white">{{$slider->button_1_text}}</a>
                <a href="{{$slider->button_2_link}}" class="btn btn-outline-light">{{$slider->button_2_text}}</a>
            </div>
        </div>
        @endforeach

    </div>

    <!-- Pagination -->
    <div class="swiper-pagination"></div>

    <!-- Arrows -->
    <div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div>

    <!-- Wave SVG -->
    <div class="wave">
        <img src="{{asset('frontend/assets/images/slider-bg.svg')}}">
    </div>

</div>




<!------intoduction------>
<section class="intro text-center">
    <div class="container">

        <div class="intro-top">
            <p>
                {{$setting->home_short_description}}
            </p>
        </div>
        <div class="intro-serv mt-4">
            <h3>هذه المنصة لك إذا كنت:</h3>
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="intro-serv-b d-flex justify-content-center align-items-center">
                        <div class="icon"> <img src="{{asset('frontend/assets/images/about-icon-1.png')}}"></div>
                        فردًا يرعى أحد والديه
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="intro-serv-b d-flex justify-content-center align-items-center">
                        <div class="icon"> <img src="{{asset('frontend/assets/images/about-icon-2.png')}}"></div>
                        أم / أب ترعى طفلًا ذوي الاحتياجات الخاصة
                    </div>
                </div>


                <div class="col-md-4">
                    <div class="intro-serv-b d-flex justify-content-center align-items-center exc">
                        <div class="icon"> <img src="{{asset('frontend/assets/images/about-icon-3.png')}}"></div>
                        زوج / زوجة في رعاية طويلة الأمد
                    </div>
                </div>
            </div>

        </div>

        <p>نحن ليس منصة طبية / جهة علاجية / استشارات صحية </p>
    </div>

</section>

<!------about------>
<section class="h-about">
    <div class="container">
        <div class="row">
            <div class="col-md-5">
                <div class="h-about-pic">
                    <div class="h-about-pic1">
                        <img src="{{$setting->home_about_pic_1->first('url') ?? asset('frontend/assets/images/about-main-pic1.png')}}">
                    </div>

                    <div class="h-about-pic2">
                        <img src="{{$setting->home_about_pic_2->first('url') ?? asset('frontend/assets/images/about-main-pic2.png')}}">
                    </div>


                </div>
            </div>

            <div class="col-md-7">
                <h3>الرعاية لا تُرهق الجسد فقط… بل النفس أيضًا</h3>
                <p>مقدمو الرعاية يعيشون تجربة طويلة في صمت، بين الإرهاق، العزلة، وغياب من يفهمهم.</p>
                <ul>
                    @foreach($care as $item)


                    <li class="d-flex ">
                        <div class="icon"><img src="{{ $item->icon->first()['url'] ?? '' }}"></div>
                        <div class="content">
                            <h5>{{$item->title}}</h4>
                                <p>{{$item->description}}</p>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>

<!------about------>


<!--------ماذا يقدم --------------->
<section class="section-ican">
    <div class="container">
        <h2>ماذا يقدّم ICan؟</h2>

        <div class="ican-items">
            @foreach($offers as $offer)


            <div class="ican-item">
                <div class="ican-icon">
                    <img src="{{ $offer->icon->first()['url'] ?? '' }}"> </div>
                <h4>{{$offer->title}} </h4>
                <p>{{$offer->description}}</p>
            </div>
            <div class="ican-divider">
                <img src="{{asset('frontend/assets/images/divider.png')}}" alt="divider" />
            </div>
            @endforeach
        </div>
    </div>
</section>






<!---------stories------------->

<section>


    <div class="section-title text-center">
        <h2>قصص من الواقع </h2>
        <p>قـصص من يرعــــون… بصمــت</p>
    </div>

    <div class="container">
        <div class="swiper testimonial-swiper">

            <div class="swiper-wrapper">

                <!-- Card 1 -->
                @foreach($stories as $story)


                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <img src="{{$story->image->first()['url'] ?? ''}}" alt="">
                        <div class="card-body">

                            <p>
                                {{Str::limit($story->title, 120 , '...')}}
                            </p>
                            <button class="read-btn">اقرأ التجربة</button>
                        </div>
                    </div>
                </div>
                @endforeach



            </div>

            <div class="swiper-button-next-testimonial"></div>
            <div class="swiper-button-prev-testimonial"></div>

        </div>
    </div>
</section>


<!---------stories------------->

<!---------honors------------->
<!-- Wave SVG -->

<section class="honor-ican text-center">
    <div class="wave2">
        <img src="{{asset('frontend/assets/images/slider-bg.svg')}}">
    </div>
    <div class="container  honors-content position-relative ">
        <div class="honors-pic"> <img src="{{$setting->honor_img->first('url') ?? asset('frontend/assets/images/home-Honoring.png')}}"></div>


        <h3>التكريم في ICan ليس جائزة</h3>
        <p>نكرّم عبر الاعتراف بالتجربة، وتحويلها إلى أثر يساعد غيرك.</p>
        <div class="row">

            <!---------honors-item------------->
            @foreach($honors as $honor)
            <div class="col-md-{{$loop->index+3}}">
                <div class="honor-item d-flex align-items-center">
                    <div class="numb">{{$loop->index+1}}</div>
                     {{$honor->title}}
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!---------honors------------->
 @include('frontend.partials.adv')
@endsection
