<?php
/**
 * 归档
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
        <?php
        \Widget\Contents\Post\Recent::alloc('pageSize=10000')->to($archives);
        $arr = [];
        while ($archives->next()) {
            $year = date('Y', $archives->created);
            $month = (int) date('n', $archives->created);
            if (!isset($arr[$year])) {
                $arr[$year] = [];
            }
            if (!isset($arr[$year][$month])) {
                $arr[$year][$month] = [];
            }
            $arr[$year][$month][] = [
                'title' => $archives->title,
                'link'  => $archives->permalink,
                'date'  => date('m-d', $archives->created),
            ];
        }

        $output = '';
        foreach ($arr as $year => $monthGroup) {
            $output .= '<div class="jArchive--area"><h2 class="jArchive--monthly">' . htmlspecialchars((string) $year) . '</h2>';
            foreach ($monthGroup as $month => $posts) {
                $output .= '<div class="jArchive--list" data-year="' . htmlspecialchars($year . ' - ' . $month) . '">';
                foreach ($posts as $value) {
                    $output .= '<div class="jArchive--item"><div class="jArchive--title"><a href="'
                        . htmlspecialchars($value['link']) . '">' . htmlspecialchars($value['title'])
                        . '</a></div><div class="jArchive--meta">' . htmlspecialchars($value['date']) . '</div></div>';
                }
                $output .= '</div>';
            }
            $output .= '</div>';
        }
        echo $output;
        ?>
    </article>
</main>
<?php $this->need('footer.php'); ?>
