@props(['taskUrl'])
<section class="tf-guest-section tf-section-wrap">
    <div class="tf-guest-panel">
        <div class="tf-guest-copy">
            <div class="tf-eyebrow"><span class="tf-eyebrow-dot"></span> NO SIGN-UP REQUIRED</div>
            <h2>Good ideas shouldn't<br>wait for an account.</h2>
            <p>Jump straight into TaskFlow with Guest Mode. Create and manage tasks without registering — your guest tasks are stored in this browser using IndexedDB.</p>
            <ul class="tf-guest-benefits"><li><span>✓</span> Start in seconds</li><li><span>✓</span> No registration needed</li><li><span>✓</span> Browser-based local storage</li></ul>
            <a class="tf-button tf-button-primary" href="{{ $taskUrl }}">Try Guest Mode <span aria-hidden="true">→</span></a>
            <small class="tf-guest-disclaimer">Guest tasks stay in this browser and are not automatically synced across devices.</small>
        </div>
        <div class="tf-guest-visual" aria-hidden="true">
            <div class="tf-storage-card"><div class="tf-storage-top"><span class="tf-storage-dot"></span><span>LOCAL WORKSPACE</span><b>●</b></div><div class="tf-storage-database"><div class="tf-database-cylinder"><span></span><span></span><span></span></div><div><strong>Your tasks</strong><small>Saved in this browser</small></div></div><div class="tf-storage-line"><span></span><span></span></div><div class="tf-storage-caption"><i>✓</i> Ready when you are</div></div>
            <div class="tf-guest-spark tf-spark-one">✦</div><div class="tf-guest-spark tf-spark-two">✧</div>
        </div>
    </div>
</section>
