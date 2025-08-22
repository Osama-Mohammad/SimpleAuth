<style>
    /* Navbar styling */
    .navbar {
        background-color: #3490dc;
        /* Blue background */
        padding: 0.8rem 1rem;
    }

    .navbar .nav-link {
        color: white !important;
        font-weight: 500;
        margin-right: 1rem;
        transition: color 0.3s;
    }

    .navbar .nav-link:hover {
        color: #ffdd57 !important;
        /* Highlight on hover */
    }

    /* Logout button styling */
    .navbar form button {
        background-color: #ff4d4f;
        color: white;
        border: none;
        padding: 5px 12px;
        border-radius: 5px;
        cursor: pointer;
        font-weight: 500;
        transition: background-color 0.3s;
    }

    .navbar form button:hover {
        background-color: #d9363e;
    }

    /* Optional: align logout button with nav items */
    .navbar-nav {
        align-items: center;
    }

    .navbar-nav li {
        display: flex;
        align-items: center;
    }
</style>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register_page') }}">Register</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login_page') }}">Login</a>
                    </li>
                @endguest
                @auth
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-flex ms-2">
                            @csrf
                            <button type="submit">Logout</button>
                        </form>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
