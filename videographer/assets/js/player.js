(() => {
	'use strict';

	const dialog = document.querySelector('.player-dialog');
	const pauseButton = document.querySelector('.motion-control');
	const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
	const hover = window.matchMedia('(hover: hover)');
	const previews = Array.from(document.querySelectorAll('video.preview'));
	const visible = new Set();
	let paused = false;

	function updatePreview(video) {
		const card = video.closest('.project-card');
		const held = (hover.matches && card.matches(':hover')) || card.matches(':focus-within');
		if (paused || motion.matches || document.hidden || dialog?.open || held || !visible.has(card)) {
			video.pause();
			video.hidden = motion.matches || Boolean(video.error);
			return;
		}
		if (video.error) return;
		if (!video.hasAttribute('src')) video.src = video.dataset.src;
		video.hidden = false;
		video.play().catch((error) => {
			if (error.name !== 'AbortError') video.hidden = true;
		});
	}

	const refresh = () => previews.forEach(updatePreview);
	if (previews.length && 'IntersectionObserver' in window) {
		const observer = new IntersectionObserver((entries) => {
			for (const entry of entries) {
				if (entry.isIntersecting) visible.add(entry.target);
				else visible.delete(entry.target);
				updatePreview(entry.target.querySelector('video'));
			}
		});
		for (const video of previews) {
			const card = video.closest('.project-card');
			observer.observe(card);
			video.addEventListener('playing', () => video.classList.add('playing'));
			card.addEventListener('pointerenter', () => updatePreview(video));
			card.addEventListener('pointerleave', () => updatePreview(video));
			card.addEventListener('focusin', () => updatePreview(video));
			card.addEventListener('focusout', () => requestAnimationFrame(() => updatePreview(video)));
			video.addEventListener('error', () => { video.hidden = true; });
		}
		function updateMotion() {
			pauseButton.hidden = motion.matches;
			refresh();
		}
		pauseButton.addEventListener('click', () => {
			paused = !paused;
			pauseButton.setAttribute('aria-pressed', String(paused));
			refresh();
		});
		motion.addEventListener('change', updateMotion);
		document.addEventListener('visibilitychange', refresh);
		updateMotion();
	}

	if (!dialog || typeof dialog.showModal !== 'function') return;
	const player = dialog.querySelector('video');
	const status = dialog.querySelector('.playback-error');
	let opener;
	for (const link of document.querySelectorAll('.film-link')) {
		link.addEventListener('click', (event) => {
			if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
			event.preventDefault();
			opener = link;
			dialog.querySelector('h2').textContent = link.dataset.title;
			status.hidden = true;
			status.querySelector('a').href = link.href;
			dialog.showModal();
			document.body.classList.add('player-open');
			refresh();
			player.src = link.href;
			player.play().catch(() => { /* Native controls allow manual playback. */ });
		});
	}
	player.addEventListener('error', () => { if (dialog.open) status.hidden = false; });
	dialog.addEventListener('click', (event) => { if (event.target === dialog) dialog.close(); });
	dialog.addEventListener('close', () => {
		player.pause();
		player.removeAttribute('src');
		player.load();
		document.body.classList.remove('player-open');
		opener?.focus({ preventScroll: true });
		refresh();
	});
})();
