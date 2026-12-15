<?php $sdt_mua_hang = $sdt_mua_hang ?? '0842892085'; ?>
        </div>
    </main>

    <a href="tel:<?= htmlspecialchars($sdt_mua_hang, ENT_QUOTES, 'UTF-8') ?>" class="float-hotline">
        <div class="phone-circle">📞</div>
        <div class="hotline-nums">
            <div><?= htmlspecialchars($sdt_mua_hang, ENT_QUOTES, 'UTF-8') ?></div>
            <div>Phản ánh chất lượng sản phẩm</div>
        </div>
    </a>

    <div class="float-order-support" aria-label="Hỗ trợ đặt hàng">
        <a href="https://zalo.me/<?= htmlspecialchars($sdt_mua_hang, ENT_QUOTES, 'UTF-8') ?>" target="_blank"
            rel="noopener noreferrer" class="support-link support-link-zalo">
            <span class="support-icon" aria-hidden="true">Zalo</span>
            <span>Đặt hàng qua Zalo</span>
        </a>
        <a href="https://m.me/Chaucoder" target="_blank" rel="noopener noreferrer"
            class="support-link support-link-messenger">
            <span class="support-icon" aria-hidden="true">M</span>
            <span>Đặt hàng qua Messenger</span>
        </a>
    </div>

    <footer>
        © <?= date('Y') ?> <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?> — Nông sản sạch từ vùng trồng chuyên
        canh.
    </footer>

    <script>
    (function() {
        const navLinks = document.querySelectorAll('.sub-nav-inner a[data-nav]');

        // Chọn tab đang hoạt động theo trang hiện tại hoặc phần nội dung trên trang chủ.
        function updateActiveNav() {
            const currentFile = window.location.pathname.split('/').pop().toLowerCase();
            let activeTab = currentFile === 'san_pham.php'
                ? 'products'
                : (currentFile === 'gioi_thieu.php'
                    ? 'introduction'
                    : (currentFile === 'lien_he.php' ? 'contact' : 'home'));

            navLinks.forEach(function(link) {
                const isActive = link.dataset.nav === activeTab;
                link.classList.toggle('active', isActive);
                if (isActive) {
                    link.setAttribute('aria-current', 'page');
                } else {
                    link.removeAttribute('aria-current');
                }
            });
        }

        updateActiveNav();
        window.addEventListener('hashchange', updateActiveNav);

        // Ẩn các nút nổi khi khối liên hệ đang hiển thị để không che form.
        const contactSection = document.getElementById('lien-he');
        if ('IntersectionObserver' in window && contactSection) {
            const contactObserver = new IntersectionObserver(function(entries) {
                document.body.classList.toggle('contact-visible', entries.some(function(entry) {
                    return entry.isIntersecting;
                }));
            }, {
                rootMargin: '-80px 0px 0px 0px'
            });
            contactObserver.observe(contactSection);
        }
    })();

    (function() {
        const dropdown = document.querySelector('.cat-dropdown');
        const button = dropdown.querySelector('.btn-cat');

        function setOpen(isOpen) {
            dropdown.classList.toggle('is-open', isOpen);
            button.setAttribute('aria-expanded', String(isOpen));
        }

        button.addEventListener('click', function() {
            setOpen(button.getAttribute('aria-expanded') !== 'true');
        });

        document.addEventListener('click', function(event) {
            if (!dropdown.contains(event.target)) {
                setOpen(false);
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && button.getAttribute('aria-expanded') === 'true') {
                setOpen(false);
                button.focus();
            }
        });
    })();
    </script>
</body>

</html>