<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">



<div class="container mt-4 ">


    @if (session('success'))
        <div id="set" class="alert alert-success fw-bold text-center" role="alert">
            {{ session('success') }}
        </div>
    @endif
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="{{ url('dashboards') }}" class="btn  btn-warning ">
           ← Back To Dashboard
        </a>
        <h1 class="mb-0">Profile List</h1>
        <a href="{{ url('profiles/create') }}" class="btn  btn-success text-light">
            Create Profile
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Id</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Photo</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($profiles as $profile)
                    <tr>
                        <td>{{ $profile->id ?? 'NULL' }}</td>
                        <td>{{ $profile->full_name ?? 'NULL' }}</td>
                        <td>{{ $profile->email ?? 'NULL' }}</td>
                        <td>{{ $profile->phone ?? 'NULL' }}</td>
                        <td>
                            @if ($profile->profile_image)
                                <img src="{{ asset($profile->profile_image) }}" width="60" alt="Profile Image" class="rounded">
                            @else
                                <span class="text-muted">No Image</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ url("profiles/$profile->id") }}" class="btn btn-sm btn-info me-2">Show</a>

                            <form action="{{ url("profiles/$profile->id") }}" method="post" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are You Sure? You Want To Delete Data!')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-between">
        <div class="d-flex justify-content-center mt-3 text-first">
            {{ $profiles->links('pagination::bootstrap-5') }}
        </div>
        <div class="mt-4 ">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger text-light btn-outline-dark">Logout</button>
            </form>
        </div>
    </div>

</div>

<script>

    setTimeout(() => {
        const alert = document.getElementById('set');
        if (alert) {
            alert.style.display = 'none';

        }
    }, 3000);
</script>