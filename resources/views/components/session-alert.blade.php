@if(session('status'))
    <div class="mb-4">
        <x-alert message="{{ session('status') }}" variant="indigo" role="status" />
    </div>
@endif
