<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show-Job</title>
</head>
<body>
    <p><a href="/jobs">Job Listings</a> <== Back to Listings</p>
    <h1>{{ $jobListing->title }}</h1>
    <h3>Financial Details</h3>
    <p><strong>Salary:</strong> ${{ $jobListing->salary }}</p>
    
</body>
</html>