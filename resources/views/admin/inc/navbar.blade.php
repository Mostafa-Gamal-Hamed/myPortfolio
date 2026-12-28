<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-3 border-bottom border-2 border-success">
    <div class="container-fluid d-flex">
        <a class="navbar-brand text-dark fw-bold p-2 rounded" style="background-color: #54e1ad" href="{{ route('admin.dashboard') }}">Dashboard</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="{{ route('admin.about.edit') }}">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Skills</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Projects</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Experience</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Blog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Résumé</a>
                </li>
                <form action="{{ route('logout') }}" method="post">
                    @csrf
                    <button type="submit" class="btn btn-sm text-dark fw-bold p-2 rounded"
                    style="background-color: #54e1ad">Logout</button>
                </form>
            </ul>
        </div>
    </div>
</nav>
