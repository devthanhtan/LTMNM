/**
 * Ô nhập mã OTP 6 ô rời + hiệu ứng sóng nhảy khi đúng + đồng hồ đếm ngược hiệu lực 5 phút & chờ gửi lại 30 giây · [TV1, TV2]
 */
(function () {
    const container = document.getElementById('otpBoxes');

    if (!container) {
        return;
    }

    const form = container.closest('form');
    const card = container.closest('.auth-card');
    const hiddenInput = document.getElementById('otpHiddenInput');
    const errorEl = document.getElementById('otpError');
    const successEl = document.getElementById('otpSuccess');
    const boxes = container.querySelectorAll('.otp-box');
    const autoVerify = form && form.dataset.otpAutoVerify === '1';

    let checking = false;
    let verified = false;

    function formatTime(totalSeconds) {
        const mins = Math.floor(totalSeconds / 60);
        const secs = totalSeconds % 60;
        return (mins < 10 ? '0' : '') + mins + ':' + (secs < 10 ? '0' : '') + secs;
    }

    // 1. Đồng hồ đếm ngược thời gian hiệu lực mã OTP (5:00 -> 0:00)
    const expiryWrap = document.getElementById('otpExpiryMeta');
    const expiryClock = document.getElementById('otpExpiryClock');

    if (expiryWrap && expiryClock) {
        let expiresIn = parseInt(expiryWrap.dataset.seconds || '0', 10);

        function renderExpiry() {
            if (expiresIn <= 0) {
                expiryWrap.classList.add('is-expired');
                expiryWrap.textContent = 'Mã OTP đã hết hạn. Vui lòng bấm “Gửi lại mã OTP” để nhận mã mới.';
                return;
            }

            expiryClock.textContent = formatTime(expiresIn);
        }

        renderExpiry();

        if (expiresIn > 0) {
            const expiryTimer = setInterval(function () {
                if (verified) {
                    clearInterval(expiryTimer);
                    return;
                }

                expiresIn--;
                renderExpiry();

                if (expiresIn <= 0) {
                    clearInterval(expiryTimer);
                }
            }, 1000);
        }
    }

    // 2. Đồng hồ đếm ngược 30 giây cho nút "Gửi lại mã OTP"
    const resendBtn = document.getElementById('otpResendBtn');

    if (resendBtn) {
        let cooldown = parseInt(resendBtn.dataset.cooldown || '0', 10);

        function renderResend() {
            if (cooldown > 0) {
                resendBtn.disabled = true;
                resendBtn.textContent = 'Gửi lại mã OTP (' + cooldown + 's)';
            } else {
                resendBtn.disabled = false;
                resendBtn.textContent = 'Gửi lại mã OTP';
            }
        }

        renderResend();

        if (cooldown > 0) {
            const resendTimer = setInterval(function () {
                if (verified) {
                    clearInterval(resendTimer);
                    return;
                }

                cooldown--;
                renderResend();

                if (cooldown <= 0) {
                    clearInterval(resendTimer);
                }
            }, 1000);
        }
    }

    // 3. Xử lý 6 ô nhập OTP
    function currentCode() {
        let code = '';

        boxes.forEach(function (box) {
            code += box.value;
        });

        return code;
    }

    function clearError() {
        if (errorEl) {
            errorEl.textContent = '';
            errorEl.classList.add('d-none');
        }

        container.classList.remove('is-shaking');
        boxes.forEach(function (box) {
            box.classList.remove('is-invalid');
        });
    }

    function showError(msg) {
        if (errorEl) {
            errorEl.textContent = msg;
            errorEl.classList.remove('d-none');
        }

        boxes.forEach(function (box) {
            box.classList.add('is-invalid');
        });

        container.classList.remove('is-shaking');
        void container.offsetWidth;
        container.classList.add('is-shaking');
    }

    function playSuccessAndRedirect(message, redirectUrl) {
        verified = true;
        clearError();

        if (resendBtn) {
            resendBtn.disabled = true;
        }

        if (successEl) {
            successEl.textContent = '✓ ' + (message || 'Xác minh thành công! Đang chuyển trang...');
            successEl.classList.remove('d-none');
        }

        // Hiệu ứng sóng nhảy lần lượt từng con số từ ô 1 -> ô 6
        boxes.forEach(function (box, idx) {
            box.disabled = true;
            box.style.animationDelay = (idx * 75) + 'ms';
            box.classList.add('is-valid');
        });

        // Chờ trọn đợt sóng nhảy rồi mờ nhẹ thẻ trước khi chuyển sang trang kế tiếp
        setTimeout(function () {
            if (card) {
                card.classList.add('is-leaving');
            }
        }, 900);

        setTimeout(function () {
            window.location.href = redirectUrl;
        }, 1250);
    }

    function syncValue() {
        if (verified) {
            return;
        }

        const code = currentCode();

        if (hiddenInput) {
            hiddenInput.value = code;
        }

        if (code.length < 6) {
            clearError();
            return;
        }

        if (autoVerify) {
            verifyOtp();
        }
    }

    function verifyOtp() {
        if (!form || checking || verified) {
            return;
        }

        checking = true;

        fetch(form.action, {
            method: 'POST',
            headers: { 'Accept': 'application/json' },
            body: new FormData(form)
        })
            .then(function (res) {
                if (res.status === 419) {
                    return { valid: false, message: 'Phiên làm việc đã hết hạn, bạn tải lại trang rồi nhập lại mã nhé.' };
                }

                if (res.status === 429) {
                    return { valid: false, message: 'Bạn thử quá nhanh, vui lòng chờ một lát rồi nhập lại.' };
                }

                return res.json();
            })
            .then(function (data) {
                checking = false;

                if (data.valid && data.redirect) {
                    playSuccessAndRedirect(data.message, data.redirect);
                    return;
                }

                if (data.redirect) {
                    window.location.href = data.redirect;
                    return;
                }

                showError(data.message || 'Mã OTP chưa chính xác.');
            })
            .catch(function () {
                checking = false;
                showError('Không kết nối được máy chủ, bạn thử lại sau nhé.');
            });
    }

    if (hiddenInput && hiddenInput.value) {
        const initDigits = hiddenInput.value.replace(/\D/g, '').slice(0, 6);

        for (let i = 0; i < boxes.length; i++) {
            boxes[i].value = initDigits[i] || '';
        }
    }

    boxes.forEach(function (box, index) {
        box.addEventListener('input', function () {
            const digits = box.value.replace(/\D/g, '');

            if (digits.length > 1) {
                for (let i = 0; i < digits.length && (index + i) < boxes.length; i++) {
                    boxes[index + i].value = digits[i];
                }

                const nextIdx = Math.min(index + digits.length, boxes.length - 1);
                boxes[nextIdx].focus();
                syncValue();
                return;
            }

            box.value = digits;

            if (digits !== '' && index < boxes.length - 1) {
                boxes[index + 1].focus();
            }

            syncValue();
        });

        box.addEventListener('keydown', function (event) {
            if (event.key === 'Backspace' && box.value === '' && index > 0) {
                boxes[index - 1].value = '';
                boxes[index - 1].focus();
                syncValue();
                return;
            }

            if (event.key === 'ArrowLeft' && index > 0) {
                event.preventDefault();
                boxes[index - 1].focus();
            }

            if (event.key === 'ArrowRight' && index < boxes.length - 1) {
                event.preventDefault();
                boxes[index + 1].focus();
            }
        });

        box.addEventListener('paste', function (event) {
            event.preventDefault();
            const pasted = (event.clipboardData || window.clipboardData).getData('text');
            const digits = pasted.replace(/\D/g, '').slice(0, 6);

            if (!digits) {
                return;
            }

            for (let i = 0; i < boxes.length; i++) {
                boxes[i].value = digits[i] || '';
            }

            const focusIdx = Math.min(digits.length, boxes.length - 1);
            boxes[focusIdx].focus();
            syncValue();
        });

        box.addEventListener('focus', function () {
            box.select();
        });
    });

    if (form && autoVerify) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            if (currentCode().length === 6) {
                verifyOtp();
            }
        });
    }
})();
