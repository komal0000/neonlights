// Turns the list of free times into a calendar of the next weeks. The list stays in the form and holds the chosen time.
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
    const days = Object.keys(slots);
    // After "that time is no longer free" the calendar stays on the day the visitor chose.
    let day = slots[form.dataset.day] ? form.dataset.day : days[0];

    const grid = make('div', { className: 'picker-days', role: 'group', ariaLabel: 'Day' });
    const times = make('div', { className: 'picker-times', role: 'group' });
    const chosen = make('p', { className: 'picker-chosen', role: 'status' });

    const press = (group, button) => group.querySelectorAll('button').forEach((other) => (other.ariaPressed = String(other === button)));
    const say = (problem) => {
        chosen.classList.toggle('form-error', Boolean(problem));
        if (problem || !select.value) return (chosen.textContent = problem || `${long(day)}: choose a time.`);
        // People abroad also see the time on their own clock. Nepal is 5 hours 45 minutes ahead of UTC.
        const moment = new Date(`${select.value.replace(' ', 'T')}:00+05:45`);
        const own = moment.getTimezoneOffset() === -345 ? '' : ` Your clock: ${moment.toLocaleString('en-GB', { weekday: 'short', hour: 'numeric', minute: '2-digit' })}.`;
        chosen.textContent = `${long(day)}, ${select.selectedOptions[0].text}, Nepal time.${own}`;
    };
    const drawTimes = () => {
        times.ariaLabel = `Time on ${long(day)}`;
        times.replaceChildren(...slots[day].map((option) => {
            const button = make('button', { type: 'button', textContent: option.text, ariaPressed: String(option.selected) });
            button.addEventListener('click', () => {
                select.value = option.value;
                press(times, button);
                say();
            });
            return button;
        }));
    };
    const drawDays = () => {
        grid.append(...['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'].map((name) => make('span', { textContent: name, ariaHidden: 'true' })));
        const date = new Date(`${days[0]}T12:00:00Z`);
        date.setUTCDate(date.getUTCDate() - date.getUTCDay());
        for (let value, first = true; (value = date.toISOString().slice(0, 10)) <= days.at(-1); date.setUTCDate(date.getUTCDate() + 1), first = false) {
            const label = first || date.getUTCDate() === 1 ? words(value, { day: 'numeric', month: 'short' }) : date.getUTCDate();
            const button = make('button', { type: 'button', textContent: label, disabled: !slots[value], ariaPressed: String(value === day), ariaLabel: long(value) });
            const picked = value;
            button.addEventListener('click', () => {
                day = picked;
                select.value = '';
                press(grid, button);
                drawTimes();
                say();
            });
            grid.append(button);
        }
    };

    if (day) {
        select.hidden = true;
        select.required = false; // a hidden field with "required" stops the form without a message
        select.after(make('div', { className: 'picker' }, grid, times, chosen));
        const error = document.getElementById('slot-error');
        if (error) select.before(error); // above the calendar, where people look first
        drawDays();
        drawTimes();
        say();
        form.addEventListener('submit', (event) => {
            if (select.value) return;
            event.preventDefault();
            say('Choose a time first.');
            times.firstElementChild.focus();
        });
    }
}
