<?php
/**
 * 从wordpress移植过来的模板。
 *  原作者是BIGFA
 *
 * @package     Jaguar
 * @author      老孙
 * @version     1.0.0
 * @link https://www.imsun.org
 * 
 */
if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}
$this->need('header.php');
?>
<div class="layoutSingleColumn layoutSingleColumn--wide u-paddingTop50">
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
