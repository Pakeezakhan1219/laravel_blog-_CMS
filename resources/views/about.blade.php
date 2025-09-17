<x-home-master>
    @section('content')
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h1 class="mb-4 text-center">About Us</h1>
                        <p class="lead text-center">
                            Welcome to our blog community! 🌍
                        </p>
                        <hr>
                        <p>
                            This platform is built for sharing thoughts, ideas, tutorials, and stories. 
                            Whether you are here to read inspiring posts, share your own experiences, 
                            or connect with like-minded people, you’ll find a welcoming space.
                        </p>
                        <p>
                            Our mission is simple: to encourage learning, creativity, and knowledge-sharing. 
                            Every member can contribute by writing posts and engaging with others in the 
                            comments section.
                        </p>
                        <p>
                            If you’re new here, we encourage you to create an account, set up your profile, 
                            and start your blogging journey today 🚀
                        </p>

                        <div class="text-center mt-4">
                            <a href="{{ route('register') }}" class="btn btn-primary me-2">Join Now</a>
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Back to Home</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection
</x-home-master>
