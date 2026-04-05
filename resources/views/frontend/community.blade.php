@extends('frontend.layouts.main')

@section('content')
<section class="forum-cover mt-0 mb-0">
  <div class="cover-inner">
    <h1>مجتمع ICAN</h1>
    <p class="cover-subtitle">مكان لتبادل القصص والمقالات والتواصل مع الأعضاء والمستشارين</p>

    <form class="search-wrapper" method="get" action="{{ route('frontend.community') }}" role="search">
      <input type="text" name="q" value="{{ request('q') }}" placeholder="ابحث عن قصة أو مقال..." autocomplete="off">
      <i class="fas fa-search search-icon"></i>
    </form>
  </div>
</section>

<section class="stats-area mt-0 mb-0">
  @foreach($stats as $stat)
    <div class="stat">
      <h2 data-count="{{ $stat['value'] }}">0</h2>
      <p>{{ $stat['label'] }}</p>
    </div>
  @endforeach
</section>

<section class="forum-layout">
  <div class="content-side">

    <div class="filter-buttons">
      <button type="button" class="active" onclick="filterTable('all', this)">الكل</button>
      <button type="button" onclick="filterTable('story', this)">القصص</button>
      <button type="button" onclick="filterTable('article', this)">المقالات</button>
    </div>

    <div id="forumTable">
      <table>
        <thead>
          <tr>
            <th>العنوان</th>
            <th>التعليقات</th>
            <th class="text-center">النوع</th>
            <th>الكاتب</th>
          </tr>
        </thead>
        <tbody>
          @forelse($stories as $story)
            @php
              $authorName = $story->user->name ?? '—';
              $img = $story->image->first()['thumbnail'] ?? $story->image->first()['url'] ?? null;
              $avatar = $img ?: 'https://ui-avatars.com/api/?name=' . rawurlencode($authorName) . '&background=DF1F5A&color=fff&size=64';
              $plainDesc = strip_tags($story->description ?? '');
            @endphp
            <tr data-type="{{ $story->type }}">
              <td class="title-cell" data-label="العنوان">
                <h5><a href="{{ route('frontend.story', $story) }}">{{ $story->title }}</a></h5>
                <p>
                  {{ Str::limit($plainDesc, 220) }}
                  @if(mb_strlen($plainDesc) > 220)
                    <button type="button" class="details-btn" onclick="showDetails(@js($plainDesc))">....</button>
                  @endif
                </p>
              </td>
              <td class="text-center" data-label="عدد التعليقات">{{ $story->comments_with_body_count }}</td>
              <td data-label="النوع">
                @if($story->type === 'article')
                  <span class="type-badge type-article">مقال</span>
                @else
                  <span class="type-badge type-story">قصة</span>
                @endif
              </td>
              <td class="auther" data-label="الكاتب">
                <img src="{{ $avatar }}" alt="">
                <br /> {{ $authorName }}
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-center py-4">لا توجد نتائج بعد.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{ $stories->links('vendor.pagination.community') }}

    <div class="modal-overlay" id="detailsModal">
      <div class="modal-box">
        <span class="close-modal" onclick="closeModal('detailsModal')">✖</span>
        <p id="detailsText" class="mb-0 text-start" style="white-space: pre-wrap;"></p>
      </div>
    </div>

  </div>

  <div class="sidebar-side">
    <div class="sidebar-widget">
      <a class="action-btn join-btn d-block text-center text-decoration-none" href="{{ route('register') }}">انضم إلى المجتمع</a>
      @auth
        <a class="action-btn post-btn d-block text-center text-decoration-none" href="{{ route('frontend.account') }}">انشر قصتك</a>
      @else
        <a class="action-btn post-btn d-block text-center text-decoration-none" href="{{ route('login') }}">انشر قصتك</a>
      @endauth
    </div>

    <div class="sidebar-widget">
      <h4>أحدث المواضيع</h4>
      <ul class="custom-list">
        @foreach($latestTopics as $topic)
          <li><a href="{{ route('frontend.story', $topic) }}">{{ Str::limit($topic->title, 80) }}</a></li>
        @endforeach
      </ul>
    </div>
  </div>
</section>
@endsection

@section('scripts')
<script>
function filterTable(type, btn){
  document.querySelectorAll('.filter-buttons button').forEach(b=>b.classList.remove('active'));
  btn.classList.add('active');

  document.querySelectorAll('#forumTable tbody tr').forEach(row=>{
    if(row.dataset.type === undefined) return;
    if(type==='all') row.style.display='table-row';
    else row.style.display=row.dataset.type===type?'table-row':'none';
  });
}

function showDetails(text){
  document.getElementById('detailsText').innerText=text;
  document.getElementById('detailsModal').classList.add('active');
}
function closeModal(id){
  document.getElementById(id).classList.remove('active');
}

var detailsModal = document.getElementById('detailsModal');
if (detailsModal) {
  detailsModal.addEventListener('click', function(e){
    if(e.target===this) this.classList.remove('active');
  });
}

document.querySelectorAll('.stats-area [data-count]').forEach(counter=>{
  var update=function(){
    var target=+counter.getAttribute('data-count');
    var count=+counter.innerText;
    var inc=target/100||0;
    if(count<target){
      counter.innerText=Math.ceil(count+inc);
      setTimeout(update,20);
    }else{
      counter.innerText=target;
    }
  };
  update();
});
</script>
@endsection
