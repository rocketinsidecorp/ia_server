(() => {
  'use strict';

  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

  /* ---------- Header and mobile menu ---------- */
  const header = $('.site-header');
  const toggle = $('.nav-toggle');
  const nav = $('#menu-principal');

  const setMenu = (open) => {
    toggle.setAttribute('aria-expanded', String(open));
    nav.classList.toggle('is-open', open);
    document.body.classList.toggle('menu-open', open);
  };

  if (header && toggle && nav) {
    toggle.addEventListener('click', () => setMenu(toggle.getAttribute('aria-expanded') !== 'true'));
    nav.addEventListener('click', (event) => {
      if (event.target.closest('a')) setMenu(false);
    });
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
        setMenu(false);
        toggle.focus();
      }
    });
    document.addEventListener('click', (event) => {
      if (!header.contains(event.target)) setMenu(false);
    });
    window.matchMedia('(min-width: 1081px)').addEventListener('change', (query) => {
      if (query.matches) setMenu(false);
    });
  }

  /* ---------- Scroll state: header shadow and timeline progress ---------- */
  const timeline = $('.timeline');
  let scheduled = false;

  const onScroll = () => {
    scheduled = false;
    if (header) header.classList.toggle('is-scrolled', window.scrollY > 8);
    if (timeline) {
      const box = timeline.getBoundingClientRect();
      const line = window.innerHeight * 0.65;
      const progress = Math.min(1, Math.max(0, (line - box.top) / box.height));
      timeline.style.setProperty('--progress', progress.toFixed(3));
      $$('.step', timeline).forEach((step) => {
        step.classList.toggle('is-active', step.getBoundingClientRect().top < line);
      });
    }
  };
  window.addEventListener('scroll', () => {
    if (!scheduled) {
      scheduled = true;
      window.requestAnimationFrame(onScroll);
    }
  }, { passive: true });
  onScroll();

  /* ---------- Reveal on scroll (only for content still below the fold) ---------- */
  if ('IntersectionObserver' in window && !reducedMotion.matches) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
        // Restore the card's own transitions once the entrance is over.
        window.setTimeout(() => entry.target.classList.remove('reveal', 'is-visible'), 800);
      });
    }, { rootMargin: '0px 0px -8% 0px' });

    $$('.section-head, .card, .tech, .step').forEach((element) => {
      if (element.getBoundingClientRect().top > window.innerHeight) {
        element.classList.add('reveal');
        observer.observe(element);
      }
    });
  }

  /* ---------- Card spotlight ---------- */
  $$('.card:not(.contact-form)').forEach((card) => {
    card.addEventListener('pointermove', (event) => {
      const box = card.getBoundingClientRect();
      card.style.setProperty('--mx', `${event.clientX - box.left}px`);
      card.style.setProperty('--my', `${event.clientY - box.top}px`);
    });
  });

  /* ---------- Technology filter ---------- */
  const filters = $$('.filter');
  filters.forEach((button) => {
    button.addEventListener('click', () => {
      const group = button.dataset.filter;
      filters.forEach((other) => other.setAttribute('aria-pressed', String(other === button)));
      $$('.tech').forEach((item) => {
        item.hidden = group !== 'todas' && item.dataset.group !== group;
      });
    });
  });

  /* ---------- Interactive background ---------- */
  const canvas = $('.hero-canvas');
  const context = canvas ? canvas.getContext('2d') : null;

  if (context) {
    let width = 0;
    let height = 0;
    let points = [];
    let frame = 0;
    let onScreen = true;
    const pointer = { x: -1000, y: -1000 };

    const resize = () => {
      const ratio = Math.min(window.devicePixelRatio || 1, 2);
      width = canvas.clientWidth;
      height = canvas.clientHeight;
      canvas.width = Math.round(width * ratio);
      canvas.height = Math.round(height * ratio);
      context.setTransform(ratio, 0, 0, ratio, 0, 0);

      const count = Math.min(70, Math.round((width * height) / 18000));
      points = Array.from({ length: count }, () => ({
        x: Math.random() * width,
        y: Math.random() * height,
        vx: (Math.random() - 0.5) * 0.22,
        vy: (Math.random() - 0.5) * 0.22,
      }));
    };

    const link = (a, b, limit, color, strength) => {
      const distance = Math.hypot(a.x - b.x, a.y - b.y);
      if (distance >= limit) return;
      context.strokeStyle = `rgba(${color}, ${(1 - distance / limit) * strength})`;
      context.beginPath();
      context.moveTo(a.x, a.y);
      context.lineTo(b.x, b.y);
      context.stroke();
    };

    const draw = () => {
      context.clearRect(0, 0, width, height);
      points.forEach((point, index) => {
        context.fillStyle = 'rgba(140, 170, 255, 0.55)';
        context.beginPath();
        context.arc(point.x, point.y, 1.4, 0, Math.PI * 2);
        context.fill();
        for (let next = index + 1; next < points.length; next += 1) {
          link(point, points[next], 120, '110, 130, 255', 0.22);
        }
        link(point, pointer, 180, '125, 211, 252', 0.55);
      });
    };

    const step = () => {
      points.forEach((point) => {
        point.x += point.vx;
        point.y += point.vy;
        if (point.x < 0 || point.x > width) point.vx *= -1;
        if (point.y < 0 || point.y > height) point.vy *= -1;
      });
      draw();
      frame = window.requestAnimationFrame(step);
    };

    const sync = () => {
      window.cancelAnimationFrame(frame);
      if (reducedMotion.matches) draw();
      else if (onScreen && !document.hidden) frame = window.requestAnimationFrame(step);
    };

    canvas.parentElement.addEventListener('pointermove', (event) => {
      const box = canvas.getBoundingClientRect();
      pointer.x = event.clientX - box.left;
      pointer.y = event.clientY - box.top;
    });
    canvas.parentElement.addEventListener('pointerleave', () => {
      pointer.x = -1000;
      pointer.y = -1000;
    });

    let lastWidth = window.innerWidth;
    window.addEventListener('resize', () => {
      // Mobile browsers fire resize when the address bar moves; ignore those.
      if (window.innerWidth === lastWidth) return;
      lastWidth = window.innerWidth;
      resize();
      sync();
    });
    document.addEventListener('visibilitychange', sync);
    reducedMotion.addEventListener('change', sync);
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(([entry]) => {
        onScreen = entry.isIntersecting;
        sync();
      }).observe(canvas);
    }

    resize();
    sync();
  }

  /* ---------- Contact form ---------- */
  const form = $('#form-contato');
  if (!form) return;

  const status = $('.form-status', form);
  const submit = $('button[type="submit"]', form);
  const fields = ['name', 'email', 'phone', 'company', 'service', 'message', 'consent'];
  form.noValidate = true;

  const rules = {
    name: (v) => (!v ? 'Informe seu nome completo.' : v.length < 3 ? 'Informe um nome válido, com 3 a 100 caracteres.' : ''),
    email: (v) => (!v ? 'Informe seu e-mail.' : !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v) ? 'Informe um e-mail válido, como nome@empresa.com.br.' : ''),
    phone: (v) => {
      if (!v) return '';
      const digits = v.replace(/\D/g, '').length;
      return /^[0-9 ()+.-]{8,25}$/.test(v) && digits >= 8 && digits <= 15 ? '' : 'Informe um telefone válido, com DDD.';
    },
    company: () => '',
    service: (v) => (v ? '' : 'Selecione o serviço de interesse.'),
    message: (v) => (!v ? 'Escreva sua mensagem.' : v.length < 10 ? 'A mensagem deve ter entre 10 e 2000 caracteres.' : ''),
    consent: () => (form.elements.consent.checked ? '' : 'É preciso aceitar a Política de Privacidade.'),
  };

  const showError = (field, message) => {
    const input = form.elements[field];
    const holder = $(`#erro-${field}`, form);
    if (message) input.setAttribute('aria-invalid', 'true');
    else input.removeAttribute('aria-invalid');
    holder.textContent = message;
  };

  const check = (field) => {
    const message = rules[field](form.elements[field].value.trim());
    showError(field, message);
    return !message;
  };

  const setStatus = (message, kind) => {
    status.textContent = message;
    status.classList.toggle('is-success', kind === 'success');
    status.classList.toggle('is-error', kind === 'error');
  };

  const focusFirstInvalid = () => {
    const first = $('[aria-invalid="true"]', form);
    if (first) first.focus();
  };

  fields.forEach((field) => {
    const input = form.elements[field];
    const revalidate = () => {
      if (input.hasAttribute('aria-invalid')) check(field);
    };
    input.addEventListener('input', revalidate);
    input.addEventListener('change', revalidate);
  });

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (submit.disabled) return;

    const valid = fields.map(check).every(Boolean);
    if (!valid) {
      setStatus('Revise os campos destacados.', 'error');
      focusFirstInvalid();
      return;
    }

    submit.disabled = true;
    submit.textContent = 'Enviando...';
    setStatus('', '');

    try {
      const response = await fetch(form.getAttribute('action'), {
        method: 'POST',
        headers: { Accept: 'application/json' },
        credentials: 'same-origin',
        body: new URLSearchParams(new FormData(form)),
      });
      const data = await response.json();

      if (data.csrf_token) form.elements.csrf_token.value = data.csrf_token;

      if (data.ok) {
        const token = form.elements.csrf_token.value;
        form.reset();
        form.elements.csrf_token.value = token;
        fields.forEach((field) => showError(field, ''));
        setStatus(data.message, 'success');
      } else {
        Object.entries(data.errors || {}).forEach(([field, message]) => {
          if (fields.includes(field)) showError(field, message);
        });
        setStatus(data.message, 'error');
        focusFirstInvalid();
      }
    } catch (error) {
      setStatus('Falha de conexão. Verifique sua rede e tente novamente.', 'error');
    } finally {
      submit.disabled = false;
      submit.textContent = 'Enviar mensagem';
    }
  });

  /* Service links preselect the option without reloading the page. */
  $$('[data-service]').forEach((anchor) => {
    anchor.addEventListener('click', (event) => {
      if (event.ctrlKey || event.metaKey || event.shiftKey) return;
      event.preventDefault();
      form.elements.service.value = anchor.dataset.service;
      showError('service', '');
      $('#contato').scrollIntoView();
      window.history.replaceState(null, '', '#contato');
      form.elements.name.focus({ preventScroll: true });
    });
  });
})();
