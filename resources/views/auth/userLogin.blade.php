<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-5">
    <div class="row justify-content-center ">
        <div class="col-md-6 border border-primary rounded p-4">

            <h1 class="mb-4 text-center">Login Your Account</h1>

            @if (session('success'))
                <div class="alert alert-danger" id="set">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ url('login') }}" method="post">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-Info  fw-normal">Submit</button>
                </div>
            </form>
            <div class="text-center fw-bold mb-1">
                If you have no account
            </div>
            <div class="d-grid text-center">
                <a href="{{ url('/register') }}" class="btn btn-outline-secondary">Register</a>
            </div>

        </div>
    </div>
</div>

<script>
    function set() {
        const set = document.getElementById('set');
        if (set) {
            set.style.display = 'none';
        }
    }
    setTimeout(set, 3000);
</script>