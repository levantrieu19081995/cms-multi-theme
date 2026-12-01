<?php

// Administration texts in Simplified Chinese. Chinese is offered in the administration only while the public theme is bandean-v2
// (LocaleManager::adminLocales). The English file is the base and the Chinese parts in lang/zh/admin/ replace it key by key, so a key
// that has no Chinese text yet still shows in English instead of as a raw key.
$tree = require __DIR__.'/../en/admin.php';
foreach (glob(__DIR__.'/admin/*.php') as $part) {
    $tree = array_replace_recursive($tree, require $part);
}

return $tree;
