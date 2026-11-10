<header>
    <nav class="navbar navbar-dark bg-dark">

        <div class="container-fluid">

            <a class="navbar-brand" href="/">HIRELOOP</a>

            <div class="navbar-nav flex-row gap-3">

                <a class="nav-link" href="/">Annonces</a>

            @guest

                <a class="nav-link" href="/login">Profil</a>

            @endguest

                @auth

                    @if (Auth::user()->role === \App\Enums\UserRole::CANDIDATE)
                        <a class="nav-link" href="{{ route("candidate.dashboard") }}">Profil</a>

                    @elseif (Auth::user()->role === \App\Enums\UserRole:: RECRUITER)
                        <a class="nav-link" href="{{ route("recruiter.dashboard")}}">Profil</a>

                    @elseif (Auth::user()->role === \App\Enums\UserRole::ADMIN)
                        <a class="nav-link" href="{{ route("admin.dashboard") }}">Profil</a>

                    @endif

                @endauth

            @guest

                <a class="btn btn-primary rounded-3" href="/login">Connexion</a>

            @endguest

            @auth

                <form method="post" action="/logout">

                    @csrf

                    <button type="submit" class="btn btn-primary rounded-3">
                        Déconnexion
                    </button>

                </form>

                @endauth

            </div>

        </div>

    </nav>

</header>