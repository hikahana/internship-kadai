(function () {
	'use strict';

	function Item(content) {
		this.content = ko.observable(content || '');
	}

	function DiaryViewModel(initial) {
		var self = this;
		self.items = ko.observableArray([]);
		self.body = ko.observable(initial.body || '');
		self.diaryDate = ko.observable(initial.diary_date || '');
		self.maxItems = initial.max_items || 10;
		self.isGenerating = ko.observable(false);

		var seed = Array.isArray(initial.items) && initial.items.length ? initial.items : [''];
		seed.forEach(function (content) {
			self.items.push(new Item(content));
		});

		self.canAdd = ko.computed(function () {
			return self.items().length < self.maxItems;
		});

		self.addItem = function () {
			if (self.items().length >= self.maxItems) {
				return;
			}
			self.items.push(new Item(''));
		};

		self.removeItem = function (item) {
			self.items.remove(item);
			if (self.items().length === 0) {
				self.items.push(new Item(''));
			}
		};

		self.generate = function () {
			if (self.isGenerating()) {
				return;
			}
			self.isGenerating(true);

			var form = new FormData();
			self.items().forEach(function (item) {
				form.append('items[]', item.content());
			});
			form.append('diary_date', self.diaryDate());
			if (initial.csrf_token_key && initial.csrf_token) {
				form.append(initial.csrf_token_key, initial.csrf_token);
			}

			fetch('/diaries/generate', {
				method: 'POST',
				body: form,
				headers: {
					'X-Requested-With': 'XMLHttpRequest'
				},
				credentials: 'same-origin'
			})
				.then(function (response) {
					return response.json();
				})
				.then(function (data) {
					if (data.body) {
						self.body(data.body);
					}
				})
				.catch(function () {
					// ignore
				})
				.finally(function () {
					self.isGenerating(false);
				});
		};
	}

	if (typeof window.DIARY_INITIAL !== 'undefined' && window.ko) {
		var root = document.getElementById('diary-app');
		if (root) {
			ko.applyBindings(new DiaryViewModel(window.DIARY_INITIAL), root);
		}
	}
})();
