<?php
/**
 * 友情链接
 *
 * @package custom
 */
if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}
$this->need('header.php');
?>
<main class="layoutSingleColumn u-paddingTop50">
    <article itemscope itemtype="https://schema.org/Article" class="jArticle">
        <header class="jArticle--header">
            <h2 class="jArticle--headline" itemprop="headline"><?php $this->title(); ?></h2>
        </header>
        <?php if (trim((string) $this->content) !== ''): ?>
            <div class="jGraph jArticle--content"><?php $this->content(); ?></div>
        <?php endif; ?>
        <?php echo jaguar_render_links(); ?>
    </article>
</main>
<?php $this->need('footer.php'); ?>
