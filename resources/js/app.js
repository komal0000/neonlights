import './meeting';
import './search';

const root = document.documentElement;
root.classList.add('js');

// Phone menu
const menu = document.getElementById('menu');
const menuButton = document.querySelector('.menu-button');
const setMenu = (open) => {
    menu.classList.toggle('open', open);
    menuButton.setAttribute('aria-expanded', open);
    menuButton.textContent = open ? 'Close' : 'Menu';
};
menuButton.addEventListener('click', () => setMenu(!menu.classList.contains('open')));
document.addEventListener('click', (event) => {
    if (menu.classList.contains('open') && !event.target.closest('.top-row')) setMenu(false);
});
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && menu.classList.contains('open')) {
        setMenu(false);
        menuButton.focus();
    }
});

// "Where will the light go?": without script every place is simply listed.
document.querySelectorAll('[data-places]').forEach((section) => {
    const tabs = [...section.querySelectorAll('[role=tab]')];
    const panels = [...section.querySelectorAll('.place')];
    const show = (index, focus = false) => {
        tabs.forEach((tab, i) => {
            tab.setAttribute('aria-selected', i === index);
            tab.tabIndex = i === index ? 0 : -1;
            panels[i].hidden = i !== index;
        });
        if (focus) tabs[index].focus();
    };
    section.querySelector('[role=tablist]').hidden = false;
    panels.forEach((panel) => panel.setAttribute('role', 'tabpanel'));
    tabs.forEach((tab, i) => {
        tab.addEventListener('click', () => show(i));
        tab.addEventListener('keydown', (event) => {
            const step = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 }[event.key];
            if (!step) return;
            event.preventDefault();
            show((i + step + tabs.length) % tabs.length, true);
        });
    });
    show(0);
});

// Product pictures
document.querySelectorAll('[data-gallery]').forEach((gallery) => {
    const main = gallery.querySelector('.gallery-main img');
    const thumbs = [...gallery.querySelectorAll('.gallery-thumbs a')];
    thumbs.forEach((thumb) => thumb.addEventListener('click', (event) => {
        event.preventDefault();
        main.src = thumb.href;
        thumbs.forEach((other) => (other === thumb ? other.setAttribute('aria-current', 'true') : other.removeAttribute('aria-current')));
    }));
});

// Parts of a section arrive one after the other.
const seen = new IntersectionObserver((entries) => {
    entries.filter((entry) => entry.isIntersecting).forEach((entry, i) => {
        entry.target.style.setProperty('--wait', `${Math.min(i, 5) * 80}ms`);
        entry.target.classList.add('seen');
        seen.unobserve(entry.target);
    });
}, { rootMargin: '0px 0px -8% 0px' });
document.querySelectorAll('[data-reveal]').forEach((element) => seen.observe(element));

// The WhatsApp button must not lie on a form; next to the form there is a WhatsApp link.
const chat = document.querySelector('.chat');
const forms = new Map();
const formSeen = new IntersectionObserver((entries) => {
    entries.forEach((entry) => forms.set(entry.target, entry.isIntersecting));
    chat.classList.toggle('away', [...forms.values()].some(Boolean));
}, { rootMargin: '0px 0px -10% 0px' });
if (chat) document.querySelectorAll('.form').forEach((form) => formSeen.observe(form));

// Numbers count up when they come into view; words like "IP66" stay as they are.
const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
const count = (element) => {
    const text = element.dataset.count || element.textContent;
    const match = text.match(/^\d[\d,]*/);
    if (still || !match) return;
    const end = Number(match[0].replaceAll(',', ''));
    const start = performance.now();
    const tick = (now) => {
        const t = Math.min(Math.max((now - start) / 1100, 0), 1);
        element.textContent = Math.round(end * (1 - (1 - t) ** 4)).toLocaleString('en') + text.slice(match[0].length);
        if (t < 1) requestAnimationFrame(tick);
        else element.textContent = text;
    };
    requestAnimationFrame(tick);
};
const counted = new IntersectionObserver((entries) => entries.filter((entry) => entry.isIntersecting).forEach((entry) => {
    counted.unobserve(entry.target);
    count(entry.target);
}));
document.querySelectorAll('.facts [data-count]').forEach((element) => counted.observe(element));

// Scroll scenes. With reduced motion they stay plain sections.
const clamp = (value) => Math.min(Math.max(value, 0), 1);
const ramp = (value, from, to) => clamp((value - from) / (to - from));

const stage = (section) => {
    const items = [...section.querySelectorAll('.stage-item')];
    const nav = section.querySelector('.stage-nav');
    const buttons = [...nav.children];
    let current = -1;
    nav.hidden = false;
    const travel = () => section.offsetHeight - innerHeight;
    buttons.forEach((button, i) => button.addEventListener('click', () => scrollTo({ top: section.getBoundingClientRect().top + scrollY + travel() * (i + .5) / items.length })));
    return (p) => {
        const at = Math.min(Math.floor(p * items.length), items.length - 1);
        buttons.forEach((button, i) => button.style.setProperty('--fill', clamp(p * items.length - i)));
        items[at].style.setProperty('--s', clamp(p * items.length - at));
        if (at === current) return;
        current = at;
        items.forEach((item, i) => {
            item.classList.toggle('on', i === at);
            item.classList.toggle('past', i < at);
            i === at ? buttons[i].setAttribute('aria-current', 'true') : buttons[i].removeAttribute('aria-current');
        });
        const number = items[at].querySelector('[data-count]');
        if (number) count(number);
    };
};

const solar = (section) => {
    const steps = [...section.querySelectorAll('li')];
    const number = section.querySelector('.charge-number');
    const set = (name, value) => section.style.setProperty(name, value.toFixed(3));
    return (p) => {
        const charge = .12 + ramp(p, 0, .34) * .88 - ramp(p, .6, 1) * .4;
        set('--p', p);
        set('--e', ramp(p, .3, .44));
        set('--n', ramp(p, .5, .66));
        // LED drivers stutter once before they hold.
        set('--on', p < .47 ? 0 : p < .478 ? .7 : p < .488 ? .15 : ramp(p, .47, .53));
        set('--c', charge);
        number.textContent = `${Math.round(charge * 100)}%`;
        const at = p < .34 ? 0 : p < .62 ? 1 : 2;
        steps.forEach((step, i) => step.classList.toggle('on', i === at));
    };
};

if (!still) {
    const scenes = [...document.querySelectorAll('[data-scene]')].map((section) => {
        section.classList.add('pinned');
        return [section, 'stage' in section.dataset ? stage(section) : solar(section)];
    });
    let waiting = false;
    const draw = () => {
        waiting = false;
        scenes.forEach(([section, update]) => {
            const box = section.getBoundingClientRect();
            if (box.bottom > 0 && box.top < innerHeight) update(clamp(-box.top / (box.height - innerHeight)));
        });
    };
    const ask = () => {
        if (!waiting) requestAnimationFrame(draw);
        waiting = true;
    };
    addEventListener('scroll', ask, { passive: true });
    addEventListener('resize', ask);
    scenes.forEach(([, update]) => update(0));
    draw();
}
