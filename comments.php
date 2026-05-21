<?php
if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}
if ($this->password) {
    return;
}
$this->comments()->to($comments);
?>
<div id="comments" class="jComment--area">
    <meta content="UserComments:<?php echo (int) $this->commentsNum; ?>" itemprop="interactionCount">
    <h3 class="jComment--heroTitle">
        <svg class="svgIcon-use" width="24" height="24" viewBox="0 0 29 29" xmlns="http://www.w3.org/2000/svg">
            <g fill-rule="evenodd">
                <path d="M6.79 7.84a9.33 9.33 0 00-5.78 8.54 9 9 0 002.75 6.67 5.42 5.42 0 01-.15.75 8.08 8.08 0 01-1.28 2.58.63.63 0 00-.05.65.66.66 0 00.6.36 7.46 7.46 0 004.13-1.33 7.85 7.85 0 00.92-.7c.96.272 1.952.41 2.95.41a10.49 10.49 0 006.86-2.5 12.85 12.85 0 01-1.69-.15 9.49 9.49 0 01-5.21 1.53 9.72 9.72 0 01-2.83-.43l-.39-.09c-.385.36-.792.693-1.22 1a6.43 6.43 0 01-2.67 1.06 8.52 8.52 0 00.89-2.08c.089-.3.153-.609.19-.92a3.1 3.1 0 000-.37v-.32l-.24-.21a7.69 7.69 0 01-2.5-5.92A8.15 8.15 0 016.31 9.3c.125-.497.286-.985.48-1.46z"></path>
                <path d="M20.95 19.22a9.72 9.72 0 01-2.85.42c-5 0-9-3.71-9-8.26s4-8.26 9-8.26a8.47 8.47 0 018.77 8.27 7.69 7.69 0 01-2.5 5.92l-.24.21v.32a3.1 3.1 0 000 .37c.037.311.101.62.19.92.203.73.502 1.43.89 2.08a6.43 6.43 0 01-2.67-1.06 12.22 12.22 0 01-1.22-1l-.37.07zm4.32-1.16a9 9 0 002.74-6.68A9.61 9.61 0 0018.1 2C12.53 2 8.01 6.21 8.01 11.38c0 5.17 4.53 9.38 10.1 9.38a10.79 10.79 0 002.9-.4 7.8 7.8 0 00.92.7 7.46 7.46 0 004.19 1.31.66.66 0 00.6-.36.63.63 0 00-.05-.65 8.08 8.08 0 01-1.28-2.58 5.42 5.42 0 01-.15-.75l.03.03z"></path>
            </g>
        </svg>
        <span class="count"><?php echo number_format((int) $this->commentsNum); ?></span>
    </h3>
    <?php if ($comments->have()): ?>
        <ol class="commentlist jComment--list">
            <?php $comments->listComments([
                'before'        => '',
                'after'         => '',
                'beforeAuthor'  => '',
                'afterAuthor'   => '',
                'beforeDate'    => '',
                'afterDate'     => '',
                'dateFormat'    => 'Y-m-d',
                'commentStatus' => _t('您的评论正等待审核!'),
                'avatarSize'    => 42,
            ]); ?>
        </ol>
        <?php jaguar_render_page_nav($comments, 'comments-pagination'); ?>
    <?php else: ?>
        <div class="no--comment">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                <path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"></path>
            </svg>
            <?php _e('No comments yet.'); ?>
        </div>
    <?php endif; ?>

    <?php if ($this->allow('comment')): ?>
        <div id="respond-placeholder"></div>
        <div id="<?php $this->respondId(); ?>" class="comment-respond">
            <h3 class="comment-reply-title">
                <?php _e('添加新评论'); ?>
                <small><?php $comments->cancelReply(); ?></small>
            </h3>
            <form method="post" action="<?php $this->commentUrl(); ?>" id="comment-form" class="comment-form" role="form">
                <input type="hidden" name="parent" id="comment-parent" value="<?php echo (int) $this->request->filter('int')->get('replyTo'); ?>">
                <?php if ($this->user->hasLogin()): ?>
                    <p class="logged-in-as">
                        <?php _e('登录身份'); ?>: <a href="<?php $this->options->profileUrl(); ?>"><?php $this->user->screenName(); ?></a>.
                        <a href="<?php $this->options->logoutUrl(); ?>" title="Logout"><?php _e('退出'); ?> &raquo;</a>
                    </p>
                <?php else: ?>
                    <p class="comment-form-author">
                        <label for="author" class="required"><?php _e('称呼'); ?></label>
                        <input type="text" name="author" id="author" class="text" value="<?php $this->remember('author'); ?>" required>
                    </p>
                    <p class="comment-form-email">
                        <label for="mail"<?php if ($this->options->commentsRequireMail): ?> class="required"<?php endif; ?>><?php _e('Email'); ?></label>
                        <input type="email" name="mail" id="mail" class="text" value="<?php $this->remember('mail'); ?>"<?php if ($this->options->commentsRequireMail): ?> required<?php endif; ?>>
                    </p>
                    <p class="comment-form-url">
                        <label for="url"<?php if ($this->options->commentsRequireUrl): ?> class="required"<?php endif; ?>><?php _e('网站'); ?></label>
                        <input type="url" name="url" id="url" class="text" placeholder="<?php _e('http://'); ?>" value="<?php $this->remember('url'); ?>"<?php if ($this->options->commentsRequireUrl): ?> required<?php endif; ?>>
                    </p>
                <?php endif; ?>
                <p class="comment-form-comment">
                    <label for="comment" class="required"><?php _e('内容'); ?></label>
                    <textarea rows="8" cols="50" name="text" id="comment" class="textarea" required><?php $this->remember('text'); ?></textarea>
                </p>
                <p class="form-submit">
                    <button type="submit" id="submit" class="submit"><?php _e('提交评论'); ?></button>
                </p>
            </form>
        </div>
    <?php else: ?>
        <h3 class="comment-reply-title"><?php _e('评论已关闭'); ?></h3>
    <?php endif; ?>
</div>
<script>
(function () {
    var respondId = '<?php $this->respondId(); ?>';
    var postId = '<?php echo (int) $this->cid; ?>';
    var dom = function (id) { return document.getElementById(id); };

    window.addComment = window.addComment || {};
    window.addComment.moveForm = function (cid, coid, targetRespondId, targetPostId, e) {
        var target = dom(cid);
        var respond = dom(targetRespondId || respondId);
        var parent = dom('comment-parent');
        var cancel = dom('cancel-comment-reply-link');
        if (!target || !respond || !parent) { return true; }
        parent.value = coid;
        target.appendChild(respond);
        if (cancel) { cancel.style.display = ''; }
        var input = dom('comment');
        if (input) { input.focus(); }
        if (e && e.preventDefault) { e.preventDefault(); }
        return false;
    };
    window.addComment.cancelReply = function () {
        var respond = dom(respondId);
        var placeholder = dom('respond-placeholder');
        var parent = dom('comment-parent');
        var cancel = dom('cancel-comment-reply-link');
        if (placeholder && respond) {
            placeholder.parentNode.insertBefore(respond, placeholder);
        }
        if (parent) { parent.value = '0'; }
        if (cancel) { cancel.style.display = 'none'; }
        return false;
    };

    window.TypechoComment = window.TypechoComment || {};
    window.TypechoComment.dom = dom;
    window.TypechoComment.reply = function (cid, coid, e) {
        return window.addComment.moveForm(cid, coid, respondId, postId, e);
    };
    window.TypechoComment.cancelReply = function () {
        return window.addComment.cancelReply();
    };
})();
</script>
