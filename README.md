# Typecho Theme Jaguar

Jaguar 是一个从 WordPress 版 Jaguar 移植到 Typecho 的极简博客主题。主题保留了原版偏轻量、卡片式文章列表、简洁文章页、社交图标页脚、友链页面、归档页面和评论样式，并按 Typecho 的模板、字段和主题设置机制重新实现。

当前版本面向 Typecho 使用，不是 WordPress 主题。请不要直接把 WordPress 版插件、钩子或设置项复制到本主题中使用。

![主题预览](screenshot.png)

## 主要特性

- 首页三列文章卡片布局，移动端自动变为单列。
- 文章卡片支持封面、标题、发布时间、分类、浏览数、图片数量和摘要。
- 封面自动解析，优先级为：文章自定义字段 `thumb` > 正文第一张图片 > 主题默认缩略图。
- 支持 HTML `<img>` 和 Markdown `![]()` 图片语法提取首图。
- 文章页支持副标题、阅读时间、阅读量、标签、上一篇/下一篇、相关文章。
- 独立页支持和文章页一致的正文排版。
- 支持文章目录 TOC，可配置从 `h2` 到 `h6` 的起始标题级别。
- 评论列表已移植原版 Jaguar 的 `jComment--*` 结构。
- 子评论可显示父级评论 `@用户名`，并可通过后台开关控制。
- 支持禁用评论者链接。
- 支持根据友链识别评论者并显示好友图标。
- 支持 Gravatar 代理域名。
- 支持暗色模式、简洁模式、返回顶部按钮。
- 支持页脚社交图标和自定义社交 HTML。
- 内置友情链接页面模板，兼容常见 Typecho Links 插件的数据表。
- 内置归档页面模板。
- 404 页面会展示随机文章。
- 支持自定义 Head 代码、自定义 CSS、自定义 JavaScript 和页脚版权。

## 环境要求

- Typecho 1.2 及以上，推荐 Typecho 1.3。
- PHP 8.0 及以上。
- SQLite、MySQL 或 Typecho 支持的其他数据库均可。
- 如需使用友情链接页面，请安装并启用兼容 `typecho_links` 数据表结构的 Links 插件。

本主题不依赖 Node.js 构建流程。`assets/css/misc.css` 和 `assets/js/ts.js` 已作为主题静态资源直接提供。

## 安装方法

1. 将主题目录放入 Typecho 的主题目录：

   ```text
   usr/themes/Typecho-Theme-Jaguar
   ```

2. 进入 Typecho 后台：

   ```text
   控制台 -> 外观
   ```

3. 启用 `Jaguar` 主题。

4. 进入主题设置：

   ```text
   控制台 -> 外观 -> 设置外观
   ```

5. 根据需要配置 Logo、Favicon、默认缩略图、暗色模式、评论设置、社交图标等选项。

## 目录结构

```text
Typecho-Theme-Jaguar/
├── 404.php                         404 页面，展示随机文章
├── archive.php                     分类、标签、搜索、作者等归档页
├── archives.php                    自定义归档页面模板
├── comments.php                    评论表单和评论列表入口
├── footer.php                      页脚、返回顶部、前端脚本初始化
├── functions.php                   主题设置、字段、工具函数、评论渲染、友链渲染
├── header.php                      页面头部、Meta、导航、Logo、暗色模式初始化
├── index.php                       首页文章列表
├── links.php                       自定义友情链接页面模板
├── page.php                        默认独立页模板
├── post.php                        文章页模板
├── search.php                      搜索页入口，复用归档页
├── style.css                       主题声明和少量覆盖样式
├── assets/
│   ├── css/misc.css                主样式文件
│   ├── fonts/                      Open Sans 字体
│   ├── images/default.jpg          默认缩略图
│   ├── images/favicon.png          默认 Favicon
│   └── js/ts.js                    前端交互脚本
└── template-parts/
    ├── content.php                 首页文章卡片
    ├── post-navigation.php         上一篇/下一篇
    ├── single-related.php          相关文章
    └── sns.php                     页脚社交图标
```

## 主题设置说明

主题设置位于：

```text
控制台 -> 外观 -> 设置外观
```

### 基础设置

| 设置项 | 说明 |
| --- | --- |
| 站点描述 | 用于首页和部分列表页的 `meta description`。 |
| Head 注入 | 输出到 `<head>` 内，可用于站点验证、统计验证等代码。 |
| Logo | 站点头部 Logo 图片地址。留空时显示站点标题文字。 |
| OG 默认缩略图 | 非文章页的 Open Graph 默认缩略图地址。 |
| Favicon | 浏览器标签页图标地址。留空使用主题内置 `assets/images/favicon.png`。 |
| 标题分隔符 | 浏览器标题中站点名和当前页标题之间的分隔符，默认 `-`。 |
| Gravatar 代理 | 将 Gravatar 域名替换为指定代理域名，例如 `cravatar.cn`。 |

### 功能设置

| 设置项 | 说明 |
| --- | --- |
| 暗色模式 | 开启后前台会出现主题切换控件，支持暗色、亮色和跟随系统。 |
| 默认缩略图 | 当文章没有自定义字段 `thumb`，正文也没有图片时使用。 |
| 返回顶部 | 控制右下角返回顶部按钮。 |
| 简洁模式 | 给 `<body>` 添加 `is-flatMode` 类，减少部分阴影和装饰。 |
| 首页摘要 | 控制首页文章卡片是否显示摘要。 |
| 首页显示分类 | 控制首页文章卡片是否显示分类。 |
| 首页显示浏览数 | 控制首页文章卡片是否显示浏览数。 |
| 首页显示图片数 | 控制首页文章卡片是否显示正文图片数量。 |

### 文章和评论设置

| 设置项 | 说明 |
| --- | --- |
| 相关文章 | 控制文章页底部相关文章区域。 |
| 上一篇/下一篇 | 控制文章页上一篇和下一篇导航。 |
| 回复显示父级评论 | 控制子评论正文前是否显示 `@父评论作者`。 |
| 文章目录 | 控制文章页和独立页是否生成目录。 |
| 目录起始标题 | 控制目录从哪个标题级别开始，默认 `3`，表示从 `h3` 到 `h6`。 |
| 显示阅读量 | 控制文章页是否显示阅读量。 |
| 禁用评论者链接 | 开启后评论者名称不再链接到其填写的网站。 |
| 好友图标 | 如果评论者网站存在于友链表中，则在评论作者旁显示好友图标。 |

### 社交图标设置

| 设置项 | 说明 |
| --- | --- |
| 在页脚显示社交图标 | 总开关。关闭后下面的社交图标不显示。 |
| Telegram | Telegram 链接。 |
| Email | 邮箱地址，会输出为 `mailto:` 链接。 |
| Instagram | Instagram 链接。 |
| Twitter | Twitter/X 链接。 |
| RSS 图标 | 显示站点 RSS 订阅图标。 |
| Github | GitHub 链接。 |
| Discord | Discord 链接。 |
| Mastodon | Mastodon 链接。 |
| Threads | Threads 链接。 |
| 自定义社交图标 | 原样输出 HTML，适合补充其他平台。 |

### 自定义代码

| 设置项 | 说明 |
| --- | --- |
| 自定义 CSS | 输出到 `<style>` 标签内。 |
| 自定义 JS | 输出到 `<script>` 标签内。 |
| 页脚版权 | 自定义页脚版权 HTML。留空时显示默认主题版权。 |

## 文章自定义字段

编辑文章或独立页时，主题提供以下自定义字段：

| 字段名 | 用途 |
| --- | --- |
| `subtitle` | 副标题，显示在文章或页面标题下方。 |
| `thumb` | 缩略图地址，优先作为文章封面。 |
| `description` | 单篇文章或独立页的 Meta 描述。 |

### 封面优先级

文章封面按以下顺序获取：

1. 自定义字段 `thumb`。
2. 正文第一张图片。
3. 主题设置中的默认缩略图。
4. 主题内置 `assets/images/default.jpg`。

正文第一张图片支持：

```html
<img src="/usr/uploads/demo.jpg" alt="demo">
```

也支持 Markdown：

```markdown
![demo](/usr/uploads/demo.jpg)
```

如果图片地址是相对路径，主题会自动转换为站点绝对路径。

## 自定义页面模板

### 归档页面

主题内置 `archives.php`，用于展示按年份和月份分组的文章归档。

创建方法：

1. 后台新建独立页面。
2. 页面标题可设置为“归档”。
3. 自定义模板选择“归档”。
4. 发布页面。

### 友情链接页面

主题内置 `links.php`，用于展示友情链接。

创建方法：

1. 安装并启用 Links 插件。
2. 后台新建独立页面。
3. 页面标题可设置为“友情链接”。
4. 自定义模板选择“友情链接”。
5. 发布页面。

友链数据读取自 `typecho_links` 表。主题不会读取不存在的 `typecho_links_sort` 表，因此 SQLite 环境下不会因为缺少该表而报错。

友链按 `sort` 字段分组。如果 `sort` 为空，则直接输出未命名分组。

## 评论说明

主题使用 Typecho 原生评论提交机制，不依赖 WordPress REST API。

评论列表结构已移植为原版 Jaguar 的样式结构：

```html
<li class="comment jComment--item">
  <div class="jComment--body">
    <div class="jComment--meta">...</div>
    <div class="jComment--content">...</div>
  </div>
</li>
```

子评论如果开启“回复显示父级评论”，会把 `@用户名` 放入评论内容第一段文本之前，而不是单独放在评论内容容器外。

## 阅读量说明

主题使用 `contents` 表中的 `views` 字段记录文章阅读量。

首次读取时如果发现字段不存在，会尝试自动添加：

```sql
ALTER TABLE typecho_contents ADD views INT(10) DEFAULT 0
```

每篇文章会通过 Cookie 做简单去重，避免同一访客短时间内重复刷新导致阅读量快速增加。

## 前端脚本说明

`assets/js/ts.js` 来自原 Jaguar 前端脚本，当前 Typecho 版做了兼容处理：

- 保留菜单展开、返回顶部、暗色模式切换等通用交互。
- 禁用原 WordPress REST 评论 AJAX。
- 禁用原 WordPress REST 阅读量请求。
- 由 `footer.php` 注入 `window.obvInit`，避免前端脚本因缺少初始化变量报错。

## 常见问题

### 友情链接页面提示数据表不存在

请确认已安装并启用 Links 插件，并且数据库中存在 `typecho_links` 表。

本主题不依赖 `typecho_links_sort`。如果其他插件或旧模板仍然查询 `typecho_links_sort`，需要检查是否还有旧代码残留。

### 首页文章没有封面

检查顺序：

1. 文章自定义字段 `thumb` 是否填写有效图片地址。
2. 正文是否包含 `<img>` 或 Markdown 图片。
3. 主题设置里是否填写“默认缩略图”。
4. 主题内置 `assets/images/default.jpg` 是否存在。

### Gravatar 头像无法加载

可以在主题设置中填写 Gravatar 代理域名，例如：

```text
cravatar.cn
```

主题会将常见 Gravatar 域名替换为该代理域名。

### 暗色模式没有显示切换按钮

确认主题设置中的“暗色模式”已开启。关闭时不会输出暗色模式切换控件。

这会强制保留滚动条宽度，减少有无滚动条页面之间的横向跳动。

### 不建议直接改动的文件

- `assets/css/misc.css` 是主样式文件，内容较大，适合小心维护。
- 如果只是补少量覆盖样式，优先写入 `style.css`。
- 如果只是添加站点级自定义 CSS，优先使用后台“自定义 CSS”。

## 已知差异

与 WordPress 原版相比，Typecho 版有以下差异：

- 不支持 WordPress 后台菜单系统，导航来自 Typecho 独立页面列表。
- 不支持 WordPress REST API 评论提交，改用 Typecho 原生评论。
- 不保留 WordPress 的 RSS channel 注入钩子。Typecho 的 Feed 路由不稳定加载主题函数，因此主题设置中不提供无效的 RSS 标签注入项。
- 不依赖 WordPress 特色图像，改用 Typecho 自定义字段 `thumb` 和正文首图提取。

## 致谢

原 WordPress 版 Jaguar 由 bigfa 创作。本项目是在其视觉和交互基础上进行的 Typecho 移植与适配。
