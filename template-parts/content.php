<?php
if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}
?>
<article class="jBlock--item" itemscope="http://schema.org/Article">
    <a href="<?php $this->permalink(); ?>" title="<?php $this->title(); ?>" class="jBlock--imageLink">
        <img src="<?php echo jaguar_get_background_image($this, 800, 400); ?>" alt="<?php $this->title(); ?>" class="jBlock--image" itemprop="image" />
    </a>
    <div class="jBlock--content">
        <h2 class="jBlock--title" itemprop="headline">
            <a href="<?php $this->permalink(); ?>" title="<?php $this->title(); ?>"><?php $this->title(); ?></a>
        </h2>
        <?php if (jaguar_flag('show_excerpt')): ?>
            <div class="jBlock--excerpt" itemprop="description">
                <?php $this->excerpt(80, '...'); ?>
            </div>
        <?php endif; ?>
        <div class="jBlock--info">
            <time class="jBlock--time" itemprop="datePublished" datetime="<?php $this->date('c'); ?>"><?php echo jaguar_human_time_diff((int) $this->created); ?></time>
            <?php if (jaguar_flag('home_cat')): ?>
                <span class="middotDivider"></span>
                <span class="jBlock--tags" itemprop="articleSection"><?php $this->category(','); ?></span>
            <?php endif; ?>
            <?php if (jaguar_flag('home_views') && jaguar_flag('post_views')): ?>
                <span class="middotDivider"></span>
                <?php echo htmlspecialchars(jaguar_get_post_views_text($this)); ?>
            <?php endif; ?>
            <?php if (jaguar_flag('home_image_count')):
                $imageCount = jaguar_get_post_image_count($this);
                if ($imageCount > 0): ?>
                    <span class="middotDivider"></span>
                    <span class="jBlock--image-count"><?php echo $imageCount; ?> <?php _e('shots'); ?> </span>
                <?php endif;
            endif; ?>
        </div>
    </div>
</article>
