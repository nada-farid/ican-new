@extends('frontend.layouts.main')

@php
  $activeTab = 'stories';
  if ($errors->has('title') || $errors->has('description')) {
      $activeTab = 'write';
  } elseif ($errors->has('message')) {
      $activeTab = 'contact';
  }
@endphp

@section('content')
<div class="profile-wrapper">
  <div class="profile-header">
    <i class="fa-solid fa-user-circle"></i>
    <h2>هلا {{ $user->name }}</h2>
    <p>مساحة آمنة لمشاركة تجربتك 🤍</p>
    <form action="{{ route('logout') }}" method="POST" class="mt-3 mb-0">
      @csrf
      <button type="submit" class="btn btn-sm text-white border-0" style="background: rgba(255,255,255,0.2); border-radius: 20px; padding: 8px 18px;">
        <i class="fa-solid fa-right-from-bracket me-1"></i> تسجيل الخروج
      </button>
    </form>
  </div>

  <div class="tabs" role="tablist">
    <div role="tab" tabindex="0" class="tab-btn {{ $activeTab === 'stories' ? 'active' : '' }}" data-tab="stories" aria-selected="{{ $activeTab === 'stories' ? 'true' : 'false' }}">
      <i class="fa-solid fa-book-open"></i> قصصي
    </div>
    <div role="tab" tabindex="0" class="tab-btn {{ $activeTab === 'write' ? 'active' : '' }}" data-tab="write" aria-selected="{{ $activeTab === 'write' ? 'true' : 'false' }}">
      <i class="fa-solid fa-pen"></i> اكتب قصة
    </div>
    <div role="tab" tabindex="0" class="tab-btn {{ $activeTab === 'messages' ? 'active' : '' }}" data-tab="messages" aria-selected="{{ $activeTab === 'messages' ? 'true' : 'false' }}">
      <i class="fa-solid fa-envelope"></i> رسائل الإدارة
    </div>
    <div role="tab" tabindex="0" class="tab-btn {{ $activeTab === 'contact' ? 'active' : '' }}" data-tab="contact" aria-selected="{{ $activeTab === 'contact' ? 'true' : 'false' }}">
      <i class="fa-solid fa-paper-plane"></i> تواصل
    </div>
  </div>

  <div id="stories" role="tabpanel" class="tab-content {{ $activeTab === 'stories' ? 'active' : '' }}">
    <div class="support-note">
      كل تجربة تُشارك هنا قد تمنح أملاً لشخص آخر 🌿
    </div>

    @forelse ($stories as $story)
      <div class="story-card">
        <h4>{{ $story->title }}</h4>
        <p>{{ \Illuminate\Support\Str::limit(strip_tags($story->description), 220) }}</p>
        @if(filled($story->admin_reply))
          <div class="comment">
            💬 الإدارة: {{ $story->admin_reply }}
          </div>
        @endif
      </div>
    @empty
      <div class="support-note">لم تنشر أي قصة بعد — شارك تجربتك من تبويب «اكتب قصة».</div>
    @endforelse
  </div>

  <div id="write" role="tabpanel" class="tab-content {{ $activeTab === 'write' ? 'active' : '' }}">
    <div class="support-note">
      اكتب بحرية... هذه مساحة آمنة بدون أحكام.
    </div>

    <form method="POST" action="{{ route('frontend.account.story.store') }}">
      @csrf
      <input type="text" name="title" value="{{ old('title') }}" placeholder="عنوان القصة" required>
      @error('title')
        <div class="text-danger small mb-2">{{ $message }}</div>
      @enderror
      <textarea name="description" rows="5" placeholder="اكتب تجربتك هنا..." required>{{ old('description') }}</textarea>
      @error('description')
        <div class="text-danger small mb-2">{{ $message }}</div>
      @enderror
      <button type="submit">نشر القصة</button>
    </form>
  </div>

  <div id="messages" role="tabpanel" class="tab-content {{ $activeTab === 'messages' ? 'active' : '' }}">
    <div class="support-note mb-3">
      رسائل من فريق ICAN تجاهك — تظهر هنا عندما يرد عليك أحد من الإدارة في المحادثات الداخلية.
    </div>
    @forelse ($adminMessages as $msg)
      <div class="message-card">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2 small" style="color: var(--muted-primary, #666);">
          <span>{{ $msg->created_at?->format('Y-m-d H:i') }}</span>
          @if(filled($msg->conversation?->subject))
            <span class="text-end">{{ $msg->conversation->subject }}</span>
          @endif
        </div>
        <p class="mb-2" style="white-space: pre-wrap;">{{ $msg->body }}</p>
        <div class="comment mb-0">
          💬 من الإدارة: {{ $msg->user?->name ?? 'ICAN' }}
        </div>
      </div>
    @empty
      <div class="support-note">لا توجد رسائل من الإدارة بعد. عندما يتواصل معك الفريق عبر نظام الرسائل، ستظهر هنا.</div>
    @endforelse
  </div>

  <div id="contact" role="tabpanel" class="tab-content {{ $activeTab === 'contact' ? 'active' : '' }}">
    <form method="POST" action="{{ route('frontend.account.contact') }}">
      @csrf
      <textarea name="message" rows="4" placeholder="اكتب رسالتك للإدارة..." required>{{ old('message') }}</textarea>
      @error('message')
        <div class="text-danger small mb-2">{{ $message }}</div>
      @enderror
      <button type="submit">إرسال</button>
    </form>
  </div>
</div>
@endsection

@section('scripts')
<script>
(function () {
  function setTab(tabId, btn) {
    document.querySelectorAll('.profile-wrapper .tab-content').forEach(function (el) {
      el.classList.remove('active');
    });
    document.querySelectorAll('.profile-wrapper .tab-btn').forEach(function (el) {
      el.classList.remove('active');
      el.setAttribute('aria-selected', 'false');
    });
    var pane = document.getElementById(tabId);
    if (pane) pane.classList.add('active');
    if (btn) {
      btn.classList.add('active');
      btn.setAttribute('aria-selected', 'true');
    }
  }

  document.querySelectorAll('.profile-wrapper .tab-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      setTab(btn.getAttribute('data-tab'), btn);
    });
    btn.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        setTab(btn.getAttribute('data-tab'), btn);
      }
    });
  });
})();
</script>
@endsection
