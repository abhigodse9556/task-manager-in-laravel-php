@extends('layouts.app')

@section('content')
<div class="tf-home" id="top">
    <x-homepage.navbar :task-url="$taskUrl" />

    <section class="tf-hero tf-section-wrap">
        <div class="tf-hero-copy">
            <div class="tf-eyebrow"><span class="tf-eyebrow-dot"></span> A calmer way to get things done</div>
            <h1>Make room for<br><span class="tf-gradient-text">what matters.</span></h1>
            <p class="tf-hero-description">Bring your tasks into focus. Plan your day, keep track of what needs attention, and turn small steps into meaningful progress.</p>
            <div class="tf-hero-actions">
                <a class="tf-button tf-button-primary" href="{{ $taskUrl }}">Start managing tasks <span aria-hidden="true">→</span></a>
                <a class="tf-button tf-button-quiet" href="#features">Explore features <span aria-hidden="true">↓</span></a>
            </div>
            <div class="tf-hero-note"><span class="tf-check-mark">✓</span> Try it instantly — no account required</div>
        </div>

        <div class="tf-hero-visual" aria-label="Preview of the TaskFlow task dashboard">
            <div class="tf-orbit tf-orbit-one"></div>
            <div class="tf-orbit tf-orbit-two"></div>
            <div class="tf-dashboard-preview">
                <div class="tf-preview-topbar">
                    <div class="tf-window-dots"><i></i><i></i><i></i></div>
                    <span>MY WORKSPACE</span>
                    <span class="tf-preview-avatar">Y</span>
                </div>
                <div class="tf-preview-content">
                    <div class="tf-preview-heading">
                        <div><small>MONDAY, YOUR WAY</small><h3>Today overview</h3></div>
                        <span class="tf-preview-date">My tasks</span>
                    </div>
                    <div class="tf-preview-stats">
                        <div><small>Stay focused</small><strong>One task at a time</strong><span class="tf-mini-progress"><i></i></span></div>
                        <div class="tf-stat-icon">✦</div>
                    </div>
                    <div class="tf-preview-list-heading"><strong>Your priorities</strong><span>Preview</span></div>
                    <div class="tf-preview-task"><span class="tf-task-check"></span><div><strong>Plan the week</strong><small>Make space for what matters</small></div><b class="tf-priority tf-priority-high">High</b></div>
                    <div class="tf-preview-task"><span class="tf-task-check tf-task-checked">✓</span><div><strong>Review project notes</strong><small>Keep everything moving</small></div><b class="tf-priority tf-priority-medium">Medium</b></div>
                    <div class="tf-preview-task"><span class="tf-task-check"></span><div><strong>Prepare a daily checklist</strong><small>Build a simple routine</small></div><b class="tf-priority tf-priority-low">Low</b></div>
                    <div class="tf-preview-bottom"><span><i></i> Your next step is waiting</span><span>TaskFlow</span></div>
                </div>
            </div>
            <div class="tf-float-card tf-float-card-top"><span>✦</span><div><strong>Keep your focus</strong><small>Less clutter, more clarity</small></div></div>
            <div class="tf-float-card tf-float-card-bottom"><span class="tf-float-check">✓</span><div><strong>Progress, not pressure</strong><small>Every completed task counts</small></div></div>
        </div>
    </section>

    <section class="tf-trust-strip tf-section-wrap" aria-label="TaskFlow highlights">
        <span>BUILT FOR EVERYDAY MOMENTUM</span>
        <div><b>01</b> Simple task management</div>
        <div><b>02</b> Flexible guest access</div>
        <div><b>03</b> Your workflow, your pace</div>
    </section>

    <x-homepage.features />
    <x-homepage.how-it-works />
    <x-homepage.guest-mode :task-url="$taskUrl" />
    <x-homepage.upcoming-features />

    <section class="tf-final-cta tf-section-wrap">
        <div class="tf-cta-glow"></div>
        <div class="tf-cta-content">
            <div class="tf-eyebrow"><span class="tf-eyebrow-dot"></span> YOUR NEXT CHAPTER STARTS HERE</div>
            <h2>A little more clarity.<br><span class="tf-gradient-text">A lot more momentum.</span></h2>
            <p>Make a plan that works for you, then take the first step.</p>
            <a class="tf-button tf-button-primary" href="{{ $taskUrl }}">Get started with TaskFlow <span aria-hidden="true">→</span></a>
        </div>
    </section>

    <x-homepage.footer />
</div>
@endsection
