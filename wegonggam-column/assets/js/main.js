/* WE공감내과 의학저널 - main.js */
(function () {
	'use strict';
	var btn = document.querySelector('.wgg-menu-toggle');
	var nav = document.getElementById('wgg-nav');
	if (btn && nav) {
		btn.addEventListener('click', function () {
			var open = btn.getAttribute('aria-expanded') === 'true';
			btn.setAttribute('aria-expanded', String(!open));
			btn.textContent = open ? '메뉴' : '닫기';
			nav.classList.toggle('is-open', !open);
		});
	}
})();
