@extends('frontend.layouts.main')
@section('content')

<section class="contact-section ">
    <div class="container">


        <div class="section-title">
            <h3> تواصل معنا</h3>
            <p>   {{$setting->contact_us_text}} </p>
        </div>


        <div class="row g-4 align-items-stretch">

            <!-- Contact Info -->
            <div class="col-lg-5">
                <div class="contact-info h-100">

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <h6>البريد الإلكتروني</h6>
                            <p>{{$setting->email}}</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <h6>الهاتف</h6>
                            <p>{{$setting->phone}}</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <h6>الموقع</h6>
                            <p>{{$setting->address}}</p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="contact-form">
                    <form action="{{route('frontend.contact.store')}}" method="post">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <input type="text" class="form-control" placeholder="الاسم الكامل" name="name">
                            </div>
                            <div class="col-md-6 mb-3">
                                <input type="email" class="form-control" placeholder="البريد الإلكتروني" name="email">
                            </div>
                        </div>

                        <div class="mb-3">
                            <input type="text" class="form-control" placeholder="الموضوع" name="subject">
                        </div>

                        <div class="mb-3">
                            <textarea class="form-control" rows="5" placeholder="اكتب رسالتك هنا..." name="message"></textarea>
                        </div>

                        <button type="submit" class="btn contact-btn">
                            إرسال الرسالة
                        </button>

                    </form>
                </div>
            </div>

        </div>

    </div>
</section>
@endsection
