<?php
require_once '../config/config.php';
$page_title = "Tentang Kami - SIMPEL Disnaker";
require_once '../includes/header.php'; 
?>
<!-- AOS CSS - Animate On Scroll -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<!-- Hero Section -->
<div class="text-white py-5 mb-5" style="background-color: #121D58; background-image: linear-gradient(135deg, #121D58 0%, #1a2a7c 100%);">
    <div class="container text-center py-5">
        <h1 class="display-3 fw-bold mb-3 animate-fade-in">Tentang SIMPEL</h1>
        <p class="lead mb-4 fw-light opacity-75" style="max-width: 700px; margin: 0 auto;">
            Sistem Informasi Manajemen Pelatihan (SIMPEL) Dinas Ketenagakerjaan.
            Platform digital untuk meningkatkan kompetensi sumber daya manusia.
        </p>
    </div>
</div>

<!-- Main Content -->
<div class="container mb-5">

    <!-- Section: Apa itu SIMPEL -->
    <div class="row align-items-center mb-5 pb-5">
        <div class="col-md-6 mb-4 mb-md-0">
            <div class="pe-md-4">
                <h6 class="text-primary fw-bold text-uppercase mb-2 ls-1">Mengenal Kami</h6>
                <h2 class="fw-bold mb-4 display-6 text-dark">
                    <span id="typewriter"></span>
                    <span class="typewriter-cursor">|</span>
                </h2>
                <p class="text-muted mb-4 lead fs-6 fade-in-text">
                    SIMPEL adalah inisiatif Dinas Ketenagakerjaan untuk mempermudah akses masyarakat terhadap pelatihan kerja berkualitas. Kami menghubungkan pencari kerja dengan program pengembangan skill yang relevan dengan kebutuhan industri masa kini.
                </p>
                <div class="d-flex gap-3">
                    <div class="d-flex align-items-center">
                        <div class="icon-square bg-primary-soft text-primary rounded-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background-color: #e0e7ff;">
                            <i class="bi bi-award fs-4" style="color: #121D58;"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">Sertifikasi Resmi</h6>
                            <small class="text-muted">Diakui Pemerintah</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="icon-square bg-success-soft text-success rounded-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background-color: #ecfdf5;">
                            <i class="bi bi-people fs-4" style="color: #10b981;"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">Mentor Ahli</h6>
                            <small class="text-muted">Praktisi Berpengalaman</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 text-center">
            <div class="position-relative d-inline-block">
                <div class="bg-primary position-absolute top-0 start-0 w-100 h-100 rounded-4" style="transform: rotate(3deg); opacity: 0.1; z-index: -1;"></div>
                <img src="<?php echo base_url('img/logo simpel.png'); ?>" alt="Tentang SIMPEL" class="img-fluid rounded-4 shadow-lg bg-white p-3 floating-logo" style="transform: rotate(-2deg); max-height: 350px;">
            </div>
        </div>
    </div>

    <!-- Section: Visi & Misi (Cards with Hover) -->
    <div class="row mb-5">
        <div class="col-12 text-center mb-5">
            <h6 class="text-primary fw-bold text-uppercase mb-2 ls-1">Visi & Misi</h6>
            <h2 class="fw-bold text-dark">
                <span id="typewriter-commitment"></span>
                <span class="typewriter-cursor-2">|</span>
            </h2>
        </div>
        
        <div class="col-md-4 mb-4">
            <!-- AOS: fade-up animation, delay 0ms -->
            <div class="card h-100 border-0 shadow-sm hover-card p-4" style="border-radius: 20px; transition: all 0.3s ease;" data-aos="fade-up" data-aos-duration="800" data-aos-delay="0">
                <div class="card-body text-center">
                    <div class="mb-4 d-inline-block p-3 rounded-circle" style="background-color: #eff6ff;">
                        <i class="bi bi-lightbulb text-primary fs-2" style="color: #121D58 !important;"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Visi Kami</h4>
                    <p class="text-muted">
                        Terwujudnya tenaga kerja yang kompeten, produktif, dan berdaya saing tinggi dalam menghadapi tantangan global.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <!-- AOS: fade-up animation, delay 200ms -->
            <div class="card h-100 border-0 shadow-sm hover-card p-4" style="border-radius: 20px; transition: all 0.3s ease;" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                <div class="card-body text-center">
                    <div class="mb-4 d-inline-block p-3 rounded-circle" style="background-color: #fff7ed;">
                        <i class="bi bi-bullseye text-warning fs-2"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Misi Utama</h4>
                    <p class="text-muted">
                        Menyediakan pelatihan berbasis kompetensi yang selaras dengan kebutuhan pasar kerja dan perkembangan teknologi.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <!-- AOS: fade-up animation, delay 400ms -->
            <div class="card h-100 border-0 shadow-sm hover-card p-4" style="border-radius: 20px; transition: all 0.3s ease;" data-aos="fade-up" data-aos-duration="800" data-aos-delay="400">
                <div class="card-body text-center">
                    <div class="mb-4 d-inline-block p-3 rounded-circle" style="background-color: #f0fdf4;">
                        <i class="bi bi-graph-up-arrow text-success fs-2"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Tujuan</h4>
                    <p class="text-muted">
                        Mengurangi pengangguran dengan menciptakan SDM yang siap kerja dan mampu berwirausaha secara mandiri.
                    </p>
                </div>
            </div>
        </div>
    </div>



</div>

<style>
    /* Hover effect: card lift and color change */
    .hover-card {
        cursor: pointer;
        transition: all 0.4s ease;
    }
    
    .hover-card:hover {
        background: linear-gradient(135deg, #121D58 0%, #2563eb 100%) !important;
        transform: translateY(-10px);
        box-shadow: 0 1.5rem 3rem rgba(18, 29, 88, 0.3) !important;
    }
    
    /* Text color change on hover */
    .hover-card:hover .card-body * {
        color: white !important;
    }
    
    .hover-card:hover .rounded-circle {
        background-color: rgba(255, 255, 255, 0.2) !important;
    }
    
    .ls-1 {
        letter-spacing: 2px;
    }
    
    /* Typewriter cursor animation */
    .typewriter-cursor,
    .typewriter-cursor-2 {
        display: inline-block;
        animation: blink 0.7s infinite;
        color: #121D58;
        font-weight: 400;
    }
    
    @keyframes blink {
        0%, 50% { opacity: 1; }
        51%, 100% { opacity: 0; }
    }
    
    /* Fade-in animation for text */
    .fade-in-text {
        opacity: 0;
        animation: fadeIn 1s ease-in forwards;
        animation-delay: 2s; /* After typewriter finishes */
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    /* Floating animation for logo */
    .floating-logo {
        animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: rotate(-2deg) translateY(0px); }
        50% { transform: rotate(-2deg) translateY(-10px); }
    }
</style>

<script>
    // Typewriter effect
    document.addEventListener('DOMContentLoaded', function() {
        const text = "Membangun Tenaga Kerja\nKompeten & Profesional";
        const typewriterElement = document.getElementById('typewriter');
        let index = 0;
        
        function type() {
            if (index < text.length) {
                const char = text.charAt(index);
                if (char === '\n') {
                    typewriterElement.innerHTML += '<br>';
                } else {
                    typewriterElement.innerHTML += char;
                }
                index++;
                setTimeout(type, 50); // Speed: 50ms per character
            } else {
                // Hide cursor after typing is complete
                setTimeout(() => {
                    document.querySelector('.typewriter-cursor').style.display = 'none';
                }, 500);
            }
        }
        
        // Start typing after a short delay
        setTimeout(type, 300);
        

        
        // Typewriter effect for "Komitmen Kami Untuk Anda"
        const commitmentText = "Komitmen Kami Untuk Anda";
        const commitmentElement = document.getElementById('typewriter-commitment');
        
        const typeCommitment = () => {
            let index = 0;
            const type = () => {
                if (index < commitmentText.length) {
                    commitmentElement.innerHTML += commitmentText.charAt(index);
                    index++;
                    setTimeout(type, 60); // Slightly slower for readability
                } else {
                    // Hide cursor after typing is complete
                    setTimeout(() => {
                        const cursor = document.querySelector('.typewriter-cursor-2');
                        if (cursor) cursor.style.display = 'none';
                    }, 500);
                }
            };
            type();
        };
        
        // Trigger commitment typewriter when section is in viewport
        const commitmentSection = document.getElementById('typewriter-commitment');
        if (commitmentSection) {
            const commitmentObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        typeCommitment();
                        commitmentObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });
            
            commitmentObserver.observe(commitmentSection);
        }
    });
</script>

<!-- AOS JS - Animate On Scroll -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    // Initialize AOS with custom settings
    AOS.init({
        duration: 800,  // Animation duration
        once: true,     // Animation happens only once
        offset: 100     // Trigger point from bottom of viewport
    });
</script>

<?php require_once '../includes/footer.php'; ?>
