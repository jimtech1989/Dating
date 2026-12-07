@extends('layouts.app')

@section('title', 'LoveConnect — Find Your True Love | Kenya & African Diaspora Dating')
@section('meta_description', 'Connect with amazing people, build lasting relationships and find happiness together. Verified real people only — live face-motion verification, no static selfies.')

@section('content')

{{-- ===================== HERO ===================== --}}
<section class="hero">
    <div class="hero-bg" style="background-image:url('{{ asset('images/hero-couple.jpg') }}')" role="img" aria-label="A happy couple in a Nairobi park"></div>
    <div class="hero-overlay"></div>

    <div class="container-wide hero-inner">
        <div class="hero-copy">
            <h1 class="hero-title">
                Find Your<br>
                <span class="hero-script">True Love</span>
                <svg class="hero-heart-doodle" width="54" height="50" viewBox="0 0 32 30" aria-hidden="true"><path fill="none" stroke="#E4293F" stroke-width="2.4" d="M16 27S3 19 3 11a6.4 6.4 0 0 1 13-2.5A6.4 6.4 0 0 1 29 11c0 8-13 16-13 16z"/></svg>
                <svg class="hero-heart-doodle hero-heart-small" width="30" height="28" viewBox="0 0 32 30" aria-hidden="true"><path fill="none" stroke="#E4293F" stroke-width="2.4" d="M16 27S3 19 3 11a6.4 6.4 0 0 1 13-2.5A6.4 6.4 0 0 1 29 11c0 8-13 16-13 16z"/></svg>
            </h1>
            <p class="hero-lead">
                Connect with amazing people,<br>
                build lasting relationships and<br>
                find happiness together.
            </p>
            <div class="hero-ribbon">
                <span class="hero-ribbon-text">Love. Trust. Forever.</span>
                <svg class="hero-ribbon-heart" width="46" height="42" viewBox="0 0 32 30" aria-hidden="true"><path fill="none" stroke="#ffffff" stroke-width="2.2" d="M16 27S3 19 3 11a6.4 6.4 0 0 1 13-2.5A6.4 6.4 0 0 1 29 11c0 8-13 16-13 16z"/></svg>
            </div>
        </div>

        {{-- Member login card --}}
        <aside class="login-card" aria-label="Member login">
            <div class="login-card-heart" aria-hidden="true">
                <svg width="42" height="40" viewBox="0 0 32 30"><path fill="#E4293F" d="M16 29S1.5 19.9 1.5 10.6C1.5 5.3 5.6 1.5 10.4 1.5c2.7 0 5 1.3 6.6 3.4h-1.2c1.6-2.1 3.9-3.4 6.6-3.4 4.8 0 8.9 3.8 8.9 9.1C31.3 19.9 16 29 16 29z"/><path fill="#fff" d="M11.2 7.4c-2 0-3.7 1.5-3.7 3.7 0 3.4 4.6 6.6 8.5 9-3.5-2.9-7-6.4-7-9.9 0-1.6 1-2.8 2.2-2.8 1 0 1.8.6 2.2 1.5-.6-1.5-1.3-1.5-2.2-1.5z" opacity=".55"/></svg>
            </div>
            <h2 class="login-card-title">Member Login</h2>
            <form method="POST" action="{{ route('login.store') }}" class="login-form">
                @csrf
                <label class="field-icon-wrap">
                    <span class="field-icon" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#E4293F" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="m2 7 10 6L22 7"/></svg>
                    </span>
                    <input type="email" name="email" required placeholder="Email Address" class="form-input" autocomplete="email">
                </label>
                <label class="field-icon-wrap">
                    <span class="field-icon" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#E4293F" stroke-width="2"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                    </span>
                    <input type="password" name="password" required placeholder="Password" class="form-input" autocomplete="current-password">
                </label>
                <div class="login-row">
                    <label class="remember-me"><input type="checkbox" name="remember"> Remember Me</label>
                    <a href="{{ route('password.request') }}" class="link-red">Forgot Password?</a>
                </div>
                <button type="submit" class="btn btn-red btn-block btn-lg">Login</button>
            </form>
            <div class="login-divider"><span>Or Login With</span></div>
            <div class="social-login-row">
                <a href="#" class="social-login social-fb">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M13.5 21v-8h2.7l.4-3.1h-3.1V7.9c0-.9.25-1.5 1.55-1.5h1.65V3.6c-.3-.04-1.27-.12-2.42-.12-2.4 0-4.05 1.47-4.05 4.17V9.9H7.5V13h2.73v8z"/></svg>
                    Facebook
                </a>
                <a href="#" class="social-login social-google">
                    <svg width="16" height="16" viewBox="0 0 24 24"><path fill="#4285F4" d="M21.6 12.2c0-.7-.1-1.4-.2-2H12v3.8h5.4a4.6 4.6 0 0 1-2 3v2.5h3.2c1.9-1.7 3-4.3 3-7.3z"/><path fill="#34A853" d="M12 22c2.7 0 4.9-.9 6.6-2.4l-3.2-2.5c-.9.6-2 1-3.4 1-2.6 0-4.8-1.8-5.6-4.1H3.1v2.6A10 10 0 0 0 12 22z"/><path fill="#FBBC05" d="M6.4 14c-.2-.6-.3-1.3-.3-2s.1-1.4.3-2V7.4H3.1a10 10 0 0 0 0 9.2z"/><path fill="#EA4335" d="M12 6.5c1.5 0 2.8.5 3.8 1.5l2.8-2.8A10 10 0 0 0 3.1 7.4L6.4 10c.8-2.3 3-3.9 5.6-3.9z"/></svg>
                    Google
                </a>
                <a href="#" class="social-login social-x">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M17.5 3h3.2l-7 8 8.2 10h-6.4l-5-6.1L4.7 21H1.5l7.5-8.6L1.2 3h6.6l4.5 5.6zm-1.1 16h1.8L7.7 4.8H5.8z"/></svg>
                    X
                </a>
            </div>
            <p class="login-card-foot">Don't have an account? <a href="{{ route('register') }}" class="link-red-bold">Register Now</a></p>
        </aside>
    </div>

    {{-- Search widget overlapping the wave --}}
    <div class="container-wide search-widget-wrap">
        <div class="search-widget">
            <div class="search-widget-badge">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.4"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                Search Your Match
            </div>
            <form class="search-widget-form" method="POST" action="{{ route('search.quick') }}">
                @csrf
                <div class="search-field">
                    <span class="search-field-label">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#E4293F" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"/></svg>
                        I am a:
                    </span>
                    <select name="gender" class="search-select" aria-label="I am a">
                        <option>Select Gender</option>
                        <option value="man">Man</option>
                        <option value="woman">Woman</option>
                        <option value="non-binary">Non-binary</option>
                    </select>
                </div>
                <div class="search-field">
                    <span class="search-field-label">
                        <svg width="14" height="14" viewBox="0 0 32 30"><path fill="#E4293F" d="M16 27S3 19 3 11a6.4 6.4 0 0 1 13-2.5A6.4 6.4 0 0 1 29 11c0 8-13 16-13 16z"/></svg>
                        Looking for:
                    </span>
                    <select name="looking_for" class="search-select" aria-label="Looking for">
                        <option>Select Gender</option>
                        <option value="man">Men</option>
                        <option value="woman">Women</option>
                        <option value="everyone">Everyone</option>
                    </select>
                </div>
                <div class="search-field">
                    <span class="search-field-label">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#E4293F" stroke-width="2"><path d="M12 21s-7-5.6-7-11a7 7 0 0 1 14 0c0 5.4-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                        Location:
                    </span>
                    <select name="location" class="search-select" aria-label="Location">
                        <option>Any Location</option>
                        <option value="KE">Kenya</option>
                        <option value="GB">United Kingdom</option>
                        <option value="US">United States</option>
                        <option value="CA">Canada</option>
                        <option value="AE">UAE</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-red search-submit">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.4"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                    Search Now
                </button>
            </form>
        </div>
    </div>

    <div class="hero-wave" aria-hidden="true">
        <svg viewBox="0 0 1440 110" preserveAspectRatio="none">
            <rect width="1440" height="110" fill="#E4293F"></rect>
            <path fill="none" stroke="#ffffff" stroke-width="3" d="M0,36 C180,78 420,8 720,36 C1020,64 1260,72 1440,30"></path>
            <path fill="none" stroke="#ffffff" stroke-width="2" opacity="0.7" d="M0,52 C180,94 420,24 720,52 C1020,80 1260,88 1440,46"></path>
            <path fill="#FBE3E7" d="M0,92 C240,110 520,74 780,86 C1040,98 1260,102 1440,86 L1440,110 L0,110 Z"></path>
        </svg>
    </div>
</section>

{{-- ===================== TRUST FEATURES STRIP ===================== --}}
<section class="features-strip">
    <div class="container-wide features-grid">
        <div class="feature-item">
            <div class="feature-icon">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#E4293F" stroke-width="2"><path d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5z"/><path d="m8.5 12 2.5 2.5 4.5-5"/></svg>
            </div>
            <h3>Safe &amp; Secure</h3>
            <p>Your privacy is our priority</p>
        </div>
        <div class="feature-item">
            <div class="feature-icon">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#E4293F" stroke-width="2"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-5.5 6.5-5.5 1.2 0 2.3.2 3.2.6"/><circle cx="17.5" cy="9.5" r="2.8"/><path d="M14 19.5c.4-2.8 2-4.2 4.5-4.2 2.2 0 3.6 1.1 4 3"/><path d="m8 8 1.5 1.5L12 6.5"/></svg>
            </div>
            <h3>Verified Profiles</h3>
            <p>Real people, real connections</p>
        </div>
        <div class="feature-item">
            <div class="feature-icon">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#E4293F" stroke-width="2"><path d="m8 12 2.5 2.5c1 1 2.2 1 3.2 0L18 10"/><path d="M3 10.5 7 7l3 2.5"/><path d="M21 10.5 17 7l-3.5 3"/><path d="M3 10.5c0 4.5 3.8 8 9 8s9-3.5 9-8"/></svg>
            </div>
            <h3>Trusted Community</h3>
            <p>Build genuine relationships</p>
        </div>
        <div class="feature-item">
            <div class="feature-icon">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#E4293F" stroke-width="2"><path d="M13 2 4 14h6l-1 8 9-12h-6z"/></svg>
            </div>
            <h3>Easy to Use</h3>
            <p>Find love in minutes</p>
        </div>
        <div class="feature-item">
            <div class="feature-icon">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#E4293F" stroke-width="2"><path d="M4 13a8 8 0 0 1 16 0"/><rect x="3" y="13" width="4" height="6" rx="2"/><rect x="17" y="13" width="4" height="6" rx="2"/><path d="M20 19a3 3 0 0 1-3 3h-3"/></svg>
            </div>
            <h3>24/7 Support</h3>
            <p>We are always here</p>
        </div>
    </div>
</section>

{{-- ===================== POPULAR MEMBERS ===================== --}}
<section class="popular-section">
    <div class="container-wide">
        <div class="section-heading-row">
            <svg class="heading-heart" width="30" height="28" viewBox="0 0 32 30" aria-hidden="true"><path fill="#E4293F" d="M16 29S1.5 19.9 1.5 10.6C1.5 5.3 5.6 1.5 10.4 1.5c2.7 0 5 1.3 6.6 3.4h-1.2c1.6-2.1 3.9-3.4 6.6-3.4 4.8 0 8.9 3.8 8.9 9.1C31.3 19.9 16 29 16 29z"/></svg>
            <h2 class="section-title">Popular Members</h2>
            <svg class="heading-heart" width="30" height="28" viewBox="0 0 32 30" aria-hidden="true"><path fill="#E4293F" d="M16 29S1.5 19.9 1.5 10.6C1.5 5.3 5.6 1.5 10.4 1.5c2.7 0 5 1.3 6.6 3.4h-1.2c1.6-2.1 3.9-3.4 6.6-3.4 4.8 0 8.9 3.8 8.9 9.1C31.3 19.9 16 29 16 29z"/></svg>
        </div>
        <p class="section-sub">Amazing people are waiting to meet you!</p>

        <div class="carousel-wrap">
            <button class="carousel-arrow carousel-prev" aria-label="Previous members">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.6"><path d="m14 6-6 6 6 6"/></svg>
            </button>

            <div class="members-grid">
                @php
                    $showcase = [
                        ['name' => 'Mary254, 28', 'city' => 'Nairobi', 'img' => 'member-mary.jpg'],
                        ['name' => 'BrianJ, 32', 'city' => 'Nairobi', 'img' => 'member-brian.jpg'],
                        ['name' => 'Grace K, 29', 'city' => 'Mombasa', 'img' => 'member-grace.jpg'],
                        ['name' => 'DavidK, 34', 'city' => 'Kisumu', 'img' => 'member-david.jpg'],
                        ['name' => 'Faith M, 31', 'city' => 'Nakuru', 'img' => 'member-faith.jpg'],
                        ['name' => 'JamesK, 30', 'city' => 'Eldoret', 'img' => 'member-james.jpg'],
                    ];
                @endphp

                @foreach ($showcase as $member)
                <article class="member-card">
                    <div class="member-photo">
                        <img src="{{ asset('images/'.$member['img']) }}" alt="{{ $member['name'] }} from {{ $member['city'] }}" loading="lazy">
                    </div>
                    <h3 class="member-name">{{ $member['name'] }}</h3>
                    <p class="member-city">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#E4293F" stroke-width="2.2"><path d="M12 21s-7-5.6-7-11a7 7 0 0 1 14 0c0 5.4-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                        {{ $member['city'] }}
                    </p>
                    <a href="{{ route('register') }}" class="btn btn-red btn-sm btn-block">View Profile →</a>
                </article>
                @endforeach
            </div>

            <button class="carousel-arrow carousel-next" aria-label="Next members">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.6"><path d="m10 6 6 6-6 6"/></svg>
            </button>
        </div>
    </div>
</section>

{{-- ===================== ABOUT ===================== --}}
<section class="about-section">
    <div class="container-wide about-grid">
        <div class="about-split-card">
            <div class="about-photo-card">
                <img src="{{ asset('images/about-couple.jpg') }}" alt="A couple who met on LoveConnect" loading="lazy">
                <svg class="about-float-heart about-float-heart-1" width="34" height="32" viewBox="0 0 32 30" aria-hidden="true"><path fill="#F3A3B0" d="M16 29S1.5 19.9 1.5 10.6C1.5 5.3 5.6 1.5 10.4 1.5c2.7 0 5 1.3 6.6 3.4h-1.2c1.6-2.1 3.9-3.4 6.6-3.4 4.8 0 8.9 3.8 8.9 9.1C31.3 19.9 16 29 16 29z"/></svg>
                <svg class="about-float-heart about-float-heart-2" width="22" height="20" viewBox="0 0 32 30" aria-hidden="true"><path fill="#E4293F" d="M16 29S1.5 19.9 1.5 10.6C1.5 5.3 5.6 1.5 10.4 1.5c2.7 0 5 1.3 6.6 3.4h-1.2c1.6-2.1 3.9-3.4 6.6-3.4 4.8 0 8.9 3.8 8.9 9.1C31.3 19.9 16 29 16 29z"/></svg>
            </div>
            <div class="about-copy">
                <h2 class="about-card-title">
                    About <span class="text-red">LoveConnect</span>
                </h2>
                <p>
                    We are Kenya's leading dating platform, helping thousands of singles find meaningful
                    relationships. Whether you are looking for love, friendship or marriage, LoveConnect is
                    the perfect place to connect with like-minded people.
                </p>
                <div><a href="{{ route('about') }}" class="btn btn-red">Learn More →</a></div>
            </div>
        </div>

        <div class="about-card">
            <h2 class="about-card-title">Why Choose LoveConnect?</h2>
            <ul class="why-list">
                <li><span class="why-check">✓</span> Large and active community</li>
                <li><span class="why-check">✓</span> Verified profiles for your safety</li>
                <li><span class="why-check">✓</span> Advanced matching technology</li>
                <li><span class="why-check">✓</span> Easy and secure communication</li>
                <li><span class="why-check">✓</span> Real stories of love and success</li>
            </ul>
            <div class="why-heart-wrap">
                <div class="about-heart-art" aria-hidden="true">
                    <svg viewBox="0 0 200 190" width="100%" height="100%">
                        <path fill="none" stroke="#B3122B" stroke-width="4" d="M100 175S18 122 18 72a34 34 0 0 1 82-16 34 34 0 0 1 82 16c0 50-82 103-82 103z"/>
                        <path fill="#E4293F" opacity=".85" d="M55 44a7 7 0 1 1 12 6 7 7 0 0 1-12-6zM150 150a5 5 0 1 1 9 5 5 5 0 0 1-9-5z"/>
                    </svg>
                    <p class="about-heart-script">Love is<br>better together</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===================== TESTIMONIALS ===================== --}}
<section class="testimonials-section">
    <div class="container-wide">
        <div class="section-heading-row">
            <svg class="heading-heart" width="28" height="26" viewBox="0 0 32 30" aria-hidden="true"><path fill="#E4293F" d="M16 29S1.5 19.9 1.5 10.6C1.5 5.3 5.6 1.5 10.4 1.5c2.7 0 5 1.3 6.6 3.4h-1.2c1.6-2.1 3.9-3.4 6.6-3.4 4.8 0 8.9 3.8 8.9 9.1C31.3 19.9 16 29 16 29z"/></svg>
            <h2 class="section-title">What Our Members Say</h2>
            <svg class="heading-heart" width="28" height="26" viewBox="0 0 32 30" aria-hidden="true"><path fill="#E4293F" d="M16 29S1.5 19.9 1.5 10.6C1.5 5.3 5.6 1.5 10.4 1.5c2.7 0 5 1.3 6.6 3.4h-1.2c1.6-2.1 3.9-3.4 6.6-3.4 4.8 0 8.9 3.8 8.9 9.1C31.3 19.9 16 29 16 29z"/></svg>
        </div>

        <div class="testimonials-grid">
            <article class="testimonial-card">
                <img class="testimonial-avatar" src="{{ asset('images/testimonial-sarah.jpg') }}" alt="Sarah Njagi" loading="lazy">
                <div>
                    <p class="testimonial-quote">"LoveConnect helped me find the love of my life. We are now happily married. Thank you!"</p>
                    <p class="testimonial-author">– Sarah Njagi, Nairobi</p>
                    <p class="testimonial-stars" aria-label="5 out of 5 stars">★★★★★</p>
                </div>
            </article>
            <article class="testimonial-card">
                <img class="testimonial-avatar" src="{{ asset('images/testimonial-peter.jpg') }}" alt="Peter Mwangi" loading="lazy">
                <div>
                    <p class="testimonial-quote">"This platform is amazing! I met my soulmate here. Highly recommended!"</p>
                    <p class="testimonial-author">– Peter Mwangi, Mombasa</p>
                    <p class="testimonial-stars" aria-label="5 out of 5 stars">★★★★★</p>
                </div>
            </article>
            <article class="testimonial-card">
                <img class="testimonial-avatar" src="{{ asset('images/testimonial-amina.jpg') }}" alt="Amina Yusuf" loading="lazy">
                <div>
                    <p class="testimonial-quote">"Easy to use, safe and reliable. I found a true friend and partner."</p>
                    <p class="testimonial-author">– Amina Yusuf, Kisumu</p>
                    <p class="testimonial-stars" aria-label="5 out of 5 stars">★★★★★</p>
                </div>
            </article>
        </div>
    </div>
</section>

{{-- ===================== BLOG + NEWSLETTER (mockup row) ===================== --}}
<section class="stories-blog-section">
    <div class="container-wide stories-blog-grid">
        <div class="blog-col">
            <div class="blog-heading-row">
                <div>
                    <h2 class="blog-heading">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="#E4293F" aria-hidden="true"><path d="M5 3h14a2 2 0 0 1 2 2v14l-4-2-4 2-4-2-4 2V5a2 2 0 0 1 2-2zm2 4v2h10V7zm0 4v2h7v-2z"/></svg>
                        Dating Advice &amp; Blog
                    </h2>
                    <p class="blog-heading-sub">Tips and insights for a successful love life.</p>
                </div>
                <a href="{{ route('blog') }}" class="btn btn-red btn-sm">View All Articles →</a>
            </div>
            <div class="blog-grid">
                <article class="blog-card">
                    <div class="blog-card-img">
                        <img src="{{ asset('images/blog-online-date.jpg') }}" alt="10 Tips for a Successful Online Date" loading="lazy">
                        <span class="blog-card-heart">♡</span>
                    </div>
                    <h3>10 Tips for a Successful Online Date</h3>
                    <p class="blog-date">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#6B7280" stroke-width="2"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 9h18M8 3v4M16 3v4"/></svg>
                        Dec 1, 2026
                    </p>
                </article>
                <article class="blog-card">
                    <div class="blog-card-img">
                        <img src="{{ asset('images/blog-true-love.jpg') }}" alt="Signs You've Found True Love" loading="lazy">
                        <span class="blog-card-heart">♡</span>
                    </div>
                    <h3>Signs You've Found True Love</h3>
                    <p class="blog-date">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#6B7280" stroke-width="2"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 9h18M8 3v4M16 3v4"/></svg>
                        Nov 25, 2026
                    </p>
                </article>
                <article class="blog-card">
                    <div class="blog-card-img">
                        <img src="{{ asset('images/story-distance.jpg') }}" alt="Building a Lasting Relationship" loading="lazy">
                        <span class="blog-card-heart">♡</span>
                    </div>
                    <h3>Building a Lasting Relationship</h3>
                    <p class="blog-date">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#6B7280" stroke-width="2"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 9h18M8 3v4M16 3v4"/></svg>
                        Nov 18, 2026
                    </p>
                </article>
            </div>
        </div>

        <aside class="newsletter-panel" aria-label="Newsletter">
            <span class="newsletter-panel-heart nph-1">❤</span>
            <span class="newsletter-panel-heart nph-2">❤</span>
            <span class="newsletter-panel-heart nph-3">❤</span>
            <h2 class="newsletter-title">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" style="display:inline;vertical-align:-4px"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="m2 7 10 6L22 7"/></svg>
                Subscribe to Our Newsletter
            </h2>
            <p class="newsletter-sub">Get the latest dating tips, success stories and special offers.</p>
            <form class="newsletter-panel-form" method="POST" action="{{ route('newsletter') }}">
                @csrf
                <input type="email" name="email" required placeholder="Enter your email address" class="newsletter-panel-input" aria-label="Email address">
                <button type="submit" class="btn btn-white">Subscribe</button>
            </form>
            <p class="newsletter-panel-script">Stay connected<br>with LoveConnect!</p>
        </aside>
    </div>
</section>

@endsection
