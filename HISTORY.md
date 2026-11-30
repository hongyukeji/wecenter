# HongYu 论坛源码历史

2019 年备份和本机末版均自报 HongYu 2.0.0，构建号为 20171218。PHP 8.6 是运行时兼容目标。Git 记录来自当时保存的源码和文件清单，提交时间为本次重建时间。

## 如何看历史

| 提交或标签 | 源码依据与改动 |
| --- | --- |
| `wecenter-3.1.7-baseline` | 以官方 WeCenter 3.1.7 源码树建立首提交。上游提交 `269404619b4457e14b07879a38ba5ce0b74798a4`，树对象 `0109380270df99a96791de29ad5569d1a7bddc02`。比较官方发布标签与 2015 年 9 月至 2016 年 3 月窗口内的 158 个提交后选定此基线，2019 版有 1,405 个同路径、同字节文件。 [官方 3.1.7 源码](https://github.com/wecenter/wecenter/tree/3.1.7) |
| `hongyu-2019-08-24` | 从 2019 年站点归档导入应用源码和发布资源，对上游新增 6、删除 17、修改 190 个文件。包括 HongYu 品牌和站点链接、应用和模板定制、代码编辑器资源，以及移除上游安装器、API 和部分集成入口。 |
| `hongyu-2026-pre-hardening` | 取自 2026 年加固前的归档。对 2019 版新增 4、修改 4 个文件，包含站点资源、主题 CSS、验证码、内容格式和当时已做的微信授权修复。没有可核实的记录把这八项继续拆成逐日历史。 |
| `hongyu-2026-hardened` | 用加固前归档、已部署校验清单和 PHP 迁移前原件重建。撤下旧升级入口与 CKEditor，发帖切回 BBCode，加入 HTML Purifier 4.19.1，清洗主要模板输出，收紧旧序列化数据读取。 |
| `hongyu-php86-local` | 按本机导出同步两个默认配置文件的缺项，保留这一步的独立提交。再按迁移清单导入 57 个 PHP 兼容文件、单独提交 HTTP 附件上传限制，最后加入本机验收脚本和运行说明。 |
| `hongyu-wecenter-3.1.9-php86` | 以官方 3.1.9 为上游合并进现有 HongYu 分支，保留既有 PHP 8.6 适配和加固历史。上游提交为 `c7aefd06ef4df018d922d794a6613788c70cd222`。 [官方 WeCenter 3.1.9 源码](https://github.com/wecenter/wecenter/tree/3.1.9) |

## 2019 备份与本机末版的文件差异

对两个快照按路径和内容比较，得到 **新增 386、删除 269、修改 83、相同 1,249**，共 1,601 个备份文件与 1,718 个本机文件。文件权限和时间戳不参与计数。这个统计截止 `hongyu-php86-local`，早于本说明和根目录 Git 忽略规则。

- 新增以 HTML Purifier 的 381 个文件为主，其余是四个站点文件和一个本机回归脚本。
- 删除包括旧 CKEditor 228 个文件、升级应用 39 个文件和两个未进入本机源码副本的默认配置文件。
- 修改涉及 PHP 启动、路由、会话、数据库访问、Zend、上传控制、序列化校验、搜索、验证码及页面模板。83 个修改文件按两个端点去重，跨提交反复变更的同一文件只计一次。
- 本机导入范围包括应用源码、发布资源和随代码发布的升级 SQL。生产数据库、站点密钥、运行配置、附件、日志、缓存和编辑器配置留在 Git 之外。在 `hongyu-php86-local` 标签处保留原本机源码的字节内容。
- 使用 PHP 8.6.0 验证 `hongyu-php86-local` 标签，994 个 PHP 文件通过语法检查，现有运行时回归脚本的 5 项检查全部通过。历史提交仅用于查阅。

```bash
git log --reverse --oneline --decorate
git diff --stat wecenter-3.1.7-baseline hongyu-2019-08-24
git diff --name-status hongyu-2019-08-24 hongyu-php86-local
git diff hongyu-2026-pre-hardening hongyu-2026-hardened -- system/functions.inc.php
```

## WeCenter 3.1.9 与 PHP 8.6

- 合并官方 3.1.7 至 3.1.9 的应用、模板和 Zend 改动，保留 HongYu 品牌、BBCode 与 HTML Purifier、服务端微信授权交接、防重放表单、jQuery 3.8.0，以及已撤下的安装器、升级器和 CKEditor。
- 使用 OpenSSL 给 3.1.9 的加密接口实现带用途隔离的令牌。普通登录兼容此前由 HongYu 签发的 Cookie，并从数据库核对账号身份。既有管理员二次授权需重新登录，已打开页面上的旧附件删除链接需刷新。微信消息加解密也改用 OpenSSL，按消息协议验证签名、AppId 和填充。
- 保留支持 cURL 的 PHP 8.6 HTTP 实现，新增 PUT 和 PATCH，并检查 TLS 证书及协议。未引入上游旧 Requests 库或已移除的 Mcrypt。修复旧邮箱账号登录、文章话题归属、缺省设置生成的 JavaScript、附件标识长度和下载响应，并移除上游带入的明文统计脚本。
- 在本机 PHP 8.6.0 与数据库结构加合成数据的独立 MariaDB 上验收。通过 1,516 个 PHP 和模板的语法检查，以及 `tests/php-runtime.php` 的 14 项回归。HTTP 和浏览器验证覆盖登录和管理员二次登录、文章编辑、问答、搜索、验证码、附件上传下载删除，以及关闭上传时对 multipart 和直接请求体的拒绝。真实微信服务回调未覆盖。本次没有部署服务器或迁移生产数据库。

```bash
git diff --stat e8acdbd hongyu-wecenter-3.1.9-php86
php tests/php-runtime.php
```
