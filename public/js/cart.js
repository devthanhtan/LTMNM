/**
 * BLOOMIE · cart.js · Thêm vào giỏ ở trang chi tiết mà không tải lại trang · [TV3]
 *
 * Form #addToCartForm vẫn là form POST bình thường. File này chặn việc gửi form, rồi gửi chính dữ liệu đó
 * bằng fetch với FormData (giống bài gửi form bằng fetch của Lab 3). FormData đã có sẵn ô _token do @csrf tạo
 * nên Laravel vẫn kiểm tra được CSRF. Header Accept: application/json để server trả JSON thay vì chuyển trang.
 */
let addToCartForm = document.getElementById('addToCartForm');

if (addToCartForm) {
    addToCartForm.addEventListener('submit', function (event) {
        event.preventDefault();

        let message = document.getElementById('addToCartMessage');

        fetch(addToCartForm.action, {
            method: 'POST',
            headers: { 'Accept': 'application/json' },
            body: new FormData(addToCartForm),
        })
            .then(res => {
                // 419: trang để mở quá lâu nên phiên làm việc và mã _token đã hết hạn (Laravel chỉ báo bằng tiếng Anh)
                if (res.status === 419) {
                    return { message: 'Phiên làm việc đã hết hạn, bạn tải lại trang rồi thêm vào giỏ lại nhé.' };
                }

                return res.json();
            })
            .then(data => {
                // Thành công: { message, count }. Lỗi (VD vượt tồn kho): Laravel trả { message, errors } với message là câu lỗi
                message.textContent = data.message;

                if (data.count === undefined) {
                    message.classList.add('is-error');
                } else {
                    message.classList.remove('is-error');

                    let badge = document.querySelector('.cart-count');
                    badge.textContent = data.count;
                    badge.setAttribute('data-cart-count', data.count);
                }
            })
            .catch(() => {
                message.textContent = 'Không kết nối được máy chủ, bạn thử lại sau nhé.';
                message.classList.add('is-error');
            });
    });
}
