<?php
if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}
?>
<!DOCTYPE html>
<html lang="<?php $this->options->lang(); ?>">

<head>
    <meta charset="<?php $this->options->charset(); ?>">
    <meta name="viewport" content="width=device-width">
    <title><?php $this->archiveTitle([
        'category' => _t('分类 %s 下的文章'),
        'search'   => _t('包含关键字 %s 的文章'),
        'tag'      => _t('标签 %s 下的文章'),
        'author'   => _t('%s 发布的文章')
    ], '', ' ' . jaguar_option('title_sep', '-') . ' '); ?><?php $this->options->title(); ?></title>
    <?php $favicon = jaguar_option('favicon', $this->options->themeUrl . '/assets/images/favicon.png'); ?>
    <link type="image/vnd.microsoft.icon" href="<?php echo htmlspecialchars($favicon); ?>" rel="shortcut icon">
    <link rel="stylesheet" href="<?php $this->options->themeUrl('assets/css/misc.css'); ?>?ver=<?php echo JAGUAR_VERSION; ?>">
    <link rel="stylesheet" href="<?php $this->options->themeUrl('style.css'); ?>?ver=<?php echo JAGUAR_VERSION; ?>">
    <?php
    $currentUrl = \Typecho\Common::url($this->request->getRequestUri(), $this->options->siteUrl);
    if ($this->is('single') || $this->is('page')) {
        $ogDescription = !empty($this->fields->description)
            ? $this->fields->description
            : $this->title . '，' . _t('author') . ':' . $this->author->screenName . '，' . _t('published on') . date('Y-m-d', (int) $this->created);
        $ogImage = jaguar_get_background_image($this);
        echo '<meta property="og:title" content="' . htmlspecialchars($this->title) . '">' . "\n";
        echo '<meta property="og:url" content="' . htmlspecialchars($currentUrl) . '">' . "\n";
        echo '<meta property="og:image" content="' . htmlspecialchars($ogImage) . '">' . "\n";
        echo '<meta property="og:description" content="' . htmlspecialchars($ogDescription) . '">' . "\n";
        echo '<meta property="og:type" content="article">' . "\n";
        echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
        echo '<meta name="twitter:image:src" content="' . htmlspecialchars($ogImage) . '">' . "\n";
        echo '<meta name="twitter:title" content="' . htmlspecialchars($this->title) . '">' . "\n";
        echo '<meta name="twitter:description" content="' . htmlspecialchars($ogDescription) . '">' . "\n";
    } else {
        $ogDescription = $this->is('index')
            ? jaguar_option('description', $this->options->description)
            : ($this->getDescription() ?: jaguar_option('description', $this->options->description));
        $ogDescription = mb_substr((string) $ogDescription, 0, 220, 'utf-8');
        echo '<meta property="og:title" content="' . htmlspecialchars(strip_tags((string) $this->options->title)) . '">' . "\n";
        echo '<meta property="og:url" content="' . htmlspecialchars($currentUrl) . '">' . "\n";
        $ogThumb = jaguar_option('og_default_thumb');
        if ($ogThumb) {
            echo '<meta property="og:image" content="' . htmlspecialchars($ogThumb) . '">' . "\n";
        }
        if ($ogDescription) {
            echo '<meta property="og:description" content="' . htmlspecialchars($ogDescription) . '">' . "\n";
        }
        echo '<meta property="og:type" content="website">' . "\n";
    }

    $metaDescription = mb_substr(strip_tags((string) $ogDescription), 0, 220, 'utf-8');
    if ($metaDescription) {
        echo '<meta name="description" content="' . htmlspecialchars($metaDescription) . '">' . "\n";
    }

    if (jaguar_option('headcode')) {
        echo jaguar_option('headcode');
    }
    if (jaguar_option('css')) {
        echo '<style>' . jaguar_option('css') . '</style>';
    }
    $this->header('description=&social=');
    ?>
</head>

<body class="<?php echo jaguar_flag('cleanmode') ? 'is-flatMode' : ''; ?>">
    <?php if (jaguar_flag('darkmode')): ?>
        <script>
            window.DEFAULT_THEME = "auto";
            if (localStorage.getItem("theme") == null) {
                localStorage.setItem("theme", window.DEFAULT_THEME);
            }
            if (localStorage.getItem("theme") == "dark") {
                document.querySelector("body").classList.add("dark");
            }
            if (localStorage.getItem("theme") == "auto") {
                document.querySelector("body").classList.add("auto");
            }
        </script>
    <?php endif; ?>
    <div class="surface--content">
        <header class="metabar metabar--bordered">
            <div class="metabar--block" itemprop="publisher" itemscope itemtype="https://schema.org/Organization">
                <h1 class="metabar--headline" itemprop="logo" itemscope itemtype="https://schema.org/ImageObject">
                    <?php $logo = jaguar_option('logo'); ?>
                    <a href="<?php $this->options->siteUrl(); ?>" class="metabar--logo" title="<?php $this->options->title(); ?>">
                        <?php if ($logo): ?>
                            <img src="<?php echo htmlspecialchars($logo); ?>" alt="<?php echo htmlspecialchars((string) $this->options->title); ?>">
                        <?php else: ?>
                            <?php $this->options->title(); ?>
                        <?php endif; ?>
                    </a>
                </h1>
                <form method="post" class="search-form" action="<?php $this->options->siteUrl(); ?>">
                    <svg width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path fill="currentColor" fill-rule="evenodd" d="M4.092 11.06a6.95 6.95.0 1113.9.0 6.95 6.95.0 01-13.9.0m6.95-8.05a8.05 8.05.0 105.13 14.26l3.75 3.75a.56.56.0 10.79-.79l-3.73-3.73A8.05 8.05.0 0011.042 3z" clip-rule="evenodd"></path>
                    </svg>
                    <input type="search" class="search-field" placeholder="<?php _e('Search'); ?>" name="s">
                </form>
                <meta itemprop="name" content="<?php $this->options->title(); ?>">
                <meta itemprop="url" content="<?php $this->options->siteUrl(); ?>">
                <nav class="site--nav">
                    <?php if (!$this->is('404')): ?>
                        <ul class="nav--list">
                            <li class=menu-item><a href="<?php $this->options->siteUrl(); ?>"><?php _e('首页'); ?></a></li>
                            <?php \Widget\Contents\Page\Rows::alloc()->to($pages); ?>
                            <?php while ($pages->next()): ?>
                                <li class=menu-item>
                                    <a href="<?php $pages->permalink(); ?>" title="<?php $pages->title(); ?>"><?php $pages->title(); ?></a>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    <?php endif; ?>
                    <span class="u-xs-show nav--copyright"><?php $this->options->title(); ?> <?php echo date('Y'); ?></span>
                </nav>
                <svg class="menu--icon" width="1em" height="1em" viewBox="0 0 24 14" fill="currentColor" aria-hidden="true">
                    <line x1="24" y1="1" y2="1" stroke="currentColor" stroke-width="2"></line>
                    <line x1="24" y1="7" x2="4" y2="7" stroke="currentColor" stroke-width="2"></line>
                    <line x1="24" y1="13" x2="8" y2="13" stroke="currentColor" stroke-width="2"></line>
                </svg>
            </div>
        </header>
        <div class="mask"></div>
