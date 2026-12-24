@props(['ttl'])
@aware(['secondsOnly' => false])

<span {{ $attributes->class(['']) }}  
    x-data='timer({ ttl:{{ $ttl }} , secondsOnly: {{ $secondsOnly ? 'true' : 'false' }} })' 
    x-cloak></span>

@assets
    <script src="{{ asset('vendor/otp/js/otp-timer.js') }}"></script>
@endassets