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
		// Vorschaubild am Mauszeiger: folgt weich, Bilder blenden über, weicht am rechten/unteren Rand aus.
		const pv = box.querySelector('.sb-pv'), i1 = pv?.querySelector('img');
		const idx = box.querySelector('.sb-idx');
		if (pv && i1 && idx && matchMedia('(hover:hover)').matches) {
			const i2 = i1.cloneNode();
			pv.appendChild(i2);
			const k = matchMedia('(prefers-reduced-motion: reduce)').matches ? 1 : 0.2;
			let cur = i1, x = 0, y = 0, tx = 0, ty = 0, raf = 0, on = false;
			const place = () => { pv.style.translate = `${x.toFixed(1)}px ${y.toFixed(1)}px`; };
			const loop = () => {
				x += (tx - x) * k; y += (ty - y) * k; place();
				raf = Math.abs(tx - x) + Math.abs(ty - y) > 0.5 ? requestAnimationFrame(loop) : 0;
			};
			const hide = () => { on = false; pv.classList.remove('sb-on'); };
			idx.addEventListener('mouseover', e => {
				const a = e.target.closest('.sb-row>a');
				if (a?.dataset.img && !a.dataset.pre) { a.dataset.pre = '1'; new Image().src = a.dataset.img; }
			});
			idx.addEventListener('mousemove', e => {
				const a = e.target.closest('.sb-row>a');
				const src = a?.dataset.img;
				if (!src) { hide(); return; }
				if (cur.getAttribute('src') !== src) {
					const nx = cur === i1 ? i2 : i1;
					nx.setAttribute('src', src);
					nx.classList.add('on');
					cur.classList.remove('on');
					cur = nx;
				}
				const w = pv.offsetWidth, h = pv.offsetHeight;
				tx = e.clientX + 24 + w > innerWidth ? e.clientX - 24 - w : e.clientX + 24;
				ty = Math.min(Math.max(e.clientY - h / 2, 8), innerHeight - h - 8);
				if (!on) { on = true; x = tx; y = ty; place(); pv.classList.add('sb-on'); }
				if (!raf) raf = requestAnimationFrame(loop);
			});
			idx.addEventListener('mouseleave', hide);
			addEventListener('scroll', hide, { passive: true });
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
			if (!v.getAttribute('src')) v.src = matchMedia('(max-width: 900px)').matches ? (v.dataset.srcMobil || v.dataset.src) : v.dataset.src;
			return v.play();
		};
		v.addEventListener('play', () => show(true));
		v.addEventListener('pause', () => show(false));
		let halt = false; // vom Besucher angehalten
		b.addEventListener('click', () => { halt = !v.paused; halt ? v.pause() : start().catch(() => {}); });
		// Steht das Video, startet ein Tipp irgendwo auf die Fläche (Anhalten nur über den Knopf, damit Tippen beim Scrollen nicht stoppt).
		// Liegt ein ganzer Film dahinter (.sb-load), startet ein Tipp auf die Fläche diesen Film (consent.js).
		if (!f.classList.contains('sb-load')) v.addEventListener('click', () => { if (v.paused) start().catch(() => {}); });
		// Reduzierte Bewegung/Datensparmodus: Standbild mit Startknopf. Sonst Autoplay; ist es blockiert
		// (iPhone-Stromsparmodus, Browser-Einstellung), bleibt der Startknopf statt einer stummen Fläche.
		// Weiter unten auf der Seite (data-spaet): erst laden, wenn das Video ins Bild kommt, außerhalb anhalten.
		if (still) show(false);
		else if (f.hasAttribute('data-spaet') && 'IntersectionObserver' in window) {
			new IntersectionObserver(es => {
				if (!es[es.length - 1].isIntersecting) v.pause();
				else if (!halt) start().catch(() => show(false));
			}, { threshold: .15 }).observe(f);
		}
		else start().then(() => show(true)).catch(() => show(false));
	});

	// Einblenden: was gemeinsam ins Bild kommt (z. B. ein eingerastetes Kapitel), erscheint gestaffelt von oben nach unten.
	// Liste wie in studiobaff.css (html.sb-anim :is(…)); html.sb-anim setzt das Inline-Skript im <head>.
	const SB_RV = '.sb-hero h1,.sb-lead>p,.sb-sh,.sb-state p,.sb-tsvc li,.sb-card,.sb-gi,.sb-gnav,.sb-ct h2,.sb-ct p,.sb-ct .sb-btn,.sb-pg h1,.sb-intro,.sb-svc li,.sb-row,.sb-cl p,.sb-filters';
	const root = document.documentElement;
	if (root.classList.contains('sb-anim') && 'IntersectionObserver' in window) {
		const rio = new IntersectionObserver(es => {
			es.filter(e => e.isIntersecting)
				.sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top || a.boundingClientRect.left - b.boundingClientRect.left)
				.forEach((e, n) => {
					e.target.style.setProperty('--sb-d', Math.min(n, 8) * 80 + 'ms');
					e.target.classList.add('sb-in');
					rio.unobserve(e.target);
				});
		}, { rootMargin: '0px 0px -6% 0px' });
		document.querySelectorAll(SB_RV).forEach(el => rio.observe(el));
	} else root.classList.remove('sb-anim');
	root.classList.add('sb-ready');

	// Parallax im Startbild (nur Desktop, nicht bei „Bewegung reduzieren“): Video läuft langsamer als die Seite.
	const px = document.querySelector('.sb-hero .sb-reel');
	if (px && root.classList.contains('sb-anim') && matchMedia('(min-width: 901px)').matches) {
		const pxv = px.querySelector('video');
		let tick = false;
		const upd = () => {
			tick = false;
			const r = px.getBoundingClientRect();
			if (r.bottom < 0 || r.top > innerHeight) return;
			const p = Math.max(-1, Math.min(1, (innerHeight / 2 - (r.top + r.height / 2)) / innerHeight));
			pxv.style.transform = `translate3d(0,${(p * 5).toFixed(2)}%,0) scale(1.12)`;
		};
		px.classList.add('sb-px');
		addEventListener('scroll', () => { if (!tick) { tick = true; requestAnimationFrame(upd); } }, { passive: true });
		addEventListener('resize', upd);
		upd();
	}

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
