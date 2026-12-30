// Turns the list of free times into a calendar: first the day, then the time, then the visitor's details.
// The list stays in the form and holds the chosen time.
const form = document.querySelector('[data-meeting]');

const make = (tag, props = {}, ...children) => {
    const element = Object.assign(document.createElement(tag), props);
    element.append(...children);
    return element;
};
const words = (day, options) => new Date(`${day}T12:00:00Z`).toLocaleDateString('en-GB', { ...options, timeZone: 'UTC' });
const long = (day) => words(day, { weekday: 'long', day: 'numeric', month: 'long' });

if (form) {
    const select = form.elements.slot;
    const slots = {};
    [...select.options].slice(1).forEach((option) => (slots[option.value.slice(0, 10)] ||= []).push(option));
    const months = [...new Set(Object.keys(slots).map((day) => day.slice(0, 7)))];
    // After "that time is no longer free" the calendar stays on the day the visitor chose.
    let day = slots[form.dataset.day] ? form.dataset.day : '';
    let month = Math.max(0, months.indexOf(day.slice(0, 7)));

    const title = make('h2', { ariaLive: 'polite' });
    const arrow = (step, label) => {
        const button = make('button', { type: 'button', className: 'picker-arrow', ariaLabel: label });
        button.innerHTML = `<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="${step < 0 ? 'M15 5l-7 7 7 7' : 'M9 5l7 7-7 7'}"/></svg>`;
        button.addEventListener('click', () => {
            month += step;
            drawDays();
        });
        return button;
    };
    const back = arrow(-1, 'Previous month');
    const next = arrow(1, 'Next month');
    const grid = make('div', { className: 'picker-days', role: 'group', ariaLabel: 'Choose a day' });
    const dayTitle = make('h3');
    const times = make('div', { className: 'picker-times', role: 'group', ariaLabel: 'Choose a time, Nepal time' });
    const chosen = make('p', { className: 'picker-chosen', role: 'status' });

    const press = (group, button) => group.querySelectorAll('button').forEach((other) => (other.ariaPressed = String(other === button)));
    // The next step shows only when the step before it is done.
    const show = () => {
        dayTitle.hidden = times.hidden = !day;
        chosen.hidden = !select.value;
        form.classList.toggle('waiting', !select.value);
        if (!select.value) return;
        // People abroad also see the time on their own clock. Nepal is 5 hours 45 minutes ahead of UTC.
        const moment = new Date(`${select.value.replace(' ', 'T')}:00+05:45`);
        const own = moment.getTimezoneOffset() === -345 ? '' : ` Your clock: ${moment.toLocaleString('en-GB', { weekday: 'short', hour: 'numeric', minute: '2-digit' })}.`;
        chosen.textContent = `${long(day)}, ${select.selectedOptions[0].text}, Nepal time.${own}`;
    };
    const drawTimes = () => {
        dayTitle.textContent = long(day);
        times.replaceChildren(...slots[day].map((option) => {
            const button = make('button', { type: 'button', textContent: option.text, ariaPressed: String(option.selected) });
            button.addEventListener('click', () => {
                select.value = option.value;
                press(times, button);
                show();
                chosen.scrollIntoView({ block: 'center' });
            });
            return button;
        }));
    };
    const drawDays = () => {
        const first = `${months[month]}-01`;
        title.textContent = words(first, { month: 'long', year: 'numeric' });
        back.disabled = month === 0;
        next.disabled = month === months.length - 1;
        grid.replaceChildren(...['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'].map((name) => make('span', { textContent: name, ariaHidden: 'true' })));
        const date = new Date(`${first}T12:00:00Z`);
        const column = date.getUTCDay() + 1;
        for (let value; (value = date.toISOString().slice(0, 10)).startsWith(months[month]); date.setUTCDate(date.getUTCDate() + 1)) {
            const picked = value;
            const button = make('button', { type: 'button', textContent: date.getUTCDate(), disabled: !slots[value], ariaPressed: String(value === day), ariaLabel: long(value) });
            if (value === first) button.style.gridColumnStart = column;
            button.addEventListener('click', () => {
                day = picked;
                select.value = '';
                press(grid, button);
                drawTimes();
                show();
                times.scrollIntoView({ block: 'nearest' });
            });
            grid.append(button);
        }
    };

    if (months.length) {
        select.hidden = form.querySelector('label[for=slot]').hidden = true;
        select.required = false; // a hidden field with "required" stops the form without a message
        select.after(make('div', { className: 'picker' }, make('div', { className: 'picker-month' }, title, back, next), grid, dayTitle, times, chosen));
        const error = document.getElementById('slot-error');
        if (error) select.before(error); // above the calendar, where people look first
        drawDays();
        if (day) drawTimes();
        show();
        // The marked field is below the calendar. A new address, not focus(): the browser's own jump to #ask would undo that.
        const wrong = select.value && form.querySelector('[aria-invalid=true]');
        if (wrong) location.replace(`#${wrong.id}`);
    }
}
