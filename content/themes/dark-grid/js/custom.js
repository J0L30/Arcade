(function () {
	'use strict';

	function boot() {
		var btn = document.querySelector('.btn-load-more-games');
		var grid = document.getElementById('section-new-games');
		var tpl = document.querySelector('.item-append-template .item-grid');
		if (!btn || !grid || !tpl) {
			return;
		}
		var amount = 30;
		var offset = grid.querySelectorAll('.item-grid').length;
		var busy = false;
		var domain = window.CA_DOMAIN || '/';

		function imageUrl(game) {
			var thumb = (game.thumb_small && game.thumb_small !== '') ? game.thumb_small : game.thumb_2;
			if (!thumb) return '';
			if (thumb.charAt(0) === '/') return domain + thumb.substring(1);
			return thumb;
		}

		function gameUrl(game) {
			var link = tpl.querySelector('a');
			var base = link ? link.getAttribute('href') : '#';
			return base.replace('{{slug}}', encodeURIComponent(game.slug));
		}

		function rating(game) {
			var total = (parseInt(game.upvote, 10) || 0) + (parseInt(game.downvote, 10) || 0);
			if (!total) return 0;
			return Math.round(((parseInt(game.upvote, 10) || 0) / total) * 5);
		}

		btn.addEventListener('click', function () {
			if (busy) return;
			busy = true;
			var body = new URLSearchParams();
			body.append('sort_by', 'new');
			body.append('amount', amount);
			body.append('offset', offset);
			fetch(domain + 'includes/fetch.php', {
				method: 'POST',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
				body: body.toString(),
				credentials: 'same-origin'
			}).then(function (res) { return res.json(); }).then(function (games) {
				busy = false;
				if (!Array.isArray(games) || games.length === 0) {
					btn.style.display = 'none';
					return;
				}
				games.forEach(function (game) {
					var node = tpl.cloneNode(true);
					node.querySelectorAll('a').forEach(function (a) { a.setAttribute('href', gameUrl(game)); });
					var img = node.querySelector('img.small-thumb');
					if (img) {
						var src = imageUrl(game);
						img.setAttribute('data-src', src);
						img.setAttribute('src', src);
						img.setAttribute('alt', game.title || '');
					}
					node.querySelectorAll('.list-title').forEach(function (titleEl) {
						titleEl.childNodes.forEach(function (n) {
							if (n.nodeType === 3 && n.nodeValue.indexOf('{{title}}') !== -1) {
								n.nodeValue = n.nodeValue.replace('{{title}}', game.title || '');
							}
						});
					});
					node.classList.remove('item-append-template');
					var star = node.querySelector('.star-rating img');
					if (star) {
						var starSrc = star.getAttribute('data-rating-src') || star.getAttribute('src');
						star.setAttribute('src', starSrc.replace('{{rating}}', rating(game)));
					}
					node.querySelectorAll('.small-thumb').forEach(function (i2) { i2.classList.remove('lazyload'); });
					grid.appendChild(node);
				});
				offset += games.length;
				if (games.length < amount) {
					btn.style.display = 'none';
				}
			}).catch(function () {
				busy = false;
			});
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot);
	} else {
		boot();
	}
})();
