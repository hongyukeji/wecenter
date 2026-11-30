# HongYu 问答系统简介

HongYu 问答系统是一套开源的社交化问答软件系统。作为国内首个推出基于 PHP 的社交化问答系统，HongYu 期望能够给更多的站长或者企业提供一套完整的社交问答系统，帮助社区或者企业搭建相关的知识库建设。

## 下载

您可以随时从[官方下载站][download]获取最新版本和补丁。

## 环境需求

| 组件 | 要求 |
| --- | --- |
| Web 服务器 | Apache、IIS 或 Nginx，推荐使用 Apache 或 Nginx。 |
| PHP | 8.3 及以上。本次适配目标和验收版本为 PHP 8.6。 |
| MySQL | 5.0 及以上，服务器需要支持 MySQLi 或 PDO MySQL。 |
| 图形库 | GD 或 ImageMagick。处理大文件时推荐使用 ImageMagick。 |

## 安装

1. 上传 `upload/` 目录中的文件到服务器。
2. 设置目录的读写权限。Windows 服务器可跳过此步骤。

   - `./`
   - `./system/`
   - `./system/config/` 及其子目录

3. 访问站点，开始安装。
4. 按页面提示完成安装。

### 在 Sina App Engine 上安装

参见 [Sina App Engine 安装说明][sae-install]。

### 开启 Rewrite

参见 [Rewrite 设置说明][rewrite]。

## 升级

旧版升级流程是在覆盖程序文件后访问 `http://您的域名/index.php?/upgrade/`，再按页面提示操作。

> 服务器上的旧安装和升级入口已隔离。

## PHP 8.6 本机验证

本地副本需要独立的数据库与运行配置。

1. 以 `system/config.dist.php` 为模板生成 `system/config.inc.php`，并使用新的 Cookie 和应用密钥。
2. 在 `system/config/database.php` 中配置测试数据库。
3. 确保运行进程可写入 `cache/`、`tmp/`、`uploads/` 和 `logreport/`。
4. 确保 PHP 启用了 PDO MySQL、GD（含 FreeType）、mbstring、DOM 和会话扩展。
5. 切换 PHP 运行时前，在隔离环境复测数据库会话、登录、发帖、搜索、上传和现有内容。

## 技术支持

安装、升级或日常使用中遇到问题时，可以通过以下站点获取支持。

- [HongYu 技术支持][support]
- [WeCenter 讨论区][discussion]

[download]: http://bbs.hongyuvip.com/downloads/
[sae-install]: http://bbs.hongyuvip.com/category/support/sae-install/
[rewrite]: http://bbs.hongyuvip.com/category/support/settings/
[support]: http://bbs.hongyuvip.com/support/
[discussion]: http://wenda.wecenter.com
