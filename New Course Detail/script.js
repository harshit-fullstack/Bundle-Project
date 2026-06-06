document.addEventListener('DOMContentLoaded', () => {
  initAccordionAnimations();
  initScrollAnimations();
  initInteractiveElements();
  initExpandAll();
});

function initAccordionAnimations() {
  const accordionHeaders = document.querySelectorAll('.Detail-chapter-header');

  accordionHeaders.forEach(header => {
    header.addEventListener('click', function () {
      const chevron = this.querySelector('i');

      if (this.classList.contains('collapsed')) {
        chevron.classList.remove('bi-chevron-down');
        chevron.classList.add('bi-chevron-up');
      } else {
        chevron.classList.remove('bi-chevron-up');
        chevron.classList.add('bi-chevron-down');
      }
    });
  });
}

function initExpandAll() {
  const expandLink = document.querySelector('.Detail-expand-link');
  const collapses = document.querySelectorAll('.collapse');
  const headers = document.querySelectorAll('.Detail-chapter-header');
  let isAllExpanded = false;

  if (expandLink) {
    expandLink.addEventListener('click', (e) => {
      e.preventDefault();

      if (!isAllExpanded) {
        // Expand all
        collapses.forEach(collapse => {
          collapse.classList.add('show');
        });
        headers.forEach(header => {
          header.classList.remove('collapsed');
          const chevron = header.querySelector('i');
          chevron.classList.remove('bi-chevron-down');
          chevron.classList.add('bi-chevron-up');
        });
        expandLink.innerHTML = 'Collapse all chapters <i class="bi bi-arrow-left"></i>';
        isAllExpanded = true;
      } else {
        // Collapse all
        collapses.forEach(collapse => {
          collapse.classList.remove('show');
        });
        headers.forEach(header => {
          header.classList.add('collapsed');
          const chevron = header.querySelector('i');
          chevron.classList.remove('bi-chevron-up');
          chevron.classList.add('bi-chevron-down');
        });
        expandLink.innerHTML = 'Expand all chapters <i class="bi bi-arrow-right"></i>';
        isAllExpanded = false;
      }
    });
  }
}

function initScrollAnimations() {
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('animate-in');
      }
    });
  }, observerOptions);

  const animatedElements = document.querySelectorAll(
    '.Detail-feature-card, .lesson-card, .chapter-accordion, .Detail-description-text'
  );

  animatedElements.forEach(el => {
    observer.observe(el);
  });
}

function initInteractiveElements() {
  const buttons = document.querySelectorAll('.Detail-btn-subscribe, .Detail-btn-cart');
  buttons.forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      createRippleEffect(e, btn);
    });
  });

  const skillTags = document.querySelectorAll('.Detail-skill-tag');
  skillTags.forEach(tag => {
    tag.addEventListener('click', (e) => {
      e.preventDefault();
      tag.style.transform = 'scale(0.95)';
      setTimeout(() => {
        tag.style.transform = '';
      }, 150);
    });
  });

  const lessonCards = document.querySelectorAll('.lesson-card');
  lessonCards.forEach((card, index) => {
    card.style.setProperty('--i', index % 3);
  });

  const featureCards = document.querySelectorAll('.Detail-feature-card');
  featureCards.forEach((card, index) => {
    card.style.setProperty('--i', index);
  });
}

function createRippleEffect(e, button) {
  const ripple = document.createElement('span');
  const rect = button.getBoundingClientRect();
  const size = Math.max(rect.width, rect.height);
  const x = e.clientX - rect.left - size / 2;
  const y = e.clientY - rect.top - size / 2;

  ripple.style.cssText = `
    position: absolute;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.6);
    width: ${size}px;
    height: ${size}px;
    left: ${x}px;
    top: ${y}px;
    transform: scale(0);
    animation: ripple 0.6s ease-out;
    pointer-events: none;
  `;

  button.style.position = 'relative';
  button.style.overflow = 'hidden';
  button.appendChild(ripple);

  setTimeout(() => ripple.remove(), 600);
}

const style = document.createElement('style');
style.textContent = `
  @keyframes ripple {
    to {
      transform: scale(4);
      opacity: 0;
    }
  }

  .animate-in {
    animation: fadeInUp 0.6s ease-out forwards;
  }
`;
document.head.appendChild(style);

// Testimonial Section //
const testimonials = [
  {
    name: "Sarah Johnson",
    title: "CEO, TECH SOLUTIONS",
    text: "Working with this team has been an absolute game-changer for our business. Their attention to detail and commitment to excellence is unmatched. Every project milestone was met with professionalism and creativity that exceeded our expectations.",
    image: "https://images.pexels.com/photos/774909/pexels-photo-774909.jpeg?auto=compress&cs=tinysrgb&w=150"
  },
  {
    name: "David Chen",
    title: "DESIGNER, CREATIVE STUDIO",
    text: "The level of innovation and creative thinking brought to our projects is remarkable. They understand the perfect balance between aesthetics and functionality, delivering solutions that not only look great but work flawlessly.",
    image: "https://images.pexels.com/photos/1222271/pexels-photo-1222271.jpeg?auto=compress&cs=tinysrgb&w=150"
  },
  {
    name: "Michelle Andersson",
    title: "TITEL, FÖRETAG",
    text: "Maecenas consectetur dolor eu finibus molestie. Ut ultricies magna a nunc scelerisque, quis aliquet lacus molestie. Nullam nec pharetra quam. Sed vulputate turpis ac purus ultricies fermentum. Nulla vel metus in enim aliquam egestas. Morbi ",
    image: "https://images.pexels.com/photos/733872/pexels-photo-733872.jpeg?auto=compress&cs=tinysrgb&w=150"
  },
  {
    name: "James Wilson",
    title: "DIRECTOR, MARKETING AGENCY",
    text: "Outstanding results delivered consistently on time and within budget. Their strategic approach and deep understanding of market trends helped us achieve remarkable growth. The collaboration was seamless from start to finish.",
    image: "https://images.pexels.com/photos/220453/pexels-photo-220453.jpeg?auto=compress&cs=tinysrgb&w=150"
  },
  {
    name: "Emma Rodriguez",
    title: "FOUNDER, DIGITAL VENTURES",
    text: "An incredible partner who truly understands the digital landscape. Their innovative solutions and forward-thinking approach have transformed our online presence. The results speak for themselves with measurable improvements across all metrics.",
    image: "https://images.pexels.com/photos/415829/pexels-photo-415829.jpeg?auto=compress&cs=tinysrgb&w=150"
  }
];

let currentIndex = 2;
let autoPlayInterval;

const avatarElements = document.querySelectorAll('.Testi-avatar');
const testimonialText = document.querySelector('.Testi-testimonial-text');
const personName = document.querySelector('.Testi-person-name');
const personTitle = document.querySelector('.Testi-person-title');
const prevButton = document.querySelector('.Testi-prev-button');
const nextButton = document.querySelector('.Testi-next-button');

function getVisibleIndices(centerIndex) {
  const total = testimonials.length;
  return [
    (centerIndex - 2 + total) % total, // left-2
    (centerIndex - 1 + total) % total, // left-1
    centerIndex,                        // center
    (centerIndex + 1) % total,          // right-1
    (centerIndex + 2) % total           // right-2
  ];
}

function updateTestimonial(index) {
  currentIndex = index;
  const testimonial = testimonials[index];

  testimonialText.textContent = testimonial.text;
  personName.textContent = testimonial.name;
  personTitle.textContent = testimonial.title;

  const visibleIndices = getVisibleIndices(currentIndex);

  avatarElements.forEach((avatar, position) => {
    const testimonialIndex = visibleIndices[position];
    const testimonialData = testimonials[testimonialIndex];

    const img = avatar.querySelector('img');
    img.src = testimonialData.image;
    img.alt = testimonialData.name;

    if (position === 2) {
      avatar.classList.add('avatar-active');
    } else {
      avatar.classList.remove('avatar-active');
    }

    avatar.dataset.testimonialIndex = testimonialIndex;
  });

  resetAutoPlay();
}

function nextTestimonial() {
  const nextIndex = (currentIndex + 1) % testimonials.length;
  updateTestimonial(nextIndex);
}

function prevTestimonial() {
  const prevIndex = (currentIndex - 1 + testimonials.length) % testimonials.length;
  updateTestimonial(prevIndex);
}

function resetAutoPlay() {
  clearInterval(autoPlayInterval);
  autoPlayInterval = setInterval(nextTestimonial, 5000);
}

avatarElements.forEach((avatar) => {
  avatar.addEventListener('click', () => {
    const testimonialIndex = parseInt(avatar.dataset.testimonialIndex);
    updateTestimonial(testimonialIndex);
  });
});

nextButton.addEventListener('click', nextTestimonial);
prevButton.addEventListener('click', prevTestimonial);

updateTestimonial(currentIndex);

autoPlayInterval = setInterval(nextTestimonial, 5000);

// FAQ Section //
document.addEventListener('DOMContentLoaded', () => {
  const faqItems = document.querySelectorAll('.faq-item');
  const header = document.querySelector('.faq-header');

  if (header) {
    header.style.opacity = '0';
    header.style.transform = 'translateY(-30px)';
    header.style.transition = 'opacity 0.8s cubic-bezier(0.4, 0, 0.2, 1), transform 0.8s cubic-bezier(0.4, 0, 0.2, 1)';

    setTimeout(() => {
      header.style.opacity = '1';
      header.style.transform = 'translateY(0)';
    }, 100);
  }

  faqItems.forEach((item, index) => {
    const question = item.querySelector('.faq-question');
    const answer = item.querySelector('.faq-answer');

    question.addEventListener('click', () => {
      const isActive = item.classList.contains('active');

      faqItems.forEach(faqItem => {
        faqItem.classList.remove('active');
      });

      if (!isActive) {
        item.classList.add('active');

        setTimeout(() => {
          answer.style.animation = 'fadeInUp 0.4s cubic-bezier(0.4, 0, 0.2, 1) forwards';
        }, 50);
      } else {
        answer.style.animation = '';
      }
    });

    item.style.opacity = '0';
    item.style.transform = 'translateX(30px)';
    item.style.transition = `opacity 0.6s cubic-bezier(0.4, 0, 0.2, 1) ${index * 0.1}s, transform 0.6s cubic-bezier(0.4, 0, 0.2, 1) ${index * 0.1}s`;
  });

  setTimeout(() => {
    faqItems.forEach(item => {
      item.style.opacity = '1';
      item.style.transform = 'translateX(0)';
    });
  }, 300);

  const observerOptions = {
    threshold: 0.15,
    rootMargin: '0px'
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting && !entry.target.classList.contains('animated')) {
        entry.target.classList.add('animated');
      }
    });
  }, observerOptions);

  faqItems.forEach(item => {
    observer.observe(item);
  });
});








