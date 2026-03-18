@extends('Theinggi.layout')

@section('content')

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-4">Privacy Policy</h1>
        <p class="lead">Last updated: August 27, 2024</p>
    </div>
    <div class="row">
        <div class="col-lg-10 offset-lg-1">
            <!-- Introduction Section -->
            <section class="mb-5 bg-light p-4 rounded shadow-sm">
                <h2 class="text-secondary">Introduction</h2>
                <p>At Beyond Sportswear, your privacy is our priority. This Privacy Policy outlines how we collect, use, and protect your personal information when you engage with our website or services.</p>
            </section>

            <!-- Information Collection Section -->
            <section class="mb-5 bg-white p-4 rounded shadow-sm">
                <h2 class="text-secondary">What Information We Collect</h2>
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="mt-3">Personal Information</h4>
                        <p>Includes your name, email, phone number, and shipping address.</p>
                    </div>
                    <div class="col-md-6">
                        <h4 class="mt-3">Payment Information</h4>
                        <p>We collect your payment details to process orders securely.</p>
                    </div>
                    <div class="col-md-6">
                        <h4 class="mt-3">Usage Data</h4>
                        <p>Information about how you use our site, such as pages visited and time spent.</p>
                    </div>
                    <div class="col-md-6">
                        <h4 class="mt-3">Cookies & Tracking</h4>
                        <p>We use cookies to enhance your experience on our website.</p>
                    </div>
                </div>
            </section>

            <!-- Use of Information Section -->
            <section class="mb-5 bg-light p-4 rounded shadow-sm">
                <h2 class="text-secondary">How We Use Your Information</h2>
                <p>We utilize your data for various purposes, including:</p>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fas fa-check-circle text-secondary mr-2"></i>Processing orders and providing customer support.</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-secondary mr-2"></i>Enhancing website functionality and user experience.</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-secondary mr-2"></i>Sending promotional materials and updates, if you opt-in.</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-secondary mr-2"></i>Protecting against fraud and ensuring website security.</li>
                </ul>
            </section>

            <!-- Information Sharing Section -->
            <section class="mb-5 bg-white p-4 rounded shadow-sm">
                <h2 class="text-secondary">Sharing Your Information</h2>
                <p>We respect your privacy and do not share your information except in the following cases:</p>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fas fa-share-alt text-secondary mr-2"></i>With service providers who assist in our operations.</li>
                    <li class="mb-2"><i class="fas fa-share-alt text-secondary mr-2"></i>When required by law or to protect our rights.</li>
                    <li class="mb-2"><i class="fas fa-share-alt text-secondary mr-2"></i>With your explicit consent for specific purposes.</li>
                </ul>
            </section>

            <!-- Data Security Section -->
            <section class="mb-5 bg-light p-4 rounded shadow-sm">
                <h2 class="text-secondary">Data Security</h2>
                <p>Your security is paramount. We use advanced security measures to protect your data. However, no system is entirely foolproof, and we urge you to take necessary precautions when sharing information online.</p>
            </section>

            <!-- User Rights Section -->
            <section class="mb-5 bg-white p-4 rounded shadow-sm">
                <h2 class="text-secondary">Your Rights & Choices</h2>
                <p>You have full control over your personal information:</p>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fas fa-user-edit text-secondary mr-2"></i>Update your account details anytime.</li>
                    <li class="mb-2"><i class="fas fa-envelope-open-text text-secondary mr-2"></i>Opt-out of marketing communications.</li>
                    <li class="mb-2"><i class="fas fa-trash-alt text-secondary mr-2"></i>Request data deletion or account closure.</li>
                </ul>
            </section>

            {{-- <!-- Children's Privacy Section -->
            <section class="mb-5 bg-light p-4 rounded shadow-sm">
                <h2 class="text-secondary">Children’s Privacy</h2>
                <p>We do not knowingly collect information from children under 13. If we become aware of such data, it will be promptly deleted.</p>
            </section> --}}

            <!-- Changes to Policy Section -->
            <section class="mb-5 bg-white p-4 rounded shadow-sm">
                <h2 class="text-secondary">Policy Updates</h2>
                <p>We may update this policy periodically. Changes will be posted on this page, so please review it frequently to stay informed.</p>
            </section>

            <!-- Contact Information Section -->
            <section class="bg-light p-4 rounded shadow-sm">
                <h2 class="text-secondary">Contact Us</h2>
                <p>If you have any questions or concerns, feel free to reach out:</p>
                <p>
                    Beyond Sportswear<br>
                    TimeCity,Secondfloor,Yangon<br>
                    Email: <a href="mailto:privacy@beyond.com" class="text-secondary">privacy@beyond.com</a><br>
                    Phone: <a href="tel:09972500734" class="text-secondary">09972500734</a>
                </p>
            </section>
        </div>
    </div>
</div>
@endsection
