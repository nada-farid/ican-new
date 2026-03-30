<!------adv------>
<section class="adv ">
    <div class="container">
        <div class="row d-flex align-items-center">
            <div class="col-md-6">
                {!! $setting->home_footer !!}
            </div>
            <div class="col-md-6">
                <div class="adv-pic">
                    <img src="{{$setting->home_adv->first('url')  ?? asset('frontend/assets/images/adv.png')}}">
                    <div class="decor"></div>
                </div>
            </div>
        </div>
    </div>
    </div>
</section>
<!------adv------>