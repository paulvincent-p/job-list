<x-layout>
    <h1>{{ $job['title'] }}</h1>
    <p>{{ $job['salary'] }}</p>
    <p>{{ $job['description'] }}</p>
   
     <a href="{{ route('jobs') }}">Back to job list</a>
</x-layout>