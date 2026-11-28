<header class="admin-header">

    <div class="admin-logo">
        <h2>Sumiram Sai Realtors</h2>
    </div>

    <div class="admin-user">

        <span>Welcome, {{ Auth::user()->name }}</span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit">
                Logout
            </button>
        </form>

    </div>

</header>