<?php
/**
 * Jaguar theme for Typecho.
 *
 * This file replaces the WordPress functions.php. It only exposes
 * helpers that the templates actually use; nothing here depends on
 * WordPress APIs.
 */

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

define('JAGUAR_VERSION', '1.0.1');

/**
 * Theme settings (rendered in 控制台 → 外观 → 设置外观).
 */
function themeConfig($form)
{
    // Basic ------------------------------------------------------------
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Textarea(
        'description', null, null, _t('站点描述'), _t('用于首页 meta description')
    ));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Textarea(
        'headcode', null, null, _t('Head 注入'), _t('可以注入站点验证标签等内容到 <code>&lt;head&gt;</code>')
    ));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Text(
        'logo', null, null, _t('Logo'), _t('Logo 图片地址')
    ));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Text(
        'og_default_thumb', null, null, _t('OG 默认缩略图'), _t('Open Graph 默认缩略图地址')
    ));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Text(
        'favicon', null, null, _t('Favicon'), _t('Favicon 地址')
    ));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Text(
        'title_sep', null, '-', _t('标题分隔符'), _t('默认 <code>-</code>')
    ));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Text(
        'gravatar_proxy', null, null, _t('Gravatar 代理'), _t('例如 <code>cravatar.cn</code>')
    ));

    // Feature ----------------------------------------------------------
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Radio(
        'darkmode', ['1' => _t('开启'), '0' => _t('关闭')], '0', _t('暗色模式')
    ));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Text(
        'default_thumbnail', null, null, _t('默认缩略图'), _t('文章无图时的占位封面地址')
    ));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Radio(
        'back2top', ['1' => _t('开启'), '0' => _t('关闭')], '1', _t('返回顶部')
    ));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Radio(
        'cleanmode', ['1' => _t('开启'), '0' => _t('关闭')], '0', _t('简洁模式'), _t('启用后 body 增加 is-flatMode 类')
    ));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Radio(
        'show_excerpt', ['1' => _t('开启'), '0' => _t('关闭')], '0', _t('首页摘要')
    ));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Radio(
        'home_cat', ['1' => _t('开启'), '0' => _t('关闭')], '1', _t('首页显示分类')
    ));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Radio(
        'home_views', ['1' => _t('开启'), '0' => _t('关闭')], '0', _t('首页显示浏览数')
    ));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Radio(
        'home_image_count', ['1' => _t('开启'), '0' => _t('关闭')], '0', _t('首页显示图片数')
    ));

    // Singular ---------------------------------------------------------
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Radio(
        'related', ['1' => _t('开启'), '0' => _t('关闭')], '1', _t('相关文章')
    ));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Radio(
        'post_navigation', ['1' => _t('开启'), '0' => _t('关闭')], '1', _t('上一篇/下一篇')
    ));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Radio(
        'show_parent', ['1' => _t('开启'), '0' => _t('关闭')], '1', _t('回复显示父级评论')
    ));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Radio(
        'toc', ['1' => _t('开启'), '0' => _t('关闭')], '0', _t('文章目录')
    ));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Text(
        'toc_start', null, '3', _t('目录起始标题'), _t('默认从 h3 开始')
    ));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Radio(
        'post_views', ['1' => _t('开启'), '0' => _t('关闭')], '0', _t('显示阅读量')
    ));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Radio(
        'disable_comment_link', ['1' => _t('开启'), '0' => _t('关闭')], '0', _t('禁用评论者链接')
    ));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Radio(
        'friend_icon', ['1' => _t('开启'), '0' => _t('关闭')], '0', _t('好友图标'), _t('当评论者站点在友链中显示图标')
    ));

    // SNS --------------------------------------------------------------
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Radio(
        'footer_sns', ['1' => _t('开启'), '0' => _t('关闭')], '0', _t('在页脚显示社交图标')
    ));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Text('telegram', null, null, _t('Telegram')));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Text('email', null, null, _t('Email')));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Text('instagram', null, null, _t('Instagram')));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Text('twitter', null, null, _t('Twitter')));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Radio(
        'rss', ['1' => _t('开启'), '0' => _t('关闭')], '0', _t('RSS 图标')
    ));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Text('github', null, null, _t('Github')));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Text('discord', null, null, _t('Discord')));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Text('mastodon', null, null, _t('Mastodon')));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Text('threads', null, null, _t('Threads')));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Textarea(
        'custom_sns', null, null, _t('自定义社交图标'), _t('原始 HTML，会原样输出')
    ));

    // Custom -----------------------------------------------------------
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Textarea(
        'css', null, null, _t('自定义 CSS'), _t('内嵌到 <code>&lt;style&gt;</code> 中')
    ));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Textarea(
        'javascript', null, null, _t('自定义 JS'), _t('内嵌到 <code>&lt;script&gt;</code> 中')
    ));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Textarea(
        'copyright', null, null, _t('页脚版权'), _t('自定义页脚内容，留空则显示默认')
    ));
}

/**
 * Per-post / per-page custom fields.
 */
function themeFields($layout)
{
    $layout->addItem(new \Typecho\Widget\Helper\Form\Element\Text(
        'subtitle', null, null, _t('副标题'), _t('展示在文章标题下方')
    ));
    $layout->addItem(new \Typecho\Widget\Helper\Form\Element\Text(
        'thumb', null, null, _t('缩略图'), _t('文章/页面封面，未填则取正文首图或默认图')
    ));
    $layout->addItem(new \Typecho\Widget\Helper\Form\Element\Text(
        'description', null, null, _t('Meta 描述'), _t('单独覆盖 meta description')
    ));
}

/**
 * Pull a theme option, returning a fallback when empty.
 */
function jaguar_option(string $key, $default = '')
{
    $options = \Typecho\Widget::widget('Widget_Options');
    $value = $options->{$key} ?? null;
    if ($value === null || $value === '' || $value === '0') {
        return $default;
    }
    return $value;
}

/**
 * Boolean helper for switch-style options stored as '1' / '0'.
 */
function jaguar_flag(string $key, bool $default = false): bool
{
    $options = \Typecho\Widget::widget('Widget_Options');
    $value = $options->{$key} ?? null;
    if ($value === null || $value === '') {
        return $default;
    }
    return (string) $value === '1';
}

/**
 * Resolve the background / cover image for a post.
 */
function jaguar_get_background_image($archive, ?int $width = null, ?int $height = null): string
{
    if ($archive && isset($archive->fields->thumb) && $archive->fields->thumb) {
        $thumb = jaguar_normalize_image_url((string) $archive->fields->thumb);
        if ($thumb !== '') {
            return $thumb;
        }
    }

    if ($archive) {
        foreach (['text', 'content'] as $property) {
            try {
                $image = jaguar_extract_first_image_url((string) ($archive->{$property} ?? ''));
            } catch (\Throwable $e) {
                $image = '';
            }

            if ($image !== '') {
                $image = jaguar_normalize_image_url($image);
                if ($image !== '') {
                    return $image;
                }
            }
        }
    }

    return jaguar_get_default_thumbnail();
}

function jaguar_extract_first_image_url(string $content): string
{
    if ($content === '') {
        return '';
    }

    if (preg_match('/<img\b[^>]*\bsrc\s*=\s*(["\'])(.*?)\1/isu', $content, $match)) {
        return trim(html_entity_decode($match[2], ENT_QUOTES, 'UTF-8'));
    }

    if (preg_match('/<img\b[^>]*\bsrc\s*=\s*([^\s>]+)/iu', $content, $match)) {
        return trim(html_entity_decode($match[1], ENT_QUOTES, 'UTF-8'), "\"' ");
    }

    if (preg_match('/!\[[^\]]*]\(\s*<?([^)\s>]+)(?:\s+["\'][^)]*["\'])?\s*>?\)/u', $content, $match)) {
        return trim(html_entity_decode($match[1], ENT_QUOTES, 'UTF-8'));
    }

    return '';
}

function jaguar_normalize_image_url(string $url): string
{
    $url = trim($url);
    if ($url === '' || preg_match('/^(?:data|javascript|mailto):/i', $url)) {
        return '';
    }

    if (preg_match('#^(?:https?:)?//#i', $url)) {
        return $url;
    }

    $options = \Typecho\Widget::widget('Widget_Options');
    if (strpos($url, '/') === 0) {
        return rtrim((string) $options->siteUrl, '/') . $url;
    }

    return rtrim((string) $options->siteUrl, '/') . '/' . ltrim($url, './');
}

function jaguar_get_default_thumbnail(): string
{
    $thumbnail = jaguar_normalize_image_url((string) jaguar_option('default_thumbnail'));
    $options = \Typecho\Widget::widget('Widget_Options');
    return $thumbnail ?: (string) $options->themeUrl . '/assets/images/default.jpg';
}

function jaguar_has_image($archive): bool
{
    if (!$archive) {
        return false;
    }
    if (isset($archive->fields->thumb) && $archive->fields->thumb) {
        return true;
    }

    foreach (['text', 'content'] as $property) {
        try {
            $image = jaguar_extract_first_image_url((string) ($archive->{$property} ?? ''));
            if ($image !== '' && jaguar_normalize_image_url($image) !== '') {
                return true;
            }
        } catch (\Throwable $e) {
            continue;
        }
    }

    return false;
}

function jaguar_get_post_image_count($archive): int
{
    if (!$archive) {
        return 0;
    }
    preg_match_all('/<img[^>]+src=/i', (string) $archive->content, $match);
    return count($match[0]);
}

function jaguar_get_post_read_time($archive): int
{
    $plain = strip_tags((string) $archive->text);
    $words = max(1, str_word_count($plain) ?: mb_strlen($plain, 'UTF-8') / 2);
    $reading = (int) ceil($words / 200);
    $images = jaguar_get_post_image_count($archive);
    if ($images > 0) {
        $reading += (int) ceil($images / 10);
    }
    return max(1, $reading);
}

function jaguar_get_post_read_time_text($archive): string
{
    $reading = jaguar_get_post_read_time($archive);
    return $reading <= 1
        ? _t('1 min read')
        : sprintf(_t('%d min read'), $reading);
}

/**
 * Format a UNIX timestamp as a fuzzy "x ago" string.
 */
function jaguar_human_time_diff(int $from, ?int $to = null): string
{
    $to = $to ?? time();
    $diff = max(0, $to - $from);
    if ($diff < 60) {
        return sprintf(_t('%d 秒前'), $diff);
    }
    if ($diff < 3600) {
        return sprintf(_t('%d 分钟前'), (int) floor($diff / 60));
    }
    if ($diff < 86400) {
        return sprintf(_t('%d 小时前'), (int) floor($diff / 3600));
    }
    if ($diff < 2592000) {
        return sprintf(_t('%d 天前'), (int) floor($diff / 86400));
    }
    if ($diff < 31536000) {
        return sprintf(_t('%d 个月前'), (int) floor($diff / 2592000));
    }
    return sprintf(_t('%d 年前'), (int) floor($diff / 31536000));
}

/**
 * Lazy view counter backed by the contents.views column.
 */
function jaguar_get_post_views($archive): int
{
    if (!$archive || empty($archive->cid)) {
        return 0;
    }
    static $cache = [];
    $cid = (int) $archive->cid;
    if (isset($cache[$cid])) {
        return $cache[$cid];
    }
    $db = \Typecho\Db::get();
    $row = $db->fetchRow($db->select()->from('table.contents')->where('cid = ?', $cid));
    if (!$row || !array_key_exists('views', $row)) {
        try {
            $db->query('ALTER TABLE `' . $db->getPrefix() . 'contents` ADD `views` INT(10) DEFAULT 0');
        } catch (\Exception $e) {
            // column already exists
        }
        $cache[$cid] = 0;
        return 0;
    }
    $cache[$cid] = (int) $row['views'];
    return $cache[$cid];
}

function jaguar_track_post_view($archive): void
{
    if (!$archive || empty($archive->cid)) {
        return;
    }
    $cid = (int) $archive->cid;
    $cookieKey = 'jaguar_views';
    $seen = \Typecho\Cookie::get($cookieKey);
    $seen = $seen ? explode(',', $seen) : [];
    if (in_array((string) $cid, $seen, true)) {
        return;
    }
    $current = jaguar_get_post_views($archive);
    $db = \Typecho\Db::get();
    try {
        $db->query($db->update('table.contents')
            ->rows(['views' => $current + 1])
            ->where('cid = ?', $cid));
        $seen[] = (string) $cid;
        \Typecho\Cookie::set($cookieKey, implode(',', $seen));
    } catch (\Exception $e) {
        // ignore - column may be missing on first run
    }
}

function jaguar_get_post_views_text($archive): string
{
    $views = jaguar_get_post_views($archive);
    if ($views <= 0) {
        return _t('No views yet');
    }
    if ($views === 1) {
        return _t('1 view');
    }
    return sprintf(_t('%d views'), $views);
}

/**
 * Inject "id" attributes into headings and prepend a <details> TOC.
 */
function jaguar_apply_toc(string $content): string
{
    $start = (int) jaguar_option('toc_start', 3);
    $start = max(2, min(6, $start));
    $pattern = '/<h([' . $start . '-6])(.*?)>(.*?)<\/h[' . $start . '-6]>/i';
    if (!preg_match_all($pattern, $content, $matches, PREG_SET_ORDER)) {
        return $content;
    }

    $toc = '<ul>';
    $previousLevel = $start;
    $count = 1;
    foreach ($matches as $match) {
        $level = (int) $match[1];
        $title = strip_tags($match[3]);
        if ($level > $previousLevel) {
            $toc .= '<ul>';
        } elseif ($level < $previousLevel) {
            $toc .= str_repeat('</ul></li>', $previousLevel - $level);
        } else {
            $toc .= '</li>';
        }
        $toc .= sprintf('<li><a href="#toc-%d">%s</a>', $count, $title);
        $content = str_replace(
            $match[0],
            sprintf('<h%d id="toc-%d"%s>%s</h%d>', $level, $count, $match[2], $match[3], $level),
            $content
        );
        $previousLevel = $level;
        $count++;
    }
    $toc .= str_repeat('</li></ul>', max(0, $previousLevel - $start + 1));

    return '<details class="jArticle--toc" open><summary>' . _t('Table of content') . '</summary>' . $toc . '</details>' . $content;
}

/**
 * Rewrite gravatar URLs through a configured proxy domain.
 */
function jaguar_filter_gravatar(string $url): string
{
    $proxy = jaguar_option('gravatar_proxy');
    if (!$proxy) {
        return $url;
    }
    return str_replace(
        ['www.gravatar.com', 'cn.gravatar.com', '0.gravatar.com', '1.gravatar.com', '2.gravatar.com', 'secure.gravatar.com'],
        $proxy,
        $url
    );
}

/**
 * Load a single post as a lightweight Contents widget.
 *
 * Returns a widget whose cursor is already advanced to the row, so callers can
 * read properties directly (->title, ->permalink, ->fields, ->text). Returns
 * null when the row does not exist.
 */
function jaguar_load_post(int $cid, string $aliasPrefix = 'jaguar-post'): ?\Widget\Contents\From
{
    if ($cid <= 0) {
        return null;
    }
    $widget = \Widget\Contents\From::allocWithAlias($aliasPrefix . '-' . $cid, ['cid' => $cid]);
    return $widget->next() ? $widget : null;
}

/**
 * Load multiple posts by id as a single From widget (use while ($widget->next())).
 */
function jaguar_load_posts(array $cids, string $aliasKey): ?\Widget\Contents\From
{
    $cids = array_values(array_unique(array_map('intval', array_filter($cids))));
    if (empty($cids)) {
        return null;
    }
    $db = \Typecho\Db::get();
    $query = $db->select()->from('table.contents')
        ->where('cid IN ?', $cids)
        ->where('status = ?', 'publish')
        ->order('created', \Typecho\Db::SORT_DESC);
    return \Widget\Contents\From::allocWithAlias('jaguar-list-' . $aliasKey, ['query' => $query]);
}

/**
 * Render a pagination block that matches the WordPress-edition CSS
 * (`.nav-links .page-numbers`). Works for both archive pageNav and comment
 * pageNav — pass the widget that owns ->pageNav() and the wrapper variant.
 *
 * variant: 'pagination' (post list) or 'comments-pagination' (comments).
 */
function jaguar_render_page_nav($widget, string $variant = 'pagination'): void
{
    ob_start();
    $widget->pageNav(
        '&laquo;',
        '&raquo;',
        3,
        '...',
        [
            'wrapTag'      => 'div',
            'wrapClass'    => 'nav-links',
            'itemTag'      => '',
            'textTag'      => 'span',
            'currentClass' => 'page-numbers current',
            'prevClass'    => 'page-numbers prev',
            'nextClass'    => 'page-numbers next',
        ]
    );
    $html = trim((string) ob_get_clean());
    if ($html === '') {
        return;
    }
    // Middle page links come out as bare <a href="..."> — give them .page-numbers too.
    $html = preg_replace('/<a href=(["\'][^"\']*["\'])>/', '<a class="page-numbers" href=$1>', $html);
    // The "..." gap span has no class.
    $html = preg_replace('/<span>(\.{3}|…)<\/span>/u', '<span class="page-numbers dots">$1</span>', $html);
    echo '<nav class="navigation ' . htmlspecialchars($variant) . '" role="navigation">' . $html . '</nav>';
}

/**
 * Render link items grouped by category (uses the Links plugin if present).
 */
function jaguar_table_exists(string $table): bool
{
    static $cache = [];

    $db = \Typecho\Db::get();
    $tableName = (strpos($table, 'table.') === 0)
        ? $db->getPrefix() . substr($table, 6)
        : $table;

    if (isset($cache[$tableName])) {
        return $cache[$tableName];
    }

    $adapter = $db->getAdapter();
    $quoted = $adapter->quoteValue($tableName);
    $driver = strtolower($adapter->getDriver());

    try {
        if ($driver === 'sqlite') {
            $row = $db->fetchRow("SELECT name FROM sqlite_master WHERE type = 'table' AND name = {$quoted} LIMIT 1");
        } elseif ($driver === 'pgsql') {
            $row = $db->fetchRow("SELECT table_name FROM information_schema.tables WHERE table_schema = current_schema() AND table_name = {$quoted} LIMIT 1");
        } else {
            $row = $db->fetchRow("SELECT table_name FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = {$quoted} LIMIT 1");
        }
    } catch (\Throwable $e) {
        $row = null;
    }

    return $cache[$tableName] = !empty($row);
}

function jaguar_render_links(): string
{
    if (!class_exists('\\Links_Plugin') && !class_exists('Links_Plugin')) {
        return '<p>' . _t('请先启用 Links 插件以管理友链。') . '</p>';
    }

    if (!jaguar_table_exists('table.links')) {
        return '<p>' . _t('Links 插件数据表不存在，请重新启用插件或检查数据库。') . '</p>';
    }

    $db = \Typecho\Db::get();
    try {
        $rows = $db->fetchAll(
            $db->select('lid', 'name', 'url', 'sort', 'image', 'description', 'state', 'order')
                ->from('table.links')
                ->where('state = ?', 1)
                ->order('table.links.order', \Typecho\Db::SORT_ASC)
        );
    } catch (\Throwable $e) {
        return '';
    }

    if (!$rows) {
        return '<div class="jLink--description">' . _t('No links yet') . '</div>';
    }

    $groups = [];
    $groupOrder = [];
    foreach ($rows as $link) {
        $sort = trim((string) ($link['sort'] ?? ''));
        if (!array_key_exists($sort, $groups)) {
            $groups[$sort] = [];
            $groupOrder[] = $sort;
        }
        $groups[$sort][] = $link;
    }

    $html = '';
    foreach ($groupOrder as $sort) {
        if ($sort !== '') {
            $html .= '<h3 class="jLink--title">' . htmlspecialchars($sort) . '</h3>';
        }
        $html .= jaguar_render_link_group($groups[$sort]);
    }

    return $html;
}

function jaguar_render_link_group(array $rows): string
{
    if (!$rows) {
        return '';
    }

    $items = '<div class="jLink--list">';
    foreach ($rows as $link) {
        $image = !empty($link['image'])
            ? '<img src="' . htmlspecialchars($link['image']) . '" alt="' . htmlspecialchars($link['name']) . '" class="avatar">'
            : '<img src="' . \Helper::options()->themeUrl . '/assets/images/default.jpg" alt="' . htmlspecialchars($link['name']) . '" class="avatar">';
        $items .= '<div class="jLink--item"><a class="link-item-inner" href="' . htmlspecialchars($link['url'])
            . '" title="' . htmlspecialchars($link['description'] ?? '') . '" target="_blank"><span class="sitename">'
            . $image
            . '<strong>' . htmlspecialchars($link['name']) . '</strong>'
            . htmlspecialchars($link['description'] ?? '')
            . '</span></a></div>';
    }
    $items .= '</div>';
    return $items;
}

/**
 * Custom comment renderer (called by Widget\Comments\Archive::listComments).
 *
 * Mirrors the WordPress edition's comment list DOM:
 *  - <li class="comment jComment--item"> wraps each comment
 *  - .jComment--body contains meta and content
 *  - <ol class="children"> wraps nested replies
 */
function threadedComments($comments, $options)
{
    $type = $comments->type ?? 'comment';
    if ($type === 'pingback' || $type === 'trackback'):
        ?>
        <li id="<?php $comments->theId(); ?>" class="<?php echo $type; ?>">
            <div class="pingback-content">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M12.5 9.68l.6-.6a5 5 0 0 1 1.02 7.87l-2.83 2.83a5 5 0 0 1-7.07-7.07l2.38-2.38c0 .43.05.86.12 1.3l-1.8 1.79a4 4 0 0 0 5.67 5.65l2.82-2.83a4 4 0 0 0-1.04-6.4l.14-.16zm-1 4.64l-.6.6a5 5 0 0 1-1.02-7.87l2.83-2.83a5 5 0 0 1 7.07 7.07l-2.38 2.39c0-.43-.05-.87-.12-1.3l1.8-1.8a4 4 0 1 0-5.67-5.65L10.6 7.76a4 4 0 0 0 1.04 6.4l-.13.16z" fill="currentColor"></path>
                </svg>
                <?php $comments->author(); ?>
            </div>
        </li>
        <?php
        if ($comments->children) {
            echo '<ol class="children">';
            $comments->threadedComments();
            echo '</ol>';
        }
        return;
    endif;

    $depth = max(1, (int) $comments->levels + 1);
    $classes = ['comment', 'jComment--item', 'depth-' . $depth];
    $classes[] = $comments->parent ? 'comment-child' : 'comment-parent';
    $disableLink = jaguar_flag('disable_comment_link') || empty($comments->url);
    $authorLinkOpen = $disableLink ? '' : '<a href="' . htmlspecialchars($comments->url) . '" class="url" rel="ugc external nofollow">';
    $authorLinkClose = $disableLink ? '' : '</a>';
    $commentId = 'comment-' . (int) $comments->coid;
    $replyIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" aria-labelledby="response-filled-16px-desc-' . (int) $comments->coid . '" viewBox="0 0 16 16"><desc id="response-filled-16px-desc-' . (int) $comments->coid . '">A response icon</desc><path d="M12.344 11.458A5.28 5.28 0 0 0 14 7.526C14 4.483 11.391 2 8.051 2S2 4.483 2 7.527c0 3.051 2.712 5.526 6.059 5.526a6.6 6.6 0 0 0 1.758-.236q.255.223.554.414c.784.51 1.626.768 2.512.768a.37.37 0 0 0 .355-.214.37.37 0 0 0-.03-.384 4.7 4.7 0 0 1-.857-1.958v.014z"></path></svg>';
    ?>
    <li id="<?php echo $commentId; ?>"
        class="<?php echo implode(' ', $classes); ?>"
        itemscope itemtype="http://schema.org/Comment"
        itemprop="comment"
        data-id="<?php echo (int) $comments->coid; ?>">
        <div class="jComment--body">
            <div class="jComment--meta">
                <?php
                ob_start();
                $comments->gravatar(42, \Helper::options()->themeUrl . '/assets/images/default.jpg', true);
                $avatar = ob_get_clean();
                echo jaguar_filter_gravatar($avatar);
                ?>
                <div class="jComment--author" itemprop="author">
                    <?php echo $authorLinkOpen; ?><?php $comments->author(false); ?><?php echo $authorLinkClose; ?>
                    <?php if (jaguar_flag('friend_icon') && jaguar_is_friend($comments->url)): ?>
                        <span class="tooltip" aria-hidden="true" title="<?php echo htmlspecialchars(_t('Friends of author')); ?>">
                            <svg viewBox="0 0 64 64" fill="none" focusable="false" role="presentation" class="friend--icon"><path fill-rule="evenodd" clip-rule="evenodd" d="M56.48 38.3C58.13 36.58 60 34.6 60 32c0-2.6-1.88-4.57-3.52-6.3-.95-.97-1.98-2.05-2.3-2.88-.33-.82-.35-2.17-.38-3.49-.02-2.43-.07-5.2-2-7.13-1.92-1.92-4.7-1.97-7.13-2h-.43c-1.17-.02-2.29-.04-3.07-.38-.87-.37-1.9-1.35-2.87-2.3C36.58 5.89 34.6 4 32 4c-2.6 0-4.57 1.88-6.3 3.53-.97.94-2.05 1.97-2.88 2.3-.82.32-2.17.34-3.49.37-2.43.03-5.2.08-7.13 2-1.92 1.93-1.97 4.7-2 7.13v.43c-.02 1.17-.04 2.29-.38 3.06-.37.88-1.35 1.9-2.3 2.88C5.89 27.43 4 29.4 4 32c0 2.6 1.88 4.58 3.53 6.3.94.98 1.97 2.05 2.3 2.88.32.82.34 2.17.37 3.49.03 2.43.08 5.2 2 7.13 1.93 1.93 4.7 1.98 7.13 2h.43c1.17.02 2.29.04 3.06.38.88.37 1.9 1.34 2.88 2.3C27.43 58.13 29.4 60 32 60c2.6 0 4.58-1.88 6.3-3.52.98-.95 2.05-1.98 2.88-2.3.82-.33 2.17-.35 3.49-.38 2.43-.02 5.2-.07 7.13-2 1.93-1.92 1.98-4.7 2-7.13v-.43c.02-1.17.04-2.29.38-3.07.37-.87 1.34-1.9 2.3-2.87zM33.1 45.15c-.66.47-1.55.47-2.22 0C27.57 42.8 18 35.76 18 28.9c0-6.85 6.5-10.25 13.26-4.45.43.37 1.05.37 1.48 0 6.76-5.8 13.27-2.4 13.26 4.45 0 6.56-9.57 13.9-12.89 16.24z" fill="#FFC017"></path></svg>
                        </span>
                    <?php endif; ?>
                </div>
                <span class="middotDivider"></span>
                <div class="jComment--time" itemprop="datePublished" datetime="<?php $comments->date('c'); ?>">
                    <?php echo jaguar_human_time_diff((int) $comments->created); ?>
                </div>
                <span class="comment-reply-link">
                    <?php $comments->reply($replyIcon); ?>
                </span>
            </div>
            <div class="jComment--content" itemprop="description">
                <?php
                $replyMention = '';
                if ($comments->parent && jaguar_flag('show_parent', true)) {
                    $parent = jaguar_get_parent_comment((int) $comments->parent);
                    if ($parent) {
                        $replyMention = '<a href="#comment-' . (int) $parent['coid']
                            . '" rel="nofollow" data-id="' . (int) $parent['coid']
                            . '" class="cute atreply comment--parent__link">@'
                            . htmlspecialchars($parent['author']) . '</a> ';
                    }
                }

                ob_start();
                $comments->content();
                $content = (string) ob_get_clean();
                if ($replyMention !== '') {
                    if (preg_match('/<p\b[^>]*>/i', $content)) {
                        $content = preg_replace_callback(
                            '/(<p\b[^>]*>)/i',
                            static function ($matches) use ($replyMention) {
                                return $matches[1] . $replyMention;
                            },
                            $content,
                            1
                        );
                    } else {
                        $content = $replyMention . $content;
                    }
                }
                echo $content;
                ?>
            </div>
        </div>
        <?php if ($comments->children): ?>
            <ol class="children" itemprop="reply">
                <?php $comments->threadedComments(); ?>
            </ol>
        <?php endif; ?>
    </li>
    <?php
}

function jaguar_get_parent_comment(int $coid): ?array
{
    if ($coid <= 0) {
        return null;
    }
    $db = \Typecho\Db::get();
    $row = $db->fetchRow($db->select('coid', 'author')->from('table.comments')->where('coid = ?', $coid));
    return $row ?: null;
}

function jaguar_is_friend(?string $url): bool
{
    if (!$url) {
        return false;
    }
    static $domains = null;
    if ($domains === null) {
        $domains = [];
        if (!jaguar_table_exists('table.links')) {
            return false;
        }
        $db = \Typecho\Db::get();
        try {
            $rows = $db->fetchAll($db->select('url')->from('table.links'));
            foreach ($rows as $row) {
                $host = parse_url($row['url'], PHP_URL_HOST);
                if ($host) {
                    $domains[] = $host;
                }
            }
        } catch (\Throwable $e) {
            $domains = [];
        }
    }
    $host = parse_url($url, PHP_URL_HOST);
    return $host && in_array($host, $domains, true);
}
