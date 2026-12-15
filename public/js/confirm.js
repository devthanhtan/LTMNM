/**
 * Hộp thoại xác nhận dùng Bootstrap 5 Modal thay cho confirm() của trình duyệt · [TV2]
 * Form nào có thuộc tính data-confirm="..." thì chặn submit, mở #bloomConfirmModal;
 * khách bấm nút Xác nhận thì mới gửi form đi.
 */
(function () {
    const modalEl = document.getElementById('bloomConfirmModal');

    if (!modalEl || typeof bootstrap === 'undefined') {
        return;
    }

    const contentEl = document.getElementById('bloomConfirmContent');
    const eyebrowEl = document.getElementById('bloomConfirmEyebrow');
    const titleEl = document.getElementById('bloomConfirmTitle');
    const messageEl = document.getElementById('bloomConfirmMessage');
    const noteEl = document.getElementById('bloomConfirmNote');
    const okBtn = document.getElementById('bloomConfirmOk');
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);

    let pendingForm = null;

    document.addEventListener('submit', function (event) {
        const form = event.target;

        if (!form || !form.dataset || !form.dataset.confirm) {
            return;
        }

        if (form.dataset.confirmed === '1') {
            return;
        }

        event.preventDefault();
        pendingForm = form;

        const isDanger = form.dataset.confirmDanger === '1';

        eyebrowEl.textContent = form.dataset.confirmEyebrow || (isDanger ? 'Bloomie · Cảnh báo thao tác' : 'Bloomie · Xác nhận thao tác');
        titleEl.textContent = form.dataset.confirmTitle || 'Xác nhận thao tác';
        messageEl.textContent = form.dataset.confirm;
        okBtn.textContent = form.dataset.confirmOk || 'Xác nhận';

        if (form.dataset.confirmNote) {
            noteEl.textContent = form.dataset.confirmNote;
            noteEl.classList.remove('d-none');
        } else {
            noteEl.textContent = '';
            noteEl.classList.add('d-none');
        }

        contentEl.classList.toggle('is-danger', isDanger);
        okBtn.classList.toggle('btn-bloom--danger', isDanger);

        modal.show();
    });

    okBtn.addEventListener('click', function () {
        if (!pendingForm) {
            return;
        }

        const formToSubmit = pendingForm;
        pendingForm = null;
        formToSubmit.dataset.confirmed = '1';
        modal.hide();
        formToSubmit.submit();
    });

    modalEl.addEventListener('hidden.bs.modal', function () {
        pendingForm = null;
    });
})();
