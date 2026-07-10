<x-layout>
    <h1>Create</h1>
    <p>{{ $greetings }}</p>
    <ul>
        @foreach ($createTypes as $CreateType)
            <x-lists :CreateType="$CreateType" />
        @endforeach
    </ul>
</x-layout>