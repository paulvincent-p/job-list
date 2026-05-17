<x-layout>
    <h1>Job List</h1>
    <p>These are the available jobs</p>
<ul>
    @foreach ($jobs as $job)
    <li>
         <a href="{{ route('show', ['id' => $loop->index]) }}"><h2>{{ $job['title'] }}</h2></a>
        <p>{{ $job['salary'] }}</p>
        <p>{{ $job['description'] }}</p>
        </li>
    @endforeach
</ul>
</x-layout>