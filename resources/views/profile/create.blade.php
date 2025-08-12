<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-4">

    <a href="{{ url('profiles') }}" class="btn btn-Warning mb-3 ">← Back To Profile List</a>

    <div class="card">
        <div class="card-header text-center text-success">
            <h4>Create Profile</h4>
        </div>
   
        <div class="card-body">
            <form action="{{ url('profiles') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">

                    <div class="col-md-6">

                        <div class="mb-3">
                            <label for="full_name" class="form-label">Full Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="full_name" class="form-control" value="{{ old('full_name') }}"
                                required>
                            @error('full_name')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
                            @error('phone')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="profile_image" class="form-label">Photo <span
                                    class="text-danger">*</span></label>
                            <input type="file" name="profile_image" class="form-control" required>
                            @error('profile_image')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
                            <input type="text" name="address" class="form-control" value="{{ old('address') }}"
                                required>
                            @error('address')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>


                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                            @error('email')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="hobbies" class="form-label">Hobbies <span class="text-danger">*</span></label>
                            <input type="text" name="hobbies" class="form-control" value="{{ old('hobbies') }}"
                                required>
                            @error('hobbies')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="date_of_birth" class="form-label">Date Of Birth <span
                                    class="text-danger">*</span></label>
                            <input type="date" name="date_of_birth" class="form-control"
                                value="{{ old('date_of_birth', date('Y-m-d')) }}" required>
                            @error('date_of_birth')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="bio" class="form-label">Bio <span class="text-danger">*</span></label>
                            <textarea name="bio" class="form-control" rows="4" required>{{ old('bio') }}</textarea>
                            @error('bio')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="mt-3 text-center  ">
                    <button type="submit" class="btn btn-success btn-lg">Submit Profile</button> 
                </div>

            </form>
        </div>
    </div>
</div>