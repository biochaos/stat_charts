<?php
/**
 * Stat Charts extension for phpBB.
 *
 * @copyright (c) 2026, biochaos
 * @license GNU General Public License, version 2 (GPL-2.0)
 */

namespace biochaos\statcharts\migrations;

/**
 * Moves the excluded forums from config, whose values hold 255 characters, to
 * config_text. Removing the extension's data reverses both steps.
 */
class excluded_to_config_text extends \phpbb\db\migration\migration
{
	public function effectively_installed()
	{
		return !isset($this->config['statcharts_excluded_forums']);
	}

	public static function depends_on()
	{
		return [
			'\biochaos\statcharts\migrations\install_config',
			'\biochaos\statcharts\migrations\install_second_set',
		];
	}

	public function update_data()
	{
		$excluded = isset($this->config['statcharts_excluded_forums']) ? (string) $this->config['statcharts_excluded_forums'] : '';

		return [
			['config_text.add', ['statcharts_excluded_forums', $excluded]],
			['config.remove', ['statcharts_excluded_forums']],
		];
	}
}
