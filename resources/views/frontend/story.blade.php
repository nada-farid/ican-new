@extends('frontend.layouts.main')

@section('content')

@php
  $published = $story->getRawOriginal('created_at')
    ? \Illuminate\Support\Carbon::parse($story->getRawOriginal('created_at'))
    : null;
@endphp

<div class="story-wrapper">

  <div class="story-header">
    <h1 class="story-title">{{ $story->title }}</h1>

    <div class="story-meta">
      <span><i class="fa-solid fa-user"></i> {{ $story->user?->name }}</span>
      @if($published)
        <span><i class="fa-solid fa-calendar"></i> {{ $published->format('d M Y') }}</span>
      @endif
      <span><i class="fa-solid fa-folder-open"></i> {{ $story->category?->title ?? '—' }}</span>
    </div>
  </div>

  @if($story->image->count())
  <div class="story-image">
    <img src="{{ $story->image->first()['url'] ?? '' }}" class="img-fluid" alt="">
  </div>
  @endif

  <div class="story-body">

    <div class="story-text" id="storyText">
      {!! $story->description !!}
    </div>

    @guest
      <p class="mt-4 small" style="color: var(--muted-primary);">
        <a href="{{ route('login') }}">سجّل الدخول</a> للإعجاب بالقصة أو التعليق أو تسجيل المشاركة.
      </p>
    @else
      <div class="story-actions" id="storyActions" data-story-id="{{ $story->id }}">
        <button type="button" class="story-action-btn" id="btnLike" data-liked="{{ $liked ? '1' : '0' }}">
          <i class="fa-{{ $liked ? 'solid' : 'regular' }} fa-heart"></i>
          <span id="likeLabel">{{ $liked ? 'تم الإعجاب' : 'إعجاب' }}</span>
          (<span id="likesCount">{{ $story->likes_count }}</span>)
        </button>
        <button type="button" class="story-action-btn" id="btnShare" data-shared="{{ $shared ? '1' : '0' }}">
          <i class="fa-solid fa-share-nodes"></i>
          <span id="shareLabel">{{ $shared ? 'تم المشاركة' : 'مشاركة' }}</span>
          (<span id="sharesCount">{{ $story->story_shares_count }}</span>)
        </button>
        <button type="button" class="story-action-btn" data-bs-toggle="modal" data-bs-target="#commentModal">
          <i class="fa-regular fa-comment"></i>
          تعليق (<span id="commentsCount">{{ $story->comments_with_body_count }}</span>)
        </button>
      </div>
    @endguest

    <div id="commentsWrap" class="story-comments-list {{ $story->comments->isEmpty() ? 'd-none' : '' }}">
      <h3 class="h6 mb-3" style="color:var(--primary);">التعليقات</h3>
      <div id="commentsInner">
        @foreach($story->comments as $comment)
          <div class="story-comment-item">
            <strong>{{ $comment->user?->name ?? 'مستخدم' }}</strong>
            <p class="mb-0 mt-1" style="white-space: pre-wrap;">{{ $comment->body }}</p>
          </div>
        @endforeach
      </div>
    </div>

  </div>

</div>

@auth
<div class="modal fade" id="commentModal" tabindex="-1" aria-labelledby="commentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="direction: rtl; text-align: right;">
      <div class="modal-header">
        <h5 class="modal-title" id="commentModalLabel">إضافة تعليق</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
      </div>
      <form id="commentForm">
        <div class="modal-body">
          <textarea name="body" id="commentBody" class="form-control" rows="4" placeholder="اكتب تعليقك..." required maxlength="2000"></textarea>
          <div class="invalid-feedback d-block" id="commentError"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
          <button type="submit" class="btn text-white" style="background:var(--third); border:none;">إرسال</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endauth

@endsection

@auth
@section('scripts')
<script>
(function () {
  var tokenEl = document.querySelector('meta[name="csrf-token"]');
  var token = tokenEl ? tokenEl.getAttribute('content') : '';

  function jsonHeaders() {
    return {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      'X-CSRF-TOKEN': token,
      'X-Requested-With': 'XMLHttpRequest'
    };
  }

  var likeUrl = @json(route('frontend.story.like', $story));
  var shareUrl = @json(route('frontend.story.share', $story));
  var commentUrl = @json(route('frontend.story.comment', $story));

  var btnLike = document.getElementById('btnLike');
  if (btnLike) {
    btnLike.addEventListener('click', function () {
      fetch(likeUrl, { method: 'POST', headers: jsonHeaders(), credentials: 'same-origin', body: '{}' })
        .then(function (r) { return r.json(); })
        .then(function (data) {
          document.getElementById('likesCount').textContent = data.likes_count;
          var liked = data.liked;
          btnLike.querySelector('i').className = liked ? 'fa-solid fa-heart' : 'fa-regular fa-heart';
          document.getElementById('likeLabel').textContent = liked ? 'تم الإعجاب' : 'إعجاب';
        })
        .catch(function () { alert('تعذّر تنفيذ الإعجاب.'); });
    });
  }

  var btnShare = document.getElementById('btnShare');
  if (btnShare) {
    btnShare.addEventListener('click', function () {
      fetch(shareUrl, { method: 'POST', headers: jsonHeaders(), credentials: 'same-origin', body: '{}' })
        .then(function (r) { return r.json(); })
        .then(function (data) {
          document.getElementById('sharesCount').textContent = data.shares_count;
          var shared = data.shared;
          document.getElementById('shareLabel').textContent = shared ? 'تم المشاركة' : 'مشاركة';
          if (shared && navigator.share) {
            navigator.share({
              title: @json($story->title),
              url: window.location.href
            }).catch(function () {});
          } else if (shared && navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(window.location.href).catch(function () {});
          }
        })
        .catch(function () { alert('تعذّر تسجيل المشاركة.'); });
    });
  }

  var commentForm = document.getElementById('commentForm');
  var commentModalEl = document.getElementById('commentModal');
  if (commentForm) {
    commentForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var bodyInput = document.getElementById('commentBody');
      var errEl = document.getElementById('commentError');
      errEl.textContent = '';
      fetch(commentUrl, {
        method: 'POST',
        headers: jsonHeaders(),
        credentials: 'same-origin',
        body: JSON.stringify({ body: bodyInput.value })
      })
        .then(function (r) {
          if (r.status === 422) {
            return r.json().then(function (d) { throw d; });
          }
          if (!r.ok) throw new Error('err');
          return r.json();
        })
        .then(function (data) {
          document.getElementById('commentsCount').textContent = data.comments_count;
          var wrap = document.getElementById('commentsWrap');
          var inner = document.getElementById('commentsInner');
          if (wrap) wrap.classList.remove('d-none');
          if (inner && data.comment) {
            var div = document.createElement('div');
            div.className = 'story-comment-item';
            div.innerHTML = '<strong></strong><p class="mb-0 mt-1" style="white-space: pre-wrap;"></p>';
            div.querySelector('strong').textContent = data.comment.user_name || '';
            div.querySelector('p').textContent = data.comment.body;
            inner.appendChild(div);
          }
          bodyInput.value = '';
          if (commentModalEl && typeof bootstrap !== 'undefined') {
            var inst = bootstrap.Modal.getInstance(commentModalEl) || new bootstrap.Modal(commentModalEl);
            inst.hide();
          }
        })
        .catch(function (err) {
          if (err && err.errors && err.errors.body) {
            errEl.textContent = err.errors.body[0];
          } else {
            errEl.textContent = 'تعذّر إرسال التعليق.';
          }
        });
    });
  }
})();
</script>
@endsection
@endauth
