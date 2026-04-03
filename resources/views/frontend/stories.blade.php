@extends('frontend.layouts.main')
@section('content')

<!---------stories------------->

<section>


    <div class="section-title">
        <h2>قصص من الواقع </h2>
        <p>قـصص من يرعــــون… بصمــت</p>
    </div>

    <div class="container">
        <div class="row">
            <!-- Card 1 -->
            @foreach($stories as $story)
            <div class="col-md-3 @if($loop->index > 3) mt-4 @endif">

                @include('frontend.partials.componets.story-card', ['story' => $story])
            </div>
            @endforeach
            <!-- Card 2 -->




        </div>
    </div>

    </div>
    </div>
</section>


<!---------stories------------->
@endsection
