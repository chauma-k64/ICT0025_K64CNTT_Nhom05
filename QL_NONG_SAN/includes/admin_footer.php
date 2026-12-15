</main>
<footer class="admin-footer">
    &copy; <?= date('Y') ?> <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?>
</footer>
</div>

<div id="modalXacNhanChung" class="modal-overlay" aria-hidden="true">
    <section class="modal-dialog confirm-dialog" role="dialog" aria-modal="true"
        aria-labelledby="modalXacNhanTieuDe" aria-describedby="modalXacNhanNoiDung">
        <div class="modal-header">
            <h3 id="modalXacNhanTieuDe"></h3>
            <button type="button" class="modal-close" data-confirm-cancel aria-label="Đóng">&times;</button>
        </div>
        <div class="modal-body">
            <p id="modalXacNhanNoiDung"></p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-confirm-cancel>Hủy</button>
            <button type="button" class="btn btn-danger" id="modalXacNhanDongY">Xác nhận</button>
        </div>
    </section>
</div>

<script>
(function() {
    const overlay = document.getElementById('modalXacNhanChung');
    const title = document.getElementById('modalXacNhanTieuDe');
    const message = document.getElementById('modalXacNhanNoiDung');
    const confirmButton = document.getElementById('modalXacNhanDongY');
    const cancelButtons = overlay.querySelectorAll('[data-confirm-cancel]');
    let resolveConfirmation = null;
    let previousFocus = null;

    function finishConfirmation(confirmed) {
        if (!resolveConfirmation) {
            return;
        }

        const resolve = resolveConfirmation;
        resolveConfirmation = null;
        overlay.classList.remove('show');
        overlay.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('confirm-modal-open');
        if (previousFocus instanceof HTMLElement && previousFocus.isConnected) {
            previousFocus.focus();
        }
        resolve(confirmed);
    }

    window.hienThiModalXacNhan = function(options) {
        return new Promise(function(resolve) {
            if (resolveConfirmation) {
                finishConfirmation(false);
            }

            const settings = options || {};
            previousFocus = document.activeElement;
            title.textContent = settings.title || 'Xác nhận thao tác';
            message.textContent = settings.message || 'Bạn có chắc muốn thực hiện thao tác này?';
            confirmButton.textContent = settings.confirmText || 'Xác nhận';
            confirmButton.className = settings.tone === 'success' ? 'btn btn-primary' : 'btn btn-danger';
            resolveConfirmation = resolve;
            overlay.classList.add('show');
            overlay.setAttribute('aria-hidden', 'false');
            document.body.classList.add('confirm-modal-open');
            cancelButtons[0].focus();
        });
    };

    cancelButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            finishConfirmation(false);
        });
    });

    confirmButton.addEventListener('click', function() {
        finishConfirmation(true);
    });

    overlay.addEventListener('click', function(event) {
        if (event.target === overlay) {
            finishConfirmation(false);
        }
    });

    overlay.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            event.preventDefault();
            finishConfirmation(false);
        } else if (event.key === 'Tab') {
            const focusable = overlay.querySelectorAll('button:not([disabled])');
            const first = focusable[0];
            const last = focusable[focusable.length - 1];
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    });

    document.addEventListener('submit', function(event) {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm')) {
            return;
        }
        if (form.dataset.confirmed === 'true') {
            delete form.dataset.confirmed;
            return;
        }

        event.preventDefault();
        event.stopImmediatePropagation();
        const submitter = event.submitter;
        window.hienThiModalXacNhan({
            title: form.dataset.confirmTitle,
            message: form.dataset.confirm,
            confirmText: form.dataset.confirmButton,
            tone: form.dataset.confirmTone
        }).then(function(confirmed) {
            if (!confirmed || !form.isConnected) {
                return;
            }
            form.dataset.confirmed = 'true';
            if (typeof form.requestSubmit === 'function') {
                if (submitter && submitter.form === form) {
                    form.requestSubmit(submitter);
                } else {
                    form.requestSubmit();
                }
            } else {
                form.submit();
            }
        });
    }, true);
})();
</script>
</body>

</html>
