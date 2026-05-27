    <footer class="main-footer"></footer>
    
    <script>
        // Set currentPage globally for components.js
        window.currentPage = "<?php echo isset($currentPage) ? $currentPage : 'home'; ?>";
    </script>
    <script src="<?php echo isset($globalJs) ? $globalJs : ''; ?>"></script>
    <script src="<?php echo isset($cartJs) ? $cartJs : ''; ?>"></script>
    <?php 
    // Load page-specific JS if it exists
    $physicalJsPath = $_SERVER['DOCUMENT_ROOT'] . $jsFile;
    if (file_exists($physicalJsPath)) {
        echo '<script src="' . $jsFile . '"></script>';
    } 
    ?>
    <script>
        if (typeof loadNavbar === 'function') loadNavbar(window.currentPage);
        if (typeof loadFooter === 'function') loadFooter();
        if (typeof updateCartBadge === 'function') updateCartBadge();
        if (typeof initAddToCartButtons === 'function') initAddToCartButtons();
    </script>
</body>
</html>
