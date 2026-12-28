function initializeCourseLazyLoading() {
    const trigger = document.getElementById('loading-trigger');
    const container = document.getElementById('courses-container');

    if (!trigger || !container) return;

    const loadingText = document.getElementById('loading-text');
    const loadingSkeleton = document.getElementById('course-loading-skeleton');
    const noMore = document.getElementById('no-more-courses');
    const url = trigger.dataset.url;

    let nextPage = Number(trigger.dataset.nextPage);
    let hasMore = trigger.dataset.hasMore === '1';
    let loading = false;
    let failed = false;
    let frame = null;
    let touchY = null;

    const options = { passive: true, capture: true };

    trigger.style.overflowAnchor = 'none';

    function setText(text) {
        if (loadingText) loadingText.textContent = text;
    }

    function finish() {
        hasMore = false;
        document.removeEventListener('scroll', handleScroll, options);
        document.removeEventListener('wheel', handleWheel, options);
        document.removeEventListener('touchstart', handleTouchStart, options);
        document.removeEventListener('touchmove', handleTouchMove, options);
        document.removeEventListener('keydown', handleKeyDown);
        trigger.remove();
        noMore?.classList.remove('hidden');
    }

    async function loadMoreCourses() {
        if (loading || !hasMore) return;

        loading = true;
        failed = false;
        trigger.classList.remove('cursor-pointer');
        setText('Ładowanie kursów...');
        loadingSkeleton?.classList.remove('hidden');

        try {
            const requestUrl = new URL(url, window.location.href);
            const params = new URLSearchParams(window.location.search);
            params.set('page', String(nextPage));
            requestUrl.search = params.toString();

            const response = await fetch(requestUrl, {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!response.ok) {
                throw new Error(`Nie udało się pobrać kursów (HTTP ${response.status}).`);
            }

            const data = await response.json();

            if (typeof data.html !== 'string') {
                throw new Error('Nieprawidłowa odpowiedź serwera.');
            }

            container.insertAdjacentHTML('beforeend', data.html);

            const newNextPage = Number(data.nextPage);

            if (!data.hasMore || data.html.trim() === '' || !(newNextPage > nextPage)) {
                finish();
                return;
            }

            nextPage = newNextPage;
        } catch (error) {
            console.error(error);
            failed = true;
            trigger.classList.add('cursor-pointer');
            setText('Błąd ładowania. Kliknij, aby spróbować ponownie.');
        } finally {
            loading = false;
            loadingSkeleton?.classList.add('hidden');
        }

        if (hasMore && !failed) {
            setText('Przewiń, aby załadować więcej kursów...');
        }
    }

    function handleScroll() {
        if (frame !== null || loading || failed || !hasMore) return;

        frame = requestAnimationFrame(() => {
            frame = null;

            if (trigger.getBoundingClientRect().top <= window.innerHeight) {
                loadMoreCourses();
            }
        });
    }

    function handleWheel(event) {
        if (event.deltaY > 0) handleScroll();
    }

    function handleTouchStart(event) {
        touchY = event.touches[0].clientY;
    }

    function handleTouchMove(event) {
        const currentY = event.touches[0].clientY;

        if (touchY !== null && currentY < touchY) handleScroll();

        touchY = currentY;
    }

    function handleKeyDown(event) {
        if (event.target.closest?.('input, textarea, select, button')) return;

        if (['ArrowDown', 'PageDown', 'End', ' '].includes(event.key)) handleScroll();
    }

    if (!hasMore) {
        finish();
        return;
    }

    trigger.addEventListener('click', () => {
        if (!failed) return;

        loadMoreCourses();
    });

    document.addEventListener('scroll', handleScroll, options);
    document.addEventListener('wheel', handleWheel, options);
    document.addEventListener('touchstart', handleTouchStart, options);
    document.addEventListener('touchmove', handleTouchMove, options);
    document.addEventListener('keydown', handleKeyDown);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeCourseLazyLoading);
} else {
    initializeCourseLazyLoading();
}
