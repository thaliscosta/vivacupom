<?php
$id = $args['post_id'] ?? null;
?>
<a href="<?= get_the_permalink($id); ?>" class="post-blog">
    <img src="<?php path_image('tools.jpg'); ?>" alt="<?= get_the_title($id); ?>" title="<?= get_the_title($id); ?>" loading="lazy">
    <div class="info">
        <h3><?= get_the_title($id); ?></h3>
    </div>
</a>