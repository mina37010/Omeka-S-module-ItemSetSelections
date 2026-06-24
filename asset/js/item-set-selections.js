(function () {
    document.addEventListener('click', function (event) {
        var button = event.target.closest('.item-set-selections-reload');
        if (!button) {
            return;
        }

        var target = document.querySelector(button.getAttribute('data-target'));
        var url = button.getAttribute('data-reload-url');
        if (!target || !url) {
            return;
        }

        button.disabled = true;
        target.classList.add('is-loading');

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('Reload failed');
                }
                return response.text();
            })
            .then(function (html) {
                target.innerHTML = html;
            })
            .catch(function () {
                target.classList.add('has-error');
            })
            .finally(function () {
                target.classList.remove('is-loading');
                button.disabled = false;
            });
    });
}());
