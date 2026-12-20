document.addEventListener('DOMContentLoaded', () => {
  const navbar = document.getElementById('navbar');
  const navToggle = document.getElementById('navToggle');
  const navLinks = document.getElementById('navLinks');

  // Sticky navbar shadow
  if (navbar) {
    window.addEventListener('scroll', () => {
      navbar.classList.toggle('scrolled', window.scrollY > 20);
    });
  }

  // Mobile menu toggle
  if (navToggle && navLinks) {
    navToggle.addEventListener('click', () => {
      const isOpen = navLinks.classList.toggle('open');
      navToggle.setAttribute('aria-expanded', String(isOpen));
    });

    navLinks.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => {
        navLinks.classList.remove('open');
        navToggle.setAttribute('aria-expanded', 'false');
      });
    });
  }

  // Render Berita (Beranda & halaman berita.html)
  const newsContainer = document.getElementById('newsContainer');
  const newsModal = document.getElementById('newsModal');
  const newsModalCat = document.getElementById('newsModalCat');
  const newsModalTitle = document.getElementById('newsModalTitle');
  const newsModalDate = document.getElementById('newsModalDate');
  const newsModalBody = document.getElementById('newsModalBody');
  const newsModalClose = document.getElementById('newsModalClose');

  if (newsContainer && Array.isArray(window.SCHOOL_NEWS)) {
    const limit = Number(newsContainer.getAttribute('data-limit')) || window.SCHOOL_NEWS.length;
    const items = window.SCHOOL_NEWS.slice(0, limit);

    newsContainer.innerHTML = items
      .map(
        (item) => `
        <article class="news-card">
          <div class="news-meta">
            <span class="news-cat">${item.kategori}</span>
            <span class="news-date">${item.tanggal}</span>
          </div>
          <h3>${item.judul}</h3>
          <p>${item.ringkasan}</p>
          ${
            item.linkLuar
              ? `<a href="${item.linkLuar}" class="news-link">Buka Halaman Terkait →</a>`
              : `<button type="button" class="news-link" data-news-id="${item.id}">Baca Selengkapnya →</button>`
          }
        </article>
      `
      )
      .join('');

    newsContainer.querySelectorAll('[data-news-id]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const id = btn.getAttribute('data-news-id');
        const found = window.SCHOOL_NEWS.find((n) => n.id === id);
        if (found && newsModal) {
          if (newsModalCat) newsModalCat.textContent = found.kategori;
          if (newsModalTitle) newsModalTitle.textContent = found.judul;
          if (newsModalDate) newsModalDate.textContent = found.tanggal;
          if (newsModalBody) newsModalBody.textContent = found.isi;
          newsModal.classList.add('open');
        }
      });
    });
  }

  if (newsModal) {
    if (newsModalClose) {
      newsModalClose.addEventListener('click', () => newsModal.classList.remove('open'));
    }
    newsModal.addEventListener('click', (e) => {
      if (e.target === newsModal) newsModal.classList.remove('open');
    });
  }

  // Program tabs
  const programTabBtns = document.querySelectorAll('[data-program-tab]');
  const programPanels = document.querySelectorAll('[data-program-panel]');

  programTabBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const target = btn.getAttribute('data-program-tab');
      programTabBtns.forEach((b) => b.classList.remove('active'));
      programPanels.forEach((p) => p.classList.remove('active'));
      btn.classList.add('active');
      const activePanel = document.querySelector(`[data-program-panel="${target}"]`);
      if (activePanel) activePanel.classList.add('active');
    });
  });

  // Teacher / Staff filter
  const staffBtns = document.querySelectorAll('[data-staff-filter]');
  const staffCards = document.querySelectorAll('.teacher-card[data-role]');

  staffBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const filter = btn.getAttribute('data-staff-filter');
      staffBtns.forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');
      staffCards.forEach((card) => {
        const role = card.getAttribute('data-role');
        card.classList.toggle('hidden', filter !== 'all' && role !== filter);
      });
    });
  });

  // Gallery filter & modal
  const galleryBtns = document.querySelectorAll('[data-gallery-filter]');
  const galleryCards = document.querySelectorAll('.gallery-card[data-category]');

  galleryBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const filter = btn.getAttribute('data-gallery-filter');
      galleryBtns.forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');
      galleryCards.forEach((card) => {
        const cat = card.getAttribute('data-category');
        card.classList.toggle('hidden', filter !== 'all' && cat !== filter);
      });
    });
  });

  const galleryModal = document.getElementById('galleryModal');
  const modalImg = document.getElementById('modalImg');
  const modalPlaceholder = document.getElementById('modalPlaceholder');
  const modalTitle = document.getElementById('modalTitle');
  const modalDesc = document.getElementById('modalDesc');
  const modalClose = document.getElementById('modalClose');

  if (galleryModal && modalTitle && modalDesc) {
    galleryCards.forEach((card) => {
      card.addEventListener('click', () => {
        const img = card.querySelector('.gallery-img');
        if (modalImg && modalPlaceholder) {
          if (img) {
            modalImg.src = img.getAttribute('src');
            modalImg.alt = img.getAttribute('alt') || '';
            modalImg.style.display = 'block';
            modalPlaceholder.style.display = 'none';
          } else {
            modalImg.style.display = 'none';
            modalPlaceholder.style.display = 'flex';
          }
        }
        modalTitle.textContent = card.querySelector('h3').textContent;
        modalDesc.textContent = card.querySelector('p').textContent;
        galleryModal.classList.add('open');
      });
    });

    if (modalClose) {
      modalClose.addEventListener('click', () => galleryModal.classList.remove('open'));
    }
    galleryModal.addEventListener('click', (e) => {
      if (e.target === galleryModal) galleryModal.classList.remove('open');
    });
  }

  // FAQ Accordion (PPDB)
  const faqItems = document.querySelectorAll('.faq-item');
  faqItems.forEach((item) => {
    const btn = item.querySelector('.faq-question');
    if (btn) {
      btn.addEventListener('click', () => item.classList.toggle('open'));
    }
  });

  // WhatsApp contact form
  const waForm = document.getElementById('waContactForm');
  if (waForm) {
    waForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const nama = document.getElementById('senderName').value.trim();
      const keperluan = document.getElementById('senderTopic').value.trim();
      const pesan = document.getElementById('senderMessage').value.trim();
      const text = `Halo Admin SDN 02 Bandar Putih,%0A%0ANama: ${encodeURIComponent(nama)}%0AKeperluan: ${encodeURIComponent(keperluan)}%0APesan: ${encodeURIComponent(pesan)}`;
      window.open(`https://wa.me/6285279494647?text=${text}`, '_blank', 'noopener');
    });
  }

  // Scroll reveal animation
  const reveals = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.1 }
    );
    reveals.forEach((el) => observer.observe(el));
  } else {
    reveals.forEach((el) => el.classList.add('visible'));
  }
});
