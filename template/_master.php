<?php

use ZealPHP\App;
// use ZealPHP\G;


?>
<!doctype html>
<html lang="en">
<?php App::render('_head'); ?>


<body data-bs-theme="light">


    <main id="main">
        <?php if (isset($page)): ?>
            <?php App::render('pages/' . $page, []); ?>
        <?php endif; ?>
    </main>
    <?php App::render('_footer'); ?>
    <div id="toast" class="toast" role="status" aria-live="polite"></div>
</body>

</html>