@extends('website.layout.master')

@section('title', 'Contact Us - BlogFlow')

@section('content')
    <section class="about-hero">
        <div class="container">
            <h1>Get in <span class="text-gradient">Touch</span></h1>
            <p>Have a question, suggestion, or just want to say hello? We would love to hear from you.</p>
        </div>
    </section>

    <section class="section" style="padding-top:0">
        <div class="container">
            <div class="row g-4 mb-5">
                @foreach ([['bi-envelope', 'Email Us', 'hello@blogflow.com'], ['bi-chat-dots', 'Live Chat', 'Available Mon-Fri, 9am-5pm'], ['bi-geo-alt', 'Location', 'San Francisco, CA']] as $info)
                    <div class="col-md-4">
                        <div class="contact-info-card h-100">
                            <div class="ci-icon"><i class="bi {{ $info[0] }}"></i></div>
                            <h6>{{ $info[1] }}</h6>
                            <p>{{ $info[2] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="feature-card text-start">
                        <h4 class="fw-bold mb-4">Send us a Message</h4>
                        @if (session('contact_status'))
                            <div class="alert alert-success">{{ session('contact_status') }}</div>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                        @endif
                        <form class="contact-form" id="contact-form" method="POST" action="{{ route('contact.store') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Your Name</label>
                                <input type="text" class="form-control" name="name" value="{{ old('name', auth()->user()?->name) }}" placeholder="John Doe" maxlength="120" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control" name="email" value="{{ old('email', auth()->user()?->email) }}" placeholder="you@example.com" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Subject</label>
                                <select class="form-select" name="subject" required>
                                    <option value="">Select a topic</option>
                                    <option @selected(old('subject') === 'General Inquiry')>General Inquiry</option>
                                    <option @selected(old('subject') === 'Technical Support')>Technical Support</option>
                                    <option @selected(old('subject') === 'Feature Request')>Feature Request</option>
                                    <option @selected(old('subject') === 'Partnership')>Partnership</option>
                                    <option @selected(old('subject') === 'Bug Report')>Bug Report</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Message</label>
                                <textarea class="form-control" name="message" rows="6" maxlength="5000" placeholder="Tell us how we can help..." required>{{ old('message') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-accent">Send Message</button>
                        </form>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="feature-card text-start h-100">
                        <h5 class="fw-bold mb-3"><i class="bi bi-question-circle me-2"></i> Frequently Asked</h5>
                        @foreach ([['How do I reset my password?', 'Click "Forgot Password" on the login page and follow the email instructions.'], ['Can I use BlogFlow for free?', 'Yes! BlogFlow offers a generous free tier with all essential features.'], ['How do I contact support?', 'Use this form, email us, or start a live chat during business hours.']] as $faq)
                            <div class="mb-3 pb-3 border-bottom">
                                <h6 class="fw-bold mb-1">{{ $faq[0] }}</h6>
                                <p class="mb-0" style="color:var(--text-secondary);font-size:.9rem">{{ $faq[1] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
