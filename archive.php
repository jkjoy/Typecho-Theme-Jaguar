<?php
if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}
$this->need('header.php');
?>
<div class="layoutSingleColumn layoutSingleColumn--wide u-paddingTop50">
    <header class="jTerm--header">
        <h1 class="jTerm--headline"><?php $this->archiveTitle([
            'category' => _t('分类 %s 下的文章'),
            'search'   => _t('包含关键字 %s 的文章'),
            'tag'      => _t('标签 %s 下的文章'),
            'author'   => _t('%s 发布的文章')
        ], '', ''); ?></h1>
        <?php if ($this->getDescription()): ?>
            <div class="jTerm--description"><?php echo $this->getDescription(); ?></div>
        <?php endif; ?>
    </header>
    <?php if ($this->have()): ?>
        <div class="jBlock--list">
            <?php while ($this->next()): ?>
                <?php $this->need('template-parts/content.php'); ?>
            <?php endwhile; ?>
        </div>
        <?php jaguar_render_page_nav($this, 'pagination'); ?>
    <?php endif; ?>
</div>
<?php $this->need('footer.php'); ?>
