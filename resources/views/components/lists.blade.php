<link rel="stylesheet" href="{{ asset('css/layout.css') }}">
@props([
    'CreateType' => []
])
<li @class([ 'list-card', ])>
  <h1>{{ $CreateType['Type'] }}</h1> 
  <a href="{{ url($CreateType['Link']) }}">
    {{ $CreateType['Description'] }}
  </a>
  {{ $slot }}
</li>