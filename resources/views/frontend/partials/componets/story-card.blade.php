   <div class="testimonial-card">
       <img src="{{$story->image->first()['url'] ?? ''}}" alt="">
       <div class="card-body">

           <p>
               {{Str::limit($story->title, 120 , '...')}}
           </p>
           <button class="read-btn" onclick="window.location.href='{{route('frontend.story', $story->id)}}'">اقرأ التجربة</button>
       </div>
   </div>
