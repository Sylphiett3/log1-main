        </div>
    </div>

    <?php
        if (!isset($path_prefix)) {
            $is_in_modules = strpos($_SERVER['PHP_SELF'], '/modules/') !== false;
            $path_prefix = $is_in_modules ? '../' : '';
        }
        $asset_version = '2025-12-15a';
    ?>
    <script src="<?php echo $path_prefix; ?>assets/script.js?v=<?php echo $asset_version; ?>"></script>
</body>
</html>