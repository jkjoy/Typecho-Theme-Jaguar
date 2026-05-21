<?php
if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}
$this->need('header.php');

jaguar_track_post_view($this);

$content = $this->content;
if (jaguar_flag('toc')) {
    $content = jaguar_apply_toc($content);
}
?>
<div class="layoutSingleColumn u-paddingTop50">
    <article itemscope itemtype="https://schema.org/Article">
        <header class="jArticle--header">
            <h2 class="jArticle--headline" itemprop="headline"><?php $this->title(); ?></h2>
            <?php if (!empty($this->fields->subtitle)): ?>
                <div class="jArticle--subline" itemprop="description"><?php echo htmlspecialchars($this->fields->subtitle); ?></div>
            <?php endif; ?>
            <div class="jArticle--meta">
                <time datetime="<?php $this->date('c'); ?>" itemprop="datePublished"><?php echo jaguar_human_time_diff((int) $this->created); ?></time>
                <span class="middotDivider"></span>
                <span itemprop="articleSection"><?php $this->category(','); ?></span>
                <span class="middotDivider"></span>
                <span class="article--reading-time" itemprop="timeRequired"><?php echo htmlspecialchars(jaguar_get_post_read_time_text($this)); ?></span>
                <?php if (jaguar_flag('post_views')): ?>
                    <span class="middotDivider"></span>
                    <?php echo htmlspecialchars(jaguar_get_post_views_text($this)); ?>
                <?php endif; ?>
            </div>
        </header>
        <div class="jGraph" itemprop="articleBody">
            <?php echo $content; ?>
        </div>
        <footer class="jArticle--footer">
            <div class="footerMeta">
                <div class="jArticle--tags" itemprop="keywords"><?php $this->tags(', ', true, ''); ?></div>
            </div>
        </footer>
        <?php if (jaguar_flag('post_navigation')) {
            $this->need('template-parts/post-navigation.php');
        } ?>
        <?php
        if ($this->allow('comment') || $this->commentsNum) {
            $this->need('comments.php');
        }
        if (jaguar_flag('related')) {
            $this->need('template-parts/single-related.php');
        }
        ?>
    </article>
</div>
<?php $this->need('footer.php'); ?>
