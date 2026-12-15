function fitGameStage() {
	var frame = document.getElementById('game-area');
	if (!frame || !frame.parentElement) return;
	var box = frame.parentElement;
	var w = parseInt(frame.getAttribute('width'), 10) || 800;
	var h = parseInt(frame.getAttribute('height'), 10) || 520;
	var bw = box.clientWidth;
	var bh = box.clientHeight;
	if (!bw || !bh) return;
	var scale = Math.min(bw / w, bh / h);
	frame.style.width = w + 'px';
	frame.style.height = h + 'px';
	frame.style.transform = 'scale(' + scale + ')';
	frame.style.left = Math.max(0, (bw - w * scale) / 2) + 'px';
	frame.style.top = Math.max(0, (bh - h * scale) / 2) + 'px';
}

function open_fullscreen() {
	var frame = document.getElementById('game-area');
	if (!frame) return;
	var el = frame.parentElement || frame;
	if (el.requestFullscreen) {
		el.requestFullscreen();
	} else if (el.webkitRequestFullscreen) {
		el.webkitRequestFullscreen();
	} else if (el.msRequestFullscreen) {
		el.msRequestFullscreen();
	} else if (frame.requestFullscreen) {
		frame.requestFullscreen();
	}
}

function caThemeApi(action, data, done) {
	var body = new URLSearchParams();
	body.append('action', action);
	Object.keys(data || {}).forEach(function (key) {
		body.append(key, data[key]);
	});
	fetch((window.CA_DOMAIN || '/') + 'includes/api.php', {
		method: 'POST',
		headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
		body: body.toString(),
		credentials: 'same-origin'
	}).then(function (res) { return res.text(); }).then(done).catch(function () { done('error'); });
}

function initGameStage() {
	var frame = document.getElementById('game-area');
	if (!frame || !frame.parentElement) return;
	fitGameStage();
	if (window.ResizeObserver) {
		new ResizeObserver(fitGameStage).observe(frame.parentElement);
	}
	window.addEventListener('resize', fitGameStage);
	window.addEventListener('load', fitGameStage);
	document.addEventListener('fullscreenchange', fitGameStage);
	document.addEventListener('webkitfullscreenchange', fitGameStage);
}

document.addEventListener('DOMContentLoaded', function () {
	initGameStage();
	var up = document.getElementById('upvote');
	var down = document.getElementById('downvote');
	var fav = document.getElementById('favorite');

	function sendVote(action, btn) {
		if (!btn || btn.dataset.busy === '1') return;
		btn.dataset.busy = '1';
		caThemeApi(action, { game_id: btn.getAttribute('data-id') }, function (res) {
			btn.dataset.busy = '0';
			if (res === 'ok') {
				btn.classList.add('voted');
				window.setTimeout(function () { window.location.reload(); }, 250);
			} else if (res === 'already') {
				btn.classList.add('voted');
			}
		});
	}

	if (up) {
		up.addEventListener('click', function () { sendVote('upvote', up); });
	}
	if (down) {
		down.addEventListener('click', function () { sendVote('downvote', down); });
	}
	if (fav) {
		fav.addEventListener('click', function () {
			if (!window.CA_LOGGED_IN) {
				window.location.href = window.CA_LOGIN_URL || (window.CA_DOMAIN || '/') + 'login';
				return;
			}
			caThemeApi('favorite', { game_id: fav.getAttribute('data-id') }, function (res) {
				if (res === 'added') fav.classList.add('color-red');
				if (res === 'removed') fav.classList.remove('color-red');
				if (res === 'login') window.location.reload();
			});
		});
	}
});
