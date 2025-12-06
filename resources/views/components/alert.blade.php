<div>
    @props(['type' => 'success', 'message'])
    @php 
        $alertType = match($type) {
            'success' => 'alert-success has-success',
            'error' => 'alert-danger has-danger',
            'warning' => 'alert-warning has-warning',
            default => 'alert-success has-success'
        };
    @endphp

    @if($message)
        <div class="alert {{$alertType}} ">
            {{$message}}
        </div>
    @endif
</div>


{{-- <x-alert type="success" :message="session('success')" /> --}}

{{-- 

--}}