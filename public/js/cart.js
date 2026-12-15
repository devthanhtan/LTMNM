/**
 * BLOOMIE · cart.js · Chọn màu/size dạng nút bấm & thêm vào giỏ không tải lại trang · [TV2, TV3]
 *
 * 1. Bộ chọn phân loại: bấm nút màu sẽ lọc trạng thái tồn kho của các nút size, cập nhật ô ẩn product_variant_id,
 *    dòng báo tồn kho và giới hạn số lượng tối đa có thể mua.
 * 2. Form #addToCartForm vẫn là form POST bình thường. Khi submit, file này gửi chính FormData đó bằng fetch
 *    (có sẵn _token từ @csrf) với Accept: application/json để cập nhật số trên biểu tượng giỏ ngay lập tức.
 */
let addToCartForm = document.getElementById('addToCartForm');

if (addToCartForm) {
    let variantIdInput = document.getElementById('variantIdInput');
    let colorLabel = document.getElementById('selectedColorLabel');
    let sizeLabel = document.getElementById('selectedSizeLabel');
    let stockEl = document.getElementById('variantStock');
    let qtyInput = document.getElementById('quantityInput');
    let qtyMinusBtn = document.getElementById('qtyMinusBtn');
    let qtyPlusBtn = document.getElementById('qtyPlusBtn');
    let addBtn = document.getElementById('addToCartBtn');
    let messageEl = document.getElementById('addToCartMessage');
    let openSizeGuideLink = document.getElementById('openSizeGuide');

    if (openSizeGuideLink) {
        openSizeGuideLink.addEventListener('click', function (event) {
            let panel = document.getElementById('panel-size');
            let heading = document.getElementById('heading-size');

            if (!panel || typeof bootstrap === 'undefined') {
                return;
            }

            event.preventDefault();
            bootstrap.Collapse.getOrCreateInstance(panel, { toggle: false }).show();

            if (heading) {
                heading.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    }

    let colorButtons = addToCartForm.querySelectorAll('#colorOptions .variant-opt');
    let sizeButtons = addToCartForm.querySelectorAll('#sizeOptions .variant-opt');

    let variants = [];
    let colorImages = {};

    if (addToCartForm.dataset.variants) {
        try {
            variants = JSON.parse(addToCartForm.dataset.variants);
        } catch (e) {
            variants = [];
        }
    }

    if (addToCartForm.dataset.colorImages) {
        try {
            colorImages = JSON.parse(addToCartForm.dataset.colorImages);
        } catch (e) {
            colorImages = {};
        }
    }

    let mainImage = document.getElementById('mainImage');
    let thumbButtons = document.querySelectorAll('.product-gallery__thumb');
    let galleryPrevBtn = document.getElementById('galleryPrevBtn');
    let galleryNextBtn = document.getElementById('galleryNextBtn');
    let galleryCounter = document.getElementById('galleryCounter');
    let currentGalleryIndex = 0;

    function showGalleryIndex(index) {
        if (!mainImage || thumbButtons.length === 0) {
            return;
        }

        let total = thumbButtons.length;
        currentGalleryIndex = ((index % total) + total) % total;

        let activeThumb = thumbButtons[currentGalleryIndex];

        if (activeThumb && activeThumb.dataset.imageUrl) {
            mainImage.src = activeThumb.dataset.imageUrl;
        }

        thumbButtons.forEach(function (thumb, i) {
            thumb.classList.toggle('is-active', i === currentGalleryIndex);
        });

        if (galleryCounter) {
            galleryCounter.textContent = (currentGalleryIndex + 1) + ' / ' + total;
        }
    }

    function switchMainImageForColor(color) {
        if (!mainImage || !color || !colorImages[color]) {
            return;
        }

        let targetUrl = colorImages[color];
        let matchedIdx = -1;

        thumbButtons.forEach(function (thumb, i) {
            if (matchedIdx === -1 && thumb.dataset.imageUrl === targetUrl) {
                matchedIdx = i;
            }
        });

        if (matchedIdx !== -1) {
            showGalleryIndex(matchedIdx);
        } else {
            mainImage.src = targetUrl;
        }
    }

    thumbButtons.forEach(function (thumb, idx) {
        thumb.addEventListener('click', function () {
            showGalleryIndex(idx);
        });
    });

    if (galleryPrevBtn) {
        galleryPrevBtn.addEventListener('click', function () {
            showGalleryIndex(currentGalleryIndex - 1);
        });
    }

    if (galleryNextBtn) {
        galleryNextBtn.addEventListener('click', function () {
            showGalleryIndex(currentGalleryIndex + 1);
        });
    }

    let lowStockThreshold = parseInt(addToCartForm.dataset.lowStock || '5', 10);
    let maxQtyPerItem = parseInt(addToCartForm.dataset.maxQty || '10', 10);

    let activeColorBtn = addToCartForm.querySelector('#colorOptions .variant-opt.is-active');
    let activeSizeBtn = addToCartForm.querySelector('#sizeOptions .variant-opt.is-active');
    let fixedSize = addToCartForm.dataset.fixedSize || '';
    let selectedColor = activeColorBtn ? activeColorBtn.dataset.color : '';
    let selectedSize = fixedSize || (activeSizeBtn ? activeSizeBtn.dataset.size : '');

    function findVariant(color, size) {
        for (let i = 0; i < variants.length; i++) {
            if (variants[i].color === color && variants[i].size === size) {
                return variants[i];
            }
        }

        return null;
    }

    function formatSizeLabel(size) {
        if (!size) {
            return 'Chưa chọn';
        }

        return size === 'Free' ? 'Freesize' : 'Size ' + size;
    }

    function syncVariantState() {
        // Cập nhật trạng thái nút màu
        colorButtons.forEach(function (btn) {
            btn.classList.toggle('is-active', btn.dataset.color === selectedColor && !btn.disabled);
        });

        // Cập nhật nút size theo màu đang chọn: size nào hết hàng ở màu này thì khóa lại
        sizeButtons.forEach(function (btn) {
            let v = findVariant(selectedColor, btn.dataset.size);
            let outOfStock = !v || v.stock <= 0;

            btn.disabled = outOfStock;
            btn.classList.toggle('is-active', !outOfStock && btn.dataset.size === selectedSize);
            btn.title = outOfStock ? 'Hết hàng' : 'Còn ' + v.stock + ' sản phẩm';
        });

        if (colorLabel) {
            colorLabel.textContent = selectedColor || 'Chưa chọn';
        }

        if (sizeLabel) {
            sizeLabel.textContent = formatSizeLabel(selectedSize);
        }

        let active = findVariant(selectedColor, selectedSize);

        if (active && active.stock > 0) {
            if (variantIdInput) {
                variantIdInput.value = String(active.id);
            }

            let limit = Math.min(maxQtyPerItem, active.stock);

            if (qtyInput) {
                qtyInput.max = String(limit);

                if (parseInt(qtyInput.value || '1', 10) > limit) {
                    qtyInput.value = String(limit);
                }
            }

            if (stockEl) {
                stockEl.classList.remove('is-empty');
                stockEl.classList.toggle('is-low', active.stock < lowStockThreshold);
                stockEl.textContent = active.stock < lowStockThreshold
                    ? 'Chỉ còn ' + active.stock + ' sản phẩm cho phân loại này'
                    : 'Còn ' + active.stock + ' sản phẩm sẵn sàng giao';
            }

            if (addBtn) {
                addBtn.disabled = false;
            }
        } else {
            if (variantIdInput) {
                variantIdInput.value = '';
            }

            if (stockEl) {
                stockEl.classList.remove('is-low');
                stockEl.classList.add('is-empty');
                stockEl.textContent = 'Vui lòng chọn kích cỡ còn hàng.';
            }

            if (addBtn) {
                addBtn.disabled = true;
            }
        }
    }

    colorButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            selectedColor = btn.dataset.color;

            if (fixedSize) {
                selectedSize = fixedSize;
            } else {
                // Nếu size đang chọn hết hàng ở màu mới thì bỏ chọn size để khách chọn lại
                let matched = findVariant(selectedColor, selectedSize);

                if (!matched || matched.stock <= 0) {
                    selectedSize = '';
                }
            }

            if (messageEl) {
                messageEl.textContent = '';
            }

            switchMainImageForColor(selectedColor);
            syncVariantState();
        });
    });

    sizeButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            selectedSize = btn.dataset.size;

            if (messageEl) {
                messageEl.textContent = '';
            }

            switchMainImageForColor(selectedColor);
            syncVariantState();
        });
    });

    if (qtyMinusBtn && qtyInput) {
        qtyMinusBtn.addEventListener('click', function () {
            let current = parseInt(qtyInput.value || '1', 10);

            if (current > 1) {
                qtyInput.value = String(current - 1);
            }
        });
    }

    if (qtyPlusBtn && qtyInput) {
        qtyPlusBtn.addEventListener('click', function () {
            let current = parseInt(qtyInput.value || '1', 10);
            let max = parseInt(qtyInput.max || String(maxQtyPerItem), 10);

            if (current < max) {
                qtyInput.value = String(current + 1);
            }
        });
    }

    // Gửi form thêm vào giỏ bằng fetch để không tải lại trang
    addToCartForm.addEventListener('submit', function (event) {
        event.preventDefault();

        if (variantIdInput && !variantIdInput.value) {
            if (messageEl) {
                messageEl.textContent = 'Vui lòng chọn màu sắc và kích cỡ trước khi thêm vào giỏ.';
                messageEl.classList.add('is-error');
            }

            return;
        }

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
                if (messageEl) {
                    messageEl.textContent = data.message;
                }

                if (data.count === undefined) {
                    if (messageEl) {
                        messageEl.classList.add('is-error');
                    }
                } else {
                    if (messageEl) {
                        messageEl.classList.remove('is-error');
                    }

                    let badge = document.querySelector('.cart-count');

                    if (badge) {
                        badge.textContent = data.count;
                        badge.setAttribute('data-cart-count', data.count);
                    }
                }
            })
            .catch(() => {
                if (messageEl) {
                    messageEl.textContent = 'Không kết nối được máy chủ, bạn thử lại sau nhé.';
                    messageEl.classList.add('is-error');
                }
            });
    });
}
