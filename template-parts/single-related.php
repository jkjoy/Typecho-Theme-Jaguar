<?php
if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

$currentCid = (int) $this->cid;
$db = \Typecho\Db::get();

$categoryIds = [];
if (!empty($this->categories)) {
    foreach ($this->categories as $cat) {
        if (!empty($cat['mid'])) {
            $categoryIds[] = (int) $cat['mid'];
        }
    }
}

$relatedCids = [];
if ($categoryIds) {
    $rows = $db->fetchAll($db->select('table.contents.cid')
        ->from('table.contents')
        ->join('table.relationships', 'table.contents.cid = table.relationships.cid')
        ->where('table.relationships.mid IN ?', $categoryIds)
        ->where('table.contents.cid <> ?', $currentCid)
        ->where('table.contents.status = ?', 'publish')
        ->where('table.contents.type = ?', 'post')
        ->where('table.contents.password IS NULL OR table.contents.password = ?', '')
        ->group('table.contents.cid')
        ->order('table.contents.created', \Typecho\Db::SORT_DESC)
        ->limit(4));
    foreach ($rows as $row) {
        $relatedCids[] = (int) $row['cid'];
    }
}

$related = jaguar_load_posts($relatedCids, 'related-' . $currentCid);
?>
<section class="jRelated--section">
    <h3 class="jRelated--heroTitle"><?php _e('Related Posts'); ?></h3>
    <div class="jRelated--list">
        <?php if ($related): while ($related->next()): ?>
            <div class="jRelated--item" itemscope itemtype="https://schema.org/Article">
                <a class="jRelated--image" href="<?php $related->permalink(); ?>" aria-label="<?php $related->title(); ?>" title="<?php $related->title(); ?>">
                    <img src="<?php echo htmlspecialchars(jaguar_get_background_image($related, 800, 400)); ?>" class="cover" alt="<?php $related->title(); ?>" itemprop="image" />
                </a>
                <div class="jRelated--content">
                    <div class="jRelated--title" itemprop="headline">
                        <a href="<?php $related->permalink(); ?>" aria-label="<?php $related->title(); ?>" title="<?php $related->title(); ?>"><?php $related->title(); ?></a>
                    </div>
                    <div class="jRelated--meta">
                        <time datetime="<?php $related->date('c'); ?>" itemprop="datePublished">
                            <?php echo jaguar_human_time_diff((int) $related->created); ?>
                        </time>
                        <span class="middotDivider"></span>
                        <span class="article--reading-time" itemprop="timeRequired"><?php echo htmlspecialchars(jaguar_get_post_read_time_text($related)); ?></span>
                    </div>
                </div>
            </div>
        <?php endwhile; endif; ?>
    </div>
</section>
