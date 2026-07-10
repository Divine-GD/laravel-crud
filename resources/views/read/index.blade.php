<x-layout>
    <h1>Reading Items</h1>
    <p>{{ $greetings }}</p>
    <ul>
      @foreach ($readTypes as $readType)
        <li>
          <h1>{{ $readType['Type'] }}</h1>
          <a href="read/{{ $readType['Id'] }}">
            {{ $readType['Description'] }}  
          </a>
        </li>
      @endforeach
    </ul>
</x-layout>