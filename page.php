<?php
/**
 * Default page template. Custom templates live in tpl/.
 */
if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}
$this->need('header.php');

$content = $this->content;
if (jaguar_flag('toc')) {
    $content = jaguar_apply_toc($content);
}
?>
<div class="layoutSingleColumn u-paddingTop50">
    <article itemscope itemtype="https://schema.org/Article" class="jArticle">
        <header class="jArticle--header">
            <h2 class="jArticle--headline" itemprop="headline"><?php $this->title(); ?></h2>
            <?php if (!empty($this->fields->subtitle)): ?>
                <div class="jArticle--subline" itemprop="description"><?php echo htmlspecialchars($this->fields->subtitle); ?></div>
            <?php endif; ?>
        </header>
        <div class="jGraph jArticle--content" itemprop="articleBody">
            <?php echo $content; ?>
        </div>
    </article>
    <?php if ($this->allow('comment') || $this->commentsNum) {
        $this->need('comments.php');
    } ?>
</div>
<?php $this->need('footer.php'); ?>
