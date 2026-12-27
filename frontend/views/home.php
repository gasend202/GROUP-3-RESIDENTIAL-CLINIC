<section class="hero home">
    <div class="home-copy">
        <div class="home-kicker">Premium healthcare</div>
        <h1>Your trusted partner in <span>modern healthcare</span></h1>
        <p>Expert care, compassionate professionals and simple online appointments—all designed around you.</p>
        <div class="home-actions">
        <?php if(empty($_SESSION['user'])): ?>
            <a class="btn" href="register.php">Book an appointment</a>
            <a class="btn" href="login.php">Log in to book</a>
        <?php else: ?>
            <a class="btn" href="appointments/create.php">Book an appointment</a>
            <a class="btn" href="dashboard.php">Your overview</a>
        <?php endif ?>
        </div>
    </div>
    <div class="hero-person">
        <img src="../frontend/images/hospital.jpg" alt="Modern clinic healthcare">
        <div class="medical-float float-heart" title="Trusted care"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21.2l7.8-7.7a5.5 5.5 0 0 0 1-8.9z"/></svg></div>
        <div class="medical-float float-pulse" title="Health monitoring"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 12h4l2-5 4 10 2-5h6"/></svg></div>
        <div class="medical-float float-plus" title="Medical care"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 3h6v6h6v6h-6v6H9v-6H3V9h6z"/></svg></div>
        <div class="medical-float float-shield" title="Safe care"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg></div>
    </div>
</section>

<div class="section-heading">
    <h2>Healthcare made simple</h2>
    <p>Professional care and clear appointment management, all in one place.</p>
</div>
<div class="grid service-grid">
    <div class="card glass service-card">
        <div class="service-art"><div class="icon-badge"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="4"/><path d="M4 21c.7-4.2 3.3-7 8-7s7.3 2.8 8 7"/></svg></div></div>
        <div class="service-card-body"><h3>Choose your doctor</h3><p>Browse doctor profiles and specialities before you book.</p></div>
    </div>
    <div class="card glass service-card">
        <div class="service-art"><div class="icon-badge"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M16 3v4M8 3v4M3 10h18M8 14h3M13 14h3M8 17h3"/></svg></div></div>
        <div class="service-card-body"><h3>Pick a convenient time</h3><p>Choose an available slot and avoid double bookings.</p></div>
    </div>
    <div class="card glass service-card">
        <div class="service-art"><div class="icon-badge"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 12h4l2-5 4 10 2-5h6"/><circle cx="12" cy="12" r="10"/></svg></div></div>
        <div class="service-card-body"><h3>Track your booking</h3><p>Stay informed about pending, confirmed or cancelled visits.</p></div>
    </div>
</div>
