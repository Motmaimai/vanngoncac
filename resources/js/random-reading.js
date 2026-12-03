const reader = document.querySelector('[data-random-reading]');

if (reader) {
    const figure = reader.querySelector('figure');
    const quote = figure.querySelector('blockquote');
    const attribution = figure.querySelector('[data-reading-attribution]');
    const source = figure.querySelector('[data-reading-source]');
    const button = reader.querySelector('.random-reading-next');
    const controls = button.parentElement;
    const status = controls.querySelector('[role="status"]');
    const hint = controls.querySelector('[data-reading-hint]');
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
    const historyLimit = 32;
    const cacheLifetime = 45_000;
    const entries = [{
        id: Number(reader.dataset.id), content: quote.textContent,
        attribution: attribution.textContent.replace(/^— /, ''), source_status: source.textContent,
    }];
    let index = 0;
    let queue = [];
    let loading;
    let moving = false;
    let hasNext = !controls.hidden;
    let wheelTotal = 0;
    let wheelUsed = false;
    let wheelTimer;
    let touch;
    let hintSeen = false;
    let eventQueue = Promise.resolve();

    try { hintSeen = sessionStorage.getItem('vnc-reading-hint') === '1'; } catch {}
    hint.hidden = hintSeen || !matchMedia('(pointer: coarse)').matches;

    function interact() {
        hint.hidden = true;
        try { sessionStorage.setItem('vnc-reading-hint', '1'); } catch {}
    }

    function send(event, id = null, advance = false) {
        const deliver = () => fetch(reader.dataset.events, {
            method: 'POST', keepalive: true,
            headers: {'X-CSRF-TOKEN': csrf, 'Content-Type': 'application/json', Accept: 'application/json'},
            body: JSON.stringify({ event, id, advance }),
        }).catch(() => {});
        if (event === 'exit') deliver();
        else eventQueue = eventQueue.then(deliver);
    }

    function removeExpired() {
        queue = queue.filter(item => item.expires > Date.now());
    }

    function fill() {
        if (loading) return loading;
        removeExpired();
        if (!hasNext || queue.length > 1) return Promise.resolve();
        const url = new URL(reader.dataset.endpoint);
        url.searchParams.set('limit', '4');
        loading = fetch(url, {headers: {Accept: 'application/json'}, cache: 'no-store'})
            .then(response => {
                if (!response.ok) throw new Error('Reading unavailable');
                return response.json();
            })
            .then(result => {
                hasNext = result.hasNext;
                const expires = Date.now() + cacheLifetime;
                queue.push(...result.quotes.map(item => ({...item, expires})));
            })
            .finally(() => { loading = null; });
        return loading;
    }

    function updateStatus(message = '') {
        status.textContent = message;
        status.hidden = !message;
    }

    function display(item, direction, advance) {
        quote.textContent = item.content;
        quote.classList.toggle('random-reading-long', [...item.content].length > 240 || (item.content.match(/\n/g)?.length ?? 0) > 3);
        attribution.textContent = item.attribution ? '— ' + item.attribution : '';
        attribution.hidden = !item.attribution;
        source.textContent = item.source_status;
        window.scrollTo({top: 0, behavior: 'instant'});
        if (!reducedMotion.matches) {
            figure.getAnimations().forEach(animation => animation.cancel());
            figure.animate([
                { opacity: .35, transform: `translateY(${direction * 8}px)` },
                { opacity: 1, transform: 'translateY(0)' },
            ], {duration: 220, easing: 'ease-out'});
        }
        send(direction > 0 ? 'next' : 'previous', item.id, advance);
    }

    async function move(direction) {
        if (moving || (direction < 0 && index === 0)) return;
        interact();
        updateStatus();

        if (entries[index + direction]) {
            index += direction;
            display(entries[index], direction, false);
            return;
        }

        if (!hasNext && !queue.length) return;
        moving = true;
        try {
            removeExpired();
            if (!queue.length) {
                button.setAttribute('aria-busy', 'true');
                updateStatus('Đang tìm lời văn tiếp theo…');
                await fill();
            }

            // A stale batch can end with the current item after a publication change.
            while (queue[0]?.id === entries[index].id) queue.shift();
            const item = queue.shift();
            if (item) {
                entries.push(item);
                if (entries.length > historyLimit) entries.shift();
                index = entries.length - 1;
                updateStatus();
                display(item, direction, true);
                fill().catch(() => {});
            } else {
                updateStatus(hasNext ? 'Chưa tải được lời văn tiếp theo. Hãy thử lại.' : 'Thư các chưa có thêm lời văn.');
            }
        } catch {
            updateStatus('Chưa tải được lời văn tiếp theo. Hãy thử lại.');
        } finally {
            button.removeAttribute('aria-busy');
            moving = false;
        }
    }

    function selectedText() {
        return Boolean(window.getSelection()?.toString());
    }

    function atEdge(direction) {
        const viewport = document.scrollingElement;
        return direction > 0
            ? viewport.scrollHeight - viewport.clientHeight - viewport.scrollTop <= 2
            : viewport.scrollTop <= 2;
    }

    function exit() {
        const previous = document.referrer ? new URL(document.referrer) : null;
        if (previous?.origin === location.origin && previous.pathname !== location.pathname && history.length > 1) history.back();
        else location.replace(reader.dataset.home);
    }

    button.setAttribute('role', 'button');
    button.addEventListener('click', event => {
        event.preventDefault();
        move(1);
    });
    button.addEventListener('keydown', event => {
        if (event.key !== ' ' || event.repeat) return;
        event.preventDefault();
        move(1);
    });

    document.addEventListener('keydown', event => {
        if (event.defaultPrevented || event.repeat || event.altKey || event.ctrlKey || event.metaKey || event.shiftKey || selectedText()) return;
        if (event.key === 'Escape') {
            exit();
            return;
        }
        if (event.target.closest?.('a,button,input,textarea,select,[contenteditable]')) return;
        const direction = event.key === 'ArrowUp' ? -1 : (['ArrowDown', ' '].includes(event.key) ? 1 : 0);
        if (!direction || !atEdge(direction) || (direction < 0 ? index === 0 : !hasNext)) return;
        event.preventDefault();
        move(direction);
    });

    window.addEventListener('wheel', event => {
        clearTimeout(wheelTimer);
        wheelTimer = setTimeout(() => { wheelUsed = false; wheelTotal = 0; }, 220);
        if (event.ctrlKey || event.shiftKey || selectedText() || Math.abs(event.deltaX) > Math.abs(event.deltaY)) return;
        const direction = Math.sign(event.deltaY);
        if (!atEdge(direction)) {
            // Finish scrolling a long passage before a new gesture can change it.
            wheelUsed = true;
            return;
        }
        if (wheelUsed) return;
        wheelTotal += event.deltaY * (event.deltaMode === 1 ? 16 : event.deltaMode === 2 ? 100 : 1);
        if (Math.abs(wheelTotal) >= 70) {
            wheelUsed = true;
            if (event.cancelable && (wheelTotal > 0 ? hasNext : index > 0)) event.preventDefault();
            move(Math.sign(wheelTotal));
        }
    }, {passive: false});

    window.addEventListener('touchstart', event => {
        if (event.touches.length !== 1 || event.target.closest?.('button,a')) {
            touch = null;
            return;
        }
        const point = event.touches[0];
        touch = {x: point.clientX, y: point.clientY, id: point.identifier, started: performance.now(), top: atEdge(-1), bottom: atEdge(1)};
    }, {passive: true});
    window.addEventListener('touchcancel', () => { touch = null; }, {passive: true});
    reader.addEventListener('touchmove', event => {
        if (!touch || event.touches.length !== 1 || selectedText() || !event.cancelable) return;
        const point = event.touches[0];
        const delta = touch.y - point.clientY;
        if (Math.abs(delta) < 8 || Math.abs(delta) < Math.abs(touch.x - point.clientX) * 1.35) return;
        const direction = Math.sign(delta);
        const canSwitch = direction > 0 ? touch.bottom && hasNext : touch.top && index > 0;
        if (canSwitch && atEdge(direction)) event.preventDefault();
    }, {passive: false});
    window.addEventListener('touchend', event => {
        const start = touch;
        touch = null;
        if (!start || selectedText() || performance.now() - start.started > 650) return;
        const point = [...event.changedTouches].find(item => item.identifier === start.id);
        if (!point) return;
        const delta = start.y - point.clientY;
        const direction = Math.sign(delta);
        if (Math.abs(delta) < 64 || Math.abs(delta) < Math.abs(start.x - point.clientX) * 1.35) return;
        if ((direction > 0 ? start.bottom : start.top) && atEdge(direction)) move(direction);
    }, {passive: true});

    window.addEventListener('pagehide', () => send('exit'), {once: true});
    send('open', entries[0].id);
    fill().catch(() => {});
}
