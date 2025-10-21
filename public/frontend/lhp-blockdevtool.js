// Vô hiệu hóa chuột phải (Right-click)
document.addEventListener("contextmenu", function (e) {
    e.preventDefault();
});

// Vô hiệu hóa phím F12 và các tổ hợp phím khác (Ctrl + Shift + I, Ctrl + U)
document.addEventListener("keydown", function (e) {
    if (
        e.key === "F12" ||
        (e.ctrlKey && e.shiftKey && e.key === "I") ||
        (e.ctrlKey && e.shiftKey && e.key === "C") ||
        (e.ctrlKey && e.key === "U")
    ) {
        e.preventDefault();
    }
});

// Phát hiện khi công cụ DevTools mở và chuyển hướng khi phát hiện
(function () {
    var devToolsOpen = false;
    var threshold = 160; // Độ chênh lệch chiều cao giữa cửa sổ khi DevTools mở

    setInterval(function () {
        // Kiểm tra sự thay đổi kích thước cửa sổ (khi mở DevTools, chiều cao cửa sổ sẽ thay đổi)
        if (window.outerHeight - window.innerHeight > threshold) {
            if (!devToolsOpen) {
                devToolsOpen = true;
                window.location.href = "about:blank"; // Chuyển hướng khi DevTools mở
            }
        } else {
            devToolsOpen = false;
        }
    }, 1000);
})();
