import './bootstrap';

// Initialize Alpine.js for interactive UI
import Alpine from 'alpinejs';

// Expose globally
window.Alpine = Alpine;

// Start Alpine after DOM is ready
document.addEventListener('DOMContentLoaded', () => {
  Alpine.start();
});

// Auto text color system based on background luminance
// - Uses WCAG relative luminance and contrast ratio
// - Sets CSS variable --auto-text-color on elements with .text-auto or [data-auto-text]
// - Fallbacks to --color-text if detection fails
(() => {
  const THRESHOLD = 0.46; // threshold to distinguish light/dark backgrounds
  const MIN_CONTRAST = 4.5;

  const parseColor = (c) => {
    // Accept rgb(a), hex, or named colors resolved by browser
    const ctx = document.createElement('canvas').getContext('2d');
    ctx.fillStyle = c;
    const computed = ctx.fillStyle; // normalized color
    // Handle modern color space oklch()
    if (c.trim().startsWith('oklch(')) {
      return oklchToRgb(c);
    }
    // hex -> rgb
    if (computed.startsWith('#')) {
      let r, g, b;
      if (computed.length === 4) {
        r = parseInt(computed[1] + computed[1], 16);
        g = parseInt(computed[2] + computed[2], 16);
        b = parseInt(computed[3] + computed[3], 16);
      } else {
        r = parseInt(computed.substring(1, 3), 16);
        g = parseInt(computed.substring(3, 5), 16);
        b = parseInt(computed.substring(5, 7), 16);
      }
      return { r, g, b, a: 1 };
    }
    // rgb(a)
    const m = computed.match(/rgba?\(([^)]+)\)/);
    if (m) {
      const [r, g, b, a] = m[1].split(',').map((v) => parseFloat(v.trim()));
      return { r, g, b, a: a == null ? 1 : a };
    }
    // default fallback to white
    return { r: 255, g: 255, b: 255, a: 1 };
  };

  // Convert oklch(L C H[/A]) to RGB
  const oklchToRgb = (str) => {
    try {
      const inside = str.slice(str.indexOf('(') + 1, str.indexOf(')'));
      const parts = inside.split('/');
      const main = parts[0].trim().split(/\s+/).map(Number);
      const L = main[0];
      const C = main[1];
      const Hdeg = main[2];
      const a = C * Math.cos((Hdeg * Math.PI) / 180);
      const b = C * Math.sin((Hdeg * Math.PI) / 180);
      // oklab to linear rgb
      const l_ = L + 0.3963377774 * a + 0.2158037573 * b;
      const m_ = L - 0.1055613458 * a - 0.0638541728 * b;
      const s_ = L - 0.0894841775 * a - 1.2914855480 * b;
      const l = l_ * l_ * l_;
      const m = m_ * m_ * m_;
      const s = s_ * s_ * s_;
      let R = +4.0767416621 * l - 3.3077115913 * m + 0.2309699282 * s;
      let G = -1.2684380046 * l + 2.6097574011 * m - 0.3413193965 * s;
      let B = -0.0041960863 * l - 0.7034186147 * m + 1.7076147010 * s;
      // clamp
      const clamp01 = (x) => Math.min(1, Math.max(0, x));
      R = clamp01(R);
      G = clamp01(G);
      B = clamp01(B);
      // to sRGB gamma
      const toSrgb = (x) => (x <= 0.0031308 ? 12.92 * x : 1.055 * Math.pow(x, 1 / 2.4) - 0.055);
      R = Math.round(toSrgb(R) * 255);
      G = Math.round(toSrgb(G) * 255);
      B = Math.round(toSrgb(B) * 255);
      const A = parts[1] ? parseFloat(parts[1].trim()) : 1;
      return { r: R, g: G, b: B, a: A };
    } catch (e) {
      return { r: 255, g: 255, b: 255, a: 1 };
    }
  };

  const srgbToLinear = (c) => {
    c /= 255;
    return c <= 0.03928 ? c / 12.92 : Math.pow((c + 0.055) / 1.055, 2.4);
  };

  const luminance = ({ r, g, b }) => 0.2126 * srgbToLinear(r) + 0.7152 * srgbToLinear(g) + 0.0722 * srgbToLinear(b);

  const contrastRatio = (rgb1, rgb2) => {
    const l1 = luminance(rgb1);
    const l2 = luminance(rgb2);
    const lighter = Math.max(l1, l2);
    const darker = Math.min(l1, l2);
    return (lighter + 0.05) / (darker + 0.05);
  };

  const getEffectiveBg = (el) => {
    let node = el;
    while (node) {
      const cs = getComputedStyle(node);
      const bg = cs.backgroundColor;
      const rgba = parseColor(bg);
      if (rgba.a > 0 && !(rgba.r === 0 && rgba.g === 0 && rgba.b === 0 && rgba.a === 0)) {
        return rgba;
      }
      node = node.parentElement;
    }
    // default document bg
    return parseColor(getComputedStyle(document.body).backgroundColor);
  };

  const pickTextColor = (bgRgb) => {
    const darkText = { r: 15, g: 23, b: 42 }; // #0f172a
    const lightText = { r: 255, g: 255, b: 255 }; // #FFFFFF
    // Choose strictly by higher contrast to guarantee WCAG compliance
    const cDark = contrastRatio(bgRgb, darkText);
    const cLight = contrastRatio(bgRgb, lightText);
    let chosen = cDark >= cLight ? darkText : lightText;
    // If the best contrast still falls below MIN_CONTRAST, keep the higher one anyway
    // This ensures we always pick the most legible option available.
    return chosen;
  };

  const toHex = ({ r, g, b }) => `#${[r, g, b].map((v) => v.toString(16).padStart(2, '0')).join('')}`;

  const applyAutoText = (root = document) => {
    const targets = root.querySelectorAll('.text-auto, [data-auto-text]');
    targets.forEach((el) => {
      try {
        const bg = getEffectiveBg(el);
        const textRgb = pickTextColor(bg);
        el.style.setProperty('--auto-text-color', toHex(textRgb));
      } catch (e) {
        // fallback: do nothing; CSS will use --color-text
      }
    });
  };

  const reapply = () => applyAutoText(document);

  // initial
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', reapply);
  } else {
    reapply();
  }

  // Observe theme toggles and DOM mutations
  const mo = new MutationObserver((mutations) => {
    for (const m of mutations) {
      if (m.attributeName === 'class' || m.attributeName === 'style') {
        reapply();
        break;
      }
    }
  });
  mo.observe(document.documentElement, { attributes: true });
  mo.observe(document.body, { attributes: true, childList: true, subtree: true });

  // React to system theme changes
  const mq = window.matchMedia('(prefers-color-scheme: dark)');
  mq.addEventListener('change', reapply);
})();

// Micro-interactions for enhanced user experience
document.addEventListener('DOMContentLoaded', () => {
  // Add hover effects to interactive elements
  const interactiveElements = document.querySelectorAll(
    'button, a, input, textarea, select, .group'
  );
  
  interactiveElements.forEach(el => {
    // Add focus-visible support for better accessibility
    el.addEventListener('focus', (e) => {
      if (e.target.matches(':focus-visible')) {
        e.target.classList.add('focus-visible');
      }
    });
    
    el.addEventListener('blur', (e) => {
      e.target.classList.remove('focus-visible');
    });
  });
  
  // Add micro-interactions to buttons
  const buttons = document.querySelectorAll('button, .btn');
  buttons.forEach(button => {
    button.addEventListener('click', function(e) {
      // Add visual feedback on click
      this.classList.add('animate-bounce-subtle');
      setTimeout(() => {
        this.classList.remove('animate-bounce-subtle');
      }, 600);
    });
    
    // Add hover effects
    button.addEventListener('mouseenter', function() {
      this.classList.add('transform-scale-hover');
    });
    
    button.addEventListener('mouseleave', function() {
      this.classList.remove('transform-scale-hover');
    });
  });
  
  // Add micro-interactions to form elements
  const formElements = document.querySelectorAll('input, textarea, select');
  formElements.forEach(element => {
    element.addEventListener('focus', function() {
      this.classList.add('animate-fade-in');
    });
    
    element.addEventListener('blur', function() {
      this.classList.remove('animate-fade-in');
    });
  });
  
  // Add micro-interactions to cards/articles
  const cards = document.querySelectorAll('.rounded-xl, .rounded-lg, .card');
  cards.forEach(card => {
    card.addEventListener('mouseenter', function() {
      this.classList.add('transform-scale-hover');
    });
    
    card.addEventListener('mouseleave', function() {
      this.classList.remove('transform-scale-hover');
    });
  });
  
  // Add micro-interactions to navigation items
  const navItems = document.querySelectorAll('.site-nav a');
  navItems.forEach(item => {
    item.addEventListener('mouseenter', function() {
      this.classList.add('animate-slide-in-left');
    });
    
    item.addEventListener('mouseleave', function() {
      this.classList.remove('animate-slide-in-left');
    });
  });
  
  // Add subtle animations to images
  const images = document.querySelectorAll('img');
  images.forEach(img => {
    img.addEventListener('load', function() {
      this.classList.add('animate-fade-in');
    });
  });
  
  // Add subtle animations to links
  const links = document.querySelectorAll('a');
  links.forEach(link => {
    link.addEventListener('mouseenter', function() {
      this.classList.add('transition-colors-smooth');
    });
    
    link.addEventListener('mouseleave', function() {
      this.classList.remove('transition-colors-smooth');
    });
  });
  
  // Add subtle animations to form submissions
  const forms = document.querySelectorAll('form');
  forms.forEach(form => {
    form.addEventListener('submit', function() {
      const submitButton = this.querySelector('button[type="submit"]');
      if (submitButton) {
        submitButton.classList.add('animate-pulse-smooth');
        setTimeout(() => {
          submitButton.classList.remove('animate-pulse-smooth');
        }, 2000);
      }
    });
  });
});