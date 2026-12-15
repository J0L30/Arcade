(function () {
	'use strict';

	function postForm(endpoint, data) {
		var body = new URLSearchParams();
		Object.keys(data).forEach(function (key) {
			body.append(key, data[key]);
		});
		return fetch(endpoint, {
			method: 'POST',
			headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
			body: body.toString(),
			credentials: 'same-origin'
		}).then(function (res) { return res.text(); });
	}

	function initCommentSystem(system) {
		var gameId = system.getAttribute('data-game-id');
		var endpoint = system.getAttribute('data-endpoint');
		var logged = system.getAttribute('data-logged') === '1';
		var list = system.querySelector('#comment-list');
		var mainForm = system.querySelector('#comment-form');
		var amount = 10;
		var offset = 0;
		var busy = false;

		if (!list || !endpoint) {
			return;
		}

		function createCommentItem(comment, isReply) {
			var wrap = document.createElement('div');
			wrap.className = 'comment-item';
			wrap.setAttribute('data-id', comment.id);

			var avatar = document.createElement('img');
			avatar.src = comment.avatar || '';
			avatar.alt = '';
			avatar.loading = 'lazy';

			var body = document.createElement('div');
			body.className = 'comment-body';

			var meta = document.createElement('div');
			meta.className = 'comment-meta';
			var strong = document.createElement('strong');
			strong.textContent = comment.sender_username || '';
			meta.appendChild(strong);
			meta.appendChild(document.createTextNode(' - ' + (comment.created_date || '')));

			var text = document.createElement('div');
			text.className = 'comment-text';
			text.textContent = comment.comment || '';

			body.appendChild(meta);
			body.appendChild(text);

			if (logged) {
				var actions = document.createElement('div');
				actions.className = 'comment-actions';
				if (!isReply) {
					var replyLink = document.createElement('a');
					replyLink.href = '#';
					replyLink.textContent = 'Reply';
					replyLink.addEventListener('click', function (e) {
						e.preventDefault();
						toggleReplyForm(wrap);
					});
					actions.appendChild(replyLink);
				}
				var delLink = document.createElement('a');
				delLink.href = '#';
				delLink.className = 'text-danger';
				delLink.textContent = 'Delete';
				delLink.addEventListener('click', function (e) {
					e.preventDefault();
					if (!window.confirm('Delete this comment?')) return;
					postForm(endpoint, { delete: 1, id: comment.id }).then(function (res) {
						if (res === 'deleted') {
							wrap.parentNode.removeChild(wrap);
						}
					});
				});
				actions.appendChild(delLink);
				body.appendChild(actions);
			}

			wrap.appendChild(avatar);
			wrap.appendChild(body);

			if (!isReply) {
				var replies = document.createElement('div');
				replies.className = 'comment-replies';
				wrap.appendChild(replies);
				if (comment.has_replies) {
					var showReplies = document.createElement('a');
					showReplies.href = '#';
					showReplies.className = 'small show-replies';
					showReplies.textContent = 'Show replies';
					replies.appendChild(showReplies);
					showReplies.addEventListener('click', function (e) {
						e.preventDefault();
						showReplies.style.display = 'none';
						loadReplies(comment.id, replies);
					});
				}
			}
			return wrap;
		}

		function toggleReplyForm(wrap) {
			var existing = wrap.querySelector('.reply-form');
			if (existing) {
				existing.parentNode.removeChild(existing);
				return;
			}
			var form = document.createElement('form');
			form.className = 'reply-form mt-2';
			var ta = document.createElement('textarea');
			ta.className = 'form-control form-control-sm';
			ta.rows = 2;
			ta.maxLength = 400;
			ta.required = true;
			ta.placeholder = 'Write a reply...';
			var btn = document.createElement('button');
			btn.type = 'submit';
			btn.className = 'btn btn-primary btn-sm mt-1';
			btn.textContent = 'Reply';
			form.appendChild(ta);
			form.appendChild(btn);
			form.addEventListener('submit', function (e) {
				e.preventDefault();
				if (!ta.value.trim()) return;
				postForm(endpoint, {
					send_comment: 1,
					game_id: gameId,
					parent_id: wrap.getAttribute('data-id'),
					content: ta.value
				}).then(function (res) {
					if (res === 'success') {
						form.parentNode.removeChild(form);
						var replies = wrap.querySelector('.comment-replies');
						var link = wrap.querySelector('.show-replies');
						if (link) link.style.display = 'none';
						// clear existing replies and reload
						Array.prototype.slice.call(replies.querySelectorAll('.comment-item')).forEach(function (n) { n.remove(); });
						loadReplies(wrap.getAttribute('data-id'), replies);
					} else {
						window.alert(res === 'too short' ? 'Comment is too short.' : 'Could not post the reply.');
					}
				});
			});
			wrap.querySelector('.comment-body').appendChild(form);
			ta.focus();
		}

		function loadReplies(parentId, container) {
			postForm(endpoint, { load_replies: 1, parent_id: parentId, amount: 30 }).then(function (text) {
				var rows = [];
				try { rows = JSON.parse(text); } catch (err) { rows = []; }
				if (!Array.isArray(rows)) rows = [];
				rows.slice().reverse().forEach(function (c) {
					container.appendChild(createCommentItem(c, true));
				});
			});
		}

		function loadRoot() {
			if (busy) return;
			busy = true;
			var oldMore = list.querySelector('.load-more-comments');
			if (oldMore) oldMore.remove();
			postForm(endpoint, {
				load_root_comments: 1,
				game_id: gameId,
				amount: amount,
				offset: offset
			}).then(function (text) {
				busy = false;
				var rows = [];
				try { rows = JSON.parse(text); } catch (err) { rows = []; }
				if (offset === 0) {
					list.innerHTML = '';
				}
				if (!Array.isArray(rows)) rows = [];
				if (offset === 0 && rows.length === 0) {
					var empty = document.createElement('p');
					empty.className = 'text-muted small';
					empty.textContent = 'No comments yet.';
					list.appendChild(empty);
				}
				rows.forEach(function (c) {
					list.appendChild(createCommentItem(c, false));
				});
				offset += rows.length;
				if (rows.length === amount) {
					var more = document.createElement('button');
					more.type = 'button';
					more.className = 'btn btn-secondary btn-sm load-more-comments mt-2';
					more.textContent = 'Load more comments';
					more.addEventListener('click', loadRoot);
					list.appendChild(more);
				}
			});
		}

		if (mainForm) {
			mainForm.addEventListener('submit', function (e) {
				e.preventDefault();
				var ta = mainForm.querySelector('textarea[name="content"]');
				var status = mainForm.querySelector('.comment-status');
				if (!ta || !ta.value.trim()) return;
				if (status) { status.className = 'comment-status small mt-1'; status.textContent = ''; }
				postForm(endpoint, {
					send_comment: 1,
					game_id: gameId,
					parent_id: 0,
					content: ta.value
				}).then(function (res) {
					if (res === 'success') {
						ta.value = '';
						offset = 0;
						loadRoot();
					} else if (status) {
						status.className = 'comment-status small mt-1 error';
						status.textContent = (res === 'too short') ? 'Comment is too short.' : 'Could not post the comment.';
					}
				});
			});
		}

		loadRoot();
	}

	function boot() {
		document.querySelectorAll('.comment-system').forEach(initCommentSystem);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot);
	} else {
		boot();
	}
})();
