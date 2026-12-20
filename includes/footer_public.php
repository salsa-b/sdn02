</main>

<footer class="footer-dark mt-auto">
  <div class="container">
    <div class="row g-4 pb-4 border-bottom border-secondary border-opacity-25 justify-content-between">
      <div class="col-lg-6">
        <div class="d-flex align-items-center gap-3 mb-3">
          <img src="assets/img/logo-tut-wuri.jpg" alt="Logo Tut Wuri Handayani" width="38" height="38" class="bg-white rounded p-1" style="object-fit:contain;">
          <div>
            <strong class="text-white d-block"><?= e($cfg['nama_sekolah']) ?></strong>
            <small>NPSN <?= e($cfg['npsn']) ?> | Akreditasi <?= e($cfg['akreditasi']) ?></small>
          </div>
        </div>
        <p class="mb-0" style="max-width:380px;">
          Website resmi informasi sekolah untuk menyajikan profil, program pendidikan, berita kegiatan, dan galeri dokumentasi sekolah.
        </p>
      </div>
      <div class="col-lg-5 col-md-6">
        <h6 class="text-white fw-bold mb-3">Kontak &amp; Alamat</h6>
        <ul class="list-unstyled mb-0">
          <li class="mb-2"><?= e($cfg['alamat']) ?></li>
          <li class="mb-1">Telp/WA: <a href="https://wa.me/62<?= e(ltrim(preg_replace('/\D+/', '', $cfg['telepon']), '0')) ?>" target="_blank" rel="noopener"><?= e($cfg['telepon']) ?></a></li>
          <li>Email: <a href="mailto:<?= e($cfg['email']) ?>"><?= e($cfg['email']) ?></a></li>
        </ul>
      </div>
    </div>
    <div class="d-flex flex-wrap justify-content-between align-items-center pt-3 gap-2" style="font-size:0.8rem;">
      <span>&copy; 2026 <?= e($cfg['nama_sekolah']) ?>. Tahun Pelajaran <?= e($cfg['tahun_ajaran']) ?>.</span>
      <span>Kecamatan Kotabumi Selatan, Lampung Utara</span>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const nav = document.getElementById('mainNavbar');
  if (nav) {
    window.addEventListener('scroll', () => {
      nav.classList.toggle('scrolled', window.scrollY > 12);
    });
  }

  // Click glow / ripple effect pada tombol
  document.querySelectorAll('.btn').forEach((btn) => {
    btn.addEventListener('click', function (e) {
      const rect = this.getBoundingClientRect();
      const ripple = document.createElement('span');
      const size = Math.max(rect.width, rect.height);
      ripple.className = 'btn-ripple';
      ripple.style.width = ripple.style.height = size + 'px';
      ripple.style.left = e.clientX - rect.left - size / 2 + 'px';
      ripple.style.top = e.clientY - rect.top - size / 2 + 'px';
      this.appendChild(ripple);
      setTimeout(() => ripple.remove(), 600);
    });
  });

  // Scroll reveal halus dengan stagger + animasi angka statistik
  const revealTargets = document.querySelectorAll('section, .card-clean, .stats-bar, .cta-box');
  revealTargets.forEach((el, idx) => {
    el.classList.add('reveal-up');
    if (el.classList.contains('card-clean')) {
      el.style.transitionDelay = ((idx % 3) * 70) + 'ms';
    }
  });
  if ('IntersectionObserver' in window) {
    const obs = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          entry.target.querySelectorAll('.stat-item .fs-2').forEach((numEl) => {
            const target = parseInt(numEl.textContent.trim(), 10);
            if (!isNaN(target) && target > 0 && !numEl.dataset.counted) {
              numEl.dataset.counted = '1';
              let current = 0;
              const step = Math.max(1, Math.ceil(target / 24));
              const timer = setInterval(() => {
                current += step;
                if (current >= target) {
                  numEl.textContent = target;
                  clearInterval(timer);
                } else {
                  numEl.textContent = current;
                }
              }, 24);
            }
          });
          obs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.08 });
    revealTargets.forEach((el) => obs.observe(el));
  } else {
    revealTargets.forEach((el) => el.classList.add('is-visible'));
  }
</script>
</body>
</html>
