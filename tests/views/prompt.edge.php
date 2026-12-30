Name: {{ $name }}

{{ $rules }}

{!! $escaper->safeUserInputBlock('body', $body) !!}
