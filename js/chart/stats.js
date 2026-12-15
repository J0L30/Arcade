(function () {
	var canvas = document.getElementById('statistics');
	var select = document.getElementById('stats-option');
	if (!canvas || typeof Chart === 'undefined') {
		return;
	}
	var placeholders = document.querySelectorAll('.official-info:empty, #quote:empty');
	placeholders.forEach(function (el) {
		var box = el.closest('.section');
		if (box) {
			box.style.display = 'none';
		}
	});
	if (placeholders.length > 0) {
		var mainCol = document.querySelector('.content .col-lg-9');
		if (mainCol) {
			mainCol.classList.remove('col-lg-9');
			mainCol.classList.add('col-lg-12');
		}
	}
	var colors = {
		Users: { line: '#28a745', fill: 'rgba(40,167,69,0.12)' },
		Games: { line: '#dc3545', fill: 'rgba(220,53,69,0.12)' },
		Comments: { line: '#fd7e14', fill: 'rgba(253,126,20,0.12)' }
	};
	var chart = null;

	function render(payload) {
		var datasets = (payload.datasets || []).map(function (ds) {
			var c = colors[ds.label] || { line: '#1190bc', fill: 'rgba(17,144,188,0.12)' };
			return {
				label: ds.label,
				data: ds.data,
				borderColor: c.line,
				backgroundColor: c.fill,
				borderWidth: 2,
				pointRadius: 3,
				pointBackgroundColor: c.line,
				fill: false,
				lineTension: 0.3
			};
		});
		if (chart) {
			chart.destroy();
		}
		chart = new Chart(canvas.getContext('2d'), {
			type: 'line',
			data: { labels: payload.labels || [], datasets: datasets },
			options: {
				responsive: true,
				maintainAspectRatio: false,
				legend: { display: true, position: 'bottom' },
				scales: {
					yAxes: [{ ticks: { beginAtZero: true, precision: 0 } }]
				}
			}
		});
	}

	function load(range) {
		fetch('stats-data.php?range=' + encodeURIComponent(range), { credentials: 'same-origin' })
			.then(function (res) { return res.json(); })
			.then(render)
			.catch(function () { /* keep the dashboard usable if stats fail */ });
	}

	if (select) {
		select.addEventListener('change', function () { load(select.value); });
		load(select.value);
	} else {
		load('week');
	}
})();
