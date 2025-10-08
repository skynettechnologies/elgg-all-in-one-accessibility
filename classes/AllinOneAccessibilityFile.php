<?php

/**
 * A AllinOneAccessibility uploaded file
 *
 * @since 5.0
 */
class AllinOneAccessibilityFile extends \ElggFile {

	protected ?\Elgg\Filesystem\Filestore\DiskFilestore $fs;

	/**
	 * {@inheritdoc}
	 */
	protected function getFilestore(): \Elgg\Filesystem\Filestore\DiskFilestore {
		if (!isset($this->fs)) {
			 $this->fs = new AllinOneAccessibilityFilestore();
		}

		return $this->fs;
	}
}
