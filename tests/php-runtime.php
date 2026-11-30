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
