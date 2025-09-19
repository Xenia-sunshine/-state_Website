<header class="profile-header">
    <div class="logo">
        <a href="{{ url('/') }}">
            <img src="" alt="{{ config('app.name') }} Logo">
        </a>
    </div>
    <nav class="navigation">
        <ul>
            <li><a href="{{ route('about') }}">About</a></li>
            <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>
    </nav>
</header>
