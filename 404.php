<?php
if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}
$this->need('header.php');

$db = \Typecho\Db::get();
$rows = $db->fetchAll($db->select('cid')->from('table.contents')
    ->where('status = ? AND type = ? AND (password IS NULL OR password = ?)', 'publish', 'post', '')
    ->order('RAND()')
    ->limit(6));
$randomCids = array_map(fn($row) => (int) $row['cid'], $rows);
$random = jaguar_load_posts($randomCids, 'random-404');
?>
<div class="layoutSingleColumn">
    <div class="jError--header">
        <?php _e('Oops! That page can\'t be found.'); ?>
    </div>
    <section class="jRelated--section">
        <h3 class="jRelated--heroTitle"><?php _e('Random Posts'); ?></h3>
        <div class="jRelated--list">
            <?php if ($random): while ($random->next()): ?>
                <div class="jRelated--item" itemscope itemtype="https://schema.org/Article">
                    <a href="<?php $random->permalink(); ?>" aria-label="<?php $random->title(); ?>" class="jRelated--link" itemprop="url" title="<?php $random->title(); ?>">
                        <div class="jRelated--image">
                            <img src="<?php echo htmlspecialchars(jaguar_get_background_image($random, 800, 400)); ?>" class="cover" alt="<?php $random->title(); ?>" itemprop="image" />
                        </div>
                        <div class="jRelated--content">
                            <div class="jRelated--title" itemprop="headline">
                                <?php $random->title(); ?>
                            </div>
                            <div class="jRelated--meta">
                                <time datetime="<?php $random->date('c'); ?>" itemprop="datePublished">
                                    <?php echo jaguar_human_time_diff((int) $random->created); ?>
                                </time>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endwhile; endif; ?>
        </div>
    </section>
</div>
<?php $this->need('footer.php'); ?>
