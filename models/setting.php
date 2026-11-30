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


if (!defined('IN_ANWSION'))
{
	die;
}

class setting_class extends AWS_MODEL
{
	public function get_settings()
	{
		if ($system_setting = $this->fetch_all('system_setting'))
		{
			foreach ($system_setting as $key => $val)
			{
				$settings[$val['varname']] = forum_unserialize_data($val['value']);
			}
		}

		$settings['advanced_editor_enable'] = 'N';
		return $settings;
	}

	public function set_vars($vars)
	{
		if (!is_array($vars))
		{
			return false;
		}

		foreach ($vars as $key => $val)
		{
			$this->update('system_setting', array(
				'value' => serialize($key === 'advanced_editor_enable' ? 'N' : $val)
			), "`varname` = '" . $this->quote($key) . "'");
		}

		return true;
	}

	public function get_ui_styles()
	{
		if ($handle = opendir(ROOT_PATH . 'views'))
		{
			while (false !== ($file = readdir($handle)))
			{
				if (substr($file, 0, 1) != '.' AND is_dir(ROOT_PATH . 'views/' . $file))
				{
					$dirs[] = $file;
				}
			}

			closedir($handle);
		}

		$ui_style = array();

		foreach ($dirs as $key => $val)
		{
			$ui_style[] = array(
				'id' => $val,
				'title' => $val
			);
		}

		return $ui_style;
	}
}
