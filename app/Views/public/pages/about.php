<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<?= $this->include('partials/alerts') ?>

<!-- Page Header -->
<section class="page-header py-5 text-white"
         style="background: linear-gradient(135deg, #7B1E1E, #C96A2B);">
    <div class="container text-center">
        <h1 class="fw-bold mb-2" style="font-family: 'Cinzel', serif;" data-animate="fade-up">
            About the Temple
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item">
                    <a href="<?= site_url('/') ?>" class="text-warning text-decoration-none">Home</a>
                </li>
                <li class="breadcrumb-item active text-white" aria-current="page">About</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Temple History -->
<section class="about-history-section py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-animate="fade-up">
                <span class="section-label text-warning fw-semibold text-uppercase letter-spacing-2">Our Story</span>
                <h2 class="mt-2 mb-4" style="font-family: 'Cinzel', serif; color: #7B1E1E;">
                    Temple History
                </h2>
                <p class="text-muted">
                    Puthiyidathu Maha Ganapathi Kshethram is a sacred Hindu temple dedicated to Lord Ganapathi,
                    the elephant-headed deity revered as the remover of obstacles and the lord of beginnings.
                    The temple has been a spiritual cornerstone of the local community for generations.
                </p>
                <p class="text-muted">
                    Built in the traditional Kerala style of temple architecture — known as <em>Thachu Shastra</em> —
                    the temple features intricate wood carvings, a copper-clad <em>sreekovil</em> (sanctum sanctorum),
                    and a beautifully maintained <em>nalambalam</em> (outer corridor). The architecture reflects the
                    deep spiritual and artistic heritage of Kerala.
                </p>
                <p class="text-muted">
                    Over the years, the temple has undergone careful restoration and renovation to preserve its
                    original character while improving facilities for devotees. Today, it stands as a vibrant
                    centre of worship, culture, and community service.
                </p>
            </div>
            <div class="col-lg-6" data-animate="fade-up">
                <div class="ratio ratio-4x3 rounded-3 overflow-hidden shadow">
                    <img src="<?= base_url('assets/images/about-temple.jpg') ?>"
                         alt="Temple exterior view"
                         class="object-fit-cover"
                         loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Values -->
<section class="about-mission-section py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-7 text-center" data-animate="fade-up">
                <span class="section-label text-warning fw-semibold text-uppercase letter-spacing-2">Our Purpose</span>
                <h2 class="mt-2" style="font-family: 'Cinzel', serif; color: #7B1E1E;">
                    Mission &amp; Values
                </h2>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4" data-animate="fade-up">
                <div class="card h-100 border-0 shadow-sm text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-brightness-high fs-1" style="color: #C96A2B;"></i>
                    </div>
                    <h5 class="fw-bold mb-3" style="color: #7B1E1E;">Our Mission</h5>
                    <p class="text-muted">
                        To provide a sacred space for devotees to connect with the divine, preserve Kerala's
                        rich temple traditions, and serve the community through spiritual and charitable activities.
                    </p>
                </div>
            </div>
            <div class="col-md-4" data-animate="fade-up">
                <div class="card h-100 border-0 shadow-sm text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-eye fs-1" style="color: #C96A2B;"></i>
                    </div>
                    <h5 class="fw-bold mb-3" style="color: #7B1E1E;">Our Vision</h5>
                    <p class="text-muted">
                        To be a beacon of spiritual guidance and cultural heritage for present and future
                        generations, fostering devotion, unity, and service to all.
                    </p>
                </div>
            </div>
            <div class="col-md-4" data-animate="fade-up">
                <div class="card h-100 border-0 shadow-sm text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-heart fs-1" style="color: #C96A2B;"></i>
                    </div>
                    <h5 class="fw-bold mb-3" style="color: #7B1E1E;">Our Values</h5>
                    <p class="text-muted">
                        Devotion, transparency, inclusivity, and service. We welcome all devotees regardless
                        of background and strive to maintain the highest standards of ritual purity and integrity.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Temple Timings -->
<section class="about-timings-section py-5">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-7 text-center" data-animate="fade-up">
                <span class="section-label text-warning fw-semibold text-uppercase letter-spacing-2">Visit Us</span>
                <h2 class="mt-2" style="font-family: 'Cinzel', serif; color: #7B1E1E;">
                    Temple Timings
                </h2>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8" data-animate="fade-up">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <table class="table table-striped mb-0">
                            <thead style="background-color: #7B1E1E; color: white;">
                                <tr>
                                    <th class="py-3 ps-4">Pooja / Session</th>
                                    <th class="py-3">Time</th>
                                    <th class="py-3">Days</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="ps-4">Nirmalya Darshanam</td>
                                    <td>5:00 AM – 6:00 AM</td>
                                    <td>Daily</td>
                                </tr>
                                <tr>
                                    <td class="ps-4">Morning Pooja</td>
                                    <td>6:00 AM – 8:00 AM</td>
                                    <td>Daily</td>
                                </tr>
                                <tr>
                                    <td class="ps-4">Ucha Pooja</td>
                                    <td>12:00 PM – 1:00 PM</td>
                                    <td>Daily</td>
                                </tr>
                                <tr>
                                    <td class="ps-4">Evening Pooja</td>
                                    <td>5:00 PM – 7:00 PM</td>
                                    <td>Daily</td>
                                </tr>
                                <tr>
                                    <td class="ps-4">Athazha Pooja</td>
                                    <td>8:00 PM – 9:00 PM</td>
                                    <td>Daily</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <p class="text-muted small mt-3 text-center">
                    * Timings may vary on festival days. Please contact the temple office for details.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5 text-white text-center"
         style="background: linear-gradient(135deg, #7B1E1E, #C96A2B);">
    <div class="container" data-animate="fade-up">
        <h3 class="fw-bold mb-3" style="font-family: 'Cinzel', serif;">
            Come, Experience the Divine
        </h3>
        <p class="mb-4" style="color: rgba(255,255,255,0.9);">
            Book a vazhipad, make a donation, or simply visit us for darshan.
        </p>
        <a href="<?= site_url('vazhipads') ?>" class="btn btn-warning btn-lg me-3 fw-semibold">
            Book Vazhipad
        </a>
        <a href="<?= site_url('contact') ?>" class="btn btn-outline-light btn-lg fw-semibold">
            Contact Us
        </a>
    </div>
</section>

<?= $this->endSection() ?>
