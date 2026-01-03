    </main>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <?php
    // Add page specific JavaScript
    $current_page = basename($_SERVER['PHP_SELF'], '.php');
    if (file_exists("assets/js/admin-{$current_page}.js")) {
        echo "<script src='assets/js/admin-{$current_page}.js'></script>";
    }
    ?>
</body>
</html>