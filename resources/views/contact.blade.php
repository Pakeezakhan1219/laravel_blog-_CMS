<x-home-master>
    @section('content')
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h1 class="mb-4 text-center">Contact Us</h1>
                        <p class="lead text-center">We’d love to hear from you!</p>
                        <hr>

                        <form action="#">
                            <div class="form-group mb-3">
                                <label for="name">Your Name</label>
                                <input type="text" id="name" class="form-control" placeholder="Enter your name">
                            </div>

                            <div class="form-group mb-3">
                                <label for="email">Your Email</label>
                                <input type="email" id="email" class="form-control" placeholder="Enter your email">
                            </div>

                            <div class="form-group mb-3">
                                <label for="message">Your Message</label>
                                <textarea id="message" rows="5" class="form-control" placeholder="Type your message"></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Send Message</button>
                        </form>

                        <hr>
                        <p class="text-center text-muted mt-3">
                            📧 You can also email us directly at 
                            <a href="mailto:support@yourwebsite.com">cms@gmail.com</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection
</x-home-master>
