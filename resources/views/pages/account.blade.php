@extends('layouts.app')

@section('title', 'Your account')
@section('meta_description', 'Sign in or create your RentalEase account and get ready to ride.')

@section('content')
    <section class="account-section">
        <div class="account-picture">
            <img src="https://images.unsplash.com/photo-1558981806-ec527fa84c39?auto=format&fit=crop&w=1400&q=85" alt="A motorcycle ready for an open-road adventure">
            <div class="account-picture-shade"></div>
            <div class="account-picture-copy">
                <span class="eyebrow eyebrow-light">GOOD THINGS START WITH A RIDE</span>
                <h1>Make a little<br><span>room to roam.</span></h1>
                <p>Sign in, get inspired and start thinking about where you'll go next.</p>
                <span class="account-picture-caption">YOUR NEXT ADVENTURE IS CLOSER THAN YOU THINK <span aria-hidden="true">↗</span></span>
            </div>
        </div>

        <div class="account-panel">
            <div class="account-card">
                <a class="text-link account-back" href="{{ route('home') }}"><span aria-hidden="true">←</span> Back to home</a>
                <span class="eyebrow">WELCOME TO RIDE EASIER</span>
                <h2 id="account-title">Good to have you back.</h2>
                <p class="account-subtitle" id="account-description">Sign in and let's get you moving.</p>

                <div class="account-tabs" role="tablist" aria-label="Choose an account form">
                    <button class="account-tab is-active" id="login-tab" type="button" role="tab" aria-selected="true" aria-controls="login-panel">Sign in</button>
                    <button class="account-tab" id="register-tab" type="button" role="tab" aria-selected="false" aria-controls="register-panel">Create account</button>
                </div>

                <form class="account-form" id="login-panel" role="tabpanel" aria-labelledby="login-tab">
                    <label for="login-email">Email address</label>
                    <input id="login-email" name="email" type="email" placeholder="you@example.com" autocomplete="email" required>
                    <div class="password-label-row">
                        <label for="login-password">Password</label>
                        <a href="#login-password" class="form-link">Forgot password?</a>
                    </div>
                    <input id="login-password" name="password" type="password" placeholder="Enter your password" autocomplete="current-password" required>
                    <button class="button button-orange button-full" type="submit">Sign in <span aria-hidden="true">↗</span></button>
                    <p class="form-note">New to RentalEase? <button class="inline-switch" type="button" data-account-tab="register">Create an account</button></p>
                </form>

                <form class="account-form" id="register-panel" role="tabpanel" aria-labelledby="register-tab" hidden>
                    <label for="register-name">Your name</label>
                    <input id="register-name" name="name" type="text" placeholder="How should we call you?" autocomplete="name" required>
                    <label for="register-email">Email address</label>
                    <input id="register-email" name="email" type="email" placeholder="you@example.com" autocomplete="email" required>
                    <label for="register-password">Create a password</label>
                    <input id="register-password" name="password" type="password" placeholder="At least 8 characters" autocomplete="new-password" minlength="8" required>
                    <button class="button button-orange button-full" type="submit">Create account <span aria-hidden="true">↗</span></button>
                    <p class="form-note">Already have an account? <button class="inline-switch" type="button" data-account-tab="login">Sign in</button></p>
                </form>

                <p class="account-disclaimer">This is a demo account page. Sign-in and registration are not connected yet.</p>
            </div>
        </div>
    </section>
@endsection
