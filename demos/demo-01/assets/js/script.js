
(function(){
	'use strict';

	function $(sel, ctx){ return (ctx || document).querySelector(sel); }
	function $all(sel, ctx){ return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); }
	var REDUCED = false;
	try{ REDUCED = window.matchMedia('(prefers-reduced-motion: reduce)').matches; }catch(e){}

	var EMAIL = 'info@dentalplus.example';

	/* ============================================================
       اطلاعات تماس (نمونه) — برای شخصی‌سازی فقط همین بلوک را ویرایش کنید؛
       همه‌ی دکمه‌های تماس/واتساپ/ایمیل صفحه از همین‌جا مقدار می‌گیرند.
       ============================================================ */
	var CONTACT = {
		phoneDisplay: '۰۲۱-۱۲۳۴۵۶۷۸',
		phone: '02112345678',
		whatsapp: '982112345678'
	};
	function initContact(){
		var waDigits = String(CONTACT.whatsapp || '').replace(/[^0-9]/g, '');
		var phoneDigits = String(CONTACT.phone || '').replace(/[^0-9]/g, '');
		var waDisplay = (waDigits && waDigits !== phoneDigits) ? ('+' + waDigits) : CONTACT.phoneDisplay;
		$all('a[data-iv-contact="phone"]').forEach(function(a){ a.setAttribute('href', 'tel:' + CONTACT.phone); });
		if(waDigits){ $all('a[data-iv-contact="whatsapp"]').forEach(function(a){ a.setAttribute('href', 'https://wa.me/' + waDigits); }); }
		$all('[data-iv-contact-value="phone"]').forEach(function(el){ el.textContent = CONTACT.phoneDisplay; });
		$all('[data-iv-contact-value="whatsapp"]').forEach(function(el){ el.textContent = waDisplay; });
		$all('[data-iv-contact-value="email"]').forEach(function(el){ el.textContent = EMAIL; });
	}

	/* ---------- هدر: حالت اسکرول + لینک فعال + بازگشت به بالا ---------- */
	function initHeader(){
		var header = $('#iv-site-header');
		var backtop = $('#iv-backtop');
		var ticking = false;
		function update(){
			ticking = false;
			var y = window.scrollY || document.documentElement.scrollTop || 0;
			if(header) header.classList.toggle('iv-scrolled', y > 24);
			if(backtop) backtop.classList.toggle('iv-show', y > 640);
		}
		function onScroll(){
			if(ticking) return;
			ticking = true;
			window.requestAnimationFrame(update);
		}
		window.addEventListener('scroll', onScroll, {passive:true});
		update();
		if(backtop){
			backtop.addEventListener('click', function(){
				window.scrollTo({top:0, behavior: REDUCED ? 'auto' : 'smooth'});
			});
		}
		var links = $all('.iv-desktop-nav .iv-nav-link');
		if(links.length && 'IntersectionObserver' in window){
			var map = {};
			links.forEach(function(a){
				var id = (a.getAttribute('href') || '').replace('#','');
				if(id) map[id] = a;
			});
			var io = new IntersectionObserver(function(entries){
				entries.forEach(function(en){
					if(en.isIntersecting){
						links.forEach(function(a){ a.classList.remove('iv-active'); });
						var a = map[en.target.id];
						if(a) a.classList.add('iv-active');
					}
				});
			}, {rootMargin:'-45% 0px -50% 0px'});
			Object.keys(map).forEach(function(id){
				var sec = document.getElementById(id);
				if(sec) io.observe(sec);
			});
		}
	}

	/* ---------- منوی موبایل ---------- */
	function initMenu(){
		var burger = $('#iv-burger');
		var menu = $('#iv-mmenu');
		if(!burger || !menu) return;
		function setOpen(open){
			menu.classList.toggle('iv-open', open);
			menu.setAttribute('aria-hidden', open ? 'false' : 'true');
			burger.setAttribute('aria-expanded', open ? 'true' : 'false');
			document.body.style.overflow = open ? 'hidden' : '';
			if(open){
				var closeBtn = $('.iv-mmenu-close', menu);
				if(closeBtn) closeBtn.focus();
			}else{
				burger.focus();
			}
		}
		burger.addEventListener('click', function(){ setOpen(!menu.classList.contains('iv-open')); });
		$all('[data-iv-mmenu-close]', menu).forEach(function(el){
			el.addEventListener('click', function(){ setOpen(false); });
		});
		$all('.iv-mmenu-nav a, .iv-mmenu-cta', menu).forEach(function(a){
			a.addEventListener('click', function(){ setOpen(false); });
		});
		document.addEventListener('keydown', function(e){
			if(e.key === 'Escape' && menu.classList.contains('iv-open')) setOpen(false);
		});
	}

	/* ---------- تم روشن/تاریک ---------- */
	function initTheme(){
		var root = $('#iv-landing');
		if(!root) return;
		try{
			if(localStorage.getItem('iv_theme') === 'dark') root.setAttribute('data-theme','dark');
		}catch(e){}
		$all('.iv-theme-toggle').forEach(function(btn){
			btn.addEventListener('click', function(){
				var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
				if(next === 'dark'){ root.setAttribute('data-theme','dark'); }
				else{ root.removeAttribute('data-theme'); }
				try{ localStorage.setItem('iv_theme', next); }catch(e){}
			});
		});
	}

	/* ---------- ظاهرشدن هنگام اسکرول ---------- */
	function initReveal(){
		var items = $all('.iv-reveal');
		if(!items.length) return;
		if(REDUCED || !('IntersectionObserver' in window)){
			items.forEach(function(el){ el.classList.add('iv-in'); });
			return;
		}
		var io = new IntersectionObserver(function(entries){
			entries.forEach(function(en){
				if(en.isIntersecting){
					en.target.classList.add('iv-in');
					io.unobserve(en.target);
				}
			});
		}, {threshold:.12, rootMargin:'0px 0px -40px 0px'});
		items.forEach(function(el){ io.observe(el); });
	}

	/* ---------- FAQ ---------- */
	function initFaq(){
		$all('.iv-faq-item').forEach(function(item){
			var q = $('.iv-faq-q', item);
			if(!q) return;
			q.addEventListener('click', function(){
				var open = item.classList.toggle('iv-open');
				q.setAttribute('aria-expanded', open ? 'true' : 'false');
			});
		});
	}

	/* ---------- فیلتر چیپی خدمات ---------- */
	function initSvcFilter(){
		var chips = $all('.iv-svc-chip');
		if(!chips.length) return;
		chips.forEach(function(ch){
			ch.addEventListener('click', function(){
				var f = ch.getAttribute('data-f');
				chips.forEach(function(c){ c.classList.toggle('iv-on', c===ch); c.setAttribute('aria-pressed', c===ch?'true':'false'); });
				$all('.iv-service-card[data-cat], .iv-dish[data-cat], [data-filter-item]').forEach(function(card){
					var cat = card.getAttribute('data-cat');
					card.classList.toggle('iv-hide', !(f==='all' || cat===f));
				});
			});
		});
		chips.forEach(function(c){ c.setAttribute('aria-pressed', c.classList.contains('iv-on')?'true':'false'); });
	}

	/* ---------- مخاطبان: پرش به خدمات با فیلتر فعال ---------- */
	function initAudCta(){
		$all('[data-goto-cat]').forEach(function(btn){
			btn.addEventListener('click', function(){
				var cat = btn.getAttribute('data-goto-cat');
				var chip = document.querySelector('.iv-svc-chip[data-f="' + cat + '"]');
				if(chip && !chip.classList.contains('iv-on')) chip.click();
				var sec = $('#iv-services'); if(sec) sec.scrollIntoView({behavior: REDUCED ? 'auto' : 'smooth'});
			});
		});
	}

	/* ---------- اسکرول نرم به لنگرها ---------- */
	function initAnchors(){
		$all('a[href^="#iv-"]').forEach(function(a){
			a.addEventListener('click', function(e){
				var id = a.getAttribute('href').slice(1);
				var target = document.getElementById(id);
				if(!target) return;
				e.preventDefault();
				target.scrollIntoView({behavior: REDUCED ? 'auto' : 'smooth', block:'start'});
				try{ history.replaceState(null, '', '#' + id); }catch(err){}
			});
		});
	}

	/* ---------- سازنده پیام فرم (بدون بک‌اند؛ هیچ داده‌ای ذخیره نمی‌شود) ---------- */
	function initForm(){
		var area = $('#iv-c-area'), msg = $('#iv-c-msg');
		if(!msg) return;
		var wa = $('#iv-c-wa'), mail = $('#iv-c-mail'), copy = $('#iv-c-copy'), ok = $('#iv-c-ok');
		var NUM = String(CONTACT.whatsapp||'').replace(/[^0-9]/g,''), ADDR = EMAIL;
		function val(sel){ return sel && sel.value ? sel.options[sel.selectedIndex].text.trim() : ''; }
		function buildText(){
			var out = ['سلام؛ درخواست رزرو نوبت — دنتال پلاس'];
			if(val(area)) out.push('• خدمت موردنظر: ' + val(area));
			var nm = $('#iv-c-name'), ph = $('#iv-c-phone'), bd = $('#iv-c-budget');
			if(nm && nm.value.trim()) out.push('• نام: ' + nm.value.trim());
			if(ph && ph.value.trim()) out.push('• شماره تماس: ' + ph.value.trim());
			if(val(bd)) out.push('• بودجه: ' + val(bd));
			if(msg.value.trim()) out.push('• توضیحات: ' + msg.value.trim());
			return out.join('\n');
		}
		if(wa){
			wa.addEventListener('click', function(e){
				e.preventDefault();
				window.open('https://wa.me/'+NUM+'?text='+encodeURIComponent(buildText()), '_blank', 'noopener');
			});
		}
		if(mail){
			mail.addEventListener('click', function(e){
				e.preventDefault();
				window.location.href = 'mailto:'+ADDR+'?subject='+encodeURIComponent('درخواست رزرو نوبت — وب‌سایت دنتال پلاس')+'&body='+encodeURIComponent(buildText());
			});
		}
		if(copy){
			copy.addEventListener('click', function(){
				var t = buildText();
				function done(){ ok.classList.add('iv-show'); setTimeout(function(){ ok.classList.remove('iv-show'); }, 1800); }
				if(navigator.clipboard && navigator.clipboard.writeText){ navigator.clipboard.writeText(t).then(done, function(){ window.prompt('', t); }); }
				else { window.prompt('', t); }
			});
		}
	}

	/* ---------- آمار: شمارشگر متحرک (پسوند هر آمار از data-suffix) ---------- */
	function initStats(){
		var nums = $all('.iv-stat-num');
		if(!nums.length) return;
		function fmt(n){ try{ return n.toLocaleString('fa-IR'); }catch(e){ return String(n); } }
		function render(n, el){
			var sfx = el.getAttribute('data-suffix');
			el.textContent = fmt(n) + (sfx === null ? '+' : sfx); /* بدون data-suffix یعنی «+»؛ رشته‌ی خالی یعنی بدون پسوند */
		}
		function setFinal(){
			nums.forEach(function(el){ render(parseInt(el.getAttribute('data-count'), 10) || 0, el); });
		}
		var done = false;
		function animate(){
			if(done) return;
			done = true;
			if(REDUCED || !('requestAnimationFrame' in window)){ setFinal(); return; }
			var t0 = null, DUR = 1600;
			var vals = nums.map(function(el){ return parseInt(el.getAttribute('data-count'), 10) || 0; });
			function step(ts){
				if(t0 === null) t0 = ts;
				var p = Math.min((ts - t0) / DUR, 1);
				var e = 1 - Math.pow(1 - p, 3);
				nums.forEach(function(el, i){ render(Math.round(vals[i] * e), el); });
				if(p < 1){ requestAnimationFrame(step); } else { setFinal(); }
			}
			requestAnimationFrame(step);
		}
		var sec = $('#iv-stats');
		if(sec && 'IntersectionObserver' in window && !REDUCED){
			var io = new IntersectionObserver(function(entries){
				entries.forEach(function(en){
					if(en.isIntersecting){ io.disconnect(); animate(); }
				});
			}, {threshold:.35});
			io.observe(sec);
		}
		setFinal();
	}

	/* ---------- سرعت: توقف انیمیشن هیرو وقتی دیده نمی‌شود ---------- */
	function initHeroPause(){
		var hero = $('#iv-hero');
		if(!hero || !('IntersectionObserver' in window)) return;
		new IntersectionObserver(function(entries){
			entries.forEach(function(en){ hero.classList.toggle('iv-paused', !en.isIntersecting); });
		}, {threshold:0}).observe(hero);
	}

	/* ---------- پاپ‌آپ مشاوره (یک‌بار در هر بازدید: تایمر ۴ ثانیه | اسکرول ۵۵٪ | Exit-Intent) ---------- */
	function initPopup(){
		var pop = $('#iv-popup');
		if(!pop) return;
		var KEY = 'ivPopShown';
		var lastFocus = null;
		var fired = false;
		function wasShown(){ try{ return sessionStorage.getItem(KEY) === '1'; }catch(e){ return false; } }
		function markShown(){ try{ sessionStorage.setItem(KEY, '1'); }catch(e){} }
		function isOpen(){ return pop.getAttribute('data-open') === '1'; }
		function formVisible(){
			var f = document.getElementById('iv-channels');
			if(!f) return false;
			var r = f.getBoundingClientRect();
			return r.top < window.innerHeight && r.bottom > 0;
		}
		function open(){
			if(isOpen()) return;
			markShown();
			lastFocus = document.activeElement;
			pop.hidden = false;
			pop.setAttribute('data-open', '1');
			document.body.setAttribute('data-iv-lock', '1');
			requestAnimationFrame(function(){ requestAnimationFrame(function(){ pop.classList.add('iv-on'); }); });
			var x = $('.iv-pop-x', pop);
			if(x){ try{ x.focus({preventScroll:true}); }catch(e){ x.focus(); } }
		}
		function close(){
			if(!isOpen()) return;
			pop.classList.remove('iv-on');
			pop.setAttribute('data-open', '0');
			document.body.removeAttribute('data-iv-lock');
			setTimeout(function(){ if(!isOpen()) pop.hidden = true; }, REDUCED ? 0 : 320);
			if(lastFocus && typeof lastFocus.focus === 'function'){ try{ lastFocus.focus({preventScroll:true}); }catch(e){ lastFocus.focus(); } }
		}
		$all('[data-iv-pop-close]', pop).forEach(function(el){ el.addEventListener('click', close); });
		document.addEventListener('keydown', function(e){ if(e.key === 'Escape' && isOpen()) close(); });
		pop.addEventListener('keydown', function(e){
			if(e.key !== 'Tab' || !isOpen()) return;
			var f = $all('button, a[href]', pop).filter(function(el){ return el.offsetParent !== null; });
			if(!f.length) return;
			var first = f[0], last = f[f.length - 1];
			if(e.shiftKey && document.activeElement === first){ e.preventDefault(); last.focus(); }
			else if(!e.shiftKey && document.activeElement === last){ e.preventDefault(); first.focus(); }
		});
		var cta = $('[data-iv-pop-cta]', pop);
		if(cta){
			cta.addEventListener('click', function(){
				close();
				var target = document.getElementById('iv-channels');
				if(!target) return;
				setTimeout(function(){ target.scrollIntoView({behavior: REDUCED ? 'auto' : 'smooth', block:'start'}); }, REDUCED ? 0 : 220);
			});
		}
		if(wasShown()) return;
		var timer = null;
		function onScroll(){
			var h = document.documentElement;
			var max = h.scrollHeight - h.clientHeight;
			var y = window.pageYOffset || h.scrollTop || 0;
			if(max > 0 && (y / max) >= 0.55) tryOpen();
		}
		function onOut(e){
			var fine = false;
			try{ fine = window.matchMedia('(pointer: fine)').matches; }catch(err){}
			if(!fine) return;
			if(!e.relatedTarget && e.clientY <= 4) tryOpen();
		}
		function tryOpen(){
			if(fired || wasShown()) return;
			if(formVisible()){ fired = true; markShown(); detach(); return; }
			fired = true;
			detach();
			open();
		}
		function detach(){
			if(timer){ clearTimeout(timer); timer = null; }
			window.removeEventListener('scroll', onScroll);
			document.removeEventListener('mouseout', onOut);
		}
		var small = false;
		try{ small = window.matchMedia('(max-width: 768px), (pointer: coarse)').matches; }catch(err){}
		if(!small) timer = setTimeout(tryOpen, 4000);
		window.addEventListener('scroll', onScroll, {passive:true});
		document.addEventListener('mouseout', onOut);
	}

	/* ---------- جستجوی نمایشی: خلاصه‌ی انتخاب‌ها را به‌صورت پیام نمونه می‌سازد ---------- */
	function initSearchDemo(){
		var btn = $('#iv-search-btn');
		var out = $('#iv-search-result');
		if(!btn || !out) return;
		var fields = ['#s-deal','#s-type','#s-area','#s-price'].map(function(s){ return $(s); });
		btn.addEventListener('click', function(){
			var vals = fields.map(function(sel){ return sel ? sel.options[sel.selectedIndex].text : ''; });
			var names = ['نوع معامله','نوع ملک','محدوده','قیمت'];
			var parts = vals.map(function(v,i){ return v ? (names[i] + ': ' + v) : ''; }).filter(Boolean);
			var intro = 'جستجوی نمونه ثبت شد (بدون بک‌اند).';
			out.textContent = parts.length
				? intro + ' خلاصه‌ی انتخاب شما: ' + parts.join('، ') + '. '
				+ 'این جستجو نمایشی است؛ برای نتیجه‌ی واقعی با کارشناس تماس بگیرید.'
				: intro;
		});
	}

	function init(){
		initContact();
		initHeader();
		initMenu();
		initTheme();
		initReveal();
		initFaq();
		initSvcFilter();
		initAudCta();
		initAnchors();
		initForm();
		initStats();
		initHeroPause();
		initPopup();
		initSearchDemo();
	}
	if(document.readyState === 'loading'){
		document.addEventListener('DOMContentLoaded', init);
	}else{
		init();
	}
})();


/* ---------- گالری: لایت‌باکس ---------- */
(function(){
	'use strict';
	var lb = document.getElementById('iv-lightbox');
	if(!lb) return;
	var img = lb.querySelector('.iv-lightbox-fig img');
	var cap = lb.querySelector('.iv-lightbox-cap span');
	var lastOpener = null;
	function open(btn){
		lastOpener = btn;
		if(img){ img.src = btn.getAttribute('data-full') || ''; img.alt = btn.getAttribute('data-alt') || ''; }
		if(cap){ cap.textContent = btn.getAttribute('data-alt') || ''; }
		lb.hidden = false;
		document.body.setAttribute('data-iv-lock','1');
		requestAnimationFrame(function(){ requestAnimationFrame(function(){ lb.classList.add('iv-on'); }); });
		var x = lb.querySelector('.iv-lightbox-x');
		if(x){ try{ x.focus({preventScroll:true}); }catch(e){ x.focus(); } }
	}
	function close(){
		lb.classList.remove('iv-on');
		document.body.removeAttribute('data-iv-lock');
		setTimeout(function(){ lb.hidden = true; }, 260);
		if(lastOpener && typeof lastOpener.focus === 'function'){ try{ lastOpener.focus({preventScroll:true}); }catch(e){ lastOpener.focus(); } }
	}
	document.querySelectorAll('.iv-gal-item').forEach(function(btn){
		btn.addEventListener('click', function(){ open(btn); });
	});
	lb.querySelector('.iv-lightbox-back').addEventListener('click', close);
	lb.querySelector('.iv-lightbox-x').addEventListener('click', close);
	document.addEventListener('keydown', function(e){
		if(e.key === 'Escape' && !lb.hidden) close();
	});
})();

/* ---------- فرم رزرو نمایشی: هیچ ذخیره‌سازی و هیچ پیام تأیید واقعی ---------- */
(function(){
	'use strict';
	var form = document.getElementById('iv-booking');
	if(!form) return;
	var out = document.getElementById('iv-booking-out');
	function val(id){ var el = document.getElementById(id); return el && el.value ? el.value.trim() : ''; }
	function label(id){
		var el = document.getElementById(id);
		if(el && el.tagName === 'SELECT' && el.selectedIndex >= 0) return el.options[el.selectedIndex].text.trim();
		return '';
	}
	form.addEventListener('submit', function(e){
		e.preventDefault();
		if(!out) return;
		var phoneOk = /^0?9\d{9}$/.test(val('iv-c-phone').replace(/[\s\-()]/g,''));
		var rows = [];
		rows.push('• نام: ' + (val('iv-c-name') || '—'));
		rows.push('• تماس: ' + (val('iv-c-phone') || '—') + (phoneOk ? '' : ' (قالب شماره را بررسی کنید)'));
		rows.push('• خدمت: ' + (label('iv-c-area') || '—'));
		rows.push('• روز پیشنهادی: ' + (val('iv-c-day') || '—'));
		rows.push('• ساعت پیشنهادی: ' + (label('iv-c-time') || '—'));
		if(val('iv-c-msg')) rows.push('• توضیحات: ' + val('iv-c-msg'));
		out.innerHTML = '<b>خروجی نمایشی —</b> این فرم به سروری ارسال نمی‌شود و هیچ نوبتی ثبت نشده است.<br>'
			+ 'اگر این نمونه به بک‌اند متصل شود، داده‌ی زیر برای هماهنگی استفاده خواهد شد:<br>'
			+ rows.join('<br>');
		out.classList.add('iv-show');
	});
})();


function initReveal() {
	var items = $all('.iv-reveal');

	if (!items.length) return;

	const isElementorEditor =
		document.body.classList.contains('elementor-editor-active') ||
		(window.elementorFrontend && window.elementorFrontend.isEditMode());

	// در ویرایشگر Elementor تمام عناصر را فوراً نمایش بده
	if (isElementorEditor) {
		items.forEach(function (el) {
			el.classList.add('iv-in');
		});

		return;
	}

	// حالت عادی سایت
	if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		items.forEach(function (el) {
			el.classList.add('iv-in');
		});

		return;
	}

	if (!('IntersectionObserver' in window)) {
		items.forEach(function (el) {
			el.classList.add('iv-in');
		});

		return;
	}

	const observer = new IntersectionObserver(function (entries) {
		entries.forEach(function (entry) {
			if (entry.isIntersecting) {
				entry.target.classList.add('iv-in');
				observer.unobserve(entry.target);
			}
		});
	}, {
		threshold: 0.12
	});

	items.forEach(function (el) {
		observer.observe(el);
	});
}