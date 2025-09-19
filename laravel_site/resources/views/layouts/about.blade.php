<!DOCTYPE html>
<html>
<head>
    <title>About Us - {{ $siteName }}</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
@include('components.header')

<div class="container">
    <h1>About Us</h1>

    <h2>{{ $siteName }}</h2>
    <p>{{ $description }}</p>

    <h3>Our Mission</h3>
    <p>{{ $missionStatement }}</p>

    <h3>Our Team</h3>
    <ul>
        @foreach ($teamMembers as $member)
            <li>{{ $member['name'] }} - {{ $member['role'] }}</li>
        @endforeach
    </ul>
</div>
</body>
</html>
