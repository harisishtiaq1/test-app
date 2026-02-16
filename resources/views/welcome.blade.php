@extends("layout.master")

@section("content")
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            
            <div class="card shadow border-0 rounded-4">
                <div class="card-body p-4">
                    
                    <h4 class="mb-4 text-center fw-bold">Contact Form</h4>

                    <form action="{{ route('store.patient') }}" enctype="multipart/form-data" method="post">
                    @csrf
                        <!-- Full Name -->
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" required name="full_name" class="form-control" placeholder="Enter your full name">
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" required name="email" class="form-control" placeholder="Enter your email">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Image</label>
                            <input type="file" required name="image" class="form-control">
                        </div>

                        <!-- Phone -->
                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" required name="phone_number" class="form-control" placeholder="Enter your phone number">
                        </div>

                        <!-- Subject -->
                        <div class="mb-3">
                            <label class="form-label">Subject</label>
                            <input type="text" required name="subject" class="form-control" placeholder="Enter subject">
                        </div>

                        <!-- Service Select -->
                        <div class="mb-3">
                            <label class="form-label">Select Service</label>
                            <select class="form-select" name="service">
                                <option selected disabled>Choose service</option>
                                <option>Web Design</option>
                                <option>Development</option>
                                <option>SEO</option>
                            </select>
                        </div>

                        <!-- Message -->
                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea class="form-control" name="message" rows="4" placeholder="Write your message"></textarea>
                        </div>

                        <!-- Terms Checkbox -->
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" name="terms" id="terms">
                            <label class="form-check-label" for="terms">
                                I agree to the terms & conditions
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary rounded-pill">
                                Submit Form
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
