{{--
    Hộp thoại xác nhận dùng chung theo giao diện Soft Editorial của Bloomie · [TV2]
    Dùng component Modal có sẵn của Bootstrap 5, đi kèm public/js/confirm.js.
    Mọi form có thuộc tính data-confirm="..." sẽ mở hộp thoại này thay cho confirm() mặc định của trình duyệt.
--}}
<div class="modal fade bloom-confirm" id="bloomConfirmModal" tabindex="-1" aria-labelledby="bloomConfirmTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bloom-confirm__content" id="bloomConfirmContent">
            <div class="bloom-confirm__head">
                <div>
                    <p class="bloom-confirm__eyebrow" id="bloomConfirmEyebrow">Bloomie · Xác nhận thao tác</p>
                    <h2 class="bloom-confirm__title" id="bloomConfirmTitle">Xác nhận thao tác</h2>
                </div>
                <button type="button" class="bloom-confirm__close" data-bs-dismiss="modal" aria-label="Đóng">
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </button>
            </div>

            <div class="bloom-confirm__body">
                <p class="bloom-confirm__message" id="bloomConfirmMessage"></p>
                <p class="bloom-confirm__note d-none" id="bloomConfirmNote"></p>
            </div>

            <div class="bloom-confirm__foot">
                <button type="button" class="btn-bloom btn-bloom--outline btn-bloom--sm" data-bs-dismiss="modal">Hủy bỏ</button>
                <button type="button" class="btn-bloom btn-bloom--sm" id="bloomConfirmOk">Xác nhận</button>
            </div>
        </div>
    </div>
</div>
