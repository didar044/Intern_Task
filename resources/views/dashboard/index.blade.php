
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<div class="container py-5">

   
    @if (session('success'))
        <div id="set" class="alert alert-success fw-bold  text-center">
            {{ session('success') }}     
        </div>
    @endif

  
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-secondary mb-0">Welcome, {{ $user->name }}</h2>
        <a href="{{ url('profiles') }}" class="btn btn-success">
            View All Profiles
        </a>
    </div>

    <div class="card shadow-sm border-2">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
               
                <p class="mb-2 fs-5 "><strong>User Name:</strong> {{ $user->name }}</p>
                <p class="mb-0 fs-5"><strong>User Email:</strong> {{ $user->email }}</p>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-danger text-light btn-outline-dark">Logout</button>
            </form>
        </div>
    </div>

</div>
<script>
    setTimeout(function(){
        const set=document.getElementById('set');
        if(set){
            set.style.display='none';
        }
    },3000);
</script>


