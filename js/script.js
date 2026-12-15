/* Admin panel script: navigation, theme switch and CRUD helpers. */
function openSidebar() {
	var sidebar = document.getElementById('sidebar');
	if (sidebar) {
		sidebar.classList.toggle('active');
	}
}

function toggleTheme() {
	var root = document.documentElement;
	var dark = !root.classList.contains('theme-dark');
	root.classList.toggle('theme-dark', dark);
	root.classList.toggle('theme-light', !dark);
	try { localStorage.setItem('ca_admin_theme', dark ? 'dark' : 'light'); } catch (e) {}
}

(function () {
	try {
		if (localStorage.getItem('ca_admin_theme') === 'dark') {
			document.documentElement.classList.add('theme-dark');
			document.documentElement.classList.remove('theme-light');
		}
	} catch (e) {}
})();

function validateForm(formId) {
	return true;
}

function ajax_action(data, url) {
	var body = new URLSearchParams();
	Object.keys(data || {}).forEach(function (key) {
		if (Array.isArray(data[key])) {
			data[key].forEach(function (v) { body.append(key + '[]', v); });
		} else {
			body.append(key, data[key]);
		}
	});
	return fetch(url || 'includes/ajax-actions.php', {
		method: 'POST',
		headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
		body: body.toString(),
		credentials: 'same-origin'
	}).then(function (res) { return res.text(); });
}

function adminRequest(data) {
	var body = new URLSearchParams();
	Object.keys(data || {}).forEach(function (key) {
		body.append(key, data[key]);
	});
	return fetch('request.php', {
		method: 'POST',
		headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
		body: body.toString(),
		credentials: 'same-origin'
	}).then(function (res) { return res.text(); });
}

function showAdminModal(id) {
	var el = document.getElementById(id);
	if (!el || typeof bootstrap === 'undefined') return;
	bootstrap.Modal.getOrCreateInstance(el).show();
}

function hideAdminModal(id) {
	var el = document.getElementById(id);
	if (!el || typeof bootstrap === 'undefined') return;
	bootstrap.Modal.getOrCreateInstance(el).hide();
}

function setFormValue(form, name, value) {
	if (!form) return;
	var fields = form.querySelectorAll('[name="' + name + '"]');
	fields.forEach(function (field) {
		if (field.type === 'checkbox') {
			field.checked = !!(value && value !== '0' && value !== 'false');
		} else {
			field.value = (value === null || typeof value === 'undefined') ? '' : value;
		}
	});
}

function adminFormData(form, extra) {
	var data = {};
	if (form) {
		new FormData(form).forEach(function (value, key) {
			if (data[key] !== undefined) {
				if (!Array.isArray(data[key])) data[key] = [data[key]];
				data[key].push(value);
			} else {
				data[key] = value;
			}
		});
		// Unchecked checkboxes are absent from FormData: send 0 explicitly.
		form.querySelectorAll('input[type="checkbox"][name]').forEach(function (cb) {
			if (!cb.checked) data[cb.name] = '0';
		});
	}
	if (extra) {
		Object.keys(extra).forEach(function (k) { data[k] = extra[k]; });
	}
	return data;
}

document.addEventListener('DOMContentLoaded', function () {
	// ---- Games ----
	document.querySelectorAll('.deletegame').forEach(function (link) {
		link.addEventListener('click', function (e) {
			e.preventDefault();
			var id = link.getAttribute('data-id') || link.id;
			if (!window.confirm('Delete this game?')) return;
			adminRequest({ action: 'deleteGame', id: id }).then(function (res) {
				if (res === 'ok') {
					var row = document.getElementById('game-' + id);
					if (row) row.parentNode.removeChild(row);
				} else {
					window.alert('Could not delete the game.');
				}
			});
		});
	});

	document.querySelectorAll('.editgame').forEach(function (link) {
		link.addEventListener('click', function (e) {
			e.preventDefault();
			var id = link.id || link.getAttribute('data-id');
			adminRequest({ action: 'getGameData', id: id }).then(function (text) {
				var game;
				try { game = JSON.parse(text); } catch (err) { window.alert('Could not load game data.'); return; }
				var form = document.getElementById('form-editgame');
				if (!form) return;
				setFormValue(form, 'id', game.id);
				setFormValue(form, 'title', game.title);
				setFormValue(form, 'slug', game.slug);
				setFormValue(form, 'description', game.description);
				setFormValue(form, 'instructions', game.instructions);
				setFormValue(form, 'url', game.url);
				setFormValue(form, 'thumb_1', game.thumb_1);
				setFormValue(form, 'thumb_2', game.thumb_2);
				setFormValue(form, 'width', game.width);
				setFormValue(form, 'height', game.height);
				setFormValue(form, 'tags', game.tags);
				setFormValue(form, 'published', String(game.published) === '1' || game.published === true);
				var cats = String(game.category || '').split(',').map(function (s) { return s.trim(); });
				var select = form.querySelector('[name="category"]');
				if (select) {
					Array.prototype.slice.call(select.options).forEach(function (opt) {
						opt.selected = cats.indexOf(opt.value) !== -1;
					});
				}
				showAdminModal('edit-game');
			});
		});
	});

	var editGameForm = document.getElementById('form-editgame');
	if (editGameForm) {
		editGameForm.addEventListener('submit', function (e) {
			e.preventDefault();
			var data = adminFormData(editGameForm, { action: 'editGame' });
			var select = editGameForm.querySelector('[name="category"]');
			if (select) {
				data.category = Array.prototype.slice.call(select.selectedOptions).map(function (o) { return o.value; }).join(',');
			}
			data.published = editGameForm.querySelector('[name="published"]').checked ? '1' : '0';
			adminRequest(data).then(function () {
				hideAdminModal('edit-game');
				window.location.reload();
			});
		});
	}

	// ---- Pages ----
	var newPageForm = document.getElementById('form-newpage');
	if (newPageForm) {
		newPageForm.addEventListener('submit', function (e) {
			e.preventDefault();
			var data = adminFormData(newPageForm, { action: 'newPage' });
			adminRequest(data).then(function () { window.location.reload(); });
		});
	}

	document.querySelectorAll('.editpage').forEach(function (link) {
		link.addEventListener('click', function (e) {
			e.preventDefault();
			var id = link.id || link.getAttribute('data-id');
			adminRequest({ action: 'getPageData', id: id }).then(function (text) {
				var page;
				try { page = JSON.parse(text); } catch (err) { window.alert('Could not load page data.'); return; }
				var form = document.getElementById('form-editpage');
				if (!form) return;
				setFormValue(form, 'id', page.id);
				setFormValue(form, 'title', page.title);
				setFormValue(form, 'slug', page.slug);
				setFormValue(form, 'content', page.content);
				var txt = page.title + ' ' + page.slug + ' ' + page.content;
				setFormValue(form, 'title', (page.title || '').replace(/&amp;/g, '&'));
				setFormValue(form, 'slug', (page.slug || '').replace(/&amp;/g, '&'));
				setFormValue(form, 'content', (page.content || '').replace(/&amp;/g, '&'));
				showAdminModal('edit-page');
			});
		});
	});

	var editPageForm = document.getElementById('form-editpage');
	if (editPageForm) {
		editPageForm.addEventListener('submit', function (e) {
			e.preventDefault();
			var data = adminFormData(editPageForm, { action: 'editPage' });
			adminRequest(data).then(function () {
				hideAdminModal('edit-page');
				window.location.reload();
			});
		});
	}

	document.querySelectorAll('.deletepage').forEach(function (link) {
		link.addEventListener('click', function (e) {
			e.preventDefault();
			var id = link.id || link.getAttribute('data-id');
			if (!window.confirm('Delete this page?')) return;
			adminRequest({ action: 'deletePage', id: id }).then(function () { window.location.reload(); });
		});
	});

	// ---- Categories ----
	document.querySelectorAll('.editcategory').forEach(function (link) {
		link.addEventListener('click', function (e) {
			e.preventDefault();
			var id = link.id || link.getAttribute('data-id');
			adminRequest({ action: 'getCategoryData', id: id }).then(function (text) {
				var cat;
				try { cat = JSON.parse(text); } catch (err) { window.alert('Could not load category data.'); return; }
				var form = document.getElementById('form-editcategory');
				if (!form) return;
				setFormValue(form, 'id', cat.id);
				setFormValue(form, 'name', cat.name);
				setFormValue(form, 'slug', cat.slug);
				setFormValue(form, 'description', cat.description);
				setFormValue(form, 'meta_description', cat.meta_description);
				setFormValue(form, 'priority', cat.priority);
				var hide = form.querySelector('[name="hide"]');
				if (hide) hide.checked = parseInt(cat.priority, 10) < 0;
				showAdminModal('edit-category');
			});
		});
	});

	document.querySelectorAll('.remove-category').forEach(function (link) {
		link.addEventListener('click', function (e) {
			e.preventDefault();
			var id = link.id || link.getAttribute('data-id');
			if (!window.confirm('Delete this category?')) return;
			var redirect = window.location.pathname + window.location.search;
			window.location.href = 'request.php?action=deleteCategory&id=' + encodeURIComponent(id) + '&redirect=' + encodeURIComponent(redirect);
		});
	});

	// ---- Collections ----
	document.querySelectorAll('.editcollection').forEach(function (link) {
		link.addEventListener('click', function (e) {
			e.preventDefault();
			var id = link.id || link.getAttribute('data-id');
			adminRequest({ action: 'getCollectionData', id: id }).then(function (text) {
				var res;
				try { res = JSON.parse(text); } catch (err) { window.alert('Could not load collection data.'); return; }
				var form = document.getElementById('form-editcollection');
				if (!form) return;
				var col = res.collection || {};
				setFormValue(form, 'id', col.id);
				setFormValue(form, 'name', col.name);
				setFormValue(form, 'data', col.data);
				var list = document.getElementById('collection-game-list');
				if (list) {
					list.innerHTML = '';
					(res.list || []).forEach(function (item) {
						var opt = document.createElement('option');
						opt.value = item.id;
						opt.textContent = item.title;
						list.appendChild(opt);
					});
				}
				showAdminModal('edit-collection');
			});
		});
	});

	document.querySelectorAll('.remove-collection').forEach(function (link) {
		link.addEventListener('click', function (e) {
			e.preventDefault();
			var id = link.id || link.getAttribute('data-id');
			if (!window.confirm('Delete this collection?')) return;
			var redirect = window.location.pathname + window.location.search;
			window.location.href = 'request.php?action=deleteCollection&id=' + encodeURIComponent(id) + '&redirect=' + encodeURIComponent(redirect);
		});
	});

	// ---- Plugins ----
	function pluginAction(pluginActionName, name) {
		adminRequest({
			action: 'pluginAction',
			plugin_action: pluginActionName,
			name: name,
			redirect: window.location.pathname + window.location.search
		}).then(function () { window.location.reload(); });
	}
	document.querySelectorAll('.activate-plugin').forEach(function (link) {
		link.addEventListener('click', function (e) {
			e.preventDefault();
			pluginAction('activate', link.id);
		});
	});
	document.querySelectorAll('.deactivate-plugin').forEach(function (link) {
		link.addEventListener('click', function (e) {
			e.preventDefault();
			pluginAction('deactivate', link.id);
		});
	});
	document.querySelectorAll('.remove-plugin').forEach(function (link) {
		link.addEventListener('click', function (e) {
			e.preventDefault();
			if (!window.confirm('Remove this plugin?')) return;
			pluginAction('remove', link.id);
		});
	});
});
