function remember(key, value) {
    try {
        if (value === undefined) return localStorage.getItem(key);
        localStorage.setItem(key, value);
    } catch {
        return null;
    }
}

const worldBar = document.querySelector('[data-worlds]');
if (worldBar) {
    const track = worldBar.querySelector('[data-world-track]');
    const arrows = [...worldBar.querySelectorAll('[data-world-direction]')];
    const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
    const refreshArrows = () => {
        const overflowing = track.scrollWidth > worldBar.clientWidth + 1;
        worldBar.toggleAttribute('data-world-overflow', overflowing);
        arrows.forEach(arrow => { arrow.hidden = !overflowing; });
        for (const [index, arrow] of arrows.entries()) {
            const atEdge = index === 0 ? track.scrollLeft <= 1
                : track.scrollLeft + track.clientWidth >= track.scrollWidth - 1;
            arrow.setAttribute('aria-disabled', String(atEdge));
        }
    };
    track.addEventListener('scroll', refreshArrows, { passive: true });
    const observer = new ResizeObserver(refreshArrows);
    observer.observe(worldBar);
    observer.observe(track);
    document.fonts.ready.then(() => {
        refreshArrows();
        const active = track.querySelector('[aria-current]');
        if (active && active.offsetLeft + active.offsetWidth > track.clientWidth) {
            track.scrollLeft = active.offsetLeft;
        }
    });
    for (const arrow of arrows) {
        arrow.addEventListener('click', () => {
            if (arrow.getAttribute('aria-disabled') === 'true') return;
            const step = Math.max(120, track.clientWidth * .8);
            const forward = Number(arrow.dataset.worldDirection) > 0;
            const goal = track.scrollLeft + (forward ? step : -step);
            const links = [...track.querySelectorAll('a')];
            const target = forward
                ? links.find(link => link.offsetLeft - 3 >= goal)
                : links.findLast(link => link.offsetLeft - 3 <= goal);
            track.scrollTo({
                left: target ? target.offsetLeft - 3 : (forward ? track.scrollWidth : 0),
                behavior: reducedMotion.matches ? 'instant' : 'smooth',
            });
        });
    }
    refreshArrows();
}

for (const dropdown of document.querySelectorAll('[data-archive-dropdown]')) {
    const select = dropdown.querySelector('select');
    const label = dropdown.querySelector('label');
    const trigger = document.createElement('button');
    const value = document.createElement('span');
    const list = document.createElement('div');
    trigger.type = 'button';
    trigger.id = `${select.id}-trigger`;
    trigger.className = 'archive-dropdown-trigger';
    trigger.setAttribute('aria-haspopup', 'listbox');
    trigger.setAttribute('aria-expanded', 'false');
    value.id = `${select.id}-value`;
    trigger.setAttribute('aria-labelledby', `${label.id} ${value.id}`);
    trigger.append(value);
    list.id = `${select.id}-options`;
    list.className = 'archive-dropdown-list';
    list.setAttribute('role', 'listbox');
    list.setAttribute('aria-labelledby', label.id);
    list.hidden = true;
    trigger.setAttribute('aria-controls', list.id);
    const options = [...select.options].map((item, index) => {
        const option = document.createElement('button');
        option.type = 'button';
        option.tabIndex = -1;
        option.setAttribute('role', 'option');
        option.textContent = item.label;
        option.addEventListener('click', () => {
            const changed = select.selectedIndex !== index;
            select.selectedIndex = index;
            sync();
            close(true);
            if (changed) select.dispatchEvent(new Event('change', { bubbles: true }));
        });
        list.append(option);
        return option;
    });
    function sync() {
        value.textContent = select.options[select.selectedIndex]?.label ?? '';
        options.forEach((option, index) => option.setAttribute('aria-selected', String(index === select.selectedIndex)));
    }
    function close(restoreFocus = false) {
        list.hidden = true;
        trigger.setAttribute('aria-expanded', 'false');
        if (restoreFocus) trigger.focus();
    }
    function focusOption(index) {
        options[index]?.focus();
    }
    function open() {
        list.hidden = false;
        const { top, bottom } = trigger.getBoundingClientRect();
        dropdown.toggleAttribute('data-dropdown-up', window.innerHeight - bottom < list.offsetHeight + 8 && top > window.innerHeight - bottom);
        trigger.setAttribute('aria-expanded', 'true');
        focusOption(Math.max(0, select.selectedIndex));
    }
    trigger.addEventListener('click', () => list.hidden ? open() : close());
    trigger.addEventListener('keydown', (event) => {
        if (!['ArrowDown', 'ArrowUp'].includes(event.key)) return;
        event.preventDefault();
        open();
    });
    list.addEventListener('keydown', (event) => {
        const index = options.indexOf(document.activeElement);
        const destinations = { ArrowDown: index + 1, ArrowUp: index - 1, Home: 0, End: options.length - 1 };
        if (Object.hasOwn(destinations, event.key)) {
            event.preventDefault();
            focusOption(Math.max(0, Math.min(options.length - 1, destinations[event.key])));
        } else if (event.key === 'Escape') {
            event.preventDefault();
            event.stopPropagation();
            close(true);
        }
    });
    dropdown.addEventListener('focusout', (event) => {
        if (!dropdown.contains(event.relatedTarget)) close();
    });
    document.addEventListener('pointerdown', (event) => {
        if (!list.hidden && !dropdown.contains(event.target)) close();
    });
    window.addEventListener('pageshow', sync);
    select.addEventListener('change', sync);
    select.hidden = true;
    label.htmlFor = trigger.id;
    dropdown.append(trigger, list);
    sync();
}

const archiveViews = document.querySelector('[data-archive-views]');
const archiveCards = document.querySelector('[data-archive-cards]');
if (archiveViews && archiveCards) {
    const buttons = archiveViews.querySelectorAll('[data-view]');
    const setView = (value) => {
        archiveCards.dataset.view = value;
        for (const button of buttons) button.setAttribute('aria-pressed', String(button.dataset.view === value));
    };
    setView(remember('vnc-archive-view') === 'list' ? 'list' : 'gallery');
    archiveViews.hidden = false;
    for (const button of buttons) button.addEventListener('click', () => {
        setView(button.dataset.view);
        remember('vnc-archive-view', button.dataset.view);
    });
}

const sortForm = document.querySelector('[data-archive-sort]');
if (sortForm) {
    sortForm.querySelector('button[type="submit"]').hidden = true;
    sortForm.querySelector('select').addEventListener('change', () => sortForm.requestSubmit());
}

const filterLocation = document.querySelector('[data-filter-location]');
if (filterLocation && typeof HTMLDialogElement !== 'undefined') {
    const media = matchMedia('(max-width: 63.99rem)');
    const panel = filterLocation.querySelector('[data-filter-panel]');
    const dialog = filterLocation.querySelector('[data-filter-dialog]');
    const openButton = filterLocation.querySelector('[data-filter-open]');
    const closeButton = dialog.querySelector('[data-filter-close]');
    const refresh = () => {
        if (!media.matches && dialog.open) dialog.close();
        openButton.hidden = !media.matches;
        panel.hidden = media.matches && !dialog.open;
    };
    refresh();
    media.addEventListener('change', refresh);
    openButton.addEventListener('click', () => {
        dialog.append(panel);
        panel.hidden = false;
        dialog.showModal();
        closeButton.focus();
    });
    closeButton.addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            const rect = dialog.getBoundingClientRect();
            if (event.clientY < rect.top || event.clientX < rect.left || event.clientX > rect.right) dialog.close();
        }
    });
    dialog.addEventListener('close', () => {
        filterLocation.insertBefore(panel, dialog);
        refresh();
        if (media.matches) openButton.focus();
    });
}

const reader = document.querySelector('[data-reader-dialog]');
if (reader && typeof HTMLDialogElement !== 'undefined') {
    const paper = reader.querySelector('[data-reader-paper]');
    const openButton = document.querySelector('[data-reader-open]');
    const steps = [...reader.querySelectorAll('[data-reader-step]')];
    const closeButton = reader.querySelector('[data-reader-close]');
    const savedPaper = remember('vnc-reader-paper');
    paper.value = ['ivory', 'aged', 'night'].includes(savedPaper) ? savedPaper : 'ivory';
    let size = Number(remember('vnc-reader-size')) || 1.65;
    const update = () => {
        size = Math.min(2.65, Math.max(1.15, Math.round(size * 100) / 100));
        reader.dataset.paper = paper.value;
        reader.style.setProperty('--reader-size', `${size}rem`);
        steps[0].disabled = size <= 1.15;
        steps[1].disabled = size >= 2.65;
    };
    update();
    openButton.hidden = false;
    openButton.addEventListener('click', () => {
        reader.showModal();
        closeButton.focus();
    });
    closeButton.addEventListener('click', () => reader.close());
    reader.addEventListener('close', () => openButton.focus());
    paper.addEventListener('change', () => {
        update();
        remember('vnc-reader-paper', paper.value);
    });
    for (const button of steps) button.addEventListener('click', () => {
        size += Number(button.dataset.readerStep) * .15;
        update();
        remember('vnc-reader-size', String(size));
    });
}

