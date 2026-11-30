<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require dirname(__DIR__) . '/system/system.php';
require_once ROOT_PATH . 'models/search/fulltext.php';

function check_runtime($condition, $description)
{
    if (!$condition) {
        throw new RuntimeException($description);
    }
    echo 'PASS ', $description, PHP_EOL;
}

$values = array(true, false, null, 10, '中文', array('topic' => 6));
check_runtime(forum_unserialize_data(serialize($values)) === $values, 'legacy arrays and scalars');
check_runtime(forum_unserialize_data(serialize(new stdClass())) === false, 'serialized objects rejected');

$html = FORMAT::sanitize_html('<p><strong>正文</strong></p><form><input value="ignored"></form>');
check_runtime(str_contains($html, '<strong>正文</strong>') && !str_contains($html, '<form'), 'rich-text sanitizer');

$fulltext = (new ReflectionClass(search_fulltext_class::class))->newInstanceWithoutConstructor();
check_runtime($fulltext->encode_search_code('A 中') === 'A 20013', 'mixed Latin and Chinese search encoding');

$registry = new Zend_Registry(array('present' => null));
check_runtime($registry->offsetExists('present') && !$registry->offsetExists('missing'), 'registry retains null-valued keys');

$crypt = new core_crypt();
$fixtureKey = 'local synthetic authentication fixture';
$payload = array('uid' => 1, 'user_name' => 'sample');
$token = $crypt->encode(json_encode($payload, JSON_THROW_ON_ERROR), $fixtureKey, 'user-login');
check_runtime($crypt->decodeArray($token, $fixtureKey, 'user-login') === $payload, 'authenticated login token round trip');
check_runtime($crypt->decodeArray($token, $fixtureKey, 'admin-login') === false, 'login token is scoped to its purpose');
$modified = substr($token, 0, -1) . (substr($token, -1) === '0' ? '1' : '0');
check_runtime($crypt->decodeArray($modified, $fixtureKey, 'user-login') === false, 'modified token rejected');

$_SERVER['SCRIPT_NAME'] = '/forum/index.php';
$_SERVER['REQUEST_URI'] = '/forum/?/article/1';
check_runtime(base64_decode(base64_current_path()) === '/?/article/1', 'login return path retains content route inside subdirectory');
check_runtime(str_contains(HTTP::download_filename_header('资料.txt'), rawurlencode('资料.txt')), 'Unicode download filename');

$upload = new core_upload;
$upload->allowed_types = '*';
$upload->file_ext = '.php';
check_runtime(!$upload->is_allowed_filetype(), 'script extension rejected even with wildcard upload setting');

$encodedWeChatKey = rtrim(base64_encode(str_repeat('a', 32)), '=');
$wechat = new Services_Weixin_WXBizMsgCrypt('local-synthetic-token', $encodedWeChatKey, 'wx-fixture');
$plaintext = '<xml><Content><![CDATA[本机测试]]></Content></xml>';
$encrypted = '';
$message = '';
$appId = '';
check_runtime($wechat->encryptMsg($plaintext, '1700000000', 'fixture-nonce', $encrypted) === 0, 'WeChat XML generated using OpenSSL');
$xml = simplexml_load_string($encrypted, SimpleXMLElement::class, LIBXML_NONET);
check_runtime($wechat->decryptMsg((string) $xml->MsgSignature, (string) $xml->TimeStamp, (string) $xml->Nonce, $encrypted, $message, $appId) === 0
    && $message === $plaintext && $appId === 'wx-fixture', 'WeChat signed XML round trip');
check_runtime($wechat->decryptMsg('invalid-signature', (string) $xml->TimeStamp, (string) $xml->Nonce, $encrypted, $message, $appId)
    === Services_Weixin_ErrorCode::$ValidateSignatureError, 'WeChat XML with invalid signature rejected');

$originalPage = $_GET['page'] ?? null;
$pagination = (new ReflectionClass(core_pagination::class))->newInstanceWithoutConstructor();
$pagination->initialize(array('base_url' => '/category/', 'total_rows' => '23', 'per_page' => '10'));
$_GET['page'] = '2';
$links = $pagination->create_links();
check_runtime($pagination->cur_page === 2 && str_contains($links, 'href="/category/"')
    && str_contains($links, 'href="/category/page-3"'), 'pagination links back to page 1 from page 2');
$_GET['page'] = '999';
$links = $pagination->create_links();
check_runtime($pagination->cur_page === 3 && !str_contains($links, 'page-999'), 'pagination clamps out-of-range page to last page');
$pagination->initialize(array('total_rows' => '10'));
check_runtime($pagination->create_links() === '', 'single-page lists have no pagination links');
if ($originalPage === null) {
    unset($_GET['page']);
} else {
    $_GET['page'] = $originalPage;
}

require_once ROOT_PATH . 'system/Services/Diff.php';
$diff = new Services_diff('原有内容 alpha', '原有内容 bravo');
$html = $diff->get_Text_Diff_Renderer_inline();
check_runtime(str_contains($html, '<del>alpha</del>') && str_contains($html, '<ins>bravo</ins>'), 'topic history renders removed and added text');

if (function_exists('finfo_open')) {
    $fixture = tempnam(sys_get_temp_dir(), 'forum-mime-');
    try {
        file_put_contents($fixture, "forum upload MIME fixture\n");
        (new ReflectionMethod(core_upload::class, 'file_mime_type'))->invoke($upload, array(
            'tmp_name' => $fixture,
            'type' => 'image/png',
        ));
        check_runtime($upload->file_type === 'text/plain', 'Fileinfo object detects MIME independently of the client');
    } finally {
        unlink($fixture);
    }
}
