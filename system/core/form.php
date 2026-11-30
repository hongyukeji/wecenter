<?php
/*
+--------------------------------------------------------------------------
|   HongYu [#RELEASE_VERSION#]
|   ========================================
|   by HongYu Software
|   © 2011 - 2014 HongYu. All Rights Reserved
|   http://bbs.hongyuvip.com
|   ========================================
|   Support: admin@hongyuvip.com
|
+---------------------------------------------------------------------------
*/

class core_form
{
    public function new_post_hash()
    {
        $session = AWS_APP::session();
        $hashes = $session->post_hash ?? array();
        if (count($hashes) >= 100)
        {
            array_shift($hashes);
        }

        $post_hash = bin2hex(random_bytes(8));
        $hashes[] = $post_hash;
        $session->post_hash = $hashes;
        return $post_hash;
    }

    public function remove_post_hash($hash)
    {
        $session = AWS_APP::session();
        $hashes = $session->post_hash ?? array();
        $key = array_search($hash, $hashes, true);
        if ($key !== false)
        {
            unset($hashes[$key]);
            $session->post_hash = $hashes;
        }
    }

    public function valid_post_hash($hash)
    {
        if (!is_string($hash) || !in_array($hash, AWS_APP::session()->post_hash ?? array(), true))
        {
            return false;
        }

        $this->remove_post_hash($hash);
        return true;
    }
}
