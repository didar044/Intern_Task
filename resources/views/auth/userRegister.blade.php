<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container min-vh-100 d-flex align-items-center justify-content-center bg-light">
    <div class="col-md-6">

        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-5">
               
                <div class="mb-4 text-center">
                    <h2 class="fw-semibold text-dark">Create Your Account</h2>
                </div>



                <form action="{{ url('usercreate') }}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password"
                            class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Retype Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                        @error('confirmed')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid">
                        <button type="submit" onclick="return confirm('Are you Sure?')"
                            class="btn btn-success fw-bold">
                            Submit
                        </button>
                    </div>

                </form>

                <div class=" d-grid">
                    <a href="{{ url('loginpage') }}" class="btn btn-outline-secondary">← Back</a>
                </div>

            </div>
        </div>

    </div>
</div>