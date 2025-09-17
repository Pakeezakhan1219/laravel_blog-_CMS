<x-home-master>
    @section('content')
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h1 class="mb-4 text-center">Our Services</h1>
                        <p class="lead text-center">What we offer to our community</p>
                        <hr>

                        <div class="row text-center">
                            <div class="col-md-4 mb-4">
                                <h5>📝 Blogging</h5>
                                <p>Share your thoughts, tutorials, and stories with a supportive audience.</p>
                            </div>
                            <div class="col-md-4 mb-4">
                                <h5>💬 Community</h5>
                                <p>Engage with other readers and writers through comments and discussions.</p>
                            </div>
                            <div class="col-md-4 mb-4">
                                <h5>📚 Learning</h5>
                                <p>Access guides, resources, and knowledge shared by passionate contributors.</p>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <a href="{{ route('dashboard') }}" class="btn btn-primary">Back to Home</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection
</x-home-master>
