/* studiobaff – Filter im Projektverzeichnis, Bildvorschau, Pfeiltasten in der Projektansicht */
(() => {
	for (const box of document.querySelectorAll('.sb-index')) {
		const btns = box.querySelectorAll('.sb-filters button');
		const rows = box.querySelectorAll('.sb-row');
		const cnt = box.querySelector('.sb-sh span');
		const word = cnt ? cnt.textContent.replace(/^\d+\s*/, '') : '';
		box.querySelector('.sb-filters')?.addEventListener('click', e => {
			const b = e.target.closest('button');
			if (!b) return;
			const f = b.dataset.f;
			let n = 0;
			for (const x of btns) x.setAttribute('aria-pressed', x === b);
			for (const r of rows) {
				const on = !f || r.dataset.cats.split(' ').includes(f);
				r.hidden = !on;
				if (on) n++;
			}
			if (cnt) cnt.textContent = n + ' ' + word;
		});
		const pv = box.querySelector('.sb-pv'), pi = pv?.querySelector('img');
		const idx = box.querySelector('.sb-idx');
		if (pv && idx && matchMedia('(hover:hover)').matches) {
			idx.addEventListener('mousemove', e => {
				const a = e.target.closest('.sb-row>a');
				const src = a?.dataset.img;
				if (!src) { pv.style.opacity = 0; return; }
				if (pi.getAttribute('src') !== src) pi.setAttribute('src', src);
				pv.style.transform = `translate(${e.clientX + 24}px,${e.clientY - 100}px)`;
				pv.style.opacity = 1;
			});
			idx.addEventListener('mouseleave', () => { pv.style.opacity = 0; });
		}
	}
	const bar = document.querySelector('.sb-pbar');
	if (bar) {
		const h = document.getElementById('header-outer');
		if (h && getComputedStyle(h).position === 'fixed') document.documentElement.style.setProperty('--sb-header', h.offsetHeight + 'px');
		document.addEventListener('keydown', e => {
			if (e.target.closest('input,textarea,select,[contenteditable]')) return;
			const go = { ArrowLeft: 'prev', ArrowRight: 'next', Escape: 'index' }[e.key];
			const a = go && bar.querySelector(`[data-go="${go}"]`);
			if (a) location.href = a.href;
		});
	}
})();
