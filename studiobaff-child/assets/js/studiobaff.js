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
	const h = document.getElementById('header-outer');
	if (h && getComputedStyle(h).position === 'fixed') document.documentElement.style.setProperty('--sb-header', h.offsetHeight + 'px');

	/* Kapitel: Punkte rechts, sanftes Einrasten */
	const sl = [...document.querySelectorAll('.sb-slide[data-ch]')];
	if (sl.length > 1) {
		document.documentElement.classList.add('sb-snap');
		const nav = document.createElement('nav');
		nav.className = 'sb-dots';
		nav.setAttribute('aria-label', (window.sbI18n && window.sbI18n.chapters) || 'Kapitel');
		nav.innerHTML = sl.map((x, i) => `<a href="#" data-i="${i}" aria-label="${x.dataset.ch.replace(/"/g, '&quot;')}"><span></span><i></i></a>`).join('');
		nav.querySelectorAll('span').forEach((s, i) => { s.textContent = sl[i].dataset.ch; });
		document.body.append(nav);
		nav.addEventListener('click', e => {
			const a = e.target.closest('a');
			if (!a) return;
			e.preventDefault();
			sl[+a.dataset.i].scrollIntoView({ behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
		});
		const io = new IntersectionObserver(es => {
			for (const x of es) if (x.isIntersecting) {
				const i = sl.indexOf(x.target);
				for (const a of nav.children) a.setAttribute('aria-current', +a.dataset.i === i);
			}
		}, { threshold: .5 });
		sl.forEach(x => io.observe(x));
	}

	const bar = document.querySelector('.sb-pbar');
	if (bar) {
		document.addEventListener('keydown', e => {
			if (e.target.closest('input,textarea,select,[contenteditable]')) return;
			const go = { ArrowLeft: 'prev', ArrowRight: 'next', Escape: 'index' }[e.key];
			const a = go && bar.querySelector(`[data-go="${go}"]`);
			if (a) location.href = a.href;
		});
	}

	// Showreel im Hero: Quelle erst jetzt setzen; bei reduzierter Bewegung/Datensparmodus Standbild mit Startknopf.
	const still = matchMedia('(prefers-reduced-motion: reduce)').matches || (navigator.connection && navigator.connection.saveData);
	document.querySelectorAll('.sb-reel').forEach(f => {
		const v = f.querySelector('video'), b = f.querySelector('.sb-pp');
		if (!v || !b) return;
		const en = document.documentElement.lang.startsWith('en');
		const show = playing => {
			b.hidden = false;
			f.classList.toggle('sb-still', !playing);
			b.textContent = playing ? '❚❚' : '▶';
			b.ariaLabel = playing ? (en ? 'Pause video' : 'Video anhalten') : (en ? 'Play video' : 'Video abspielen');
		};
		const start = () => {
			if (!v.getAttribute('src')) v.src = matchMedia('(max-width: 900px)').matches ? v.dataset.srcMobil : v.dataset.src;
			return v.play();
		};
		v.addEventListener('play', () => show(true));
		v.addEventListener('pause', () => show(false));
		b.addEventListener('click', () => { v.paused ? start().catch(() => {}) : v.pause(); });
		// Steht das Video, startet ein Tipp irgendwo auf die Fläche (Anhalten nur über den Knopf, damit Tippen beim Scrollen nicht stoppt).
		v.addEventListener('click', () => { if (v.paused) start().catch(() => {}); });
		// Reduzierte Bewegung/Datensparmodus: Standbild mit Startknopf. Sonst Autoplay; ist es blockiert
		// (iPhone-Stromsparmodus, Browser-Einstellung), bleibt der Startknopf statt einer stummen Fläche.
		if (still) show(false);
		else start().then(() => show(true)).catch(() => show(false));
	});

	// Galerie (Wischleiste): Pfeile und Pfeiltasten blättern um ein Bild.
	document.querySelectorAll('.sb-gal').forEach(g => {
		const st = g.querySelector('.sb-strip'), bs = g.querySelectorAll('.sb-gnav button');
		const smooth = matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth';
		const go = d => st.scrollBy({ left: d * (st.firstElementChild.offsetWidth + 12), behavior: smooth });
		const upd = () => {
			bs[0].disabled = st.scrollLeft < 4;
			bs[1].disabled = st.scrollLeft + st.clientWidth > st.scrollWidth - 4;
		};
		bs.forEach(b => b.addEventListener('click', () => go(+b.dataset.d)));
		st.addEventListener('keydown', e => {
			if (e.key === 'ArrowLeft' || e.key === 'ArrowRight') { e.preventDefault(); e.stopPropagation(); go(e.key === 'ArrowLeft' ? -1 : 1); }
		});
		st.addEventListener('scroll', upd, { passive: true });
		addEventListener('resize', upd);
		upd();
	});
})();
