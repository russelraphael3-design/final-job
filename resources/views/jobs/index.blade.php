<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job-Listing</title>
</head>
<body>
    <p><a href="/">Home</a> | <a href="/jobs">Job Listings</a></p>
    <h1>Job Listings</h1>
    <ul>
        @foreach($jobs as $job)
            <li><a href="{{ route('jobs.show', $job) }}">{{ $job->title }}</a> $ {{ $job->salary }}</li>
        @endforeach
    </ul>
</body>
</html>