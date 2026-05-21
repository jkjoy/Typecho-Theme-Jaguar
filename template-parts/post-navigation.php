<?php
if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

$db = \Typecho\Db::get();
$created = (int) $this->created;

$prevRow = $db->fetchRow($db->select('cid')->from('table.contents')
    ->where('created < ? AND status = ? AND type = ? AND (password IS NULL OR password = ?)', $created, 'publish', 'post', '')
    ->order('created', \Typecho\Db::SORT_DESC)
    ->limit(1));
$nextRow = $db->fetchRow($db->select('cid')->from('table.contents')
    ->where('created > ? AND status = ? AND type = ? AND (password IS NULL OR password = ?)', $created, 'publish', 'post', '')
    ->order('created', \Typecho\Db::SORT_ASC)
    ->limit(1));

$prev = $prevRow ? jaguar_load_post((int) $prevRow['cid'], 'jaguar-prev') : null;
$next = $nextRow ? jaguar_load_post((int) $nextRow['cid'], 'jaguar-next') : null;
?>
<?php if ($prev || $next): ?>
<nav class="navigation post-navigation" aria-label="<?php _e('Post'); ?>">
    <div class="nav-links">
        <?php if ($prev): ?>
            <div class="nav-previous">
                <a href="<?php $prev->permalink(); ?>" rel="prev" title="<?php $prev->title(); ?>">
                    <span class="meta-nav"><?php _e('Previous'); ?></span>
                    <span class="post-title">
                        <?php $prev->title(); ?>
                    </span>
                    <img src="<?php echo htmlspecialchars(jaguar_get_background_image($prev, 800, 400)); ?>" alt="<?php $prev->title(); ?>" class="post-thumbnail" />
                </a>
            </div>
        <?php endif; ?>
        <?php if ($next): ?>
            <div class="nav-next">
                <a href="<?php $next->permalink(); ?>" rel="next" title="<?php $next->title(); ?>">
                    <span class="meta-nav"><?php _e('Next'); ?></span>
                    <span class="post-title">
                        <?php $next->title(); ?>
                    </span>
                    <img src="<?php echo htmlspecialchars(jaguar_get_background_image($next, 800, 400)); ?>" alt="<?php $next->title(); ?>" class="post-thumbnail" />
                </a>
            </div>
        <?php endif; ?>
    </div>
</nav>
<?php endif; ?>
