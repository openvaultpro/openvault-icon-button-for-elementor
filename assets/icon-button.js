/* OpenVault Icon Button: pointer effects (magnetic, spotlight, ripple).
   One set of delegated listeners for the whole page, so buttons added later
   (editor, popups, AJAX) work without re-binding. */
(function () {
	var reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
	var btn = function (e, fx) {
		var el = e.target.closest && e.target.closest('.ovib--fx-' + fx);
		return el || null;
	};

	document.addEventListener('pointermove', function (e) {
		if (reduce.matches || e.pointerType === 'touch') return;
		var el = btn(e, 'magnetic') || btn(e, 'spotlight');
		if (!el) return;
		var r = el.getBoundingClientRect();
		var x = e.clientX - r.left;
		var y = e.clientY - r.top;
		if (el.classList.contains('ovib--fx-magnetic')) {
			el.style.setProperty('--ovib-mx', ((x - r.width / 2) * 0.25).toFixed(1) + 'px');
			el.style.setProperty('--ovib-my', ((y - r.height / 2) * 0.35).toFixed(1) + 'px');
		} else {
			el.style.setProperty('--ovib-x', x.toFixed(0) + 'px');
			el.style.setProperty('--ovib-y', y.toFixed(0) + 'px');
		}
	}, { passive: true });

	document.addEventListener('pointerout', function (e) {
		var el = btn(e, 'magnetic');
		if (el && !el.contains(e.relatedTarget)) {
			el.style.removeProperty('--ovib-mx');
			el.style.removeProperty('--ovib-my');
		}
	}, { passive: true });

	document.addEventListener('pointerdown', function (e) {
		var el = btn(e, 'ripple');
		if (!el || reduce.matches) return;
		var r = el.getBoundingClientRect();
		var d = Math.max(r.width, r.height) * 2.2;
		var s = document.createElement('span');
		s.className = 'ovib__ripple';
		s.style.cssText = 'width:' + d + 'px;height:' + d + 'px;left:' + (e.clientX - r.left - d / 2) + 'px;top:' + (e.clientY - r.top - d / 2) + 'px';
		el.appendChild(s);
		s.addEventListener('animationend', function () { s.remove(); });
	}, { passive: true });
})();
